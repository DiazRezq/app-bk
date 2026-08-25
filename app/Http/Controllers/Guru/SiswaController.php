<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Imports\SiswaImport;
use App\Models\User;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'siswa')
                     ->with('siswaProfile')
                     ->latest();

        // Search by nama
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhereHas('siswaProfile', function ($q) use ($search) {
                      $q->where('nis', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by kelas
        if ($request->filled('kelas')) {
            $query->whereHas('siswaProfile', function ($q) use ($request) {
                $q->where('kelas', $request->kelas);
            });
        }

        $siswas = $query->paginate(20)->withQueryString();

        // Ambil daftar kelas unik untuk dropdown filter
        $kelasList = \App\Models\SiswaProfile::select('kelas')
                        ->whereNotNull('kelas')
                        ->distinct()
                        ->orderBy('kelas')
                        ->pluck('kelas');

        return view('guru.siswa.index', compact('siswas', 'kelasList'));
    }

    public function show(User $user)
    {
        abort_if($user->role !== 'siswa', 403);
        $user->load('siswaProfile');

        return view('guru.siswa.show', compact('user'));
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls', 'max:2048'],
        ]);

        Excel::import(new SiswaImport, $request->file('file'));

        return back()->with('success', 'Data siswa berhasil diimport.');
    }

    public function destroy(User $user)
{
    abort_if($user->role !== 'siswa', 403);

    $kelasDiassign = auth()->user()->getKelasDiassign();

    // Kalau guru belum punya assignment kelas, tetap boleh hapus siswa
    // Kalau sudah ada assignment, validasi kelas siswa
    if (count($kelasDiassign) > 0) {
        abort_if(
            !in_array($user->siswaProfile?->kelas, $kelasDiassign),
            403,
            'Tidak bisa hapus siswa di luar kelas yang di-assign.'
        );
    }

    $nama = $user->name;
    $user->delete();

    return back()->with('success', "Data siswa {$nama} berhasil dihapus.");
}

       
    
}