<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesananDetail extends Model
{
    // Beri tahu Laravel nama tabelnya di database
    protected $table = 'pesanan_detail';

    // Kolom apa saja yang boleh diisi (sesuaikan dengan struktur tabelmu)
    protected $fillable = [
        'pesanan_id', 
        'produk_id', 
        'harga_satuan', 
        'jumlah', 
        'subtotal'
    ];

    // Relasi balik ke tabel Pesanan
    public function pesanan()
    {
        return $this->belongsTo('App\\Models\\Pesanan', 'pesanan_id', 'id');
    }

    // Relasi ke tabel Produk (Agar bisa memanggil nama_produk)
    public function produk()
    {
        return $this->belongsTo('App\\Models\\Produk', 'produk_id', 'id');
    }
}