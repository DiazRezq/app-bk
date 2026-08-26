<x-layouts.siswa title="Riwayat Booking">

    <div class="flex justify-between items-center mb-5">
        <div></div>
        <a href="{{ route('siswa.booking.create') }}"
           class="bg-violet-600 hover:bg-violet-700 text-white text-sm font-medium
                  px-4 py-2 rounded-lg transition-colors">
            + Ajukan Booking Baru
        </a>
    </div>

    <div class="bg-white rounded-xl border border-gray-200">
        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="text-sm font-semibold text-gray-700">Riwayat Booking Konseling</h2>
        </div>
        <div class="divide-y divide-gray-100">
            @forelse($bookings as $booking)
                @php
                    $sc = match($booking->status) {
                        'pending'   => 'bg-amber-100 text-amber-700',
                        'approved'  => 'bg-green-100 text-green-700',
                        'rejected'  => 'bg-red-100 text-red-700',
                        'completed' => 'bg-blue-100 text-blue-700',
                        default     => 'bg-gray-100 text-gray-600',
                    };
                @endphp
                <div class="px-5 py-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="text-sm font-semibold text-gray-800">
                                {{ $booking->guru->name }}
                            </div>
                            <div class="text-xs text-gray-500 mt-1">
                                📅 {{ $booking->tanggal }} ·
                                🕐 {{ substr($booking->jam_mulai, 0, 5) }} - {{ substr($booking->jam_selesai, 0, 5) }}
                            </div>
                            <div class="text-xs text-gray-600 mt-1">
                                {{ $booking->topik }}
                            </div>
                            @if($booking->catatan_guru)
                                <div class="mt-2 text-xs bg-red-50 text-red-600 px-3 py-2 rounded-lg">
                                    <strong>Catatan guru:</strong> {{ $booking->catatan_guru }}
                                </div>
                            @endif
                        </div>
                        <span class="text-xs font-medium px-2.5 py-1 rounded-full shrink-0 {{ $sc }}">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </div>
                </div>
            @empty
                <div class="px-5 py-10 text-center">
                    <div class="text-4xl mb-3">📅</div>
                    <p class="text-sm text-gray-500">Belum ada riwayat booking.</p>
                    <a href="{{ route('siswa.booking.create') }}"
                       class="text-violet-600 text-sm hover:underline mt-2 inline-block">
                        Ajukan konseling pertamamu
                    </a>
                </div>
            @endforelse
        </div>
        <div class="px-5 py-4">{{ $bookings->links() }}</div>
    </div>

</x-layouts.siswa>