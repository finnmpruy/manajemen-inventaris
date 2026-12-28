<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MutasiStok;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Support\IdGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PesananController extends Controller
{
    public function index()
    {
        $userAktif = Auth::user();
        $pesanans = Pesanan::with(['produk', 'user'])->latest()->get();

        return view('admin.pesanan.index', compact('userAktif', 'pesanans'));
    }

    public function update(Request $request, $id_pesanan)
    {
        $request->validate([
            'status_pesanan' => ['required', 'in:Approved,Rejected,Shipped'],
        ]);

        try {
            DB::transaction(function () use ($request, $id_pesanan) {
                $pesanan = Pesanan::lockForUpdate()->findOrFail($id_pesanan);

                if ($request->status_pesanan === 'Shipped') {
                    if ($pesanan->status_pesanan !== 'Approved') {
                        throw new \RuntimeException('Hanya pesanan berstatus Approved yang dapat ditandai Shipped.');
                    }

                    $pesanan->status_pesanan = 'Shipped';
                    $pesanan->save();
                    return;
                }

                if ($pesanan->status_pesanan !== 'Pending') {
                    throw new \RuntimeException('Pesanan ini sudah diproses sebelumnya.');
                }

                if ($request->status_pesanan === 'Approved') {
                    $produk = Produk::lockForUpdate()->findOrFail($pesanan->id_produk);

                    if ($produk->stok < $pesanan->jumlah) {
                        throw new \RuntimeException("Stok {$produk->nama_produk} tidak mencukupi (tersisa {$produk->stok} unit).");
                    }

                    // Kurangi stok produk
                    $produk->stok -= $pesanan->jumlah;
                    $produk->save();

                    // Catat mutasi keluar ke tabel mutasi_stoks dengan ID unik
                    MutasiStok::create([
                        'id_mutasi' => IdGenerator::mutasiId(),
                        'id_produk' => $pesanan->id_produk,
                        'jenis_mutasi' => 'Keluar',
                        'jumlah' => $pesanan->jumlah,
                        'tanggal_mutasi' => now(),
                        'keterangan' => "Pesanan Pelanggan {$pesanan->id_pesanan} ({$pesanan->user->name})",
                    ]);
                }

                $pesanan->status_pesanan = $request->status_pesanan;
                $pesanan->save();
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['status_pesanan' => $e->getMessage()]);
        }

        return back()->with('success', "Status pesanan {$id_pesanan} berhasil diperbarui menjadi {$request->status_pesanan}.");
    }
}