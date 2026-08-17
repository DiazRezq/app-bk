<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Jawaban</title>
</head>
<body style="font-family: sans-serif; padding: 40px; max-width: 800px; margin: 0 auto;">

    <h1>Rekap: {{ $instrumen->judul }}</h1>
    <p style="color: #6b7280;">
        Total responden: <strong>{{ $instrumen->questions->first()?->responses->pluck('siswa_id')->unique()->count() ?? 0 }} siswa</strong>
    </p>

    @foreach($instrumen->questions as $q)
        <div style="border: 1px solid #e5e7eb; border-radius: 8px; padding: 20px; margin-bottom: 20px;">
            <h3 style="margin: 0 0 12px 0; font-size: 1rem;">
                {{ $loop->iteration }}. {{ $q->pertanyaan }}
                <span style="font-size: 0.8rem; color: #6b7280; font-weight: normal;">
                    ({{ $q->responses->count() }} jawaban)
                </span>
            </h3>

            @if($q->tipe_jawaban === 'text')
                {{-- Tampilkan semua jawaban teks --}}
                @forelse($q->responses as $resp)
                    <div style="background: #f9fafb; padding: 8px 12px; border-radius: 6px;
                                margin-bottom: 6px; font-size: 0.875rem;">
                        <strong>{{ $resp->siswa->name }}:</strong> {{ $resp->jawaban }}
                    </div>
                @empty
                    <p style="color: #9ca3af; font-size: 0.875rem;">Belum ada jawaban.</p>
                @endforelse

            @else
                {{-- Hitung frekuensi per opsi --}}
                @php
                    $frekuensi = $q->responses->groupBy('jawaban')->map->count();
                    $total     = $q->responses->count();
                @endphp
                @if($total > 0)
                    @foreach($q->opsi_jawaban as $opsi)
                        @php $count = $frekuensi[$opsi] ?? 0; $persen = $total > 0 ? round($count / $total * 100) : 0; @endphp
                        <div style="margin-bottom: 8px;">
                            <div style="display: flex; justify-content: space-between;
                                        font-size: 0.875rem; margin-bottom: 3px;">
                                <span>{{ $opsi }}</span>
                                <span>{{ $count }} ({{ $persen }}%)</span>
                            </div>
                            <div style="background: #e5e7eb; border-radius: 4px; height: 12px;">
                                <div style="background: #3b82f6; width: {{ $persen }}%;
                                            height: 100%; border-radius: 4px;"></div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p style="color: #9ca3af; font-size: 0.875rem;">Belum ada jawaban.</p>
                @endif
            @endif
        </div>
    @endforeach

    <a href="{{ route('guru.instrumen.show', $instrumen) }}">← Kembali ke Instrumen</a>

</body>
</html>