<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\MutasiStok;
use App\Support\IdGenerator;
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
        $minJumlah = $request->input('jenis_mutasi') === 'Penyesuaian' ? 0 : 1;

        $request->validate([
            'id_produk' => 'required|exists:produks,id_produk',
            'jenis_mutasi' => 'required|in:Masuk,Keluar,Penyesuaian',
            'jumlah' => ['required', 'integer', "min:{$minJumlah}"],
            'keterangan' => 'nullable|string'
        ]);

        try {
            DB::transaction(function () use ($request) {
                $produk = Produk::lockForUpdate()->findOrFail($request->id_produk);

                if ($request->jenis_mutasi === 'Keluar' && $produk->stok < $request->jumlah) {
                    throw new \RuntimeException("Stok fisik gudang tidak mencukupi (tersisa {$produk->stok} unit).");
                }

                // Kalkulasi mutasi: StokBaru = StokLama + Masuk - Keluar
                if ($request->jenis_mutasi === 'Masuk') {
                    $produk->stok += $request->jumlah;
                } elseif ($request->jenis_mutasi === 'Keluar') {
                    $produk->stok -= $request->jumlah;
                } else {
                    $produk->stok = $request->jumlah;
                }
                $produk->save();

                // Catat ke log mutasi dengan ID unik
                MutasiStok::create([
                    'id_mutasi' => IdGenerator::mutasiId(),
                    'id_produk' => $request->id_produk,
                    'jenis_mutasi' => $request->jenis_mutasi,
                    'jumlah' => $request->jumlah,
                    'tanggal_mutasi' => now(),
                    'keterangan' => $request->keterangan,
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()
                ->withErrors(['jumlah' => $e->getMessage()])
                ->withInput();
        }

        return back()->with('success', 'Mutasi stok berhasil dicatat dan data inventaris diperbarui secara real-time.');
    }
}
