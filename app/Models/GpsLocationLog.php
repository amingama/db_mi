<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GpsLocationLog extends Model
{
    use HasFactory;

    protected $table = 'gps_location_logs';

    protected $guarded = ['id'];

    protected $casts = [
        'latitude'                    => 'decimal:7',
        'longitude'                   => 'decimal:7',
        'accuracy'                    => 'decimal:2',
        'altitude'                    => 'decimal:2',
        'speed'                       => 'decimal:2',
        'heading'                     => 'decimal:2',
        'battery_level'               => 'integer',
        'is_inside_geofence'          => 'boolean',
        'distance_from_office_meters' => 'decimal:2',
        'recorded_at'                 => 'datetime',
    ];

    public function session()
    {
        return $this->belongsTo(GpsTrackingSession::class, 'session_id');
    }

    public function funcionario()
    {
        return $this->belongsTo(Funcionario::class, 'funcionario_id');
    }
}
