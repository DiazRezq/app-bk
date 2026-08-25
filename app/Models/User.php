<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'role',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Cek role — dipakai di middleware dan blade
    public function isGuru(): bool
    {
        return $this->role === 'guru';
    }

    public function isSiswa(): bool
    {
        return $this->role === 'siswa';
    }

    // Relasi ke profil siswa (one-to-one)
    public function siswaProfile()
    {
        return $this->hasOne(SiswaProfile::class);
    }

    // Relasi booking sebagai siswa (one-to-many)
    public function bookingsSebagaiSiswa()
    {
        return $this->hasMany(Booking::class, 'siswa_id');
    }

    // Relasi booking sebagai guru (one-to-many)
    public function bookingsSebagaiGuru()
    {
        return $this->hasMany(Booking::class, 'guru_id');
    }

    // Relasi laporan sebagai siswa
    public function laporanSebagaiSiswa()
    {
        return $this->hasMany(LaporanKonseling::class, 'siswa_id');
    }

    public function poinSiswa()
{
    return $this->hasMany(PoinSiswa::class, 'siswa_id');
}

    // Relasi laporan sebagai guru
    public function laporanSebagaiGuru()
    {
        return $this->hasMany(LaporanKonseling::class, 'guru_id');
    }

    // Relasi jadwal settings (one-to-one, hanya untuk guru)
    public function jadwalSetting()
    {
        return $this->hasOne(JadwalSetting::class, 'guru_id');
    }

    // Relasi psikotes sebagai siswa
    public function psikotes()
    {
        return $this->hasMany(Psikotes::class, 'siswa_id');
    }

    // Relasi instrumen yang dibuat guru
    public function instruments()
    {
        return $this->hasMany(Instrument::class, 'guru_id');
    }

    public function isSuperAdmin(): bool
{
    return $this->role === 'super_admin';
}

public function kelasAssignments()
{
    return $this->hasMany(GuruKelasAssignment::class, 'guru_id');
}

// Ambil daftar kelas yang di-assign ke guru ini pada tahun ajaran tertentu
public function kelasList(?string $tahunAjaran = null): array
{
    $query = $this->kelasAssignments();
    if ($tahunAjaran) {
        $query->where('tahun_ajaran', $tahunAjaran);
    }
    return $query->pluck('kelas')->toArray();
}

public function getKelasDiassign(): array
{
    return $this->kelasAssignments()
                ->pluck('kelas')
                ->toArray();
}

public function bisaAksesKelas(string $kelas): bool
{
    if ($this->isSuperAdmin()) return true;
    return in_array($kelas, $this->getKelasDiassign());
}

    
}