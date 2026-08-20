@php use Illuminate\Support\Facades\Storage; @endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $instrumen->judul }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen">

    {{-- Header --}}
    <div class="bg-violet-600 px-4 py-4 sticky top-0 z-10">
        <div class="max-w-2xl mx-auto flex items-center justify-between">
            <div>
                <h1 class="text-white font-semibold text-sm">{{ $instrumen->judul }}</h1>
                <p class="text-violet-200 text-xs mt-0.5">
                    {{ $instrumen->questions->count() }} pertanyaan · Semua wajib dijawab
                </p>
            </div>
            <a href="{{ route('siswa.instrumen.index') }}"
               class="text-violet-200 hover:text-white text-xs">
                Batal
            </a>
        </div>
    </div>

    {{-- Progress bar --}}
    <div class="bg-violet-700 h-1">
        <div id="progress-bar" class="bg-white h-1 transition-all duration-300" style="width: 0%"></div>
    </div>

    <form action="{{ route('siswa.instrumen.submit', $instrumen) }}" method="POST"
          id="formInstrumen" class="max-w-2xl mx-auto px-4 py-6 pb-28">
        @csrf

        @foreach($instrumen->questions as $q)
            <div class="bg-white rounded-xl border border-gray-200 p-5 mb-4
                        question-card" data-index="{{ $loop->index }}">

                {{-- Nomor & pertanyaan --}}
                <div class="flex items-start gap-3 mb-4">
                    <span class="w-7 h-7 rounded-full bg-violet-100 text-violet-700 text-xs font-bold
                                 flex items-center justify-center shrink-0 mt-0.5">
                        {{ $loop->iteration }}
                    </span>
                    <p class="text-sm font-medium text-gray-800 leading-relaxed">
                        {{ $q->pertanyaan }}
                    </p>
                </div>

                @if($q->tipe_jawaban === 'text')
                    <textarea name="jawaban[{{ $q->id }}]" rows="3" required
                              placeholder="Tulis jawabanmu di sini..."
                              class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                     focus:outline-none focus:ring-2 focus:ring-violet-300
                                     placeholder-gray-300 answer-field"
                              data-qid="{{ $q->id }}"
                              oninput="updateProgress()">{{ old('jawaban.' . $q->id) }}</textarea>

                @elseif($q->tipe_jawaban === 'pilihan_ganda')
                    <div class="space-y-2">
                        @foreach($q->opsi_jawaban as $i => $opsi)
                            <label class="flex items-center gap-3 border border-gray-200 rounded-lg
                                          p-3 cursor-pointer hover:border-violet-300 hover:bg-violet-50
                                          transition-colors has-[:checked]:border-violet-500
                                          has-[:checked]:bg-violet-50">
                                <input type="radio" name="jawaban[{{ $q->id }}]"
                                       value="{{ $opsi }}" required
                                       class="accent-violet-600 answer-field"
                                       data-qid="{{ $q->id }}"
                                       onchange="updateProgress()">
                                <span class="text-sm text-gray-700">{{ $opsi }}</span>
                            </label>
                        @endforeach
                    </div>

                @elseif($q->tipe_jawaban === 'skala')
                    <div class="grid gap-2"
                         style="grid-template-columns: repeat({{ count($q->opsi_jawaban) }}, 1fr)">
                        @foreach($q->opsi_jawaban as $opsi)
                            <label class="flex flex-col items-center gap-1.5 border border-gray-200
                                          rounded-lg p-3 cursor-pointer hover:border-violet-300
                                          hover:bg-violet-50 transition-colors text-center
                                          has-[:checked]:border-violet-500 has-[:checked]:bg-violet-50">
                                <input type="radio" name="jawaban[{{ $q->id }}]"
                                       value="{{ $opsi }}" required
                                       class="accent-violet-600 answer-field"
                                       data-qid="{{ $q->id }}"
                                       onchange="updateProgress()">
                                <span class="text-xs text-gray-600">{{ $opsi }}</span>
                            </label>
                        @endforeach
                    </div>
                @endif

                @error('jawaban.' . $q->id)
                    <p class="text-red-500 text-xs mt-2">Pertanyaan ini wajib dijawab.</p>
                @enderror
            </div>
        @endforeach

    </form>

    {{-- Fixed bottom submit --}}
    <div class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 px-4 py-3">
        <div class="max-w-2xl mx-auto flex items-center justify-between gap-4">
            <div class="text-xs text-gray-400">
                <span id="answered-count">0</span>/{{ $instrumen->questions->count() }} dijawab
            </div>
            <button type="submit" form="formInstrumen"
                    class="flex-1 bg-violet-600 hover:bg-violet-700 text-white text-sm font-medium
                           py-2.5 rounded-lg transition-colors">
                Kirim Jawaban
            </button>
        </div>
    </div>

<script>
    const totalQuestions = {{ $instrumen->questions->count() }};

    function updateProgress() {
        const answered = new Set();

        // Text areas
        document.querySelectorAll('textarea.answer-field').forEach(el => {
            if (el.value.trim()) answered.add(el.dataset.qid);
        });

        // Radio buttons
        document.querySelectorAll('input[type="radio"].answer-field:checked').forEach(el => {
            answered.add(el.dataset.qid);
        });

        const count = answered.size;
        const pct   = totalQuestions > 0 ? (count / totalQuestions * 100) : 0;

        document.getElementById('progress-bar').style.width = pct + '%';
        document.getElementById('answered-count').textContent = count;
    }

    // Init
    updateProgress();
</script>

</body>
</html>