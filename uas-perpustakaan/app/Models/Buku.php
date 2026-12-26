<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'buku';

    // kolom yang boleh diisi massal via create()/update()
    protected $fillable = [
    'kategori_id',
    'kode_buku',
    'judul',
    'tahun_terbit',
    'stok',
    'rak',
];


    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }
}
