<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Instrumen & Angket</title>
</head>
<body style="font-family: sans-serif; padding: 40px;">

    <h1>Instrumen & Angket</h1>

    @if(session('success'))
        <div style="background: #d1fae5; padding: 12px; border-radius: 6px; margin-bottom: 16px;">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('guru.instrumen.create') }}"
       style="display: inline-block; background: #3b82f6; color: white; padding: 8px 20px;
              border-radius: 6px; text-decoration: none; margin-bottom: 24px;">
        + Buat Instrumen Baru
    </a>

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f3f4f6;">
                <th style="padding: 10px; text-align: left; border: 1px solid #e5e7eb;">Judul</th>
                <th style="padding: 10px; text-align: left; border: 1px solid #e5e7eb;">Jumlah Soal</th>
                <th style="padding: 10px; text-align: left; border: 1px solid #e5e7eb;">Status</th>
                <th style="padding: 10px; text-align: left; border: 1px solid #e5e7eb;">Dibuat</th>
                <th style="padding: 10px; text-align: left; border: 1px solid #e5e7eb;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($instrumens as $item)
                @php
                    $statusColor = match($item->status) {
                        'draft'     => '#fef3c7',
                        'published' => '#d1fae5',
                        'closed'    => '#fee2e2',
                        default     => '#f3f4f6',
                    };
                @endphp
                <tr>
                    <td style="padding: 10px; border: 1px solid #e5e7eb;">{{ $item->judul }}</td>
                    <td style="padding: 10px; border: 1px solid #e5e7eb;">{{ $item->questions_count }} soal</td>
                    <td style="padding: 10px; border: 1px solid #e5e7eb;">
                        <span style="background: {{ $statusColor }}; padding: 4px 10px;
                                     border-radius: 12px; font-size: 0.875rem;">
                            {{ ucfirst($item->status) }}
                        </span>
                    </td>
                    <td style="padding: 10px; border: 1px solid #e5e7eb;">
                        {{ $item->created_at->format('d/m/Y') }}
                    </td>
                    <td style="padding: 10px; border: 1px solid #e5e7eb;">
                        <a href="{{ route('guru.instrumen.show', $item) }}"
                           style="color: #3b82f6; margin-right: 8px;">Kelola</a>
                        <a href="{{ route('guru.instrumen.rekap', $item) }}"
                           style="color: #6b7280;">Rekap</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="padding: 20px; text-align: center; color: #6b7280;">
                        Belum ada instrumen.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $instrumens->links() }}
    <br>
    <a href="{{ route('guru.dashboard') }}">← Kembali ke Dashboard</a>

</body>
</html>