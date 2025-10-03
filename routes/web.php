<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;

// ========== AUTH ==========
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ========== DASHBOARD ==========
Route::middleware('auth')->group(function () {

    // User dashboard
    Route::get('/', [UserController::class, 'dashboard'])->name('user.dashboard');

    // Hanya Admin yang boleh akses (gunakan middleware isAdmin)
    Route::middleware('Admin')->group(function () {
        Route::get('/admin/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');

        // CRUD Data (Admin saja)
        Route::resource('users', UserController::class);
        Route::resource('karyawan', KaryawanController::class);
        Route::resource('absensi', AbsensiController::class);
    });
});
