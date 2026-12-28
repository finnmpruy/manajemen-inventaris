@extends('admin.layouts.app')

@section('title', 'Pengajuan Pengadaan / PO')
@section('header-title', 'Pengajuan Pengadaan / PO')

@section('content')
    <div class="space-y-6">
        <!-- Referensi Barang Stok Minimum / Habis -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100">
                <h3 class="text-sm font-bold text-slate-900">Acuan Barang Stok Minimum / Habis</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr
                            class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            <th class="py-3 px-5">Kode</th>
                            <th class="py-3 px-5">Nama Produk</th>
                            <th class="py-3 px-5">Stok Saat Ini</th>
                            <th class="py-3 px-5">Stok Minimum</th>
                            <th class="py-3 px-5">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($produkMenipis as $item)
                            <tr>
                                <td class="py-3 px-5 font-mono text-xs font-semibold text-slate-700 whitespace-nowrap">
                                    {{ $item->id_produk }}</td>
                                <td class="py-3 px-5 font-semibold text-slate-900">{{ $item->nama_produk }}</td>
                                <td class="py-3 px-5 font-semibold text-slate-800">{{ $item->stok }}</td>
                                <td class="py-3 px-5 text-slate-600">{{ $item->stok_minimum }}</td>
                                <td class="py-3 px-5 whitespace-nowrap">
                                    <span
                                        class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $item->stok <= 0 ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                        {{ $item->stok <= 0 ? 'Habis' : 'Stok Minimum' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center text-slate-400 text-sm">Tidak ada
                                    barang dengan stok minimum atau habis.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Form Pengajuan Pengadaan -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6">
            <h3 class="text-sm font-bold text-slate-900 mb-4">Form Pengajuan Pengadaan Baru</h3>
            <form action="{{ route('admin.pengadaan.store') }}" method="POST"
                class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
                @csrf
                <div>
                    <label for="id_vendor" class="block text-xs font-semibold text-slate-600 mb-1.5">Pilih Vendor</label>
                    <select name="id_vendor" id="id_vendor" required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        <option value="">-- Pilih Vendor --</option>
                        @foreach ($vendors as $vendor)
                            <option value="{{ $vendor->id_vendor }}"
                                {{ old('id_vendor') == $vendor->id_vendor ? 'selected' : '' }}>
                                {{ $vendor->nama_vendor ?? ($vendor->name ?? $vendor->id_vendor) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="id_produk" class="block text-xs font-semibold text-slate-600 mb-1.5">Pilih Produk</label>
                    <select name="id_produk" id="id_produk" required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        <option value="">-- Pilih Produk --</option>
                        @foreach ($produks as $produk)
                            <option value="{{ $produk->id_produk }}"
                                {{ old('id_produk') == $produk->id_produk ? 'selected' : '' }}>
                                {{ $produk->id_produk }} - {{ $produk->nama_produk }} (Stok: {{ $produk->stok }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="jumlah" class="block text-xs font-semibold text-slate-600 mb-1.5">Jumlah Unit</label>
                    <input type="number" name="jumlah" id="jumlah" min="1" value="{{ old('jumlah', 10) }}"
                        required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                </div>

                <div>
                    <label for="tanggal_pengadaan" class="block text-xs font-semibold text-slate-600 mb-1.5">Tanggal
                        Pengadaan</label>
                    <input type="date" name="tanggal_pengadaan" id="tanggal_pengadaan"
                        value="{{ old('tanggal_pengadaan', date('Y-m-d')) }}" required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                </div>

                <div>
                    <button type="submit"
                        class="w-full py-2.5 px-4 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition">
                        Ajukan Pengadaan
                    </button>
                </div>
            </form>
        </section>

        <!-- Daftar Pengajuan Pengadaan -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100">
                <h3 class="text-sm font-bold text-slate-900">Daftar Pengajuan Pengadaan, Penerimaan & Pembayaran PO</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr
                            class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            <th class="py-3 px-4">ID / No. PO</th>
                            <th class="py-3 px-4">Vendor & Tanggal</th>
                            <th class="py-3 px-4">Produk & Jumlah</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4">Dokumen</th>
                            <th class="py-3 px-4">Penerimaan</th>
                            <th class="py-3 px-4">Pembayaran</th>
                            <th class="py-3 px-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($pengadaans as $pgd)
                            @php
                                $apprBadge = match ($pgd->status_persetujuan) {
                                    'Approved' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                                    'Rejected' => 'bg-rose-50 text-rose-700 border border-rose-200',
                                    default => 'bg-amber-50 text-amber-700 border border-amber-200',
                                };
                            @endphp
                            <tr class="hover:bg-slate-50/50 transition align-top">
                                <td class="py-3.5 px-4 text-xs font-mono whitespace-nowrap">
                                    <div class="font-semibold text-slate-800">{{ $pgd->id_pengadaan }}</div>
                                    <div class="text-slate-500">{{ $pgd->nomor_po ?? '-' }}</div>
                                </td>
                                <td class="py-3.5 px-4 text-xs whitespace-nowrap">
                                    <div class="font-semibold text-slate-900">
                                        {{ $pgd->vendor->nama_vendor ?? ($pgd->vendor->name ?? $pgd->id_vendor) }}
                                    </div>
                                    <div class="text-slate-500">{{ $pgd->tanggal_pengadaan }}</div>
                                </td>
                                <td class="py-3.5 px-4 text-xs text-slate-700 whitespace-nowrap">
                                    @if ($pgd->produk)
                                        <div class="font-semibold text-slate-900">{{ $pgd->produk->nama_produk }}</div>
                                        <div class="text-slate-500">{{ $pgd->id_produk }} • {{ $pgd->jumlah ?? 0 }} unit
                                        </div>
                                    @else
                                        <span class="text-slate-400">Belum ditentukan</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-xs whitespace-nowrap space-y-1">
                                    <div>
                                        <span class="inline-flex px-2 py-0.5 rounded-full font-semibold {{ $apprBadge }}">
                                            {{ $pgd->status_persetujuan ?? '-' }}
                                        </span>
                                    </div>
                                    <div class="text-slate-500">PO: <b class="text-slate-700">{{ $pgd->status_po ?? '-' }}</b></div>
                                </td>
                                <td class="py-3.5 px-4 text-xs text-slate-600 whitespace-nowrap">
                                    <div>SJ: <b>{{ $pgd->surat_jalan ?? '-' }}</b></div>
                                    <div>Faktur: <b>{{ $pgd->faktur ?? '-' }}</b></div>
                                </td>
                                <td class="py-3.5 px-4 text-xs whitespace-nowrap">
                                    @if (($pgd->status_penerimaan ?? 'Belum Diterima') === 'Diterima')
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            ✓ Diterima
                                        </span>
                                        @if ($pgd->tanggal_diterima)
                                            <div class="text-[11px] text-slate-500 mt-1">
                                                {{ $pgd->tanggal_diterima->format('Y-m-d H:i') }}
                                                ({{ $pgd->penerima ?? 'Admin' }})
                                            </div>
                                        @endif
                                    @else
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                                            Belum Diterima
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-xs whitespace-nowrap">
                                    @if ($pgd->status_pembayaran === 'Paid')
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            Paid
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                            Unpaid
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    @if ($pgd->status_persetujuan === 'Approved' && $pgd->status_po === 'Completed' && ($pgd->status_penerimaan ?? 'Belum Diterima') !== 'Diterima')
                                        <form action="{{ route('admin.pengadaan.receive', $pgd->id_pengadaan) }}"
                                            method="POST" class="flex flex-col space-y-1.5 min-w-[160px]">
                                            @csrf
                                            @if (!$pgd->id_produk || !$pgd->jumlah)
                                                <select name="id_produk" required
                                                    class="px-2 py-1 border border-slate-300 rounded text-xs bg-white">
                                                    <option value="">-- Produk --</option>
                                                    @foreach ($produks as $produk)
                                                        <option value="{{ $produk->id_produk }}">
                                                            {{ $produk->id_produk }} - {{ $produk->nama_produk }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <input type="number" name="jumlah" min="1" required
                                                    placeholder="Jumlah"
                                                    class="px-2 py-1 border border-slate-300 rounded text-xs">
                                            @endif
                                            <button type="submit"
                                                class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition">
                                                Terima Barang
                                            </button>
                                        </form>
                                    @elseif (($pgd->status_penerimaan ?? 'Belum Diterima') === 'Diterima' && $pgd->status_pembayaran !== 'Paid')
                                        <form action="{{ route('admin.pengadaan.bayar', $pgd->id_pengadaan) }}"
                                            method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="px-3 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold transition">
                                                Tandai Paid
                                            </button>
                                        </form>
                                    @elseif (($pgd->status_penerimaan ?? 'Belum Diterima') === 'Diterima' && $pgd->status_pembayaran === 'Paid')
                                        <span class="text-xs text-emerald-700 font-semibold">Selesai</span>
                                    @else
                                        <span class="text-xs text-slate-400">Menunggu PO Completed</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-6 text-center text-slate-400 text-sm">Belum ada data
                                    pengajuan pengadaan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
