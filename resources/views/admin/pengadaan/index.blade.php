<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-100">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Pengadaan / PO - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="h-full font-sans antialiased text-slate-900">
    <div class="flex h-screen overflow-hidden">
        <!-- SIDEBAR ADMIN -->
        <aside class="w-72 bg-slate-900 text-slate-300 flex flex-col border-r border-slate-800 shadow-xl shrink-0">
            <div class="h-20 flex items-center px-6 bg-slate-950 border-b border-slate-800/80">
                <div class="flex items-center space-x-3">
                    <div
                        class="w-10 h-10 rounded-xl bg-blue-600 flex items-center justify-center text-white font-bold text-lg shadow-md shadow-blue-600/30">
                        MI
                    </div>
                    <div>
                        <h1 class="font-bold text-white text-sm tracking-wide">LOGISTIK INDUSTRI</h1>
                        <p class="text-xs text-slate-400">Panel Admin & Gudang</p>
                    </div>
                </div>
            </div>

            <nav class="flex-1 px-4 py-6 overflow-y-auto space-y-6">
                <div>
                    <p class="px-4 text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2">Ringkasan</p>
                    <a href="{{ route('admin.dashboard') }}"
                        class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-medium text-slate-400 hover:bg-slate-800/60 hover:text-white transition">
                        <span>📊</span>
                        <span>Dashboard</span>
                    </a>
                </div>

                <div>
                    <p class="px-4 text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2">Inventaris &
                        Gudang</p>
                    <div class="space-y-1.5">
                        <a href="{{ route('admin.produk.index') }}"
                            class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-medium text-slate-400 hover:bg-slate-800/60 hover:text-white transition">
                            <span>📦</span>
                            <span>Master Produk</span>
                        </a>
                        <a href="{{ route('admin.mutasi.index') }}"
                            class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-medium text-slate-400 hover:bg-slate-800/60 hover:text-white transition">
                            <span>🔄</span>
                            <span>Mutasi Barang</span>
                        </a>
                        <a href="{{ route('admin.pengadaan.index') }}"
                            class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-medium bg-blue-600 text-white shadow-lg shadow-blue-600/20 transition">
                            <span>📋</span>
                            <span>Pengadaan / PO</span>
                        </a>
                    </div>
                </div>

                <div>
                    <p class="px-4 text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2">Transaksi
                        Pelanggan</p>
                    <a href="{{ route('admin.pesanan.index') }}"
                        class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-medium text-slate-400 hover:bg-slate-800/60 hover:text-white transition">
                        <span>🛒</span>
                        <span>Pesanan Pelanggan</span>
                    </a>
                </div>
            </nav>

            <div class="p-4 bg-slate-950 border-t border-slate-800/80">
                <div class="flex items-center space-x-3 mb-3 overflow-hidden">
                    <div
                        class="w-9 h-9 rounded-full bg-slate-800 flex items-center justify-center font-bold text-blue-400 text-sm border border-slate-700 shrink-0">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="truncate">
                        <p class="text-xs font-bold text-white truncate">{{ auth()->user()->name ?? 'Admin Logistik' }}
                        </p>
                        <p class="text-[11px] text-slate-400 truncate">{{ auth()->user()->email ?? '' }}</p>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center justify-center space-x-2 py-2 px-3 rounded-lg bg-rose-500/10 hover:bg-rose-500/20 text-rose-400 text-xs font-semibold transition border border-rose-500/20">
                        <span>🚪</span>
                        <span>Keluar Sistem</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden bg-slate-100">
            <header
                class="h-20 bg-white border-b border-slate-200 px-6 lg:px-8 flex items-center justify-between shrink-0">
                <div>
                    <h2 class="text-lg font-bold text-slate-800">Pengajuan Pengadaan / PO</h2>
                    <p class="text-xs text-slate-500">Buat pengajuan pengadaan ke vendor untuk diteruskan ke persetujuan
                        & PO.</p>
                </div>
                <span
                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    ● Live Server Active
                </span>
            </header>

            <main class="flex-1 overflow-y-auto p-6 lg:p-8 space-y-6">
                <!-- Alert Sukses (3 detik) -->
                @if (session('success'))
                    <div id="flash-alert"
                        class="px-4 py-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium flex items-center justify-between transition-opacity duration-500">
                        <span>{{ session('success') }}</span>
                        <button type="button" onclick="tutupAlert()"
                            class="text-emerald-600 hover:text-emerald-900 font-bold text-base leading-none ml-4">×</button>
                    </div>
                @endif

                <!-- Error Validasi -->
                @if ($errors->any())
                    <div class="px-4 py-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Referensi Barang Stok Minimum / Habis -->
                <section class="bg-white rounded-xl border border-slate-200 overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-200">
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
                                        <td class="py-3 px-5 font-mono text-xs font-semibold text-slate-700">
                                            {{ $item->id_produk }}</td>
                                        <td class="py-3 px-5 font-semibold text-slate-900">{{ $item->nama_produk }}
                                        </td>
                                        <td class="py-3 px-5 font-semibold text-slate-800">{{ $item->stok }}</td>
                                        <td class="py-3 px-5 text-slate-600">{{ $item->stok_minimum }}</td>
                                        <td class="py-3 px-5">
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
                <section class="bg-white rounded-xl border border-slate-200 p-6">
                    <h3 class="text-sm font-bold text-slate-900 mb-4">Form Pengajuan Pengadaan Baru</h3>
                    <form action="{{ route('admin.pengadaan.store') }}" method="POST"
                        class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
                        @csrf
                        <div>
                            <label for="id_vendor" class="block text-xs font-semibold text-slate-600 mb-1.5">Pilih
                                Vendor</label>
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
                            <label for="id_produk" class="block text-xs font-semibold text-slate-600 mb-1.5">Pilih
                                Produk</label>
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
                            <label for="jumlah" class="block text-xs font-semibold text-slate-600 mb-1.5">Jumlah
                                Unit</label>
                            <input type="number" name="jumlah" id="jumlah" min="1"
                                value="{{ old('jumlah', 10) }}" required
                                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        </div>

                        <div>
                            <label for="tanggal_pengadaan"
                                class="block text-xs font-semibold text-slate-600 mb-1.5">Tanggal Pengadaan</label>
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
                <section class="bg-white rounded-xl border border-slate-200 overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-200">
                        <h3 class="text-sm font-bold text-slate-900">Daftar Pengajuan Pengadaan & Penerimaan PO</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr
                                    class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    <th class="py-3 px-5">ID Pengadaan</th>
                                    <th class="py-3 px-5">Nomor PO</th>
                                    <th class="py-3 px-5">Vendor</th>
                                    <th class="py-3 px-5">Produk & Jumlah</th>
                                    <th class="py-3 px-5">Tanggal</th>
                                    <th class="py-3 px-5">Persetujuan</th>
                                    <th class="py-3 px-5">Status PO</th>
                                    <th class="py-3 px-5">Surat Jalan & Faktur</th>
                                    <th class="py-3 px-5">Penerimaan</th>
                                    <th class="py-3 px-5">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse ($pengadaans as $pgd)
                                    <tr>
                                        <td class="py-3.5 px-5 font-mono text-xs font-semibold text-slate-700">
                                            {{ $pgd->id_pengadaan }}</td>
                                        <td class="py-3.5 px-5 font-mono text-xs text-slate-700">
                                            {{ $pgd->nomor_po ?? '-' }}</td>
                                        <td class="py-3.5 px-5 font-semibold text-slate-900">
                                            {{ $pgd->vendor->nama_vendor ?? ($pgd->vendor->name ?? $pgd->id_vendor) }}
                                        </td>
                                        <td class="py-3.5 px-5 text-xs text-slate-700">
                                            @if ($pgd->produk)
                                                <div class="font-semibold text-slate-900">{{ $pgd->produk->nama_produk }}</div>
                                                <div class="text-slate-500">{{ $pgd->id_produk }} • {{ $pgd->jumlah ?? 0 }} unit</div>
                                            @else
                                                <span class="text-slate-400">Belum ditentukan</span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-5 text-slate-600 whitespace-nowrap">
                                            {{ $pgd->tanggal_pengadaan }}</td>
                                        <td class="py-3.5 px-5 text-slate-700">{{ $pgd->status_persetujuan ?? '-' }}
                                        </td>
                                        <td class="py-3.5 px-5 text-slate-700">{{ $pgd->status_po ?? '-' }}</td>
                                        <td class="py-3.5 px-5 text-xs text-slate-600">
                                            <div>SJ: <b>{{ $pgd->surat_jalan ?? '-' }}</b></div>
                                            <div>Faktur: <b>{{ $pgd->faktur ?? '-' }}</b></div>
                                        </td>
                                        <td class="py-3.5 px-5 text-xs">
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
                                        <td class="py-3.5 px-5">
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
                                            @elseif (($pgd->status_penerimaan ?? 'Belum Diterima') === 'Diterima')
                                                <span class="text-xs text-emerald-700 font-semibold">Stok Masuk</span>
                                            @else
                                                <span class="text-xs text-slate-400">Menunggu PO Completed</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="py-6 text-center text-slate-400 text-sm">Belum ada
                                            data pengajuan pengadaan.</td>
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
        const flashAlert = document.getElementById('flash-alert');

        function tutupAlert() {
            if (!flashAlert) return;
            flashAlert.classList.add('opacity-0');
            setTimeout(() => flashAlert.remove(), 500);
        }
        if (flashAlert) {
            setTimeout(tutupAlert, 3000);
        }
    </script>
</body>

</html>
