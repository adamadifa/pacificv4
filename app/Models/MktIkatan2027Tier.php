<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MktIkatan2027Tier extends Model
{
    use HasFactory;

    protected $table = 'mkt_ikatan_2027_tier';
    protected $guarded = [];

    protected $casts = [
        'is_new_outlet' => 'boolean',
    ];
}
