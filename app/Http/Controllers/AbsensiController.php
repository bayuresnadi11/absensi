<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AbsensiController extends Controller
{
    /**
     * Tampilkan daftar absensi (search + pagination)
     */
    public function index(Request $request)
    {
        $q = $request->query('q');

        $query = Absensi::with(['karyawan.user']);

        if ($q) {
            $query->where(function ($sub) use ($q) {
                $sub->where('tanggal', 'like', "%{$q}%")
                    ->orWhere('status', 'like', "%{$q}%")
                    ->orWhereHas('karyawan', function ($k) use ($q) {
                        $k->where('nip', 'like', "%{$q}%")
                            ->orWhere('jabatan', 'like', "%{$q}%")
                            ->orWhereHas('user', function ($u) use ($q) {
                                $u->where('name', 'like', "%{$q}%")
                                    ->orWhere('email', 'like', "%{$q}%");
                            });
                    });
            });
        }

        $absensis = $query->orderBy('updated_at', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        // Untuk form select karyawan
        $karyawan = Karyawan::with('user')->orderBy('nip')->get();

        return view('absensi.absensi', compact('absensis', 'karyawan'));
    }

    /**
     * Simpan absensi baru
     */
    public function store(Request $request)
    {
        // Normalisasi input: ubah titik jadi ":" dan tangani input kosong
        $request->merge([
            'jam_masuk'  => $request->filled('jam_masuk') && $request->jam_masuk !== '' ? str_replace('.', ':', trim($request->jam_masuk)) : null,
            'jam_pulang' => $request->filled('jam_pulang') && $request->jam_pulang !== '' ? str_replace('.', ':', trim($request->jam_pulang)) : null,
        ]);

        $validator = Validator::make($request->all(), [
            'karyawan_id' => 'required|exists:karyawan,id',
            'tanggal'     => 'required|date',
            'status'      => 'required|in:Hadir,Izin,Sakit,Alpha',
            'jam_masuk'   => 'nullable|date_format:H:i',
            'jam_pulang'  => 'nullable|date_format:H:i|after:jam_masuk',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput()->with('_modal', 'create');
        }

        $abs = Absensi::create([
            'karyawan_id' => $request->karyawan_id,
            'tanggal'     => $request->tanggal,
            'status'      => $request->status,
            'jam_masuk'   => $request->jam_masuk,
            'jam_pulang'  => $request->jam_pulang,
        ]);

        return redirect()->route('absensi.index')
            ->with('success', 'Absensi berhasil ditambahkan.')
            ->with('highlight', $abs->id);
    }

    /**
     * Update absensi
     */
    public function update(Request $request, Absensi $absensi)
{
    // helper untuk menormalisasi berbagai input waktu jadi "HH:MM" atau null
    $normalizeTime = function ($t) {
        if ($t === null) return null;
        $t = trim($t);
        if ($t === '') return null;

        // ganti titik jadi titik dua
        $t = str_replace('.', ':', $t);

        // jika ada detik, hapus detik (15:00:00 -> 15:00)
        if (preg_match('/^\d{1,2}:\d{2}:\d{2}$/', $t)) {
            $parts = explode(':', $t);
            return sprintf('%02d:%02d', (int)$parts[0], (int)$parts[1]);
        }

        // jika sudah format H:MM atau HH:MM
        if (preg_match('/^\d{1,2}:\d{2}$/', $t)) {
            $parts = explode(':', $t);
            return sprintf('%02d:%02d', (int)$parts[0], (int)$parts[1]);
        }

        // fallback: kembalikan sebagaimana adanya (validator akan menolak jika tidak match)
        return $t;
    };

    // Normalisasi sebelum validasi
    $request->merge([
        'jam_masuk'  => $normalizeTime($request->jam_masuk),
        'jam_pulang' => $normalizeTime($request->jam_pulang),
    ]);

    // aturan dasar
    $rules = [
        'karyawan_id' => 'required|exists:karyawan,id',
        'tanggal'     => 'required|date',
        'status'      => 'required|in:Hadir,Izin,Sakit,Alpha',
        'jam_masuk'   => 'nullable|date_format:H:i',
        'jam_pulang'  => 'nullable|date_format:H:i',
    ];

    $validator = Validator::make($request->all(), $rules);

    // terapkan after:jam_masuk hanya jika kedua field diisi (setelah normalisasi)
    $validator->sometimes('jam_pulang', 'after:jam_masuk', function ($input) {
        return !empty($input->jam_pulang) && !empty($input->jam_masuk);
    });

    if ($validator->fails()) {
        return back()
            ->withErrors($validator)
            ->withInput()
            ->with('open_edit', $absensi->id);
    }

    $absensi->update([
        'karyawan_id' => $request->karyawan_id,
        'tanggal'     => $request->tanggal,
        'status'      => $request->status,
        'jam_masuk'   => $request->jam_masuk,
        'jam_pulang'  => $request->jam_pulang,
    ]);

    return redirect()->route('absensi.index')
        ->with('success', 'Absensi berhasil diperbarui.')
        ->with('highlight', $absensi->id);
}
    /**
     * Hapus absensi
     */
    public function destroy(Absensi $absensi)
    {
        $absensi->delete();
        return redirect()->route('absensi.index')->with('success', 'Absensi berhasil dihapus.');
    }
}