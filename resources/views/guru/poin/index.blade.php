<x-layouts.guru title="Rekap Poin Siswa">

    <div class="flex items-center justify-between mb-5">
        <div class="text-sm text-gray-500">
            Semester aktif: <strong class="text-gray-700">{{ $semester }}</strong>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200">
        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="text-sm font-semibold text-gray-700">Rekap Poin Karakter Siswa</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wide">
                        <th class="px-5 py-3 text-left">Siswa</th>
                        <th class="px-5 py-3 text-left">Kelas</th>
                        <th class="px-5 py-3 text-center">Total Poin</th>
                        <th class="px-5 py-3 text-center">Status</th>
                        <th class="px-5 py-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($siswas as $siswa)
                        @php
                            $poin = $siswa->total_poin;
                            $warna = $poin >= 80 ? 'text-green-600' : ($poin >= 60 ? 'text-amber-600' : 'text-red-600');
                            $bgStatus = $poin >= 80 ? 'bg-green-100 text-green-700' : ($poin >= 60 ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700');
                            $labelStatus = $poin >= 80 ? 'Baik' : ($poin >= 60 ? 'Perlu Perhatian' : 'Kritis');
                        @endphp
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    @if($siswa->siswaProfile?->foto)
                                        <img src="{{ Storage::url($siswa->siswaProfile->foto) }}"
                                             class="w-8 h-8 rounded-full object-cover">
                                    @else
                                        <div class="w-8 h-8 rounded-full bg-violet-100 flex items-center
                                                    justify-center text-violet-600 text-xs font-bold">
                                            {{ substr($siswa->name, 0, 1) }}
                                        </div>
                                    @endif
                                    <span class="text-sm font-medium text-gray-800">{{ $siswa->name }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-3">
                                <span class="text-xs font-medium bg-violet-50 text-violet-700
                                             px-2.5 py-1 rounded-full">
                                    {{ $siswa->siswaProfile->kelas ?? '-' }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-center">
                                <span class="text-lg font-bold {{ $warna }}">{{ $poin }}</span>
                            </td>
                            <td class="px-5 py-3 text-center">
                                <span class="text-xs font-medium px-2.5 py-1 rounded-full {{ $bgStatus }}">
                                    {{ $labelStatus }}
                                </span>
                            </td>
                            <td class="px-5 py-3">
                                <a href="{{ route('guru.poin.show', $siswa) }}?semester={{ $semester }}"
                                   class="text-violet-600 hover:underline text-sm">
                                    Detail & Input
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-sm text-gray-400">
                                Belum ada data siswa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="h-16 lg:h-0"></div>

</x-layouts.guru>