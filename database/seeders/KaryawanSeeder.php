<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Karyawan;
use Illuminate\Support\Facades\Hash;

class KaryawanSeeder extends Seeder
{
    public function run(): void
    {
        // Buat contoh user jika belum ada
        if (User::count() === 0) {
            User::create([
                'name' => 'Bayu Resnadi',
                'email' => 'bayu@example.com',
                'password' => Hash::make('password123'),
            ]);
            User::create([
                'name' => 'Admin HRD',
                'email' => 'hrd@example.com',
                'password' => Hash::make('password123'),
            ]);
        }

        // Untuk setiap user, buat karyawan jika belum ada
        User::all()->each(function ($user) {
            if (!$user->karyawan) {
                $nip = 'EMP' . str_pad($user->id, 3, '0', STR_PAD_LEFT);

                // gunakan relasi ->create sehingga user_id otomatis terisi
                $user->karyawan()->create([
                    'nip'       => $nip,
                    'jabatan'   => 'Staff',
                    'departemen'=> 'IT',
                ]);
            }
        });
    }
}
