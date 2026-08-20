<x-layouts.guru title="Kelola Booking">

    <div class="bg-white rounded-xl border border-gray-200">
        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="text-sm font-semibold text-gray-700">Daftar Booking Masuk</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wide">
                        <th class="px-5 py-3 text-left">Siswa</th>
                        <th class="px-5 py-3 text-left">Tanggal & Jam</th>
                        <th class="px-5 py-3 text-left">Topik</th>
                        <th class="px-5 py-3 text-left">Status</th>
                        <th class="px-5 py-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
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
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    @if($booking->siswa->siswaProfile?->foto)
                                        <img src="{{ Storage::url($booking->siswa->siswaProfile->foto) }}"
                                             class="w-8 h-8 rounded-full object-cover">
                                    @else
                                        <div class="w-8 h-8 rounded-full bg-violet-100 flex items-center
                                                    justify-center text-violet-600 text-xs font-bold">
                                            {{ substr($booking->siswa->name, 0, 1) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="text-sm font-medium text-gray-800">{{ $booking->siswa->name }}</div>
                                        <div class="text-xs text-gray-400">{{ $booking->siswa->siswaProfile->kelas ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3">
                                <div class="text-sm text-gray-800">{{ $booking->tanggal }}</div>
                                <div class="text-xs text-gray-400">
                                    {{ substr($booking->jam_mulai, 0, 5) }} - {{ substr($booking->jam_selesai, 0, 5) }}
                                </div>
                            </td>
                            <td class="px-5 py-3 text-sm text-gray-600 max-w-xs truncate">
                                {{ $booking->topik }}
                            </td>
                            <td class="px-5 py-3">
                                <span class="text-xs font-medium px-2.5 py-1 rounded-full {{ $statusClass }}">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </td>
                            <td class="px-5 py-3">
                                @if($booking->status === 'pending')
                                    <div class="flex flex-col gap-2">
                                        <form action="{{ route('guru.booking.approve', $booking) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button type="submit"
                                                    class="w-full bg-green-50 hover:bg-green-100 text-green-700
                                                           text-xs font-medium px-3 py-1.5 rounded-lg transition-colors">
                                                ✓ Setujui
                                            </button>
                                        </form>
                                        <button onclick="toggleReject({{ $booking->id }})"
                                                class="w-full bg-red-50 hover:bg-red-100 text-red-600
                                                       text-xs font-medium px-3 py-1.5 rounded-lg transition-colors">
                                            ✕ Tolak
                                        </button>
                                        <div id="reject-{{ $booking->id }}" class="hidden mt-1">
                                            <form action="{{ route('guru.booking.reject', $booking) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <textarea name="catatan_guru" rows="2" required
                                                          placeholder="Alasan penolakan..."
                                                          class="w-full text-xs border border-red-200 rounded-lg p-2
                                                                 mb-2 focus:outline-none focus:ring-1 focus:ring-red-300"></textarea>
                                                <button type="submit"
                                                        class="w-full bg-red-500 hover:bg-red-600 text-white
                                                               text-xs font-medium px-3 py-1.5 rounded-lg transition-colors">
                                                    Konfirmasi Tolak
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-xs text-gray-400">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-sm text-gray-400">
                                Belum ada booking masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4">{{ $bookings->links() }}</div>
    </div>

    <div class="h-16 lg:h-0"></div>

<script>
    function toggleReject(id) {
        const el = document.getElementById('reject-' + id);
        el.classList.toggle('hidden');
    }
</script>

</x-layouts.guru>