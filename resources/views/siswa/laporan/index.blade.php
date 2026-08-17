<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Laporan Saya</title>
</head>
<body style="font-family: sans-serif; padding: 40px;">

    <h1>Riwayat Laporan Konseling</h1>

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f3f4f6;">
                <th style="padding: 10px; text-align: left; border: 1px solid #e5e7eb;">Tanggal</th>
                <th style="padding: 10px; text-align: left; border: 1px solid #e5e7eb;">Guru BK</th>
                <th style="padding: 10px; text-align: left; border: 1px solid #e5e7eb;">Perkembangan</th>
                <th style="padding: 10px; text-align: left; border: 1px solid #e5e7eb;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($laporan as $item)
                @php
                    $warna = match($item->status_perkembangan) {
                        'baik'            => '#d1fae5',
                        'cukup'           => '#fef3c7',
                        'perlu_perhatian' => '#fee2e2',
                        default           => '#f3f4f6',
                    };
                    $label = match($item->status_perkembangan) {
                        'baik'            => 'Baik',
                        'cukup'           => 'Cukup',
                        'perlu_perhatian' => 'Perlu Perhatian',
                        default           => '-',
                    };
                @endphp
                <tr>
                    <td style="padding: 10px; border: 1px solid #e5e7eb;">{{ $item->tanggal }}</td>
                    <td style="padding: 10px; border: 1px solid #e5e7eb;">{{ $item->guru->name }}</td>
                    <td style="padding: 10px; border: 1px solid #e5e7eb;">
                        <span style="background: {{ $warna }}; padding: 4px 10px; border-radius: 12px; font-size: 0.875rem;">
                            {{ $label }}
                        </span>
                    </td>
                    <td style="padding: 10px; border: 1px solid #e5e7eb;">
                        <a href="{{ route('siswa.laporan.show', $item) }}" style="color: #3b82f6;">Lihat</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="padding: 20px; text-align: center; color: #6b7280;">
                        Belum ada laporan konseling.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $laporan->links() }}
    <br>
    <a href="{{ route('siswa.dashboard') }}">← Kembali ke Dashboard</a>

</body>
</html>