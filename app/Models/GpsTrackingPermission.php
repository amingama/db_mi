<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GpsTrackingPermission extends Model
{
    use HasFactory;

    protected $table = 'gps_tracking_permissions';

    protected $guarded = ['id'];

    protected $casts = [
        'can_view_all'           => 'boolean',
        'can_manage_geofence'    => 'boolean',
        'can_approve_field_work' => 'boolean',
        'can_export_reports'     => 'boolean',
    ];
}
