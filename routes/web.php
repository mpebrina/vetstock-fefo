<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriObatController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\SatuanObatController;
use App\Http\Controllers\StokMutasiController;
use App\Http\Controllers\StokObatController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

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
        Route::get('/preview-fefo', [StokObatController::class, 'previewFefo'])->name('preview-fefo');
    });

    Route::get('/mutasi', [StokMutasiController::class, 'index'])->name('mutasi.index');

    Route::get('/monitoring', fn (): View => view('pages.placeholder', [
        'title' => 'Monitoring Kedaluwarsa',
        'section' => 'Monitoring',
        'description' => 'Halaman pemantauan status kedaluwarsa batch obat (Expired, Warning, Aman) akan ditampilkan di sini.',
    ]))->name('monitoring.index');

    Route::get('/notifikasi', fn (): View => view('pages.placeholder', [
        'title' => 'Notifikasi Kedaluwarsa',
        'section' => 'Monitoring',
        'description' => 'Daftar peringatan batch obat berstatus Expired dan Hampir Kedaluwarsa (<= 30 hari) akan ditampilkan di sini.',
    ]))->name('notifikasi.index');

    Route::middleware('manager')->group(function (): void {
        Route::get('/users', fn (): View => view('pages.placeholder', [
            'title' => 'Manajemen User',
            'section' => 'Manager',
            'description' => 'Halaman pengelolaan akun Manager dan Staff Admin akan ditampilkan di sini.',
        ]))->name('users.index');

        Route::get('/laporan', fn (): View => view('pages.placeholder', [
            'title' => 'Laporan Sistem',
            'section' => 'Manager',
            'description' => 'Halaman laporan data obat, mutasi stok, dan monitoring kedaluwarsa akan ditampilkan di sini.',
        ]))->name('laporan.index');
    });
});
