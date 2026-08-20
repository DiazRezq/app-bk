<x-layouts.guru title="Data Siswa">

    {{-- Import Excel --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5 mb-5">
        <h2 class="text-sm font-semibold text-gray-700 mb-3">Import Siswa via Excel</h2>
        <p class="text-xs text-gray-500 mb-3">
            Format kolom:
            <code class="bg-gray-100 px-1.5 py-0.5 rounded text-violet-600">nis</code>
            <code class="bg-gray-100 px-1.5 py-0.5 rounded text-violet-600">nama</code>
            <code class="bg-gray-100 px-1.5 py-0.5 rounded text-violet-600">kelas</code>
        </p>
        <form action="{{ route('guru.siswa.import') }}" method="POST"
              enctype="multipart/form-data" class="flex flex-wrap items-center gap-3">
            @csrf
            @if($errors->any())
                <p class="text-red-500 text-sm w-full">{{ $errors->first() }}</p>
            @endif
            <input type="file" name="file" accept=".xlsx,.xls" required
                   class="text-sm text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg
                          file:border-0 file:text-sm file:font-medium file:bg-violet-50
                          file:text-violet-700 hover:file:bg-violet-100">
            <button type="submit"
                    class="bg-violet-600 hover:bg-violet-700 text-white text-sm font-medium
                           px-4 py-2 rounded-lg transition-colors">
                Upload & Import
            </button>
        </form>
    </div>

    {{-- Search & Filter --}}
    <form method="GET" action="{{ route('guru.siswa.index') }}"
          class="bg-white rounded-xl border border-gray-200 p-4 mb-5">
        <div class="flex flex-wrap gap-3">
            {{-- Search nama/NIS --}}
            <div class="flex-1 min-w-48">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari nama atau NIS siswa..."
                       class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2
                              focus:outline-none focus:ring-2 focus:ring-violet-300">
            </div>
            {{-- Filter kelas --}}
            <select name="kelas"
                    class="text-sm border border-gray-200 rounded-lg px-3 py-2
                           focus:outline-none focus:ring-2 focus:ring-violet-300">
                <option value="">Semua Kelas</option>
                @foreach($kelasList as $kelas)
                    <option value="{{ $kelas }}" {{ request('kelas') == $kelas ? 'selected' : '' }}>
                        {{ $kelas }}
                    </option>
                @endforeach
            </select>
            <button type="submit"
                    class="bg-violet-600 hover:bg-violet-700 text-white text-sm font-medium
                           px-4 py-2 rounded-lg transition-colors">
                Cari
            </button>
            @if(request('search') || request('kelas'))
                <a href="{{ route('guru.siswa.index') }}"
                   class="text-sm text-gray-500 hover:text-gray-700 px-3 py-2">
                    Reset
                </a>
            @endif
        </div>
    </form>

    {{-- Tabel siswa --}}
    <div class="bg-white rounded-xl border border-gray-200">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-sm font-semibold text-gray-700">
                Daftar Siswa
                @if(request('kelas'))
                    <span class="ml-2 text-xs font-normal text-violet-600 bg-violet-50
                                 px-2 py-0.5 rounded-full">
                        Kelas {{ request('kelas') }}
                    </span>
                @endif
            </h2>
            <span class="text-xs text-gray-400">{{ $siswas->total() }} siswa</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wide">
                        <th class="px-5 py-3 text-left">Siswa</th>
                        <th class="px-5 py-3 text-left">NIS</th>
                        <th class="px-5 py-3 text-left">Kelas</th>
                        <th class="px-5 py-3 text-left">Wali Kelas</th>
                        <th class="px-5 py-3 text-left">No. HP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($siswas as $siswa)
                        <tr class="hover:bg-gray-50 transition-colors cursor-pointer"
                            onclick="window.location='{{ route('guru.siswa.show', $siswa) }}'">
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    @if($siswa->siswaProfile?->foto)
                                        <img src="{{ Storage::url($siswa->siswaProfile->foto) }}"
                                             class="w-9 h-9 rounded-full object-cover">
                                    @else
                                        <div class="w-9 h-9 rounded-full bg-violet-100 flex items-center
                                                    justify-center text-violet-600 text-sm font-bold">
                                            {{ substr($siswa->name, 0, 1) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="text-sm font-medium text-gray-800 hover:text-violet-600">
                                            {{ $siswa->name }}
                                        </div>
                                        <div class="text-xs text-gray-400">
                                            {{ $siswa->siswaProfile->jenis_kelamin === 'L' ? 'Laki-laki' : ($siswa->siswaProfile->jenis_kelamin === 'P' ? 'Perempuan' : '-') }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3 text-sm font-mono text-gray-600">
                                {{ $siswa->siswaProfile->nis ?? '-' }}
                            </td>
                            <td class="px-5 py-3">
                                @if($siswa->siswaProfile?->kelas)
                                    <span class="text-xs font-medium bg-violet-50 text-violet-700
                                                 px-2.5 py-1 rounded-full">
                                        {{ $siswa->siswaProfile->kelas }}
                                    </span>
                                @else
                                    <span class="text-xs text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-sm text-gray-600">
                                {{ $siswa->siswaProfile->wali_kelas ?? '-' }}
                            </td>
                            <td class="px-5 py-3 text-sm text-gray-600">
                                {{ $siswa->siswaProfile->no_hp ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-sm text-gray-400">
                                @if(request('search') || request('kelas'))
                                    Tidak ada siswa yang sesuai pencarian.
                                @else
                                    Belum ada data siswa.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4">{{ $siswas->links() }}</div>
    </div>

    <div class="h-16 lg:h-0"></div>

</x-layouts.guru>