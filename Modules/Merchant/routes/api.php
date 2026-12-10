<?php

use App\Http\Controllers\Pedagang;
use App\Http\Controllers\SkrdController;
use App\Http\Middleware\EnsureApiJson;
use Illuminate\Support\Facades\Route;

Route::middleware(EnsureApiJson::class)->prefix('v1')->group(function () {
    Route::middleware(['api.token', 'aktif'])->group(function () {
        Route::middleware('role:pedagang')->prefix('merchant')->name('merchant.')->group(function () {
            Route::get('/slots', [Pedagang\RentalController::class, 'lapak'])->name('slots');
            Route::get('/rental-requests', [Pedagang\RentalController::class, 'index'])->name('requests');
            Route::post('/rental-requests', [Pedagang\RentalController::class, 'ajukan'])->name('requests.store');
            Route::post('/rental-requests/renew', [Pedagang\RentalController::class, 'perpanjang'])->name('requests.renew');
            Route::post('/rental-requests/{rentalRequest}/cancel', [Pedagang\RentalController::class, 'batal'])->name('requests.cancel');
            Route::get('/permits', [Pedagang\RentalController::class, 'izin'])->name('permits');
            Route::post('/skrd/{skrd}/payments', [SkrdController::class, 'bayar'])->name('payments.store');
            Route::post('/payments/{payment}/simulate', [SkrdController::class, 'simulasi'])->name('payments.simulate');
            Route::get('/facility-reports', [Pedagang\LaporanController::class, 'index'])->name('reports');
            Route::post('/facility-reports', [Pedagang\LaporanController::class, 'store'])->name('reports.store');
        });
    });
});
