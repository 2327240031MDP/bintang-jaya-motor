<?php

use App\Http\Controllers\AgingStockController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FormulirController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\MobilController;
use App\Http\Controllers\MobilKeluarController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\PersiapanController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// === FASE 4 & 5: HALAMAN PUBLIK (TANPA LOGIN) ===
Route::get('/', [KatalogController::class, 'index'])->name('katalog.index');
Route::get('/katalog/{mobil}', [KatalogController::class, 'show'])->name('katalog.show');

Route::get('/katalog/{mobil}/minat-beli', [FormulirController::class, 'createMinatBeli'])
    ->name('formulir.minat.create');

Route::post('/katalog/{mobil}/minat-beli', [FormulirController::class, 'storeMinatBeli'])
    ->middleware('throttle:10,1')
    ->name('formulir.minat.store');

Route::get('/penawaran-jual', [FormulirController::class, 'createPenawaran'])
    ->name('formulir.penawaran.create');

Route::post('/penawaran-jual', [FormulirController::class, 'storePenawaran'])
    ->middleware('throttle:10,1')
    ->name('formulir.penawaran.store');

Route::get('/lanjut-whatsapp', [FormulirController::class, 'lanjut'])
    ->name('formulir.lanjut');

// === HALAMAN TAMU (BELUM LOGIN) ===
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.proses');
});

// === HALAMAN INTERNAL (WAJIB LOGIN & AKUN AKTIF) ===
Route::middleware(['auth', 'aktif'])->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // === FASE 3A: INVENTARIS MOBIL ===
    Route::get('/mobil', [MobilController::class, 'index'])->name('mobil.index');
    Route::get('/mobil/tambah', [MobilController::class, 'create'])->name('mobil.create');
    Route::post('/mobil', [MobilController::class, 'store'])->name('mobil.store');
    Route::get('/mobil/{mobil}', [MobilController::class, 'show'])->name('mobil.show');
    Route::get('/mobil/{mobil}/edit', [MobilController::class, 'edit'])->name('mobil.edit');
    Route::put('/mobil/{mobil}', [MobilController::class, 'update'])->name('mobil.update');
    Route::patch('/mobil/{mobil}/status', [MobilController::class, 'updateStatus'])->name('mobil.updateStatus');
    Route::post('/mobil/{mobil}/foto', [MobilController::class, 'storeFoto'])->name('mobil.foto.store');
    Route::patch('/mobil/{mobil}/foto/{foto}/utama', [MobilController::class, 'setFotoUtama'])->name('mobil.foto.utama');

    // === FASE 3B: SERVIS / PERSIAPAN MOBIL ===
    Route::get('/persiapan', [PersiapanController::class, 'index'])->name('persiapan.index');
    Route::get('/persiapan/tambah', [PersiapanController::class, 'create'])->name('persiapan.create');
    Route::post('/persiapan', [PersiapanController::class, 'store'])->name('persiapan.store');
    Route::get('/persiapan/{persiapan}', [PersiapanController::class, 'show'])->name('persiapan.show');
    Route::patch('/persiapan/{persiapan}/selesai', [PersiapanController::class, 'selesai'])->name('persiapan.selesai');
    Route::post('/persiapan/{persiapan}/detail', [PersiapanController::class, 'storeDetail'])->name('persiapan.detail.store');

    // === FASE 3B: MOBIL KELUAR ===
    Route::get('/mobil-keluar', [MobilKeluarController::class, 'index'])->name('mobil-keluar.index');
    Route::get('/mobil-keluar/tambah', [MobilKeluarController::class, 'create'])->name('mobil-keluar.create');
    Route::post('/mobil-keluar', [MobilKeluarController::class, 'store'])->name('mobil-keluar.store');
    Route::get('/mobil-keluar/{mobilKeluar}/edit', [MobilKeluarController::class, 'edit'])->name('mobil-keluar.edit');
    Route::put('/mobil-keluar/{mobilKeluar}', [MobilKeluarController::class, 'update'])->name('mobil-keluar.update');

    // === FASE 6: PANTAU AGING STOCK ===
    Route::get('/aging-stock', [AgingStockController::class, 'index'])->name('aging-stock.index');

    // === FASE 7: DATA MINAT & PENAWARAN ===
    Route::get('/pengajuan', [PengajuanController::class, 'index'])->name('pengajuan.index');
    Route::get('/pengajuan/{pengajuan}', [PengajuanController::class, 'show'])->name('pengajuan.show');
    Route::patch('/pengajuan/{pengajuan}/status', [PengajuanController::class, 'updateStatus'])->name('pengajuan.updateStatus');

    // === AREA KHUSUS PEMILIK ===
    Route::middleware('role:pemilik')->group(function () {
        Route::delete('/mobil/{mobil}', [MobilController::class, 'destroy'])->name('mobil.destroy');
        Route::delete('/mobil/{mobil}/foto/{foto}', [MobilController::class, 'destroyFoto'])->name('mobil.foto.destroy');

        Route::delete('/persiapan/{persiapan}', [PersiapanController::class, 'destroy'])->name('persiapan.destroy');
        Route::delete('/persiapan/{persiapan}/detail/{detail}', [PersiapanController::class, 'destroyDetail'])->name('persiapan.detail.destroy');

        Route::delete('/mobil-keluar/{mobilKeluar}', [MobilKeluarController::class, 'destroy'])->name('mobil-keluar.destroy');
        Route::delete('/pengajuan/{pengajuan}', [PengajuanController::class, 'destroy'])->name('pengajuan.destroy');

        // === FASE 8: LAPORAN OPERASIONAL NON-FINANSIAL ===
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');

        // === FINISHING: DATA MASTER (MEREK & KATEGORI) ===
        Route::get('/master-data', [MasterDataController::class, 'index'])->name('master.index');
        Route::post('/master-data/merek', [MasterDataController::class, 'storeMerek'])->name('master.merek.store');
        Route::put('/master-data/merek/{merek}', [MasterDataController::class, 'updateMerek'])->name('master.merek.update');
        Route::delete('/master-data/merek/{merek}', [MasterDataController::class, 'destroyMerek'])->name('master.merek.destroy');
        Route::post('/master-data/kategori', [MasterDataController::class, 'storeKategori'])->name('master.kategori.store');
        Route::put('/master-data/kategori/{kategori}', [MasterDataController::class, 'updateKategori'])->name('master.kategori.update');
        Route::delete('/master-data/kategori/{kategori}', [MasterDataController::class, 'destroyKategori'])->name('master.kategori.destroy');

        // === FASE 6: PENGATURAN SISTEM ===
        Route::get('/pengaturan', [PengaturanController::class, 'edit'])->name('pengaturan.edit');
        Route::put('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');

        // === FASE 9: KELOLA AKUN PENGGUNA ===
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/tambah', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::patch('/users/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('users.toggleActive');
    });
});