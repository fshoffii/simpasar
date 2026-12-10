<?php

use App\Http\Controllers\Pedagang;
use App\Http\Controllers\SkrdController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'aktif'])->group(function () {
    Route::middleware('role:pedagang')->prefix('pedagang')->name('pedagang.')->group(function () {
        Route::get('/lapak', [Pedagang\RentalController::class, 'lapak'])->name('lapak');
        Route::get('/pengajuan', [Pedagang\RentalController::class, 'index'])->name('pengajuan');
        Route::post('/pengajuan', [Pedagang\RentalController::class, 'ajukan'])->name('ajukan');
        Route::post('/perpanjangan', [Pedagang\RentalController::class, 'perpanjang'])->name('perpanjang');
        Route::post('/pengajuan/{rentalRequest}/batal', [Pedagang\RentalController::class, 'batal'])->name('batal');
        Route::get('/izin', [Pedagang\RentalController::class, 'izin'])->name('izin');
        Route::post('/skrd/{skrd}/bayar', [SkrdController::class, 'bayar'])->name('bayar');
        Route::post('/pembayaran/{payment}/simulasi', [SkrdController::class, 'simulasi'])->name('simulasi');
        Route::get('/laporan', [Pedagang\LaporanController::class, 'index'])->name('laporan');
        Route::post('/laporan', [Pedagang\LaporanController::class, 'store'])->name('laporan.store');
    });
});
