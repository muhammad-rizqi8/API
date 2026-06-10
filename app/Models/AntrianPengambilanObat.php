<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AntrianPengambilanObat extends Model
{
    protected $table = 'antrian_pengambilan_obat';
    protected $primaryKey = 'ID_ANTRIAN';
    public $timestamps = false;

    protected $fillable = [
        'ID_ANTRIAN',
        'ID_RESEP',
        'NOMOR_ANTRIAN',
        'STATUS',
        'ID_DOKTER',
    ];
}
