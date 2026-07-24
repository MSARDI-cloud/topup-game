<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin
        User::create([
            'name' => 'Admin GameTopUp',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password123'),
            'is_admin' => true,
        ]);

        // 2. Akun User Biasa
        User::create([
            'name' => 'User Player',
            'email' => 'user@gmail.com',
            'password' => Hash::make('password123'),
            'is_admin' => false,
        ]);
    }
}