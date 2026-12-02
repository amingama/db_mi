<?php

namespace App\Models\Sugestaun;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class SuggestionResponse extends Model
{
    use HasFactory;

    protected $table = 'suggestion_responses';

    protected $fillable = [
        'suggestion_id',
        'sender_type',
        'authority_user_id',
        'sender_display_title',
        'response_type',
        'message',
    ];

    public function suggestion()
    {
        return $this->belongsTo(Suggestion::class, 'suggestion_id');
    }

    public function authorityUser()
    {
        return $this->belongsTo(User::class, 'authority_user_id');
    }

    public function isFromAuthor(): bool
    {
        return $this->sender_type === 'anonymous_author';
    }

    public function isFromAuthority(): bool
    {
        return $this->sender_type === 'authority';
    }
}
