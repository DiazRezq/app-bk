<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Angket & Instrumen</title>
</head>
<body style="font-family: sans-serif; padding: 40px;">

    <h1>Angket & Instrumen</h1>

    @if(session('success'))
        <div style="background: #d1fae5; padding: 12px; border-radius: 6px; margin-bottom: 16px;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('info'))
        <div style="background: #eff6ff; padding: 12px; border-radius: 6px; margin-bottom: 16px;">
            {{ session('info') }}
        </div>
    @endif

    <div style="display: grid; gap: 16px;">
        @forelse($instrumens as $item)
            @php $sudah = in_array($item->id, $sudahIsi); @endphp
            <div style="border: 1px solid {{ $sudah ? '#bbf7d0' : '#e5e7eb' }};
                        border-radius: 10px; padding: 20px;
                        background: {{ $sudah ? '#f0fdf4' : '#fff' }};">
                <div style="display: flex; justify-content: space-between; align-items: start;">
                    <div>
                        <h2 style="margin: 0 0 6px 0; font-size: 1.1rem;">{{ $item->judul }}</h2>
                        <p style="margin: 0; color: #6b7280; font-size: 0.875rem;">
                            {{ $item->deskripsi ?? '' }} &nbsp;·&nbsp; {{ $item->questions_count }} pertanyaan
                        </p>
                    </div>
                    @if($sudah)
                        <span style="background: #d1fae5; color: #065f46; padding: 6px 14px;
                                     border-radius: 20px; font-size: 0.875rem; white-space: nowrap;">
                            ✓ Sudah diisi
                        </span>
                    @else
                        <a href="{{ route('siswa.instrumen.show', $item) }}"
                           style="background: #3b82f6; color: white; padding: 8px 18px;
                                  border-radius: 6px; text-decoration: none; white-space: nowrap;">
                            Isi Sekarang
                        </a>
                    @endif
                </div>
            </div>
        @empty
            <div style="text-align: center; padding: 40px; color: #6b7280;">
                Belum ada instrumen yang tersedia saat ini.
            </div>
        @endforelse
    </div>

    <br>
    <a href="{{ route('siswa.dashboard') }}">← Kembali ke Dashboard</a>

</body>
</html>