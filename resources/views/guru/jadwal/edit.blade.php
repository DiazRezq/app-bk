<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengaturan Jadwal</title>
</head>
<body style="font-family: sans-serif; padding: 40px; max-width: 600px; margin: 0 auto;">

    <h1>Pengaturan Jadwal Konseling</h1>

    @if(session('success'))
        <div style="background: #d1fae5; padding: 12px; border-radius: 6px; margin-bottom: 16px;">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('guru.jadwal.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 16px;">
            <label style="display: block; margin-bottom: 4px; font-weight: bold;">Jam Buka</label>
            <input type="time" name="jam_buka"
                   value="{{ old('jam_buka', $jadwal ? substr($jadwal->jam_buka, 0, 5) : '07:00') }}"
                   style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px;">
            @error('jam_buka') <span style="color:red; font-size:0.875rem;">{{ $message }}</span> @enderror
        </div>

        <div style="margin-bottom: 16px;">
            <label style="display: block; margin-bottom: 4px; font-weight: bold;">Jam Tutup</label>
            <input type="time" name="jam_tutup"
                   value="{{ old('jam_tutup', $jadwal ? substr($jadwal->jam_tutup, 0, 5) : '14:30') }}"
                   style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px;">
            @error('jam_tutup') <span style="color:red; font-size:0.875rem;">{{ $message }}</span> @enderror
        </div>

        <div style="margin-bottom: 16px;">
            <label style="display: block; margin-bottom: 4px; font-weight: bold;">Durasi per Slot</label>
            <select name="durasi_slot_menit"
                    style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px;">
                @foreach([15, 30, 45, 60] as $durasi)
                    <option value="{{ $durasi }}"
                        {{ old('durasi_slot_menit', $jadwal->durasi_slot_menit ?? 30) == $durasi ? 'selected' : '' }}>
                        {{ $durasi }} menit
                    </option>
                @endforeach
            </select>
            @error('durasi_slot_menit') <span style="color:red; font-size:0.875rem;">{{ $message }}</span> @enderror
        </div>

        <div style="margin-bottom: 24px;">
            <label style="display: block; margin-bottom: 8px; font-weight: bold;">Hari Aktif</label>
            @php
                $hariList   = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
                $hariAktif = old('hari_aktif', 
    $jadwal 
        ? (is_array($jadwal->hari_aktif) 
            ? $jadwal->hari_aktif 
            : json_decode($jadwal->hari_aktif, true))
        : ['Senin','Selasa','Rabu','Kamis','Jumat']
);
            @endphp
            @foreach($hariList as $hari)
                <label style="display: inline-flex; align-items: center; margin-right: 16px; margin-bottom: 8px;">
                    <input type="checkbox" name="hari_aktif[]" value="{{ $hari }}"
                           {{ in_array($hari, $hariAktif) ? 'checked' : '' }}
                           style="margin-right: 6px;">
                    {{ $hari }}
                </label>
            @endforeach
            @error('hari_aktif') <span style="color:red; font-size:0.875rem; display:block;">{{ $message }}</span> @enderror
        </div>

        <button type="submit"
                style="background: #3b82f6; color: white; padding: 10px 24px; border: none; border-radius: 6px; cursor: pointer;">
            Simpan Jadwal
        </button>
    </form>

    <br>
    <a href="{{ route('guru.dashboard') }}">← Kembali ke Dashboard</a>

</body>
</html>