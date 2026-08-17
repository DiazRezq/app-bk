<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $instrumen->judul }}</title>
</head>
<body style="font-family: sans-serif; padding: 40px; max-width: 700px; margin: 0 auto;">

    <h1>{{ $instrumen->judul }}</h1>
    @if($instrumen->deskripsi)
        <p style="color: #6b7280;">{{ $instrumen->deskripsi }}</p>
    @endif
    <p style="color: #6b7280; font-size: 0.875rem;">
        {{ $instrumen->questions->count() }} pertanyaan — semua wajib dijawab.
    </p>

    <form action="{{ route('siswa.instrumen.submit', $instrumen) }}" method="POST">
        @csrf

        @foreach($instrumen->questions as $q)
            <div style="border: 1px solid #e5e7eb; border-radius: 8px; padding: 20px; margin-bottom: 16px;">
                <p style="margin: 0 0 12px 0; font-weight: bold;">
                    {{ $loop->iteration }}. {{ $q->pertanyaan }}
                </p>

                @if($q->tipe_jawaban === 'text')
                    <textarea name="jawaban[{{ $q->id }}]" rows="3" required
                              style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px;">{{ old('jawaban.' . $q->id) }}</textarea>

                @elseif($q->tipe_jawaban === 'pilihan_ganda')
                    @foreach($q->opsi_jawaban as $opsi)
                        <label style="display: flex; align-items: center; margin-bottom: 8px; cursor: pointer;">
                            <input type="radio" name="jawaban[{{ $q->id }}]" value="{{ $opsi }}" required
                                   style="margin-right: 10px;">
                            {{ $opsi }}
                        </label>
                    @endforeach

                @elseif($q->tipe_jawaban === 'skala')
                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                        @foreach($q->opsi_jawaban as $opsi)
                            <label style="border: 2px solid #e5e7eb; border-radius: 8px; padding: 8px 16px;
                                          cursor: pointer; text-align: center; flex: 1; min-width: 80px;">
                                <input type="radio" name="jawaban[{{ $q->id }}]" value="{{ $opsi }}" required
                                       style="display: block; margin: 0 auto 6px auto;">
                                {{ $opsi }}
                            </label>
                        @endforeach
                    </div>
                @endif

                @error('jawaban.' . $q->id)
                    <span style="color: red; font-size: 0.875rem;">Pertanyaan ini wajib dijawab.</span>
                @enderror
            </div>
        @endforeach

        <button type="submit"
                style="background: #3b82f6; color: white; padding: 12px 32px; border: none;
                       border-radius: 6px; cursor: pointer; font-size: 1rem; width: 100%;">
            Kirim Jawaban
        </button>
    </form>

    <br>
    <a href="{{ route('siswa.instrumen.index') }}">← Kembali</a>

</body>
</html>