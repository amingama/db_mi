<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SystemBackup extends Model
{
    protected $table = 'system_backups';

    public $timestamps = false;

    protected $fillable = [
        'file_name',
        'file_path',
        'file_size',
        'type',
        'status',
        'is_encrypted',
        'sha256_hash',
        'verified_at',
        'notes',
        'created_by',
        'created_at',
    ];

    protected $casts = [
        'created_at'   => 'datetime',
        'verified_at'  => 'datetime',
        'is_encrypted' => 'boolean',
        'file_size'    => 'integer',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Human-readable file size helper
     */
    public function getFormattedSizeAttribute(): string
    {
        $bytes = $this->file_size;
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        }
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        }
        return $bytes . ' B';
    }
}
