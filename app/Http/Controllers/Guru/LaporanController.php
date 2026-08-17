<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\LaporanKonseling;
use App\Models\User;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index()
    {
        $laporan = LaporanKonseling::where('guru_id', auth()->id())
                                   ->with(['siswa', 'booking'])
                                   ->latest()
                                   ->paginate(15);

        return view('guru.laporan.index', compact('laporan'));
    }

    public function create(Request $request)
    {
        // Ambil daftar siswa untuk dropdown
        $siswas = User::where('role', 'siswa')
                      ->with('siswaProfile')
                      ->get();

        // Kalau dari halaman booking, pre-select booking
        $booking = null;
        if ($request->booking_id) {
            $booking = Booking::with('siswa')
                              ->where('guru_id', auth()->id())
                              ->findOrFail($request->booking_id);
        }

        return view('guru.laporan.create', compact('siswas', 'booking'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id'           => ['required', 'exists:users,id'],
            'booking_id'         => ['nullable', 'exists:bookings,id'],
            'tanggal'            => ['required', 'date'],
            'hasil_konseling'    => ['required', 'string'],
            'rekomendasi'        => ['nullable', 'string'],
            'status_perkembangan'=> ['required', 'in:baik,cukup,perlu_perhatian'],
        ]);

        LaporanKonseling::create([
            'guru_id'             => auth()->id(),
            'siswa_id'            => $request->siswa_id,
            'booking_id'          => $request->booking_id ?: null,
            'tanggal'             => $request->tanggal,
            'hasil_konseling'     => $request->hasil_konseling,
            'rekomendasi'         => $request->rekomendasi,
            'status_perkembangan' => $request->status_perkembangan,
        ]);

        // Kalau dari booking, ubah status booking jadi completed
        if ($request->booking_id) {
            Booking::where('id', $request->booking_id)
                   ->where('guru_id', auth()->id())
                   ->update(['status' => 'completed']);
        }

        return redirect()->route('guru.laporan.index')
                         ->with('success', 'Laporan konseling berhasil disimpan.');
    }

    public function show(LaporanKonseling $laporan)
    {
        abort_if($laporan->guru_id !== auth()->id(), 403);
        $laporan->load(['siswa.siswaProfile', 'guru', 'booking']);

        return view('guru.laporan.show', compact('laporan'));
    }

    public function exportPdf(LaporanKonseling $laporan)
{
    abort_if($laporan->guru_id !== auth()->id(), 403);
    $laporan->load(['siswa.siswaProfile', 'guru', 'booking']);

    $pdf = Pdf::loadView('guru.laporan.pdf', compact('laporan'));

    return $pdf->download('laporan-konseling-' . $laporan->siswa->name . '-' . $laporan->tanggal . '.pdf');
}
}