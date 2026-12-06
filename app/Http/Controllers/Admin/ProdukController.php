<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
            'id_produk' => 'required|string|max:30|unique:produks,id_produk',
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

        $produk->update($validated);

        return redirect()
            ->route('admin.produk.index')
            ->with('success', "Data produk {$produk->id_produk} berhasil diperbarui.");
    }

    public function destroy($id_produk)
    {
        $produk = Produk::findOrFail($id_produk);
        $kode = $produk->id_produk;

        try {
            $produk->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()
                ->route('admin.produk.index')
                ->withErrors(["Produk {$kode} tidak dapat dihapus karena sudah dipakai pada data transaksi/pesanan/mutasi."]);
        }

        return redirect()
            ->route('admin.produk.index')
            ->with('success', "Produk {$kode} berhasil dihapus.");
    }
}
