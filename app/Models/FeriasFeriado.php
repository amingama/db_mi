<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeriasFeriado extends Model
{
    use HasFactory;

    public const TIPOS = ['Nasionál', 'Espesiál Governu', 'Relijiozu'];

    protected $table = 'ferias_feriados';

    protected $guarded = ['id'];

    protected $casts = [
        'data_feriado' => 'date',
    ];
}
