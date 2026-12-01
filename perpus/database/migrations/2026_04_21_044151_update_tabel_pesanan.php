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
        Schema::table('pesanan', function (Blueprint $table) {
            // Kita tambahkan kolom yang dibutuhkan agar tidak error lagi
            
            // 1. Tambahkan ID Pelanggan (Agar tahu siapa yang pesan)
            if (!Schema::hasColumn('pesanan', 'id_pelanggan')) {
                $table->unsignedBigInteger('id_pelanggan')->after('no_order')->nullable();
            }

            // 2. Tambahkan Kolom Produk (Untuk rincian Original, Keju, dll)
            if (!Schema::hasColumn('pesanan', 'produk')) {
                $table->text('produk')->after('id_pelanggan')->nullable();
            }

            // 3. Tambahkan Kolom Bukti Transfer (Untuk simpan foto QRIS)
            if (!Schema::hasColumn('pesanan', 'bukti_transfer')) {
                $table->string('bukti_transfer')->after('total')->nullable();
            }

            // 4. Pastikan ada kolom status
            if (!Schema::hasColumn('pesanan', 'status')) {
                $table->string('status')->default('Menunggu Pembayaran')->after('bukti_transfer');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            // Untuk menghapus kembali kolom jika migrasi di-rollback
            $table->dropColumn(['id_pelanggan', 'produk', 'bukti_transfer', 'status']);
        });
    }
};