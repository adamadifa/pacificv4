<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MktIkatan2027 extends Model
{
    use HasFactory;

    protected $table = 'mkt_ikatan_2027';
    protected $primaryKey = 'no_pengajuan';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $guarded = [];
}
