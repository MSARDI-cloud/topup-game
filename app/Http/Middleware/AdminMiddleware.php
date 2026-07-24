<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah user sudah login dan apakah nilai is_admin bernilai true (1)
       if (auth()->check() && auth()->user()->role === 'admin') {
        return $next($request);
    }

        // Jika bukan admin, batalkan akses dengan error 403 Forbidden
        abort(403, 'Akses ditolak! Halaman ini hanya untuk Admin.');
    }
}