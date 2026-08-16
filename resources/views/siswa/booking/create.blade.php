<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ajukan Booking Konseling</title>
</head>
<body style="font-family: sans-serif; padding: 40px; max-width: 600px; margin: 0 auto;">

    <h1>Ajukan Booking Konseling</h1>

    @if($errors->any())
        <div style="background: #fee2e2; padding: 12px; border-radius: 6px; margin-bottom: 16px;">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('siswa.booking.store') }}" method="POST" id="formBooking">
        @csrf

        {{-- Pilih Guru --}}
        <div style="margin-bottom: 16px;">
            <label style="display: block; margin-bottom: 4px; font-weight: bold;">Pilih Guru BK</label>
            <select name="guru_id" id="guru_id"
                    style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px;">
                <option value="">-- Pilih Guru --</option>
                @foreach($guruList as $guru)
                    <option value="{{ $guru->id }}" {{ old('guru_id') == $guru->id ? 'selected' : '' }}>
                        {{ $guru->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Pilih Tanggal --}}
        <div style="margin-bottom: 16px;">
            <label style="display: block; margin-bottom: 4px; font-weight: bold;">Tanggal</label>
            <input type="date" name="tanggal" id="tanggal"
                   min="{{ date('Y-m-d') }}"
                   value="{{ old('tanggal') }}"
                   style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px;">
        </div>

        {{-- Slot Waktu --}}
        <div style="margin-bottom: 16px;">
            <label style="display: block; margin-bottom: 8px; font-weight: bold;">Pilih Slot Waktu</label>
            <div id="slot-container">
                <p style="color: #6b7280;">Pilih guru dan tanggal terlebih dahulu.</p>
            </div>
            <input type="hidden" name="jam_mulai" id="jam_mulai" value="{{ old('jam_mulai') }}">
            @error('jam_mulai') <span style="color:red; font-size:0.875rem;">{{ $message }}</span> @enderror
        </div>

        {{-- Topik --}}
        <div style="margin-bottom: 24px;">
            <label style="display: block; margin-bottom: 4px; font-weight: bold;">Topik / Keperluan Konseling</label>
            <textarea name="topik" rows="4"
                      placeholder="Ceritakan secara singkat apa yang ingin kamu konsultasikan..."
                      style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px;">{{ old('topik') }}</textarea>
            @error('topik') <span style="color:red; font-size:0.875rem;">{{ $message }}</span> @enderror
        </div>

        <button type="submit" id="btnSubmit" disabled
                style="background: #9ca3af; color: white; padding: 10px 24px; border: none; border-radius: 6px; cursor: not-allowed;">
            Ajukan Booking
        </button>
    </form>

    <br>
    <a href="{{ route('siswa.booking.index') }}">← Kembali ke Daftar Booking</a>

<script>
    const guruSelect  = document.getElementById('guru_id');
    const tanggalInput = document.getElementById('tanggal');
    const slotContainer = document.getElementById('slot-container');
    const jamMulaiInput = document.getElementById('jam_mulai');
    const btnSubmit = document.getElementById('btnSubmit');

    function fetchSlots() {
        const guruId  = guruSelect.value;
        const tanggal = tanggalInput.value;

        if (!guruId || !tanggal) return;

        slotContainer.innerHTML = '<p style="color:#6b7280;">Memuat slot...</p>';
        jamMulaiInput.value = '';
        btnSubmit.disabled = true;
        btnSubmit.style.background = '#9ca3af';
        btnSubmit.style.cursor = 'not-allowed';

        fetch('{{ route("siswa.booking.slots") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ guru_id: guruId, tanggal: tanggal })
        })
        .then(res => res.json())
        .then(data => {
            if (data.pesan) {
                slotContainer.innerHTML = `<p style="color:#ef4444;">${data.pesan}</p>`;
                return;
            }

            if (data.slots.length === 0) {
                slotContainer.innerHTML = '<p style="color:#6b7280;">Tidak ada slot tersedia.</p>';
                return;
            }

            slotContainer.innerHTML = '';
            data.slots.forEach(slot => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.textContent = `${slot.jam_mulai} - ${slot.jam_selesai}`;
                btn.style.cssText = `
                    margin: 4px; padding: 8px 14px; border-radius: 6px; border: 2px solid;
                    cursor: ${slot.tersedia ? 'pointer' : 'not-allowed'};
                    background: ${slot.tersedia ? '#fff' : '#f3f4f6'};
                    color: ${slot.tersedia ? '#1f2937' : '#9ca3af'};
                    border-color: ${slot.tersedia ? '#3b82f6' : '#e5e7eb'};
                `;

                if (!slot.tersedia) {
                    btn.disabled = true;
                    btn.title = 'Slot sudah dipesan';
                } else {
                    btn.addEventListener('click', function() {
                        // Reset semua tombol
                        document.querySelectorAll('#slot-container button').forEach(b => {
                            b.style.background = '#fff';
                            b.style.color = '#1f2937';
                        });
                        // Aktifkan tombol yang dipilih
                        this.style.background = '#3b82f6';
                        this.style.color = '#fff';
                        jamMulaiInput.value = slot.jam_mulai;
                        btnSubmit.disabled = false;
                        btnSubmit.style.background = '#3b82f6';
                        btnSubmit.style.cursor = 'pointer';
                    });
                }

                slotContainer.appendChild(btn);
            });
        })
        .catch(() => {
            slotContainer.innerHTML = '<p style="color:#ef4444;">Terjadi kesalahan. Coba lagi.</p>';
        });
    }

    guruSelect.addEventListener('change', fetchSlots);
    tanggalInput.addEventListener('change', fetchSlots);
</script>

</body>
</html>