<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use Illuminate\Support\Facades\Auth;

class AbsenController extends Controller
{
    public function store(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->karyawan) {
            return redirect()->back()->with('error', 'Data karyawan tidak ditemukan.');
        }

        $karyawanId = $user->karyawan->id;
        $today = now()->toDateString();
        $currentTime = now()->format('H:i:s');

        // Validasi
        $request->validate([
            'keterangan' => 'nullable|string|max:255',
            'tanda_tangan' => 'nullable|string',
        ]);

        // Cek apakah sudah absen hari ini
        $alreadyAbsen = Absensi::where('karyawan_id', $karyawanId)
            ->whereDate('tanggal', $today)
            ->exists();

        if ($alreadyAbsen) {
            return redirect()->back()->with('error', 'Anda sudah melakukan absen hari ini.');
        }

        // Tentukan status berdasarkan jam
        $status = 'hadir';
        if ($currentTime > '08:15:00') {
            $status = 'terlambat';
        }

        // Simpan absensi masuk
        Absensi::create([
            'karyawan_id' => $karyawanId,
            'user_id' => $user->id,
            'tanggal' => $today,
            'status' => $status,
            'jam_masuk' => $currentTime,
            'keterangan' => $request->keterangan,
            'tanda_tangan' => $request->tanda_tangan,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->back()->with('success', 'Absensi masuk berhasil! Status: ' . ucfirst($status));
    }

    public function checkout(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->karyawan) {
            return redirect()->back()->with('error', 'Data karyawan tidak ditemukan.');
        }

        $karyawanId = $user->karyawan->id;
        $today = now()->toDateString();
        $currentTime = now()->format('H:i:s');

        // Validasi
        $request->validate([
            'keterangan_pulang' => 'nullable|string|max:255',
        ]);

        // Cari absensi masuk hari ini
        $absenMasuk = Absensi::where('karyawan_id', $karyawanId)
            ->whereDate('tanggal', $today)
            ->first();

        if (!$absenMasuk) {
            return redirect()->back()->with('error', 'Anda belum melakukan absensi masuk hari ini.');
        }

        if ($absenMasuk->jam_pulang) {
            return redirect()->back()->with('error', 'Anda sudah melakukan absensi pulang hari ini.');
        }

        // Update absensi dengan jam pulang
        $absenMasuk->update([
            'jam_pulang' => $currentTime,
            'keterangan_pulang' => $request->keterangan_pulang,
        ]);

        return redirect()->back()->with('success', 'Absensi pulang berhasil! Jam pulang: ' . $currentTime);
    }
}