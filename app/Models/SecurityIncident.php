<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SecurityIncident extends Model
{
    protected $table = 'security_incidents';

    protected $guarded = ['id'];

    protected $casts = [
        'resolved_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function resolver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    public static function report(
        string $severity,
        string $category,
        string $title,
        string $description,
        ?int $userId = null
    ): self {
        return self::create([
            'severity'    => strtoupper($severity),
            'category'    => $category,
            'title'       => mb_substr($title, 0, 255),
            'description' => $description,
            'user_id'     => $userId,
            'ip_address'  => request()?->ip(),
            'status'      => 'open',
        ]);
    }
}
