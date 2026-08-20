<x-layouts.guru title="Profil Siswa">

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- Kartu profil kiri --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6 flex flex-col items-center text-center">
            @if($user->siswaProfile?->foto)
                <img src="{{ Storage::url($user->siswaProfile->foto) }}"
                     class="w-24 h-24 rounded-full object-cover mb-4 ring-4 ring-violet-100">
            @else
                <div class="w-24 h-24 rounded-full bg-violet-100 flex items-center justify-center
                            text-violet-600 text-3xl font-bold mb-4">
                    {{ substr($user->name, 0, 1) }}
                </div>
            @endif
            <h2 class="text-lg font-bold text-gray-800">{{ $user->name }}</h2>
            <p class="text-sm text-gray-500 mt-1">{{ $user->siswaProfile->nis ?? '-' }}</p>

            @if($user->siswaProfile?->kelas)
                <span class="mt-3 text-xs font-medium bg-violet-50 text-violet-700 px-3 py-1 rounded-full">
                    Kelas {{ $user->siswaProfile->kelas }}
                </span>
            @endif

            @if($user->siswaProfile?->wali_kelas)
                <p class="text-xs text-gray-400 mt-2">
                    Wali Kelas: <span class="font-medium text-gray-600">{{ $user->siswaProfile->wali_kelas }}</span>
                </p>
            @endif
        </div>

        {{-- Detail info kanan --}}
        <div class="lg:col-span-2 space-y-5">

            {{-- Data pribadi --}}
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <h3 class="text-sm font-semibold text-gray-700 mb-4 pb-2 border-b border-gray-100">
                    Data Pribadi
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @php
                        $fields = [
                            'Jenis Kelamin' => $user->siswaProfile?->jenis_kelamin === 'L' ? 'Laki-laki' : ($user->siswaProfile?->jenis_kelamin === 'P' ? 'Perempuan' : '-'),
                            'Tanggal Lahir' => $user->siswaProfile?->tanggal_lahir ?? '-',
                            'No. HP'        => $user->siswaProfile?->no_hp ?? '-',
                            'Alamat'        => $user->siswaProfile?->alamat ?? '-',
                            'Nama Orang Tua'=> $user->siswaProfile?->nama_ortu ?? '-',
                            'No. HP Ortu'   => $user->siswaProfile?->no_hp_ortu ?? '-',
                        ];
                    @endphp
                    @foreach($fields as $label => $value)
                        <div>
                            <div class="text-xs text-gray-400 mb-0.5">{{ $label }}</div>
                            <div class="text-sm font-medium text-gray-700">{{ $value }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Riwayat booking --}}
            @php
                $bookings = \App\Models\Booking::where('siswa_id', $user->id)
                                ->latest()->take(3)->get();
            @endphp
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <div class="flex items-center justify-between mb-4 pb-2 border-b border-gray-100">
                    <h3 class="text-sm font-semibold text-gray-700">Riwayat Booking</h3>
                </div>
                @forelse($bookings as $booking)
                    @php
                        $statusClass = match($booking->status) {
                            'pending'   => 'bg-amber-100 text-amber-700',
                            'approved'  => 'bg-green-100 text-green-700',
                            'rejected'  => 'bg-red-100 text-red-700',
                            'completed' => 'bg-blue-100 text-blue-700',
                            default     => 'bg-gray-100 text-gray-700',
                        };
                    @endphp
                    <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                        <div>
                            <div class="text-sm text-gray-700">{{ $booking->tanggal }} · {{ substr($booking->jam_mulai, 0, 5) }}</div>
                            <div class="text-xs text-gray-400">{{ $booking->topik }}</div>
                        </div>
                        <span class="text-xs font-medium px-2.5 py-1 rounded-full {{ $statusClass }}">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </div>
                @empty
                    <p class="text-sm text-gray-400">Belum ada riwayat booking.</p>
                @endforelse
            </div>

            {{-- Riwayat laporan --}}
            @php
                $laporan = \App\Models\LaporanKonseling::where('siswa_id', $user->id)
                               ->latest()->take(3)->get();
            @endphp
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <h3 class="text-sm font-semibold text-gray-700 mb-4 pb-2 border-b border-gray-100">
                    Riwayat Laporan
                </h3>
                @forelse($laporan as $item)
                    @php
                        $badge = match($item->status_perkembangan) {
                            'baik'            => 'bg-green-100 text-green-700',
                            'cukup'           => 'bg-amber-100 text-amber-700',
                            'perlu_perhatian' => 'bg-red-100 text-red-700',
                            default           => 'bg-gray-100 text-gray-700',
                        };
                        $label = match($item->status_perkembangan) {
                            'baik'            => 'Baik',
                            'cukup'           => 'Cukup',
                            'perlu_perhatian' => 'Perlu Perhatian',
                            default           => '-',
                        };
                    @endphp
                    <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                        <div>
                            <div class="text-sm text-gray-700">{{ $item->tanggal }}</div>
                            <div class="text-xs text-gray-400 truncate max-w-xs">{{ $item->hasil_konseling }}</div>
                        </div>
                        <span class="text-xs font-medium px-2.5 py-1 rounded-full {{ $badge }}">
                            {{ $label }}
                        </span>
                    </div>
                @empty
                    <p class="text-sm text-gray-400">Belum ada laporan.</p>
                @endforelse
            </div>

        </div>
    </div>

    <div class="h-16 lg:h-0"></div>

</x-layouts.guru>