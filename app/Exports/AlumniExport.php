<?php

namespace App\Exports;

use App\Models\SiswaProfile;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AlumniExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(private ?string $tahunLulus = null) {}

    public function collection()
    {
        $query = SiswaProfile::where('status', 'lulus')->with('user');
        if ($this->tahunLulus) {
            $query->where('tahun_lulus', $this->tahunLulus);
        }
        return $query->orderBy('tahun_lulus')->get();
    }

    public function headings(): array
    {
        return [
            'NIS', 'Nama', 'Jenis Kelamin', 'Tanggal Lahir',
            'Alamat', 'No. HP', 'Nama Orang Tua', 'No. HP Orang Tua',
            'Kelas Terakhir', 'Tahun Lulus',
        ];
    }

    public function map($row): array
    {
        return [
            $row->nis,
            $row->user->name,
            $row->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
            $row->tanggal_lahir,
            $row->alamat,
            $row->no_hp,
            $row->nama_ortu,
            $row->no_hp_ortu,
            $row->kelas,
            $row->tahun_lulus,
        ];
    }
}