<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'siswa_id', 'guru_id', 'tanggal',
        'jam_mulai', 'jam_selesai', 'topik',
        'status', 'catatan_guru',
    ];

    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function laporan()
    {
        return $this->hasOne(LaporanKonseling::class);
    }
}