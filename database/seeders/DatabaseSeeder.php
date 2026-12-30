<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Produk;
use App\Models\Vendor;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Data Vendor Contoh (DataStore D3) — dibuat lebih dulu agar foreign key users.id_vendor valid
        Vendor::create([
            'id_vendor' => 'VND-001',
            'nama_vendor' => 'PT Mitra Teknik Mandiri',
            'alamat' => 'Jl. Industri Raya No. 45, Cikarang',
            'kontak' => '021-5558899',
            'profil_katalog' => 'Supplier Valve dan Fitting Pipa',
        ]);

        // 2. Data Produk Contoh (DataStore D1)[cite: 1]
        Produk::create([
            'id_produk' => 'PRD-001',
            'nama_produk' => 'Valve Industri ANSI 300',
            'kategori' => 'Mechanical',
            'spesifikasi' => 'Carbon Steel, Size 2 inch',
            'harga' => 1500000,
            'stok' => 8,
            'stok_minimum' => 10, // Memicu alert stok minimum
        ]);

        // 3. Akun untuk 4 Role SRS[cite: 1]
        User::create([
            'name' => 'Admin Logistik',
            'email' => 'admin@logistik.com',
            'password' => Hash::make('password123'),
            'role' => 'Admin'
        ]);

        User::create([
            'name' => 'Supplier Mitra Teknik',
            'email' => 'vendor@supplier.com',
            'password' => Hash::make('password123'),
            'role' => 'Vendor',
            'id_vendor' => 'VND-001',
        ]);

        User::create([
            'name' => 'Client Industri Maju',
            'email' => 'pelanggan@client.com',
            'password' => Hash::make('password123'),
            'role' => 'Pelanggan'
        ]);

        User::create([
            'name' => 'Supervisor Rekayasa',
            'email' => 'supervisor@rekayasa.com',
            'password' => Hash::make('password123'),
            'role' => 'Supervisor'
        ]);
    }
}
