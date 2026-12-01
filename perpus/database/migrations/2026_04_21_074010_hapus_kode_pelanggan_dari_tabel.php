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
        // 1. Menghapus kolom dari tabel pelanggan
        Schema::table('pelanggan', function (Blueprint $table) {
            if (Schema::hasColumn('pelanggan', 'kode_pelanggan')) {
                $table->dropColumn('kode_pelanggan');
            }
        });

        // 2. Menghapus kolom dari tabel pesanan
        Schema::table('pesanan', function (Blueprint $table) {
            if (Schema::hasColumn('pesanan', 'kode_pelanggan')) {
                $table->dropColumn('kode_pelanggan');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Jika di-rollback, kolom akan dikembalikan
        Schema::table('pelanggan', function (Blueprint $table) {
            $table->string('kode_pelanggan')->nullable();
        });

        Schema::table('pesanan', function (Blueprint $table) {
            $table->string('kode_pelanggan')->nullable();
        });
    }
};