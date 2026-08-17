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
            <td style="padding: 10px; font-weight: bold; width: 200px; background: #f9fafb; border: 1px solid #e5e7eb;">Tanggal</td>
            <td style="padding: 10px; border: 1px solid #e5e7eb;">{{ $laporan->tanggal }}</td>
        </tr>
        <tr>
            <td style="padding: 10px; font-weight: bold; background: #f9fafb; border: 1px solid #e5e7eb;">Guru BK</td>
            <td style="padding: 10px; border: 1px solid #e5e7eb;">{{ $laporan->guru->name }}</td>
        </tr>
        <tr>
            <td style="padding: 10px; font-weight: bold; background: #f9fafb; border: 1px solid #e5e7eb;">Status Perkembangan</td>
            <td style="padding: 10px; border: 1px solid #e5e7eb;">
                {{ match($laporan->status_perkembangan) {
                    'baik'            => 'Baik',
                    'cukup'           => 'Cukup',
                    'perlu_perhatian' => 'Perlu Perhatian',
                    default           => '-'
                } }}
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
    </table>

    <a href="{{ route('siswa.laporan.index') }}" style="color: #3b82f6;">← Kembali ke Riwayat Laporan</a>

</body>
</html>