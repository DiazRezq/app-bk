<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lengkapi Profil</title>
</head>
<body style="font-family: sans-serif; padding: 40px; max-width: 600px; margin: 0 auto;">

    <h1>Profil Saya</h1>

    @if(session('success'))
        <div style="background: #d1fae5; padding: 12px; border-radius: 6px; margin-bottom: 16px;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('warning'))
        <div style="background: #fef3c7; padding: 12px; border-radius: 6px; margin-bottom: 16px;">
            {{ session('warning') }}
        </div>
    @endif

    {{-- Foto saat ini --}}
    @if($profil && $profil->foto)
        <div style="margin-bottom: 16px;">
            <img src="{{ Storage::url($profil->foto) }}"
                 alt="Foto Profil"
                 style="width: 120px; height: 120px; object-fit: cover; border-radius: 50%; border: 3px solid #e5e7eb;">
        </div>
    @endif

    <form action="{{ route('siswa.profil.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 16px;">
            <label style="display: block; margin-bottom: 4px; font-weight: bold;">Nama Lengkap</label>
            <input type="text" name="nama" value="{{ old('nama', $user->name) }}"
                   style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px;">
            @error('nama') <span style="color:red; font-size:0.875rem;">{{ $message }}</span> @enderror
        </div>

        <div style="margin-bottom: 16px;">
            <label style="display: block; margin-bottom: 4px; font-weight: bold;">NIS</label>
            <input type="text" value="{{ $profil->nis ?? '-' }}" disabled
                   style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px; background: #f3f4f6;">
        </div>

        <div style="margin-bottom: 16px;">
            <label style="display: block; margin-bottom: 4px; font-weight: bold;">Kelas</label>
            <input type="text" name="kelas" value="{{ old('kelas', $profil->kelas ?? '') }}"
                   style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px;">
            @error('kelas') <span style="color:red; font-size:0.875rem;">{{ $message }}</span> @enderror
        </div>

        <div style="margin-bottom: 16px;">
            <label style="display: block; margin-bottom: 4px; font-weight: bold;">Wali Kelas</label>
            <input type="text" name="wali_kelas" value="{{ old('wali_kelas', $profil->wali_kelas ?? '') }}"
                style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px;">
        </div>

        <div style="margin-bottom: 16px;">
            <label style="display: block; margin-bottom: 4px; font-weight: bold;">Jenis Kelamin</label>
            <select name="jenis_kelamin" style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px;">
                <option value="">-- Pilih --</option>
                <option value="L" {{ old('jenis_kelamin', $profil->jenis_kelamin ?? '') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                <option value="P" {{ old('jenis_kelamin', $profil->jenis_kelamin ?? '') == 'P' ? 'selected' : '' }}>Perempuan</option>
            </select>
            @error('jenis_kelamin') <span style="color:red; font-size:0.875rem;">{{ $message }}</span> @enderror
        </div>

        <div style="margin-bottom: 16px;">
            <label style="display: block; margin-bottom: 4px; font-weight: bold;">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $profil->tanggal_lahir ?? '') }}"
                   style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px;">
            @error('tanggal_lahir') <span style="color:red; font-size:0.875rem;">{{ $message }}</span> @enderror
        </div>

        <div style="margin-bottom: 16px;">
            <label style="display: block; margin-bottom: 4px; font-weight: bold;">Alamat</label>
            <textarea name="alamat" rows="3"
                      style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px;">{{ old('alamat', $profil->alamat ?? '') }}</textarea>
            @error('alamat') <span style="color:red; font-size:0.875rem;">{{ $message }}</span> @enderror
        </div>

        <div style="margin-bottom: 16px;">
            <label style="display: block; margin-bottom: 4px; font-weight: bold;">No. HP Siswa</label>
            <input type="text" name="no_hp" value="{{ old('no_hp', $profil->no_hp ?? '') }}"
                   style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px;">
            @error('no_hp') <span style="color:red; font-size:0.875rem;">{{ $message }}</span> @enderror
        </div>

        <div style="margin-bottom: 16px;">
            <label style="display: block; margin-bottom: 4px; font-weight: bold;">Nama Orang Tua</label>
            <input type="text" name="nama_ortu" value="{{ old('nama_ortu', $profil->nama_ortu ?? '') }}"
                   style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px;">
        </div>

        <div style="margin-bottom: 16px;">
            <label style="display: block; margin-bottom: 4px; font-weight: bold;">No. HP Orang Tua</label>
            <input type="text" name="no_hp_ortu" value="{{ old('no_hp_ortu', $profil->no_hp_ortu ?? '') }}"
                   style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px;">
        </div>

        <div style="margin-bottom: 24px;">
            <label style="display: block; margin-bottom: 4px; font-weight: bold;">Foto Terbaru</label>
            <input type="file" name="foto" accept="image/jpg,image/jpeg,image/png">
            <p style="color: #6b7280; font-size: 0.875rem; margin-top: 4px;">Format: JPG/PNG, maksimal 2MB</p>
            @error('foto') <span style="color:red; font-size:0.875rem;">{{ $message }}</span> @enderror
        </div>

        <button type="submit"
                style="background: #3b82f6; color: white; padding: 10px 24px; border: none; border-radius: 6px; cursor: pointer; font-size: 1rem;">
            Simpan Profil
        </button>

    </form>

    <br>
    @if($profil && $profil->foto)
        <a href="{{ route('siswa.dashboard') }}">← Kembali ke Dashboard</a>
    @endif

</body>
</html>