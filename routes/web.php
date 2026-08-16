<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Guru\DashboardController as GuruDashboard;
use App\Http\Controllers\Guru\SiswaController;
use App\Http\Controllers\Guru\JadwalSettingController;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboard;
use App\Http\Controllers\Siswa\ProfilController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Routes Guru
Route::middleware(['auth', 'role:guru'])->prefix('guru')->name('guru.')->group(function () {
    Route::get('/dashboard', [GuruDashboard::class, 'index'])->name('dashboard');
    Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
    Route::post('/siswa/import', [SiswaController::class, 'import'])->name('siswa.import');
    Route::get('/jadwal', [JadwalSettingController::class, 'edit'])->name('jadwal.edit');
    Route::put('/jadwal', [JadwalSettingController::class, 'update'])->name('jadwal.update');
});

// Routes Siswa
Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {

    // Profil — tidak kena middleware profile.completed
    Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');

    // Semua route siswa lain wajib profil lengkap
    Route::middleware('profile.completed')->group(function () {
        Route::get('/dashboard', [SiswaDashboard::class, 'index'])->name('dashboard');
    });
});

require __DIR__.'/auth.php';