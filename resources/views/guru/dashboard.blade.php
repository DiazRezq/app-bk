<x-layouts.guru title="Dashboard">

    {{-- Stats cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

        @php
            $totalSiswa   = \App\Models\User::where('role','siswa')->count();
            $bookingPending = \App\Models\Booking::where('guru_id', auth()->id())->where('status','pending')->count();
            $totalLaporan = \App\Models\LaporanKonseling::where('guru_id', auth()->id())->count();
            $totalInstrumen = \App\Models\Instrument::where('guru_id', auth()->id())->where('status','published')->count();
        @endphp

        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="text-2xl font-bold text-gray-800">{{ $totalSiswa }}</div>
            <div class="text-sm text-gray-500 mt-1">Total Siswa</div>
            <div class="mt-3 w-8 h-1 bg-violet-400 rounded"></div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="flex items-center justify-between">
                <div class="text-2xl font-bold text-gray-800">{{ $bookingPending }}</div>
                @if($bookingPending > 0)
                    <span class="bg-amber-100 text-amber-700 text-xs font-semibold px-2 py-1 rounded-full">
                        Pending
                    </span>
                @endif
            </div>
            <div class="text-sm text-gray-500 mt-1">Booking Menunggu</div>
            <div class="mt-3 w-8 h-1 bg-amber-400 rounded"></div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="text-2xl font-bold text-gray-800">{{ $totalLaporan }}</div>
            <div class="text-sm text-gray-500 mt-1">Laporan Ditulis</div>
            <div class="mt-3 w-8 h-1 bg-green-400 rounded"></div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="text-2xl font-bold text-gray-800">{{ $totalInstrumen }}</div>
            <div class="text-sm text-gray-500 mt-1">Instrumen Aktif</div>
            <div class="mt-3 w-8 h-1 bg-blue-400 rounded"></div>
        </div>

    </div>

    {{-- Quick actions --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5 mb-6">
        <h2 class="text-sm font-semibold text-gray-700 mb-4">Aksi Cepat</h2>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            <a href="{{ route('guru.booking.index') }}"
               class="flex flex-col items-center gap-2 p-4 bg-violet-50 hover:bg-violet-100
                      rounded-xl transition-colors text-center">
                <svg class="w-6 h-6 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span class="text-xs font-medium text-violet-700">Kelola Booking</span>
            </a>
            <a href="{{ route('guru.laporan.create') }}"
               class="flex flex-col items-center gap-2 p-4 bg-green-50 hover:bg-green-100
                      rounded-xl transition-colors text-center">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span class="text-xs font-medium text-green-700">Tulis Laporan</span>
            </a>
            <a href="{{ route('guru.psikotes.create') }}"
               class="flex flex-col items-center gap-2 p-4 bg-blue-50 hover:bg-blue-100
                      rounded-xl transition-colors text-center">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                </svg>
                <span class="text-xs font-medium text-blue-700">Upload Psikotest</span>
            </a>
            <a href="{{ route('guru.siswa.index') }}"
               class="flex flex-col items-center gap-2 p-4 bg-amber-50 hover:bg-amber-100
                      rounded-xl transition-colors text-center">
                <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                <span class="text-xs font-medium text-amber-700">Import Siswa</span>
            </a>
        </div>
    </div>

    {{-- Booking terbaru --}}
    @php
        $bookingTerbaru = \App\Models\Booking::where('guru_id', auth()->id())
                            ->with(['siswa.siswaProfile'])
                            ->latest()->take(5)->get();
    @endphp

    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-semibold text-gray-700">Booking Terbaru</h2>
            <a href="{{ route('guru.booking.index') }}"
               class="text-xs text-violet-600 hover:underline">Lihat semua</a>
        </div>

        @forelse($bookingTerbaru as $booking)
            @php
                $statusClass = match($booking->status) {
                    'pending'   => 'bg-amber-100 text-amber-700',
                    'approved'  => 'bg-green-100 text-green-700',
                    'rejected'  => 'bg-red-100 text-red-700',
                    'completed' => 'bg-blue-100 text-blue-700',
                    default     => 'bg-gray-100 text-gray-700',
                };
            @endphp
            <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-0">
                <div class="flex items-center gap-3">
                    @if($booking->siswa->siswaProfile?->foto)
                        <img src="{{ Storage::url($booking->siswa->siswaProfile->foto) }}"
                             class="w-8 h-8 rounded-full object-cover">
                    @else
                        <div class="w-8 h-8 rounded-full bg-violet-100 flex items-center justify-center
                                    text-violet-600 text-xs font-bold">
                            {{ substr($booking->siswa->name, 0, 1) }}
                        </div>
                    @endif
                    <div>
                        <div class="text-sm font-medium text-gray-800">{{ $booking->siswa->name }}</div>
                        <div class="text-xs text-gray-400">
                            {{ $booking->tanggal }} · {{ substr($booking->jam_mulai, 0, 5) }}
                        </div>
                    </div>
                </div>
                <span class="text-xs font-medium px-2.5 py-1 rounded-full {{ $statusClass }}">
                    {{ ucfirst($booking->status) }}
                </span>
            </div>
        @empty
            <p class="text-sm text-gray-400 text-center py-6">Belum ada booking.</p>
        @endforelse
    </div>

    {{-- Extra padding for mobile bottom nav --}}
    <div class="h-16 lg:h-0"></div>

</x-layouts.guru>