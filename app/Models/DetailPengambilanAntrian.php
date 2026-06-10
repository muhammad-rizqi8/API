<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPengambilanAntrian extends Model
{
    protected $table = 'detail_pengambilan_antrian';
    protected $primaryKey = 'ID_DETAIL';
    public $timestamps = false;

    protected $fillable = [
        'ID_DETAIL',
        'ID_ANTRIAN',
        'ID_OBAT',
    ];
}
