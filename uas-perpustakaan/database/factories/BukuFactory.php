<?php

namespace Database\Factories;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Buku>
 */
class BukuFactory extends Factory
{
    protected $model = Buku::class;

    public function definition(): array
    {
        //Biar Masuk akal & tidak keluar konteks kategori

        $kategori = Kategori::inRandomOrder()->first();

        $judul = [
            1 => ['Sejarah Indonesia', 'Sejarah Peradaban Dunia'],
            2 => ['Pengantar Ilmu Pendidikan', 'Metode Belajar Efektif'],
            3 => ['Ensiklopedia Ilmu Pengetahuan', 'Mengenal Alam Semesta'],
            4 => ['Perjalanan ke Planet Mars', 'Ekspedisi Galaksi'],
            5 => ['Dunia Kerajaan Ajaib', 'Petualangan Negeri Fantasi'],
            6 => ['Laut Bercerita', 'Laskar Pelangi'],
            7 => ['Petualangan Si Juki', 'Doraemon'],
            8 => ['Biografi B.J. Habibie', 'Kisah Hidup Albert Einstein'],
            9 => ['Filsafat Manusia', 'Dunia Sophie'],
            10 => ['Pengantar Ilmu Hukum', 'Dasar-Dasar Hukum Indonesia'],
            11 => ['Kisah Si Kancil', 'Dongeng Sebelum Tidur'],
            12 => ['Teknologi Masa Depan', 'Dasar-Dasar Komputer'],
            13 => ['Pengantar Ilmu Sastra', 'Apresiasi Karya Sastra'],
            14 => ['Ensiklopedia Dunia', 'Kamus Pengetahuan Umum'],
        ];

        return [
            'kategori_id' => $kategori->id,
            'kode_buku' => strtoupper(fake()->unique()->bothify('#?#?#-#?#?-?##?-#?#?')),
            'judul' =>  fake()->randomElement($judul[$kategori->id]),
            'tahun_terbit' => $this->faker->numberBetween(2000, 2026),
            'stok' => $this->faker->numberBetween(10, 100),
            'rak' => 'Rak ' . fake()->randomElement(['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I'])
        ];
    }
}
