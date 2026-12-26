<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{

    public function run(): void
    {
        Kategori::create(['nama_kategori' => 'Sejarah']);
        Kategori::create(['nama_kategori' => 'Pendidikan']);
        Kategori::create(['nama_kategori' => 'Ilmu Pengetahuan']);
        Kategori::create(['nama_kategori' => 'Fiksi Ilmiah']);
        Kategori::create(['nama_kategori' => 'Fantasi']);
        Kategori::create(['nama_kategori' => 'Novel']);
        Kategori::create(['nama_kategori' => 'Komik']);
        Kategori::create(['nama_kategori' => 'Biografi']);
        Kategori::create(['nama_kategori' => 'Filsafat']);
        Kategori::create(['nama_kategori' => 'Hukum']);
        Kategori::create(['nama_kategori' => 'Dongeng']);
        Kategori::create(['nama_kategori' => 'Teknologi']);
        Kategori::create(['nama_kategori' => 'Sastra']);
        Kategori::create(['nama_kategori' => 'Referensi']);
    }
}
