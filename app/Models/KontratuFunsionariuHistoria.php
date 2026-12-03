<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KontratuFunsionariuHistoria extends Model
{
    use HasFactory;

    protected $table = 'kontratu_funsionariu_historia';

    protected $guarded = ['id'];

    protected $casts = [
        'data_renova'         => 'date',
        'data_komesa_servisu' => 'date',
        'data_remata_servisu' => 'date',
        'data_emmisaun'       => 'date',
        'data_valido'         => 'date',
    ];

    public function kontratu()
    {
        return $this->belongsTo(KontratuFunsionariu::class, 'kontratu_funsionariu_id');
    }
}
