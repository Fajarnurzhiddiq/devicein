<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Insert Data Roles
        Role::insert([
            ['id' => 1, 'role_name' => 'admin', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'role_name' => 'user', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 2. Insert Data Admin ke tabel Users
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin1'), // Hash::make WAJIB digunakan untuk mengenkripsi password
            'role_id' => 1, // 1 = Admin
            'profil_picture' => 'default.jpg'
        ]);
    }
}
