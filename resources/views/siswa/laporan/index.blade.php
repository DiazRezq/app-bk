<x-layouts.siswa title="Laporan & Psikotest">

    {{-- Notifikasi unread --}}
    @if(auth()->user()->unreadNotifications->count() > 0)
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-5">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-semibold text-blue-800">Notifikasi Baru</h3>
                <form action="{{ route('siswa.notifikasi.baca') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-xs text-blue-600 hover:underline">
                        Tandai sudah dibaca
                    </button>
                </form>
            </div>
            @foreach(auth()->user()->unreadNotifications as $notif)
                <div class="flex items-start gap-2 mb-1.5 last:mb-0">
                    <div class="w-1.5 h-1.5 rounded-full bg-blue-500 mt-1.5 shrink-0"></div>
                    <p class="text-sm text-blue-700">{{ $notif->data['pesan'] }}</p>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Laporan Konseling --}}
    <div class="bg-white rounded-xl border border-gray-200 mb-5">
        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="text-sm font-semibold text-gray-700">Laporan Konseling</h2>
        </div>
        <div class="divide-y divide-gray-100">
            @forelse($laporan as $item)
                @php
                    $warna = match($item->status_perkembangan) {
                        'baik'            => 'bg-green-100 text-green-700',
                        'cukup'           => 'bg-amber-100 text-amber-700',
                        'perlu_perhatian' => 'bg-red-100 text-red-700',
                        default           => 'bg-gray-100 text-gray-600',
                    };
                    $label = match($item->status_perkembangan) {
                        'baik'            => 'Baik',
                        'cukup'           => 'Cukup',
                        'perlu_perhatian' => 'Perlu Perhatian',
                        default           => '-',
                    };
                @endphp
                <div class="px-5 py-4 hover:bg-gray-50 transition-colors">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-sm font-medium text-gray-800">
                                {{ $item->tanggal }}
                            </div>
                            <div class="text-xs text-gray-400 mt-0.5">
                                {{ $item->guru->name }}
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-xs font-medium px-2.5 py-1 rounded-full {{ $warna }}">
                                {{ $label }}
                            </span>
                            <a href="{{ route('siswa.laporan.show', $item) }}"
                               class="text-violet-600 hover:underline text-xs">
                                Detail →
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="px-5 py-8 text-center text-sm text-gray-400">
                    Belum ada laporan konseling.
                </div>
            @endforelse
        </div>
        <div class="px-5 py-3">{{ $laporan->links() }}</div>
    </div>

    {{-- Hasil Psikotest --}}
    <div class="bg-white rounded-xl border border-gray-200">
        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="text-sm font-semibold text-gray-700">Hasil Psikotest</h2>
        </div>
        <div class="divide-y divide-gray-100">
            @forelse($psikotes as $item)
                <div class="px-5 py-4 hover:bg-gray-50 transition-colors">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-sm font-semibold text-gray-800">{{ $item->nama_tes }}</div>
                            <div class="text-xs text-gray-400 mt-0.5">
                                {{ $item->biro_psikotes ? $item->biro_psikotes . ' · ' : '' }}
                                {{ $item->tanggal_tes }}
                            </div>
                            @if($item->catatan)
                                <div class="text-xs text-gray-500 mt-1">{{ $item->catatan }}</div>
                            @endif
                        </div>
                        <a href="{{ Storage::url($item->file_hasil) }}" target="_blank"
                           class="inline-flex items-center gap-1.5 text-xs font-medium
                                  bg-red-50 text-red-600 hover:bg-red-100 px-3 py-1.5
                                  rounded-lg transition-colors shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                            </svg>
                            PDF
                        </a>
                    </div>
                </div>
            @empty
                <div class="px-5 py-8 text-center text-sm text-gray-400">
                    Belum ada hasil psikotest.
                </div>
            @endforelse
        </div>
    </div>

</x-layouts.siswa>