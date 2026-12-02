<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CursoFormacao extends Model
{
    use HasFactory;

    protected $table = 'cursos_formacoes';
    protected $guarded = ['id'];

    protected $casts = [
        'data_hahu' => 'date',
        'data_ikus' => 'date',
        'sertifikadu' => 'boolean',
    ];

    public function funcionario()
    {
        return $this->belongsTo(Funcionario::class, 'funcionario_id', 'numero_id');
    }
}
