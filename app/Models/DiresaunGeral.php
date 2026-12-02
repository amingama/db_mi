<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiresaunGeral extends Model
{
    use HasFactory;

    protected $table = 'diresaun_gerals';

    protected $fillable = [
        'codigo',
        'naran',
        'descricao',
        'status',
    ];

    public function diresoesNacionais()
    {
        return $this->hasMany(DiresaunNacional::class, 'diresaun_geral_id');
    }
}
