<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Municipio extends Model
{
    use HasFactory;

    protected $table = 'municipios';

    protected $fillable = [
        'codigo',
        'naran',
    ];

    public function postos()
    {
        return $this->hasMany(Posto::class, 'municipio_id');
    }
}
