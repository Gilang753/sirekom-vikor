<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin 1
        User::updateOrCreate(
            ['email' => 'admin1@gmail.com'], // Cek apakah email ini sudah ada
            [
                'name' => 'Admin Utama',
                'password' => Hash::make('admin1'), // Pastikan password di-hash
                'role' => 'admin', // Role diset sebagai admin
            ]
        );

        // Admin 2
        User::updateOrCreate(
            ['email' => 'admin2@gmail.com'],
            [
                'name' => 'Admin Pengelola',
                'password' => Hash::make('admin2'),
                'role' => 'admin',
            ]
        );
    }
}