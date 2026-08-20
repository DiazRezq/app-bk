<x-layouts.guru title="Laporan Konseling">

    <div class="flex justify-between items-center mb-5">
        <div></div>
        <a href="{{ route('guru.laporan.create') }}"
           class="bg-violet-600 hover:bg-violet-700 text-white text-sm font-medium
                  px-4 py-2 rounded-lg transition-colors">
            + Tulis Laporan Baru
        </a>
    </div>

    <div class="bg-white rounded-xl border border-gray-200">
        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="text-sm font-semibold text-gray-700">Daftar Laporan</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wide">
                        <th class="px-5 py-3 text-left">Siswa</th>
                        <th class="px-5 py-3 text-left">Tanggal</th>
                        <th class="px-5 py-3 text-left">Perkembangan</th>
                        <th class="px-5 py-3 text-left">Tipe</th>
                        <th class="px-5 py-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($laporan as $item)
                        @php
                            $badge = match($item->status_perkembangan) {
                                'baik'            => 'bg-green-100 text-green-700',
                                'cukup'           => 'bg-amber-100 text-amber-700',
                                'perlu_perhatian' => 'bg-red-100 text-red-700',
                                default           => 'bg-gray-100 text-gray-700',
                            };
                            $label = match($item->status_perkembangan) {
                                'baik'            => 'Baik',
                                'cukup'           => 'Cukup',
                                'perlu_perhatian' => 'Perlu Perhatian',
                                default           => '-',
                            };
                        @endphp
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-5 py-3 text-sm font-medium text-gray-800">{{ $item->siswa->name }}</td>
                            <td class="px-5 py-3 text-sm text-gray-600">{{ $item->tanggal }}</td>
                            <td class="px-5 py-3">
                                <span class="text-xs font-medium px-2.5 py-1 rounded-full {{ $badge }}">
                                    {{ $label }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-xs text-gray-500">
                                {{ $item->booking_id ? 'Dari Booking' : 'Standalone' }}
                            </td>
                            <td class="px-5 py-3">
                                <a href="{{ route('guru.laporan.show', $item) }}"
                                   class="text-violet-600 hover:underline text-sm">Lihat</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-sm text-gray-400">
                                Belum ada laporan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4">{{ $laporan->links() }}</div>
    </div>

    <div class="h-16 lg:h-0"></div>

</x-layouts.guru>