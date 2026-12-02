<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLoginForm()
    {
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
            $user = Auth::user();

            // Hak akses khusus Admin
            if ($user->role === 'Admin') {
                return redirect()->route('admin.dashboard');
            } elseif ($user->role === 'Vendor') {
                return redirect()->route('vendor.dashboard');
            } elseif ($user->role === 'Supervisor') {
                return redirect()->route('supervisor.dashboard');
            } elseif ($user->role === 'Pelanggan') {
                return redirect()->route('pelanggan.dashboard'); 
            }
            Auth::logout();
            return back()->withErrors([
                'email' => 'Akses ditolak! Akun ini bukan hak akses Admin.',
            ]);
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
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
