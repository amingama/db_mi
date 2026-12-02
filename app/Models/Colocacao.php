<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Colocacao extends Model
{
    use HasFactory;

    protected $table = 'colocacoes';
    protected $guarded = ['id'];

    protected $casts = [
        'data_ministerio' => 'date',
        'data_diresaun_geral' => 'date',
        'data_diresaun_nacional' => 'date',
        'data_departamento' => 'date',
    ];

    public function funcionario()
    {
        return $this->belongsTo(Funcionario::class, 'funcionario_id', 'numero_id');
    }
}
