<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class GpsTrackingSession extends Model
{
    use HasFactory;

    protected $table = 'gps_tracking_sessions';

    protected $guarded = ['id'];

    protected $casts = [
        'start_time'         => 'datetime',
        'end_time'           => 'datetime',
        'last_ping_at'       => 'datetime',
        'oras_sai_office'    => 'datetime',
        'oras_fila_office'   => 'datetime',
        'current_latitude'   => 'decimal:7',
        'current_longitude'  => 'decimal:7',
        'current_accuracy'   => 'decimal:2',
        'current_speed'      => 'decimal:2',
        'total_distance_km'  => 'decimal:3',
        'is_inside_office'   => 'boolean',
        'is_at_destination'  => 'boolean',
        'is_active'          => 'boolean',
    ];

    // Status Constants (Section 5)
    public const STATUS_IN_OFFICE           = 'IN OFFICE';
    public const STATUS_OUTSIDE_OFFICE      = 'OUTSIDE OFFICE';
    public const STATUS_ON_OFFICIAL_DUTY    = 'ON OFFICIAL DUTY';
    public const STATUS_RETURNED_TO_OFFICE  = 'RETURNED TO OFFICE';
    public const STATUS_LOCATION_UNAVAILABLE = 'LOCATION UNAVAILABLE';
    public const STATUS_TRACKING_PAUSED     = 'TRACKING PAUSED';
    public const STATUS_COMPLETED           = 'COMPLETED';

    public function funcionario()
    {
        return $this->belongsTo(Funcionario::class, 'funcionario_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function fieldWorkRequest()
    {
        return $this->belongsTo(GpsFieldWorkRequest::class, 'field_work_request_id');
    }

    public function officeGeofence()
    {
        return $this->belongsTo(GpsOfficeGeofence::class, 'office_geofence_id');
    }

    public function locationLogs()
    {
        return $this->hasMany(GpsLocationLog::class, 'session_id')->orderBy('recorded_at', 'asc');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeAccessibleBy($query, User $user)
    {
        if ($user->isAdmin() || $user->isSuperAdmin()) {
            return $query;
        }

        $myFunc = $user->getFuncionarioRecord();
        if (!$myFunc) {
            return $query->where('user_id', $user->id);
        }

        $kargo = trim((string)($myFunc->kargo_actual ?: $myFunc->cargo));

        // Diretor Geral
        if (stripos($kargo, 'Diretor') !== false && stripos($kargo, 'Geral') !== false) {
            return $query->whereHas('funcionario', function ($q) use ($myFunc) {
                $q->where('diresaun_geral', $myFunc->diresaun_geral);
            })->orWhere('funcionario_id', $myFunc->id);
        }

        // Diretor Nacional
        if (stripos($kargo, 'Diretor') !== false && stripos($kargo, 'Nacional') !== false) {
            return $query->whereHas('funcionario', function ($q) use ($myFunc) {
                $q->where('diresaun_nacional', $myFunc->diresaun_nacional);
            })->orWhere('funcionario_id', $myFunc->id);
        }

        // Chefe Departamento
        if (stripos($kargo, 'Chefe') !== false && stripos($kargo, 'Departamento') !== false) {
            return $query->whereHas('funcionario', function ($q) use ($myFunc) {
                $q->where('departamento', $myFunc->departamento);
            })->orWhere('funcionario_id', $myFunc->id);
        }

        // Chefe Seccao
        if (stripos($kargo, 'Chefe') !== false && (stripos($kargo, 'Seccao') !== false || stripos($kargo, 'Seksaun') !== false)) {
            return $query->whereHas('funcionario', function ($q) use ($myFunc) {
                $q->where('departamento', $myFunc->departamento)
                  ->where('seccao', $myFunc->seccao);
            })->orWhere('funcionario_id', $myFunc->id);
        }

        // Staff
        return $query->where('funcionario_id', $myFunc->id);
    }

    /**
     * Process an incoming GPS location ping and update status + distance + logs
     */
    public function recordPing(float $lat, float $lng, ?float $accuracy = null, ?float $speed = null, ?int $battery = null, ?float $altitude = null, ?float $heading = null): GpsLocationLog
    {
        $geofence = $this->officeGeofence ?: GpsOfficeGeofence::getDefault();
        $distMeters = $geofence->calculateDistanceMeters($lat, $lng);
        $isInside = $distMeters <= (float)$geofence->radius_meters;

        // Calculate distance delta from previous position
        $distanceDeltaKm = 0;
        if ($this->current_latitude && $this->current_longitude) {
            $prevLat = (float)$this->current_latitude;
            $prevLng = (float)$this->current_longitude;
            $deltaMeters = $this->calculatePointsDistanceMeters($prevLat, $prevLng, $lat, $lng);
            // Only add if movement is realistic (e.g. > 5 meters to avoid GPS jitter, and < 100km single jump)
            if ($deltaMeters >= 5 && $deltaMeters <= 100000) {
                $distanceDeltaKm = $deltaMeters / 1000;
            }
        }

        // Determine new status
        $hasFieldWork = $this->field_work_request_id && $this->fieldWorkRequest;
        $now = now();
        $newStatus = $this->status;

        if ($hasFieldWork) {
            if ($isInside) {
                // If they already left office and returned
                if ($this->oras_sai_office) {
                    $newStatus = self::STATUS_RETURNED_TO_OFFICE;
                    if (!$this->oras_fila_office) {
                        $this->oras_fila_office = $now;
                    }
                } else {
                    $newStatus = self::STATUS_IN_OFFICE;
                }
            } else {
                $newStatus = self::STATUS_ON_OFFICIAL_DUTY;
                if (!$this->oras_sai_office) {
                    $this->oras_sai_office = $now;
                }
            }
        } else {
            if ($isInside) {
                $newStatus = self::STATUS_IN_OFFICE;
            } else {
                $newStatus = self::STATUS_OUTSIDE_OFFICE;
                if (!$this->oras_sai_office) {
                    $this->oras_sai_office = $now;
                }
            }
        }

        // Update session fields
        $this->current_latitude  = $lat;
        $this->current_longitude = $lng;
        $this->current_accuracy  = $accuracy;
        $this->current_speed     = $speed;
        $this->current_battery   = $battery;
        $this->is_inside_office  = $isInside;
        $this->status            = $newStatus;
        $this->last_ping_at      = $now;
        $this->total_distance_km = (float)$this->total_distance_km + $distanceDeltaKm;
        $this->save();

        // Create log entry
        return GpsLocationLog::create([
            'session_id'                   => $this->id,
            'funcionario_id'               => $this->funcionario_id,
            'latitude'                     => $lat,
            'longitude'                    => $lng,
            'accuracy'                     => $accuracy,
            'altitude'                     => $altitude,
            'speed'                        => $speed,
            'heading'                      => $heading,
            'battery_level'                => $battery,
            'status_at_time'               => $newStatus,
            'is_inside_geofence'           => $isInside,
            'distance_from_office_meters'  => $distMeters,
            'recorded_at'                  => $now,
        ]);
    }

    private function calculatePointsDistanceMeters(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000;
        $latFrom = deg2rad($lat1);
        $lonFrom = deg2rad($lon1);
        $latTo   = deg2rad($lat2);
        $lonTo   = deg2rad($lon2);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) +
            cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)));

        return $angle * $earthRadius;
    }

    public function getStatusBadgeHtml(): string
    {
        return match ($this->status) {
            self::STATUS_IN_OFFICE           => '<span class="badge bg-success bg-opacity-10 text-success border border-success px-2 py-1"><i class="bi bi-buildings-fill me-1"></i>IN OFFICE</span>',
            self::STATUS_OUTSIDE_OFFICE      => '<span class="badge bg-danger bg-opacity-10 text-danger border border-danger px-2 py-1"><i class="bi bi-geo-alt-fill me-1"></i>OUTSIDE OFFICE</span>',
            self::STATUS_ON_OFFICIAL_DUTY    => '<span class="badge bg-primary bg-opacity-10 text-primary border border-primary px-2 py-1"><i class="bi bi-briefcase-fill me-1"></i>ON OFFICIAL DUTY</span>',
            self::STATUS_RETURNED_TO_OFFICE  => '<span class="badge bg-info bg-opacity-10 text-info border border-info px-2 py-1"><i class="bi bi-arrow-return-left me-1"></i>RETURNED TO OFFICE</span>',
            self::STATUS_LOCATION_UNAVAILABLE=> '<span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary px-2 py-1"><i class="bi bi-slash-circle me-1"></i>LOCATION UNAVAILABLE</span>',
            self::STATUS_TRACKING_PAUSED     => '<span class="badge bg-warning bg-opacity-25 text-dark border border-warning px-2 py-1"><i class="bi bi-pause-circle-fill me-1"></i>TRACKING PAUSED</span>',
            self::STATUS_COMPLETED           => '<span class="badge bg-dark bg-opacity-10 text-dark border border-dark px-2 py-1"><i class="bi bi-check-all me-1"></i>COMPLETED</span>',
            default                          => '<span class="badge bg-secondary px-2 py-1">' . htmlspecialchars($this->status) . '</span>',
        };
    }
}
