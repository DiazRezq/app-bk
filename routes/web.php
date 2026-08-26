<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuperAdmin\DashboardController as SuperAdminDashboard;
use App\Http\Controllers\SuperAdmin\GuruController as SuperAdminGuruController;
use App\Http\Controllers\SuperAdmin\WaliKelasController as SuperAdminWaliKelasController;
use App\Http\Controllers\Guru\ProfilController as GuruProfilController;
use App\Http\Controllers\SuperAdmin\PasswordResetController as SuperAdminPasswordResetController;
use App\Http\Controllers\Guru\WaliKelasController;
use App\Http\Controllers\Guru\PoinController;
use App\Http\Controllers\Guru\PasswordResetController;
use App\Http\Controllers\SuperAdmin\KelasController as SuperAdminKelasController;
use App\Http\Controllers\SuperAdmin\SiswaController as SuperAdminSiswaController;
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
use App\Http\Controllers\Guru\InstrumenController;
use App\Http\Controllers\Siswa\InstrumenController as SiswaInstrumenController;
use App\Http\Controllers\SuperAdmin\MasterPoinController;
use App\Http\Controllers\Siswa\PoinController as SiswaPoinController;


Route::get('/', function () {
    return redirect()->route('login');
});

// ═══════════════════════════════
// Routes Guru
// ═══════════════════════════════
Route::middleware(['auth', 'role:guru'])->prefix('guru')->name('guru.')->group(function () {
    Route::get('/dashboard', [GuruDashboard::class, 'index'])->name('dashboard');
    Route::post('/siswa/wali-kelas', [WaliKelasController::class, 'store'])->name('siswa.wali-kelas.store');
    Route::get('/password-reset', [PasswordResetController::class, 'index'])->name('password-reset.index');
    Route::post('/password-reset', [PasswordResetController::class, 'store'])->name('password-reset.store');
    Route::get('/password-reset/set', [PasswordResetController::class, 'showSetForm'])->name('password-reset.set');
    Route::post('/password-reset/set', [PasswordResetController::class, 'setPassword'])->name('password-reset.set-password');
    Route::get('/profil', [GuruProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [GuruProfilController::class, 'update'])->name('profil.update');
    

    // Manajemen siswa
    Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
    Route::post('/siswa/import', [SiswaController::class, 'import'])->name('siswa.import');
    Route::delete('/siswa/{user}', [SiswaController::class, 'destroy'])->name('siswa.destroy');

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
    Route::get('/siswa/{user}', [SiswaController::class, 'show'])->name('siswa.show');

    // Psikotest
    Route::get('/psikotes', [PsikotesController::class, 'index'])->name('psikotes.index');
    Route::get('/psikotes/create', [PsikotesController::class, 'create'])->name('psikotes.create');
    Route::post('/psikotes', [PsikotesController::class, 'store'])->name('psikotes.store');


    // Instrumen
    Route::get('/instrumen', [InstrumenController::class, 'index'])->name('instrumen.index');
    Route::get('/instrumen/create', [InstrumenController::class, 'create'])->name('instrumen.create');
    Route::post('/instrumen', [InstrumenController::class, 'store'])->name('instrumen.store');
    Route::get('/instrumen/{instrumen}', [InstrumenController::class, 'show'])->name('instrumen.show');
    Route::post('/instrumen/{instrumen}/question', [InstrumenController::class, 'addQuestion'])->name('instrumen.question.add');
    Route::patch('/instrumen/{instrumen}/publish', [InstrumenController::class, 'publish'])->name('instrumen.publish');
    Route::patch('/instrumen/{instrumen}/close', [InstrumenController::class, 'close'])->name('instrumen.close');
    Route::get('/instrumen/{instrumen}/rekap', [InstrumenController::class, 'rekap'])->name('instrumen.rekap');
    Route::get('/instrumen/{instrumen}/edit', [InstrumenController::class, 'edit'])->name('instrumen.edit');
    Route::put('/instrumen/{instrumen}', [InstrumenController::class, 'update'])->name('instrumen.update');
    Route::delete('/instrumen/{instrumen}', [InstrumenController::class, 'destroy'])->name('instrumen.destroy');
    Route::delete('/instrumen/{instrumen}/question/{question}', [InstrumenController::class, 'destroyQuestion'])->name('instrumen.question.destroy');

    // Poin siswa
    Route::get('/poin', [PoinController::class, 'index'])->name('poin.index');
    Route::get('/poin/{user}', [PoinController::class, 'show'])->name('poin.show');
    Route::post('/poin/{user}', [PoinController::class, 'store'])->name('poin.store');
    Route::delete('/poin/{poin}', [PoinController::class, 'destroy'])->name('poin.destroy');

    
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
        Route::get('/instrumen', [SiswaInstrumenController::class, 'index'])->name('instrumen.index');
        Route::get('/instrumen/{instrumen}', [SiswaInstrumenController::class, 'show'])->name('instrumen.show');
        Route::post('/instrumen/{instrumen}', [SiswaInstrumenController::class, 'submit'])->name('instrumen.submit');
        Route::get('/poin', [SiswaPoinController::class, 'index'])->name('poin.index');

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

// ═══════════════════════════════
// Routes Super Admin
// ═══════════════════════════════
Route::middleware(['auth', 'role:super_admin'])
     ->prefix('superadmin')
     ->name('superadmin.')
     ->group(function () {

    Route::get('/dashboard', [SuperAdminDashboard::class, 'index'])->name('dashboard');

    // Manajemen guru
    Route::get('/guru', [SuperAdminGuruController::class, 'index'])->name('guru.index');
    Route::get('/guru/create', [SuperAdminGuruController::class, 'create'])->name('guru.create');
    Route::post('/guru', [SuperAdminGuruController::class, 'store'])->name('guru.store');
    Route::get('/guru/{user}/edit', [SuperAdminGuruController::class, 'edit'])->name('guru.edit');
    Route::put('/guru/{user}', [SuperAdminGuruController::class, 'update'])->name('guru.update');
    Route::delete('/guru/{user}', [SuperAdminGuruController::class, 'destroy'])->name('guru.destroy');
    Route::post('/siswa/wali-kelas', [SuperAdminWaliKelasController::class, 'store'])->name('siswa.wali-kelas.store');
    Route::get('/password-reset', [SuperAdminPasswordResetController::class, 'index'])->name('password-reset.index');
    Route::patch('/password-reset/{request}/approve', [SuperAdminPasswordResetController::class, 'approve'])->name('password-reset.approve');
    Route::patch('/password-reset/{request}/reject', [SuperAdminPasswordResetController::class, 'reject'])->name('password-reset.reject');
    Route::get('/master-poin', [MasterPoinController::class, 'index'])->name('master-poin.index');
    Route::post('/master-poin', [MasterPoinController::class, 'store'])->name('master-poin.store');
    Route::put('/master-poin/{jenis}', [MasterPoinController::class, 'update'])->name('master-poin.update');
    Route::delete('/master-poin/{jenis}', [MasterPoinController::class, 'destroy'])->name('master-poin.destroy');

    // Pembagian kelas
    Route::get('/kelas', [SuperAdminKelasController::class, 'index'])->name('kelas.index');
    Route::post('/kelas', [SuperAdminKelasController::class, 'store'])->name('kelas.store');
    Route::delete('/kelas/{assignment}', [SuperAdminKelasController::class, 'destroy'])->name('kelas.destroy');

    // Kenaikan kelas & alumni
    Route::get('/siswa', [SuperAdminSiswaController::class, 'index'])->name('siswa.index');
    Route::patch('/siswa/{user}/kelas', [SuperAdminSiswaController::class, 'updateKelas'])->name('siswa.update-kelas');
    Route::patch('/siswa/{user}/lulus', [SuperAdminSiswaController::class, 'luluskan'])->name('siswa.luluskan');
    Route::post('/siswa/upload-kenaikan', [SuperAdminSiswaController::class, 'uploadKenaikanKelas'])->name('siswa.upload-kenaikan');
    Route::get('/siswa/export-excel', [SuperAdminSiswaController::class, 'exportExcel'])->name('siswa.export-excel');
    Route::get('/siswa/export-pdf', [SuperAdminSiswaController::class, 'exportPdf'])->name('siswa.export-pdf');
    Route::delete('/siswa/{user}', [SuperAdminSiswaController::class, 'destroy'])->name('siswa.destroy');
});

require __DIR__.'/auth.php';