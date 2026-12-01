<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    // 1. Beri tahu Laravel nama tabelnya di database
    protected $table = 'produk';

    // 2. Tentukan kolom mana saja yang boleh diisi/disimpan (Sesuai tabelmu)
    protected $fillable = [
        'nama_produk',
        'deskripsi',
        'harga',
        'stok',
        'isi',
        'gambar',
        'status'
    ];

    // 3. Relasi ke Pesanan Detail (Opsional, tapi sangat berguna untuk ke depannya)
    // Ini memberitahu sistem: "Satu produk bisa ada di banyak detail pesanan"
    public function pesananDetail()
    {
        return $this->hasMany(PesananDetail::class, 'produk_id', 'id');
    }
}