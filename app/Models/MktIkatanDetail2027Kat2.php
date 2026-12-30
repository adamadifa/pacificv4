<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MktIkatanDetail2027Kat2 extends Model
{
    use HasFactory;

    protected $table = 'mkt_ikatan_detail_2027_kat2';
    protected $guarded = [];

    protected $casts = [
        'is_new_outlet' => 'boolean',
        'is_mitra_distribusi' => 'boolean',
    ];
}
