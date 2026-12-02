<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FuncionarioRezignasaun extends Model
{
    use HasFactory;

    protected $table = 'funcionario_rezignasoes';
    protected $guarded = ['id'];
    protected $casts = [
        'data_pedidu' => 'date',
        'data_efeito' => 'date',
    ];

    public function funcionario()
    {
        return $this->belongsTo(Funcionario::class, 'funcionario_id', 'numero_id');
    }
}
