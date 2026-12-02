<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Suco extends Model
{
    use HasFactory;

    protected $table = 'sucos';

    protected $fillable = [
        'posto_id',
        'codigo',
        'naran',
    ];

    public function posto()
    {
        return $this->belongsTo(Posto::class, 'posto_id');
    }

    public function aldeias()
    {
        return $this->hasMany(Aldeia::class, 'suco_id');
    }
}
