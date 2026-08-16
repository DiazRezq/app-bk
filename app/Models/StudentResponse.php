<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentResponse extends Model
{
    protected $fillable = [
        'question_id', 'siswa_id', 'jawaban',
    ];

    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }
}