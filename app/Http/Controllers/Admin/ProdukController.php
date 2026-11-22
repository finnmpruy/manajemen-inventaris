<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Produk;
use Illuminate\Support\Facades\Auth;

class ProdukController extends Controller
{
    public function index()
    {
        $userAktif = Auth::user();
        $produks = Produk::all();
        return view('admin.produk.index', compact('userAktif', 'produks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_produk' => 'required|unique:produks,id_produk',
            'nama_produk' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
        ]);

        Produk::create($request->all());
        return redirect()->route('admin.produk.index')->with('success', 'Master produk berhasil ditambahkan ke DataStore D1.');
    }
}
