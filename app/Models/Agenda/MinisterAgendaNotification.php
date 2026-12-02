<?php

namespace App\Models\Agenda;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class MinisterAgendaNotification extends Model
{
    protected $table = 'minister_agenda_notifications';

    protected $fillable = [
        'agenda_id',
        'user_id',
        'title',
        'message',
        'type',
        'is_read',
        'read_at',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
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
     * Helper to broadcast a notification to all authorized users or specific user.
     */
    public static function createBroadcast($agendaId, $title, $message, $type)
    {
        return self::create([
            'agenda_id' => $agendaId,
            'user_id' => null, // Broadcast to all
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'is_read' => false,
        ]);
    }
}
