<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    protected $table = 'obat';
    protected $primaryKey = 'ID_OBAT';
    public $timestamps = false;

    protected $fillable = [
        'ID_OBAT',
        'ID_JENIS_OBAT',
        'NAMA_OBAT',
        'STOK',
        'EXPIRED_DATE',
        'HARGA_JUAL',
        'HARGA_BELI',
    ];
}
