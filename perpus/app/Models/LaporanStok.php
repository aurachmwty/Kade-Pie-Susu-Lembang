<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanStok extends Model
{
    protected $table = 'laporan_stok';
    protected $guarded = [];

    // Relasi ke detail stok
    public function detail()
    {
        return $this->hasMany('App\\Models\\LaporanStokDetail', 'laporan_stok_id', 'id');
    }

    // Relasi ke profil mitra (untuk ambil nama toko di Admin)
    public function profil_mitra()
    {
        return $this->belongsTo('App\\Models\\Mitra', 'mitra_id', 'mitra_id'); 
    }
}