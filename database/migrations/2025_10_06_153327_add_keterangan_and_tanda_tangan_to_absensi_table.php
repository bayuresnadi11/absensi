<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('absensi', function (Blueprint $table) {
            // Cek dulu apakah kolom sudah ada
            if (!Schema::hasColumn('absensi', 'keterangan')) {
                $table->string('keterangan')->nullable()->after('jam_masuk');
            }
            
            if (!Schema::hasColumn('absensi', 'keterangan_pulang')) {
                $table->string('keterangan_pulang')->nullable()->after('jam_pulang');
            }
            
            if (!Schema::hasColumn('absensi', 'tanda_tangan')) {
                $table->text('tanda_tangan')->nullable()->after('keterangan_pulang');
            }
        });
    }

    public function down(): void
    {
        Schema::table('absensi', function (Blueprint $table) {
            $table->dropColumn(['keterangan', 'keterangan_pulang', 'tanda_tangan']);
        });
    }
};