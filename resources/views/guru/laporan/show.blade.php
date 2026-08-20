<x-layouts.guru title="Detail Laporan">

    <div class="max-w-3xl">
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">

            {{-- Header laporan --}}
            <div class="bg-violet-600 px-6 py-5">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        @if($laporan->siswa->siswaProfile?->foto)
                            <img src="{{ Storage::url($laporan->siswa->siswaProfile->foto) }}"
                                 class="w-12 h-12 rounded-full object-cover ring-2 ring-white/50">
                        @else
                            <div class="w-12 h-12 rounded-full bg-white/20 flex items-center
                                        justify-center text-white font-bold text-lg">
                                {{ substr($laporan->siswa->name, 0, 1) }}
                            </div>
                        @endif
                        <div>
                            <h2 class="text-white font-semibold">{{ $laporan->siswa->name }}</h2>
                            <p class="text-violet-200 text-sm">
                                NIS: {{ $laporan->siswa->siswaProfile->nis ?? '-' }} ·
                                Kelas {{ $laporan->siswa->siswaProfile->kelas ?? '-' }}
                            </p>
                        </div>
                    </div>
                    @php
                        $badge = match($laporan->status_perkembangan) {
                            'baik'            => 'bg-green-400/20 text-green-100',
                            'cukup'           => 'bg-amber-400/20 text-amber-100',
                            'perlu_perhatian' => 'bg-red-400/20 text-red-100',
                            default           => 'bg-white/20 text-white',
                        };
                        $label = match($laporan->status_perkembangan) {
                            'baik'            => 'Baik',
                            'cukup'           => 'Cukup',
                            'perlu_perhatian' => 'Perlu Perhatian',
                            default           => '-',
                        };
                    @endphp
                    <span class="text-xs font-medium px-3 py-1.5 rounded-full {{ $badge }}">
                        {{ $label }}
                    </span>
                </div>
            </div>

            {{-- Info konseling --}}
            <div class="px-6 py-5 border-b border-gray-100">
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                    <div>
                        <div class="text-xs text-gray-400 mb-0.5">Tanggal Konseling</div>
                        <div class="text-sm font-medium text-gray-700">{{ $laporan->tanggal }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-400 mb-0.5">Guru BK</div>
                        <div class="text-sm font-medium text-gray-700">{{ $laporan->guru->name }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-400 mb-0.5">Tipe Laporan</div>
                        <div class="text-sm font-medium text-gray-700">
                            {{ $laporan->booking_id ? 'Dari Booking' : 'Standalone' }}
                        </div>
                    </div>
                    @if($laporan->booking)
                        <div class="col-span-2 sm:col-span-3">
                            <div class="text-xs text-gray-400 mb-0.5">Topik Booking</div>
                            <div class="text-sm font-medium text-gray-700">{{ $laporan->booking->topik }}</div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Hasil konseling --}}
            <div class="px-6 py-5 border-b border-gray-100">
                <div class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-2">
                    Hasil Konseling
                </div>
                <p class="text-sm text-gray-700 leading-relaxed">{{ $laporan->hasil_konseling }}</p>
            </div>

            {{-- Rekomendasi --}}
            <div class="px-6 py-5 border-b border-gray-100">
                <div class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-2">
                    Rekomendasi
                </div>
                <p class="text-sm text-gray-700 leading-relaxed">
                    {{ $laporan->rekomendasi ?? 'Tidak ada rekomendasi khusus.' }}
                </p>
            </div>

            {{-- Actions --}}
            <div class="px-6 py-4 bg-gray-50 flex items-center gap-3">
                <a href="{{ route('guru.laporan.pdf', $laporan) }}"
                   class="inline-flex items-center gap-2 bg-red-500 hover:bg-red-600 text-white
                          text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    Download PDF
                </a>
                <a href="{{ route('guru.laporan.index') }}"
                   class="text-sm text-gray-500 hover:text-gray-700">
                    ← Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="h-16 lg:h-0"></div>

</x-layouts.guru>