<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiswaProfile extends Model
{
    protected $fillable = [
        'user_id', 'nis', 'kelas', 'jenis_kelamin',
        'tanggal_lahir', 'alamat', 'no_hp',
        'nama_ortu', 'no_hp_ortu', 'foto',
    ];

    // Balik ke user pemilik profil ini
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}