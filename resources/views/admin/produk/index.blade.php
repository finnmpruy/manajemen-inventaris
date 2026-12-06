@extends('admin.layouts.app')

@section('title', 'Master Produk')
@section('header-title', 'Master Data Produk & Inventaris')

@section('content')
    <div class="space-y-6">
        <!-- Notifikasi Sukses (Hilang Otomatis 3 Detik) -->
        @if (session('success'))
            <div id="flash-alert"
                class="px-4 py-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium flex items-center justify-between transition-opacity duration-500">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="tutupAlert()"
                    class="text-emerald-600 hover:text-emerald-900 font-bold text-base leading-none ml-4">×</button>
            </div>
        @endif

        <!-- Notifikasi Error Validasi / Hapus -->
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

        <!-- Form Tambah Produk -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6">
            <h3 class="font-bold text-slate-800 text-base mb-4">Tambah Produk Baru (DataStore D1)</h3>
            <form action="{{ route('admin.produk.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">ID Produk</label>
                    <input type="text" name="id_produk" value="{{ old('id_produk') }}" required
                        placeholder="Cth: PRD-002"
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-blue-600 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Nama Produk</label>
                    <input type="text" name="nama_produk" value="{{ old('nama_produk') }}" required
                        placeholder="Nama barang industri"
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-blue-600 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Kategori</label>
                    <input type="text" name="kategori" value="{{ old('kategori') }}" required
                        placeholder="Mechanical / Electrical"
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-blue-600 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Harga (IDR)</label>
                    <input type="number" name="harga" value="{{ old('harga', 0) }}" min="0" step="any"
                        required placeholder="0"
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-blue-600 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Stok Awal</label>
                    <input type="number" name="stok" value="{{ old('stok', 0) }}" min="0" required
                        placeholder="0"
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-blue-600 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Batas Stok
                        Minimum</label>
                    <input type="number" name="stok_minimum" value="{{ old('stok_minimum', 0) }}" min="0" required
                        placeholder="0"
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-blue-600 focus:outline-none">
                </div>
                <div class="md:col-span-3">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Spesifikasi
                        Teknis</label>
                    <textarea name="spesifikasi" rows="2" placeholder="Rincian teknis barang..."
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-blue-600 focus:outline-none">{{ old('spesifikasi') }}</textarea>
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
                            <th class="py-3 px-6">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse ($produks as $p)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-4 px-6 font-mono font-medium text-slate-900">{{ $p->id_produk }}</td>
                                <td class="py-4 px-6 font-semibold text-slate-900">{{ $p->nama_produk }}</td>
                                <td class="py-4 px-6">
                                    <span
                                        class="px-2.5 py-1 rounded-md text-xs font-medium bg-slate-100 text-slate-700">{{ $p->kategori }}</span>
                                </td>
                                <td class="py-4 px-6 whitespace-nowrap">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                                <td class="py-4 px-6 font-bold text-slate-900">{{ $p->stok }}</td>
                                <td class="py-4 px-6 text-slate-500">{{ $p->stok_minimum }}</td>
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <button type="button" onclick="bukaModalEdit(this)" data-id="{{ $p->id_produk }}"
                                            data-nama="{{ $p->nama_produk }}" data-kategori="{{ $p->kategori }}"
                                            data-spesifikasi="{{ $p->spesifikasi ?? '' }}"
                                            data-harga="{{ $p->harga }}" data-stok="{{ $p->stok }}"
                                            data-min="{{ $p->stok_minimum }}"
                                            class="px-3 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 text-xs font-semibold transition">
                                            Edit
                                        </button>

                                        <form action="{{ route('admin.produk.destroy', $p->id_produk) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus produk {{ $p->id_produk }} - {{ $p->nama_produk }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-semibold transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-slate-400 text-sm">Belum ada data produk
                                    di katalog.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Edit Master Produk -->
    <div id="modal-edit-produk" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Edit Master Produk</h3>
                    <p id="edit-kode-label" class="text-xs text-slate-500 font-mono"></p>
                </div>
                <button type="button" onclick="tutupModalEdit()"
                    class="text-slate-400 hover:text-slate-700 text-xl leading-none">×</button>
            </div>

            <form id="form-edit-produk" method="POST" class="p-6 space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="edit_nama_produk" class="block text-xs font-semibold text-slate-600 mb-1">Nama
                            Produk</label>
                        <input type="text" name="nama_produk" id="edit_nama_produk" required
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label for="edit_kategori"
                            class="block text-xs font-semibold text-slate-600 mb-1">Kategori</label>
                        <input type="text" name="kategori" id="edit_kategori" required
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label for="edit_harga" class="block text-xs font-semibold text-slate-600 mb-1">Harga
                            (IDR)</label>
                        <input type="number" name="harga" id="edit_harga" min="0" step="any" required
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:border-blue-500">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="edit_stok" class="block text-xs font-semibold text-slate-600 mb-1">Stok</label>
                            <input type="number" name="stok" id="edit_stok" min="0" required
                                class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:border-blue-500">
                        </div>
                        <div>
                            <label for="edit_stok_minimum" class="block text-xs font-semibold text-slate-600 mb-1">Min.
                                Stok</label>
                            <input type="number" name="stok_minimum" id="edit_stok_minimum" min="0" required
                                class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:border-blue-500">
                        </div>
                    </div>
                </div>

                <div>
                    <label for="edit_spesifikasi" class="block text-xs font-semibold text-slate-600 mb-1">Spesifikasi
                        Teknis</label>
                    <textarea name="spesifikasi" id="edit_spesifikasi" rows="3"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:border-blue-500"></textarea>
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" onclick="tutupModalEdit()"
                        class="px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold transition">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const modalEdit = document.getElementById('modal-edit-produk');
        const formEdit = document.getElementById('form-edit-produk');

        function bukaModalEdit(btn) {
            const id = btn.getAttribute('data-id');
            formEdit.action = `/admin/produk/${encodeURIComponent(id)}`;
            document.getElementById('edit-kode-label').textContent = `Kode Produk: ${id}`;
            document.getElementById('edit_nama_produk').value = btn.getAttribute('data-nama') || '';
            document.getElementById('edit_kategori').value = btn.getAttribute('data-kategori') || '';
            document.getElementById('edit_spesifikasi').value = btn.getAttribute('data-spesifikasi') || '';
            document.getElementById('edit_harga').value = btn.getAttribute('data-harga') || 0;
            document.getElementById('edit_stok').value = btn.getAttribute('data-stok') || 0;
            document.getElementById('edit_stok_minimum').value = btn.getAttribute('data-min') || 0;

            modalEdit.classList.remove('hidden');
            modalEdit.classList.add('flex');
        }

        function tutupModalEdit() {
            modalEdit.classList.add('hidden');
            modalEdit.classList.remove('flex');
        }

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
@endsection
