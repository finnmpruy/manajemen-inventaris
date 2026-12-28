@extends('vendor.layouts.app')

@section('title', 'Daftar Purchase Order')
@section('header-title', 'Konfirmasi PO & Dokumen Pengiriman')

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100">
            <h3 class="font-bold text-slate-800 text-base">Daftar Pengadaan / Purchase Order</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr
                        class="bg-slate-50 border-b border-slate-100 text-slate-500 font-semibold text-xs uppercase tracking-wider">
                        <th class="py-3 px-6">ID Pengadaan</th>
                        <th class="py-3 px-6">Tanggal</th>
                        <th class="py-3 px-6">No. PO</th>
                        <th class="py-3 px-6">Produk & Jumlah</th>
                        <th class="py-3 px-6">Status PO</th>
                        <th class="py-3 px-6">Surat Jalan & Faktur</th>
                        <th class="py-3 px-6">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($pengadaans as $po)
                        <tr>
                            <td class="py-4 px-6 font-mono font-medium whitespace-nowrap">{{ $po->id_pengadaan }}</td>
                            <td class="py-4 px-6 whitespace-nowrap">{{ $po->tanggal_pengadaan }}</td>
                            <td class="py-4 px-6 font-mono whitespace-nowrap">{{ $po->nomor_po ?? '-' }}</td>
                            <td class="py-4 px-6 text-xs">
                                @if ($po->produk)
                                    <div class="font-semibold text-slate-900">{{ $po->produk->nama_produk }}</div>
                                    <div class="text-slate-500">{{ $po->id_produk }} • {{ $po->jumlah ?? 0 }} unit</div>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 whitespace-nowrap">
                                <span
                                    class="px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                    {{ $po->status_po }}
                                </span>
                                <div class="text-[11px] text-slate-500 mt-1">
                                    Persetujuan: <b>{{ $po->status_persetujuan }}</b>
                                </div>
                                <div class="text-[11px] text-slate-500">
                                    Penerimaan: <b>{{ $po->status_penerimaan ?? 'Belum Diterima' }}</b>
                                </div>
                            </td>
                            <td class="py-4 px-6 text-xs whitespace-nowrap">
                                <div>SJ: <b>{{ $po->surat_jalan ?? '-' }}</b></div>
                                <div>Faktur: <b>{{ $po->faktur ?? '-' }}</b></div>
                            </td>
                            <td class="py-4 px-6">
                                @if (($po->status_penerimaan ?? 'Belum Diterima') === 'Diterima')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 whitespace-nowrap">
                                        Terkunci (Sudah Diterima)
                                    </span>
                                @elseif ($po->status_persetujuan === 'Approved')
                                    <form action="{{ route('vendor.pengadaan.update', $po->id_pengadaan) }}" method="POST"
                                        class="flex flex-col space-y-2 min-w-[160px]">
                                        @csrf
                                        @method('PUT')
                                        <select name="status_po" required class="px-2 py-1 border rounded text-xs bg-white">
                                            <option value="" disabled {{ in_array($po->status_po, ['Draft', 'Sent'], true) ? 'selected' : '' }}>
                                                -- Pilih Status --
                                            </option>
                                            @if ($po->status_po !== 'Completed')
                                                <option value="Confirmed" {{ $po->status_po == 'Confirmed' ? 'selected' : '' }}>
                                                    Confirmed</option>
                                            @endif
                                            <option value="Completed" {{ $po->status_po == 'Completed' ? 'selected' : '' }}>
                                                Completed</option>
                                        </select>
                                        <input type="text" name="surat_jalan" value="{{ $po->surat_jalan }}"
                                            placeholder="No./URL Surat Jalan" class="px-2 py-1 border rounded text-xs">
                                        <input type="text" name="faktur" value="{{ $po->faktur }}"
                                            placeholder="No./URL Faktur" class="px-2 py-1 border rounded text-xs">
                                        <button type="submit"
                                            class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-3 py-1.5 rounded text-xs">
                                            Simpan Konfirmasi
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-400">Menunggu persetujuan Supervisor</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-6 text-center text-slate-400">Belum ada data Purchase Order (PO)
                                masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
