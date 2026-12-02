<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NoticeAttachment extends Model
{
    use HasFactory;

    protected $table = 'notice_attachments';

    protected $guarded = ['id'];

    public function notice()
    {
        return $this->belongsTo(Notice::class, 'notice_id');
    }

    public function getHumanFileSizeAttribute(): string
    {
        $bytes = $this->file_size;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 0) . ' KB';
        }
        return $bytes . ' B';
    }

    public function getIsImageAttribute(): bool
    {
        return in_array(strtolower($this->file_type), ['jpg', 'jpeg', 'png', 'webp', 'gif']);
    }

    public function getIsPdfAttribute(): bool
    {
        return strtolower($this->file_type) === 'pdf';
    }

    public function getIconClassAttribute(): string
    {
        $ext = strtolower($this->file_type);
        return match ($ext) {
            'pdf' => 'bi-file-earmark-pdf-fill text-danger',
            'doc', 'docx' => 'bi-file-earmark-word-fill text-primary',
            'xls', 'xlsx' => 'bi-file-earmark-excel-fill text-success',
            'ppt', 'pptx' => 'bi-file-earmark-ppt-fill text-warning',
            'zip', 'rar', '7z' => 'bi-file-earmark-zip-fill text-secondary',
            'jpg', 'jpeg', 'png', 'webp' => 'bi-file-earmark-image-fill text-info',
            default => 'bi-file-earmark-fill text-muted',
        };
    }
}
