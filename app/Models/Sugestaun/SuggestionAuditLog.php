<?php

namespace App\Models\Sugestaun;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class SuggestionAuditLog extends Model
{
    use HasFactory;

    protected $table = 'suggestion_audit_logs';

    protected $fillable = [
        'suggestion_id',
        'user_id',
        'action',
        'description',
    ];

    public function suggestion()
    {
        return $this->belongsTo(Suggestion::class, 'suggestion_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public static function log(int $suggestionId, ?int $userId, string $action, ?string $description = null): self
    {
        return self::create([
            'suggestion_id' => $suggestionId,
            'user_id' => $userId,
            'action' => $action,
            'description' => $description,
        ]);
    }
}
