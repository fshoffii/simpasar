<?php

use App\Http\Controllers\Api\AuthController as ApiAuthController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\PermitController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QrisWebhookController;
use App\Http\Controllers\SkrdController;
use App\Http\Middleware\EnsureApiJson;
use Illuminate\Support\Facades\Route;

Route::middleware(EnsureApiJson::class)->prefix('v1')->group(function () {
    Route::post('/webhook/qris', QrisWebhookController::class)->name('webhook.qris');

    Route::prefix('auth')->name('auth.')->group(function () {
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
        Route::get('/dashboard', DashboardController::class)->name('dashboard');

        Route::get('/files/ktp/{merchant}', [FileController::class, 'ktp'])->name('files.ktp');
        Route::get('/files/signatures/{skrd}', [FileController::class, 'ttd'])->name('files.signature');
        Route::get('/files/reports/{photo}', [FileController::class, 'foto'])->name('files.report-photo');
        Route::get('/skrd/{skrd}', [SkrdController::class, 'show'])->name('skrd.show');
        Route::match(['get', 'post'], '/skrd/{skrd}/status', [SkrdController::class, 'cekStatus'])->name('skrd.status');
        Route::get('/skrd/{skrd}/pdf', [SkrdController::class, 'pdf'])->name('skrd.pdf');
        Route::get('/permits/{permit}/pdf', [PermitController::class, 'pdf'])->name('permits.pdf');

        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.show');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [ProfileController::class, 'sandi'])->name('profile.password');
    });
});
