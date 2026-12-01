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
        Schema::create('pesanan_mitra', function (Blueprint $table) {
            $table->string('mitra_id')->primary(); // Primary Key otomatis
            $table->string('no_order')->unique(); // Contoh: GROSIR-XXXXX
            
            // Kolom ID Mitra agar tercatat siapa yang pesan
            // Menggunakan BigInteger agar sinkron dengan ID di tabel mitra/users
            $table->unsignedBigInteger('id_mitra'); 
            
            $table->text('produk'); // Untuk rincian: "Original 10 Dus, Keju 5 Dus"
            $table->decimal('total', 15, 2); // Total harga (mendukung angka jutaan)
            $table->string('bukti_transfer')->nullable(); // Foto bukti bayar
            $table->string('status')->default('Menunggu Konfirmasi'); // Status awal
            $table->timestamps(); // Mencatat created_at & updated_at otomatis
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanan_mitra');
    }
};