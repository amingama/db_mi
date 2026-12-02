<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DadoFamilia extends Model
{
    use HasFactory;

    protected $table = 'dados_familias';
    protected $guarded = ['id'];

    protected $casts = [
        'data_moris' => 'date',
        'emetido' => 'date',
    ];

    public function funcionario()
    {
        return $this->belongsTo(Funcionario::class, 'funcionario_id', 'numero_id');
    }
}
