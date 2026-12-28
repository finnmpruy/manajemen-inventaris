<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('id_vendor', 20)->nullable()->after('role');
            $table->foreign('id_vendor')->references('id_vendor')->on('vendors')->nullOnDelete();
        });

        // Hubungkan akun vendor default jika data seeder sudah ada
        if (DB::table('vendors')->where('id_vendor', 'VND-001')->exists()) {
            DB::table('users')
                ->where('role', 'Vendor')
                ->whereNull('id_vendor')
                ->update(['id_vendor' => 'VND-001']);
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['id_vendor']);
            $table->dropColumn('id_vendor');
        });
    }
};
