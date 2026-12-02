<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Posto extends Model
{
    use HasFactory;

    protected $table = 'postos';

    protected $fillable = [
        'municipio_id',
        'codigo',
        'naran',
    ];

    public function municipio()
    {
        return $this->belongsTo(Municipio::class, 'municipio_id');
    }

    public function sucos()
    {
        return $this->hasMany(Suco::class, 'posto_id');
    }
}
