<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-100">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Supervisor Logistik</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="h-full font-sans antialiased text-slate-900">
    <div class="flex h-screen overflow-hidden">
        <!-- SIDEBAR SUPERVISOR -->
        <aside class="w-72 bg-slate-900 text-slate-300 flex flex-col border-r border-slate-800 shadow-xl">
            <div class="h-20 flex items-center px-6 bg-slate-950 border-b border-slate-800/80">
                <div class="flex items-center space-x-3">
                    <div
                        class="w-10 h-10 rounded-xl bg-emerald-600 flex items-center justify-center text-white font-bold text-lg shadow-md shadow-emerald-600/30">
                        SP
                    </div>
                    <div>
                        <h1 class="font-bold text-white text-sm tracking-wide">PANEL SUPERVISOR</h1>
                        <p class="text-xs text-slate-400">Laporan & Persetujuan</p>
                    </div>
                </div>
            </div>

            <nav class="flex-1 px-4 py-6 overflow-y-auto space-y-6">
                <div>
                    <p class="px-4 text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2">Ringkasan</p>
                    <a href="{{ route('supervisor.dashboard') }}"
                        class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-medium transition {{ request()->routeIs('supervisor.dashboard') ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-600/20' : 'hover:bg-slate-800/60 text-slate-400 hover:text-white' }}">
                        <span>📈</span>
                        <span>Grafik & Laporan</span>
                    </a>
                </div>

                <div class="space-y-1.5">
                    <p class="px-4 text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2">Pengadaan</p>
                    <a href="{{ route('supervisor.approval.index') }}"
                        class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-medium transition {{ request()->routeIs('supervisor.approval.*') ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-600/20' : 'hover:bg-slate-800/60 text-slate-400 hover:text-white' }}">
                        <span>✅</span>
                        <span>Persetujuan PO</span>
                    </a>
                </div>
            </nav>

            <div class="p-4 bg-slate-950 border-t border-slate-800/80">
                <div class="flex items-center space-x-3 mb-3 overflow-hidden">
                    <div
                        class="w-9 h-9 rounded-full bg-slate-800 flex items-center justify-center font-bold text-emerald-400 text-sm border border-slate-700">
                        {{ substr($userAktif->name ?? 'S', 0, 1) }}
                    </div>
                    <div class="truncate">
                        <p class="text-xs font-bold text-white truncate">{{ $userAktif->name ?? 'Supervisor' }}</p>
                        <p class="text-[11px] text-slate-400 truncate">{{ $userAktif->email ?? '-' }}</p>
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
            <header class="h-20 bg-white border-b border-slate-200 px-8 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-800">@yield('header-title')</h2>
                    <p class="text-xs text-slate-500">Monitoring & Evaluasi Logistik Industri • Role: Supervisor</p>
                </div>
                <span
                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    Supervisor Active
                </span>
            </header>

            <main class="flex-1 overflow-y-auto p-8">
                @if (session('success'))
                    <div
                        class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div
                        class="mb-6 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl text-sm">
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
