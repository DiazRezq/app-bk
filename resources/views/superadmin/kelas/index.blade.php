<x-layouts.superadmin title="Pembagian Kelas">

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- Form assign kelas --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <h2 class="text-sm font-semibold text-gray-700 mb-4">Assign Kelas ke Guru</h2>

            <form action="{{ route('superadmin.kelas.store') }}" method="POST" class="space-y-3">
                @csrf

                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Guru BK</label>
                    <select name="guru_id" required
                            class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2
                                   focus:outline-none focus:ring-2 focus:ring-amber-300">
                        <option value="">-- Pilih Guru --</option>
                        @foreach($gurus as $guru)
                            <option value="{{ $guru->id }}">{{ $guru->name }}</option>
                        @endforeach
                    </select>
                    @error('guru_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Nama Kelas</label>
                        <input type="text" name="kelas" placeholder="misal: 7A" required
                               class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2
                                      focus:outline-none focus:ring-2 focus:ring-amber-300">
                        @error('kelas') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Level</label>
                        <input type="number" name="level" placeholder="7" min="1" max="12" required
                               class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2
                                      focus:outline-none focus:ring-2 focus:ring-amber-300">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Tahun Ajaran</label>
                    <input type="text" name="tahun_ajaran" placeholder="2025/2026" required
                           value="{{ date('Y') . '/' . (date('Y')+1) }}"
                           class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2
                                  focus:outline-none focus:ring-2 focus:ring-amber-300">
                </div>

                <button type="submit"
                        class="w-full bg-amber-500 hover:bg-amber-600 text-white text-sm font-medium
                               py-2.5 rounded-lg transition-colors">
                    Assign Kelas
                </button>
            </form>
        </div>

        {{-- Daftar assignment per guru --}}
        <div class="lg:col-span-2 space-y-4">
            @foreach($gurus as $guru)
                @if($guru->kelasAssignments->count() > 0)
                    <div class="bg-white rounded-xl border border-gray-200 p-5">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-8 h-8 rounded-full bg-amber-100 flex items-center
                                        justify-center text-amber-700 text-xs font-bold">
                                {{ substr($guru->name, 0, 1) }}
                            </div>
                            <div>
                                <div class="text-sm font-semibold text-gray-800">{{ $guru->name }}</div>
                                <div class="text-xs text-gray-400">{{ $guru->kelasAssignments->count() }} kelas assigned</div>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            @foreach($guru->kelasAssignments->sortBy('kelas') as $assignment)
                                <div class="flex items-center gap-1.5 bg-violet-50 border border-violet-100
                                            rounded-lg px-3 py-1.5">
                                    <span class="text-sm font-medium text-violet-700">
                                        {{ $assignment->kelas }}
                                    </span>
                                    <span class="text-xs text-gray-400">{{ $assignment->tahun_ajaran }}</span>
                                    <form action="{{ route('superadmin.kelas.destroy', $assignment) }}"
                                          method="POST"
                                          onsubmit="return confirm('Hapus assignment ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="text-red-400 hover:text-red-600 ml-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach

            @if($gurus->every(fn($g) => $g->kelasAssignments->count() === 0))
                <div class="bg-white rounded-xl border border-gray-200 p-10 text-center">
                    <p class="text-sm text-gray-400">Belum ada pembagian kelas. Assign kelas ke guru di form sebelah.</p>
                </div>
            @endif
        </div>
    </div>

</x-layouts.superadmin>