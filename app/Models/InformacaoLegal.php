<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InformacaoLegal extends Model
{
    use HasFactory;

    protected $table = 'informacoes_legais';
    protected $guarded = ['id'];

    protected $casts = [
        'data_registo' => 'date',
    ];
}
