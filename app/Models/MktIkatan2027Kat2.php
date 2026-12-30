<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MktIkatan2027Kat2 extends Model
{
    use HasFactory;

    protected $table = 'mkt_ikatan_2027_kat2';
    protected $primaryKey = 'no_pengajuan';
    protected $keyType = 'string';
    public $incrementing = false;
    protected $guarded = [];

    public function details()
    {
        return $this->hasMany(MktIkatanDetail2027Kat2::class, 'no_pengajuan', 'no_pengajuan');
    }
}
