<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
{
    if (! $request->user()) {
        return redirect()->route('login');
    }

    // Super admin bisa akses semua route kecuali yang khusus siswa
    if ($request->user()->isSuperAdmin() && ! in_array('siswa', $roles)) {
        return $next($request);
    }

    if (! in_array($request->user()->role, $roles)) {
        abort(403, 'Akses ditolak.');
    }

    return $next($request);
}
}