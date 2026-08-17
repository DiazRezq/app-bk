<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\LaporanKonseling;
use App\Models\Psikotes;
use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{
    public function index()
    {
        $laporan = LaporanKonseling::where('siswa_id', auth()->id())
                                   ->with('guru')
                                   ->latest()
                                   ->paginate(10);

        $psikotes = Psikotes::where('siswa_id', auth()->id())
                            ->latest()
                            ->get();

        return view('siswa.laporan.index', compact('laporan', 'psikotes'));
    }

    public function show(LaporanKonseling $laporan)
    {
        abort_if($laporan->siswa_id !== auth()->id(), 403);
        $laporan->load(['guru', 'booking']);

        return view('siswa.laporan.show', compact('laporan'));
    }
}