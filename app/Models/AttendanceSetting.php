<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendanceSetting extends Model
{
    use HasFactory;

    protected $table = 'attendance_settings';

    protected $guarded = ['id'];

    protected $casts = [
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'radius_meters' => 'integer',
        'enable_gps' => 'boolean',
        'enable_camera' => 'boolean',
        'enable_ip' => 'boolean',
        'enable_button' => 'boolean',
    ];

    /**
     * Get or create the single global setting row.
     */
    public static function getSettings(): self
    {
        return self::firstOrCreate(
            ['id' => 1],
            [
                'office_name' => 'Ministério do Interior - Edifísiu Prinsipál',
                'latitude' => -8.5602899,
                'longitude' => 125.5720008,
                'radius_meters' => 50,
                'verification_mode' => 'OR',
                'enable_gps' => true,
                'enable_camera' => true,
                'enable_ip' => false,
                'enable_button' => true,
                'timezone' => 'Asia/Dili',
            ]
        );
    }
}
