<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\PermitController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QrisWebhookController;
use App\Http\Controllers\SkrdController;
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
});
