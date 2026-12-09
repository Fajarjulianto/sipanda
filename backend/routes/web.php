<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PermintaanController;
use App\Http\Controllers\PermintaanStatusController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('permintaan', [PermintaanController::class, 'index'])->name('permintaan.index');

    Route::middleware('peran:operator')->group(function () {
        Route::get('permintaan/create', [PermintaanController::class, 'create'])->name('permintaan.create');
        Route::post('permintaan', [PermintaanController::class, 'store'])->name('permintaan.store');
        Route::get('permintaan/{permintaan}/edit', [PermintaanController::class, 'edit'])->name('permintaan.edit');
        Route::put('permintaan/{permintaan}', [PermintaanController::class, 'update'])->name('permintaan.update');
        Route::delete('permintaan/{permintaan}', [PermintaanController::class, 'destroy'])->name('permintaan.destroy');
    });

    Route::get('permintaan/{permintaan}', [PermintaanController::class, 'show'])->name('permintaan.show');

    Route::middleware('peran:admin')->group(function () {
        Route::patch('permintaan/{permintaan}/verifikasi', [PermintaanStatusController::class, 'verifikasi'])->name('permintaan.verifikasi');
        Route::patch('permintaan/{permintaan}/tolak', [PermintaanStatusController::class, 'tolak'])->name('permintaan.tolak');
        Route::patch('permintaan/{permintaan}/setujui', [PermintaanStatusController::class, 'setujui'])->name('permintaan.setujui');
    });

    Route::middleware('peran:developer')->group(function () {
        Route::patch('permintaan/{permintaan}/kerjakan', [PermintaanStatusController::class, 'kerjakan'])->name('permintaan.kerjakan');
        Route::patch('permintaan/{permintaan}/selesaikan', [PermintaanStatusController::class, 'selesaikan'])->name('permintaan.selesaikan');
        Route::post('permintaan/{permintaan}/progres', [PermintaanStatusController::class, 'progres'])->name('permintaan.progres');
    });
});
