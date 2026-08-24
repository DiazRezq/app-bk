<x-layouts.superadmin title="Dashboard">

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="text-2xl font-bold text-gray-800">{{ $totalGuru }}</div>
            <div class="text-sm text-gray-500 mt-1">Guru BK</div>
            <div class="mt-3 w-8 h-1 bg-amber-400 rounded"></div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="text-2xl font-bold text-gray-800">{{ $totalSiswa }}</div>
            <div class="text-sm text-gray-500 mt-1">Total Siswa Aktif</div>
            <div class="mt-3 w-8 h-1 bg-violet-400 rounded"></div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="text-2xl font-bold text-gray-800">{{ $totalAlumni }}</div>
            <div class="text-sm text-gray-500 mt-1">Alumni</div>
            <div class="mt-3 w-8 h-1 bg-green-400 rounded"></div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="text-2xl font-bold text-gray-800">{{ $totalKelas }}</div>
            <div class="text-sm text-gray-500 mt-1">Kelas Terdaftar</div>
            <div class="mt-3 w-8 h-1 bg-blue-400 rounded"></div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- Quick actions --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <h2 class="text-sm font-semibold text-gray-700 mb-4">Aksi Cepat</h2>
            <div class="space-y-2">
                <a href="{{ route('superadmin.guru.create') }}"
                   class="flex items-center gap-3 p-3 bg-amber-50 hover:bg-amber-100
                          rounded-lg transition-colors">
                    <div class="w-8 h-8 bg-amber-100 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-amber-700">Tambah Guru BK</span>
                </a>
                <a href="{{ route('superadmin.kelas.index') }}"
                   class="flex items-center gap-3 p-3 bg-violet-50 hover:bg-violet-100
                          rounded-lg transition-colors">
                    <div class="w-8 h-8 bg-violet-100 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-violet-700">Atur Pembagian Kelas</span>
                </a>
                <a href="{{ route('superadmin.siswa.index') }}"
                   class="flex items-center gap-3 p-3 bg-green-50 hover:bg-green-100
                          rounded-lg transition-colors">
                    <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-green-700">Kenaikan Kelas & Alumni</span>
                </a>
            </div>
        </div>

        {{-- Daftar guru --}}
        <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-semibold text-gray-700">Guru BK Terdaftar</h2>
                <a href="{{ route('superadmin.guru.index') }}"
                   class="text-xs text-amber-600 hover:underline">Lihat semua</a>
            </div>
            @foreach($gurus as $guru)
                <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-0">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-amber-100 flex items-center
                                    justify-center text-amber-700 text-xs font-bold">
                            {{ substr($guru->name, 0, 1) }}
                        </div>
                        <div>
                            <div class="text-sm font-medium text-gray-800">{{ $guru->name }}</div>
                            <div class="text-xs text-gray-400">{{ $guru->username }}</div>
                        </div>
                    </div>
                    <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded-full">
                        {{ $guru->kelas_assignments_count }} kelas
                    </span>
                </div>
            @endforeach
        </div>
    </div>

</x-layouts.superadmin>