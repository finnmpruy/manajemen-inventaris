<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Pengadaan;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengadaanController extends Controller
{
    public function index()
    {
        $userAktif = Auth::user();
        $vendor = Vendor::first();
        $pengadaans = Pengadaan::with(['vendor', 'produk'])->latest()->get();

        return view('vendor.pengadaan.index', compact('userAktif', 'vendor', 'pengadaans'));
    }

    public function update(Request $request, string $id_pengadaan)
    {
        $request->validate([
            'status_po' => 'required|in:Confirmed,Completed',
            'surat_jalan' => 'nullable|string|max:255',
            'faktur' => 'nullable|string|max:255',
        ]);

        $pengadaan = Pengadaan::findOrFail($id_pengadaan);

        if ($pengadaan->status_persetujuan !== 'Approved') {
            return back()->withErrors([
                'status_po' => "PO {$pengadaan->nomor_po} berstatus {$pengadaan->status_persetujuan} dan belum disetujui Supervisor.",
            ]);
        }

        $pengadaan->update([
            'status_po' => $request->status_po,
            'surat_jalan' => $request->filled('surat_jalan') ? $request->surat_jalan : $pengadaan->surat_jalan,
            'faktur' => $request->filled('faktur') ? $request->faktur : $pengadaan->faktur,
        ]);

        return back()->with('success', 'Status PO dan dokumen pengiriman/faktur berhasil diperbarui.');
    }
}
