<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesananMitra extends Model
{
    protected $table = 'pesanan_mitra';
    protected $guarded = [];

    // Relasi ke tabel detail (Satu pesanan punya banyak detail)
    public function detail()
    {
        return $this->hasMany('App\Models\PesananMitraDetail', 'pesanan_mitra_id', 'id');
    }
    
    public function feedback()
    {
        return $this->hasOne(\App\Models\FeedbackMitra::class, 'pesanan_mitra_id');
    }
}