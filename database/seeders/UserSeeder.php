<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Gunakan updateOrCreate untuk menghindari duplikasi email
        User::updateOrCreate(
            ['email' => 'irham@example.com'],
            [
                'name' => 'Irham Maulana',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ]
        );

        User::updateOrCreate(
            ['email' => 'hrd@example.com'],
            [
                'name' => 'Admin HRD',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        // Optional: Tambah user contoh lainnya
        User::updateOrCreate(
            ['email' => 'bayu@example.com'],
            [
                'name' => 'Bayu Resnadi',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ]
        );

        User::updateOrCreate(
            ['email' => 'manager@example.com'],
            [
                'name' => 'Manager IT',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );
    }
}