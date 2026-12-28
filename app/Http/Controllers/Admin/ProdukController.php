<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MutasiStok;
use App\Models\Pengadaan;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Support\IdGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProdukController extends Controller
{
    public function index()
    {
        $userAktif = Auth::user();
        $produks = Produk::orderBy('id_produk')->get();

        return view('admin.produk.index', compact('userAktif', 'produks'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_produk' => 'required|string|max:20|unique:produks,id_produk',
            'nama_produk' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'spesifikasi' => 'nullable|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
        ]);

        Produk::create($validated);

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Master produk berhasil ditambahkan ke DataStore D1.');
    }

    public function update(Request $request, $id_produk)
    {
        $produk = Produk::findOrFail($id_produk);

        $validated = $request->validate([
            'nama_produk' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'spesifikasi' => 'nullable|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
        ]);

        DB::transaction(function () use ($id_produk, $validated) {
            $produk = Produk::lockForUpdate()->findOrFail($id_produk);
            $stokLama = (int) $produk->stok;
            $stokBaru = (int) $validated['stok'];

            $produk->update($validated);

            if ($stokLama !== $stokBaru) {
                MutasiStok::create([
                    'id_mutasi' => IdGenerator::mutasiId(),
                    'id_produk' => $produk->id_produk,
                    'jenis_mutasi' => 'Penyesuaian',
                    'jumlah' => $stokBaru,
                    'tanggal_mutasi' => now(),
                    'keterangan' => "Penyesuaian stok dari Edit Master Produk ({$stokLama} → {$stokBaru}) oleh " . (Auth::user()->name ?? 'Admin'),
                ]);
            }
        });

        return redirect()
            ->route('admin.produk.index')
            ->with('success', "Data produk {$produk->id_produk} berhasil diperbarui.");
    }

    public function destroy($id_produk)
    {
        $produk = Produk::findOrFail($id_produk);
        $kode = $produk->id_produk;

        $dipakai = [];
        if (MutasiStok::where('id_produk', $kode)->exists()) {
            $dipakai[] = 'mutasi stok';
        }
        if (Pesanan::where('id_produk', $kode)->exists()) {
            $dipakai[] = 'pesanan pelanggan';
        }
        if (Pengadaan::where('id_produk', $kode)->exists()) {
            $dipakai[] = 'pengadaan/PO';
        }

        if (!empty($dipakai)) {
            $daftar = implode(', ', $dipakai);
            return redirect()
                ->route('admin.produk.index')
                ->withErrors(["Produk {$kode} tidak dapat dihapus karena sudah dipakai pada data {$daftar}."]);
        }

        try {
            $produk->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()
                ->route('admin.produk.index')
                ->withErrors(["Produk {$kode} tidak dapat dihapus karena masih terhubung dengan data transaksi lain."]);
        }

        return redirect()
            ->route('admin.produk.index')
            ->with('success', "Produk {$kode} berhasil dihapus.");
    }
}
