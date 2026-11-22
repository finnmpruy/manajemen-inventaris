@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')
@section('header-title', 'Dashboard Utama')

@section('content')
    <div class="space-y-6">
        <!-- Alert Stok Minimum (Reorder Point) -->
        @if (count($stokPeringatan) > 0)
            <div class="bg-amber-50 border border-amber-200 p-5 rounded-2xl shadow-xs flex items-start space-x-4">
                <div class="text-2xl">⚠️</div>
                <div>
                    <h3 class="text-sm font-bold text-amber-800">Peringatan Stok Minimum (Reorder Point)</h3>
                    <p class="text-xs text-amber-700 mt-0.5">Terdapat <strong>{{ count($stokPeringatan) }} produk</strong>
                        yang berada di bawah batas minimum gudang. Segera lakukan pengadaan vendor.</p>
                </div>
            </div>
        @endif

        <!-- Metric Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Jenis Produk</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ $totalProduk }}</p>
                </div>
                <div
                    class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl font-bold">
                    📦</div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Stok Menipis (Alert)</p>
                    <p class="text-3xl font-extrabold text-amber-600 mt-1">{{ count($stokPeringatan) }}</p>
                </div>
                <div
                    class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl font-bold">
                    ⚠️</div>
            </div>
        </div>

        <!-- Tabel Produk / Inventaris -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-bold text-slate-800 text-base">Daftar Inventaris Produk (DataStore D1)</h3>
                <a href="{{ route('admin.produk.index') }}"
                    class="text-xs font-semibold text-blue-600 hover:text-blue-700">Kelola Produk →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr
                            class="bg-slate-50 border-b border-slate-100 text-slate-500 font-semibold text-xs uppercase tracking-wider">
                            <th class="py-3 px-6">ID Produk</th>
                            <th class="py-3 px-6">Nama Produk</th>
                            <th class="py-3 px-6">Kategori</th>
                            <th class="py-3 px-6">Harga (IDR)</th>
                            <th class="py-3 px-6">Stok Fisik</th>
                            <th class="py-3 px-6">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($produks as $prod)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-4 px-6 font-mono font-medium text-slate-900">{{ $prod->id_produk }}</td>
                                <td class="py-4 px-6 font-semibold text-slate-900">{{ $prod->nama_produk }}</td>
                                <td class="py-4 px-6"><span
                                        class="px-2.5 py-1 rounded-md text-xs font-medium bg-slate-100 text-slate-700">{{ $prod->kategori }}</span>
                                </td>
                                <td class="py-4 px-6">Rp {{ number_format($prod->harga, 0, ',', '.') }}</td>
                                <td class="py-4 px-6 font-bold text-slate-900">{{ $prod->stok }} unit</td>
                                <td class="py-4 px-6">
                                    @if ($prod->stok <= 0)
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-200 text-slate-800">
                                            Habis
                                        </span>
                                    @elseif($prod->stok <= $prod->stok_minimum)
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                            Stok Minimum
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            Aman
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-6 text-center text-slate-400">Belum ada data produk tersedia.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
