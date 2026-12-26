<?php

namespace Database\Seeders;

use App\Models\Buku;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        // 4 data contoh + 20 data acak dari factory
        Buku::create([
            'kategori_id' => 1,
            'kode_buku' => 'AB12-3C4D-E56F-7G8H',
            'judul' => 'Sejarah Peradaban Dunia',
            'tahun_terbit' => 2020,
            'stok' => 25,
            'rak' => 'Rak A',
        ]);

        Buku::create([
            'kategori_id' => 2,
            'kode_buku' => 'CD34-5E6F-G78H-9J0K',
            'judul' => 'Dasar-Dasar Ilmu Pengetahuan',
            'tahun_terbit' => 2022,
            'stok' => 15,
            'rak' => 'Rak B',
        ]);

        Buku::create([
            'kategori_id' => 3,
            'kode_buku' => 'EF56-7G8H-J90K-1L2M',
            'judul' => 'Petualangan di Negeri Fantasi',
            'tahun_terbit' => 2021,
            'stok' => 30,
            'rak' => 'Rak C',
        ]);

        Buku::create([
            'kategori_id' => 8,
            'kode_buku' => 'GH78-9J0K-L12M-3N4P',
            'judul' => 'Biografi Tokoh Dunia',
            'tahun_terbit' => 2019,
            'stok' => 10,
            'rak' => 'Rak D',
        ]);

        Buku::factory(20)->create();
    }
}