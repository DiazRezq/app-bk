<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\JenisPelanggaran;
use Illuminate\Http\Request;

class MasterPoinController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->get('kategori', 'pelanggaran_ringan');

        $jenisList = JenisPelanggaran::where('kategori', $kategori)
                                     ->orderBy('sub_kategori')
                                     ->orderBy('poin')
                                     ->get();

        return view('superadmin.master-poin.index', compact('jenisList', 'kategori'));
    }

    public function update(Request $request, JenisPelanggaran $jenis)
    {
        $request->validate([
            'poin'         => ['required', 'integer'],
            'deskripsi'    => ['required', 'string'],
            'konsekuensi'  => ['nullable', 'string'],
            'sub_kategori' => ['nullable', 'string'],
        ]);

        $jenis->update($request->only(['poin', 'deskripsi', 'konsekuensi', 'sub_kategori']));

        return back()->with('success', 'Data berhasil diperbarui.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori'     => ['required', 'in:pelanggaran_ringan,pelanggaran_sedang,pelanggaran_berat,pelanggaran_sangat_berat,reward'],
            'sub_kategori' => ['nullable', 'string', 'max:100'],
            'deskripsi'    => ['required', 'string'],
            'poin'         => ['required', 'integer'],
            'konsekuensi'  => ['nullable', 'string'],
        ]);

        JenisPelanggaran::create($request->only([
            'kategori', 'sub_kategori', 'deskripsi', 'poin', 'konsekuensi'
        ]));

        return back()->with('success', 'Jenis baru berhasil ditambahkan.');
    }

    public function destroy(JenisPelanggaran $jenis)
    {
        // Cek apakah sudah dipakai di poin siswa
        if ($jenis->poinSiswa()->count() > 0) {
            return back()->with('error', 'Tidak bisa dihapus karena sudah digunakan di catatan poin siswa.');
        }

        $jenis->delete();
        return back()->with('success', 'Jenis berhasil dihapus.');
    }
}