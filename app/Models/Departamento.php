<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Departamento extends Model
{
    use HasFactory;

    protected $table = 'departamentos';

    protected $fillable = [
        'diresaun_nacional_id',
        'codigo',
        'naran',
        'descricao',
        'status',
    ];

    public function diresaunNacional()
    {
        return $this->belongsTo(DiresaunNacional::class, 'diresaun_nacional_id');
    }

    public function seccaos()
    {
        return $this->hasMany(Seccao::class, 'departamento_id');
    }
}
