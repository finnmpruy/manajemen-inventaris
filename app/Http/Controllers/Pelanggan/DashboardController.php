<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Support\IdGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $produks = Produk::whereColumn('stok', '>', 'stok_minimum')
            ->where('stok', '>', 0)
            ->orderBy('nama_produk', 'asc')
            ->get();
        $pesanans = Pesanan::with('produk')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pelanggan.dashboard', compact('produks', 'pesanans'));
    }

    public function storePesanan(Request $request)
    {
        $request->validate([
            'id_produk' => ['required', 'exists:produks,id_produk'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $idPesanan = DB::transaction(function () use ($request) {
                $produk = Produk::lockForUpdate()->findOrFail($request->id_produk);

                if ($produk->stok <= 0 || $produk->stok <= $produk->stok_minimum) {
                    throw new \RuntimeException("Produk {$produk->nama_produk} sedang tidak tersedia untuk dipesan karena stok habis atau berada pada batas minimum.");
                }

                if ($produk->stok < $request->jumlah) {
                    throw new \RuntimeException("Stok {$produk->nama_produk} tidak mencukupi (tersisa {$produk->stok} unit).");
                }

                $idPesanan = IdGenerator::pesananId();

                Pesanan::create([
                    'id_pesanan' => $idPesanan,
                    'user_id' => Auth::id(),
                    'id_produk' => $produk->id_produk,
                    'jumlah' => $request->jumlah,
                    'total_harga' => $produk->harga * $request->jumlah,
                    'tanggal_pesanan' => now()->toDateString(),
                    'status_pesanan' => 'Pending',
                    'catatan' => $request->catatan,
                ]);

                return $idPesanan;
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['jumlah' => $e->getMessage()])->withInput();
        }

        return redirect()->route('pelanggan.dashboard')
            ->with('success', "Pesanan {$idPesanan} berhasil diajukan dan menunggu konfirmasi Admin.");
    }
}