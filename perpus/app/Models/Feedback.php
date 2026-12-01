<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    // Mengarahkan model ke tabel 'feedback'
    protected $table = 'feedback';

    // Mengizinkan semua kolom diisi (mass assignment)
    protected $guarded = [];
}