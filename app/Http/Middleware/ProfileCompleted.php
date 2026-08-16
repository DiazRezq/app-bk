<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ProfileCompleted
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Hanya cek untuk siswa
        if ($user && $user->isSiswa()) {
            $profile = $user->siswaProfile;

            // Cek apakah kolom wajib sudah diisi
            $belumLengkap = ! $profile ||
                            empty($profile->kelas) ||
                            empty($profile->jenis_kelamin) ||
                            empty($profile->tanggal_lahir) ||
                            empty($profile->no_hp) ||
                            empty($profile->foto);

            // Kalau belum lengkap dan bukan sedang di halaman profil, redirect
            if ($belumLengkap && ! $request->routeIs('siswa.profil.*')) {
                return redirect()->route('siswa.profil.edit')
                    ->with('warning', 'Lengkapi profil kamu terlebih dahulu sebelum menggunakan fitur lainnya.');
            }
        }

        return $next($request);
    }
}