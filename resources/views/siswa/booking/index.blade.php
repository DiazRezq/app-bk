<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Booking Saya</title>
</head>
<body style="font-family: sans-serif; padding: 40px;">

    <h1>Daftar Booking Konseling</h1>

    @if(session('success'))
        <div style="background: #d1fae5; padding: 12px; border-radius: 6px; margin-bottom: 16px;">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('siswa.booking.create') }}"
       style="display: inline-block; background: #3b82f6; color: white; padding: 8px 20px;
              border-radius: 6px; text-decoration: none; margin-bottom: 24px;">
        + Ajukan Booking Baru
    </a>

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f3f4f6;">
                <th style="padding: 10px; text-align: left; border: 1px solid #e5e7eb;">Guru BK</th>
                <th style="padding: 10px; text-align: left; border: 1px solid #e5e7eb;">Tanggal</th>
                <th style="padding: 10px; text-align: left; border: 1px solid #e5e7eb;">Jam</th>
                <th style="padding: 10px; text-align: left; border: 1px solid #e5e7eb;">Topik</th>
                <th style="padding: 10px; text-align: left; border: 1px solid #e5e7eb;">Status</th>
                <th style="padding: 10px; text-align: left; border: 1px solid #e5e7eb;">Catatan Guru</th>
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
                    <td style="padding: 10px; border: 1px solid #e5e7eb;">{{ $booking->guru->name }}</td>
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
                        {{ $booking->catatan_guru ?? '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="padding: 20px; text-align: center; color: #6b7280;">
                        Belum ada booking.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $bookings->links() }}

    <br>
    <a href="{{ route('siswa.dashboard') }}">← Kembali ke Dashboard</a>

</body>
</html>