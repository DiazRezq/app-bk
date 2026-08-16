<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class BookingStatusUpdated extends Notification
{
    use Queueable;

    public function __construct(public Booking $booking) {}

    public function via(object $notifiable): array
    {
        return ['database']; // simpan ke tabel notifications
    }

    public function toDatabase(object $notifiable): array
    {
        $status = $this->booking->status === 'approved' ? 'disetujui' : 'ditolak';

        return [
            'booking_id' => $this->booking->id,
            'status'     => $this->booking->status,
            'pesan'      => "Booking kamu pada {$this->booking->tanggal} jam " .
                            substr($this->booking->jam_mulai, 0, 5) .
                            " telah {$status}.",
            'catatan'    => $this->booking->catatan_guru,
        ];
    }
}