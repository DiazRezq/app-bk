<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Perkembangan Saya</title>
</head>
<body style="font-family: sans-serif; padding: 40px;">

    <h1>Riwayat Perkembangan Saya</h1>

    {{-- Notifikasi belum dibaca --}}
    @if(auth()->user()->unreadNotifications->count() > 0)
        <div style="background: #eff6ff; border-left: 4px solid #3b82f6;
                    padding: 12px 16px; border-radius: 6px; margin-bottom: 24px;">
            <strong>{{ auth()->user()->unreadNotifications->count() }} notifikasi baru:</strong>
            @foreach(auth()->user()->unreadNotifications as $notif)
                <p style="margin: 4px 0; font-size: 0.9rem;">
                    {{ $notif->data['pesan'] }}
                    @if(!empty($notif->data['catatan']))
                        <em style="color: #6b7280;">— Catatan: {{ $notif->data['catatan'] }}</em>
                    @endif
                </p>
            @endforeach
            {{-- Tandai semua sudah dibaca --}}
            <form action="{{ route('siswa.notifikasi.baca') }}" method="POST" style="margin-top: 8px;">
                @csrf
                <button type="submit"
                        style="background: none; border: none; color: #3b82f6;
                               cursor: pointer; font-size: 0.875rem; padding: 0;">
                    Tandai semua sudah dibaca ✓
                </button>
            </form>
        </div>
    @endif

    {{-- Laporan Konseling --}}
    <h2 style="font-size: 1.25rem; margin-bottom: 12px;">Laporan Konseling</h2>
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 40px;">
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
                        <span style="background: {{ $warna }}; padding: 4px 10px;
                                     border-radius: 12px; font-size: 0.875rem;">
                            {{ $label }}
                        </span>
                    </td>
                    <td style="padding: 10px; border: 1px solid #e5e7eb;">
                        <a href="{{ route('siswa.laporan.show', $item) }}"
                           style="color: #3b82f6;">Lihat</a>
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

    {{-- Hasil Psikotest --}}
    <h2 style="font-size: 1.25rem; margin-bottom: 12px;">Hasil Psikotest</h2>
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 40px;">
        <thead>
            <tr style="background: #f3f4f6;">
                <th style="padding: 10px; text-align: left; border: 1px solid #e5e7eb;">Nama Tes</th>
                <th style="padding: 10px; text-align: left; border: 1px solid #e5e7eb;">Biro</th>
                <th style="padding: 10px; text-align: left; border: 1px solid #e5e7eb;">Tanggal Tes</th>
                <th style="padding: 10px; text-align: left; border: 1px solid #e5e7eb;">File</th>
                <th style="padding: 10px; text-align: left; border: 1px solid #e5e7eb;">Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($psikotes as $item)
                <tr>
                    <td style="padding: 10px; border: 1px solid #e5e7eb;">{{ $item->nama_tes }}</td>
                    <td style="padding: 10px; border: 1px solid #e5e7eb;">{{ $item->biro_psikotes ?? '-' }}</td>
                    <td style="padding: 10px; border: 1px solid #e5e7eb;">{{ $item->tanggal_tes }}</td>
                    <td style="padding: 10px; border: 1px solid #e5e7eb;">
                        <a href="{{ Storage::url($item->file_hasil) }}" target="_blank"
                           style="color: #3b82f6;">Lihat PDF</a>
                    </td>
                    <td style="padding: 10px; border: 1px solid #e5e7eb;">{{ $item->catatan ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="padding: 20px; text-align: center; color: #6b7280;">
                        Belum ada hasil psikotest.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <a href="{{ route('siswa.dashboard') }}">← Kembali ke Dashboard</a>

</body>
</html>