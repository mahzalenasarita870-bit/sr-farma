<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\AksesController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('apotek.auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Kasir & Obat Masuk
    Route::get('/transaksi', [TransaksiController::class, 'kasir'])->name('transaksi.index');
    Route::post('/transaksi/penjualan', [TransaksiController::class, 'simpanPenjualan'])->name('transaksi.penjualan.store');
    Route::get('/transaksi/masuk', [TransaksiController::class, 'obatMasuk'])->name('transaksi.masuk');
    Route::post('/transaksi/masuk', [TransaksiController::class, 'simpanObatMasuk'])->name('transaksi.masuk.store');

    // Data & Stok Obat
    Route::get('/obat', [ObatController::class, 'index'])->name('obat.index');
    Route::get('/obat/create', [ObatController::class, 'create'])->name('obat.create');
    Route::post('/obat', [ObatController::class, 'store'])->name('obat.store');
    Route::put('/obat/{kodeObat}', [ObatController::class, 'update'])->name('obat.update');
    Route::get('/obat/{kodeObat}/hapus', [ObatController::class, 'delete'])->name('obat.delete');
    Route::delete('/obat/{kodeObat}', [ObatController::class, 'destroy'])->name('obat.destroy');

    // Data Pasien
    Route::get('/pasien', [PasienController::class, 'index'])->name('pasien.index');
    Route::get('/pasien/create', [PasienController::class, 'create'])->name('pasien.create');
    Route::post('/pasien', [PasienController::class, 'store'])->name('pasien.store');
    Route::put('/pasien/{idPasien}', [PasienController::class, 'update'])->name('pasien.update');
    Route::get('/pasien/{idPasien}/hapus', [PasienController::class, 'delete'])->name('pasien.delete');
    Route::delete('/pasien/{idPasien}', [PasienController::class, 'destroy'])->name('pasien.destroy');

    // Panduan
    Route::get('/panduan', fn() => view('panduan.index'))->name('panduan.index');

    // Khusus Pemilik / Apoteker
    Route::middleware('apotek.owner')->group(function () {
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/backup', [LaporanController::class, 'backup'])->name('laporan.backup');
        Route::get('/akses', [AksesController::class, 'index'])->name('akses.index');
        Route::post('/akses/restore', [AksesController::class, 'restore'])->name('akses.restore');
        Route::post('/akses/reset', [AksesController::class, 'reset'])->name('akses.reset');
    });
});