<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Models\Pengadaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApprovalController extends Controller
{
    public function index()
    {
        $userAktif = Auth::user();
        $pengadaans = Pengadaan::with('vendor')->latest()->get();

        return view('supervisor.approval.index', compact('userAktif', 'pengadaans'));
    }

    public function update(Request $request, string $id_pengadaan)
    {
        $request->validate([
            'status_persetujuan' => 'required|in:Approved,Rejected',
        ]);

        $pengadaan = Pengadaan::findOrFail($id_pengadaan);
        $pengadaan->update([
            'status_persetujuan' => $request->status_persetujuan,
            'nama_penyetujui' => Auth::user()->name,
            'status_po' => $request->status_persetujuan === 'Approved' ? 'Sent' : $pengadaan->status_po,
        ]);

        return back()->with('success', 'Status persetujuan pengadaan berhasil diperbarui.');
    }
}
