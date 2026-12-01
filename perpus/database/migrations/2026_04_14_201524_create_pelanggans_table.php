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
    Schema::create('pelanggan', function (Blueprint $table) {
        $table->id(); // Ini sudah ada bawaan
        $table->string('nama');      // Tambahkan ini
        $table->string('email')->unique(); // Tambahkan ini
        $table->string('whatsapp');  // Tambahkan ini
        $table->string('password');  // Tambahkan ini
        $table->timestamps(); // Ini sudah ada bawaan
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pelanggans');
    }
};
