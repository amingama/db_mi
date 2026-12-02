<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FuncionarioSubsidio extends Model
{
    use HasFactory;

    protected $table = 'funcionario_subsidios';
    protected $guarded = ['id'];
    protected $casts = [
        'montante' => 'decimal:2',
        'data_efeito' => 'date',
    ];

    public function funcionario()
    {
        return $this->belongsTo(Funcionario::class, 'funcionario_id', 'numero_id');
    }
}
