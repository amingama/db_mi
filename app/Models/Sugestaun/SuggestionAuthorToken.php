<?php

namespace App\Models\Sugestaun;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class SuggestionAuthorToken extends Model
{
    use HasFactory;

    protected $table = 'suggestion_author_tokens';

    protected $fillable = [
        'user_id',
        'suggestion_id',
        'tracking_token',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function suggestion()
    {
        return $this->belongsTo(Suggestion::class, 'suggestion_id');
    }
}
