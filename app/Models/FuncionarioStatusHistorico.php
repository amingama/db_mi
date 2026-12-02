<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FuncionarioStatusHistorico extends Model
{
    use HasFactory;

    protected $table = 'funcionario_status_historicos';

    protected $guarded = ['id'];

    protected $casts = [
        'data_status' => 'date',
        'data_falecidu' => 'date',
        'idade_ikus' => 'integer',
    ];

    public function funcionario()
    {
        return $this->belongsTo(Funcionario::class, 'funcionario_id');
    }
}
