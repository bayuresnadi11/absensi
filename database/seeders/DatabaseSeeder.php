<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            KaryawanSeeder::class,  // seeder karyawan jalan duluan
            AbsensiSeeder::class,   // baru absensi masuk
            UserSeeder::class,

        ]);
    }
}
