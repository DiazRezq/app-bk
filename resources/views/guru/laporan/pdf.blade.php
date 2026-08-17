<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #1f2937;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #1f2937;
            padding-bottom: 12px;
            margin-bottom: 24px;
        }
        .header h1 {
            font-size: 16px;
            margin: 0 0 4px 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .header p {
            margin: 0;
            font-size: 11px;
            color: #6b7280;
        }
        .section-title {
            font-size: 13px;
            font-weight: bold;
            background: #f3f4f6;
            padding: 6px 10px;
            margin: 20px 0 10px 0;
            border-left: 3px solid #3b82f6;
        }
        table.info {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        table.info td {
            padding: 7px 10px;
            border: 1px solid #e5e7eb;
            vertical-align: top;
        }
        table.info td:first-child {
            width: 180px;
            font-weight: bold;
            background: #f9fafb;
        }
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 10px;
            font-size: 11px;
            font-weight: bold;
        }
        .badge-baik            { background: #d1fae5; color: #065f46; }
        .badge-cukup           { background: #fef3c7; color: #92400e; }
        .badge-perlu_perhatian { background: #fee2e2; color: #991b1b; }
        .footer {
            margin-top: 40px;
            text-align: right;
            font-size: 11px;
        }
        .footer .ttd {
            margin-top: 60px;
            display: inline-block;
            text-align: center;
            min-width: 150px;
        }
        .footer .ttd .garis {
            border-top: 1px solid #1f2937;
            padding-top: 4px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Laporan Konseling Individual</h1>
        <p>Bimbingan dan Konseling — Dicetak pada {{ date('d F Y') }}</p>
    </div>

    <div class="section-title">Data Siswa</div>
    <table class="info">
        <tr>
            <td>Nama Siswa</td>
            <td>{{ $laporan->siswa->name }}</td>
        </tr>
        <tr>
            <td>NIS</td>
            <td>{{ $laporan->siswa->siswaProfile->nis ?? '-' }}</td>
        </tr>
        <tr>
            <td>Kelas</td>
            <td>{{ $laporan->siswa->siswaProfile->kelas ?? '-' }}</td>
        </tr>
        <tr>
            <td>Jenis Kelamin</td>
            <td>{{ $laporan->siswa->siswaProfile->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
        </tr>
    </table>

    <div class="section-title">Data Konseling</div>
    <table class="info">
        <tr>
            <td>Tanggal Konseling</td>
            <td>{{ \Carbon\Carbon::parse($laporan->tanggal)->locale('id')->isoFormat('D MMMM Y') }}</td>
        </tr>
        <tr>
            <td>Guru BK</td>
            <td>{{ $laporan->guru->name }}</td>
        </tr>
        @if($laporan->booking)
        <tr>
            <td>Topik Booking</td>
            <td>{{ $laporan->booking->topik }}</td>
        </tr>
        @endif
        <tr>
            <td>Status Perkembangan</td>
            <td>
                @php
                    $badgeClass = 'badge-' . $laporan->status_perkembangan;
                    $label = match($laporan->status_perkembangan) {
                        'baik'            => 'Baik',
                        'cukup'           => 'Cukup',
                        'perlu_perhatian' => 'Perlu Perhatian',
                        default           => '-'
                    };
                @endphp
                <span class="badge {{ $badgeClass }}">{{ $label }}</span>
            </td>
        </tr>
    </table>

    <div class="section-title">Hasil Konseling</div>
    <table class="info">
        <tr>
            <td colspan="2" style="font-weight: normal;">{{ $laporan->hasil_konseling }}</td>
        </tr>
    </table>

    <div class="section-title">Rekomendasi</div>
    <table class="info">
        <tr>
            <td colspan="2" style="font-weight: normal;">{{ $laporan->rekomendasi ?? 'Tidak ada rekomendasi khusus.' }}</td>
        </tr>
    </table>

    <div class="footer">
        <div class="ttd">
            <p>Guru Bimbingan dan Konseling</p>
            <div class="garis">{{ $laporan->guru->name }}</div>
        </div>
    </div>

</body>
</html>