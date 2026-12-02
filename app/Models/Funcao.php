<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Funcao extends Model
{
    use HasFactory;

    protected $table = 'funcoes';
    protected $guarded = ['id'];

    protected $casts = [
        'data_hahu' => 'date',
        'data_remata' => 'date',
        'suplementu' => 'decimal:2',
    ];

    public function funcionario()
    {
        return $this->belongsTo(Funcionario::class, 'funcionario_id', 'numero_id');
    }
}
