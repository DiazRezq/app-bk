<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Psikotest</title>
</head>
<body style="font-family: sans-serif; padding: 40px;">

    <h1>Data Hasil Psikotest</h1>

    @if(session('success'))
        <div style="background: #d1fae5; padding: 12px; border-radius: 6px; margin-bottom: 16px;">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('guru.psikotes.create') }}"
       style="display: inline-block; background: #3b82f6; color: white; padding: 8px 20px;
              border-radius: 6px; text-decoration: none; margin-bottom: 24px;">
        + Upload Hasil Psikotest
    </a>

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f3f4f6;">
                <th style="padding: 10px; text-align: left; border: 1px solid #e5e7eb;">Siswa</th>
                <th style="padding: 10px; text-align: left; border: 1px solid #e5e7eb;">Nama Tes</th>
                <th style="padding: 10px; text-align: left; border: 1px solid #e5e7eb;">Biro</th>
                <th style="padding: 10px; text-align: left; border: 1px solid #e5e7eb;">Tanggal Tes</th>
                <th style="padding: 10px; text-align: left; border: 1px solid #e5e7eb;">File</th>
                <th style="padding: 10px; text-align: left; border: 1px solid #e5e7eb;">Diupload oleh</th>
            </tr>
        </thead>
        <tbody>
            @forelse($psikotes as $item)
                <tr>
                    <td style="padding: 10px; border: 1px solid #e5e7eb;">{{ $item->siswa->name }}</td>
                    <td style="padding: 10px; border: 1px solid #e5e7eb;">{{ $item->nama_tes }}</td>
                    <td style="padding: 10px; border: 1px solid #e5e7eb;">{{ $item->biro_psikotes ?? '-' }}</td>
                    <td style="padding: 10px; border: 1px solid #e5e7eb;">{{ $item->tanggal_tes }}</td>
                    <td style="padding: 10px; border: 1px solid #e5e7eb;">
                        <a href="{{ Storage::url($item->file_hasil) }}" target="_blank"
                           style="color: #3b82f6;">Lihat PDF</a>
                    </td>
                    <td style="padding: 10px; border: 1px solid #e5e7eb;">{{ $item->uploader->name }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="padding: 20px; text-align: center; color: #6b7280;">
                        Belum ada data psikotest.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $psikotes->links() }}
    <br>
    <a href="{{ route('guru.dashboard') }}">← Kembali ke Dashboard</a>

</body>
</html>