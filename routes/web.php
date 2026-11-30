<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MobilController;
use Illuminate\Support\Facades\Route;

// Sementara diarahkan ke login (nanti Fase 4 diganti Katalog Publik)
Route::get('/', function () {
    return redirect()->route('login');
});

// Halaman tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.proses');
});

// Halaman internal (wajib login & akun aktif)
Route::middleware(['auth', 'aktif'])->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // === FASE 3A: INVENTARIS MOBIL (Pemilik & Karyawan) ===
    Route::get('/mobil', [MobilController::class, 'index'])->name('mobil.index');
    Route::get('/mobil/tambah', [MobilController::class, 'create'])->name('mobil.create');
    Route::post('/mobil', [MobilController::class, 'store'])->name('mobil.store');
    Route::get('/mobil/{mobil}', [MobilController::class, 'show'])->name('mobil.show');
    Route::get('/mobil/{mobil}/edit', [MobilController::class, 'edit'])->name('mobil.edit');
    Route::put('/mobil/{mobil}', [MobilController::class, 'update'])->name('mobil.update');

    // Kelola Status & Foto Mobil (Pemilik & Karyawan)
    Route::patch('/mobil/{mobil}/status', [MobilController::class, 'updateStatus'])->name('mobil.updateStatus');
    Route::post('/mobil/{mobil}/foto', [MobilController::class, 'storeFoto'])->name('mobil.foto.store');
    Route::patch('/mobil/{mobil}/foto/{foto}/utama', [MobilController::class, 'setFotoUtama'])->name('mobil.foto.utama');

    // === AREA KHUSUS PEMILIK (Hapus Data & Menu Manajemen) ===
    Route::middleware('role:pemilik')->group(function () {
        Route::delete('/mobil/{mobil}', [MobilController::class, 'destroy'])->name('mobil.destroy');
        Route::delete('/mobil/{mobil}/foto/{foto}', [MobilController::class, 'destroyFoto'])->name('mobil.foto.destroy');
    });
});