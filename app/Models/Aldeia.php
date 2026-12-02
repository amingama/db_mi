<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aldeia extends Model
{
    use HasFactory;

    protected $table = 'aldeias';

    protected $fillable = [
        'suco_id',
        'codigo',
        'naran',
    ];

    public function suco()
    {
        return $this->belongsTo(Suco::class, 'suco_id');
    }
}
