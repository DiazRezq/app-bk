<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalSetting extends Model
{
    protected $fillable = [
        'guru_id', 'jam_buka', 'jam_tutup',
        'durasi_slot_menit', 'hari_aktif',
    ];

    protected $casts = [
        'hari_aktif' => 'array', // otomatis decode JSON jadi array PHP
    ];

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }
}