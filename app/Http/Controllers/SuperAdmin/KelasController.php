<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\GuruKelasAssignment;
use App\Models\User;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        $gurus = User::where('role', 'guru')
                     ->with(['kelasAssignments' => function($q) {
                         $q->orderBy('level')->orderBy('kelas');
                     }])
                     ->get();

        $tahunAjaranList = GuruKelasAssignment::distinct('tahun_ajaran')
                            ->orderByDesc('tahun_ajaran')
                            ->pluck('tahun_ajaran');

        return view('superadmin.kelas.index', compact('gurus', 'tahunAjaranList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'guru_id'      => ['required', 'exists:users,id'],
            'kelas'        => ['required', 'string', 'max:20'],
            'level'        => ['required', 'integer', 'between:1,12'],
            'tahun_ajaran' => ['required', 'string', 'max:20'],
        ]);

        // Cek apakah kelas sudah ada di tahun ajaran ini
        $exists = GuruKelasAssignment::where('kelas', $request->kelas)
                                     ->where('tahun_ajaran', $request->tahun_ajaran)
                                     ->exists();

        if ($exists) {
            return back()->withErrors(['kelas' => "Kelas {$request->kelas} sudah di-assign ke guru lain di tahun ajaran ini."]);
        }

        GuruKelasAssignment::create($request->only(['guru_id', 'kelas', 'level', 'tahun_ajaran']));

        return back()->with('success', "Kelas {$request->kelas} berhasil di-assign.");
    }

    public function destroy(GuruKelasAssignment $assignment)
    {
        $assignment->delete();
        return back()->with('success', 'Assignment kelas berhasil dihapus.');
    }
}