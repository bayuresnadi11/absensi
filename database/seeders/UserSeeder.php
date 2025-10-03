<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Irham maulana',
            'email' => 'irham@example.com',
            'password' => Hash::make('password123'),
            'role' => 'user', // 👈 default user biasa
        ]);

        User::create([
            'name' => 'Admin HRD',
            'email' => 'hrd@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin', // 👈 ini admin
        ]);
    }
}
