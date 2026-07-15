<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alamat extends Model
{
    use HasFactory;

    protected $table = 'alamat';

    // Sesuaikan dengan nama kolom di database Anda
    protected $fillable = [
        'id_pengguna',
        'label',
        'penerima',
        'telepon',
        'alamat_lengkap',
        'kota',
        'kode_pos',
        'is_utama'
    ];
}
