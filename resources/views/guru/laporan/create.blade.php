<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tulis Laporan Konseling</title>
</head>
<body style="font-family: sans-serif; padding: 40px; max-width: 700px; margin: 0 auto;">

    <h1>Tulis Laporan Konseling</h1>

    @if($booking)
        <div style="background: #eff6ff; padding: 12px; border-radius: 6px; margin-bottom: 20px;
                    border-left: 4px solid #3b82f6;">
            Laporan untuk booking <strong>{{ $booking->siswa->name }}</strong>
            pada <strong>{{ $booking->tanggal }}</strong>
            jam <strong>{{ substr($booking->jam_mulai, 0, 5) }}</strong>.
            Setelah laporan disimpan, status booking otomatis berubah ke <em>Completed</em>.
        </div>
    @endif

    <form action="{{ route('guru.laporan.store') }}" method="POST">
        @csrf

        {{-- Hidden booking_id kalau dari booking --}}
        @if($booking)
            <input type="hidden" name="booking_id" value="{{ $booking->id }}">
            <input type="hidden" name="siswa_id" value="{{ $booking->siswa_id }}">
        @else
            <div style="margin-bottom: 16px;">
                <label style="display: block; margin-bottom: 4px; font-weight: bold;">Pilih Siswa</label>
                <select name="siswa_id" required
                        style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px;">
                    <option value="">-- Pilih Siswa --</option>
                    @foreach($siswas as $siswa)
                        <option value="{{ $siswa->id }}" {{ old('siswa_id') == $siswa->id ? 'selected' : '' }}>
                            {{ $siswa->name }} ({{ $siswa->siswaProfile->nis ?? '-' }})
                        </option>
                    @endforeach
                </select>
                @error('siswa_id') <span style="color:red; font-size:0.875rem;">{{ $message }}</span> @enderror
            </div>
        @endif

        <div style="margin-bottom: 16px;">
            <label style="display: block; margin-bottom: 4px; font-weight: bold;">Tanggal Konseling</label>
            <input type="date" name="tanggal" value="{{ old('tanggal', $booking->tanggal ?? date('Y-m-d')) }}"
                   style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px;">
            @error('tanggal') <span style="color:red; font-size:0.875rem;">{{ $message }}</span> @enderror
        </div>

        <div style="margin-bottom: 16px;">
            <label style="display: block; margin-bottom: 4px; font-weight: bold;">Hasil Konseling</label>
            <textarea name="hasil_konseling" rows="6" required
                      placeholder="Tuliskan hasil dan catatan dari sesi konseling..."
                      style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px;">{{ old('hasil_konseling') }}</textarea>
            @error('hasil_konseling') <span style="color:red; font-size:0.875rem;">{{ $message }}</span> @enderror
        </div>

        <div style="margin-bottom: 16px;">
            <label style="display: block; margin-bottom: 4px; font-weight: bold;">Rekomendasi</label>
            <textarea name="rekomendasi" rows="3"
                      placeholder="Tuliskan rekomendasi tindak lanjut (opsional)..."
                      style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px;">{{ old('rekomendasi') }}</textarea>
        </div>

        <div style="margin-bottom: 24px;">
            <label style="display: block; margin-bottom: 8px; font-weight: bold;">Status Perkembangan</label>
            @foreach(['baik' => 'Baik', 'cukup' => 'Cukup', 'perlu_perhatian' => 'Perlu Perhatian'] as $val => $label)
                <label style="display: inline-flex; align-items: center; margin-right: 20px;">
                    <input type="radio" name="status_perkembangan" value="{{ $val }}"
                           {{ old('status_perkembangan', 'cukup') === $val ? 'checked' : '' }}
                           style="margin-right: 6px;">
                    {{ $label }}
                </label>
            @endforeach
            @error('status_perkembangan') <span style="color:red; font-size:0.875rem; display:block;">{{ $message }}</span> @enderror
        </div>

        <button type="submit"
                style="background: #3b82f6; color: white; padding: 10px 24px; border: none;
                       border-radius: 6px; cursor: pointer; font-size: 1rem;">
            Simpan Laporan
        </button>
    </form>

    <br>
    <a href="{{ route('guru.laporan.index') }}">← Kembali ke Daftar Laporan</a>

</body>
</html>