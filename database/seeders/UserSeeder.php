<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Admin
        User::create([
            'nama_lengkap' => 'Admin Raja',
            'id_admin'     => 'ADMIN001',
            'email'        => 'admin@gmail.com',
            'password'     => Hash::make('password'),
            'nomor_hp'     => '081234567890',
            'role'         => 'admin',
        ]);

        // User biasa
        User::create([
            'nama_lengkap' => 'User Biasa',
            'id_admin'     => null,
            'email'        => 'user@gmail.com',
            'password'     => Hash::make('password'),
            'nomor_hp'     => '089876543210',
            'role'         => 'user',
        ]);
    }
}