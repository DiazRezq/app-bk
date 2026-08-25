<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\JenisPelanggaran;
use App\Models\PoinSiswa;
use App\Models\User;
use Illuminate\Http\Request;

class PoinController extends Controller
{
    // Halaman rekap poin semua siswa
    public function index(Request $request)
    {
        $guru          = auth()->user();
        $kelasDiassign = $guru->getKelasDiassign();
        $semester      = $request->get('semester', $this->semesterAktif());

        $siswas = User::where('role', 'siswa')
                      ->whereHas('siswaProfile', fn($q) =>
                          count($kelasDiassign) > 0
                              ? $q->whereIn('kelas', $kelasDiassign)
                              : $q
                      )
                      ->with(['siswaProfile', 'poinSiswa' => fn($q) =>
                          $q->where('semester', $semester)
                      ])
                      ->get()
                      ->map(function($siswa) {
                          $siswa->total_poin = 100 + $siswa->poinSiswa->sum('poin');
                          return $siswa;
                      })
                      ->sortBy('siswaProfile.kelas');

        return view('guru.poin.index', compact('siswas', 'semester'));
    }

    // Detail poin satu siswa
    public function show(Request $request, User $user)
    {
        abort_if($user->role !== 'siswa', 403);

        $semester = $request->get('semester', $this->semesterAktif());

        $riwayat = PoinSiswa::where('siswa_id', $user->id)
                            ->where('semester', $semester)
                            ->with(['jenis', 'guru'])
                            ->latest()
                            ->get();

        $totalPoin    = 100 + $riwayat->sum('poin');
        $totalReward  = $riwayat->where('poin', '>', 0)->sum('poin');
        $totalPelanggaran = $riwayat->where('poin', '<', 0)->sum('poin');

        $jenisList = JenisPelanggaran::orderBy('kategori')->orderBy('sub_kategori')->get()
                        ->groupBy('kategori');

        return view('guru.poin.show', compact(
            'user', 'riwayat', 'totalPoin',
            'totalReward', 'totalPelanggaran',
            'jenisList', 'semester'
        ));
    }

    // Tambah poin
    public function store(Request $request, User $user)
    {
        abort_if($user->role !== 'siswa', 403);

        $request->validate([
            'jenis_pelanggaran_id' => ['required', 'exists:jenis_pelanggaran,id'],
            'keterangan'           => ['nullable', 'string', 'max:500'],
            'tanggal'              => ['required', 'date'],
            'semester'             => ['required', 'string'],
        ]);

        $jenis = JenisPelanggaran::findOrFail($request->jenis_pelanggaran_id);

        PoinSiswa::create([
            'siswa_id'             => $user->id,
            'guru_id'              => auth()->id(),
            'jenis_pelanggaran_id' => $jenis->id,
            'poin'                 => $jenis->poin,
            'keterangan'           => $request->keterangan,
            'tanggal'              => $request->tanggal,
            'semester'             => $request->semester,
        ]);

        $tipe = $jenis->poin > 0 ? 'Reward' : 'Pelanggaran';
        return back()->with('success', "{$tipe} berhasil dicatat. Poin: {$jenis->poin}");
    }

    // Hapus entri poin
    public function destroy(PoinSiswa $poin)
    {
        abort_if($poin->guru_id !== auth()->id(), 403);
        $poin->delete();
        return back()->with('success', 'Catatan poin berhasil dihapus.');
    }

    private function semesterAktif(): string
    {
        $bulan = now()->month;
        $tahun = now()->year;
        $semester = $bulan >= 7 ? 1 : 2;
        $tahunAjaran = $bulan >= 7
            ? "{$tahun}/" . ($tahun + 1)
            : ($tahun - 1) . "/{$tahun}";
        return "{$tahunAjaran}-{$semester}";
    }
}