<x-layouts.guru title="Data Siswa">

    <div class="bg-white rounded-xl border border-gray-200 p-5 mb-6">
        <h2 class="text-sm font-semibold text-gray-700 mb-4">Import Siswa via Excel</h2>
        <p class="text-xs text-gray-500 mb-3">
            Format kolom: <code class="bg-gray-100 px-1.5 py-0.5 rounded text-violet-600">nis</code>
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

    <div class="bg-white rounded-xl border border-gray-200">
        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="text-sm font-semibold text-gray-700">Daftar Siswa</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wide">
                        <th class="px-5 py-3 text-left">No</th>
                        <th class="px-5 py-3 text-left">NIS</th>
                        <th class="px-5 py-3 text-left">Nama</th>
                        <th class="px-5 py-3 text-left">Kelas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($siswas as $siswa)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-5 py-3 text-sm text-gray-500">{{ $loop->iteration }}</td>
                            <td class="px-5 py-3 text-sm font-mono text-gray-700">
                                {{ $siswa->siswaProfile->nis ?? '-' }}
                            </td>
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
                            <td class="px-5 py-3 text-sm text-gray-600">
                                {{ $siswa->siswaProfile->kelas ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-10 text-center text-sm text-gray-400">
                                Belum ada data siswa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4">
            {{ $siswas->links() }}
        </div>
    </div>

    <div class="h-16 lg:h-0"></div>

</x-layouts.guru>