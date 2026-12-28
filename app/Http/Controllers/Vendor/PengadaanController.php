<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Pengadaan;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PengadaanController extends Controller
{
    public function index()
    {
        $userAktif = Auth::user();
        $vendor = $userAktif->id_vendor ? Vendor::find($userAktif->id_vendor) : null;
        $pengadaans = $vendor
            ? Pengadaan::with(['vendor', 'produk'])->where('id_vendor', $vendor->id_vendor)->latest()->get()
            : collect();

        return view('vendor.pengadaan.index', compact('userAktif', 'vendor', 'pengadaans'));
    }

    public function update(Request $request, string $id_pengadaan)
    {
        $request->validate([
            'status_po' => 'required|in:Confirmed,Completed',
            'surat_jalan' => 'nullable|string|max:255',
            'faktur' => 'nullable|string|max:255',
        ]);

        $userAktif = Auth::user();
        if (!$userAktif->id_vendor) {
            abort(403, 'Akun vendor ini belum terhubung ke profil vendor mana pun.');
        }

        $pengadaanCheck = Pengadaan::findOrFail($id_pengadaan);
        if ($pengadaanCheck->id_vendor !== $userAktif->id_vendor) {
            abort(403, 'Anda tidak berhak mengubah PO milik vendor lain.');
        }

        try {
            DB::transaction(function () use ($request, $id_pengadaan, $userAktif) {
                $pengadaan = Pengadaan::lockForUpdate()->findOrFail($id_pengadaan);

                if ($pengadaan->id_vendor !== $userAktif->id_vendor) {
                    abort(403, 'Anda tidak berhak mengubah PO milik vendor lain.');
                }

                if ($pengadaan->status_persetujuan !== 'Approved') {
                    throw new \DomainException("PO {$pengadaan->nomor_po} berstatus {$pengadaan->status_persetujuan} dan belum disetujui Supervisor.");
                }

                if ($pengadaan->status_penerimaan === 'Diterima') {
                    throw new \DomainException("PO {$pengadaan->nomor_po} sudah diterima gudang dan tidak dapat diubah lagi.");
                }

                if ($pengadaan->status_po === 'Completed' && $request->status_po === 'Confirmed') {
                    throw new \DomainException("PO {$pengadaan->nomor_po} sudah Completed dan tidak dapat dikembalikan ke Confirmed.");
                }

                $pengadaan->update([
                    'status_po' => $request->status_po,
                    'surat_jalan' => $request->filled('surat_jalan') ? $request->surat_jalan : $pengadaan->surat_jalan,
                    'faktur' => $request->filled('faktur') ? $request->faktur : $pengadaan->faktur,
                ]);
            });
        } catch (\DomainException $e) {
            return back()->withErrors(['status_po' => $e->getMessage()]);
        }

        return back()->with('success', 'Status PO dan dokumen pengiriman/faktur berhasil diperbarui.');
    }
}
