<x-layouts.superadmin title="Master Poin Karakter">

    {{-- Tab kategori --}}
    <div class="flex flex-wrap gap-2 mb-5">
        @php
            $tabs = [
                'pelanggaran_ringan'       => 'Pelanggaran Ringan',
                'pelanggaran_sedang'       => 'Pelanggaran Sedang',
                'pelanggaran_berat'        => 'Pelanggaran Berat',
                'pelanggaran_sangat_berat' => 'Sangat Berat',
                'reward'                   => 'Reward',
            ];
        @endphp
        @foreach($tabs as $key => $label)
            <a href="{{ route('superadmin.master-poin.index', ['kategori' => $key]) }}"
               class="px-4 py-2 rounded-lg text-sm font-medium transition-colors
                      {{ $kategori === $key
                          ? 'bg-amber-500 text-white'
                          : 'bg-white border border-gray-200 text-gray-600 hover:border-amber-300' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    {{-- Tambah jenis baru --}}
    <div class="bg-white rounded-xl border border-amber-200 p-5 mb-5">
        <h2 class="text-sm font-semibold text-gray-700 mb-4">+ Tambah Jenis Baru</h2>
        <form action="{{ route('superadmin.master-poin.store') }}" method="POST">
            @csrf
            <input type="hidden" name="kategori" value="{{ $kategori }}">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Sub Kategori</label>
                    <input type="text" name="sub_kategori" placeholder="misal: Etika dan Sikap"
                           class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2
                                  focus:outline-none focus:ring-2 focus:ring-amber-300">
                </div>
                <div class="lg:col-span-2">
                    <label class="block text-xs font-medium text-gray-600 mb-1">Deskripsi *</label>
                    <input type="text" name="deskripsi" required placeholder="Deskripsi pelanggaran/reward"
                           class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2
                                  focus:outline-none focus:ring-2 focus:ring-amber-300">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">
                        Poin * <span class="text-gray-400">(negatif untuk pelanggaran)</span>
                    </label>
                    <input type="number" name="poin" required
                           placeholder="{{ $kategori === 'reward' ? '+10' : '-5' }}"
                           class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2
                                  focus:outline-none focus:ring-2 focus:ring-amber-300">
                </div>
            </div>
            <div class="mt-3">
                <label class="block text-xs font-medium text-gray-600 mb-1">Konsekuensi</label>
                <input type="text" name="konsekuensi" placeholder="misal: Pembinaan, SP 1, dll"
                       class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2
                              focus:outline-none focus:ring-2 focus:ring-amber-300">
            </div>
            <div class="mt-3">
                <button type="submit"
                        class="bg-amber-500 hover:bg-amber-600 text-white text-sm font-medium
                               px-4 py-2 rounded-lg transition-colors">
                    Tambah
                </button>
            </div>
        </form>
    </div>

    {{-- Daftar jenis --}}
    @php
        $grouped = $jenisList->groupBy('sub_kategori');
    @endphp

    @foreach($grouped as $subKat => $items)
        <div class="bg-white rounded-xl border border-gray-200 mb-4">
            @if($subKat)
                <div class="px-5 py-3 border-b border-gray-100 bg-gray-50 rounded-t-xl">
                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide">
                        {{ $subKat }}
                    </h3>
                </div>
            @endif
            <div class="divide-y divide-gray-100">
                @foreach($items as $jenis)
                    <div class="px-5 py-4" id="jenis-{{ $jenis->id }}">
                        {{-- Mode tampil --}}
                        <div class="flex items-start justify-between gap-3 view-mode-{{ $jenis->id }}">
                            <div class="flex items-start gap-3 flex-1">
                                <span class="text-sm font-bold shrink-0 mt-0.5 w-10 text-center
                                             {{ $jenis->poin > 0 ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $jenis->poin > 0 ? '+' : '' }}{{ $jenis->poin }}
                                </span>
                                <div class="flex-1">
                                    <p class="text-sm text-gray-800">{{ $jenis->deskripsi }}</p>
                                    @if($jenis->konsekuensi)
                                        <p class="text-xs text-amber-600 mt-0.5">
                                            {{ $jenis->konsekuensi }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                            <div class="flex gap-2 shrink-0">
                                <button onclick="toggleEdit({{ $jenis->id }})"
                                        class="text-xs text-amber-600 hover:underline">Edit</button>
                                <form action="{{ route('superadmin.master-poin.destroy', $jenis) }}"
                                      method="POST"
                                      onsubmit="return confirm('Hapus jenis ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="text-xs text-red-500 hover:underline">Hapus</button>
                                </form>
                            </div>
                        </div>

                        {{-- Mode edit --}}
                        <div class="hidden edit-mode-{{ $jenis->id }} mt-3">
                            <form action="{{ route('superadmin.master-poin.update', $jenis) }}"
                                  method="POST" class="space-y-3">
                                @csrf @method('PUT')
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                    <div class="sm:col-span-2">
                                        <label class="block text-xs font-medium text-gray-600 mb-1">
                                            Deskripsi
                                        </label>
                                        <input type="text" name="deskripsi"
                                               value="{{ $jenis->deskripsi }}" required
                                               class="w-full text-sm border border-gray-200 rounded-lg
                                                      px-3 py-2 focus:outline-none focus:ring-2
                                                      focus:ring-amber-300">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600 mb-1">
                                            Poin
                                        </label>
                                        <input type="number" name="poin"
                                               value="{{ $jenis->poin }}" required
                                               class="w-full text-sm border border-gray-200 rounded-lg
                                                      px-3 py-2 focus:outline-none focus:ring-2
                                                      focus:ring-amber-300">
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600 mb-1">
                                            Sub Kategori
                                        </label>
                                        <input type="text" name="sub_kategori"
                                               value="{{ $jenis->sub_kategori }}"
                                               class="w-full text-sm border border-gray-200 rounded-lg
                                                      px-3 py-2 focus:outline-none focus:ring-2
                                                      focus:ring-amber-300">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600 mb-1">
                                            Konsekuensi
                                        </label>
                                        <input type="text" name="konsekuensi"
                                               value="{{ $jenis->konsekuensi }}"
                                               class="w-full text-sm border border-gray-200 rounded-lg
                                                      px-3 py-2 focus:outline-none focus:ring-2
                                                      focus:ring-amber-300">
                                    </div>
                                </div>
                                <div class="flex gap-2">
                                    <button type="submit"
                                            class="bg-amber-500 hover:bg-amber-600 text-white text-xs
                                                   font-medium px-3 py-1.5 rounded-lg transition-colors">
                                        Simpan
                                    </button>
                                    <button type="button" onclick="toggleEdit({{ $jenis->id }})"
                                            class="text-xs text-gray-500 hover:underline px-2">
                                        Batal
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach

<script>
    function toggleEdit(id) {
        document.querySelector('.view-mode-' + id).classList.toggle('hidden');
        document.querySelector('.edit-mode-' + id).classList.toggle('hidden');
    }
</script>

</x-layouts.superadmin>