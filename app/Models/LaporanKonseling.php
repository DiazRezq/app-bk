<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanKonseling extends Model
{
    protected $table = 'laporan_konseling'; 
    protected $fillable = [
        'booking_id', 'siswa_id', 'guru_id',
        'tanggal', 'hasil_konseling',
        'rekomendasi', 'status_perkembangan',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }
}