<?php

use App\Http\Controllers\Admin;
use App\Http\Middleware\EnsureApiJson;
use Illuminate\Support\Facades\Route;

Route::middleware(EnsureApiJson::class)->prefix('v1')->group(function () {
    Route::middleware(['api.token', 'aktif'])->group(function () {
        Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
            Route::get('/merchants', [Admin\MerchantController::class, 'index'])->name('merchants');
            Route::post('/merchants/{merchant}/verification', [Admin\MerchantController::class, 'verifikasi'])->name('merchants.verify');
            Route::post('/merchants/{merchant}/deletion-requests', [Admin\MerchantController::class, 'ajukanHapus'])->name('merchants.delete');
            Route::get('/rental-requests', [Admin\RequestController::class, 'index'])->name('requests');
            Route::post('/rental-requests/{rentalRequest}/approve', [Admin\RequestController::class, 'setujui'])->name('requests.approve');
            Route::post('/rental-requests/{rentalRequest}/reject', [Admin\RequestController::class, 'tolak'])->name('requests.reject');
            Route::get('/skrd', [Admin\SkrdController::class, 'index'])->name('skrd');
            Route::post('/skrd/{skrd}/cancel', [Admin\SkrdController::class, 'batalkan'])->name('skrd.cancel');
            Route::get('/slots', [Admin\SlotController::class, 'index'])->name('slots');
            Route::post('/zones', [Admin\SlotController::class, 'storeZone'])->name('zones.store');
            Route::post('/slots', [Admin\SlotController::class, 'storeSlot'])->name('slots.store');
            Route::patch('/slots/{slot}', [Admin\SlotController::class, 'update'])->name('slots.update');
            Route::get('/facility-reports', [Admin\ReportController::class, 'index'])->name('reports');
            Route::patch('/facility-reports/{report}', [Admin\ReportController::class, 'update'])->name('reports.update');
            Route::get('/signature', [Admin\SignatureController::class, 'edit'])->name('signature');
            Route::post('/signature', [Admin\SignatureController::class, 'update'])->name('signature.update');
        });
    });
});
