<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\PoinSiswa;
use Illuminate\Http\Request;

class PoinController extends Controller
{
    public function index(Request $request)
    {
        $semester = $request->get('semester', $this->semesterAktif());

        $riwayat = PoinSiswa::where('siswa_id', auth()->id())
                            ->where('semester', $semester)
                            ->with(['jenis', 'guru'])
                            ->latest()
                            ->get();

        $totalPoin        = 100 + $riwayat->sum('poin');
        $totalReward      = $riwayat->where('poin', '>', 0)->sum('poin');
        $totalPelanggaran = $riwayat->where('poin', '<', 0)->sum('poin');

        // Semua semester yang punya data
        $semesterList = PoinSiswa::where('siswa_id', auth()->id())
                                 ->distinct('semester')
                                 ->pluck('semester');

        return view('siswa.poin.index', compact(
            'riwayat', 'totalPoin', 'totalReward',
            'totalPelanggaran', 'semester', 'semesterList'
        ));
    }

    private function semesterAktif(): string
    {
        $bulan = now()->month;
        $tahun = now()->year;
        $sem   = $bulan >= 7 ? 1 : 2;
        $ta    = $bulan >= 7 ? "{$tahun}/" . ($tahun+1) : ($tahun-1) . "/{$tahun}";
        return "{$ta}-{$sem}";
    }
}