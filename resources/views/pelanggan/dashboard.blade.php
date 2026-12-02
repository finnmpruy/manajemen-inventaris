<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pelanggan - Manajemen Inventaris</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">
    <!-- Header -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div>
                <h1 class="text-lg font-extrabold text-slate-900">Portal Pelanggan</h1>
                <p class="text-xs text-slate-500">
                    Login sebagai: <span class="font-semibold text-slate-700">{{ auth()->user()->name }}</span> ({{ auth()->user()->email }})
                </p>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-2 text-xs font-bold rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100 border border-rose-200 transition">
                    Logout
                </button>
            </form>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        <!-- Notifikasi Sukses -->
        @if (session('success'))
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        <!-- Notifikasi Error Validasi -->
        @if ($errors->any())
            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Ringkasan -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Produk Katalog</p>
                <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ $produks->count() }}</p>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Pesanan Saya</p>
                <p class="text-3xl font-extrabold text-indigo-600 mt-1">{{ $pesanans->count() }}</p>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Pesanan Menunggu (Pending)</p>
                <p class="text-3xl font-extrabold text-amber-600 mt-1">{{ $pesanans->where('status_pesanan', 'Pending')->count() }}</p>
            </div>
        </div>

        <!-- Form Pengajuan Pesanan -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6">
            <h2 class="text-base font-bold text-slate-800 mb-4">Ajukan Pesanan / Permintaan Barang</h2>
            <form action="{{ route('pelanggan.pesanan.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                @csrf
                <div class="md:col-span-2">
                    <label for="id_produk" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Pilih Produk</label>
                    <select name="id_produk" id="id_produk" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">-- Pilih Produk dari Katalog --</option>
                        @foreach ($produks as $produk)
                            <option value="{{ $produk->id_produk }}" {{ old('id_produk') == $produk->id_produk ? 'selected' : '' }} {{ $produk->stok <= 0 ? 'disabled' : '' }}>
                                {{ $produk->id_produk }} - {{ $produk->nama_produk }} (Rp {{ number_format($produk->harga, 0, ',', '.') }} | Stok: {{ $produk->stok }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="jumlah" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Jumlah (Unit)</label>
                    <input type="number" name="jumlah" id="jumlah" min="1" value="{{ old('jumlah', 1) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold transition">
                        Kirim Pesanan
                    </button>
                </div>

                <div class="md:col-span-4">
                    <label for="catatan" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Catatan Tambahan (Opsional)</label>
                    <input type="text" name="catatan" id="catatan" value="{{ old('catatan') }}" placeholder="Contoh: Kirim ke gudang proyek tahap 2..." class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </form>
        </div>

        <!-- Katalog Produk -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6">
            <h2 class="text-base font-bold text-slate-800 mb-4">Katalog Produk & Status Stok</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 text-xs font-bold uppercase tracking-wider text-slate-400">
                            <th class="py-3 px-4">Kode</th>
                            <th class="py-3 px-4">Nama Produk</th>
                            <th class="py-3 px-4">Kategori</th>
                            <th class="py-3 px-4">Spesifikasi</th>
                            <th class="py-3 px-4">Harga</th>
                            <th class="py-3 px-4">Stok</th>
                            <th class="py-3 px-4">Status Stok</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($produks as $produk)
                            @php
                                if ($produk->stok <= 0) {
                                    $statusLabel = 'Habis';
                                    $badgeClass = 'bg-rose-100 text-rose-700';
                                } elseif ($produk->stok <= $produk->stok_minimum) {
                                    $statusLabel = 'Stok Minimum';
                                    $badgeClass = 'bg-amber-100 text-amber-700';
                                } else {
                                    $statusLabel = 'Aman';
                                    $badgeClass = 'bg-emerald-100 text-emerald-700';
                                }
                            @endphp
                            <tr class="hover:bg-slate-50">
                                <td class="py-3 px-4 font-mono font-semibold text-slate-700">{{ $produk->id_produk }}</td>
                                <td class="py-3 px-4 font-semibold text-slate-900">{{ $produk->nama_produk }}</td>
                                <td class="py-3 px-4 text-slate-600">{{ $produk->kategori }}</td>
                                <td class="py-3 px-4 text-slate-500">{{ $produk->spesifikasi ?? '-' }}</td>
                                <td class="py-3 px-4 font-semibold text-slate-800">Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                                <td class="py-3 px-4 font-bold text-slate-800">{{ $produk->stok }}</td>
                                <td class="py-3 px-4">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $badgeClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-6 text-center text-slate-400">Belum ada data produk di katalog.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Riwayat Pesanan Pelanggan -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6">
            <h2 class="text-base font-bold text-slate-800 mb-4">Riwayat Pesanan Saya</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 text-xs font-bold uppercase tracking-wider text-slate-400">
                            <th class="py-3 px-4">ID Pesanan</th>
                            <th class="py-3 px-4">Tanggal</th>
                            <th class="py-3 px-4">Produk</th>
                            <th class="py-3 px-4">Jumlah</th>
                            <th class="py-3 px-4">Total Harga</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($pesanans as $pesanan)
                            @php
                                $statusColor = match($pesanan->status_pesanan) {
                                    'Approved', 'Shipped' => 'bg-emerald-100 text-emerald-700',
                                    'Rejected' => 'bg-rose-100 text-rose-700',
                                    default => 'bg-amber-100 text-amber-700',
                                };
                            @endphp
                            <tr class="hover:bg-slate-50">
                                <td class="py-3 px-4 font-mono font-semibold text-slate-700">{{ $pesanan->id_pesanan }}</td>
                                <td class="py-3 px-4 text-slate-600">{{ $pesanan->tanggal_pesanan }}</td>
                                <td class="py-3 px-4 font-semibold text-slate-900">{{ $pesanan->produk->nama_produk ?? $pesanan->id_produk }}</td>
                                <td class="py-3 px-4 font-bold text-slate-800">{{ $pesanan->jumlah }}</td>
                                <td class="py-3 px-4 font-semibold text-slate-800">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                                <td class="py-3 px-4">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $statusColor }}">
                                        {{ $pesanan->status_pesanan }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-slate-500">{{ $pesanan->catatan ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-6 text-center text-slate-400">Kamu belum pernah mengajukan pesanan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>