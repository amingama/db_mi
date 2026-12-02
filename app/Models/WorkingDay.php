<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkingDay extends Model
{
    use HasFactory;

    protected $table = 'working_days';

    protected $guarded = ['id'];

    protected $casts = [
        'day_of_week' => 'integer',
        'is_active' => 'boolean',
        'late_tolerance_minutes' => 'integer',
    ];
}
