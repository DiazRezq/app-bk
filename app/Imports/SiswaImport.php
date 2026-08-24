<?php

namespace App\Imports;

use App\Models\User;
use App\Models\SiswaProfile;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Illuminate\Support\Collection;

class SiswaImport implements ToCollection, SkipsOnError
{
    use SkipsErrors;

    private string $kelas       = '';
    private string $waliKelas   = '';
    private string $tahunAjaran = '';
    private int    $imported    = 0;
    private int    $skipped     = 0;

    public function collection(Collection $rows)
    {
        // ─── Baca header ───────────────────────────────────────────
        // Baris 1: "DAFTAR SISWA KELAS IX-A"
        $baris1 = strtoupper(trim($rows[0][0] ?? ''));
        if (preg_match('/KELAS\s+([A-Z0-9\-]+)/i', $baris1, $m)) {
            // Normalisasi: IX-A → 9A, VII-B → 7B, dst
            $this->kelas = $this->normalisasiKelas($m[1]);
        }

        // Baris 3: "SMP TARUNA BAKTI - TAHUN AJARAN 2026/2027"
        $baris3 = trim($rows[2][0] ?? '');
        if (preg_match('/TAHUN AJARAN\s+([\d\/]+)/i', $baris3, $m)) {
            $this->tahunAjaran = $m[1];
        }

        // Baris 4: "Wali Kelas: Dra. Elly Sarimanah"
        $baris4 = trim($rows[3][0] ?? '');
        if (preg_match('/Wali Kelas\s*:\s*(.+)/i', $baris4, $m)) {
            $this->waliKelas = trim($m[1]);
        }

        // ─── Baca data siswa (mulai baris ke-6, index 5) ───────────
        foreach ($rows->slice(5) as $row) {
            $no     = trim($row[0] ?? '');
            $nis    = trim($row[1] ?? '');
            $nama   = trim($row[2] ?? '');
            $lf     = strtoupper(trim($row[3] ?? ''));

            // Skip baris kosong atau baris yang bukan data (no bukan angka)
            if (empty($nis) || empty($nama) || !is_numeric($no)) {
                continue;
            }

            // Jenis kelamin: L → L, P → P (kolom L/F: L=Laki, F/P=Perempuan)
            $jenisKelamin = ($lf === 'L') ? 'L' : 'P';

            // Skip kalau NIS sudah ada
            if (User::where('username', $nis)->exists()) {
                $this->skipped++;
                continue;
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
                'user_id'       => $user->id,
                'nis'           => $nis,
                'kelas'         => $this->kelas,
                'wali_kelas'    => $this->waliKelas,
                'jenis_kelamin' => $jenisKelamin,
                'tahun_ajaran'  => $this->tahunAjaran,
            ]);

            $this->imported++;
        }
    }

    // Konversi format kelas romawi ke angka
    // IX-A → 9A, VIII-B → 8B, VII-C → 7C, X-A → 10A, dst
    private function normalisasiKelas(string $kelas): string
    {
        $kelas = strtoupper(trim($kelas));

        $romawi = [
            'XII' => '12', 'XI' => '11', 'X' => '10',
            'IX'  => '9',  'VIII' => '8', 'VII' => '7',
            'VI'  => '6',  'V'   => '5',  'IV'  => '4',
        ];

        foreach ($romawi as $rom => $arab) {
            // Cocokkan romawi diikuti pemisah (-, spasi) atau langsung huruf
            if (preg_match('/^' . $rom . '[-\s]?([A-Z0-9]*)$/i', $kelas, $m)) {
                return $arab . ($m[1] ?? '');
            }
        }

        // Kalau sudah format angka (9A, 10B), kembalikan apa adanya
        return $kelas;
    }

    public function getImported(): int { return $this->imported; }
    public function getSkipped(): int  { return $this->skipped; }
}