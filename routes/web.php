<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Guru\DashboardController as GuruDashboard;
use App\Http\Controllers\Guru\SiswaController;
use App\Http\Controllers\Guru\JadwalSettingController;
use App\Http\Controllers\Guru\BookingController as GuruBookingController;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboard;
use App\Http\Controllers\Siswa\ProfilController;
use App\Http\Controllers\Siswa\BookingController;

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
    Route::get('/booking', [GuruBookingController::class, 'index'])->name('booking.index');
Route::patch('/booking/{booking}/approve', [GuruBookingController::class, 'approve'])->name('booking.approve');
Route::patch('/booking/{booking}/reject', [GuruBookingController::class, 'reject'])->name('booking.reject');
});

// Routes Siswa
Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {

    // Profil — tidak kena middleware profile.completed
    Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');

    // Semua route siswa lain wajib profil lengkap
    Route::middleware('profile.completed')->group(function () {
        Route::get('/dashboard', [SiswaDashboard::class, 'index'])->name('dashboard');
         // Booking
    Route::get('/booking', [BookingController::class, 'index'])->name('booking.index');
    Route::get('/booking/create', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/booking/slots', [BookingController::class, 'getSlots'])->name('booking.slots');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    });
});

require __DIR__.'/auth.php';