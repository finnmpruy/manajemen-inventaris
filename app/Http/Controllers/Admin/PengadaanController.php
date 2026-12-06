<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengadaan;
use App\Models\Produk;
use App\Models\Vendor;
use Illuminate\Http\Request;

class PengadaanController extends Controller
{
    public function index()
    {
        $pengadaans = Pengadaan::with('vendor')
            ->orderByDesc('tanggal_pengadaan')
            ->orderByDesc('id_pengadaan')
            ->get();

        $vendors = Vendor::orderBy('nama_vendor')->get();

        $produkMenipis = Produk::whereColumn('stok', '<=', 'stok_minimum')
            ->orderBy('stok')
            ->get();

        return view('admin.pengadaan.index', compact('pengadaans', 'vendors', 'produkMenipis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_vendor' => ['required', 'exists:vendors,id_vendor'],
            'tanggal_pengadaan' => ['required', 'date'],
        ]);

        $tanggal = date('Ymd', strtotime($validated['tanggal_pengadaan']));
        $prefix = 'PGD-' . $tanggal . '-';

        $lastCount = Pengadaan::where('id_pengadaan', 'like', $prefix . '%')->count();
        $nextNumber = str_pad($lastCount + 1, 3, '0', STR_PAD_LEFT);
        $idPengadaan = $prefix . $nextNumber;

        Pengadaan::create([
            'id_pengadaan' => $idPengadaan,
            'id_vendor' => $validated['id_vendor'],
            'tanggal_pengadaan' => $validated['tanggal_pengadaan'],
            'status_persetujuan' => 'Pending',
            'nama_penyetujui' => null,
            'nomor_po' => 'PO-' . $tanggal . '-' . $nextNumber,
            'status_po' => 'Draft',
            'status_pembayaran' => 'Unpaid',
        ]);

        return redirect()
            ->route('admin.pengadaan.index')
            ->with('success', "Pengajuan pengadaan {$idPengadaan} berhasil dibuat dan diteruskan untuk persetujuan.");
    }
}
