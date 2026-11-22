<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Pengadaan;
use App\Models\Vendor;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userAktif = Auth::user();
        // Contoh pemetaan awal ke vendor utama (bisa dikembangkan relasi user_id -> id_vendor)
        $vendor = Vendor::first();
        $pengadaans = Pengadaan::with('vendor')->latest()->get();

        $totalPo = $pengadaans->count();
        $poMenunggu = $pengadaans->where('status_po', 'Sent')->count();

        return view('vendor.dashboard', compact(
            'userAktif',
            'vendor',
            'pengadaans',
            'totalPo',
            'poMenunggu'
        ));
    }
}
