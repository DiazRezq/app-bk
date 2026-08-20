<x-layouts.guru title="Data Psikotest">

    <div class="flex justify-between items-center mb-5">
        <div></div>
        <a href="{{ route('guru.psikotes.create') }}"
           class="bg-violet-600 hover:bg-violet-700 text-white text-sm font-medium
                  px-4 py-2 rounded-lg transition-colors">
            + Upload Hasil Psikotest
        </a>
    </div>

    <div class="bg-white rounded-xl border border-gray-200">
        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="text-sm font-semibold text-gray-700">Data Hasil Psikotest</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wide">
                        <th class="px-5 py-3 text-left">Siswa</th>
                        <th class="px-5 py-3 text-left">Nama Tes</th>
                        <th class="px-5 py-3 text-left">Biro</th>
                        <th class="px-5 py-3 text-left">Tanggal Tes</th>
                        <th class="px-5 py-3 text-left">File</th>
                        <th class="px-5 py-3 text-left">Diupload oleh</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($psikotes as $item)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    @if($item->siswa->siswaProfile?->foto)
                                        <img src="{{ Storage::url($item->siswa->siswaProfile->foto) }}"
                                             class="w-8 h-8 rounded-full object-cover">
                                    @else
                                        <div class="w-8 h-8 rounded-full bg-violet-100 flex items-center
                                                    justify-center text-violet-600 text-xs font-bold">
                                            {{ substr($item->siswa->name, 0, 1) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="text-sm font-medium text-gray-800">{{ $item->siswa->name }}</div>
                                        <div class="text-xs text-gray-400">
                                            {{ $item->siswa->siswaProfile->kelas ?? '-' }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3">
                                <div class="text-sm font-medium text-gray-800">{{ $item->nama_tes }}</div>
                            </td>
                            <td class="px-5 py-3 text-sm text-gray-600">
                                {{ $item->biro_psikotes ?? '-' }}
                            </td>
                            <td class="px-5 py-3 text-sm text-gray-600">
                                {{ $item->tanggal_tes }}
                            </td>
                            <td class="px-5 py-3">
                                <a href="{{ Storage::url($item->file_hasil) }}" target="_blank"
                                   class="inline-flex items-center gap-1.5 text-xs font-medium
                                          bg-red-50 text-red-600 hover:bg-red-100 px-3 py-1.5
                                          rounded-lg transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                    </svg>
                                    Lihat PDF
                                </a>
                            </td>
                            <td class="px-5 py-3 text-sm text-gray-600">
                                {{ $item->uploader->name }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-sm text-gray-400">
                                Belum ada data psikotest.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4">{{ $psikotes->links() }}</div>
    </div>

    <div class="h-16 lg:h-0"></div>

</x-layouts.guru>