<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Siswa</title>
</head>
<body style="font-family: sans-serif; padding: 40px;">

    <h1>Manajemen Siswa</h1>

    @if(session('success'))
        <div style="background: #d1fae5; padding: 12px; border-radius: 6px; margin-bottom: 16px;">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('guru.siswa.import') }}" method="POST" enctype="multipart/form-data"
          style="margin-bottom: 32px; padding: 20px; border: 1px solid #e5e7eb; border-radius: 8px;">
        @csrf
        <h2>Import Siswa via Excel</h2>
        <p style="color: #6b7280; font-size: 0.875rem;">
            Format kolom Excel: <strong>nis</strong>, <strong>nama</strong>, <strong>kelas</strong>
        </p>

        @if($errors->any())
            <div style="color: red; margin-bottom: 12px;">
                {{ $errors->first() }}
            </div>
        @endif

        <input type="file" name="file" accept=".xlsx,.xls" required
               style="display: block; margin-bottom: 12px;">
        <button type="submit"
                style="background: #3b82f6; color: white; padding: 8px 20px; border: none; border-radius: 6px; cursor: pointer;">
            Upload & Import
        </button>
    </form>

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f3f4f6;">
                <th style="padding: 10px; text-align: left; border: 1px solid #e5e7eb;">No</th>
                <th style="padding: 10px; text-align: left; border: 1px solid #e5e7eb;">NIS</th>
                <th style="padding: 10px; text-align: left; border: 1px solid #e5e7eb;">Nama</th>
                <th style="padding: 10px; text-align: left; border: 1px solid #e5e7eb;">Kelas</th>
            </tr>
        </thead>
        <tbody>
            @forelse($siswas as $siswa)
                <tr>
                    <td style="padding: 10px; border: 1px solid #e5e7eb;">{{ $loop->iteration }}</td>
                    <td style="padding: 10px; border: 1px solid #e5e7eb;">{{ $siswa->siswaProfile->nis ?? '-' }}</td>
                    <td style="padding: 10px; border: 1px solid #e5e7eb;">{{ $siswa->name }}</td>
                    <td style="padding: 10px; border: 1px solid #e5e7eb;">{{ $siswa->siswaProfile->kelas ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="padding: 20px; text-align: center; color: #6b7280;">
                        Belum ada data siswa.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $siswas->links() }}

    <br>
    <a href="{{ route('guru.dashboard') }}">← Kembali ke Dashboard</a>

</body>
</html>