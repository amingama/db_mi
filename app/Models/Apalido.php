<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Apalido extends Model
{
    use HasFactory;

    protected $table = 'apalidos';
    protected $fillable = ['apalido'];
}
