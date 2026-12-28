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
        $vendor = $userAktif->id_vendor ? Vendor::find($userAktif->id_vendor) : null;
        $pengadaans = $vendor
            ? Pengadaan::with('vendor')->where('id_vendor', $vendor->id_vendor)->latest()->get()
            : collect();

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
