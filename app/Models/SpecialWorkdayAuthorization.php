<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpecialWorkdayAuthorization extends Model
{
    use HasFactory;

    protected $table = 'special_workday_authorizations';

    protected $guarded = ['id'];

    protected $casts = [
        'work_date' => 'date',
    ];

    public function employees()
    {
        return $this->hasMany(SpecialWorkdayEmployee::class, 'special_workday_id');
    }

    public function authorizer()
    {
        return $this->belongsTo(User::class, 'authorized_by');
    }

    public function isCurrentlyActive(): bool
    {
        if ($this->status !== 'Approved') {
            return false;
        }

        $now = now()->setTimezone('Asia/Dili');
        $today = $now->format('Y-m-d');

        if ($this->work_date->format('Y-m-d') !== $today) {
            return false;
        }

        $currentTime = $now->format('H:i:s');
        return $currentTime >= $this->start_time && $currentTime <= $this->end_time;
    }
}
