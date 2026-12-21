<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Users: 1 admin, 4 petugas
        $admin = User::create([
            'name' => 'Admin Perpustakaan',
            'email' => 'admin@perpus.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $petugas = collect(['Sari', 'Budi', 'Dewi', 'Rian'])->map(
            fn ($nama) => User::create([
                'name' => 'Petugas '.$nama,
                'email' => strtolower($nama).'@perpus.test',
                'password' => Hash::make('password'),
                'role' => 'petugas',
            ])
        );

        // Categories: 5
        $categories = collect(['Fiksi', 'Sains', 'Sejarah', 'Teknologi', 'Anak-anak'])
            ->map(fn ($nama) => Category::create(['nama' => $nama]));

        // Books: 10
        $judul = [
            ['Laskar Pelangi', 'Andrea Hirata'],
            ['Bumi Manusia', 'Pramoedya Ananta Toer'],
            ['Cosmos', 'Carl Sagan'],
            ['Sapiens', 'Yuval Noah Harari'],
            ['Clean Code', 'Robert C. Martin'],
            ['Pemrograman Laravel', 'Tim Pengajar'],
            ['Sejarah Indonesia Modern', 'M.C. Ricklefs'],
            ['Dongeng Nusantara', 'Tim Penulis'],
            ['Fisika Dasar', 'Halliday'],
            ['Negeri 5 Menara', 'Ahmad Fuadi'],
        ];

        $books = collect($judul)->map(fn ($b, $i) => Book::create([
            'category_id' => $categories[$i % 5]->id,
            'judul' => $b[0],
            'penulis' => $b[1],
            'stok' => 5,
        ]));

        // Members: 5
        $members = collect(['Ani', 'Bagas', 'Citra', 'Dimas', 'Eka'])->map(
            fn ($nama, $i) => Member::create([
                'no_anggota' => 'AGT-'.str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'nama' => $nama,
                'telepon' => '08123456'.str_pad($i, 4, '0', STR_PAD_LEFT),
            ])
        );

        // Loans: 5 (3 dipinjam, 2 dikembalikan)
        foreach ($members as $i => $member) {
            $pinjam = now()->subDays(10 - $i);
            $kembali = $i >= 3;

            $loan = Loan::create([
                'member_id' => $member->id,
                'user_id' => $petugas[$i % 4]->id,
                'tgl_pinjam' => $pinjam,
                'tgl_jatuh_tempo' => $pinjam->copy()->addDays(7),
                'tgl_kembali' => $kembali ? $pinjam->copy()->addDays(9) : null,
                'status' => $kembali ? 'dikembalikan' : 'dipinjam',
                'denda' => $kembali ? 2000 : 0,
            ]);

            $loan->books()->attach([$books[$i]->id, $books[$i + 5]->id]);

            if (! $kembali) {
                $books[$i]->decrement('stok');
                $books[$i + 5]->decrement('stok');
            }
        }
    }
}