<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DaftarAtk extends Model
{
    protected $table = 'atk';
    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'merek',
        'harga',
        'stok',
        'warna',
        'deskripsi',
        'Gambar'
    ];
}
