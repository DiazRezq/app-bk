<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buat Instrumen</title>
</head>
<body style="font-family: sans-serif; padding: 40px; max-width: 600px; margin: 0 auto;">

    <h1>Buat Instrumen Baru</h1>

    <form action="{{ route('guru.instrumen.store') }}" method="POST">
        @csrf

        <div style="margin-bottom: 16px;">
            <label style="display: block; margin-bottom: 4px; font-weight: bold;">Judul Instrumen</label>
            <input type="text" name="judul" value="{{ old('judul') }}" required
                   placeholder="contoh: Angket Kebutuhan Siswa Kelas 10"
                   style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px;">
            @error('judul') <span style="color:red;">{{ $message }}</span> @enderror
        </div>

        <div style="margin-bottom: 24px;">
            <label style="display: block; margin-bottom: 4px; font-weight: bold;">Deskripsi</label>
            <textarea name="deskripsi" rows="3"
                      placeholder="Jelaskan tujuan angket ini (opsional)"
                      style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px;">{{ old('deskripsi') }}</textarea>
        </div>

        <button type="submit"
                style="background: #3b82f6; color: white; padding: 10px 24px;
                       border: none; border-radius: 6px; cursor: pointer;">
            Buat Instrumen
        </button>
    </form>

    <br>
    <a href="{{ route('guru.instrumen.index') }}">← Kembali</a>

</body>
</html>