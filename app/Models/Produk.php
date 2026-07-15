<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    // Beritahu Laravel untuk menggunakan tabel 'produk', bukan 'produks'
    protected $table = 'produk';

    // Sekalian kita tambahkan fillable agar nanti mudah saat membuat fitur tambah produk
    protected $fillable = [
        'nama',
        'harga',
        'stok',
        'kategori',
        'deskripsi',
        'spesifikasi',
        'gambar_produk'
    ];
}
