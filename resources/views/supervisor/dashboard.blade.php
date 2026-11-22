@extends('supervisor.layouts.app')

@section('title', 'Grafik & Laporan')
@section('header-title', 'Grafik Laporan Inventaris & Pengadaan')

@section('content')
    <div class="space-y-6">
        <!-- Ringkasan Angka -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Stok Aman</p>
                <p class="text-3xl font-extrabold text-emerald-600 mt-1">{{ $stokAman }}</p>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Stok Minimum</p>
                <p class="text-3xl font-extrabold text-amber-600 mt-1">{{ $stokMinimum }}</p>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Stok Habis</p>
                <p class="text-3xl font-extrabold text-rose-600 mt-1">{{ $stokHabis }}</p>
            </div>
        </div>

        <!-- Area Grafik -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
                <h3 class="font-bold text-slate-800 text-base mb-4">Grafik Status Stok Gudang</h3>
                <canvas id="grafikStok" height="200"></canvas>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
                <h3 class="font-bold text-slate-800 text-base mb-4">Grafik Status Persetujuan Pengadaan</h3>
                <canvas id="grafikPengadaan" height="200"></canvas>
            </div>
        </div>
    </div>

    <script>
        new Chart(document.getElementById('grafikStok'), {
            type: 'bar',
            data: {
                labels: ['Aman', 'Stok Minimum', 'Habis'],
                datasets: [{
                    label: 'Jumlah Jenis Produk',
                    data: [{{ $stokAman }}, {{ $stokMinimum }}, {{ $stokHabis }}],
                    backgroundColor: ['#10b981', '#f59e0b', '#f43f5e'],
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });

        new Chart(document.getElementById('grafikPengadaan'), {
            type: 'doughnut',
            data: {
                labels: ['Pending', 'Approved', 'Rejected'],
                datasets: [{
                    data: [{{ $poPending }}, {{ $poApproved }}, {{ $poRejected }}],
                    backgroundColor: ['#94a3b8', '#10b981', '#f43f5e']
                }]
            },
            options: {
                responsive: true
            }
        });
    </script>
@endsection
