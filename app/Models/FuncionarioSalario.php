<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FuncionarioSalario extends Model
{
    use HasFactory;

    protected $table = 'funcionario_salarios';
    protected $guarded = ['id'];
    protected $casts = [
        'salario_baze' => 'decimal:2',
        'vencimento_cargo' => 'decimal:2',
        'total_salario' => 'decimal:2',
        'data_efeito' => 'date',
    ];

    public function funcionario()
    {
        return $this->belongsTo(Funcionario::class, 'funcionario_id', 'numero_id');
    }
}
