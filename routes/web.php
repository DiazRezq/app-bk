<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Guru\DashboardController as GuruDashboard;
use App\Http\Controllers\Guru\SiswaController;
use App\Http\Controllers\Guru\JadwalSettingController;
use App\Http\Controllers\Guru\BookingController as GuruBookingController;
use App\Http\Controllers\Guru\LaporanController as GuruLaporanController;
use App\Http\Controllers\Guru\PsikotesController;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboard;
use App\Http\Controllers\Siswa\ProfilController;
use App\Http\Controllers\Siswa\BookingController as SiswaBookingController;
use App\Http\Controllers\Siswa\LaporanController as SiswaLaporanController;
use App\Http\Controllers\Siswa\NotifikasiController;

Route::get('/', function () {
    return redirect()->route('login');
});

// ═══════════════════════════════
// Routes Guru
// ═══════════════════════════════
Route::middleware(['auth', 'role:guru'])->prefix('guru')->name('guru.')->group(function () {
    Route::get('/dashboard', [GuruDashboard::class, 'index'])->name('dashboard');

    // Manajemen siswa
    Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
    Route::post('/siswa/import', [SiswaController::class, 'import'])->name('siswa.import');

    // Jadwal
    Route::get('/jadwal', [JadwalSettingController::class, 'edit'])->name('jadwal.edit');
    Route::put('/jadwal', [JadwalSettingController::class, 'update'])->name('jadwal.update');

    // Booking
    Route::get('/booking', [GuruBookingController::class, 'index'])->name('booking.index');
    Route::patch('/booking/{booking}/approve', [GuruBookingController::class, 'approve'])->name('booking.approve');
    Route::patch('/booking/{booking}/reject', [GuruBookingController::class, 'reject'])->name('booking.reject');

    // Laporan
    Route::get('/laporan', [GuruLaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/create', [GuruLaporanController::class, 'create'])->name('laporan.create');
    Route::post('/laporan', [GuruLaporanController::class, 'store'])->name('laporan.store');
    Route::get('/laporan/{laporan}', [GuruLaporanController::class, 'show'])->name('laporan.show');
    Route::get('/laporan/{laporan}/pdf', [GuruLaporanController::class, 'exportPdf'])->name('laporan.pdf');

    // Psikotest
    Route::get('/psikotes', [PsikotesController::class, 'index'])->name('psikotes.index');
    Route::get('/psikotes/create', [PsikotesController::class, 'create'])->name('psikotes.create');
    Route::post('/psikotes', [PsikotesController::class, 'store'])->name('psikotes.store');
});

// ═══════════════════════════════
// Routes Siswa
// ═══════════════════════════════
Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {

    // Profil — bebas diakses meski profil belum lengkap
    Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');

    // Semua route lain wajib profil lengkap
    Route::middleware('profile.completed')->group(function () {
        Route::get('/dashboard', [SiswaDashboard::class, 'index'])->name('dashboard');
        Route::post('/notifikasi/baca', [NotifikasiController::class, 'tandaiBaca'])->name('notifikasi.baca');

        // Booking
        Route::get('/booking', [SiswaBookingController::class, 'index'])->name('booking.index');
        Route::get('/booking/create', [SiswaBookingController::class, 'create'])->name('booking.create');
        Route::post('/booking/slots', [SiswaBookingController::class, 'getSlots'])->name('booking.slots');
        Route::post('/booking', [SiswaBookingController::class, 'store'])->name('booking.store');

        // Laporan
        Route::get('/laporan', [SiswaLaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/{laporan}', [SiswaLaporanController::class, 'show'])->name('laporan.show');
    });
});

require __DIR__.'/auth.php';