<x-layouts.guru title="Tulis Laporan Konseling">

    <div class="max-w-2xl">
        <div class="bg-white rounded-xl border border-gray-200 p-6">

            @if($booking)
                <div class="bg-blue-50 border border-blue-200 rounded-lg px-4 py-3 mb-5">
                    <p class="text-sm text-blue-700">
                        Laporan untuk booking <strong>{{ $booking->siswa->name }}</strong>
                        pada <strong>{{ $booking->tanggal }}</strong>
                        jam <strong>{{ substr($booking->jam_mulai, 0, 5) }}</strong>.
                        Setelah laporan disimpan, status booking otomatis berubah ke
                        <em>Completed</em>.
                    </p>
                </div>
            @endif

            <h2 class="text-sm font-semibold text-gray-700 mb-5">Tulis Laporan Konseling</h2>

            <form action="{{ route('guru.laporan.store') }}" method="POST" class="space-y-4">
                @csrf

                @if($booking)
                    <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                    <input type="hidden" name="siswa_id" value="{{ $booking->siswa_id }}">
                @else
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Pilih Siswa</label>
                        <select name="siswa_id" required
                                class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                       focus:outline-none focus:ring-2 focus:ring-violet-300">
                            <option value="">-- Pilih Siswa --</option>
                            @foreach($siswas as $siswa)
                                <option value="{{ $siswa->id }}"
                                        {{ old('siswa_id') == $siswa->id ? 'selected' : '' }}>
                                    {{ $siswa->name }}
                                    ({{ $siswa->siswaProfile->nis ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                        @error('siswa_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                @endif

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">
                        Tanggal Konseling
                    </label>
                    <input type="date" name="tanggal" required
                           value="{{ old('tanggal', $booking->tanggal ?? date('Y-m-d')) }}"
                           class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                  focus:outline-none focus:ring-2 focus:ring-violet-300">
                    @error('tanggal')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">
                        Hasil Konseling
                    </label>
                    <textarea name="hasil_konseling" rows="5" required
                              placeholder="Tuliskan hasil dan catatan dari sesi konseling..."
                              class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                     focus:outline-none focus:ring-2 focus:ring-violet-300
                                     placeholder-gray-300">{{ old('hasil_konseling') }}</textarea>
                    @error('hasil_konseling')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">
                        Rekomendasi
                        <span class="text-gray-400 font-normal">(opsional)</span>
                    </label>
                    <textarea name="rekomendasi" rows="3"
                              placeholder="Tuliskan rekomendasi tindak lanjut..."
                              class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                     focus:outline-none focus:ring-2 focus:ring-violet-300
                                     placeholder-gray-300">{{ old('rekomendasi') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Status Perkembangan
                    </label>
                    <div class="flex gap-4">
                        @foreach(['baik' => 'Baik', 'cukup' => 'Cukup', 'perlu_perhatian' => 'Perlu Perhatian'] as $val => $label)
                            @php
                                $color = match($val) {
                                    'baik'            => 'green',
                                    'cukup'           => 'amber',
                                    'perlu_perhatian' => 'red',
                                };
                            @endphp
                            <label class="flex items-center gap-2 border-2 rounded-lg px-4 py-2.5
                                          cursor-pointer transition-colors flex-1 justify-center
                                          has-[:checked]:border-{{ $color }}-500
                                          has-[:checked]:bg-{{ $color }}-50
                                          border-gray-200 hover:border-gray-300">
                                <input type="radio" name="status_perkembangan" value="{{ $val }}"
                                       {{ old('status_perkembangan', 'cukup') === $val ? 'checked' : '' }}
                                       class="accent-{{ $color }}-500">
                                <span class="text-sm font-medium">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('status_perkembangan')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="submit"
                            class="bg-violet-600 hover:bg-violet-700 text-white text-sm font-medium
                                   px-5 py-2.5 rounded-lg transition-colors">
                        Simpan Laporan
                    </button>
                    <a href="{{ route('guru.laporan.index') }}"
                       class="text-sm text-gray-500 hover:text-gray-700 px-3 py-2.5">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="h-16 lg:h-0"></div>

</x-layouts.guru>