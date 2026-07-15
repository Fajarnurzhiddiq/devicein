<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kontak extends Model
{
    use HasFactory;

    // Beritahu Laravel nama tabel yang benar
    protected $table = 'kontak';

    // Kolom yang diizinkan untuk diisi (Mass Assignment)
    protected $fillable = [
        'nama',
        'email',
        'pesan'
    ];
}
