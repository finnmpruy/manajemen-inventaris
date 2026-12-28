<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\MutasiStokController;
use App\Http\Controllers\Admin\PesananController as AdminPesananController;
use App\Http\Controllers\Vendor\DashboardController as VendorDashboardController;
use App\Http\Controllers\Vendor\PengadaanController as VendorPengadaanController;
use App\Http\Controllers\Supervisor\DashboardController as SupervisorDashboardController;
use App\Http\Controllers\Supervisor\ApprovalController as SupervisorApprovalController;
use App\Http\Controllers\Pelanggan\DashboardController as PelangganDashboardController;
use App\Http\Controllers\Admin\PengadaanController as AdminPengadaanController;

// Rute Autentikasi Login & Logout
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', fn() => redirect()->route('login'));

// Rute Khusus Admin / Logistik (Diproteksi session auth & middleware admin)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('produk', ProdukController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::get('/mutasi', [MutasiStokController::class, 'index'])->name('mutasi.index');
    Route::post('/mutasi', [MutasiStokController::class, 'store'])->name('mutasi.store');
    Route::get('/pesanan', [AdminPesananController::class, 'index'])->name('pesanan.index');
    Route::put('/pesanan/{id_pesanan}', [AdminPesananController::class, 'update'])->name('pesanan.update');
    Route::get('/pengadaan', [AdminPengadaanController::class, 'index'])->name('pengadaan.index');
    Route::post('/pengadaan', [AdminPengadaanController::class, 'store'])->name('pengadaan.store');
    Route::post('/pengadaan/{id_pengadaan}/terima', [AdminPengadaanController::class, 'receive'])->name('pengadaan.receive');
    Route::post('/pengadaan/{id_pengadaan}/bayar', [AdminPengadaanController::class, 'markPaid'])->name('pengadaan.bayar');
});


// Rute Khusus Vendor / Supplier (Diproteksi session auth & middleware Vendor)
Route::prefix('vendor')->name('vendor.')->middleware(['auth', 'vendor'])->group(function () {
    Route::get('/dashboard', [VendorDashboardController::class, 'index'])->name('dashboard');
    Route::get('/pengadaan', [VendorPengadaanController::class, 'index'])->name('pengadaan.index');
    Route::put('/pengadaan/{id_pengadaan}', [VendorPengadaanController::class, 'update'])->name('pengadaan.update');
});


// Rute Khusus Supervisor (Diproteksi session auth & middleware Supervisor)
Route::prefix('supervisor')->name('supervisor.')->middleware(['auth', 'supervisor'])->group(function () {
    Route::get('/dashboard', [SupervisorDashboardController::class, 'index'])->name('dashboard');
    Route::get('/approval', [SupervisorApprovalController::class, 'index'])->name('approval.index');
    Route::put('/approval/{id_pengadaan}', [SupervisorApprovalController::class, 'update'])->name('approval.update');
});


// Rute Khusus Pelanggan (Diproteksi session auth & middleware Pelanggan)
Route::prefix('pelanggan')->name('pelanggan.')->middleware(['auth', 'pelanggan'])->group(function () {
    Route::get('/dashboard', [PelangganDashboardController::class, 'index'])->name('dashboard');
    Route::post('/pesanan', [PelangganDashboardController::class, 'storePesanan'])->name('pesanan.store');
});
