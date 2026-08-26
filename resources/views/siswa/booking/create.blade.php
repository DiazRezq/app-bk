<x-layouts.siswa title="Ajukan Konseling">

    <div class="max-w-2xl">
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h2 class="text-sm font-semibold text-gray-700 mb-5">Ajukan Booking Konseling</h2>

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3
                            rounded-lg text-sm mb-5">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('siswa.booking.store') }}" method="POST"
                  id="formBooking" class="space-y-5">
                @csrf

                {{-- Pilih Guru --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">
                        Pilih Guru BK
                    </label>
                    <select name="guru_id" id="guru_id" required
                            class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                   focus:outline-none focus:ring-2 focus:ring-violet-300">
                        <option value="">-- Pilih Guru BK --</option>
                        @foreach($guruList as $guru)
                            <option value="{{ $guru->id }}"
                                    {{ old('guru_id') == $guru->id ? 'selected' : '' }}>
                                {{ $guru->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Pilih Tanggal --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">
                        Tanggal Konseling
                    </label>
                    <input type="date" name="tanggal" id="tanggal"
                           min="{{ date('Y-m-d') }}"
                           value="{{ old('tanggal') }}"
                           class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                  focus:outline-none focus:ring-2 focus:ring-violet-300">
                </div>

                {{-- Slot Waktu --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Pilih Slot Waktu
                    </label>
                    <div id="slot-container">
                        <p class="text-sm text-gray-400 italic">
                            Pilih guru dan tanggal terlebih dahulu.
                        </p>
                    </div>
                    <input type="hidden" name="jam_mulai" id="jam_mulai" value="{{ old('jam_mulai') }}">
                    @error('jam_mulai')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Topik --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">
                        Topik / Keperluan Konseling
                    </label>
                    <textarea name="topik" rows="4" required
                              placeholder="Ceritakan secara singkat apa yang ingin kamu konsultasikan..."
                              class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                     focus:outline-none focus:ring-2 focus:ring-violet-300
                                     placeholder-gray-300">{{ old('topik') }}</textarea>
                    @error('topik')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" id="btnSubmit" disabled
                        class="w-full bg-gray-300 text-gray-500 text-sm font-medium py-2.5
                               rounded-lg cursor-not-allowed transition-colors">
                    Ajukan Booking
                </button>
            </form>
        </div>
    </div>

<script>
    const guruSelect    = document.getElementById('guru_id');
    const tanggalInput  = document.getElementById('tanggal');
    const slotContainer = document.getElementById('slot-container');
    const jamMulaiInput = document.getElementById('jam_mulai');
    const btnSubmit     = document.getElementById('btnSubmit');

    function setBtn(active) {
        btnSubmit.disabled = !active;
        btnSubmit.className = active
            ? 'w-full bg-violet-600 hover:bg-violet-700 text-white text-sm font-medium py-2.5 rounded-lg transition-colors cursor-pointer'
            : 'w-full bg-gray-300 text-gray-500 text-sm font-medium py-2.5 rounded-lg cursor-not-allowed transition-colors';
    }

    function fetchSlots() {
        const guruId  = guruSelect.value;
        const tanggal = tanggalInput.value;
        if (!guruId || !tanggal) return;

        slotContainer.innerHTML = '<p class="text-sm text-gray-400 italic">Memuat slot...</p>';
        jamMulaiInput.value = '';
        setBtn(false);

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
                slotContainer.innerHTML = `<p class="text-sm text-red-500">${data.pesan}</p>`;
                return;
            }
            if (!data.slots.length) {
                slotContainer.innerHTML = '<p class="text-sm text-gray-400">Tidak ada slot tersedia.</p>';
                return;
            }

            slotContainer.innerHTML = '<div class="flex flex-wrap gap-2"></div>';
            const wrap = slotContainer.querySelector('div');

            data.slots.forEach(slot => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.textContent = `${slot.jam_mulai} - ${slot.jam_selesai}`;

                if (!slot.tersedia) {
                    btn.disabled = true;
                    btn.className = 'px-4 py-2 text-sm rounded-lg border border-gray-200 bg-gray-100 text-gray-400 cursor-not-allowed';
                    btn.title = 'Slot sudah dipesan';
                } else {
                    btn.className = 'px-4 py-2 text-sm rounded-lg border-2 border-violet-300 bg-white text-gray-700 hover:border-violet-500 hover:bg-violet-50 transition-colors';
                    btn.addEventListener('click', function () {
                        wrap.querySelectorAll('button').forEach(b => {
                            if (!b.disabled) {
                                b.className = 'px-4 py-2 text-sm rounded-lg border-2 border-violet-300 bg-white text-gray-700 hover:border-violet-500 hover:bg-violet-50 transition-colors';
                            }
                        });
                        this.className = 'px-4 py-2 text-sm rounded-lg border-2 border-violet-600 bg-violet-600 text-white transition-colors';
                        jamMulaiInput.value = slot.jam_mulai;
                        setBtn(true);
                    });
                }
                wrap.appendChild(btn);
            });
        })
        .catch(() => {
            slotContainer.innerHTML = '<p class="text-sm text-red-500">Terjadi kesalahan. Coba lagi.</p>';
        });
    }

    guruSelect.addEventListener('change', fetchSlots);
    tanggalInput.addEventListener('change', fetchSlots);
</script>

</x-layouts.siswa>