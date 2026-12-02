<?php

namespace App\Models\Sugestaun;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class SuggestionForwardHistory extends Model
{
    use HasFactory;

    protected $table = 'suggestion_forward_histories';

    protected $fillable = [
        'suggestion_id',
        'from_user_id',
        'to_user_id',
        'forward_level',
        'notes',
    ];

    public function suggestion()
    {
        return $this->belongsTo(Suggestion::class, 'suggestion_id');
    }

    public function fromUser()
    {
        return $this->belongsTo(User::class, 'from_user_id');
    }

    public function toUser()
    {
        return $this->belongsTo(User::class, 'to_user_id');
    }
}
