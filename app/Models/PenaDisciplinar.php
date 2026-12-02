<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenaDisciplinar extends Model
{
    use HasFactory;

    protected $table = 'penas_disciplinares';
    protected $guarded = ['id'];
    protected $casts = [
        'data_despacho' => 'date',
        'periodu_hahu' => 'date',
        'periodu_remata' => 'date',
    ];

    public function funcionario()
    {
        return $this->belongsTo(Funcionario::class, 'funcionario_id', 'numero_id');
    }
}
