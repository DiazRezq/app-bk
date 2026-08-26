<x-layouts.siswa title="Angket & Instrumen">

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3
                    rounded-lg text-sm mb-5">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if($instrumens->isEmpty())
        <div class="bg-white rounded-xl border border-gray-200 p-10 text-center">
            <div class="text-4xl mb-3">📋</div>
            <p class="text-sm text-gray-500">Belum ada angket yang tersedia saat ini.</p>
            <p class="text-xs text-gray-400 mt-1">Guru BK akan membagikan angket jika diperlukan.</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach($instrumens as $item)
                @php $sudah = in_array($item->id, $sudahIsi); @endphp
                <div class="bg-white rounded-xl border {{ $sudah ? 'border-green-200' : 'border-gray-200' }}
                            p-5 {{ $sudah ? 'bg-green-50/30' : '' }}">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-1">
                                <h3 class="text-sm font-semibold text-gray-800">{{ $item->judul }}</h3>
                                @if($sudah)
                                    <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full">
                                        ✓ Sudah diisi
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-gray-500">
                                {{ $item->deskripsi ?? 'Tidak ada deskripsi.' }}
                            </p>
                            <p class="text-xs text-gray-400 mt-1">
                                {{ $item->questions_count }} pertanyaan
                            </p>
                        </div>
                        @if(!$sudah)
                            <a href="{{ route('siswa.instrumen.show', $item) }}"
                               class="bg-violet-600 hover:bg-violet-700 text-white text-sm font-medium
                                      px-4 py-2 rounded-lg transition-colors whitespace-nowrap shrink-0">
                                Isi Sekarang
                            </a>
                        @else
                            <div class="w-10 h-10 rounded-full bg-green-100 flex items-center
                                        justify-center shrink-0">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</x-layouts.siswa>