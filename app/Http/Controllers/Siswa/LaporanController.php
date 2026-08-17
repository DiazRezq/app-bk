<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\LaporanKonseling;

class LaporanController extends Controller
{
    public function index()
    {
        $laporan = LaporanKonseling::where('siswa_id', auth()->id())
                                   ->with('guru')
                                   ->latest()
                                   ->paginate(10);

        return view('siswa.laporan.index', compact('laporan'));
    }

    public function show(LaporanKonseling $laporan)
    {
        abort_if($laporan->siswa_id !== auth()->id(), 403);
        $laporan->load(['guru', 'booking']);

        return view('siswa.laporan.show', compact('laporan'));
    }
}