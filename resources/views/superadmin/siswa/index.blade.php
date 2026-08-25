<x-layouts.superadmin title="Kenaikan Kelas & Alumni">

    {{-- Export & Upload --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-5">

        {{-- Upload kenaikan kelas massal --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <h2 class="text-sm font-semibold text-gray-700 mb-3">Upload Kenaikan Kelas (Excel)</h2>
            <p class="text-xs text-gray-400 mb-3">
                Format kolom:
                <code class="bg-gray-100 px-1.5 py-0.5 rounded text-violet-600">nis</code>
                <code class="bg-gray-100 px-1.5 py-0.5 rounded text-violet-600">kelas_baru</code>
            </p>
            <form action="{{ route('superadmin.siswa.upload-kenaikan') }}" method="POST"
                  enctype="multipart/form-data" class="space-y-3">
                @csrf
                <input type="text" name="tahun_ajaran" placeholder="Tahun ajaran baru (misal: 2026/2027)"
                       required value="{{ date('Y') . '/' . (date('Y')+1) }}"
                       class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2
                              focus:outline-none focus:ring-2 focus:ring-amber-300">
                <div class="flex gap-3">
                    <input type="file" name="file" accept=".xlsx,.xls" required
                           class="text-sm text-gray-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg
                                  file:border-0 file:text-xs file:font-medium file:bg-amber-50
                                  file:text-amber-700 hover:file:bg-amber-100 flex-1">
                    <button type="submit"
                            class="bg-amber-500 hover:bg-amber-600 text-white text-sm font-medium
                                   px-4 py-2 rounded-lg transition-colors whitespace-nowrap">
                        Upload
                    </button>
                </div>
            </form>
        </div>

        {{-- Export alumni --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <h2 class="text-sm font-semibold text-gray-700 mb-3">Export Data Alumni</h2>
            <form class="space-y-3">
                <input type="text" name="tahun_lulus" id="tahun_lulus"
                       placeholder="Tahun lulus (kosongkan untuk semua)"
                       class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2
                              focus:outline-none focus:ring-2 focus:ring-green-300">
                <div class="flex gap-2">
                    <a id="btn-excel" href="{{ route('superadmin.siswa.export-excel') }}"
                       class="flex-1 text-center bg-green-500 hover:bg-green-600 text-white
                              text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                        ⬇ Excel
                    </a>
                    <a id="btn-pdf" href="{{ route('superadmin.siswa.export-pdf') }}"
                       class="flex-1 text-center bg-red-500 hover:bg-red-600 text-white
                              text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                        ⬇ PDF
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('superadmin.siswa.index') }}"
          class="bg-white rounded-xl border border-gray-200 p-4 mb-5">
        <div class="flex flex-wrap gap-3">
            <select name="status"
                    class="text-sm border border-gray-200 rounded-lg px-3 py-2
                           focus:outline-none focus:ring-2 focus:ring-amber-300">
                <option value="">Semua Status</option>
                <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="lulus" {{ request('status') === 'lulus' ? 'selected' : '' }}>Alumni</option>
            </select>
            <select name="kelas"
                    class="text-sm border border-gray-200 rounded-lg px-3 py-2
                           focus:outline-none focus:ring-2 focus:ring-amber-300">
                <option value="">Semua Kelas</option>
                @foreach($kelasList as $kelas)
                    <option value="{{ $kelas }}" {{ request('kelas') == $kelas ? 'selected' : '' }}>
                        {{ $kelas }}
                    </option>
                @endforeach
            </select>
            <button type="submit"
                    class="bg-amber-500 hover:bg-amber-600 text-white text-sm font-medium
                           px-4 py-2 rounded-lg transition-colors">
                Filter
            </button>
            <a href="{{ route('superadmin.siswa.index') }}"
               class="text-sm text-gray-500 hover:text-gray-700 px-3 py-2">Reset</a>
        </div>
    </form>

    {{-- Panel set wali kelas --}}
@php
    $kelasUnikAll = \App\Models\SiswaProfile::select('kelas')
                        ->whereNotNull('kelas')
                        ->distinct()
                        ->orderBy('kelas')
                        ->pluck('kelas');

    $waliKelasAll = \App\Models\WaliKelas::whereIn('kelas', $kelasUnikAll)
                        ->get()->keyBy('kelas');
@endphp

@if($kelasUnikAll->count() > 0)
<div class="bg-white rounded-xl border border-gray-200 p-5 mb-5">
    <h2 class="text-sm font-semibold text-gray-700 mb-4">Set Wali Kelas per Kelas</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
        @foreach($kelasUnikAll as $kls)
            @php $wali = $waliKelasAll[$kls] ?? null; @endphp
            <div class="border border-gray-100 rounded-lg p-3">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-semibold bg-amber-50 text-amber-700
                                 px-2.5 py-1 rounded-full">Kelas {{ $kls }}</span>
                    @if($wali)
                        <span class="text-xs text-green-600">✓</span>
                    @endif
                </div>
                <form action="{{ route('superadmin.siswa.wali-kelas.store') }}" method="POST"
                      class="flex gap-2">
                    @csrf
                    <input type="hidden" name="kelas" value="{{ $kls }}">
                    <input type="hidden" name="tahun_ajaran"
                           value="{{ $wali->tahun_ajaran ?? date('Y') . '/' . (date('Y')+1) }}">
                    <input type="text" name="nama_wali"
                           value="{{ $wali->nama_wali ?? '' }}"
                           placeholder="Nama wali kelas..."
                           class="flex-1 text-xs border border-gray-200 rounded-lg px-3 py-2
                                  focus:outline-none focus:ring-2 focus:ring-amber-300">
                    <button type="submit"
                            class="bg-amber-500 hover:bg-amber-600 text-white text-xs font-medium
                                   px-3 py-2 rounded-lg transition-colors">
                        Set
                    </button>
                </form>
                @if($wali)
                    <p class="text-xs text-gray-400 mt-1.5">{{ $wali->nama_wali }}</p>
                @endif
            </div>
        @endforeach
    </div>
</div>
@endif

    {{-- Tabel siswa --}}
    <div class="bg-white rounded-xl border border-gray-200">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wide">
                        <th class="px-5 py-3 text-left">Siswa</th>
                        <th class="px-5 py-3 text-left">NIS</th>
                        <th class="px-5 py-3 text-left">Kelas</th>
                        <th class="px-5 py-3 text-left">Status</th>
                        <th class="px-5 py-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($siswas as $siswa)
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
                            <td class="px-5 py-3 text-sm font-mono text-gray-600">
                                {{ $siswa->siswaProfile->nis ?? '-' }}
                            </td>
                            <td class="px-5 py-3">
                                <span class="text-xs font-medium bg-violet-50 text-violet-700
                                             px-2.5 py-1 rounded-full">
                                    {{ $siswa->siswaProfile->kelas ?? '-' }}
                                </span>
                            </td>
                            <td class="px-5 py-3">
                                <span class="text-xs font-medium px-2.5 py-1 rounded-full
                                    {{ $siswa->siswaProfile?->status === 'lulus' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' }}">
                                    {{ $siswa->siswaProfile?->status === 'lulus' ? 'Alumni' : 'Aktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-3">
                                <div class="flex gap-3">
                                    {{-- Update kelas --}}
                                    @if($siswa->siswaProfile?->status !== 'lulus')
                                        <button onclick="toggleUpdateKelas({{ $siswa->id }})"
                                                class="text-xs text-amber-600 hover:underline">
                                            Naik Kelas
                                        </button>
                                        <button onclick="toggleLulus({{ $siswa->id }})"
                                                class="text-xs text-green-600 hover:underline">
                                            Tandai Lulus
                                        </button>
                                    @else
                                        <span class="text-xs text-gray-400">
                                            Lulus {{ $siswa->siswaProfile->tahun_lulus }}
                                        </span>
                                    @endif
                                </div>

                                {{-- Form naik kelas --}}
                                <div id="update-kelas-{{ $siswa->id }}" class="hidden mt-2">
                                    <form action="{{ route('superadmin.siswa.update-kelas', $siswa) }}"
                                          method="POST" class="flex gap-2">
                                        @csrf @method('PATCH')
                                        <input type="text" name="kelas_baru"
                                               placeholder="Kelas baru (8C)"
                                               class="text-xs border border-gray-200 rounded px-2 py-1
                                                      focus:outline-none focus:ring-1 focus:ring-amber-300 w-24">
                                        <input type="text" name="tahun_ajaran"
                                               placeholder="2026/2027"
                                               value="{{ date('Y') . '/' . (date('Y')+1) }}"
                                               class="text-xs border border-gray-200 rounded px-2 py-1
                                                      focus:outline-none focus:ring-1 focus:ring-amber-300 w-24">
                                        <button type="submit"
                                                class="bg-amber-500 text-white text-xs px-2 py-1 rounded">
                                            Simpan
                                        </button>
                                    </form>
                                </div>

                                {{-- Form tandai lulus --}}
                                <div id="lulus-{{ $siswa->id }}" class="hidden mt-2">
                                    <form action="{{ route('superadmin.siswa.luluskan', $siswa) }}"
                                          method="POST" class="flex gap-2">
                                        @csrf @method('PATCH')
                                        <input type="text" name="tahun_lulus"
                                               placeholder="Tahun lulus"
                                               value="{{ date('Y') }}"
                                               class="text-xs border border-gray-200 rounded px-2 py-1
                                                      focus:outline-none focus:ring-1 focus:ring-green-300 w-24">
                                        <button type="submit"
                                                onclick="return confirm('Tandai siswa ini sebagai alumni?')"
                                                class="bg-green-500 text-white text-xs px-2 py-1 rounded">
                                            Konfirmasi
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-sm text-gray-400">
                                Tidak ada data siswa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4">{{ $siswas->links() }}</div>
    </div>

<script>
    function toggleUpdateKelas(id) {
        document.getElementById('update-kelas-' + id).classList.toggle('hidden');
        document.getElementById('lulus-' + id).classList.add('hidden');
    }
    function toggleLulus(id) {
        document.getElementById('lulus-' + id).classList.toggle('hidden');
        document.getElementById('update-kelas-' + id).classList.add('hidden');
    }

    // Update export links dengan tahun lulus
    document.getElementById('tahun_lulus').addEventListener('input', function() {
        const val = this.value;
        const base_excel = '{{ route('superadmin.siswa.export-excel') }}';
        const base_pdf   = '{{ route('superadmin.siswa.export-pdf') }}';
        document.getElementById('btn-excel').href = val ? base_excel + '?tahun_lulus=' + val : base_excel;
        document.getElementById('btn-pdf').href   = val ? base_pdf   + '?tahun_lulus=' + val : base_pdf;
    });
</script>

</x-layouts.superadmin>