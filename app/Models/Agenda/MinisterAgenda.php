<?php

namespace App\Models\Agenda;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\User;
use App\Models\Departamento;

class MinisterAgenda extends Model
{
    use SoftDeletes;

    protected $table = 'minister_agendas';

    protected $fillable = [
        'agenda_number',
        'title',
        'slug',
        'category_id',
        'category_name',
        'description',
        'activity_date',
        'start_time',
        'end_time',
        'location',
        'location_maps_url',
        'objective',
        'entities_involved',
        'participants',
        'responsible_person',
        'departamento_id',
        'department_name',
        'priority',
        'confidentiality',
        'status',
        'status_notes',
        'additional_notes',
        'created_by',
        'updated_by',
        'published_at',
        'completed_at',
    ];

    protected $casts = [
        'activity_date' => 'date',
        'published_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(MinisterAgendaCategory::class, 'category_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function departamento(): BelongsTo
    {
        return $this->belongsTo(Departamento::class, 'departamento_id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(MinisterAgendaAttachment::class, 'agenda_id');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(MinisterAgendaNotification::class, 'agenda_id');
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(MinisterAgendaAuditLog::class, 'agenda_id')->orderBy('created_at', 'desc');
    }

    /**
     * Scope: Filter agendas visible to given user.
     */
    public function scopeAccessibleBy($query, $user)
    {
        if (!$user) {
            return $query->where('status', '!=', 'draft')
                         ->where('confidentiality', 'public');
        }

        $canManage = MinisterAgendaPermission::canUserManage($user);
        $canConfidential = MinisterAgendaPermission::canUserViewConfidential($user);

        if ($canManage) {
            // Can see all statuses including draft, public and confidential
            return $query;
        }

        return $query->where(function ($q) use ($canConfidential) {
            // Normal authorized employee
            $q->where('status', '!=', 'draft');

            if (!$canConfidential) {
                $q->whereIn('confidentiality', ['public', 'internal_mi']);
            }
        });
    }

    /**
     * Scope: Agendas for today.
     */
    public function scopeToday($query)
    {
        return $query->whereDate('activity_date', today());
    }

    /**
     * Scope: Agendas for tomorrow.
     */
    public function scopeTomorrow($query)
    {
        return $query->whereDate('activity_date', today()->addDay());
    }

    /**
     * Scope: Agendas for this week.
     */
    public function scopeThisWeek($query)
    {
        return $query->whereBetween('activity_date', [today()->startOfWeek(), today()->endOfWeek()]);
    }

    /**
     * Scope: Agendas for this month.
     */
    public function scopeThisMonth($query)
    {
        return $query->whereYear('activity_date', today()->year)
                     ->whereMonth('activity_date', today()->month);
    }

    /**
     * Badge CSS class for status.
     */
    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'draft' => ['class' => 'bg-secondary', 'label' => 'Draft'],
            'published' => ['class' => 'bg-primary', 'label' => 'Publika'],
            'confirmed' => ['class' => 'bg-success', 'label' => 'Konfirmadu'],
            'rescheduled' => ['class' => 'bg-warning text-dark', 'label' => 'Mudansa Oráriu'],
            'postponed' => ['class' => 'bg-info text-dark', 'label' => 'Adia'],
            'cancelled' => ['class' => 'bg-danger', 'label' => 'Kanseladu'],
            'completed' => ['class' => 'bg-dark', 'label' => 'Remata Ona'],
            default => ['class' => 'bg-secondary', 'label' => ucfirst($this->status)],
        };
    }

    /**
     * Priority badge attribute.
     */
    public function getPriorityBadgeAttribute(): array
    {
        return match ($this->priority) {
            'urgente' => ['class' => 'bg-danger', 'label' => 'Urgente'],
            'alta' => ['class' => 'bg-warning text-dark', 'label' => 'Alta'],
            default => ['class' => 'bg-info text-dark', 'label' => 'Normal'],
        };
    }

    /**
     * Confidentiality badge.
     */
    public function getConfidentialityBadgeAttribute(): array
    {
        return match ($this->confidentiality) {
            'confidential_cabinet' => ['class' => 'bg-danger', 'label' => 'Konfidensiál Gabinete'],
            'internal_mi' => ['class' => 'bg-primary', 'label' => 'Internu MI'],
            default => ['class' => 'bg-success', 'label' => 'Públiku'],
        };
    }
}
