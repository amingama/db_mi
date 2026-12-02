<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendanceRecord extends Model
{
    use HasFactory;

    protected $table = 'attendance_records';

    protected $guarded = ['id'];

    protected $casts = [
        'attendance_date' => 'date',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'gps_accuracy' => 'decimal:2',
        'distance_from_office' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function funcionario()
    {
        return $this->belongsTo(Funcionario::class, 'employee_id', 'numero_id');
    }

    public static function getTypeLabel(string $type): string
    {
        return match ($type) {
            'clock_in_morning' => 'Clock In Dadeer',
            'clock_out_lunch' => 'Clock Out Almósu',
            'clock_in_afternoon' => 'Clock In Loraik',
            'clock_out_evening' => 'Clock Out Kalan',
            default => $type,
        };
    }

    public function getTypeLabelAttribute(): string
    {
        return self::getTypeLabel($this->attendance_type);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->verification_status) {
            'On Time' => '<span class="badge bg-success">Pontuál</span>',
            'Late' => '<span class="badge bg-warning text-dark">Atrasu</span>',
            'Early Departure' => '<span class="badge bg-info text-dark">Sai Seduk</span>',
            'Emergency Meeting' => '<span class="badge bg-primary">Reuniaun Emerjénsia</span>',
            'Official Duty' => '<span class="badge bg-secondary">Servisu Ofisiál</span>',
            'Special Work' => '<span class="badge bg-dark">Servisu Espesiál</span>',
            'Suspicious' => '<span class="badge bg-danger">Suspeitu</span>',
            default => '<span class="badge bg-light text-dark">' . e($this->verification_status) . '</span>',
        };
    }
}
