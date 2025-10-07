<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Absensi;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class UserController extends Controller
{
    /**
     * 🏠 Dashboard User
     */
    public function dashboard()
    {
        $user = auth()->user();
        
        // Inisialisasi semua variabel dengan nilai default
        $totalKehadiran = 0;
        $sudahAbsenHariIni = false;
        $totalKaryawan = 0;
        $absenHariIni = null;
        $statusHariIni = 'belum_absen';
        $warnaStatus = 'secondary';
        $iconStatus = 'fa-times-circle';
        $menitTerlambat = 0;

        if (!$user->karyawan) {
            return view('userr.dashboard', compact(
                'totalKehadiran',
                'sudahAbsenHariIni', 
                'totalKaryawan',
                'absenHariIni',
                'statusHariIni',
                'warnaStatus',
                'iconStatus',
                'menitTerlambat'
            ))->with('error', 'Data karyawan tidak ditemukan');
        }

        // Hitung total kehadiran (hadir + terlambat)
        $totalKehadiran = Absensi::where('karyawan_id', $user->karyawan->id)
            ->whereIn('status', ['hadir', 'terlambat'])
            ->count();

        // Cari absensi hari ini
        $absenHariIni = Absensi::where('karyawan_id', $user->karyawan->id)
            ->whereDate('tanggal', now()->toDateString())
            ->first();

        $sudahAbsenHariIni = !is_null($absenHariIni);
        $totalKaryawan = Karyawan::count();

        // Tentukan status hari ini
        if ($sudahAbsenHariIni) {
            if ($absenHariIni->status == 'terlambat') {
                $statusHariIni = 'terlambat';
                $warnaStatus = 'danger';
                $iconStatus = 'fa-exclamation-triangle';
                $menitTerlambat = $absenHariIni->menit_terlambat ?? 0;
            } else {
                $statusHariIni = 'hadir';
                $warnaStatus = 'success';
                $iconStatus = 'fa-check-circle';
            }
        }

        return view('userr.dashboard', compact(
            'totalKehadiran',
            'sudahAbsenHariIni',
            'totalKaryawan',
            'absenHariIni',
            'statusHariIni',
            'warnaStatus',
            'iconStatus',
            'menitTerlambat'
        ));
    }

    /**
     * 💾 Simpan Absensi Masuk dengan Status Terlambat
     */
    public function storeAbsensi(Request $request)
    {
        $user = auth()->user();
        
        if (!$user->karyawan) {
            return back()->with('error', 'Data karyawan tidak ditemukan.');
        }

        // Cek apakah sudah absen hari ini
        $absenHariIni = Absensi::where('karyawan_id', $user->karyawan->id)
            ->whereDate('tanggal', now()->toDateString())
            ->first();

        if ($absenHariIni) {
            return back()->with('error', 'Anda sudah melakukan absen masuk hari ini.');
        }

        // Tentukan status berdasarkan waktu
        $jamMasuk = now();
        $batasNormal = Carbon::createFromTime(8, 0, 0);  // Jam 08:00
        $status = 'hadir';
        $menitTerlambat = 0;

        if ($jamMasuk->gt($batasNormal)) {
            $status = 'terlambat';
            $menitTerlambat = $jamMasuk->diffInMinutes($batasNormal);
        }

        // Simpan data absensi
        Absensi::create([
            'karyawan_id' => $user->karyawan->id,
            'tanggal' => now()->toDateString(),
            'jam_masuk' => $jamMasuk->format('H:i:s'),
            'status' => $status,
            'keterangan' => $request->keterangan,
            'tanda_tangan' => $request->tanda_tangan,
            'menit_terlambat' => $menitTerlambat,
        ]);

        if ($status === 'terlambat') {
            $message = "Absen masuk berhasil disimpan. <strong class='text-danger'>Status: TERLAMBAT</strong> - Terlambat $menitTerlambat menit";
        } else {
            $message = "Absen masuk berhasil disimpan. <strong class='text-success'>Status: TEPAT WAKTU</strong>";
        }

        return redirect()->route('user.dashboard')->with('success', $message);
    }

    /**
     * 🏠 Absen Pulang
     */
    public function checkoutAbsensi(Request $request)
    {
        $user = auth()->user();
        
        if (!$user->karyawan) {
            return back()->with('error', 'Data karyawan tidak ditemukan.');
        }

        // Cari absensi hari ini
        $absenHariIni = Absensi::where('karyawan_id', $user->karyawan->id)
            ->whereDate('tanggal', now()->toDateString())
            ->first();

        if (!$absenHariIni) {
            return back()->with('error', 'Anda belum melakukan absen masuk hari ini.');
        }

        if ($absenHariIni->jam_pulang) {
            return back()->with('error', 'Anda sudah melakukan absen pulang hari ini.');
        }

        // Update jam pulang
        $absenHariIni->update([
            'jam_pulang' => now()->format('H:i:s'),
            'keterangan_pulang' => $request->keterangan_pulang,
        ]);

        return redirect()->route('user.dashboard')->with('success', 'Absen pulang berhasil disimpan.');
    }

    // ... method lainnya ...
}