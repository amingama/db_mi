<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartaConducao extends Model
{
    use HasFactory;

    protected $table = 'cartas_conducao';
    protected $guarded = ['id'];
    protected $casts = [
        'data_validade' => 'date',
    ];

    public function funcionario()
    {
        return $this->belongsTo(Funcionario::class, 'funcionario_id', 'numero_id');
    }
}
