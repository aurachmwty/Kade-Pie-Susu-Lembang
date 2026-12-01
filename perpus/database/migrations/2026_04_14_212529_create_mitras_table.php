<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
    Schema::create('mitra', function (Blueprint $table) {
        $table->id();
        $table->string('mitra_id')->unique(); // Contoh: KADE-001
        $table->string('pin');                // Contoh: 123456
        $table->string('nama_toko');
        $table->string('nama_pemilik');
        $table->string('whatsapp');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mitras');
    }
};
