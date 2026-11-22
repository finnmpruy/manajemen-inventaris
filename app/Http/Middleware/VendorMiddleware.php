<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class VendorMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->role === 'Vendor') {
            return $next($request);
        }

        Auth::logout();
        return redirect()->route('login')->withErrors([
            'email' => 'Akses ditolak! Halaman ini khusus untuk Vendor / Supplier.'
        ]);
    }
}
