<?php

use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DokumenController;
use App\Http\Controllers\JenisDokumenController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\SuratKeluarController;
use App\Http\Controllers\SuratMasukController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

// Gabungkan semua route yang butuh login ke dalam satu grup middleware
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard menggunakan Controller agar bisa memuat data dinamis
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile (Bawaan Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Modul Utama DDMS
    Route::resource('dokumen', DokumenController::class);
    Route::get('/dokumen/{dokumen}/download', [DokumenController::class, 'download'])->name('dokumen.download');
    Route::get('/dokumen/{dokumen}/versi/{versi}/download', [DokumenController::class, 'downloadVersi'])->name('dokumen.download-versi');

    Route::resource('surat-masuk', SuratMasukController::class);
    Route::resource('surat-keluar', SuratKeluarController::class);
    
    // Approval (Umumnya hanya butuh melihat daftar, detail, dan aksi update setuju/tolak)
    Route::resource('approval', ApprovalController::class)->only(['index', 'show', 'update']);
    
    // Riwayat (Read-only)
    Route::resource('riwayat', RiwayatController::class)->only(['index', 'show']);

    // Manajemen Pengguna
    Route::resource('pengguna', PenggunaController::class);

    // Manajemen Jenis Dokumen (dipakai di sidebar khusus admin)
    Route::resource('jenis-dokumen', JenisDokumenController::class)->only(['index']);
});

require __DIR__.'/auth.php';