<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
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

    // Area khusus Pemilik (uji coba hak akses)
    Route::middleware('role:pemilik')->group(function () {
        Route::get('/tes-khusus-pemilik', function () {
            return 'Berhasil! Halaman ini hanya bisa diakses oleh Pemilik.';
        })->name('tes.pemilik');
    });
});