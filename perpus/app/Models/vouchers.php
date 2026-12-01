<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vouchers extends Model
{
    protected $table = 'vouchers';
    // Pastikan kolom baru ini ada di dalam array!
    protected $fillable = [
        'kode_voucher',
        'tipe_potongan',
        'jumlah_potongan',
        'min_belanja',
        'berlaku_hingga',
        'status',
        'khusus_pengguna_baru', 
    ];

    protected static function booted()
    {
        // Event ini akan otomatis berjalan SETELAH voucher berhasil di-update
        static::updated(function ($voucher) {
            
            // Cek apakah kolom 'status' mengalami perubahan
            if ($voucher->isDirty('status')) {
                // Update tabel promo agar statusnya sama persis dengan status voucher
                'App\\Models\\PromoDiskon'::where('kode_voucher', $voucher->kode_voucher)
                    ->update(['status' => $voucher->status]);
            }
            
        });
    }
}