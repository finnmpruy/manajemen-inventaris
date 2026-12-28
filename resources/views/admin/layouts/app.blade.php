<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-100">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Admin Logistik Industri</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="h-full font-sans antialiased text-slate-900">
    <div class="flex h-screen overflow-hidden">

        <!-- SIDEBAR PROFESIONAL -->
        <aside class="w-72 bg-slate-900 text-slate-300 flex flex-col border-r border-slate-800 shadow-xl">
            <!-- Brand Logo Header -->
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

            <!-- Navigation Menu -->
            <nav class="flex-1 px-4 py-6 overflow-y-auto space-y-6">
                <!-- Grup 1: Ringkasan -->
                <div>
                    <p class="px-4 text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2">Ringkasan</p>
                    <a href="{{ route('admin.dashboard') }}"
                        class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20' : 'hover:bg-slate-800/60 text-slate-400 hover:text-white' }}">
                        <span>📊</span>
                        <span>Dashboard</span>
                    </a>
                </div>

                <!-- Grup 2: Inventaris & Gudang -->
                <div class="space-y-1.5">
                    <p class="px-4 text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2">Inventaris &
                        Gudang</p>

                    <a href="{{ route('admin.produk.index') }}"
                        class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.produk.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20' : 'hover:bg-slate-800/60 text-slate-400 hover:text-white' }}">
                        <span>📦</span>
                        <span>Master Produk</span>
                    </a>

                    <a href="{{ route('admin.mutasi.index') }}"
                        class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.mutasi.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20' : 'hover:bg-slate-800/60 text-slate-400 hover:text-white' }}">
                        <span>🔄</span>
                        <span>Mutasi Barang</span>
                    </a>
                    <a href="{{ route('admin.pengadaan.index') }}"
                        class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.pengadaan.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20' : 'text-slate-400 hover:bg-slate-800/60 hover:text-white' }}">
                        <span>📋</span>
                        <span>Pengadaan / PO</span>
                    </a>
                </div>

                <!-- Grup 3: Transaksi Pelanggan -->
                <div class="space-y-1.5">
                    <p class="px-4 text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2">Transaksi
                        Pelanggan</p>

                    <a href="{{ route('admin.pesanan.index') }}"
                        class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.pesanan.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20' : 'hover:bg-slate-800/60 text-slate-400 hover:text-white' }}">
                        <span>🛒</span>
                        <span>Pesanan Pelanggan</span>
                    </a>
                </div>

            </nav>

            <!-- User Session Footer di Sidebar -->
            <div class="p-4 bg-slate-950 border-t border-slate-800/80">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center space-x-3 overflow-hidden">
                        <div
                            class="w-9 h-9 rounded-full bg-slate-800 flex items-center justify-center font-bold text-blue-400 text-sm border border-slate-700">
                            {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                        </div>
                        <div class="truncate">
                            <p class="text-xs font-bold text-white truncate">
                                {{ Auth::user()->name ?? 'Administrator' }}
                            </p>
                            <p class="text-[11px] text-slate-400 truncate">{{ Auth::user()->email ?? '-' }}</p>
                        </div>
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

        <!-- MAIN CONTENT AREA -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden bg-slate-100">
            <!-- Top Header -->
            <header
                class="h-20 bg-white border-b border-slate-200 px-8 flex items-center justify-between shadow-xs z-10">
                <div>
                    <h2 class="text-lg font-bold text-slate-800">@yield('header-title')</h2>
                    <p class="text-xs text-slate-500">Sistem Informasi Manajemen Supply Chain & Inventaris</p>
                </div>
                <div class="flex items-center space-x-4">
                    <span
                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        ● Live Server Active
                    </span>
                </div>
            </header>

            <!-- Page Body -->
            <main class="flex-1 overflow-y-auto p-8">
                @if (session('success'))
                    <div id="flash-alert"
                        class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm shadow-xs flex items-center justify-between transition-opacity duration-500">
                        <div class="flex items-center space-x-3">
                            <span class="text-emerald-500 font-bold">✓</span>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button" onclick="const el=document.getElementById('flash-alert');if(el)el.remove();"
                            class="text-emerald-600 hover:text-emerald-900 font-bold text-base leading-none ml-4">×</button>
                    </div>
                    <script>
                        setTimeout(() => {
                            const el = document.getElementById('flash-alert');
                            if (!el) return;
                            el.classList.add('opacity-0');
                            setTimeout(() => el.remove(), 500);
                        }, 4000);
                    </script>
                @endif

                @if ($errors->any())
                    <div
                        class="mb-6 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl text-sm shadow-xs">
                        <p class="font-bold mb-1">Terjadi Kesalahan Validasi:</p>
                        <ul class="list-disc pl-4 space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>

</html>
