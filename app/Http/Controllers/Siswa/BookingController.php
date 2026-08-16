<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use App\Models\JadwalSetting;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::where('siswa_id', auth()->id())
                           ->with('guru')
                           ->latest()
                           ->paginate(10);

        return view('siswa.booking.index', compact('bookings'));
    }

    public function create()
    {
        // Ambil semua guru yang punya jadwal setting
        $guruList = User::where('role', 'guru')
                        ->whereHas('jadwalSetting')
                        ->get();

        return view('siswa.booking.create', compact('guruList'));
    }

    // Endpoint AJAX — kembalikan slot tersedia untuk guru + tanggal tertentu
    public function getSlots(Request $request)
    {
        $request->validate([
            'guru_id' => ['required', 'exists:users,id'],
            'tanggal' => ['required', 'date', 'after_or_equal:today'],
        ]);

        $guru   = User::findOrFail($request->guru_id);
        $jadwal = $guru->jadwalSetting;

        if (! $jadwal) {
            return response()->json(['slots' => [], 'pesan' => 'Guru ini belum mengatur jadwal.']);
        }

        // Cek apakah tanggal yang dipilih termasuk hari aktif guru
        $hariAktif = is_array($jadwal->hari_aktif)
                        ? $jadwal->hari_aktif
                        : json_decode($jadwal->hari_aktif, true);

        $namaHari = Carbon::parse($request->tanggal)
                          ->locale('id')
                          ->isoFormat('dddd'); // Senin, Selasa, dst

        // Kapitalisasi huruf pertama agar cocok dengan data di database
        $namaHari = ucfirst($namaHari);

        if (! in_array($namaHari, $hariAktif)) {
            return response()->json(['slots' => [], 'pesan' => "Guru tidak aktif pada hari {$namaHari}."]);
        }

        // Generate semua slot dari jam buka ke jam tutup
        $slots       = [];
        $durasi      = $jadwal->durasi_slot_menit;
        $jamMulai    = Carbon::parse($request->tanggal . ' ' . $jadwal->jam_buka);
        $jamTutup    = Carbon::parse($request->tanggal . ' ' . $jadwal->jam_tutup);

        while ($jamMulai->copy()->addMinutes($durasi)->lte($jamTutup)) {
            $slots[] = [
                'jam_mulai'   => $jamMulai->format('H:i'),
                'jam_selesai' => $jamMulai->copy()->addMinutes($durasi)->format('H:i'),
            ];
            $jamMulai->addMinutes($durasi);
        }

        // Ambil slot yang sudah dibooking pada tanggal dan guru ini
        $terpesan = Booking::where('guru_id', $request->guru_id)
                           ->where('tanggal', $request->tanggal)
                           ->whereIn('status', ['pending', 'approved'])
                           ->pluck('jam_mulai')
                           ->map(fn($j) => substr($j, 0, 5)) // format H:i
                           ->toArray();

        // Tandai slot yang tersedia
        $slots = array_map(function ($slot) use ($terpesan) {
            $slot['tersedia'] = ! in_array($slot['jam_mulai'], $terpesan);
            return $slot;
        }, $slots);

        return response()->json(['slots' => $slots, 'pesan' => null]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'guru_id'   => ['required', 'exists:users,id'],
            'tanggal'   => ['required', 'date', 'after_or_equal:today'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'topik'     => ['required', 'string', 'max:500'],
        ]);

        $guru   = User::findOrFail($request->guru_id);
        $jadwal = $guru->jadwalSetting;

        // Hitung jam selesai dari durasi slot guru
        $jamSelesai = Carbon::parse($request->jam_mulai)
                            ->addMinutes($jadwal->durasi_slot_menit)
                            ->format('H:i');

        // Cek ulang di server apakah slot masih tersedia
        $bentrok = Booking::where('guru_id', $request->guru_id)
                          ->where('tanggal', $request->tanggal)
                          ->where('jam_mulai', $request->jam_mulai . ':00')
                          ->whereIn('status', ['pending', 'approved'])
                          ->exists();

        if ($bentrok) {
            return back()->withErrors(['jam_mulai' => 'Slot waktu ini sudah tidak tersedia.'])->withInput();
        }

        Booking::create([
            'siswa_id'   => auth()->id(),
            'guru_id'    => $request->guru_id,
            'tanggal'    => $request->tanggal,
            'jam_mulai'  => $request->jam_mulai,
            'jam_selesai'=> $jamSelesai,
            'topik'      => $request->topik,
            'status'     => 'pending',
        ]);

        return redirect()->route('siswa.booking.index')
                         ->with('success', 'Booking berhasil diajukan. Menunggu persetujuan guru.');
    }
}