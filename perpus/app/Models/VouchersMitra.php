<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VoucherMitra extends Model
{
    use HasFactory;

    // Nama tabel disesuaikan dengan akhiran 's'
    protected $table = 'vouchers_mitra';

    protected $fillable = [
        'kode_voucher',
        'tipe_potongan',
        'jumlah_potongan',
        'min_belanja',
        'berlaku_hingga',
        'status',
        'khusus_pengguna_baru',
    ];

    // Otomatis sinkronisasi status ke tabel promo_diskon_mitras saat voucher di-update
    protected static function booted()
    {
        static::updated(function ($voucherMitra) {
            if ($voucherMitra->isDirty('status')) {
                PromoDiskonMitra::where('kode_voucher', $voucherMitra->kode_voucher)
                    ->update(['status' => $voucherMitra->status]);
            }
        });
    }

    // Relasi ke Promo Diskon Mitra
    public function promoDiskonMitra()
    {
        return $this->hasMany(PromoDiskonMitra::class, 'kode_voucher', 'kode_voucher');
    }
}