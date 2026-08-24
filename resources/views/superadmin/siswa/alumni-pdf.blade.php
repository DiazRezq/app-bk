<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; color: #1f2937; }
        h1 { font-size: 14px; text-align: center; margin-bottom: 4px; }
        p.sub { text-align: center; color: #6b7280; font-size: 10px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f3f4f6; padding: 8px; text-align: left; border: 1px solid #e5e7eb; font-size: 10px; }
        td { padding: 7px 8px; border: 1px solid #e5e7eb; vertical-align: top; }
        tr:nth-child(even) td { background: #fafafa; }
    </style>
</head>
<body>
    <h1>Data Alumni</h1>
    <p class="sub">
        {{ $tahunLulus ? 'Tahun Lulus: ' . $tahunLulus : 'Semua Angkatan' }}
        · Dicetak {{ date('d F Y') }}
    </p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIS</th>
                <th>Nama</th>
                <th>L/P</th>
                <th>Tgl Lahir</th>
                <th>Alamat</th>
                <th>No. HP</th>
                <th>Nama Ortu</th>
                <th>Kelas Terakhir</th>
                <th>Tahun Lulus</th>
            </tr>
        </thead>
        <tbody>
            @foreach($alumni as $i => $a)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $a->nis }}</td>
                    <td>{{ $a->user->name }}</td>
                    <td>{{ $a->jenis_kelamin }}</td>
                    <td>{{ $a->tanggal_lahir }}</td>
                    <td>{{ $a->alamat }}</td>
                    <td>{{ $a->no_hp }}</td>
                    <td>{{ $a->nama_ortu }}</td>
                    <td>{{ $a->kelas }}</td>
                    <td>{{ $a->tahun_lulus }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>