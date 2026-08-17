<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Instrumen</title>
</head>
<body style="font-family: sans-serif; padding: 40px; max-width: 800px; margin: 0 auto;">

    <h1>{{ $instrumen->judul }}</h1>
    <p style="color: #6b7280;">{{ $instrumen->deskripsi ?? 'Tidak ada deskripsi.' }}</p>

    @if(session('success'))
        <div style="background: #d1fae5; padding: 12px; border-radius: 6px; margin-bottom: 16px;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Status dan tombol aksi --}}
    <div style="display: flex; gap: 12px; margin-bottom: 32px; align-items: center;">
        @php
            $statusColor = match($instrumen->status) {
                'draft'     => '#fef3c7',
                'published' => '#d1fae5',
                'closed'    => '#fee2e2',
                default     => '#f3f4f6',
            };
        @endphp
        <span style="background: {{ $statusColor }}; padding: 6px 14px; border-radius: 12px;">
            {{ ucfirst($instrumen->status) }}
        </span>

        @if($instrumen->status === 'draft')
            <form action="{{ route('guru.instrumen.publish', $instrumen) }}" method="POST">
                @csrf @method('PATCH')
                <button type="submit"
                        style="background: #10b981; color: white; padding: 6px 16px;
                               border: none; border-radius: 6px; cursor: pointer;">
                    Publish
                </button>
            </form>
        @elseif($instrumen->status === 'published')
            <form action="{{ route('guru.instrumen.close', $instrumen) }}" method="POST">
                @csrf @method('PATCH')
                <button type="submit"
                        style="background: #ef4444; color: white; padding: 6px 16px;
                               border: none; border-radius: 6px; cursor: pointer;">
                    Tutup Instrumen
                </button>
            </form>
            <a href="{{ route('guru.instrumen.rekap', $instrumen) }}"
               style="background: #6b7280; color: white; padding: 6px 16px;
                      border-radius: 6px; text-decoration: none;">
                Lihat Rekap
            </a>
        @endif
    </div>

    {{-- Daftar pertanyaan --}}
    <h2 style="font-size: 1.1rem; margin-bottom: 12px;">
        Daftar Pertanyaan ({{ $instrumen->questions->count() }})
    </h2>

    @forelse($instrumen->questions as $q)
        <div style="border: 1px solid #e5e7eb; border-radius: 8px; padding: 16px; margin-bottom: 12px;">
            <div style="display: flex; justify-content: space-between;">
                <strong>{{ $loop->iteration }}. {{ $q->pertanyaan }}</strong>
                <span style="font-size: 0.8rem; color: #6b7280; background: #f3f4f6;
                             padding: 2px 8px; border-radius: 10px;">
                    {{ str_replace('_', ' ', $q->tipe_jawaban) }}
                </span>
            </div>
            @if($q->opsi_jawaban)
                <ul style="margin: 8px 0 0 20px; color: #6b7280; font-size: 0.875rem;">
                    @foreach($q->opsi_jawaban as $opsi)
                        <li>{{ $opsi }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    @empty
        <p style="color: #6b7280;">Belum ada pertanyaan. Tambahkan di bawah.</p>
    @endforelse

    {{-- Form tambah pertanyaan (hanya jika masih draft) --}}
    @if($instrumen->status === 'draft')
        <div style="border: 1px solid #bfdbfe; border-radius: 8px; padding: 24px;
                    background: #eff6ff; margin-top: 32px;">
            <h2 style="font-size: 1.1rem; margin-top: 0;">Tambah Pertanyaan</h2>

            <form action="{{ route('guru.instrumen.question.add', $instrumen) }}" method="POST">
                @csrf

                <div style="margin-bottom: 16px;">
                    <label style="display: block; margin-bottom: 4px; font-weight: bold;">Pertanyaan</label>
                    <textarea name="pertanyaan" rows="2" required
                              style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px;">{{ old('pertanyaan') }}</textarea>
                </div>

                <div style="margin-bottom: 16px;">
                    <label style="display: block; margin-bottom: 4px; font-weight: bold;">Tipe Jawaban</label>
                    <select name="tipe_jawaban" id="tipe_jawaban"
                            style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px;"
                            onchange="toggleOpsi(this.value)">
                        <option value="text">Jawaban Teks Bebas</option>
                        <option value="pilihan_ganda">Pilihan Ganda</option>
                        <option value="skala">Skala (Likert)</option>
                    </select>
                </div>

                <div id="opsi_container" style="display: none; margin-bottom: 16px;">
                    <label style="display: block; margin-bottom: 4px; font-weight: bold;">
                        Opsi Jawaban <span style="font-weight: normal; color: #6b7280;">(satu per baris)</span>
                    </label>
                    <textarea name="opsi_jawaban" rows="4"
                              placeholder="Sangat Setuju&#10;Setuju&#10;Tidak Setuju&#10;Sangat Tidak Setuju"
                              style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px;">{{ old('opsi_jawaban') }}</textarea>
                </div>

                <button type="submit"
                        style="background: #3b82f6; color: white; padding: 8px 20px;
                               border: none; border-radius: 6px; cursor: pointer;">
                    + Tambah Pertanyaan
                </button>
            </form>
        </div>
    @endif

    <br>
    <a href="{{ route('guru.instrumen.index') }}">← Kembali ke Daftar Instrumen</a>

<script>
    function toggleOpsi(tipe) {
        const container = document.getElementById('opsi_container');
        container.style.display = (tipe === 'pilihan_ganda' || tipe === 'skala') ? 'block' : 'none';
    }
</script>

</body>
</html>