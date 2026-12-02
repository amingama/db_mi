<?php

namespace App\Models\Agenda;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class MinisterAgendaAttachment extends Model
{
    protected $table = 'minister_agenda_attachments';

    protected $fillable = [
        'agenda_id',
        'file_name',
        'file_path',
        'file_type',
        'file_size',
        'uploaded_by',
    ];

    public function agenda(): BelongsTo
    {
        return $this->belongsTo(MinisterAgenda::class, 'agenda_id');
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
