<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MobilController;
use App\Http\Controllers\MobilKeluarController;
use App\Http\Controllers\PersiapanController;
use Illuminate\Support\Facades\Route;

// === HALAMAN PUBLIK (TANPA LOGIN — WAJIB DI LUAR MIDDLEWARE AUTH) ===
Route::get('/', [KatalogController::class, 'index'])->name('katalog.index');
Route::get('/katalog/{mobil}', [KatalogController::class, 'show'])->name('katalog.show');

// === HALAMAN TAMU (BELUM LOGIN) ===
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.proses');
});

// === HALAMAN INTERNAL (WAJIB LOGIN & AKUN AKTIF) ===
Route::middleware(['auth', 'aktif'])->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Inventaris Mobil (Fase 3A)
    Route::get('/mobil', [MobilController::class, 'index'])->name('mobil.index');
    Route::get('/mobil/tambah', [MobilController::class, 'create'])->name('mobil.create');
    Route::post('/mobil', [MobilController::class, 'store'])->name('mobil.store');
    Route::get('/mobil/{mobil}', [MobilController::class, 'show'])->name('mobil.show');
    Route::get('/mobil/{mobil}/edit', [MobilController::class, 'edit'])->name('mobil.edit');
    Route::put('/mobil/{mobil}', [MobilController::class, 'update'])->name('mobil.update');
    Route::patch('/mobil/{mobil}/status', [MobilController::class, 'updateStatus'])->name('mobil.updateStatus');
    Route::post('/mobil/{mobil}/foto', [MobilController::class, 'storeFoto'])->name('mobil.foto.store');
    Route::patch('/mobil/{mobil}/foto/{foto}/utama', [MobilController::class, 'setFotoUtama'])->name('mobil.foto.utama');

    // Servis / Persiapan Mobil (Fase 3B)
    Route::get('/persiapan', [PersiapanController::class, 'index'])->name('persiapan.index');
    Route::get('/persiapan/tambah', [PersiapanController::class, 'create'])->name('persiapan.create');
    Route::post('/persiapan', [PersiapanController::class, 'store'])->name('persiapan.store');
    Route::get('/persiapan/{persiapan}', [PersiapanController::class, 'show'])->name('persiapan.show');
    Route::patch('/persiapan/{persiapan}/selesai', [PersiapanController::class, 'selesai'])->name('persiapan.selesai');
    Route::post('/persiapan/{persiapan}/detail', [PersiapanController::class, 'storeDetail'])->name('persiapan.detail.store');

    // Mobil Keluar (Fase 3B)
    Route::get('/mobil-keluar', [MobilKeluarController::class, 'index'])->name('mobil-keluar.index');
    Route::get('/mobil-keluar/tambah', [MobilKeluarController::class, 'create'])->name('mobil-keluar.create');
    Route::post('/mobil-keluar', [MobilKeluarController::class, 'store'])->name('mobil-keluar.store');
    Route::get('/mobil-keluar/{mobilKeluar}/edit', [MobilKeluarController::class, 'edit'])->name('mobil-keluar.edit');
    Route::put('/mobil-keluar/{mobilKeluar}', [MobilKeluarController::class, 'update'])->name('mobil-keluar.update');

    // Area Khusus Pemilik (Hapus Data)
    Route::middleware('role:pemilik')->group(function () {
        Route::delete('/mobil/{mobil}', [MobilController::class, 'destroy'])->name('mobil.destroy');
        Route::delete('/mobil/{mobil}/foto/{foto}', [MobilController::class, 'destroyFoto'])->name('mobil.foto.destroy');

        Route::delete('/persiapan/{persiapan}', [PersiapanController::class, 'destroy'])->name('persiapan.destroy');
        Route::delete('/persiapan/{persiapan}/detail/{detail}', [PersiapanController::class, 'destroyDetail'])->name('persiapan.detail.destroy');

        Route::delete('/mobil-keluar/{mobilKeluar}', [MobilKeluarController::class, 'destroy'])->name('mobil-keluar.destroy');
    });
});