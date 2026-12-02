<?php

namespace App\Models\Agenda;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MinisterAgendaCategory extends Model
{
    protected $table = 'minister_agenda_categories';

    protected $fillable = [
        'name',
        'slug',
        'color',
        'icon',
        'description',
        'is_active',
        'order_index',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order_index' => 'integer',
    ];

    public function agendas(): HasMany
    {
        return $this->hasMany(MinisterAgenda::class, 'category_id');
    }
}
