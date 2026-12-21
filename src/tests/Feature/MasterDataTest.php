<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterDataTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private Category $kategori;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->kategori = Category::create(['nama' => 'Fiksi']);
    }

    public function test_admin_dapat_menambah_buku(): void
    {
        $this->actingAs($this->admin)->post(route('books.store'), [
            'category_id' => $this->kategori->id,
            'judul'       => 'Laskar Pelangi',
            'penulis'     => 'Andrea Hirata',
            'stok'        => 5,
        ])->assertRedirect(route('books.index'));

        $this->assertDatabaseHas('books', ['judul' => 'Laskar Pelangi', 'stok' => 5]);
    }

    public function test_input_buku_yang_salah_ditolak(): void
    {
        $this->actingAs($this->admin)->post(route('books.store'), [])
            ->assertSessionHasErrors(['category_id', 'judul', 'penulis', 'stok']);

        $this->assertDatabaseCount('books', 0);
    }

    public function test_stok_negatif_ditolak(): void
    {
        $this->actingAs($this->admin)->post(route('books.store'), [
            'category_id' => $this->kategori->id,
            'judul'       => 'Buku Uji',
            'penulis'     => 'Penulis',
            'stok'        => -1,
        ])->assertSessionHasErrors('stok');
    }

    public function test_buku_dengan_riwayat_peminjaman_tidak_bisa_dihapus(): void
    {
        $buku = Book::create([
            'category_id' => $this->kategori->id,
            'judul' => 'Buku Dipinjam', 'penulis' => 'X', 'stok' => 3,
        ]);
        $anggota = Member::create(['no_anggota' => 'AGT-1', 'nama' => 'Ani', 'telepon' => '0811']);
        $loan = Loan::create([
            'member_id' => $anggota->id, 'user_id' => $this->admin->id,
            'tgl_pinjam' => today(), 'tgl_jatuh_tempo' => today()->addDays(7),
            'status' => 'dipinjam', 'denda' => 0,
        ]);
        $loan->books()->attach($buku->id);

        $this->actingAs($this->admin)->delete(route('books.destroy', $buku))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('books', ['id' => $buku->id]);
    }

    public function test_buku_tanpa_riwayat_dapat_dihapus(): void
    {
        $buku = Book::create([
            'category_id' => $this->kategori->id,
            'judul' => 'Buku Bebas', 'penulis' => 'X', 'stok' => 1,
        ]);

        $this->actingAs($this->admin)->delete(route('books.destroy', $buku))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('books', ['id' => $buku->id]);
    }

    public function test_nomor_anggota_harus_unik(): void
    {
        Member::create(['no_anggota' => 'AGT-0001', 'nama' => 'Ani', 'telepon' => '0811']);

        $this->actingAs($this->admin)->post(route('members.store'), [
            'no_anggota' => 'AGT-0001',
            'nama'       => 'Bagas',
            'telepon'    => '0822',
        ])->assertSessionHasErrors('no_anggota');

        $this->assertDatabaseCount('members', 1);
    }
}