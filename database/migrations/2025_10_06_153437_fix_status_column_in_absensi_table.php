<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Jika menggunakan MySQL, kita perlu menggunakan DB raw query untuk modify ENUM
        DB::statement("ALTER TABLE absensi MODIFY COLUMN status ENUM('hadir', 'terlambat', 'izin', 'sakit', 'alpha') DEFAULT 'hadir'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE absensi MODIFY COLUMN status ENUM('Hadir', 'Izin', 'Sakit', 'Alpha') DEFAULT 'Hadir'");
    }
};