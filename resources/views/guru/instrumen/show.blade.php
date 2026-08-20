<x-layouts.guru title="Kelola Instrumen">

    {{-- Header instrumen --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5 mb-5">
        <div class="flex items-start justify-between">
            <div>
                <h2 class="text-lg font-bold text-gray-800">{{ $instrumen->judul }}</h2>
                <p class="text-sm text-gray-400 mt-1">{{ $instrumen->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
            </div>
            @php
                $statusClass = match($instrumen->status) {
                    'draft'     => 'bg-amber-100 text-amber-700',
                    'published' => 'bg-green-100 text-green-700',
                    'closed'    => 'bg-gray-100 text-gray-500',
                    default     => 'bg-gray-100 text-gray-500',
                };
            @endphp
            <span class="text-xs font-medium px-3 py-1.5 rounded-full {{ $statusClass }}">
                {{ ucfirst($instrumen->status) }}
            </span>
        </div>

        {{-- Action buttons --}}
        <div class="flex flex-wrap gap-2 mt-4 pt-4 border-t border-gray-100">
            @if($instrumen->status === 'draft')
                <form action="{{ route('guru.instrumen.publish', $instrumen) }}" method="POST">
                    @csrf @method('PATCH')
                    <button type="submit"
                            class="bg-green-500 hover:bg-green-600 text-white text-xs font-medium
                                   px-4 py-2 rounded-lg transition-colors">
                        Publish
                    </button>
                </form>
                <a href="{{ route('guru.instrumen.edit', $instrumen) }}"
                   class="bg-violet-50 hover:bg-violet-100 text-violet-700 text-xs font-medium
                          px-4 py-2 rounded-lg transition-colors">
                    Edit Info
                </a>
            @elseif($instrumen->status === 'published')
                <form action="{{ route('guru.instrumen.close', $instrumen) }}" method="POST">
                    @csrf @method('PATCH')
                    <button type="submit"
                            class="bg-gray-100 hover:bg-gray-200 text-gray-600 text-xs font-medium
                                   px-4 py-2 rounded-lg transition-colors">
                        Tutup Instrumen
                    </button>
                </form>
                <a href="{{ route('guru.instrumen.rekap', $instrumen) }}"
                   class="bg-violet-50 hover:bg-violet-100 text-violet-700 text-xs font-medium
                          px-4 py-2 rounded-lg transition-colors">
                    Lihat Rekap
                </a>
            @endif

            {{-- Hapus instrumen --}}
            <form action="{{ route('guru.instrumen.destroy', $instrumen) }}" method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus instrumen ini beserta semua pertanyaannya?')">
                @csrf @method('DELETE')
                <button type="submit"
                        class="bg-red-50 hover:bg-red-100 text-red-600 text-xs font-medium
                               px-4 py-2 rounded-lg transition-colors">
                    Hapus Instrumen
                </button>
            </form>
        </div>
    </div>

    {{-- Daftar pertanyaan --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5 mb-5">
        <h3 class="text-sm font-semibold text-gray-700 mb-4">
            Daftar Pertanyaan ({{ $instrumen->questions->count() }})
        </h3>

        @forelse($instrumen->questions as $q)
            <div class="border border-gray-100 rounded-lg p-4 mb-3 last:mb-0">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-sm font-medium text-gray-800">
                                {{ $loop->iteration }}. {{ $q->pertanyaan }}
                            </span>
                            <span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full">
                                {{ str_replace('_', ' ', $q->tipe_jawaban) }}
                            </span>
                        </div>
                        @if($q->opsi_jawaban)
                            <div class="flex flex-wrap gap-1.5 mt-2">
                                @foreach($q->opsi_jawaban as $opsi)
                                    <span class="text-xs bg-violet-50 text-violet-600 px-2 py-0.5 rounded">
                                        {{ $opsi }}
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    @if($instrumen->status === 'draft')
                        <form action="{{ route('guru.instrumen.question.destroy', [$instrumen, $q]) }}"
                              method="POST"
                              onsubmit="return confirm('Hapus pertanyaan ini?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    class="text-red-400 hover:text-red-600 p-1 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <p class="text-sm text-gray-400 text-center py-4">
                Belum ada pertanyaan. Tambahkan di bawah.
            </p>
        @endforelse
    </div>

    {{-- Form tambah pertanyaan (hanya jika draft) --}}
    @if($instrumen->status === 'draft')
        <div class="bg-white rounded-xl border border-violet-200 p-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-4">+ Tambah Pertanyaan</h3>

            <form action="{{ route('guru.instrumen.question.add', $instrumen) }}" method="POST"
                  class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Pertanyaan</label>
                    <textarea name="pertanyaan" rows="2" required
                              class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                     focus:outline-none focus:ring-2 focus:ring-violet-300">{{ old('pertanyaan') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Tipe Jawaban</label>
                    <select name="tipe_jawaban" id="tipe_jawaban"
                            onchange="toggleOpsi(this.value)"
                            class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                   focus:outline-none focus:ring-2 focus:ring-violet-300">
                        <option value="text">Jawaban Teks Bebas</option>
                        <option value="pilihan_ganda">Pilihan Ganda</option>
                        <option value="skala">Skala (Likert)</option>
                    </select>
                </div>

                <div id="opsi_container" class="hidden">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">
                        Opsi Jawaban
                        <span class="font-normal text-gray-400">(satu per baris)</span>
                    </label>
                    <textarea name="opsi_jawaban" rows="4"
                              placeholder="Sangat Setuju&#10;Setuju&#10;Tidak Setuju&#10;Sangat Tidak Setuju"
                              class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                     focus:outline-none focus:ring-2 focus:ring-violet-300">{{ old('opsi_jawaban') }}</textarea>
                </div>

                <button type="submit"
                        class="bg-violet-600 hover:bg-violet-700 text-white text-sm font-medium
                               px-4 py-2.5 rounded-lg transition-colors">
                    + Tambah Pertanyaan
                </button>
            </form>
        </div>
    @endif

    <div class="h-16 lg:h-0"></div>

<script>
    function toggleOpsi(tipe) {
        const container = document.getElementById('opsi_container');
        container.classList.toggle('hidden', tipe === 'text');
    }
</script>

</x-layouts.guru>