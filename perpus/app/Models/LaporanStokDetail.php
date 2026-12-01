<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanStokDetail extends Model
{
    protected $table = 'laporan_stok_detail';
    protected $guarded = [];

    // Relasi ke tabel produk mitra untuk ambil nama produk
    public function produk()
    {
        return $this->belongsTo(ProdukMitra::class, 'produk_mitra_id', 'id');
    }
}