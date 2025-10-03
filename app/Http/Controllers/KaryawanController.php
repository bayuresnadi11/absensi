<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class KaryawanController extends Controller
{
    /**
     * Tampilkan daftar karyawan (search + pagination, urut by updated_at desc)
     */
    public function index(Request $request)
    {
        $q = $request->query('q');

        $query = Karyawan::with('user');

        if ($q) {
            $query->where(function ($sub) use ($q) {
                $sub->where('nip', 'like', "%{$q}%")
                    ->orWhere('jabatan', 'like', "%{$q}%")
                    ->orWhere('departemen', 'like', "%{$q}%")
                    ->orWhereHas('user', function ($u) use ($q) {
                        $u->where('name', 'like', "%{$q}%")
                          ->orWhere('email', 'like', "%{$q}%");
                    });
            });
        }

        $karyawan = $query->orderBy('updated_at', 'desc')
                           ->orderBy('created_at', 'desc')
                           ->paginate(10)
                           ->withQueryString();

        // Data users untuk opsi select (create/edit modal)
        $users = User::orderBy('name')->get();

        return view('karyawan.karyawan', compact('karyawan', 'users'));
    }

    /**
     * Simpan karyawan baru
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nip'        => 'required|string|unique:karyawan,nip',
            'user_id'    => 'nullable|exists:users,id',
            'jabatan'    => 'required|string|max:255',
            'departemen' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('_modal', 'create');
        }

        $karyawan = Karyawan::create([
            'nip'        => $request->nip,
            'user_id'    => $request->user_id ?: null,
            'jabatan'    => $request->jabatan,
            'departemen' => $request->departemen,
        ]);

        return redirect()->route('karyawan.index')
                         ->with('success', 'Karyawan berhasil ditambahkan.')
                         ->with('highlight', $karyawan->id);
    }

    /**
     * Update karyawan
     */
    public function update(Request $request, Karyawan $karyawan)
    {
        $validator = Validator::make($request->all(), [
            'nip'        => 'required|string|unique:karyawan,nip,' . $karyawan->id,
            'user_id'    => 'nullable|exists:users,id',
            'jabatan'    => 'required|string|max:255',
            'departemen' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('open_edit', $karyawan->id);
        }

        $karyawan->update([
            'nip'        => $request->nip,
            'user_id'    => $request->user_id ?: null,
            'jabatan'    => $request->jabatan,
            'departemen' => $request->departemen,
        ]);

        return redirect()->route('karyawan.index')
                         ->with('success', 'Karyawan berhasil diperbarui.')
                         ->with('highlight', $karyawan->id);
    }

    /**
     * Hapus karyawan
     */
    public function destroy(Karyawan $karyawan)
    {
        $karyawan->delete();

        return redirect()->route('karyawan.index')
                         ->with('success', 'Karyawan berhasil dihapus.');
    }
}
