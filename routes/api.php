<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Api\AuthController as ApiAuthController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\Pedagang;
use App\Http\Controllers\PermitController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QrisWebhookController;
use App\Http\Controllers\SkrdController;
use App\Http\Controllers\Super;
use App\Http\Middleware\EnsureApiJson;
use Illuminate\Support\Facades\Route;

Route::middleware(EnsureApiJson::class)->prefix('v1')->group(function () {
    Route::post('/webhook/qris', QrisWebhookController::class)->name('api.webhook.qris');

    Route::prefix('auth')->name('api.auth.')->group(function () {
        Route::post('/register', [ApiAuthController::class, 'register'])->middleware('throttle:10,1')->name('register');
        Route::post('/login', [ApiAuthController::class, 'login'])->name('login');
        Route::post('/forgot-password', [PasswordResetController::class, 'sendLink'])->name('password.email');
        Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.reset');

        Route::middleware('api.token')->group(function () {
            Route::get('/me', [ApiAuthController::class, 'me'])->name('me');
            Route::post('/logout', [ApiAuthController::class, 'logout'])->name('logout');
            Route::post('/logout-all', [ApiAuthController::class, 'logoutAll'])->name('logout-all');
        });
    });

    Route::middleware(['api.token', 'aktif'])->group(function () {
        Route::get('/dashboard', DashboardController::class)->name('api.dashboard');

        Route::get('/files/ktp/{merchant}', [FileController::class, 'ktp'])->name('api.files.ktp');
        Route::get('/files/signatures/{skrd}', [FileController::class, 'ttd'])->name('api.files.signature');
        Route::get('/files/reports/{photo}', [FileController::class, 'foto'])->name('api.files.report-photo');
        Route::get('/skrd/{skrd}', [SkrdController::class, 'show'])->name('api.skrd.show');
        Route::match(['get', 'post'], '/skrd/{skrd}/status', [SkrdController::class, 'cekStatus'])->name('api.skrd.status');
        Route::get('/skrd/{skrd}/pdf', [SkrdController::class, 'pdf'])->name('api.skrd.pdf');
        Route::get('/permits/{permit}/pdf', [PermitController::class, 'pdf'])->name('api.permits.pdf');

        Route::get('/profile', [ProfileController::class, 'edit'])->name('api.profile.show');
        Route::put('/profile', [ProfileController::class, 'update'])->name('api.profile.update');
        Route::put('/profile/password', [ProfileController::class, 'sandi'])->name('api.profile.password');

        Route::middleware('role:pedagang')->prefix('merchant')->name('api.merchant.')->group(function () {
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

        Route::middleware('role:admin')->prefix('admin')->name('api.admin.')->group(function () {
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

        Route::middleware('role:super_admin')->prefix('super-admin')->name('api.super-admin.')->group(function () {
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
