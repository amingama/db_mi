<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nomeacao extends Model
{
    use HasFactory;

    protected $table = 'nomeacoes';
    protected $guarded = ['id'];
    protected $casts = [
        'data_simu_cargo' => 'date',
        'data_remata_cargo' => 'date',
    ];

    public function funcionario()
    {
        return $this->belongsTo(Funcionario::class, 'funcionario_id', 'numero_id');
    }
}
