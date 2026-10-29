<?php

namespace Database\Seeders;

use App\Models\Buku;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Buku::create([
            'judul' => 'Laskar Pelangi',
            'harga' => 85000,
            'deskripsi' => 'Novel karya Andrea Hirata tentang perjuangan sepuluh anak di Belitung.',
        ]);

        Buku::create([
            'judul' => 'Bumi Manusia',
            'harga' => 95000,
            'deskripsi' => 'Karya sastra legendaris karangan Pramoedya Ananta Toer.',
        ]);

        Buku::create([
            'judul' => 'Filosofi Teras',
            'harga' => 75000,
            'deskripsi' => 'Buku filsafat stoisisme untuk mental tangguh karya Henry Manampiring.',
        ]);
    }
}
