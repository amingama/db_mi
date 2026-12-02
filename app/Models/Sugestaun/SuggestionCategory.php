<?php

namespace App\Models\Sugestaun;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuggestionCategory extends Model
{
    use HasFactory;

    protected $table = 'suggestion_categories';

    protected $fillable = [
        'code',
        'name',
        'icon',
        'badge_color',
        'description',
        'is_active',
        'order_index',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order_index' => 'integer',
    ];

    public function suggestions()
    {
        return $this->hasMany(Suggestion::class, 'category_id');
    }
}
