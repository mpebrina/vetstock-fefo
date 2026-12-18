<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriObatController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MonitoringController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\SatuanObatController;
use App\Http\Controllers\StokMutasiController;
use App\Http\Controllers\StokObatController;
use App\Http\Controllers\UserController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function (): RedirectResponse {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware(['auth', 'active'])->group(function (): void {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('obat', ObatController::class);
    Route::resource('kategori', KategoriObatController::class);
    Route::resource('satuan', SatuanObatController::class);

    Route::prefix('stok')->name('stok.')->group(function (): void {
        Route::get('/', [StokObatController::class, 'index'])->name('index');
        Route::get('/masuk', [StokObatController::class, 'createMasuk'])->name('masuk.create');
        Route::post('/masuk', [StokObatController::class, 'storeMasuk'])->name('masuk.store');
        Route::get('/keluar', [StokObatController::class, 'createKeluar'])->name('keluar.create');
        Route::post('/keluar', [StokObatController::class, 'storeKeluar'])->name('keluar.store');
        Route::post('/keluar-racikan', [StokObatController::class, 'storeKeluarRacikan'])->name('keluar.racikan.store');
        Route::get('/preview-fefo', [StokObatController::class, 'previewFefo'])->name('preview-fefo');
        Route::post('/preview-racikan-fefo', [StokObatController::class, 'previewRacikanFefo'])->name('preview-racikan-fefo');
    });

    Route::get('/mutasi', [StokMutasiController::class, 'index'])->name('mutasi.index');
    Route::get('/aktivitas-terbaru', [StokMutasiController::class, 'aktivitasTerbaru'])->name('aktivitas.terbaru');
    Route::get('/monitoring', [MonitoringController::class, 'index'])->name('monitoring.index');
    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::post('/notifikasi/mark-read', [NotifikasiController::class, 'markAllRead'])->name('notifikasi.mark-read');

    Route::middleware('manager')->group(function (): void {
        Route::resource('users', UserController::class)->except(['show']);
        Route::get('/users/{user}/reset-password', [UserController::class, 'resetPasswordForm'])->name('users.reset-password.form');
        Route::patch('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');

        Route::prefix('laporan')->name('laporan.')->group(function (): void {
            Route::get('/', [LaporanController::class, 'index'])->name('index');
            Route::get('/obat', [LaporanController::class, 'obat'])->name('obat');
            Route::get('/obat/cetak', [LaporanController::class, 'cetakObat'])->name('obat.cetak');
            Route::get('/stok', [LaporanController::class, 'stok'])->name('stok');
            Route::get('/stok/cetak', [LaporanController::class, 'cetakStok'])->name('stok.cetak');
            Route::get('/mutasi', [LaporanController::class, 'mutasi'])->name('mutasi');
            Route::get('/mutasi/cetak', [LaporanController::class, 'cetakMutasi'])->name('mutasi.cetak');
        });
    });
});
