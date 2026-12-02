<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CorrespondenceNotification extends Model
{
    use HasFactory;

    protected $table = 'correspondence_notifications';

    protected $guarded = ['id'];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public static function notifyUser(int $userId, string $title, string $message, ?string $actionUrl = null, ?string $type = null, ?int $corrId = null): self
    {
        return self::create([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'action_url' => $actionUrl,
            'correspondence_type' => $type,
            'correspondence_id' => $corrId,
            'is_read' => false,
        ]);
    }
}
