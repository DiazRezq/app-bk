<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\WaliKelas;
use App\Models\SiswaProfile;
use Illuminate\Http\Request;

class WaliKelasController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'kelas'       => ['required', 'string'],
            'nama_wali'   => ['required', 'string', 'max:255'],
            'tahun_ajaran'=> ['required', 'string'],
        ]);

        // Simpan atau update wali kelas
        WaliKelas::updateOrCreate(
            ['kelas' => $request->kelas],
            [
                'nama_wali'    => $request->nama_wali,
                'tahun_ajaran' => $request->tahun_ajaran,
            ]
        );

        // Update semua siswa di kelas tersebut
        SiswaProfile::where('kelas', $request->kelas)
                    ->update(['wali_kelas' => $request->nama_wali]);

        return back()->with('success', "Wali kelas {$request->kelas} berhasil diset ke {$request->nama_wali}.");
    }
}