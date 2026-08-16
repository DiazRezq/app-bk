<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::where('guru_id', auth()->id())
                           ->with(['siswa', 'siswa.siswaProfile'])
                           ->latest()
                           ->paginate(15);

        return view('guru.booking.index', compact('bookings'));
    }

    public function approve(Booking $booking)
    {
        // Pastikan booking ini milik guru yang login
        abort_if($booking->guru_id !== auth()->id(), 403);

        $booking->update(['status' => 'approved']);

        // Kirim notifikasi ke siswa
        $booking->siswa->notify(new \App\Notifications\BookingStatusUpdated($booking));

        return back()->with('success', 'Booking disetujui.');
    }

    public function reject(Request $request, Booking $booking)
    {
        abort_if($booking->guru_id !== auth()->id(), 403);

        $request->validate([
            'catatan_guru' => ['required', 'string', 'max:500'],
        ]);

        $booking->update([
            'status'       => 'rejected',
            'catatan_guru' => $request->catatan_guru,
        ]);

        // Kirim notifikasi ke siswa
        $booking->siswa->notify(new \App\Notifications\BookingStatusUpdated($booking));

        return back()->with('success', 'Booking ditolak.');
    }
}