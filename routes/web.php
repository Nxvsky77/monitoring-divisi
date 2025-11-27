<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DailyReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// =======================
// AUTH
// =======================
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// =======================
// BUTUH LOGIN
// =======================
Route::middleware('auth.check')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // =======================
    // KOMISARIS
    // =======================
    Route::middleware('role:komisaris')->group(function () {
        Route::get(
            '/dashboard/komisaris',
            [DashboardController::class, 'komisaris']
        )->name('dashboard.komisaris');

        Route::get(
            '/laporan/komisaris/{divisionId}/{tanggal}',
            [DailyReportController::class, 'showForKomisaris']
        )->name('laporan.show.komisaris');
    });

    // =======================
    // DIVISI
    // =======================
    Route::middleware('role:divisi')->group(function () {

        Route::get(
            '/dashboard/divisi',
            [DashboardController::class, 'divisi']
        )->name('dashboard.divisi');

        // buat laporan hari ini
        Route::get(
            '/laporan/hari-ini',
            [DailyReportController::class, 'createToday']
        )->name('laporan.create.today');

        Route::post(
            '/laporan',
            [DailyReportController::class, 'store']
        )->name('laporan.store');

        // history & detail laporan milik user (divisi)
        Route::get(
            '/laporan/history',
            [DailyReportController::class, 'history']
        )->name('laporan.history');

        Route::get(
            '/laporan/divisi/{id}',
            [DailyReportController::class, 'showForDivisi']
        )->name('laporan.show.divisi');

        // edit & hapus laporan milik user (divisi)
        Route::get(
            '/laporan/{id}/edit',
            [DailyReportController::class, 'edit']
        )->name('laporan.edit');

        Route::put(
            '/laporan/{id}',
            [DailyReportController::class, 'update']
        )->name('laporan.update');

        Route::delete(
            '/laporan/{id}',
            [DailyReportController::class, 'destroy']
        )->name('laporan.destroy');
    });
});
