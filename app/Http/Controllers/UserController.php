<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    // Arahkan root/dashboard ke daftar users
    public function dashboard()
    {
        return redirect()->route('users.index');
    }

    // Tampilkan daftar user (support search + pagination, urut berdasarkan id asc)
    public function index(Request $request)
    {
        $q = $request->query('q');

        $query = User::query();

        if ($q) {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%");
            });
        }

        $users = $query->orderBy('id', 'asc')
                       ->paginate(10)
                       ->withQueryString();

        return view('user.user', compact('users'));
    }

    // Simpan user baru
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role'     => 'required|in:admin,user', // ✅ validasi role
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('_modal', 'create');
        }

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role, // ✅ simpan role
        ]);

        return redirect()->route('users.index')
                         ->with('success', 'User berhasil ditambahkan.')
                         ->with('highlight', $user->id);
    }

    // Update user
    public function update(Request $request, User $user)
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,'.$user->id,
            'password' => 'nullable|min:6',
            'role'     => 'required|in:admin,user', // ✅ validasi role
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('open_edit', $user->id);
        }

        $data = $request->only(['name', 'email', 'role']); // ✅ role ikut diupdate
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('users.index')
                         ->with('success', 'User berhasil diperbarui.')
                         ->with('highlight', $user->id);
    }

    // Hapus user
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('users.index')
                         ->with('success', 'User berhasil dihapus.');
    }
}
