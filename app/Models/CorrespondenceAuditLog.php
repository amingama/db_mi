<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CorrespondenceAuditLog extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'correspondence_audit_logs';

    protected $guarded = ['id'];

    protected $casts = [
        'metadata' => 'array',
        'created_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public static function log(string $action, string $description, ?string $type = null, ?int $corrId = null, ?array $metadata = null): self
    {
        $user = auth()->user();

        return self::create([
            'user_id' => $user?->id,
            'user_name' => $user?->name ?? 'Sistema',
            'user_role' => $user?->role ?? 'system',
            'action' => $action,
            'correspondence_type' => $type,
            'correspondence_id' => $corrId,
            'description' => $description,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'metadata' => $metadata,
            'created_at' => now(),
        ]);
    }
}
