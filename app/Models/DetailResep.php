<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailResep extends Model
{
    protected $table = 'detail_resep';
    protected $primaryKey = 'ID_DETAIL';
    
    const CREATED_AT = 'CREATED_AT';
    const UPDATED_AT = 'UPDATED_AT';

    protected $fillable = [
        'ID_OBAT',
        'ID_RESEP',
        'DOSIS',
        'ATURAN_PAKAI',
        'JUMLAH',
    ];

    // Relasi ke Obat
    public function obat()
    {
        return $this->belongsTo(Obat::class, 'ID_OBAT', 'ID_OBAT');
    }

    // Relasi ke E-Resep
    public function eResep()
    {
        return $this->belongsTo(EResep::class, 'ID_RESEP', 'ID_RESEP');
    }
}
