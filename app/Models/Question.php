<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
        'instrument_id', 'pertanyaan',
        'tipe_jawaban', 'opsi_jawaban', 'urutan',
    ];

    protected $casts = [
        'opsi_jawaban' => 'array',
    ];

    public function instrument()
    {
        return $this->belongsTo(Instrument::class);
    }

    public function responses()
    {
        return $this->hasMany(StudentResponse::class);
    }
}