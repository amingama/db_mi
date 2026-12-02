<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SystemAuditLog extends Model
{
    protected $table = 'system_audit_logs';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'action',
        'module',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    private const SENSITIVE_KEYS = [
        'password',
        'current_password',
        'password_confirmation',
        'token',
        '_token',
        'remember_token',
        'secret',
        'two_factor_secret',
        'two_factor_otp_code',
        'session',
        'session_id',
        'app_key',
        'api_key',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Recursively redact sensitive credentials/tokens before saving to audit log.
     */
    private static function sanitizePayload(mixed $data): mixed
    {
        if (is_array($data)) {
            $clean = [];
            foreach ($data as $key => $val) {
                $lower = strtolower((string) $key);
                $isSensitive = false;
                foreach (self::SENSITIVE_KEYS as $sk) {
                    if (str_contains($lower, $sk)) {
                        $isSensitive = true;
                        break;
                    }
                }
                $clean[$key] = $isSensitive ? '[REDACTED]' : self::sanitizePayload($val);
            }
            return $clean;
        }
        return $data;
    }

    /**
     * Record a system audit log entry safely.
     */
    public static function record(string $action, string $module = 'system', mixed $old = null, mixed $new = null, ?int $userId = null): ?static
    {
        try {
            $cleanOld = self::sanitizePayload($old);
            $cleanNew = self::sanitizePayload($new);

            return static::create([
                'user_id'    => $userId ?? auth()->id(),
                'action'     => mb_substr($action, 0, 255),
                'module'     => mb_substr($module, 0, 100),
                'old_values' => $cleanOld === null ? null : (is_array($cleanOld) ? json_encode($cleanOld, JSON_UNESCAPED_UNICODE) : (string) $cleanOld),
                'new_values' => $cleanNew === null ? null : (is_array($cleanNew) ? json_encode($cleanNew, JSON_UNESCAPED_UNICODE) : (string) $cleanNew),
                'ip_address' => request()?->ip(),
                'user_agent' => mb_substr((string) (request()?->userAgent() ?? ''), 0, 255),
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {
            return null;
        }
    }
}
