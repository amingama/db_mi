<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FuncionarioFalta extends Model
{
    use HasFactory;

    protected $table = 'funcionario_faltas';
    protected $guarded = ['id'];
    protected $casts = [
        'data_hahu' => 'date',
        'data_remata' => 'date',
        'total_dias' => 'integer',
    ];

    public function funcionario()
    {
        return $this->belongsTo(Funcionario::class, 'funcionario_id', 'numero_id');
    }
}
