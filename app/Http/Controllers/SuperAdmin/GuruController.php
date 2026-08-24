<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class GuruController extends Controller
{
    public function index()
    {
        $gurus = User::whereIn('role', ['guru', 'super_admin'])
                     ->withCount('kelasAssignments')
                     ->latest()->paginate(15);

        return view('superadmin.guru.index', compact('gurus'));
    }

    public function create()
    {
        return view('superadmin.guru.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'unique:users,username'],
            'email'    => ['nullable', 'email', 'unique:users,email'],
            'role'     => ['required', 'in:guru,super_admin'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        User::create([
            'name'     => $request->name,
            'username' => $request->username,
            'email'    => $request->email,
            'role'     => $request->role,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('superadmin.guru.index')
                         ->with('success', 'Akun berhasil dibuat.');
    }

    public function edit(User $user)
    {
        abort_if($user->role === 'siswa', 403);
        return view('superadmin.guru.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        abort_if($user->role === 'siswa', 403);

        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'unique:users,username,' . $user->id],
            'email'    => ['nullable', 'email', 'unique:users,email,' . $user->id],
            'role'     => ['required', 'in:guru,super_admin'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $data = [
            'name'     => $request->name,
            'username' => $request->username,
            'email'    => $request->email,
            'role'     => $request->role,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return back()->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        abort_if($user->role === 'siswa', 403);
        abort_if($user->id === auth()->id(), 403, 'Tidak bisa hapus akun sendiri.');

        $user->delete();

        return redirect()->route('superadmin.guru.index')
                         ->with('success', 'Akun berhasil dihapus.');
    }
}