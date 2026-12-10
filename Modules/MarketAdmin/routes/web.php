<?php

use App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'aktif'])->group(function () {
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/pedagang', [Admin\MerchantController::class, 'index'])->name('pedagang');
        Route::post('/pedagang/{merchant}/verifikasi', [Admin\MerchantController::class, 'verifikasi'])->name('verifikasi');
        Route::post('/pedagang/{merchant}/hapus', [Admin\MerchantController::class, 'ajukanHapus'])->name('hapus');
        Route::get('/pengajuan', [Admin\RequestController::class, 'index'])->name('pengajuan');
        Route::post('/pengajuan/{rentalRequest}/setujui', [Admin\RequestController::class, 'setujui'])->name('setujui');
        Route::post('/pengajuan/{rentalRequest}/tolak', [Admin\RequestController::class, 'tolak'])->name('tolak');
        Route::get('/skrd', [Admin\SkrdController::class, 'index'])->name('skrd');
        Route::post('/skrd/{skrd}/batal', [Admin\SkrdController::class, 'batalkan'])->name('skrd.batal');
        Route::get('/lapak', [Admin\SlotController::class, 'index'])->name('slot');
        Route::post('/zona', [Admin\SlotController::class, 'storeZone'])->name('zona.store');
        Route::post('/lapak', [Admin\SlotController::class, 'storeSlot'])->name('slot.store');
        Route::patch('/lapak/{slot}', [Admin\SlotController::class, 'update'])->name('slot.update');
        Route::get('/laporan', [Admin\ReportController::class, 'index'])->name('laporan');
        Route::patch('/laporan/{report}', [Admin\ReportController::class, 'update'])->name('laporan.update');
        Route::get('/tanda-tangan', [Admin\SignatureController::class, 'edit'])->name('ttd');
        Route::post('/tanda-tangan', [Admin\SignatureController::class, 'update'])->name('ttd.update');
    });
});
