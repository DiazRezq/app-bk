<x-layouts.superadmin title="Manajemen Guru BK">

    <div class="flex justify-between items-center mb-5">
        <div></div>
        <a href="{{ route('superadmin.guru.create') }}"
           class="bg-amber-500 hover:bg-amber-600 text-white text-sm font-medium
                  px-4 py-2 rounded-lg transition-colors">
            + Tambah Guru / Admin
        </a>
    </div>

    <div class="bg-white rounded-xl border border-gray-200">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wide">
                        <th class="px-5 py-3 text-left">Nama</th>
                        <th class="px-5 py-3 text-left">Username</th>
                        <th class="px-5 py-3 text-left">Email</th>
                        <th class="px-5 py-3 text-left">Role</th>
                        <th class="px-5 py-3 text-left">Kelas</th>
                        <th class="px-5 py-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($gurus as $guru)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-amber-100 flex items-center
                                                justify-center text-amber-700 text-xs font-bold">
                                        {{ substr($guru->name, 0, 1) }}
                                    </div>
                                    <span class="text-sm font-medium text-gray-800">{{ $guru->name }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-3 text-sm font-mono text-gray-600">{{ $guru->username }}</td>
                            <td class="px-5 py-3 text-sm text-gray-600">{{ $guru->email ?? '-' }}</td>
                            <td class="px-5 py-3">
                                <span class="text-xs font-medium px-2.5 py-1 rounded-full
                                    {{ $guru->role === 'super_admin' ? 'bg-amber-100 text-amber-700' : 'bg-violet-100 text-violet-700' }}">
                                    {{ $guru->role === 'super_admin' ? 'Super Admin' : 'Guru BK' }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-sm text-gray-600">
                                {{ $guru->kelas_assignments_count }} kelas
                            </td>
                            <td class="px-5 py-3">
                                <div class="flex gap-2">
                                    <a href="{{ route('superadmin.guru.edit', $guru) }}"
                                       class="text-xs text-amber-600 hover:underline">Edit</a>
                                    @if($guru->id !== auth()->id())
                                        <form action="{{ route('superadmin.guru.destroy', $guru) }}"
                                              method="POST"
                                              onsubmit="return confirm('Hapus akun ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                    class="text-xs text-red-500 hover:underline">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-sm text-gray-400">
                                Belum ada guru terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4">{{ $gurus->links() }}</div>
    </div>

</x-layouts.superadmin>