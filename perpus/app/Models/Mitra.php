<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mitra extends Model
{
    // Menegaskan nama tabel di database
    protected $table = 'mitra';

    // Mengizinkan semua kolom diisi secara massal
    protected $guarded = [];

    /*
     * ---------------------------------------------------------
     * CATATAN PENTING PRIMARY KEY:
     * Jika di phpMyAdmin kolom ID utama di tabel mitra kamu bernama 
     * 'mitra_id' (bukan 'id'), aktifkan kode di bawah ini:
     * * protected $primaryKey = 'mitra_id';
     * public $incrementing = false; // (Jika tipe datanya string/VARCHAR)
     * ---------------------------------------------------------
     */

    // 1. Relasi ke Pesanan Grosir Mitra
    public function pesanan()
    {
        // Sesuaikan 'id_mitra' dengan nama kolom relasi di tabel pesanan_mitra
        return $this->hasMany('App\\Models\\PesananMitra', 'id_mitra', 'id');
    }

    // 2. Relasi ke Laporan Stok Mitra
    public function laporanStok()
    {
        return $this->hasMany('App\\Models\\LaporanStok', 'mitra_id', 'id');
    }

    // 3. Relasi ke Feedback Mitra
    public function feedback()
    {
        return $this->hasMany('App\\Models\\FeedbackMitra', 'mitra_id', 'id');
    }
}