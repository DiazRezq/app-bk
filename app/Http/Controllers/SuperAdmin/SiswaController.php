<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\SiswaProfile;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AlumniExport;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'siswa')->with('siswaProfile');

        if ($request->filled('status')) {
            $query->whereHas('siswaProfile', fn($q) => $q->where('status', $request->status));
        }

        if ($request->filled('kelas')) {
            $query->whereHas('siswaProfile', fn($q) => $q->where('kelas', $request->kelas));
        }

        $siswas    = $query->latest()->paginate(20)->withQueryString();
        $kelasList = SiswaProfile::distinct('kelas')->whereNotNull('kelas')->orderBy('kelas')->pluck('kelas');

        return view('superadmin.siswa.index', compact('siswas', 'kelasList'));
    }

    // Update kelas satu siswa
    public function updateKelas(Request $request, User $user)
    {
        $request->validate([
            'kelas_baru'   => ['required', 'string', 'max:20'],
            'tahun_ajaran' => ['required', 'string'],
        ]);

        $user->siswaProfile->update([
            'kelas'       => $request->kelas_baru,
            'tahun_ajaran'=> $request->tahun_ajaran,
        ]);

        return back()->with('success', "Kelas {$user->name} berhasil diperbarui.");
    }

    // Tandai siswa sebagai lulus
    public function luluskan(Request $request, User $user)
    {
        $request->validate([
            'tahun_lulus' => ['required', 'string'],
        ]);

        $user->siswaProfile->update([
            'status'      => 'lulus',
            'tahun_lulus' => $request->tahun_lulus,
        ]);

        return back()->with('success', "{$user->name} ditandai sebagai alumni.");
    }

    public function importSiswa(Request $request)
{
    $request->validate([
        'file' => ['required', 'file', 'mimes:xlsx,xls', 'max:5120'],
    ]);

    $import = new \App\Imports\SiswaImport;
    Excel::import($import, $request->file('file'));

    $imported = $import->getImported();
    $skipped  = $import->getSkipped();

    $pesan = "{$imported} siswa berhasil diimport.";
    if ($skipped > 0) {
        $pesan .= " {$skipped} siswa dilewati (NIS sudah terdaftar).";
    }

    return back()->with('success', $pesan);
}

    // Kenaikan kelas massal via Excel
    public function uploadKenaikanKelas(Request $request)
    {
        $request->validate([
            'file'         => ['required', 'file', 'mimes:xlsx,xls'],
            'tahun_ajaran' => ['required', 'string'],
        ]);

        Excel::import(
            new \App\Imports\KenaikanKelasImport($request->tahun_ajaran),
            $request->file('file')
        );

        return back()->with('success', 'Kenaikan kelas massal berhasil diproses.');
    }

    // Export alumni Excel
    public function exportExcel(Request $request)
    {
        $tahunLulus = $request->tahun_lulus;
        return Excel::download(new AlumniExport($tahunLulus), 'alumni-' . ($tahunLulus ?? 'semua') . '.xlsx');
    }

    // Export alumni PDF
    public function exportPdf(Request $request)
    {
        $tahunLulus = $request->tahun_lulus;
        $query = SiswaProfile::where('status', 'lulus')->with('user');
        if ($tahunLulus) {
            $query->where('tahun_lulus', $tahunLulus);
        }
        $alumni = $query->orderBy('tahun_lulus')->get();

        $pdf = Pdf::loadView('superadmin.siswa.alumni-pdf', compact('alumni', 'tahunLulus'));
        return $pdf->download('alumni-' . ($tahunLulus ?? 'semua') . '.pdf');
    }

    public function destroy(User $user)
{
    abort_if($user->role !== 'siswa', 403);
    $nama = $user->name;
    $user->delete();

    return back()->with('success', "Data siswa {$nama} berhasil dihapus.");
}
}