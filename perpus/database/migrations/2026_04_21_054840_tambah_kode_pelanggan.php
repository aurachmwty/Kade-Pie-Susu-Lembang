<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Update tabel pelanggan
        Schema::table('pelanggan', function (Blueprint $table) {
            // Menambahkan kode_pelanggan setelah kolom id
            // Unique artinya tidak boleh ada kode yang sama antar pelanggan
            if (!Schema::hasColumn('pelanggan', 'kode_pelanggan')) {
                $table->string('kode_pelanggan', 20)->unique()->after('id')->nullable();
            }
        });

        // 2. Update tabel pesanan (biar kodenya tercatat juga di sini)
        Schema::table('pesanan', function (Blueprint $table) {
            if (!Schema::hasColumn('pesanan', 'kode_pelanggan')) {
                $table->string('kode_pelanggan', 20)->after('id_pelanggan')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Untuk menghapus kolom jika migrasi di-rollback
        Schema::table('pelanggan', function (Blueprint $table) {
            $table->dropColumn('kode_pelanggan');
        });

        Schema::table('pesanan', function (Blueprint $table) {
            $table->dropColumn('kode_pelanggan');
        });
    }
};