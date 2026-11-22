@extends('admin.layouts.app')

@section('title', 'Master Produk')
@section('header-title', 'Master Data Produk & Inventaris')

@section('content')
    <div class="space-y-6">
        <!-- Form Tambah Produk -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6">
            <h3 class="font-bold text-slate-800 text-base mb-4">Tambah Produk Baru (DataStore D1)</h3>
            <form action="{{ route('admin.produk.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">ID Produk</label>
                    <input type="text" name="id_produk" required placeholder="Cth: PRD-002"
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-blue-600 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Nama Produk</label>
                    <input type="text" name="nama_produk" required placeholder="Nama barang industri"
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-blue-600 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Kategori</label>
                    <input type="text" name="kategori" required placeholder="Mechanical / Electrical"
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-blue-600 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Harga (IDR)</label>
                    <input type="number" name="harga" required placeholder="0"
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-blue-600 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Stok Awal</label>
                    <input type="number" name="stok" required placeholder="0"
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-blue-600 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Batas Stok
                        Minimum</label>
                    <input type="number" name="stok_minimum" required placeholder="0"
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-blue-600 focus:outline-none">
                </div>
                <div class="md:col-span-3">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Spesifikasi
                        Teknis</label>
                    <textarea name="spesifikasi" rows="2" placeholder="Rincian teknis barang..."
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-blue-600 focus:outline-none"></textarea>
                </div>
                <div class="md:col-span-3">
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg text-sm transition shadow-md shadow-blue-600/20">
                        Simpan Master Produk
                    </button>
                </div>
            </form>
        </div>

        <!-- Tabel Master Produk -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100">
                <h3 class="font-bold text-slate-800 text-base">Daftar Katalog Produk</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr
                            class="bg-slate-50 border-b border-slate-100 text-slate-500 font-semibold text-xs uppercase tracking-wider">
                            <th class="py-3 px-6">ID</th>
                            <th class="py-3 px-6">Nama Produk</th>
                            <th class="py-3 px-6">Kategori</th>
                            <th class="py-3 px-6">Harga</th>
                            <th class="py-3 px-6">Stok</th>
                            <th class="py-3 px-6">Min. Stok</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @foreach ($produks as $p)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-4 px-6 font-mono font-medium text-slate-900">{{ $p->id_produk }}</td>
                                <td class="py-4 px-6 font-semibold text-slate-900">{{ $p->nama_produk }}</td>
                                <td class="py-4 px-6"><span
                                        class="px-2.5 py-1 rounded-md text-xs font-medium bg-slate-100 text-slate-700">{{ $p->kategori }}</span>
                                </td>
                                <td class="py-4 px-6">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                                <td class="py-4 px-6 font-bold text-slate-900">{{ $p->stok }}</td>
                                <td class="py-4 px-6 text-slate-500">{{ $p->stok_minimum }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
