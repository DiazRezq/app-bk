<x-layouts.guru title="Instrumen & Angket">

    <div class="flex justify-between items-center mb-5">
        <div></div>
        <a href="{{ route('guru.instrumen.create') }}"
           class="bg-violet-600 hover:bg-violet-700 text-white text-sm font-medium
                  px-4 py-2 rounded-lg transition-colors">
            + Buat Instrumen Baru
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($instrumens as $item)
            @php
                $statusClass = match($item->status) {
                    'draft'     => 'bg-amber-100 text-amber-700',
                    'published' => 'bg-green-100 text-green-700',
                    'closed'    => 'bg-gray-100 text-gray-500',
                    default     => 'bg-gray-100 text-gray-500',
                };
            @endphp
            <div class="bg-white rounded-xl border border-gray-200 p-5 hover:shadow-sm transition-shadow">
                <div class="flex items-start justify-between mb-3">
                    <span class="text-xs font-medium px-2.5 py-1 rounded-full {{ $statusClass }}">
                        {{ ucfirst($item->status) }}
                    </span>
                    <span class="text-xs text-gray-400">{{ $item->created_at->format('d/m/Y') }}</span>
                </div>
                <h3 class="text-sm font-semibold text-gray-800 mb-1">{{ $item->judul }}</h3>
                <p class="text-xs text-gray-400 mb-4 line-clamp-2">
                    {{ $item->deskripsi ?? 'Tidak ada deskripsi.' }}
                </p>
                <div class="flex items-center justify-between">
                    <span class="text-xs text-gray-500">{{ $item->questions_count }} soal</span>
                    <div class="flex gap-2">
                        <a href="{{ route('guru.instrumen.show', $item) }}"
                           class="text-xs font-medium text-violet-600 hover:text-violet-800">
                            Kelola
                        </a>
                        <span class="text-gray-200">|</span>
                        <a href="{{ route('guru.instrumen.rekap', $item) }}"
                           class="text-xs font-medium text-gray-500 hover:text-gray-700">
                            Rekap
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-3 bg-white rounded-xl border border-gray-200 p-10 text-center">
                <div class="text-4xl mb-3">📝</div>
                <p class="text-sm text-gray-500">Belum ada instrumen. Buat instrumen pertamamu!</p>
            </div>
        @endforelse
    </div>

    <div class="mt-5">{{ $instrumens->links() }}</div>
    <div class="h-16 lg:h-0"></div>

</x-layouts.guru>