<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\PasswordResetRequest;

class PasswordResetController extends Controller
{
    public function index()
    {
        $requests = PasswordResetRequest::with('guru')
                                        ->latest()
                                        ->paginate(15);

        return view('superadmin.password-reset.index', compact('requests'));
    }

    public function approve(PasswordResetRequest $request)
    {
        $request->update([
            'status'      => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return back()->with('success', "Permintaan reset password {$request->guru->name} disetujui.");
    }

    public function reject(PasswordResetRequest $request)
    {
        $request->update([
            'status'      => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return back()->with('success', "Permintaan reset password {$request->guru->name} ditolak.");
    }
}