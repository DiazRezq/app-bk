<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\JadwalSetting;
use Illuminate\Http\Request;

class JadwalSettingController extends Controller
{
    public function edit()
    {
        $guru    = auth()->user();
        $jadwal  = $guru->jadwalSetting;

        return view('guru.jadwal.edit', compact('jadwal'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'jam_buka'          => ['required', 'date_format:H:i'],
            'jam_tutup'         => ['required', 'date_format:H:i', 'after:jam_buka'],
            'durasi_slot_menit' => ['required', 'integer', 'in:15,30,45,60'],
            'hari_aktif'        => ['required', 'array', 'min:1'],
            'hari_aktif.*'      => ['in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu'],
        ]);

        $guru = auth()->user();

        // updateOrCreate karena guru mungkin belum punya setting
        JadwalSetting::updateOrCreate(
            ['guru_id' => $guru->id],
            [
                'jam_buka'          => $request->jam_buka,
                'jam_tutup'         => $request->jam_tutup,
                'durasi_slot_menit' => $request->durasi_slot_menit,
                'hari_aktif'        => $request->hari_aktif,
            ]
        );

        return back()->with('success', 'Jadwal berhasil diperbarui.');
    }
}