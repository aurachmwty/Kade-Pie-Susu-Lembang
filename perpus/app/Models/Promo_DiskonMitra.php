<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PromoDiskonMitra extends Model
{
    use HasFactory;

    // Mengarah ke tabel promo_diskonmitra (tanpa 's' dan tanpa underscore)
    protected $table = 'promo_diskonmitra';

    protected $fillable = [
        'kode_voucher',
        'judul',
        'deskripsi',
        'besar_diskon',
        'min_belanja',
        'status',
    ];

    public function voucherMitra()
    {
        return $this->belongsTo(VoucherMitra::class, 'kode_voucher', 'kode_voucher');
    }
}