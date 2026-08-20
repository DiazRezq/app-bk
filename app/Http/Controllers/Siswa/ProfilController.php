<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    // Tampilkan form edit profil
    public function edit()
    {
        $user    = auth()->user();
        $profil  = $user->siswaProfile;

        return view('siswa.profil.edit', compact('user', 'profil'));
    }

    // Simpan perubahan profil
    public function update(Request $request)
    {
        $request->validate([
            'nama'          => ['required', 'string', 'max:255'],
            'kelas'         => ['required', 'string', 'max:50'],
            'wali_kelas'    => ['nullable', 'string', 'max:255'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'tanggal_lahir' => ['required', 'date'],
            'alamat'        => ['required', 'string'],
            'no_hp'         => ['required', 'string', 'max:20'],
            'nama_ortu'     => ['nullable', 'string', 'max:255'],
            'no_hp_ortu'    => ['nullable', 'string', 'max:20'],
            'foto'          => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $user   = auth()->user();
        $profil = $user->siswaProfile;

        // Update nama di tabel users
        $user->update(['name' => $request->nama]);

        // Handle upload foto
        $fotoPath = $profil->foto ?? null;
        if ($request->hasFile('foto')) {
            // Hapus foto lama kalau ada
            if ($fotoPath) {
                Storage::disk('public')->delete($fotoPath);
            }
            $fotoPath = $request->file('foto')->store('foto-siswa', 'public');
        }

        // Update atau buat profil
        $profil->update([
            'kelas'         => $request->kelas,
            'wali_kelas'    => $request->wali_kelas,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat'        => $request->alamat,
            'no_hp'         => $request->no_hp,
            'nama_ortu'     => $request->nama_ortu,
            'no_hp_ortu'    => $request->no_hp_ortu,
            'foto'          => $fotoPath,
        ]);

        return redirect()->route('siswa.profil.edit')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}