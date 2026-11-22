<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Mengambil data user yang sedang aktif via session
        $userAktif = Auth::user();

        $totalProduk = Produk::count();
        // Cek stok di bawah batas minimum (Reorder Point Alert SRS 1.0)[cite: 1]
        $stokPeringatan = Produk::all()->filter(fn($p) => $p->stok <= $p->stok_minimum);
        $produks = Produk::all();

        return view('admin.dashboard', compact('userAktif', 'totalProduk', 'stokPeringatan', 'produks'));
    }
}
