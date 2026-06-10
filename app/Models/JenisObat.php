<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisObat extends Model
{
    protected $table = 'jenis_obat';
    protected $primaryKey = 'ID_JENIS_OBAT';
    public $timestamps = false;

    protected $fillable = [
        'ID_JENIS_OBAT',
        'JENIS_OBAT',
    ];
}
