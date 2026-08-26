@php use Illuminate\Support\Facades\Storage; @endphp
<x-layouts.siswa title="Dashboard">

    @php
        $semesterAktif = date('Y') . '/' . (date('Y')+1) . '-' . (now()->month >= 7 ? '1' : '2');
        $totalPoin     = 100 + auth()->user()->poinSiswa()->where('semester', $semesterAktif)->sum('poin');
        $warnaPoin     = $totalPoin >= 80 ? 'text-green-600' : ($totalPoin >= 60 ? 'text-amber-600' : 'text-red-600');
        $bgPoin        = $totalPoin >= 80 ? 'bg-green-50 border-green-200' : ($totalPoin >= 60 ? 'bg-amber-50 border-amber-200' : 'bg-red-50 border-red-200');
        $bookingPending = auth()->user()->bookingsSebagaiSiswa()->where('status','pending')->count();
        $bookingApproved = auth()->user()->bookingsSebagaiSiswa()->where('status','approved')->count();
        $totalLaporan  = auth()->user()->laporanSebagaiSiswa()->count();
        $unread        = auth()->user()->unreadNotifications->count();
    @endphp

    {{-- Greeting --}}
    <div class="mb-6">
        <h1 class="text-xl font-bold text-gray-800">
            Halo, {{ auth()->user()->name }} 👋
        </h1>
        <p class="text-sm text-gray-500 mt-1">
            {{ auth()->user()->siswaProfile->kelas ?? '-' }} ·
            Wali Kelas: {{ auth()->user()->siswaProfile->wali_kelas ?? '-' }}
        </p>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

        <div class="bg-white rounded-xl border {{ $bgPoin }} p-4">
            <div class="text-2xl font-bold {{ $warnaPoin }}">{{ $totalPoin }}</div>
            <div class="text-xs text-gray-500 mt-1">Poin Karakter</div>
            <div class="mt-2 w-6 h-1 {{ $totalPoin >= 80 ? 'bg-green-400' : ($totalPoin >= 60 ? 'bg-amber-400' : 'bg-red-400') }} rounded"></div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="text-2xl font-bold text-amber-600">{{ $bookingPending }}</div>
            <div class="text-xs text-gray-500 mt-1">Booking Pending</div>
            <div class="mt-2 w-6 h-1 bg-amber-400 rounded"></div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="text-2xl font-bold text-green-600">{{ $bookingApproved }}</div>
            <div class="text-xs text-gray-500 mt-1">Booking Disetujui</div>
            <div class="mt-2 w-6 h-1 bg-green-400 rounded"></div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="text-2xl font-bold text-violet-600">{{ $totalLaporan }}</div>
            <div class="text-xs text-gray-500 mt-1">Laporan Konseling</div>
            <div class="mt-2 w-6 h-1 bg-violet-400 rounded"></div>
        </div>
    </div>

    {{-- Notifikasi --}}
    @if($unread > 0)
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-6">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-sm font-semibold text-blue-800">
                    🔔 {{ $unread }} Notifikasi Baru
                </h3>
                <form action="{{ route('siswa.notifikasi.baca') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-xs text-blue-600 hover:underline">
                        Tandai sudah dibaca
                    </button>
                </form>
            </div>
            @foreach(auth()->user()->unreadNotifications->take(3) as $notif)
                <div class="flex items-start gap-2 mb-2 last:mb-0">
                    <div class="w-1.5 h-1.5 rounded-full bg-blue-500 mt-1.5 shrink-0"></div>
                    <p class="text-sm text-blue-700">{{ $notif->data['pesan'] }}</p>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Menu cepat --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <a href="{{ route('siswa.booking.create') }}"
           class="bg-white rounded-xl border border-gray-200 p-5 hover:shadow-sm
                  transition-all text-center group">
            <div class="w-12 h-12 bg-violet-100 rounded-xl flex items-center justify-center
                        mx-auto mb-3 group-hover:bg-violet-200 transition-colors">
                <svg class="w-6 h-6 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
            </div>
            <div class="text-sm font-semibold text-gray-800">Ajukan Konseling</div>
            <div class="text-xs text-gray-400 mt-1">Booking jadwal BK</div>
        </a>

        <a href="{{ route('siswa.booking.index') }}"
           class="bg-white rounded-xl border border-gray-200 p-5 hover:shadow-sm
                  transition-all text-center group">
            <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center
                        mx-auto mb-3 group-hover:bg-amber-200 transition-colors">
                <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <div class="text-sm font-semibold text-gray-800">Riwayat Booking</div>
            <div class="text-xs text-gray-400 mt-1">Cek status jadwal</div>
        </a>

        <a href="{{ route('siswa.laporan.index') }}"
           class="bg-white rounded-xl border border-gray-200 p-5 hover:shadow-sm
                  transition-all text-center group">
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center
                        mx-auto mb-3 group-hover:bg-green-200 transition-colors">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <div class="text-sm font-semibold text-gray-800">Laporan & Psikotest</div>
            <div class="text-xs text-gray-400 mt-1">Riwayat perkembangan</div>
        </a>

        <a href="{{ route('siswa.poin.index') }}"
           class="bg-white rounded-xl border border-gray-200 p-5 hover:shadow-sm
                  transition-all text-center group">
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center
                        mx-auto mb-3 group-hover:bg-blue-200 transition-colors">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                </svg>
            </div>
            <div class="text-sm font-semibold text-gray-800">Poin Karakter</div>
            <div class="text-xs text-gray-400 mt-1">Lihat poinku</div>
        </a>
    </div>

    {{-- Booking terbaru --}}
    @php
        $bookingTerbaru = auth()->user()->bookingsSebagaiSiswa()
                            ->with('guru')->latest()->take(3)->get();
    @endphp
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-semibold text-gray-700">Booking Terbaru</h3>
            <a href="{{ route('siswa.booking.index') }}"
               class="text-xs text-violet-600 hover:underline">Lihat semua</a>
        </div>
        @forelse($bookingTerbaru as $booking)
            @php
                $sc = match($booking->status) {
                    'pending'   => 'bg-amber-100 text-amber-700',
                    'approved'  => 'bg-green-100 text-green-700',
                    'rejected'  => 'bg-red-100 text-red-700',
                    'completed' => 'bg-blue-100 text-blue-700',
                    default     => 'bg-gray-100 text-gray-600',
                };
            @endphp
            <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-0">
                <div>
                    <div class="text-sm font-medium text-gray-800">{{ $booking->guru->name }}</div>
                    <div class="text-xs text-gray-400">
                        {{ $booking->tanggal }} · {{ substr($booking->jam_mulai, 0, 5) }}
                        · {{ $booking->topik }}
                    </div>
                </div>
                <span class="text-xs font-medium px-2.5 py-1 rounded-full {{ $sc }}">
                    {{ ucfirst($booking->status) }}
                </span>
            </div>
        @empty
            <p class="text-sm text-gray-400 text-center py-4">Belum ada booking.</p>
        @endforelse
    </div>

</x-layouts.siswa>