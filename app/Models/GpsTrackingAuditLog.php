<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GpsTrackingAuditLog extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'gps_tracking_audit_logs';

    protected $guarded = ['id'];

    protected $casts = [
        'details'    => 'array',
        'created_at' => 'datetime',
    ];

    public static function log(string $action, ?int $targetFuncId = null, ?string $targetFuncName = null, ?array $details = null): self
    {
        $user = auth()->user();
        return self::create([
            'user_id'                => $user ? $user->id : null,
            'user_name'              => $user ? $user->name : 'Sistema',
            'action'                 => $action,
            'target_funcionario_id'  => $targetFuncId,
            'target_funcionario_name'=> $targetFuncName,
            'ip_address'             => request()->ip(),
            'user_agent'             => request()->userAgent(),
            'details'                => $details,
            'created_at'             => now(),
        ]);
    }
}
