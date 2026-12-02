<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmergencyAttendanceAuthorization extends Model
{
    use HasFactory;

    protected $table = 'emergency_attendance_authorizations';

    protected $guarded = ['id'];

    protected $casts = [
        'meeting_date' => 'date',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'radius_meters' => 'integer',
        'superadmin_lat' => 'decimal:7',
        'superadmin_lng' => 'decimal:7',
        'superadmin_gps_accuracy' => 'decimal:2',
    ];

    public function employees()
    {
        return $this->hasMany(EmergencyAuthorizationEmployee::class, 'authorization_id');
    }

    public function superadmin()
    {
        return $this->belongsTo(User::class, 'superadmin_id');
    }

    /**
     * Check if authorization is currently active.
     */
    public function isCurrentlyActive(): bool
    {
        if ($this->status !== 'Approved' && $this->status !== 'Active') {
            return false;
        }

        $now = now()->setTimezone('Asia/Dili');
        $today = $now->format('Y-m-d');

        if ($this->meeting_date->format('Y-m-d') !== $today) {
            return false;
        }

        $currentTime = $now->format('H:i:s');
        return $currentTime >= $this->start_time && $currentTime <= $this->end_time;
    }
}
