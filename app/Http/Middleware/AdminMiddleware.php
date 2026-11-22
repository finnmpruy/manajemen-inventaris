<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah user sudah login DAN memiliki role 'Admin'
        if (Auth::check() && Auth::user()->role === 'Admin') {
            return $next($request);
        }

        // Jika bukan admin atau belum login, tendang kembali ke halaman login
        Auth::logout();
        return redirect()->route('login')->withErrors([
            'email' => 'Akses ditolak! Halaman ini khusus untuk Admin / Logistik.'
        ]);
    }
}
