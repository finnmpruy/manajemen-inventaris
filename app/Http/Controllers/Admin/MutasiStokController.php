<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\MutasiStok;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class MutasiStokController extends Controller
{
    // Menampilkan halaman mutasi stok barang (Masuk/Keluar)
    public function index()
    {
        $userAktif = Auth::user();
        $produks = Produk::all();
        $mutasis = MutasiStok::with('produk')->latest()->get();
        return view('admin.mutasi.index', compact('userAktif', 'produks', 'mutasis'));
    }

    // Menyimpan mutasi stok dan memperbarui data inventaris (Proses 1.0 SRS)
    public function store(Request $request)
    {
        $request->validate([
            'id_produk' => 'required|exists:produks,id_produk',
            'jenis_mutasi' => 'required|in:Masuk,Keluar,Penyesuaian',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string'
        ]);

        DB::transaction(function () use ($request) {
            $produk = Produk::lockForUpdate()->find($request->id_produk);

            if ($request->jenis_mutasi == 'Keluar' && $produk->stok < $request->jumlah) {
                throw new \Exception('Stok fisik gudang tidak mencukupi.');
            }

            // Kalkulasi mutasi: StokBaru = StokLama + Masuk - Keluar
            if ($request->jenis_mutasi == 'Masuk') {
                $produk->stok += $request->jumlah;
            } elseif ($request->jenis_mutasi == 'Keluar') {
                $produk->stok -= $request->jumlah;
            } else {
                $produk->stok = $request->jumlah;
            }
            $produk->save();

            // Catat ke log mutasi
            MutasiStok::create([
                'id_mutasi' => 'MUT-' . date('Ymd') . '-' . rand(100, 999),
                'id_produk' => $request->id_produk,
                'jenis_mutasi' => $request->jenis_mutasi,
                'jumlah' => $request->jumlah,
                'tanggal_mutasi' => now(),
                'keterangan' => $request->keterangan,
            ]);
        });

        return back()->with('success', 'Mutasi stok berhasil dicatat dan data inventaris diperbarui secara real-time.');
    }
}
