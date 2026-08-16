<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Psikotes extends Model
{
    protected $fillable = [
        'siswa_id', 'uploaded_by', 'nama_tes',
        'biro_psikotes', 'tanggal_tes',
        'file_hasil', 'catatan',
    ];

    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}