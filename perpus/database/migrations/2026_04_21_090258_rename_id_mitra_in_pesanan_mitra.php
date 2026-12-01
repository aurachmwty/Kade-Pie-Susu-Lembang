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
        Schema::table('pesanan_mitra', function (Blueprint $table) {
            // Jika rename column error, kita pakai cara drop lalu add
            if (Schema::hasColumn('pesanan_mitra', 'id_mitra')) {
                $table->dropColumn('id_mitra');
            }
            
            // Tambahkan kolom dengan nama yang benar setelah no_order
            $table->unsignedBigInteger('mitra_id')->after('no_order')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pesanan_mitra', function (Blueprint $table) {
            $table->dropColumn('mitra_id');
            $table->unsignedBigInteger('id_mitra')->nullable();
        });
    }
};