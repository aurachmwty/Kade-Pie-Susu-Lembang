<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Gunakan CREATE karena tabelnya belum ada sama sekali
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->string('no_order')->unique(); // Contoh: KADE-ABCDE
            $table->unsignedBigInteger('id_pelanggan'); // ID pelanggan yang pesan
            $table->text('produk'); // Rincian varian: Original, Matcha, dll
            $table->integer('total'); // Total bayar (Jumlah x 21000)
            $table->string('status')->default('Menunggu Pembayaran');
            $table->string('bukti_transfer')->nullable(); // Tempat simpan nama file foto
            $table->timestamps(); // Mencatat tgl pesan otomatis (created_at)

            // Opsional: Hubungkan ke tabel pelanggan jika sudah ada
            // $table->foreign('id_pelanggan')->references('id')->on('pelanggan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};