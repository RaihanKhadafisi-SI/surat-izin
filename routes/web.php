<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LampiranController;
use App\Http\Controllers\Mahasiswa;
use App\Http\Controllers\Pimpinan;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware('auth')->group(function () {
    // Setelah login, pengguna diarahkan sesuai perannya
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Profil (bawaan Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Unduh lampiran (hak akses dicek di dalam controller)
    Route::get('/lampiran/{lampiran}', [LampiranController::class, 'unduh'])->name('lampiran.unduh');
});

// ---------------- MAHASISWA ----------------
Route::middleware(['auth', 'role:mahasiswa'])
    ->prefix('mahasiswa')
    ->name('mahasiswa.')
    ->group(function () {
        Route::get('pengajuan/{pengajuan}/surat', [Mahasiswa\PengajuanController::class, 'surat'])
            ->name('pengajuan.surat');
        Route::resource('pengajuan', Mahasiswa\PengajuanController::class)
            ->except(['destroy']);
    });

// ---------------- ADMIN PRODI ----------------
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::get('pengajuan', [Admin\PengajuanController::class, 'index'])->name('pengajuan.index');
        Route::get('pengajuan/{pengajuan}', [Admin\PengajuanController::class, 'show'])->name('pengajuan.show');
        Route::post('pengajuan/{pengajuan}/verifikasi', [Admin\PengajuanController::class, 'verifikasi'])
            ->name('pengajuan.verifikasi');
        Route::post('pengajuan/{pengajuan}/revisi', [Admin\PengajuanController::class, 'revisi'])
            ->name('pengajuan.revisi');
    });

// ---------------- PIMPINAN ----------------
Route::middleware(['auth', 'role:pimpinan'])
    ->prefix('pimpinan')
    ->name('pimpinan.')
    ->group(function () {
        Route::get('pengajuan', [Pimpinan\PengajuanController::class, 'index'])->name('pengajuan.index');
        Route::get('pengajuan/{pengajuan}', [Pimpinan\PengajuanController::class, 'show'])->name('pengajuan.show');
        Route::post('pengajuan/{pengajuan}/setujui', [Pimpinan\PengajuanController::class, 'setujui'])
            ->name('pengajuan.setujui');
        Route::post('pengajuan/{pengajuan}/tolak', [Pimpinan\PengajuanController::class, 'tolak'])
            ->name('pengajuan.tolak');
    });

require __DIR__.'/auth.php';