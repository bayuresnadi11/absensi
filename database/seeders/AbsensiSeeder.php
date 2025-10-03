<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Absensi;

class AbsensiSeeder extends Seeder
{
    public function run(): void
    {
        Absensi::create([
            'karyawan_id' => 1,
            'tanggal'     => now()->toDateString(),
            'status'      => 'Hadir',
            'jam_masuk'  => '08:00:00',
            'jam_pulang' => '16:00:00',

        ]);

        Absensi::create([
            'karyawan_id' => 2,
            'tanggal'     => now()->toDateString(),
            'status'      => 'Izin',
            'jam_masuk'  => '08:00:00',
            'jam_pulang' => '17:00:00',

        ]);
    }
}
