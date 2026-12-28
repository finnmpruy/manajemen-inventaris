@extends('admin.layouts.app')

@section('title', 'Mutasi Barang')
@section('header-title', 'Pencatatan Mutasi Stok Gudang')

@section('content')
    <div class="space-y-6">
        <!-- Form Mutasi -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6">
            <h3 class="font-bold text-slate-800 text-base mb-4">Form Transaksi Barang Masuk / Keluar (Proses 1.0)</h3>
            <form action="{{ route('admin.mutasi.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Pilih Produk</label>
                    <select name="id_produk" required
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-blue-600 focus:outline-none bg-white">
                        <option value="">-- Pilih Barang Inventaris --</option>
                        @foreach ($produks as $p)
                            <option value="{{ $p->id_produk }}" {{ old('id_produk') == $p->id_produk ? 'selected' : '' }}>
                                {{ $p->id_produk }} - {{ $p->nama_produk }} (Stok: {{ $p->stok }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Jenis Mutasi</label>
                    <select name="jenis_mutasi" id="jenis_mutasi" required
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-blue-600 focus:outline-none bg-white">
                        <option value="Masuk" {{ old('jenis_mutasi') == 'Masuk' ? 'selected' : '' }}>Barang Masuk (Restock / Pengadaan)</option>
                        <option value="Keluar" {{ old('jenis_mutasi') == 'Keluar' ? 'selected' : '' }}>Barang Keluar (Distribusi / Penjualan)</option>
                        <option value="Penyesuaian" {{ old('jenis_mutasi') == 'Penyesuaian' ? 'selected' : '' }}>Penyesuaian Stok (Stock Opname)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2" id="label_jumlah">Jumlah Unit</label>
                    <input type="number" name="jumlah" id="jumlah_mutasi" min="{{ old('jenis_mutasi') === 'Penyesuaian' ? 0 : 1 }}"
                        value="{{ old('jumlah') }}" required placeholder="0"
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-blue-600 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Keterangan /
                        Alasan</label>
                    <input type="text" name="keterangan" value="{{ old('keterangan') }}" placeholder="Cth: Masuk dari PT Mitra Teknik"
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-blue-600 focus:outline-none">
                </div>
                <div class="md:col-span-2">
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg text-sm transition shadow-md shadow-blue-600/20">
                        Proses Mutasi Stok
                    </button>
                </div>
            </form>
        </div>

        <!-- Histori Mutasi -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100">
                <h3 class="font-bold text-slate-800 text-base">Histori Pergerakan Barang Gudang</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr
                            class="bg-slate-50 border-b border-slate-100 text-slate-500 font-semibold text-xs uppercase tracking-wider">
                            <th class="py-3 px-6">ID Mutasi</th>
                            <th class="py-3 px-6">Waktu</th>
                            <th class="py-3 px-6">Produk</th>
                            <th class="py-3 px-6">Jenis</th>
                            <th class="py-3 px-6">Jumlah</th>
                            <th class="py-3 px-6">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($mutasis as $m)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-4 px-6 font-mono font-medium text-slate-900 whitespace-nowrap">{{ $m->id_mutasi }}</td>
                                <td class="py-4 px-6 text-slate-500 whitespace-nowrap">{{ $m->tanggal_mutasi }}</td>
                                <td class="py-4 px-6 font-semibold text-slate-900">{{ $m->produk->nama_produk ?? '-' }}</td>
                                <td class="py-4 px-6">
                                    <span
                                        class="px-3 py-1 rounded-full text-xs font-semibold 
                                {{ $m->jenis_mutasi == 'Masuk' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($m->jenis_mutasi == 'Keluar' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-amber-50 text-amber-700 border border-amber-200') }}">
                                        {{ $m->jenis_mutasi }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 font-bold text-slate-900 whitespace-nowrap">{{ $m->jumlah }} unit</td>
                                <td class="py-4 px-6 text-slate-500">{{ $m->keterangan ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-6 text-center text-slate-400">Belum ada riwayat mutasi stok.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        const jenisMutasiSelect = document.getElementById('jenis_mutasi');
        const jumlahMutasiInput = document.getElementById('jumlah_mutasi');
        const labelJumlah = document.getElementById('label_jumlah');

        function sinkronkanMinJumlah() {
            if (jenisMutasiSelect.value === 'Penyesuaian') {
                jumlahMutasiInput.min = 0;
                labelJumlah.textContent = 'Stok Fisik Baru (Min. 0)';
            } else {
                jumlahMutasiInput.min = 1;
                labelJumlah.textContent = 'Jumlah Unit';
            }
        }

        jenisMutasiSelect.addEventListener('change', sinkronkanMinJumlah);
        sinkronkanMinJumlah();
    </script>
@endsection
