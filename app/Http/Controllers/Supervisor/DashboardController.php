<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Pengadaan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userAktif = Auth::user();
        $produks = Produk::all();
        $pengadaans = Pengadaan::with('vendor')->latest()->get();

        // Hitung status stok untuk grafik laporan inventaris
        $stokHabis = $produks->filter(fn($p) => $p->stok <= 0)->count();
        $stokMinimum = $produks->filter(fn($p) => $p->stok > 0 && $p->stok <= $p->stok_minimum)->count();
        $stokAman = $produks->filter(fn($p) => $p->stok > $p->stok_minimum)->count();

        // Hitung status pengadaan untuk grafik laporan approval
        $poPending = $pengadaans->where('status_persetujuan', 'Pending')->count();
        $poApproved = $pengadaans->where('status_persetujuan', 'Approved')->count();
        $poRejected = $pengadaans->where('status_persetujuan', 'Rejected')->count();

        return view('supervisor.dashboard', compact(
            'userAktif',
            'produks',
            'pengadaans',
            'stokHabis',
            'stokMinimum',
            'stokAman',
            'poPending',
            'poApproved',
            'poRejected'
        ));
    }
}
