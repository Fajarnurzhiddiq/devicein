<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Keranjang extends Model
{
    use HasFactory;

    protected $table = 'keranjang';

    // Karena tabel Anda tidak menggunakan created_at dan updated_at, tambahkan ini:
    public $timestamps = false;

    protected $fillable = [
        'id_pengguna',
        'id_produk',
        'jumlah'
    ];

    // Relasi ke tabel Produk (Satu item keranjang memiliki satu produk)
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id');
    }
}
