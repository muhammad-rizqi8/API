<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EResep extends Model
{
    protected $table = 'e_resep';
    protected $primaryKey = 'ID_RESEP';
    public $timestamps = true;

    const CREATED_AT = 'CREATED_AT';
    const UPDATED_AT = 'UPDATED_AT';

    protected $fillable = [
        'ID_RESEP',
        'ID_ANTRIAN',
        'ID_RM',
        'ID_DOKTER',
        'ID_PASIEN',
        'CATATAN_TAMBAHAN',
        'STATUS_RESEP',
        'FOTO',
    ];

    protected $casts = [
        'CREATED_AT' => 'datetime',
        'UPDATED_AT' => 'datetime',
    ];

    // Relasi ke Detail Resep (1 resep punya banyak detail/obat)
    public function detailResep()
    {
        return $this->hasMany(DetailResep::class, 'ID_RESEP', 'ID_RESEP');
    }

    // Relasi ke Antrian Pengambilan Obat
    public function antrianPengambilanObat()
    {
        return $this->hasMany(AntrianPengambilanObat::class, 'ID_RESEP', 'ID_RESEP');
    }
}
