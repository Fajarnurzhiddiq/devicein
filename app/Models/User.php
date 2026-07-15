<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
// Wajib import class relasi yang digunakan
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Kolom yang boleh diisi secara massal (mass assignment)
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'profil_picture',
    ];

    /**
     * Kolom yang disembunyikan (misal saat data dikonversi ke JSON)
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Kolom yang otomatis di-cast ke tipe data tertentu
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ==========================================
    // RELASI DATABASE (ELOQUENT RELATIONSHIPS)
    // ==========================================

    /**
     * User belongsTo Role (Setiap User memiliki 1 Role)
     * Parameter ke-2 ('role_id') adalah nama foreign key di tabel users
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    /**
     * User hasMany Alamat (1 User bisa memiliki banyak Alamat pengiriman)
     * Parameter ke-2 ('id_pengguna') adalah nama foreign key di tabel alamat
     */
    public function alamat(): HasMany
    {
        return $this->hasMany(Alamat::class, 'id_pengguna');
    }

    /**
     * User hasMany Keranjang (1 User bisa memiliki banyak item di Keranjang)
     */
    public function keranjang(): HasMany
    {
        return $this->hasMany(Keranjang::class, 'id_pengguna');
    }

    /**
     * User hasMany Pesanan (1 User bisa memiliki banyak Riwayat Pesanan)
     */
    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'id_pengguna');
    }
}
