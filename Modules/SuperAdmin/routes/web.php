<?php

use App\Http\Controllers\Super;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'aktif'])->group(function () {
    Route::middleware('role:super_admin')->prefix('super')->name('super.')->group(function () {
        Route::get('/pasar', [Super\MarketController::class, 'index'])->name('pasar');
        Route::post('/pasar', [Super\MarketController::class, 'store'])->name('pasar.store');
        Route::put('/pasar/{market}', [Super\MarketController::class, 'update'])->name('pasar.update');
        Route::get('/admin', [Super\AdminUserController::class, 'index'])->name('admin');
        Route::post('/admin', [Super\AdminUserController::class, 'store'])->name('admin.store');
        Route::get('/tarif', [Super\TariffController::class, 'index'])->name('tarif');
        Route::post('/tarif', [Super\TariffController::class, 'store'])->name('tarif.store');
        Route::get('/ledger', [Super\LedgerController::class, 'index'])->name('ledger');
        Route::get('/hapus-akun', [Super\DeletionController::class, 'index'])->name('hapus');
        Route::post('/hapus-akun/{req}', [Super\DeletionController::class, 'putuskan'])->name('hapus.putuskan');
        Route::get('/audit', [Super\AuditController::class, 'index'])->name('audit');
    });
});
