<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\Book;
use App\Models\Peminjaman;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Data Anggota
        Anggota::create(['nama' => 'Ani']);
        Anggota::create(['nama' => 'Budi']);
        Anggota::create(['nama' => 'Citra']);

        // Data Buku
        Book::create(['judul' => 'Pemrograman Web']);
        Book::create(['judul' => 'Basis Data']);

        // Data Peminjaman
        Peminjaman::create([
            'anggota_id' => 1,
            'buku_id' => 1,
            'tanggal_pinjam' => '2026-12-01'
        ]);

        Peminjaman::create([
            'anggota_id' => 1,
            'buku_id' => 2,
            'tanggal_pinjam' => '2026-12-02'
        ]);

        Peminjaman::create([
            'anggota_id' => 2,
            'buku_id' => 2,
            'tanggal_pinjam' => '2026-12-03'
        ]);
    }
}
