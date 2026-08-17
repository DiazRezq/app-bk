<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;

class NotifikasiController extends Controller
{
    public function tandaiBaca()
    {
        auth()->user()->unreadNotifications->markAsRead();

        return back()->with('success', 'Semua notifikasi sudah ditandai dibaca.');
    }
}