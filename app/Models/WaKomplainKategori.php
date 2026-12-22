<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaKomplainKategori extends Model
{
    protected $table = 'wa_komplain_kategoris';

    protected $fillable = [
        'nama_kategori',
        'keterangan',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
