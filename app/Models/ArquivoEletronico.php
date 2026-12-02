<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArquivoEletronico extends Model
{
    use HasFactory;

    protected $table = 'arquivos_eletronicos';
    protected $guarded = ['id'];

    protected $casts = [
        'emissao' => 'date',
        'validade' => 'date',
    ];

    public function funcionario()
    {
        return $this->belongsTo(Funcionario::class, 'funcionario_id', 'numero_id');
    }
}
