@extends('admin.layouts.app')

@section('title', 'Pesanan Pelanggan')
@section('header-title', 'Manajemen Pesanan Pelanggan')

@section('content')
    <div class="space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-bold text-slate-800 text-base">Daftar Pesanan Masuk dari Pelanggan</h3>
                <span class="text-xs font-semibold text-slate-500">Total: {{ $pesanans->count() }} Pesanan</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr
                            class="bg-slate-50 border-b border-slate-100 text-slate-500 font-semibold text-xs uppercase tracking-wider">
                            <th class="py-3 px-6">ID Pesanan</th>
                            <th class="py-3 px-6">Pelanggan</th>
                            <th class="py-3 px-6">Produk</th>
                            <th class="py-3 px-6">Jumlah</th>
                            <th class="py-3 px-6">Total Harga</th>
                            <th class="py-3 px-6">Status</th>
                            <th class="py-3 px-6">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse ($pesanans as $pesanan)
                            @php
                                $statusColor = match($pesanan->status_pesanan) {
                                    'Approved' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                                    'Shipped' => 'bg-blue-50 text-blue-700 border border-blue-200',
                                    'Rejected' => 'bg-rose-50 text-rose-700 border border-rose-200',
                                    default => 'bg-amber-50 text-amber-700 border border-amber-200',
                                };
                            @endphp
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-4 px-6 font-mono font-medium text-slate-900">{{ $pesanan->id_pesanan }}</td>
                                <td class="py-4 px-6 font-semibold text-slate-900">{{ $pesanan->user->name ?? '-' }}</td>
                                <td class="py-4 px-6">{{ $pesanan->produk->nama_produk ?? $pesanan->id_produk }}</td>
                                <td class="py-4 px-6 font-bold text-slate-900">{{ $pesanan->jumlah }} unit</td>
                                <td class="py-4 px-6">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                                <td class="py-4 px-6">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $statusColor }}">
                                        {{ $pesanan->status_pesanan }}
                                    </span>
                                </td>
                                <td class="py-4 px-6">
                                    @if ($pesanan->status_pesanan === 'Pending')
                                        <div class="flex items-center space-x-2">
                                            <form action="{{ route('admin.pesanan.update', $pesanan->id_pesanan) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status_pesanan" value="Approved">
                                                <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition">
                                                    Approve
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.pesanan.update', $pesanan->id_pesanan) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status_pesanan" value="Rejected">
                                                <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold transition">
                                                    Reject
                                                </button>
                                            </form>
                                        </div>
                                    @elseif ($pesanan->status_pesanan === 'Approved')
                                        <form action="{{ route('admin.pesanan.update', $pesanan->id_pesanan) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status_pesanan" value="Shipped">
                                            <button type="submit"
                                                class="px-3 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold transition">
                                                Kirim (Shipped)
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-slate-400">Selesai</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-6 text-center text-slate-400">Belum ada pesanan masuk dari pelanggan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection