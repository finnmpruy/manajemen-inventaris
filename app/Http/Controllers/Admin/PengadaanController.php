<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MutasiStok;
use App\Models\Pengadaan;
use App\Models\Produk;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PengadaanController extends Controller
{
    public function index()
    {
        $pengadaans = Pengadaan::with(['vendor', 'produk'])
            ->orderByDesc('tanggal_pengadaan')
            ->orderByDesc('id_pengadaan')
            ->get();

        $vendors = Vendor::orderBy('nama_vendor')->get();
        $produks = Produk::orderBy('nama_produk')->get();

        $produkMenipis = Produk::whereColumn('stok', '<=', 'stok_minimum')
            ->orderBy('stok')
            ->get();

        return view('admin.pengadaan.index', compact('pengadaans', 'vendors', 'produks', 'produkMenipis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_vendor' => ['required', 'exists:vendors,id_vendor'],
            'id_produk' => ['required', 'exists:produks,id_produk'],
            'jumlah' => ['required', 'integer', 'min:1'],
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
            'id_produk' => $validated['id_produk'],
            'jumlah' => $validated['jumlah'],
            'tanggal_pengadaan' => $validated['tanggal_pengadaan'],
            'status_persetujuan' => 'Pending',
            'nama_penyetujui' => null,
            'nomor_po' => 'PO-' . $tanggal . '-' . $nextNumber,
            'status_po' => 'Draft',
            'status_pembayaran' => 'Unpaid',
            'status_penerimaan' => 'Belum Diterima',
        ]);

        return redirect()
            ->route('admin.pengadaan.index')
            ->with('success', "Pengajuan pengadaan {$idPengadaan} berhasil dibuat dan diteruskan untuk persetujuan.");
    }

    public function receive(Request $request, string $id_pengadaan)
    {
        $request->validate([
            'id_produk' => ['nullable', 'exists:produks,id_produk'],
            'jumlah' => ['nullable', 'integer', 'min:1'],
        ]);

        try {
            $summary = DB::transaction(function () use ($request, $id_pengadaan) {
                $pengadaan = Pengadaan::lockForUpdate()->findOrFail($id_pengadaan);

                if ($pengadaan->status_persetujuan !== 'Approved') {
                    throw new \Exception('Pengadaan harus disetujui Supervisor terlebih dahulu.');
                }

                if ($pengadaan->status_po !== 'Completed') {
                    throw new \Exception('Status PO dari vendor harus Completed sebelum barang diterima.');
                }

                if ($pengadaan->status_penerimaan === 'Diterima') {
                    throw new \Exception("Barang untuk PO {$pengadaan->nomor_po} sudah diterima sebelumnya.");
                }

                $idProduk = $pengadaan->id_produk ?: $request->input('id_produk');
                $jumlah = (int) ($pengadaan->jumlah ?: $request->input('jumlah'));

                if (!$idProduk || $jumlah < 1) {
                    throw new \Exception('Produk dan jumlah barang yang diterima wajib diisi.');
                }

                $produk = Produk::lockForUpdate()->findOrFail($idProduk);
                $produk->stok += $jumlah;
                $produk->save();

                $keterangan = "Penerimaan barang PO {$pengadaan->nomor_po} ({$pengadaan->id_pengadaan})";
                if ($pengadaan->surat_jalan) {
                    $keterangan .= " | SJ: {$pengadaan->surat_jalan}";
                }

                MutasiStok::create([
                    'id_mutasi' => 'MUT-' . date('Ymd') . '-' . rand(100, 999),
                    'id_produk' => $produk->id_produk,
                    'jenis_mutasi' => 'Masuk',
                    'jumlah' => $jumlah,
                    'tanggal_mutasi' => now(),
                    'keterangan' => $keterangan,
                ]);

                $pengadaan->update([
                    'id_produk' => $produk->id_produk,
                    'jumlah' => $jumlah,
                    'status_penerimaan' => 'Diterima',
                    'tanggal_diterima' => now(),
                    'penerima' => Auth::user()->name,
                ]);

                return [
                    'nomor_po' => $pengadaan->nomor_po ?? $pengadaan->id_pengadaan,
                    'nama_produk' => $produk->nama_produk,
                    'jumlah' => $jumlah,
                    'stok_akhir' => $produk->stok,
                ];
            });
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.pengadaan.index')
                ->withErrors(['penerimaan' => $e->getMessage()]);
        }

        return redirect()
            ->route('admin.pengadaan.index')
            ->with('success', "Penerimaan barang PO {$summary['nomor_po']} berhasil: +{$summary['jumlah']} unit {$summary['nama_produk']} (Stok sekarang: {$summary['stok_akhir']} unit).");
    }
}
