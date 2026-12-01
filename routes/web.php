<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\Pedagang;
use App\Http\Controllers\PermitController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QrisWebhookController;
use App\Http\Controllers\SkrdController;
use App\Http\Controllers\Super;
use Illuminate\Support\Facades\Route;

Route::post('/webhook/qris', QrisWebhookController::class)->name('webhook.qris');

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login']);
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register']);
    Route::get('/lupa-sandi', [PasswordResetController::class, 'showRequest'])->name('password.request');
    Route::post('/lupa-sandi', [PasswordResetController::class, 'sendLink'])->name('password.email');
    Route::get('/reset-sandi/{token}', [PasswordResetController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-sandi', [PasswordResetController::class, 'reset'])->name('password.update');
});

Route::middleware(['auth', 'aktif'])->group(function () {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', DashboardController::class)->name('dashboard');

    // Berkas private (otorisasi di controller)
    Route::get('/berkas/ktp/{merchant}', [FileController::class, 'ktp'])->name('berkas.ktp');
    Route::get('/berkas/ttd/{skrd}', [FileController::class, 'ttd'])->name('berkas.ttd');
    Route::get('/berkas/foto/{photo}', [FileController::class, 'foto'])->name('berkas.foto');
    Route::get('/skrd/{skrd}', [SkrdController::class, 'show'])->name('skrd.show');
    Route::match(['get', 'post'], '/skrd/{skrd}/cek-status', [SkrdController::class, 'cekStatus'])->name('skrd.cek');
    Route::get('/skrd/{skrd}/pdf', [SkrdController::class, 'pdf'])->name('skrd.pdf');
    Route::get('/sipt/{permit}/pdf', [PermitController::class, 'pdf'])->name('sipt.pdf');

    // Profil & kata sandi (semua peran)
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');
    Route::put('/profil/sandi', [ProfileController::class, 'sandi'])->name('profil.sandi');

    // ---- Pedagang ----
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

    // ---- Admin Pasar ----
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

    // ---- Super Admin ----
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
