<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Notice extends Model
{
    use HasFactory;

    protected $table = 'notices';

    protected $guarded = ['id'];

    protected $casts = [
        'data_publikasaun' => 'date',
        'data_hahu_validade' => 'date',
        'data_remata_validade' => 'date',
        'approved_at' => 'datetime',
        'is_pinned' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(NoticeCategory::class, 'category_id');
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function attachments()
    {
        return $this->hasMany(NoticeAttachment::class, 'notice_id');
    }

    public function reads()
    {
        return $this->hasMany(NoticeRead::class, 'notice_id');
    }

    public function readUsers()
    {
        return $this->belongsToMany(User::class, 'notice_reads', 'notice_id', 'user_id')
                    ->withPivot('read_at')
                    ->withTimestamps();
    }

    /**
     * Scope for active published notices
     */
    public function scopeActive($query)
    {
        $today = Carbon::now('Asia/Dili')->toDateString();
        return $query->where('status', 'Publika')
                     ->where(function ($q) use ($today) {
                         $q->whereNull('data_remata_validade')
                           ->orWhere('data_remata_validade', '>=', $today);
                     });
    }

    /**
     * Scope for expired notices (arkivu / validade remata)
     */
    public function scopeExpired($query)
    {
        $today = Carbon::now('Asia/Dili')->toDateString();
        return $query->where('status', 'Publika')
                     ->whereNotNull('data_remata_validade')
                     ->where('data_remata_validade', '<', $today);
    }

    /**
     * Scope ordered by importance and pinned status
     */
    public function scopePrioritized($query)
    {
        return $query->orderByDesc('is_pinned')
                     ->orderByRaw("CASE importance_level 
                         WHEN 'KRÍTIKU' THEN 1 
                         WHEN 'URJENTE' THEN 2 
                         WHEN 'IMPORTANTE' THEN 3 
                         ELSE 4 END ASC")
                     ->orderByDesc('data_publikasaun')
                     ->orderByDesc('id');
    }

    /**
     * Check if notice is active
     */
    public function isActive(): bool
    {
        if ($this->status !== 'Publika') return false;
        if (!$this->data_remata_validade) return true;
        $today = Carbon::now('Asia/Dili')->startOfDay();
        return $this->data_remata_validade->gte($today);
    }

    /**
     * Check if notice is expired
     */
    public function isExpired(): bool
    {
        if (!$this->data_remata_validade) return false;
        $today = Carbon::now('Asia/Dili')->startOfDay();
        return $this->data_remata_validade->lt($today);
    }

    /**
     * Check if notice is marked as "FOUN" (New) for a given user
     */
    public function isNewFor($user): bool
    {
        if (!$user) return false;
        $userId = $user instanceof User ? $user->id : (int)$user;

        // Has the user read it?
        $read = $this->reads()->where('user_id', $userId)->exists();
        if ($read) return false;

        // Is it published within the last 5 days?
        $pubDate = $this->data_publikasaun ?: $this->created_at;
        if (!$pubDate) return true;

        $fiveDaysAgo = Carbon::now('Asia/Dili')->subDays(5)->startOfDay();
        return Carbon::parse($pubDate)->gte($fiveDaysAgo);
    }

    /**
     * Mark notice as read by user
     */
    public function markAsReadBy($user): void
    {
        if (!$user) return;
        $userId = $user instanceof User ? $user->id : (int)$user;

        NoticeRead::firstOrCreate(
            ['notice_id' => $this->id, 'user_id' => $userId],
            ['read_at' => now()]
        );
    }

    /**
     * Importance badge CSS classes
     */
    public function getImportanceBadgeClassAttribute(): string
    {
        return match ($this->importance_level) {
            'KRÍTIKU' => 'bg-danger text-white border border-danger shadow-sm',
            'URJENTE' => 'bg-danger bg-opacity-10 text-danger border border-danger',
            'IMPORTANTE' => 'bg-warning bg-opacity-15 text-dark border border-warning',
            default => 'bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25',
        };
    }

    /**
     * Importance icon
     */
    public function getImportanceIconAttribute(): string
    {
        return match ($this->importance_level) {
            'KRÍTIKU' => 'bi-radioactive',
            'URJENTE' => 'bi-exclamation-octagon-fill',
            'IMPORTANTE' => 'bi-exclamation-triangle-fill',
            default => 'bi-info-circle-fill',
        };
    }

    /**
     * Featured image URL
     */
    public function getFeaturedImageUrlAttribute(): ?string
    {
        if ($this->featured_image && file_exists(public_path($this->featured_image))) {
            return asset($this->featured_image);
        }
        return null;
    }
}
