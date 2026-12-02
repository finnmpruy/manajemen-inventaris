<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pesanans', function (Blueprint $table) {
            $table->string('id_pesanan', 20)->primary(); // e.g., ORD-001
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('id_produk', 20);
            $table->integer('jumlah');
            $table->decimal('total_harga', 15, 2);
            $table->date('tanggal_pesanan');
            $table->enum('status_pesanan', ['Pending', 'Approved', 'Shipped', 'Rejected'])->default('Pending');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->foreign('id_produk')->references('id_produk')->on('produks')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};