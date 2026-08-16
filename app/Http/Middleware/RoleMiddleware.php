<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // Kalau belum login, arahkan ke halaman login
        if (! $request->user()) {
            return redirect()->route('login');
        }

        // Kalau role user tidak ada di daftar role yang diizinkan
        if (! in_array($request->user()->role, $roles)) {
            abort(403, 'Akses ditolak.');
        }

        return $next($request);
    }
}