<?php

use App\Http\Controllers\Super;
use App\Http\Middleware\EnsureApiJson;
use Illuminate\Support\Facades\Route;

Route::middleware(EnsureApiJson::class)->prefix('v1')->group(function () {
    Route::middleware(['api.token', 'aktif'])->group(function () {
        Route::middleware('role:super_admin')->prefix('super-admin')->name('super-admin.')->group(function () {
            Route::get('/markets', [Super\MarketController::class, 'index'])->name('markets');
            Route::post('/markets', [Super\MarketController::class, 'store'])->name('markets.store');
            Route::put('/markets/{market}', [Super\MarketController::class, 'update'])->name('markets.update');
            Route::get('/admins', [Super\AdminUserController::class, 'index'])->name('admins');
            Route::post('/admins', [Super\AdminUserController::class, 'store'])->name('admins.store');
            Route::get('/tariffs', [Super\TariffController::class, 'index'])->name('tariffs');
            Route::post('/tariffs', [Super\TariffController::class, 'store'])->name('tariffs.store');
            Route::get('/ledger', [Super\LedgerController::class, 'index'])->name('ledger');
            Route::get('/deletion-requests', [Super\DeletionController::class, 'index'])->name('deletion-requests');
            Route::post('/deletion-requests/{req}/decision', [Super\DeletionController::class, 'putuskan'])->name('deletion-requests.decide');
            Route::get('/audit-logs', [Super\AuditController::class, 'index'])->name('audit-logs');
        });
    });
});
