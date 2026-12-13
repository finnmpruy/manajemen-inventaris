<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pengadaans', function (Blueprint $table) {
            $table->string('id_produk', 20)->nullable()->after('id_vendor');
            $table->integer('jumlah')->nullable()->after('id_produk');
            $table->string('surat_jalan', 255)->nullable()->after('status_po');
            $table->string('faktur', 255)->nullable()->after('surat_jalan');
            $table->string('status_penerimaan', 30)->default('Belum Diterima')->after('status_pembayaran');
            $table->timestamp('tanggal_diterima')->nullable()->after('status_penerimaan');
            $table->string('penerima', 100)->nullable()->after('tanggal_diterima');

            $table->foreign('id_produk')->references('id_produk')->on('produks')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('pengadaans', function (Blueprint $table) {
            $table->dropForeign(['id_produk']);
            $table->dropColumn([
                'id_produk',
                'jumlah',
                'surat_jalan',
                'faktur',
                'status_penerimaan',
                'tanggal_diterima',
                'penerima',
            ]);
        });
    }
};
