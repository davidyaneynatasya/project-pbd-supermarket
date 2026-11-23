<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengadaan extends Model
{
    protected $table = 'pengadaan';
    protected $primaryKey = 'idpengadaan';
    public $timestamps = false;

    protected $fillable = [
        'timestamp',
        'user_iduser',
        'vendor_idvendor',
        'subtotal_nilai',
        'ppn',
        'total_nilai',
        'status',
    ];
}
