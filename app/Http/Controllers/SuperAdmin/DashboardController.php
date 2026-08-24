<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\GuruKelasAssignment;

class DashboardController extends Controller
{
    public function index()
    {
        $totalGuru   = User::where('role', 'guru')->count();
        $totalSiswa  = User::where('role', 'siswa')->count();
        $totalAlumni = \App\Models\SiswaProfile::where('status', 'lulus')->count();
        $totalKelas  = GuruKelasAssignment::distinct('kelas')->count();

        $gurus = User::where('role', 'guru')
                     ->withCount('kelasAssignments')
                     ->latest()->take(5)->get();

        return view('superadmin.dashboard', compact(
            'totalGuru', 'totalSiswa', 'totalAlumni', 'totalKelas', 'gurus'
        ));
    }
}