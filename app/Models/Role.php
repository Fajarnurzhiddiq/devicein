<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    // Pastikan nama tabelnya tepat
    protected $table = 'roles';

    // Kolom yang diizinkan untuk diisi massal
    protected $fillable = [
        'role_name',
    ];

    /**
     * Relasi ke model User
     * Satu Role (misal: Admin) bisa dimiliki oleh banyak User
     */
    public function users()
    {
        return $this->hasMany(User::class, 'role_id');
    }
}
