<?php

namespace App\Models\Agenda;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class MinisterAgendaAuditLog extends Model
{
    protected $table = 'minister_agenda_audit_logs';

    protected $fillable = [
        'agenda_id',
        'user_id',
        'action',
        'old_values',
        'new_values',
        'description',
        'ip_address',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];

    public function agenda(): BelongsTo
    {
        return $this->belongsTo(MinisterAgenda::class, 'agenda_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Helper to log an event.
     */
    public static function log($agendaId, $action, $description, $old = null, $new = null)
    {
        return self::create([
            'agenda_id' => $agendaId,
            'user_id' => auth()->id(),
            'action' => $action,
            'old_values' => $old,
            'new_values' => $new,
            'description' => $description,
            'ip_address' => request()->ip(),
        ]);
    }
}
