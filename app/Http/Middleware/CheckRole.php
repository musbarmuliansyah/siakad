<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    // POIN 1 (CONFIDENTIALITY): Mencegah akses ilegal lintas role
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        if (!in_array(Auth::user()->role, $roles)) {
            // Tolak akses dengan kode 403 Forbidden
            abort(403, 'AKSES DITOLAK: Anda tidak memiliki otorisasi untuk membuka halaman ini.');
        }

        return $next($request);
    }
}