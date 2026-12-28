<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MutasiStok;
use App\Models\Pengadaan;
use App\Models\Produk;
use App\Models\Vendor;
use App\Support\IdGenerator;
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

        $idPengadaan = DB::transaction(function () use ($validated) {
            $pair = IdGenerator::pengadaanPair($validated['tanggal_pengadaan']);

            Pengadaan::create([
                'id_pengadaan' => $pair['id_pengadaan'],
                'id_vendor' => $validated['id_vendor'],
                'id_produk' => $validated['id_produk'],
                'jumlah' => $validated['jumlah'],
                'tanggal_pengadaan' => $validated['tanggal_pengadaan'],
                'status_persetujuan' => 'Pending',
                'nama_penyetujui' => null,
                'nomor_po' => $pair['nomor_po'],
                'status_po' => 'Draft',
                'status_pembayaran' => 'Unpaid',
                'status_penerimaan' => 'Belum Diterima',
            ]);

            return $pair['id_pengadaan'];
        });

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
                    throw new \RuntimeException('Pengadaan harus disetujui Supervisor terlebih dahulu.');
                }

                if ($pengadaan->status_po !== 'Completed') {
                    throw new \RuntimeException('Status PO dari vendor harus Completed sebelum barang diterima.');
                }

                if ($pengadaan->status_penerimaan === 'Diterima') {
                    throw new \RuntimeException("Barang untuk PO {$pengadaan->nomor_po} sudah diterima sebelumnya.");
                }

                $idProduk = $pengadaan->id_produk ?: $request->input('id_produk');
                $jumlah = (int) ($pengadaan->jumlah ?: $request->input('jumlah'));

                if (!$idProduk || $jumlah < 1) {
                    throw new \RuntimeException('Produk dan jumlah barang yang diterima wajib diisi.');
                }

                $produk = Produk::lockForUpdate()->findOrFail($idProduk);
                $produk->stok += $jumlah;
                $produk->save();

                $keterangan = "Penerimaan barang PO {$pengadaan->nomor_po} ({$pengadaan->id_pengadaan})";
                if ($pengadaan->surat_jalan) {
                    $keterangan .= " | SJ: {$pengadaan->surat_jalan}";
                }

                MutasiStok::create([
                    'id_mutasi' => IdGenerator::mutasiId(),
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
        } catch (\RuntimeException $e) {
            return redirect()
                ->route('admin.pengadaan.index')
                ->withErrors(['penerimaan' => $e->getMessage()]);
        }

        return redirect()
            ->route('admin.pengadaan.index')
            ->with('success', "Penerimaan barang PO {$summary['nomor_po']} berhasil: +{$summary['jumlah']} unit {$summary['nama_produk']} (Stok sekarang: {$summary['stok_akhir']} unit).");
    }

    public function markPaid(string $id_pengadaan)
    {
        try {
            $nomorPo = DB::transaction(function () use ($id_pengadaan) {
                $pengadaan = Pengadaan::lockForUpdate()->findOrFail($id_pengadaan);

                if ($pengadaan->status_persetujuan !== 'Approved') {
                    throw new \RuntimeException('Pembayaran hanya dapat dilakukan untuk PO yang sudah disetujui.');
                }

                if ($pengadaan->status_penerimaan !== 'Diterima') {
                    throw new \RuntimeException('Barang harus diterima terlebih dahulu sebelum ditandai Paid.');
                }

                if ($pengadaan->status_pembayaran === 'Paid') {
                    throw new \RuntimeException("PO {$pengadaan->nomor_po} sudah berstatus Paid.");
                }

                $pengadaan->update(['status_pembayaran' => 'Paid']);
                return $pengadaan->nomor_po ?? $pengadaan->id_pengadaan;
            });
        } catch (\RuntimeException $e) {
            return redirect()
                ->route('admin.pengadaan.index')
                ->withErrors(['pembayaran' => $e->getMessage()]);
        }

        return redirect()
            ->route('admin.pengadaan.index')
            ->with('success', "Status pembayaran PO {$nomorPo} berhasil ditandai Paid.");
    }
}
