<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Anggota
        User::create([
            'name' => 'Anggota Biasa',
            'email' => 'anggota@example.com',
            'password' => Hash::make('password123'),
            'role' => 'anggota',
        ]);
    }
}
