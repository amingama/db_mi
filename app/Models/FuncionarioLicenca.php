<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FuncionarioLicenca extends Model
{
    use HasFactory;

    protected $table = 'funcionario_licencas';
    protected $guarded = ['id'];
    protected $casts = [
        'data_hahu' => 'date',
        'data_remata' => 'date',
        'durasaun_dias' => 'integer',
    ];

    public function funcionario()
    {
        return $this->belongsTo(Funcionario::class, 'funcionario_id', 'numero_id');
    }
}
