<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeedbackMitra extends Model
{
    // Menegaskan nama tabel di database
    protected $table = 'feedback_mitra';

    // Mengizinkan semua kolom diisi secara massal
    protected $guarded = [];

    /**
     * Relasi balik ke model Mitra.
     * Artinya: Setiap 1 data feedback ini adalah milik 1 orang Mitra.
     */
    public function mitra()
    {
        /* * Parameter ke-2: 'mitra_id' (nama kolom foreign key di tabel feedback_mitra)
         * Parameter ke-3: 'id' atau 'mitra_id' (nama kolom primary key di tabel mitra)
         * Sesuaikan parameter ke-3 dengan struktur tabel mitra kamu.
         */
        return $this->belongsTo(Mitra::class, 'mitra_id', 'mitra_id'); 
    }
}