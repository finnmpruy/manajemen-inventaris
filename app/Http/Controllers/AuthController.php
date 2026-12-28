<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLoginForm()
    {
        if (Auth::check()) {
            $redirect = $this->redirectByRole(Auth::user());
            if ($redirect) {
                return $redirect;
            }
        }

        return view('auth.login');
    }

    // Memproses data login dan session
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $redirect = $this->redirectByRole(Auth::user());

            if ($redirect) {
                return $redirect;
            }

            Auth::logout();
            return back()->withErrors([
                'email' => 'Akses ditolak! Role akun ini tidak dikenali.',
            ]);
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    private function redirectByRole($user)
    {
        return match ($user->role) {
            'Admin' => redirect()->route('admin.dashboard'),
            'Vendor' => redirect()->route('vendor.dashboard'),
            'Supervisor' => redirect()->route('supervisor.dashboard'),
            'Pelanggan' => redirect()->route('pelanggan.dashboard'),
            default => null,
        };
    }

    // Proses logout (menghapus session)
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
