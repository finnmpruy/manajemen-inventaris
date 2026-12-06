<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-100 scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Pelanggan - Manajemen Inventaris</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="h-full font-sans antialiased text-slate-900">
    <div class="flex h-screen overflow-hidden">
        <!-- SIDEBAR KHUSUS PELANGGAN -->
        <aside class="w-72 bg-slate-900 text-slate-300 flex flex-col border-r border-slate-800 shadow-xl shrink-0">
            <div class="h-20 flex items-center px-6 bg-slate-950 border-b border-slate-800/80">
                <div class="flex items-center space-x-3">
                    <div
                        class="w-10 h-10 rounded-xl bg-indigo-600 flex items-center justify-center text-white font-bold text-lg shadow-md shadow-indigo-600/30">
                        PL
                    </div>
                    <div>
                        <h1 class="font-bold text-white text-sm tracking-wide">PORTAL PELANGGAN</h1>
                        <p class="text-xs text-slate-400">Layanan Pesanan Klien</p>
                    </div>
                </div>
            </div>

            <nav class="flex-1 px-4 py-6 overflow-y-auto space-y-1.5">
                <p class="px-4 text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2">Menu</p>
                <a href="#top-dashboard"
                    class="flex items-center px-4 py-3 rounded-xl text-sm font-medium bg-indigo-600 text-white shadow-lg shadow-indigo-600/20 transition">
                    Dashboard
                </a>
            </nav>

            <div class="p-4 bg-slate-950 border-t border-slate-800/80">
                <div class="flex items-center space-x-3 mb-3 overflow-hidden">
                    <div
                        class="w-9 h-9 rounded-full bg-slate-800 flex items-center justify-center font-bold text-indigo-400 text-sm border border-slate-700 shrink-0">
                        {{ strtoupper(substr(auth()->user()->name ?? 'P', 0, 1)) }}
                    </div>
                    <div class="truncate">
                        <p class="text-xs font-bold text-white truncate">{{ auth()->user()->name }}</p>
                        <p class="text-[11px] text-slate-400 truncate">{{ auth()->user()->email }}</p>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center justify-center py-2 px-3 rounded-lg bg-rose-500/10 hover:bg-rose-500/20 text-rose-400 text-xs font-semibold transition border border-rose-500/20">
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden bg-slate-100">
            <header
                class="h-20 bg-white border-b border-slate-200 px-6 lg:px-8 flex items-center justify-between shrink-0">
                <div>
                    <h2 class="text-lg font-bold text-slate-800">Dashboard Pelanggan</h2>
                    <p class="text-xs text-slate-500">
                        {{ auth()->user()->name }} • Role: Pelanggan
                    </p>
                </div>
                <span
                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                    Pelanggan
                </span>
            </header>

            <main id="top-dashboard" class="flex-1 overflow-y-auto p-6 lg:p-8 space-y-6">
                <!-- Notifikasi Sukses (Hilang Otomatis 3 Detik) -->
                @if (session('success'))
                    <div id="flash-alert"
                        class="px-4 py-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium flex items-center justify-between transition-opacity duration-500">
                        <span>{{ session('success') }}</span>
                        <button type="button" onclick="tutupAlert()"
                            class="text-emerald-600 hover:text-emerald-900 font-bold text-base leading-none ml-4">×</button>
                    </div>
                @endif

                <!-- Notifikasi Error Validasi -->
                @if ($errors->any())
                    <div id="error-alert"
                        class="px-4 py-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm flex items-start justify-between">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" onclick="document.getElementById('error-alert').remove()"
                            class="text-rose-600 hover:text-rose-900 font-bold text-base leading-none ml-4">×</button>
                    </div>
                @endif

                <!-- Ringkasan Singkat -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="bg-white p-5 rounded-xl border border-slate-200">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Produk Katalog</p>
                        <p class="text-2xl font-bold text-slate-900 mt-1">{{ $produks->count() }}</p>
                    </div>
                    <div class="bg-white p-5 rounded-xl border border-slate-200">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Pesanan</p>
                        <p class="text-2xl font-bold text-indigo-600 mt-1">{{ $pesanans->count() }}</p>
                    </div>
                    <div class="bg-white p-5 rounded-xl border border-slate-200">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Menunggu Konfirmasi</p>
                        <p class="text-2xl font-bold text-amber-600 mt-1">
                            {{ $pesanans->where('status_pesanan', 'Pending')->count() }}</p>
                    </div>
                </div>

                <!-- Form Pengajuan Pesanan -->
                <section class="bg-white rounded-xl border border-slate-200 p-6">
                    <h2 class="text-sm font-bold text-slate-900 mb-4">Ajukan Pesanan Barang</h2>
                    <form action="{{ route('pelanggan.pesanan.store') }}" method="POST"
                        class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                        @csrf
                        <div class="md:col-span-2">
                            <label for="id_produk" class="block text-xs font-semibold text-slate-600 mb-1.5">Pilih
                                Produk</label>
                            <select name="id_produk" id="id_produk" required
                                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20">
                                <option value="">-- Pilih Produk --</option>
                                @foreach ($produks as $produk)
                                    <option value="{{ $produk->id_produk }}" data-stok="{{ $produk->stok }}"
                                        {{ old('id_produk') == $produk->id_produk ? 'selected' : '' }}
                                        {{ $produk->stok <= 0 ? 'disabled' : '' }}>
                                        {{ $produk->id_produk }} - {{ $produk->nama_produk }} (Rp
                                        {{ number_format($produk->harga, 0, ',', '.') }} | Stok: {{ $produk->stok }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="jumlah" class="block text-xs font-semibold text-slate-600 mb-1.5">Jumlah
                                (Unit)</label>
                            <input type="number" name="jumlah" id="jumlah" min="1"
                                value="{{ old('jumlah', 1) }}" required
                                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20">
                        </div>

                        <div>
                            <button type="submit"
                                class="w-full py-2.5 px-4 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition">
                                Kirim Pesanan
                            </button>
                        </div>

                        <div class="md:col-span-4">
                            <label for="catatan" class="block text-xs font-semibold text-slate-600 mb-1.5">Catatan
                                (Opsional)</label>
                            <input type="text" name="catatan" id="catatan" value="{{ old('catatan') }}"
                                placeholder="Contoh: Kirim ke gudang proyek tahap 2..."
                                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20">
                        </div>
                    </form>
                </section>

                <!-- Katalog Produk & Ketersediaan Stok -->
                <section class="bg-white rounded-xl border border-slate-200 overflow-hidden">
                    <div
                        class="px-6 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <h2 class="text-sm font-bold text-slate-900">Katalog Produk & Ketersediaan Stok</h2>
                        <input type="text" id="cari-produk" placeholder="Cari produk..."
                            class="rounded-lg border border-slate-300 px-3.5 py-1.5 text-xs w-full sm:w-60 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20">
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr
                                    class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    <th class="py-3 px-5">Kode</th>
                                    <th class="py-3 px-5">Nama Produk</th>
                                    <th class="py-3 px-5">Kategori</th>
                                    <th class="py-3 px-5">Spesifikasi</th>
                                    <th class="py-3 px-5">Harga</th>
                                    <th class="py-3 px-5">Stok</th>
                                    <th class="py-3 px-5">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse ($produks as $produk)
                                    @php
                                        if ($produk->stok <= 0) {
                                            $statusLabel = 'Habis';
                                            $badgeClass = 'bg-rose-50 text-rose-700 border border-rose-200';
                                        } elseif ($produk->stok <= $produk->stok_minimum) {
                                            $statusLabel = 'Stok Minimum';
                                            $badgeClass = 'bg-amber-50 text-amber-700 border border-amber-200';
                                        } else {
                                            $statusLabel = 'Aman';
                                            $badgeClass = 'bg-emerald-50 text-emerald-700 border border-emerald-200';
                                        }
                                    @endphp
                                    <tr class="baris-produk hover:bg-slate-50"
                                        data-search="{{ strtolower($produk->id_produk . ' ' . $produk->nama_produk . ' ' . $produk->kategori . ' ' . ($produk->spesifikasi ?? '')) }}">
                                        <td class="py-3.5 px-5 font-mono text-xs font-semibold text-slate-700">
                                            {{ $produk->id_produk }}</td>
                                        <td class="py-3.5 px-5 font-semibold text-slate-900">
                                            {{ $produk->nama_produk }}</td>
                                        <td class="py-3.5 px-5 text-slate-600">{{ $produk->kategori }}</td>
                                        <td class="py-3.5 px-5 text-slate-500 text-xs">
                                            {{ $produk->spesifikasi ?? '-' }}</td>
                                        <td class="py-3.5 px-5 font-medium text-slate-800 whitespace-nowrap">Rp
                                            {{ number_format($produk->harga, 0, ',', '.') }}</td>
                                        <td class="py-3.5 px-5 font-semibold text-slate-800">{{ $produk->stok }}</td>
                                        <td class="py-3.5 px-5 whitespace-nowrap">
                                            <span
                                                class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $badgeClass }}">
                                                {{ $statusLabel }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="py-6 text-center text-slate-400 text-sm">Belum ada
                                            data produk di katalog.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- Riwayat Pesanan Saya -->
                <section class="bg-white rounded-xl border border-slate-200 overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-200">
                        <h2 class="text-sm font-bold text-slate-900">Riwayat Pesanan Saya</h2>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr
                                    class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    <th class="py-3 px-5">ID Pesanan</th>
                                    <th class="py-3 px-5">Tanggal</th>
                                    <th class="py-3 px-5">Produk</th>
                                    <th class="py-3 px-5">Jumlah</th>
                                    <th class="py-3 px-5">Total Harga</th>
                                    <th class="py-3 px-5">Status</th>
                                    <th class="py-3 px-5">Catatan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse ($pesanans as $pesanan)
                                    @php
                                        $statusColor = match ($pesanan->status_pesanan) {
                                            'Approved',
                                            'Shipped',
                                            'Completed'
                                                => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                                            'Rejected' => 'bg-rose-50 text-rose-700 border border-rose-200',
                                            default => 'bg-amber-50 text-amber-700 border border-amber-200',
                                        };
                                    @endphp
                                    <tr class="hover:bg-slate-50">
                                        <td class="py-3.5 px-5 font-mono text-xs font-semibold text-slate-700">
                                            {{ $pesanan->id_pesanan }}</td>
                                        <td class="py-3.5 px-5 text-slate-600 whitespace-nowrap">
                                            {{ $pesanan->tanggal_pesanan }}</td>
                                        <td class="py-3.5 px-5 font-semibold text-slate-900">
                                            {{ $pesanan->produk->nama_produk ?? $pesanan->id_produk }}</td>
                                        <td class="py-3.5 px-5 font-semibold text-slate-800">{{ $pesanan->jumlah }}
                                        </td>
                                        <td class="py-3.5 px-5 font-medium text-slate-800 whitespace-nowrap">Rp
                                            {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                                        <td class="py-3.5 px-5 whitespace-nowrap">
                                            <span
                                                class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $statusColor }}">
                                                {{ $pesanan->status_pesanan }}
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-5 text-slate-500 text-xs">{{ $pesanan->catatan ?? '-' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="py-6 text-center text-slate-400 text-sm">Kamu belum
                                            pernah mengajukan pesanan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            </main>
        </div>
    </div>

    <script>
        // Auto-dismiss alert setelah 3 detik
        const flashAlert = document.getElementById('flash-alert');

        function tutupAlert() {
            if (!flashAlert) return;
            flashAlert.classList.add('opacity-0');
            setTimeout(() => flashAlert.remove(), 500);
        }
        if (flashAlert) {
            setTimeout(tutupAlert, 3000);
        }

        // Batas maksimal input jumlah sesuai stok produk terpilih
        const produkSelect = document.getElementById('id_produk');
        const jumlahInput = document.getElementById('jumlah');

        function sinkronkanBatasStok() {
            const selectedOption = produkSelect.options[produkSelect.selectedIndex];
            const stok = selectedOption ? parseInt(selectedOption.getAttribute('data-stok'), 10) : NaN;

            if (!Number.isNaN(stok) && stok > 0) {
                jumlahInput.max = stok;
                if (parseInt(jumlahInput.value, 10) > stok) {
                    jumlahInput.value = stok;
                }
            } else {
                jumlahInput.removeAttribute('max');
            }
        }

        produkSelect.addEventListener('change', sinkronkanBatasStok);
        sinkronkanBatasStok();

        // Pencarian cepat produk di katalog
        const cariInput = document.getElementById('cari-produk');
        const barisProduks = document.querySelectorAll('.baris-produk');

        cariInput.addEventListener('input', () => {
            const keyword = cariInput.value.toLowerCase().trim();
            barisProduks.forEach((baris) => {
                const teks = baris.getAttribute('data-search') || '';
                baris.style.display = teks.includes(keyword) ? '' : 'none';
            });
        });
    </script>
</body>

</html>
