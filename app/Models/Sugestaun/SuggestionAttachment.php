<?php

namespace App\Models\Sugestaun;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuggestionAttachment extends Model
{
    use HasFactory;

    protected $table = 'suggestion_attachments';

    protected $fillable = [
        'suggestion_id',
        'response_id',
        'uploaded_by_type',
        'original_name',
        'file_path',
        'file_type',
        'file_size',
    ];

    public function suggestion()
    {
        return $this->belongsTo(Suggestion::class, 'suggestion_id');
    }

    public function response()
    {
        return $this->belongsTo(SuggestionResponse::class, 'response_id');
    }

    public function getFileSizeFormattedAttribute(): string
    {
        $bytes = $this->file_size;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1) . ' KB';
        }
        return $bytes . ' B';
    }

    public function getFileIconAttribute(): string
    {
        $type = strtolower($this->file_type);
        if (str_contains($type, 'pdf')) return 'bi-file-earmark-pdf-fill text-danger';
        if (str_contains($type, 'word') || str_contains($type, 'doc')) return 'bi-file-earmark-word-fill text-primary';
        if (str_contains($type, 'image') || str_contains($type, 'jpg') || str_contains($type, 'png')) return 'bi-file-earmark-image-fill text-success';
        return 'bi-file-earmark-fill text-secondary';
    }
}
