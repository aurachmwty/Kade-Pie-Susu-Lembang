<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesananMitraDetail extends Model
{
    // Sesuai screenshot: pesanan_mitra_detail
    protected $table = 'pesanan_mitra_detail'; 
    protected $guarded = [];

    // Relasi ke tabel produk (Setiap baris detail berisi satu data produk)
    public function produk()
    {
        // Sesuai screenshot: produk_mitra_id
        return $this->belongsTo('App\Models\ProdukMitra', 'produk_mitra_id', 'id');
    }
}