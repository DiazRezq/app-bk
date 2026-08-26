<x-layouts.siswa title="Poin Karakter Saya">

    {{-- Summary cards --}}
    @php
        $warnaPoin = $totalPoin >= 80 ? 'text-green-600' : ($totalPoin >= 60 ? 'text-amber-600' : 'text-red-600');
        $bgCard    = $totalPoin >= 80 ? 'bg-green-50 border-green-200' : ($totalPoin >= 60 ? 'bg-amber-50 border-amber-200' : 'bg-red-50 border-red-200');
        $label     = $totalPoin >= 80 ? 'Baik' : ($totalPoin >= 60 ? 'Perlu Perhatian' : 'Kritis');
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="rounded-xl border p-5 text-center {{ $bgCard }}">
            <div class="text-4xl font-bold {{ $warnaPoin }}">{{ $totalPoin }}</div>
            <div class="text-sm text-gray-600 mt-1">Total Poin Karakter</div>
            <div class="text-xs text-gray-400 mt-1">dari 100 poin awal</div>
            <span class="mt-2 inline-block text-xs font-medium px-2.5 py-1 rounded-full
                         {{ $totalPoin >= 80 ? 'bg-green-100 text-green-700' : ($totalPoin >= 60 ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700') }}">
                {{ $label }}
            </span>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5 text-center">
            <div class="text-4xl font-bold text-green-600">+{{ $totalReward }}</div>
            <div class="text-sm text-gray-600 mt-1">Total Reward</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5 text-center">
            <div class="text-4xl font-bold text-red-500">{{ $totalPelanggaran }}</div>
            <div class="text-sm text-gray-600 mt-1">Total Pelanggaran</div>
        </div>
    </div>

    {{-- Filter semester --}}
    <div class="bg-white rounded-xl border border-gray-200 p-4 mb-5">
        <form method="GET" class="flex flex-wrap gap-3 items-center">
            <label class="text-sm font-medium text-gray-600">Semester:</label>
            <select name="semester" onchange="this.form.submit()"
                    class="text-sm border border-gray-200 rounded-lg px-3 py-2
                           focus:outline-none focus:ring-2 focus:ring-violet-300">
                @foreach($semesterList as $sem)
                    <option value="{{ $sem }}" {{ $semester === $sem ? 'selected' : '' }}>
                        {{ $sem }}
                    </option>
                @endforeach
                @if($semesterList->isEmpty())
                    <option value="{{ $semester }}">{{ $semester }}</option>
                @endif
            </select>
        </form>
    </div>

    {{-- Riwayat --}}
    <div class="bg-white rounded-xl border border-gray-200">
        <div class="px-5 py-4 border-b border-gray-100">
            <h3 class="text-sm font-semibold text-gray-700">
                Riwayat Poin — {{ $semester }}
            </h3>
        </div>
        <div class="divide-y divide-gray-100">
            @forelse($riwayat as $entri)
                <div class="px-5 py-4">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0
                                    {{ $entri->poin > 0 ? 'bg-green-100' : 'bg-red-100' }}">
                            <span class="text-sm font-bold
                                         {{ $entri->poin > 0 ? 'text-green-600' : 'text-red-600' }}">
                                {{ $entri->poin > 0 ? '+' : '' }}{{ $entri->poin }}
                            </span>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-800">
                                {{ $entri->jenis->deskripsi }}
                            </p>
                            @if($entri->keterangan)
                                <p class="text-xs text-gray-500 mt-0.5">{{ $entri->keterangan }}</p>
                            @endif
                            <div class="flex flex-wrap items-center gap-2 mt-1.5">
                                <span class="text-xs text-gray-400">
                                    {{ $entri->tanggal->format('d/m/Y') }}
                                </span>
                                <span class="text-gray-200">·</span>
                                <span class="text-xs text-gray-400">
                                    Dicatat oleh {{ $entri->guru->name }}
                                </span>
                                @if($entri->jenis->konsekuensi)
                                    <span class="text-xs bg-orange-50 text-orange-600
                                                 px-2 py-0.5 rounded-full">
                                        {{ $entri->jenis->konsekuensi }}
                                    </span>
                                @endif
                                <span class="text-xs px-2 py-0.5 rounded-full
                                             {{ $entri->poin > 0 ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-600' }}">
                                    {{ $entri->jenis->label_kategori }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="px-5 py-10 text-center">
                    <div class="text-4xl mb-3">⭐</div>
                    <p class="text-sm text-gray-500">Belum ada catatan poin di semester ini.</p>
                    <p class="text-xs text-gray-400 mt-1">Terus jaga perilaku baik ya!</p>
                </div>
            @endforelse
        </div>
    </div>

</x-layouts.siswa>