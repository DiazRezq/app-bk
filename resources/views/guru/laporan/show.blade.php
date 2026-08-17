<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Laporan</title>
</head>
<body style="font-family: sans-serif; padding: 40px; max-width: 700px; margin: 0 auto;">

    <h1>Detail Laporan Konseling</h1>

    <table style="width: 100%; border-collapse: collapse; margin-bottom: 24px;">
        <tr>
            <td style="padding: 10px; font-weight: bold; width: 200px; background: #f9fafb; border: 1px solid #e5e7eb;">Nama Siswa</td>
            <td style="padding: 10px; border: 1px solid #e5e7eb;">{{ $laporan->siswa->name }}</td>
        </tr>
        <tr>
            <td style="padding: 10px; font-weight: bold; background: #f9fafb; border: 1px solid #e5e7eb;">NIS</td>
            <td style="padding: 10px; border: 1px solid #e5e7eb;">{{ $laporan->siswa->siswaProfile->nis ?? '-' }}</td>
        </tr>
        <tr>
            <td style="padding: 10px; font-weight: bold; background: #f9fafb; border: 1px solid #e5e7eb;">Kelas</td>
            <td style="padding: 10px; border: 1px solid #e5e7eb;">{{ $laporan->siswa->siswaProfile->kelas ?? '-' }}</td>
        </tr>
        <tr>
            <td style="padding: 10px; font-weight: bold; background: #f9fafb; border: 1px solid #e5e7eb;">Tanggal Konseling</td>
            <td style="padding: 10px; border: 1px solid #e5e7eb;">{{ $laporan->tanggal }}</td>
        </tr>
        <tr>
            <td style="padding: 10px; font-weight: bold; background: #f9fafb; border: 1px solid #e5e7eb;">Guru BK</td>
            <td style="padding: 10px; border: 1px solid #e5e7eb;">{{ $laporan->guru->name }}</td>
        </tr>
        <tr>
            <td style="padding: 10px; font-weight: bold; background: #f9fafb; border: 1px solid #e5e7eb;">Status Perkembangan</td>
            <td style="padding: 10px; border: 1px solid #e5e7eb;">
                @php
                    $label = match($laporan->status_perkembangan) {
                        'baik'            => 'Baik',
                        'cukup'           => 'Cukup',
                        'perlu_perhatian' => 'Perlu Perhatian',
                        default           => '-',
                    };
                @endphp
                {{ $label }}
            </td>
        </tr>
        <tr>
            <td style="padding: 10px; font-weight: bold; background: #f9fafb; border: 1px solid #e5e7eb;">Hasil Konseling</td>
            <td style="padding: 10px; border: 1px solid #e5e7eb;">{{ $laporan->hasil_konseling }}</td>
        </tr>
        <tr>
            <td style="padding: 10px; font-weight: bold; background: #f9fafb; border: 1px solid #e5e7eb;">Rekomendasi</td>
            <td style="padding: 10px; border: 1px solid #e5e7eb;">{{ $laporan->rekomendasi ?? '-' }}</td>
        </tr>
        @if($laporan->booking)
        <tr>
            <td style="padding: 10px; font-weight: bold; background: #f9fafb; border: 1px solid #e5e7eb;">Terkait Booking</td>
            <td style="padding: 10px; border: 1px solid #e5e7eb;">
                {{ $laporan->booking->tanggal }} jam {{ substr($laporan->booking->jam_mulai, 0, 5) }}
                — {{ $laporan->booking->topik }}
            </td>
        </tr>
        @endif
    </table>
        <div style="margin-top: 24px; display: flex; gap: 12px; margin-bottom: 24px;">
    <a href="{{ route('guru.laporan.pdf', $laporan) }}"
       style="background: #ef4444; color: white; padding: 10px 20px;
              border-radius: 6px; text-decoration: none;">
        ⬇ Download PDF
    </a>
</div>
 <a href="{{ route('guru.laporan.index') }}"
       style="color: #3b82f6;">← Kembali ke Daftar Laporan</a>

    
</body>
</html>