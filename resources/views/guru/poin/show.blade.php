<x-layouts.guru title="Poin Karakter — {{ $user->name }}">

    {{-- Header siswa --}}
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-4 mb-5">

        {{-- Info siswa --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5 flex items-center gap-4">
            @if($user->siswaProfile?->foto)
                <img src="{{ Storage::url($user->siswaProfile->foto) }}"
                     class="w-12 h-12 rounded-full object-cover">
            @else
                <div class="w-12 h-12 rounded-full bg-violet-100 flex items-center
                            justify-center text-violet-600 font-bold text-lg">
                    {{ substr($user->name, 0, 1) }}
                </div>
            @endif
            <div>
                <div class="font-semibold text-gray-800 text-sm">{{ $user->name }}</div>
                <div class="text-xs text-gray-400">{{ $user->siswaProfile->kelas ?? '-' }} · {{ $user->siswaProfile->nis ?? '-' }}</div>
            </div>
        </div>

        {{-- Total poin --}}
        @php
            $warnaPoin = $totalPoin >= 80 ? 'text-green-600' : ($totalPoin >= 60 ? 'text-amber-600' : 'text-red-600');
            $bgPoin    = $totalPoin >= 80 ? 'bg-green-50 border-green-200' : ($totalPoin >= 60 ? 'bg-amber-50 border-amber-200' : 'bg-red-50 border-red-200');
        @endphp
        <div class="bg-white rounded-xl border border-gray-200 p-5 text-center {{ $bgPoin }}">
            <div class="text-3xl font-bold {{ $warnaPoin }}">{{ $totalPoin }}</div>
            <div class="text-xs text-gray-500 mt-1">Total Poin Karakter</div>
            <div class="text-xs text-gray-400">dari 100 poin awal</div>
        </div>

        {{-- Reward --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5 text-center">
            <div class="text-3xl font-bold text-green-600">+{{ $totalReward }}</div>
            <div class="text-xs text-gray-500 mt-1">Total Reward</div>
        </div>

        {{-- Pelanggaran --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5 text-center">
            <div class="text-3xl font-bold text-red-500">{{ $totalPelanggaran }}</div>
            <div class="text-xs text-gray-500 mt-1">Total Pelanggaran</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- Form input poin --}}
        <div class="bg-white rounded-xl border border-violet-200 p-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-4">Input Pelanggaran / Reward</h3>

            <form action="{{ route('guru.poin.store', $user) }}" method="POST" class="space-y-3">
                @csrf

                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Kategori</label>
                    <select id="filter_kategori" onchange="filterJenis()"
                            class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2
                                   focus:outline-none focus:ring-2 focus:ring-violet-300">
                        <option value="">— Pilih Kategori —</option>
                        <option value="pelanggaran_ringan">Pelanggaran Ringan</option>
                        <option value="pelanggaran_sedang">Pelanggaran Sedang</option>
                        <option value="pelanggaran_berat">Pelanggaran Berat</option>
                        <option value="pelanggaran_sangat_berat">Pelanggaran Sangat Berat</option>
                        <option value="reward">Reward</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Jenis</label>
                    <select name="jenis_pelanggaran_id" id="select_jenis" required
                            onchange="tampilkanDetail()"
                            class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2
                                   focus:outline-none focus:ring-2 focus:ring-violet-300">
                        <option value="">— Pilih jenis —</option>
                        @foreach($jenisList as $kategori => $items)
                            <optgroup label="{{ $items->first()->label_kategori }}"
                                      data-kategori="{{ $kategori }}">
                                @foreach($items as $jenis)
                                    <option value="{{ $jenis->id }}"
                                            data-poin="{{ $jenis->poin }}"
                                            data-konsekuensi="{{ $jenis->konsekuensi }}"
                                            data-kategori="{{ $kategori }}"
                                            data-sub="{{ $jenis->sub_kategori }}">
                                        {{ $jenis->sub_kategori ? "[{$jenis->sub_kategori}] " : "" }}{{ Str::limit($jenis->deskripsi, 60) }} ({{ $jenis->poin > 0 ? '+' : '' }}{{ $jenis->poin }})
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </div>

                {{-- Preview poin --}}
                <div id="preview_poin" class="hidden rounded-lg p-3 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Poin:</span>
                        <span id="preview_nilai" class="font-bold text-lg"></span>
                    </div>
                    <div id="preview_konsekuensi" class="text-xs text-gray-400 mt-1"></div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Tanggal Kejadian</label>
                    <input type="date" name="tanggal" required
                           value="{{ date('Y-m-d') }}"
                           class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2
                                  focus:outline-none focus:ring-2 focus:ring-violet-300">
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Semester</label>
                    <input type="text" name="semester" value="{{ $semester }}" required
                           class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2
                                  focus:outline-none focus:ring-2 focus:ring-violet-300">
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">
                        Keterangan Tambahan
                    </label>
                    <textarea name="keterangan" rows="2"
                              placeholder="Deskripsi singkat kejadian (opsional)"
                              class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2
                                     focus:outline-none focus:ring-2 focus:ring-violet-300"></textarea>
                </div>

                <button type="submit"
                        class="w-full bg-violet-600 hover:bg-violet-700 text-white text-sm
                               font-medium py-2.5 rounded-lg transition-colors">
                    Catat Poin
                </button>
            </form>
        </div>

        {{-- Riwayat poin --}}
        <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200">
            <div class="px-5 py-4 border-b border-gray-100">
                <h3 class="text-sm font-semibold text-gray-700">
                    Riwayat — Semester {{ $semester }}
                </h3>
            </div>
            <div class="divide-y divide-gray-100 max-h-[600px] overflow-y-auto">
                @forelse($riwayat as $entri)
                    <div class="px-5 py-4 hover:bg-gray-50 transition-colors">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-start gap-3 flex-1">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center
                                            shrink-0 mt-0.5
                                            {{ $entri->poin > 0 ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }}">
                                    <span class="text-xs font-bold">
                                        {{ $entri->poin > 0 ? '+' : '' }}{{ $entri->poin }}
                                    </span>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm text-gray-800">{{ $entri->jenis->deskripsi }}</p>
                                    @if($entri->keterangan)
                                        <p class="text-xs text-gray-400 mt-0.5">
                                            {{ $entri->keterangan }}
                                        </p>
                                    @endif
                                    <div class="flex items-center gap-3 mt-1">
                                        <span class="text-xs text-gray-400">
                                            {{ $entri->tanggal->format('d/m/Y') }}
                                        </span>
                                        <span class="text-xs text-gray-400">·</span>
                                        <span class="text-xs text-gray-400">
                                            {{ $entri->guru->name }}
                                        </span>
                                        @if($entri->jenis->konsekuensi)
                                            <span class="text-xs bg-orange-50 text-orange-600
                                                         px-2 py-0.5 rounded-full">
                                                {{ $entri->jenis->konsekuensi }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @if($entri->guru_id === auth()->id())
                                <form action="{{ route('guru.poin.destroy', $entri) }}"
                                      method="POST">
                                    @csrf @method('DELETE')
                                    <button type="button"
                                            onclick="confirmDeletePoin(this)"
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
                    <div class="px-5 py-10 text-center text-sm text-gray-400">
                        Belum ada catatan poin di semester ini.
                    </div>
                @endforelse
            </div>
            <div class="px-5 py-3 border-t border-gray-100">
                <a href="{{ route('guru.poin.index') }}"
                   class="text-sm text-violet-600 hover:underline">← Kembali ke Rekap</a>
            </div>
        </div>
    </div>

    <div class="h-16 lg:h-0"></div>

<script>
    // Filter dropdown jenis berdasarkan kategori
    function filterJenis() {
        const kategori = document.getElementById('filter_kategori').value;
        const select   = document.getElementById('select_jenis');
        const groups   = select.querySelectorAll('optgroup');

        groups.forEach(group => {
            const match = !kategori || group.dataset.kategori === kategori;
            group.style.display = match ? '' : 'none';
        });

        select.value = '';
        document.getElementById('preview_poin').classList.add('hidden');
    }

    // Tampilkan preview poin setelah pilih jenis
    function tampilkanDetail() {
        const select  = document.getElementById('select_jenis');
        const opt     = select.options[select.selectedIndex];
        const preview = document.getElementById('preview_poin');

        if (!select.value) {
            preview.classList.add('hidden');
            return;
        }

        const poin        = parseInt(opt.dataset.poin);
        const konsekuensi = opt.dataset.konsekuensi;
        const isReward    = poin > 0;

        preview.className = `rounded-lg p-3 text-sm ${isReward ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200'}`;

        document.getElementById('preview_nilai').textContent = (isReward ? '+' : '') + poin;
        document.getElementById('preview_nilai').className   = `font-bold text-lg ${isReward ? 'text-green-600' : 'text-red-600'}`;

        const konEl = document.getElementById('preview_konsekuensi');
        konEl.textContent = konsekuensi ? 'Konsekuensi: ' + konsekuensi : '';
    }

    // Konfirmasi hapus poin dengan SweetAlert
    function confirmDeletePoin(btn) {
        Swal.fire({
            title: 'Hapus catatan poin ini?',
            text: 'Tindakan ini tidak bisa dibatalkan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
        }).then((result) => {
            if (result.isConfirmed) {
                btn.closest('form').submit();
            }
        });
    }
</script>

</x-layouts.guru>