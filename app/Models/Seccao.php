<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seccao extends Model
{
    use HasFactory;

    protected $table = 'seccaos';

    protected $fillable = [
        'departamento_id',
        'codigo',
        'naran',
        'descricao',
        'status',
    ];

    public function departamento()
    {
        return $this->belongsTo(Departamento::class, 'departamento_id');
    }
}
