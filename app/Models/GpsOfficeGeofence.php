<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GpsOfficeGeofence extends Model
{
    use HasFactory;

    protected $table = 'gps_office_geofences';

    protected $guarded = ['id'];

    protected $casts = [
        'latitude'      => 'decimal:7',
        'longitude'     => 'decimal:7',
        'radius_meters' => 'integer',
        'is_active'     => 'boolean',
    ];

    /**
     * Get or create default office geofence (Ministério do Interior HQ)
     */
    public static function getDefault(): self
    {
        return self::firstOrCreate(
            ['is_active' => true],
            [
                'name'          => 'Ministério do Interior - Edifísiu Prinsipál',
                'code'          => 'MI-HQ',
                'latitude'      => -8.5602899,
                'longitude'     => 125.5720008,
                'radius_meters' => 50,
                'address'       => 'Vila Verde, Díli, Timor-Leste',
                'description'   => 'Geofence edifísiu prinsipál Ministério do Interior RDTL.',
                'is_active'     => true,
            ]
        );
    }

    /**
     * Calculate distance in meters using Haversine formula
     */
    public function calculateDistanceMeters(float $lat, float $lng): float
    {
        $earthRadius = 6371000; // in meters

        $latFrom = deg2rad((float)$this->latitude);
        $lonFrom = deg2rad((float)$this->longitude);
        $latTo   = deg2rad($lat);
        $lonTo   = deg2rad($lng);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) +
            cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)));

        return $angle * $earthRadius;
    }

    /**
     * Check if given coordinates fall inside this geofence radius
     */
    public function isInside(float $lat, float $lng): bool
    {
        return $this->calculateDistanceMeters($lat, $lng) <= (float)$this->radius_meters;
    }
}
