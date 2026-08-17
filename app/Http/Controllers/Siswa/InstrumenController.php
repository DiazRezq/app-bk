<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Instrument;
use App\Models\StudentResponse;
use Illuminate\Http\Request;

class InstrumenController extends Controller
{
    public function index()
    {
        // Ambil instrumen yang published
        $instrumens = Instrument::where('status', 'published')
                                ->withCount('questions')
                                ->latest()
                                ->get();

        // Cek instrumen mana yang sudah diisi siswa ini
       // Cek instrumen mana yang sudah diisi siswa ini
$instrumentIds = $instrumens->pluck('id');

$sudahIsi = StudentResponse::whereHas('question', function ($q) use ($instrumentIds) {
                $q->whereIn('instrument_id', $instrumentIds);
            })
            ->where('siswa_id', auth()->id())
            ->with('question')
            ->get()
            ->pluck('question.instrument_id')
            ->unique()
            ->toArray();
        return view('siswa.instrumen.index', compact('instrumens', 'sudahIsi'));
    }

    public function show(Instrument $instrumen)
    {
        abort_if($instrumen->status !== 'published', 403, 'Instrumen ini tidak tersedia.');

        // Cek apakah sudah mengisi
        $sudahIsi = StudentResponse::whereHas('question', function ($q) use ($instrumen) {
                        $q->where('instrument_id', $instrumen->id);
                    })
                    ->where('siswa_id', auth()->id())
                    ->exists();

        if ($sudahIsi) {
            return redirect()->route('siswa.instrumen.index')
                             ->with('info', 'Kamu sudah mengisi instrumen ini.');
        }

        $instrumen->load('questions');

        return view('siswa.instrumen.show', compact('instrumen'));
    }

    public function submit(Request $request, Instrument $instrumen)
    {
        abort_if($instrumen->status !== 'published', 403);

        $instrumen->load('questions');

        // Validasi semua pertanyaan harus dijawab
        $rules = [];
        foreach ($instrumen->questions as $q) {
            $rules['jawaban.' . $q->id] = ['required', 'string'];
        }
        $request->validate($rules);

        // Simpan semua jawaban
        foreach ($instrumen->questions as $q) {
            StudentResponse::create([
                'question_id' => $q->id,
                'siswa_id'    => auth()->id(),
                'jawaban'     => $request->input('jawaban.' . $q->id),
            ]);
        }

        return redirect()->route('siswa.instrumen.index')
                         ->with('success', 'Jawaban berhasil disimpan. Terima kasih!');
    }
}