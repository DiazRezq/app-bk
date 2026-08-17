@php use Illuminate\Support\Facades\Storage; @endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Siswa</title>
</head>
<body style="font-family: sans-serif; padding: 40px;">

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px;">
        <div>
            <h1 style="margin: 0;">Halo, {{ auth()->user()->name }} 👋</h1>
            <p style="color: #6b7280; margin: 4px 0 0 0;">
                NIS: {{ auth()->user()->siswaProfile->nis ?? '-' }} |
                Kelas: {{ auth()->user()->siswaProfile->kelas ?? '-' }}
            </p>
        </div>

        {{-- Badge notifikasi --}}
        @php $jumlahNotif = auth()->user()->unreadNotifications->count(); @endphp
        <div style="position: relative; display: inline-block;">
            <a href="{{ route('siswa.laporan.index') }}"
               style="background: #f3f4f6; padding: 10px 16px; border-radius: 8px;
                      text-decoration: none; color: #1f2937; font-size: 1.25rem;">
                🔔
            </a>
            @if($jumlahNotif > 0)
                <span style="position: absolute; top: -6px; right: -6px;
                             background: #ef4444; color: white; font-size: 0.75rem;
                             width: 20px; height: 20px; border-radius: 50%;
                             display: flex; align-items: center; justify-content: center;
                             font-weight: bold;">
                    {{ $jumlahNotif }}
                </span>
            @endif
        </div>
    </div>

    {{-- Menu utama --}}
    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 32px;"">

        <a href="{{ route('siswa.booking.create') }}"
           style="display: block; background: #eff6ff; border: 1px solid #bfdbfe;
                  padding: 24px; border-radius: 10px; text-decoration: none; color: #1e40af;
                  text-align: center;">
            <div style="font-size: 2rem; margin-bottom: 8px;">📅</div>
            <div style="font-weight: bold;">Ajukan Booking</div>
            <div style="font-size: 0.875rem; color: #6b7280;">Jadwalkan konseling</div>
        </a>

        <a href="{{ route('siswa.booking.index') }}"
           style="display: block; background: #f0fdf4; border: 1px solid #bbf7d0;
                  padding: 24px; border-radius: 10px; text-decoration: none; color: #166534;
                  text-align: center;">
            <div style="font-size: 2rem; margin-bottom: 8px;">📋</div>
            <div style="font-weight: bold;">Riwayat Booking</div>
            <div style="font-size: 0.875rem; color: #6b7280;">Lihat status booking</div>
        </a>

        <a href="{{ route('siswa.laporan.index') }}"
           style="display: block; background: #fdf4ff; border: 1px solid #e9d5ff;
                  padding: 24px; border-radius: 10px; text-decoration: none; color: #6b21a8;
                  text-align: center; position: relative;">
            <div style="font-size: 2rem; margin-bottom: 8px;">📊</div>
            <div style="font-weight: bold;">Perkembangan Saya</div>
            <div style="font-size: 0.875rem; color: #6b7280;">Laporan & psikotest</div>
            @if($jumlahNotif > 0)
                <span style="position: absolute; top: 10px; right: 10px;
                             background: #ef4444; color: white; font-size: 0.75rem;
                             padding: 2px 8px; border-radius: 10px; font-weight: bold;">
                    {{ $jumlahNotif }} baru
                </span>
            @endif
        </a>
        <a href="{{ route('siswa.instrumen.index') }}"
   style="display: block; background: #fff7ed; border: 1px solid #fed7aa;
          padding: 24px; border-radius: 10px; text-decoration: none; color: #9a3412;
          text-align: center;">
    <div style="font-size: 2rem; margin-bottom: 8px;">📝</div>
    <div style="font-weight: bold;">Angket & Instrumen</div>
    <div style="font-size: 0.875rem; color: #6b7280;">Isi angket dari guru BK</div>
</a>

    </div>

    {{-- Info profil --}}
    <div style="background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 10px; padding: 20px;
                display: flex; align-items: center; gap: 20px;">
        @if(auth()->user()->siswaProfile?->foto)
            <img src="{{ Storage::url(auth()->user()->siswaProfile->foto) }}"
                 style="width: 64px; height: 64px; border-radius: 50%; object-fit: cover;">
        @else
            <div style="width: 64px; height: 64px; border-radius: 50%; background: #e5e7eb;
                        display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                👤
            </div>
        @endif
        <div>
            <div style="font-weight: bold;">{{ auth()->user()->name }}</div>
            <div style="font-size: 0.875rem; color: #6b7280;">{{ auth()->user()->siswaProfile->kelas ?? '-' }}</div>
            <a href="{{ route('siswa.profil.edit') }}"
               style="font-size: 0.875rem; color: #3b82f6;">Edit Profil</a>
        </div>
        <div style="margin-left: auto;">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        style="background: #fee2e2; color: #991b1b; border: none;
                               padding: 8px 16px; border-radius: 6px; cursor: pointer;">
                    Logout
                </button>
            </form>
        </div>
    </div>

</body>
</html>