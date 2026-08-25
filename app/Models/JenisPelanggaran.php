<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisPelanggaran extends Model
{
    protected $table = 'jenis_pelanggaran';

    protected $fillable = [
        'kategori', 'sub_kategori', 'deskripsi', 'poin', 'konsekuensi',
    ];

    public function poinSiswa()
    {
        return $this->hasMany(PoinSiswa::class, 'jenis_pelanggaran_id');
    }

    // Label kategori yang mudah dibaca
    public function getLabelKategoriAttribute(): string
    {
        return match($this->kategori) {
            'pelanggaran_ringan'       => 'Pelanggaran Ringan',
            'pelanggaran_sedang'       => 'Pelanggaran Sedang',
            'pelanggaran_berat'        => 'Pelanggaran Berat',
            'pelanggaran_sangat_berat' => 'Pelanggaran Sangat Berat',
            'reward'                   => 'Reward',
            default                    => $this->kategori,
        };
    }

    public function getIsRewardAttribute(): bool
    {
        return $this->kategori === 'reward';
    }
}