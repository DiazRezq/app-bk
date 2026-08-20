<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Instrument;
use App\Models\Question;
use Illuminate\Http\Request;

class InstrumenController extends Controller
{
    public function index()
    {
        $instrumens = Instrument::where('guru_id', auth()->id())
                                ->withCount('questions')
                                ->latest()
                                ->paginate(10);

        return view('guru.instrumen.index', compact('instrumens'));
    }

    public function create()
    {
        return view('guru.instrumen.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'     => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        Instrument::create([
            'guru_id'   => auth()->id(),
            'judul'     => $request->judul,
            'deskripsi' => $request->deskripsi,
            'status'    => 'draft',
        ]);

        return redirect()->route('guru.instrumen.index')
                         ->with('success', 'Instrumen berhasil dibuat. Tambahkan pertanyaan sekarang.');
    }

    public function show(Instrument $instrumen)
    {
        abort_if($instrumen->guru_id !== auth()->id(), 403);
        $instrumen->load('questions');

        return view('guru.instrumen.show', compact('instrumen'));
    }

    // Tambah pertanyaan ke instrumen
    public function addQuestion(Request $request, Instrument $instrumen)
    {
        abort_if($instrumen->guru_id !== auth()->id(), 403);

        $request->validate([
            'pertanyaan'   => ['required', 'string'],
            'tipe_jawaban' => ['required', 'in:text,pilihan_ganda,skala'],
            'opsi_jawaban' => ['nullable', 'string'],
        ]);

        $opsi = null;
        if (in_array($request->tipe_jawaban, ['pilihan_ganda', 'skala'])) {
            // Pisahkan opsi berdasarkan baris baru
            $opsi = array_filter(
                array_map('trim', explode("\n", $request->opsi_jawaban ?? ''))
            );
            $opsi = array_values($opsi);
        }

        $urutan = $instrumen->questions()->max('urutan') + 1;

        Question::create([
            'instrument_id' => $instrumen->id,
            'pertanyaan'    => $request->pertanyaan,
            'tipe_jawaban'  => $request->tipe_jawaban,
            'opsi_jawaban' => $opsi ?: null,
            'urutan'        => $urutan,
        ]);

        return back()->with('success', 'Pertanyaan berhasil ditambahkan.');
    }

    // Publish instrumen agar bisa diisi siswa
    public function publish(Instrument $instrumen)
    {
        abort_if($instrumen->guru_id !== auth()->id(), 403);
        abort_if($instrumen->questions()->count() === 0, 422, 'Tambahkan minimal 1 pertanyaan sebelum publish.');

        $instrumen->update([
            'status'       => 'published',
            'published_at' => now(),
        ]);

        return back()->with('success', 'Instrumen berhasil dipublikasikan.');
    }

    // Tutup instrumen
    public function close(Instrument $instrumen)
    {
        abort_if($instrumen->guru_id !== auth()->id(), 403);

        $instrumen->update(['status' => 'closed']);

        return back()->with('success', 'Instrumen ditutup.');
    }

    // Rekapitulasi jawaban
    public function rekap(Instrument $instrumen)
    {
        abort_if($instrumen->guru_id !== auth()->id(), 403);
        $instrumen->load(['questions.responses.siswa']);

        return view('guru.instrumen.rekap', compact('instrumen'));
    }

    public function edit(Instrument $instrumen)
{
    abort_if($instrumen->guru_id !== auth()->id(), 403);
    return view('guru.instrumen.edit', compact('instrumen'));
}

public function update(Request $request, Instrument $instrumen)
{
    abort_if($instrumen->guru_id !== auth()->id(), 403);

    $request->validate([
        'judul'     => ['required', 'string', 'max:255'],
        'deskripsi' => ['nullable', 'string'],
    ]);

    $instrumen->update([
        'judul'     => $request->judul,
        'deskripsi' => $request->deskripsi,
    ]);

    return back()->with('success', 'Instrumen berhasil diperbarui.');
}

public function destroy(Instrument $instrumen)
{
    abort_if($instrumen->guru_id !== auth()->id(), 403);
    $instrumen->questions()->each(fn($q) => $q->responses()->delete());
    $instrumen->questions()->delete();
    $instrumen->delete();

    return redirect()->route('guru.instrumen.index')
                     ->with('success', 'Instrumen berhasil dihapus.');
}

public function destroyQuestion(Instrument $instrumen, Question $question)
{
    abort_if($instrumen->guru_id !== auth()->id(), 403);
    $question->responses()->delete();
    $question->delete();

    return back()->with('success', 'Pertanyaan berhasil dihapus.');
}
}