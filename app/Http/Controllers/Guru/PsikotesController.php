<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Psikotes;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PsikotesController extends Controller
{
    public function index()
    {
        $psikotes = Psikotes::with(['siswa', 'uploader'])
                            ->latest()
                            ->paginate(15);

        return view('guru.psikotes.index', compact('psikotes'));
    }

    public function create()
    {
        $siswas = User::where('role', 'siswa')->with('siswaProfile')->get();
        return view('guru.psikotes.create', compact('siswas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id'     => ['required', 'exists:users,id'],
            'nama_tes'     => ['required', 'string', 'max:255'],
            'biro_psikotes'=> ['nullable', 'string', 'max:255'],
            'tanggal_tes'  => ['required', 'date'],
            'file_hasil'   => ['required', 'file', 'mimes:pdf', 'max:5120'],
            'catatan'      => ['nullable', 'string'],
        ]);

        $path = $request->file('file_hasil')
                        ->store('psikotes', 'public');

        Psikotes::create([
            'siswa_id'      => $request->siswa_id,
            'uploaded_by'   => auth()->id(),
            'nama_tes'      => $request->nama_tes,
            'biro_psikotes' => $request->biro_psikotes,
            'tanggal_tes'   => $request->tanggal_tes,
            'file_hasil'    => $path,
            'catatan'       => $request->catatan,
        ]);

        return redirect()->route('guru.psikotes.index')
                         ->with('success', 'Hasil psikotest berhasil diupload.');
    }
}