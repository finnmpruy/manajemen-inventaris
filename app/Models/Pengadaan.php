<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengadaan extends Model
{
    protected $table = 'pengadaans';
    protected $primaryKey = 'id_pengadaan';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $guarded = [];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'id_vendor', 'id_vendor');
    }
}
