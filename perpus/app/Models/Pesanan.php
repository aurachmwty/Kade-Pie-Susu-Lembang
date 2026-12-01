<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\PesananDetail;

class Pesanan extends Model
{
    protected $table = 'pesanan'; // Menegaskan nama tabelnya
    protected $fillable = ['no_order', 'id_pelanggan', 'produk', 'total', 'status', 'bukti_transfer', 'kode_voucher'];

    public function detail()
    {
        // Gunakan string FQCN untuk menghindari error jika kelas belum ditemukan oleh analyzer
        return $this->hasMany('App\\Models\\PesananDetail', 'pesanan_id', 'id');
    }

    public function voucher()
    {
    return $this->belongsTo('App\\Models\\vouchers', 'kode_voucher', 'kode_voucher');
    }
    
    public function feedback()
    {
        return $this->hasOne(\App\Models\Feedback::class, 'pesanan_id');
    }
}