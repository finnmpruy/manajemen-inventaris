@extends('supervisor.layouts.app')

@section('title', 'Persetujuan PO')
@section('header-title', 'Persetujuan Pengajuan Pengadaan')

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100">
            <h3 class="font-bold text-slate-800 text-base">Daftar Pengajuan Pengadaan</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr
                        class="bg-slate-50 border-b border-slate-100 text-slate-500 font-semibold text-xs uppercase tracking-wider">
                        <th class="py-3 px-6">ID Pengadaan</th>
                        <th class="py-3 px-6">Vendor</th>
                        <th class="py-3 px-6">Produk & Jumlah</th>
                        <th class="py-3 px-6">Tanggal</th>
                        <th class="py-3 px-6">Status Persetujuan</th>
                        <th class="py-3 px-6">Penyetujui</th>
                        <th class="py-3 px-6">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($pengadaans as $po)
                        @php
                            $badgeApproval = match($po->status_persetujuan) {
                                'Approved' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                                'Rejected' => 'bg-rose-50 text-rose-700 border border-rose-200',
                                default => 'bg-amber-50 text-amber-700 border border-amber-200',
                            };
                        @endphp
                        <tr>
                            <td class="py-4 px-6 font-mono font-medium whitespace-nowrap">{{ $po->id_pengadaan }}</td>
                            <td class="py-4 px-6">{{ $po->vendor->nama_vendor ?? $po->id_vendor }}</td>
                            <td class="py-4 px-6 text-xs">
                                @if ($po->produk)
                                    <div class="font-semibold text-slate-900">{{ $po->produk->nama_produk }}</div>
                                    <div class="text-slate-500">{{ $po->id_produk }} • {{ $po->jumlah ?? 0 }} unit</div>
                                @else
                                    <span class="text-slate-400">Belum ditentukan</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 whitespace-nowrap">{{ $po->tanggal_pengadaan }}</td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $badgeApproval }}">
                                    {{ $po->status_persetujuan }}
                                </span>
                                <div class="text-[11px] text-slate-500 mt-1">
                                    PO: <b>{{ $po->status_po }}</b> • {{ $po->status_penerimaan ?? 'Belum Diterima' }}
                                </div>
                            </td>
                            <td class="py-4 px-6">{{ $po->nama_penyetujui ?? '-' }}</td>
                            <td class="py-4 px-6 whitespace-nowrap">
                                @if ($po->status_persetujuan === 'Pending' && ($po->status_penerimaan ?? 'Belum Diterima') !== 'Diterima')
                                    <form action="{{ route('supervisor.approval.update', $po->id_pengadaan) }}" method="POST"
                                        class="flex items-center space-x-2">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" name="status_persetujuan" value="Approved"
                                            class="bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1.5 rounded text-xs font-semibold">
                                            Setujui
                                        </button>
                                        <button type="submit" name="status_persetujuan" value="Rejected"
                                            class="bg-rose-600 hover:bg-rose-700 text-white px-3 py-1.5 rounded text-xs font-semibold">
                                            Tolak
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-400">Sudah diproses</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-6 text-center text-slate-400">Belum ada data pengajuan pengadaan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
