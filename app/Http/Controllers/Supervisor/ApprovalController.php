<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Models\Pengadaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ApprovalController extends Controller
{
    public function index()
    {
        $userAktif = Auth::user();
        $pengadaans = Pengadaan::with(['vendor', 'produk'])->latest()->get();

        return view('supervisor.approval.index', compact('userAktif', 'pengadaans'));
    }

    public function update(Request $request, string $id_pengadaan)
    {
        $request->validate([
            'status_persetujuan' => 'required|in:Approved,Rejected',
        ]);

        try {
            DB::transaction(function () use ($request, $id_pengadaan) {
                $pengadaan = Pengadaan::lockForUpdate()->findOrFail($id_pengadaan);

                if ($pengadaan->status_persetujuan !== 'Pending') {
                    throw new \RuntimeException("PO {$pengadaan->nomor_po} sudah berstatus {$pengadaan->status_persetujuan} dan tidak dapat diubah lagi.");
                }

                if ($pengadaan->status_penerimaan === 'Diterima' || in_array($pengadaan->status_po, ['Confirmed', 'Completed'], true)) {
                    throw new \RuntimeException("PO {$pengadaan->nomor_po} sudah diproses lebih lanjut dan tidak dapat diubah.");
                }

                $pengadaan->update([
                    'status_persetujuan' => $request->status_persetujuan,
                    'nama_penyetujui' => Auth::user()->name,
                    'status_po' => $request->status_persetujuan === 'Approved' ? 'Sent' : $pengadaan->status_po,
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['status_persetujuan' => $e->getMessage()]);
        }

        return back()->with('success', 'Status persetujuan pengadaan berhasil diperbarui.');
    }
}
