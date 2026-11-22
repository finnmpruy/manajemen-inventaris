@extends('vendor.layouts.app')

@section('title', 'Dashboard Vendor')
@section('header-title', 'Dashboard Vendor / Supplier')

@section('content')
    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Purchase Order</p>
                <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ $totalPo }}</p>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">PO Menunggu Konfirmasi</p>
                <p class="text-3xl font-extrabold text-indigo-600 mt-1">{{ $poMenunggu }}</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6">
            <h3 class="font-bold text-slate-800 text-base mb-3">Profil & Katalog Terdaftar</h3>
            @if ($vendor)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-slate-700">
                    <div><span class="text-slate-400">ID Vendor:</span> <span
                            class="font-mono font-semibold">{{ $vendor->id_vendor }}</span></div>
                    <div><span class="text-slate-400">Nama Perusahaan:</span> <span
                            class="font-semibold">{{ $vendor->nama_vendor }}</span></div>
                    <div><span class="text-slate-400">Kontak:</span> {{ $vendor->kontak }}</div>
                    <div><span class="text-slate-400">Katalog:</span> {{ $vendor->profil_katalog }}</div>
                    <div class="md:col-span-2"><span class="text-slate-400">Alamat:</span> {{ $vendor->alamat }}</div>

                </div>
            @endif
        </div>
    </div>
@endsection
