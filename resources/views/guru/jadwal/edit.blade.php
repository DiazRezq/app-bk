<x-layouts.guru title="Pengaturan Jadwal">

    <div class="max-w-xl">
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h2 class="text-sm font-semibold text-gray-700 mb-5">Pengaturan Jadwal Konseling</h2>

            <form action="{{ route('guru.jadwal.update') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Jam Buka</label>
                        <input type="time" name="jam_buka"
                               value="{{ old('jam_buka', $jadwal ? substr($jadwal->jam_buka, 0, 5) : '07:00') }}"
                               class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                      focus:outline-none focus:ring-2 focus:ring-violet-300">
                        @error('jam_buka') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Jam Tutup</label>
                        <input type="time" name="jam_tutup"
                               value="{{ old('jam_tutup', $jadwal ? substr($jadwal->jam_tutup, 0, 5) : '14:30') }}"
                               class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                      focus:outline-none focus:ring-2 focus:ring-violet-300">
                        @error('jam_tutup') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Durasi per Slot</label>
                    <select name="durasi_slot_menit"
                            class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                   focus:outline-none focus:ring-2 focus:ring-violet-300">
                        @foreach([15, 30, 45, 60] as $durasi)
                            <option value="{{ $durasi }}"
                                {{ old('durasi_slot_menit', $jadwal->durasi_slot_menit ?? 30) == $durasi ? 'selected' : '' }}>
                                {{ $durasi }} menit
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Hari Aktif</label>
                    @php
                        $hariList  = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
                        $hariAktif = old('hari_aktif',
                            $jadwal
                                ? (is_array($jadwal->hari_aktif)
                                    ? $jadwal->hari_aktif
                                    : json_decode($jadwal->hari_aktif, true))
                                : ['Senin','Selasa','Rabu','Kamis','Jumat']
                        );
                    @endphp
                    <div class="flex flex-wrap gap-2">
                        @foreach($hariList as $hari)
                            <label class="flex items-center gap-2 border border-gray-200 rounded-lg
                                          px-3 py-2 cursor-pointer hover:border-violet-300 transition-colors
                                          {{ in_array($hari, $hariAktif) ? 'border-violet-400 bg-violet-50' : '' }}">
                                <input type="checkbox" name="hari_aktif[]" value="{{ $hari }}"
                                       {{ in_array($hari, $hariAktif) ? 'checked' : '' }}
                                       class="accent-violet-600">
                                <span class="text-sm text-gray-700">{{ $hari }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('hari_aktif') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="bg-violet-600 hover:bg-violet-700 text-white text-sm font-medium
                                   px-5 py-2.5 rounded-lg transition-colors">
                        Simpan Jadwal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="h-16 lg:h-0"></div>

</x-layouts.guru>