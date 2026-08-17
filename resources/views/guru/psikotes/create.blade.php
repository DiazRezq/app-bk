<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Upload Hasil Psikotest</title>
</head>
<body style="font-family: sans-serif; padding: 40px; max-width: 600px; margin: 0 auto;">

    <h1>Upload Hasil Psikotest</h1>

    <form action="{{ route('guru.psikotes.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div style="margin-bottom: 16px;">
            <label style="display: block; margin-bottom: 4px; font-weight: bold;">Pilih Siswa</label>
            <select name="siswa_id" required
                    style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px;">
                <option value="">-- Pilih Siswa --</option>
                @foreach($siswas as $siswa)
                    <option value="{{ $siswa->id }}">
                        {{ $siswa->name }} ({{ $siswa->siswaProfile->nis ?? '-' }})
                    </option>
                @endforeach
            </select>
            @error('siswa_id') <span style="color:red;">{{ $message }}</span> @enderror
        </div>

        <div style="margin-bottom: 16px;">
            <label style="display: block; margin-bottom: 4px; font-weight: bold;">Nama Tes</label>
            <input type="text" name="nama_tes" value="{{ old('nama_tes') }}" required
                   placeholder="contoh: Tes Minat Bakat, MBTI, IQ Test"
                   style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px;">
            @error('nama_tes') <span style="color:red;">{{ $message }}</span> @enderror
        </div>

        <div style="margin-bottom: 16px;">
            <label style="display: block; margin-bottom: 4px; font-weight: bold;">Biro Psikotes</label>
            <input type="text" name="biro_psikotes" value="{{ old('biro_psikotes') }}"
                   placeholder="Nama biro/lembaga psikotes (opsional)"
                   style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px;">
        </div>

        <div style="margin-bottom: 16px;">
            <label style="display: block; margin-bottom: 4px; font-weight: bold;">Tanggal Tes</label>
            <input type="date" name="tanggal_tes" value="{{ old('tanggal_tes') }}" required
                   style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px;">
            @error('tanggal_tes') <span style="color:red;">{{ $message }}</span> @enderror
        </div>

        <div style="margin-bottom: 16px;">
            <label style="display: block; margin-bottom: 4px; font-weight: bold;">File Hasil (PDF)</label>
            <input type="file" name="file_hasil" accept=".pdf" required>
            <p style="color: #6b7280; font-size: 0.875rem; margin-top: 4px;">Maksimal 5MB, format PDF</p>
            @error('file_hasil') <span style="color:red;">{{ $message }}</span> @enderror
        </div>

        <div style="margin-bottom: 24px;">
            <label style="display: block; margin-bottom: 4px; font-weight: bold;">Catatan</label>
            <textarea name="catatan" rows="3"
                      style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px;">{{ old('catatan') }}</textarea>
        </div>

        <button type="submit"
                style="background: #3b82f6; color: white; padding: 10px 24px; border: none;
                       border-radius: 6px; cursor: pointer;">
            Upload
        </button>
    </form>

    <br>
    <a href="{{ route('guru.psikotes.index') }}">← Kembali ke Daftar Psikotest</a>

</body>
</html>