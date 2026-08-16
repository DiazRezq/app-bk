<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Booking</title>
</head>
<body style="font-family: sans-serif; padding: 40px;">

    <h1>Kelola Booking Konseling</h1>

    @if(session('success'))
        <div style="background: #d1fae5; padding: 12px; border-radius: 6px; margin-bottom: 16px;">
            {{ session('success') }}
        </div>
    @endif

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f3f4f6;">
                <th style="padding: 10px; text-align: left; border: 1px solid #e5e7eb;">Siswa</th>
                <th style="padding: 10px; text-align: left; border: 1px solid #e5e7eb;">Kelas</th>
                <th style="padding: 10px; text-align: left; border: 1px solid #e5e7eb;">Tanggal</th>
                <th style="padding: 10px; text-align: left; border: 1px solid #e5e7eb;">Jam</th>
                <th style="padding: 10px; text-align: left; border: 1px solid #e5e7eb;">Topik</th>
                <th style="padding: 10px; text-align: left; border: 1px solid #e5e7eb;">Status</th>
                <th style="padding: 10px; text-align: left; border: 1px solid #e5e7eb;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bookings as $booking)
                @php
                    $statusColor = match($booking->status) {
                        'pending'   => '#fef3c7',
                        'approved'  => '#d1fae5',
                        'rejected'  => '#fee2e2',
                        'completed' => '#e0e7ff',
                        default     => '#f3f4f6',
                    };
                @endphp
                <tr>
                    <td style="padding: 10px; border: 1px solid #e5e7eb;">
                        @if($booking->siswa->siswaProfile?->foto)
                            <img src="{{ Storage::url($booking->siswa->siswaProfile->foto) }}"
                                 style="width:36px; height:36px; border-radius:50%; object-fit:cover; vertical-align:middle; margin-right:8px;">
                        @endif
                        {{ $booking->siswa->name }}
                    </td>
                    <td style="padding: 10px; border: 1px solid #e5e7eb;">
                        {{ $booking->siswa->siswaProfile->kelas ?? '-' }}
                    </td>
                    <td style="padding: 10px; border: 1px solid #e5e7eb;">{{ $booking->tanggal }}</td>
                    <td style="padding: 10px; border: 1px solid #e5e7eb;">
                        {{ substr($booking->jam_mulai, 0, 5) }} - {{ substr($booking->jam_selesai, 0, 5) }}
                    </td>
                    <td style="padding: 10px; border: 1px solid #e5e7eb;">{{ $booking->topik }}</td>
                    <td style="padding: 10px; border: 1px solid #e5e7eb;">
                        <span style="background: {{ $statusColor }}; padding: 4px 10px; border-radius: 12px; font-size: 0.875rem;">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </td>
                    <td style="padding: 10px; border: 1px solid #e5e7eb;">
                        @if($booking->status === 'pending')
                            {{-- Tombol Setujui --}}
                            <form action="{{ route('guru.booking.approve', $booking) }}"
                                  method="POST" style="display:inline;">
                                @csrf @method('PATCH')
                                <button type="submit"
                                        style="background:#10b981; color:white; padding:6px 12px;
                                               border:none; border-radius:4px; cursor:pointer; margin-right:4px;">
                                    Setujui
                                </button>
                            </form>

                            {{-- Tombol Tolak dengan modal sederhana --}}
                            <button onclick="toggleReject({{ $booking->id }})"
                                    style="background:#ef4444; color:white; padding:6px 12px;
                                           border:none; border-radius:4px; cursor:pointer;">
                                Tolak
                            </button>

                            {{-- Form penolakan --}}
                            <div id="reject-{{ $booking->id }}"
                                 style="display:none; margin-top:8px; padding:12px;
                                        background:#fef2f2; border-radius:6px;">
                                <form action="{{ route('guru.booking.reject', $booking) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <textarea name="catatan_guru" rows="2" required
                                              placeholder="Tuliskan alasan penolakan..."
                                              style="width:100%; padding:6px; border:1px solid #fca5a5;
                                                     border-radius:4px; margin-bottom:8px;"></textarea>
                                    <button type="submit"
                                            style="background:#ef4444; color:white; padding:6px 12px;
                                                   border:none; border-radius:4px; cursor:pointer;">
                                        Konfirmasi Tolak
                                    </button>
                                </form>
                            </div>
                        @else
                            <span style="color:#9ca3af; font-size:0.875rem;">—</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="padding: 20px; text-align: center; color: #6b7280;">
                        Belum ada booking masuk.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $bookings->links() }}

    <br>
    <a href="{{ route('guru.dashboard') }}">← Kembali ke Dashboard</a>

<script>
    function toggleReject(id) {
        const el = document.getElementById('reject-' + id);
        el.style.display = el.style.display === 'none' ? 'block' : 'none';
    }
</script>

</body>
</html>