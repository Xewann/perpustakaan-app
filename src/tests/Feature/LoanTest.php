<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoanTest extends TestCase
{
    use RefreshDatabase;

    private User $petugas;
    private Member $anggota;
    private Book $buku;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        $this->petugas = User::factory()->create(['role' => 'petugas']);
        $this->anggota = Member::create(['no_anggota' => 'AGT-0001', 'nama' => 'Ani', 'telepon' => '0811']);
        $this->buku = $this->buatBuku('Buku A', 5);
    }

    private function buatBuku(string $judul, int $stok): Book
    {
        $kategori = Category::firstOrCreate(['nama' => 'Umum']);

        return Book::create([
            'category_id' => $kategori->id,
            'judul'       => $judul,
            'penulis'     => 'Penulis',
            'stok'        => $stok,
        ]);
    }

    private function buatPinjaman($jatuhTempo = null, string $status = 'dipinjam'): Loan
    {
        return Loan::create([
            'member_id'       => $this->anggota->id,
            'user_id'         => $this->petugas->id,
            'tgl_pinjam'      => today(),
            'tgl_jatuh_tempo' => $jatuhTempo ?? today()->addDays(7),
            'status'          => $status,
            'denda'           => 0,
        ]);
    }

    public function test_peminjaman_berhasil_dan_mengurangi_stok(): void
    {
        $this->actingAs($this->petugas)->post(route('loans.store'), [
            'member_id' => $this->anggota->id,
            'book_ids'  => [$this->buku->id],
        ])->assertRedirect(route('loans.index'));

        $this->assertDatabaseCount('loans', 1);
        $this->assertDatabaseCount('loan_items', 1);
        $this->assertEquals(4, $this->buku->fresh()->stok);
    }

    public function test_buku_dengan_stok_nol_ditolak(): void
    {
        $habis = $this->buatBuku('Buku Habis', 0);

        $this->actingAs($this->petugas)->post(route('loans.store'), [
            'member_id' => $this->anggota->id,
            'book_ids'  => [$habis->id],
        ])->assertSessionHasErrors('book_ids');

        $this->assertDatabaseCount('loans', 0);
        $this->assertEquals(0, $habis->fresh()->stok);
    }

    public function test_anggota_tidak_boleh_punya_lebih_dari_tiga_pinjaman_aktif(): void
    {
        $this->buatPinjaman();
        $this->buatPinjaman();
        $this->buatPinjaman();

        $this->actingAs($this->petugas)->post(route('loans.store'), [
            'member_id' => $this->anggota->id,
            'book_ids'  => [$this->buku->id],
        ])->assertSessionHasErrors('member_id');

        $this->assertDatabaseCount('loans', 3);
        $this->assertEquals(5, $this->buku->fresh()->stok);
    }

    public function test_pinjaman_yang_sudah_dikembalikan_tidak_dihitung_aktif(): void
    {
        $this->buatPinjaman(null, 'dikembalikan');
        $this->buatPinjaman(null, 'dikembalikan');
        $this->buatPinjaman(null, 'dikembalikan');

        $this->actingAs($this->petugas)->post(route('loans.store'), [
            'member_id' => $this->anggota->id,
            'book_ids'  => [$this->buku->id],
        ])->assertSessionDoesntHaveErrors();

        $this->assertDatabaseCount('loans', 4);
    }

    public function test_pengembalian_tepat_waktu_tanpa_denda_dan_stok_kembali(): void
    {
        $loan = $this->buatPinjaman();
        $loan->books()->attach($this->buku->id);
        $this->buku->update(['stok' => 4]);

        $this->actingAs($this->petugas)->patch(route('loans.return', $loan))
            ->assertSessionHas('success');

        $loan->refresh();
        $this->assertSame('dikembalikan', $loan->status);
        $this->assertEquals(0, $loan->denda);
        $this->assertEquals(5, $this->buku->fresh()->stok);
    }

    public function test_pengembalian_terlambat_dikenai_denda(): void
    {
        $loan = $this->buatPinjaman(today()->subDays(5));
        $loan->books()->attach($this->buku->id);
        $this->buku->update(['stok' => 4]);

        $this->actingAs($this->petugas)->patch(route('loans.return', $loan));

        $this->assertEquals(5000, $loan->fresh()->denda);
    }

    public function test_pengembalian_ganda_tidak_menambah_stok_dua_kali(): void
    {
        $loan = $this->buatPinjaman();
        $loan->books()->attach($this->buku->id);
        $this->buku->update(['stok' => 4]);

        $this->actingAs($this->petugas)->patch(route('loans.return', $loan));
        $this->actingAs($this->petugas)->patch(route('loans.return', $loan))
            ->assertSessionHas('error');

        $this->assertEquals(5, $this->buku->fresh()->stok);
    }
}