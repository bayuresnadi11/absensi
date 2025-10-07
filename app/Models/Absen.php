<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absen extends Model
{
    // Table name harus sama dengan migration
    protected $table = 'absens';

    protected $fillable = [
        'user_id',
        'karyawan_id',
        'tanggal',
        'status',
        'jam_masuk',
        'jam_pulang',
        'keterangan',
        'keterangan_pulang',
        'tanda_tangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Karyawan (optional, kalau ada tabel karyawans)
    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class);
    }
}
