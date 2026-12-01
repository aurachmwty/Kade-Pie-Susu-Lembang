<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PromoDiskon extends Model
{
    use HasFactory;

    // Mengarah ke tabel promo_diskon (tanpa 's')
    protected $table = 'promo_diskon';

    protected $fillable = [
        'kode_voucher',
        'judul',          // Sesuaikan dengan kolom di Controller kamu
        'deskripsi',
        'besar_diskon',   // Sesuaikan dengan kolom di Controller kamu
        'min_belanja',    // Sesuaikan dengan kolom di Controller kamu
        'status',
    ];

    public function voucher()
    {
        return $this->belongsTo(Vouchers::class, 'kode_voucher', 'kode_voucher');
    }
}