<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\PasswordResetRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PasswordResetController extends Controller
{
    // Halaman status permintaan reset password
    public function index()
    {
        $request = PasswordResetRequest::where('guru_id', auth()->id())
                                       ->latest()
                                       ->first();

        return view('guru.password-reset.index', compact('request'));
    }

    // Ajukan permintaan reset password
    public function store(Request $request)
    {
        // Cek apakah sudah ada permintaan pending
        $existing = PasswordResetRequest::where('guru_id', auth()->id())
                                        ->where('status', 'pending')
                                        ->first();

        if ($existing) {
            return back()->with('warning', 'Kamu sudah memiliki permintaan reset password yang sedang menunggu persetujuan.');
        }

        PasswordResetRequest::create([
            'guru_id' => auth()->id(),
            'status'  => 'pending',
        ]);

        return back()->with('success', 'Permintaan reset password berhasil diajukan. Tunggu persetujuan Super Admin.');
    }

    // Halaman set password baru (setelah approved)
    public function showSetForm()
    {
        $resetRequest = PasswordResetRequest::where('guru_id', auth()->id())
                                            ->where('status', 'approved')
                                            ->whereNull('password_baru')
                                            ->latest()
                                            ->first();

        abort_if(!$resetRequest, 403, 'Tidak ada permintaan reset password yang disetujui.');

        return view('guru.password-reset.set', compact('resetRequest'));
    }

    // Simpan password baru
    public function setPassword(Request $request)
    {
        $request->validate([
            'password'              => ['required', 'string', 'min:8', 'confirmed'],
            'password_confirmation' => ['required'],
        ]);

        $resetRequest = PasswordResetRequest::where('guru_id', auth()->id())
                                            ->where('status', 'approved')
                                            ->whereNull('password_baru')
                                            ->latest()
                                            ->first();

        abort_if(!$resetRequest, 403);

        // Update password user
        auth()->user()->update([
            'password' => Hash::make($request->password),
        ]);

        // Tandai request sudah selesai
        $resetRequest->update([
            'password_baru' => 'set', // flag bahwa sudah diset
        ]);

        return redirect()->route('guru.dashboard')
                         ->with('success', 'Password berhasil diperbarui.');
    }
}