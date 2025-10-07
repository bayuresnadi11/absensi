<?php

use App\Http\Controllers\AbsenController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\KaryawanController;

/*
|--------------------------------------------------------------------------
| WEB ROUTES
|--------------------------------------------------------------------------
| Semua route aplikasi didefinisikan di sini.
| File ini akan di-load secara otomatis oleh RouteServiceProvider.
|--------------------------------------------------------------------------
*/

// ================== DEFAULT ROUTE ==================
Route::get('/', function () {
    // Jika sudah login, arahkan ke dashboard sesuai role
    if (Auth::check()) {
        return Auth::user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('userr.dashboard');
    }

    // Jika belum login, arahkan ke halaman login
    return redirect()->route('login');
});

// ================== LOGIN & REGISTER ==================
Route::middleware('guest')->group(function () {
    // Halaman Login
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    // Halaman Register
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// ================== LOGOUT ==================
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/absen', [AbsenController::class, 'store'])->name('absen.store');
Route::post('/absen/checkout', [App\Http\Controllers\AbsenController::class, 'checkout'])->name('absen.checkout');

// Dashboard user
Route::get('/dashboard', [App\Http\Controllers\UserController::class, 'dashboard'])->name('user.dashboard');

// ================== DASHBOARD & FITUR ==================
Route::middleware('auth')->group(function () {

    // 👤 Dashboard user biasa
    Route::get('/user/dashboard', [UserController::class, 'dashboard'])->name('userr.dashboard');

    // 🧑‍💼 Group admin-only
    Route::middleware('Admin')->group(function () {
        // Dashboard admin
        Route::get('/admin/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');

        // CRUD hanya untuk admin
        Route::resource('users', UserController::class);
        Route::resource('karyawan', KaryawanController::class);
        Route::resource('absensi', AbsensiController::class);
    });
});
