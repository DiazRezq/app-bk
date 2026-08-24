<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuruKelasAssignment extends Model
{
    protected $fillable = [
        'guru_id', 'kelas', 'level', 'tahun_ajaran',
    ];

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }
}