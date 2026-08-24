<?php

namespace App\Imports;

use App\Models\User;
use App\Models\SiswaProfile;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;

class KenaikanKelasImport implements ToModel, WithHeadingRow, SkipsOnError
{
    use SkipsErrors;

    public function __construct(private string $tahunAjaran) {}

    public function model(array $row): ?SiswaProfile
    {
        $nis      = trim($row['nis'] ?? '');
        $kelasBaru = trim($row['kelas_baru'] ?? '');

        if (empty($nis) || empty($kelasBaru)) return null;

        $profil = SiswaProfile::where('nis', $nis)->first();
        if (! $profil) return null;

        $profil->update([
            'kelas'        => $kelasBaru,
            'tahun_ajaran' => $this->tahunAjaran,
        ]);

        return null; // tidak perlu buat model baru
    }
}