<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReturBarang extends Model
{
    protected $table = 'retur_barang';
    protected $primaryKey = 'idretur';
    public $timestamps = false;

    protected $fillable = [
        'created_at',
        'idpenerimaan',
        'iduser',
    ];
}
