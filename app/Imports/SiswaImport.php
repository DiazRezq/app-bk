<?php

namespace App\Imports;

use App\Models\User;
use App\Models\SiswaProfile;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;

class SiswaImport implements ToModel, WithHeadingRow, SkipsOnError
{
    use SkipsErrors;

    public function model(array $row): ?User
    {
        $nis  = trim($row['nis'] ?? '');
        $nama = trim($row['nama'] ?? '');

        // Lewati baris kosong
        if (empty($nis) || empty($nama)) {
            return null;
        }

        // Lewati kalau NIS sudah ada
        if (User::where('username', $nis)->exists()) {
            return null;
        }

        // Buat akun siswa
        $user = User::create([
            'name'     => $nama,
            'username' => $nis,
            'email'    => null,
            'role'     => 'siswa',
            'password' => Hash::make($nis),
        ]);

        // Buat profil siswa
        SiswaProfile::create([
            'user_id' => $user->id,
            'nis'     => $nis,
            'kelas'   => trim($row['kelas'] ?? ''),
        ]);

        return $user;
    }
}