<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiresaunNacional extends Model
{
    use HasFactory;

    protected $table = 'diresaun_nacionals';

    protected $fillable = [
        'diresaun_geral_id',
        'codigo',
        'naran',
        'descricao',
        'status',
    ];

    public function diresaunGeral()
    {
        return $this->belongsTo(DiresaunGeral::class, 'diresaun_geral_id');
    }

    public function departamentos()
    {
        return $this->hasMany(Departamento::class, 'diresaun_nacional_id');
    }
}
