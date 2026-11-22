<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // DataStore D1: Produk & Inventaris[cite: 1]
        Schema::create('produks', function (Blueprint $table) {
            $table->string('id_produk', 20)->primary(); // e.g., PRD-001
            $table->string('nama_produk', 100);
            $table->string('kategori', 50);
            $table->text('spesifikasi')->nullable();
            $table->decimal('harga', 15, 2);
            $table->integer('stok');
            $table->integer('stok_minimum'); // Batas reorder point alert
            $table->timestamps();
        });

        // Mutasi Stok (Pencatatan Barang Masuk / Keluar oleh Admin/Logistik)[cite: 1]
        Schema::create('mutasi_stoks', function (Blueprint $table) {
            $table->string('id_mutasi', 20)->primary();
            $table->string('id_produk', 20);
            $table->enum('jenis_mutasi', ['Masuk', 'Keluar', 'Penyesuaian']);
            $table->integer('jumlah');
            $table->dateTime('tanggal_mutasi');
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->foreign('id_produk')->references('id_produk')->on('produks')->onDelete('cascade');
        });

        // DataStore D3: Vendor & Pengadaan[cite: 1]
        Schema::create('vendors', function (Blueprint $table) {
            $table->string('id_vendor', 20)->primary();
            $table->string('nama_vendor', 100);
            $table->text('alamat');
            $table->string('kontak', 50);
            $table->text('profil_katalog')->nullable();
            $table->timestamps();
        });

        Schema::create('pengadaans', function (Blueprint $table) {
            $table->string('id_pengadaan', 20)->primary();
            $table->string('id_vendor', 20);
            $table->date('tanggal_pengadaan');
            $table->enum('status_persetujuan', ['Pending', 'Approved', 'Rejected'])->default('Pending');
            $table->string('nama_penyetujui', 100)->nullable(); // Supervisor
            $table->string('nomor_po', 50)->nullable();       // Purchase Order
            $table->enum('status_po', ['Draft', 'Sent', 'Confirmed', 'Completed'])->default('Draft');
            $table->enum('status_pembayaran', ['Unpaid', 'Paid'])->default('Unpaid');
            $table->timestamps();

            $table->foreign('id_vendor')->references('id_vendor')->on('vendors')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengadaans');
        Schema::dropIfExists('vendors');
        Schema::dropIfExists('mutasi_stoks');
        Schema::dropIfExists('produks');
    }
};
