<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;

    protected $table = 'pesanan';
    public $timestamps = false; // Karena menggunakan dibuat_pada manual

    protected $fillable = [
        'id_pengguna',
        'id_alamat',
        'total_harga',
        'metode_pembayaran',
        'status_pesanan',
        'metode_pengiriman',
        'dibuat_pada'
    ];

    public function detailPesanan()
    {
        return $this->hasMany(DetailPesanan::class, 'id_pesanan', 'id');
    }

    public function alamat()
    {
        return $this->belongsTo(Alamat::class, 'id_alamat', 'id');
    }

    public function pengguna()
    {
        return $this->belongsTo(User::class, 'id_pengguna', 'id');
    }
}
