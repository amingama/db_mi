<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SecurityLoginLog extends Model
{
    protected $table = 'security_login_logs';

    public $timestamps = false;

    protected $guarded = ['id'];

    protected $casts = [
        'is_suspicious' => 'boolean',
        'created_at'    => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public static function logEvent(
        string $eventType,
        ?int $userId,
        ?string $identifier,
        bool $isSuspicious = false,
        ?string $details = null
    ): self {
        return self::create([
            'user_id'       => $userId,
            'identifier'    => mb_substr((string) $identifier, 0, 255),
            'event_type'    => $eventType,
            'ip_address'    => request()?->ip(),
            'user_agent'    => mb_substr((string) (request()?->userAgent() ?? ''), 0, 255),
            'is_suspicious' => $isSuspicious,
            'details'       => $details,
            'created_at'    => now(),
        ]);
    }
}
