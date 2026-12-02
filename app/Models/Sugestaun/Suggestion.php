<?php

namespace App\Models\Sugestaun;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\DiresaunGeral;
use App\Models\DiresaunNacional;
use App\Models\Departamento;
use App\Models\Seccao;
use App\Models\User;

class Suggestion extends Model
{
    use HasFactory;

    protected $table = 'suggestions';

    protected $fillable = [
        'protocol_number',
        'tracking_token',
        'title',
        'category_id',
        'category_name',
        'priority',
        'recipient_level',
        'diresaun_geral_id',
        'diresaun_nacional_id',
        'departamento_id',
        'seccao_id',
        'recipient_user_id',
        'recipient_title',
        'description',
        'solution_proposal',
        'status',
        'current_handler_id',
        'read_at',
        'first_responded_at',
        'resolved_at',
        'archived_at',
        'is_anonymous',
    ];

    protected $casts = [
        'read_at' => 'datetime',
        'first_responded_at' => 'datetime',
        'resolved_at' => 'datetime',
        'archived_at' => 'datetime',
        'is_anonymous' => 'boolean',
    ];

    // Author display is ALWAYS strictly ANONYMOUS
    public function getAuthorDisplayAttribute(): string
    {
        return 'ANÓNIMU';
    }

    public function category()
    {
        return $this->belongsTo(SuggestionCategory::class, 'category_id');
    }

    public function diresaunGeral()
    {
        return $this->belongsTo(DiresaunGeral::class, 'diresaun_geral_id');
    }

    public function diresaunNacional()
    {
        return $this->belongsTo(DiresaunNacional::class, 'diresaun_nacional_id');
    }

    public function departamento()
    {
        return $this->belongsTo(Departamento::class, 'departamento_id');
    }

    public function seccao()
    {
        return $this->belongsTo(Seccao::class, 'seccao_id');
    }

    public function recipientUser()
    {
        return $this->belongsTo(User::class, 'recipient_user_id');
    }

    public function currentHandler()
    {
        return $this->belongsTo(User::class, 'current_handler_id');
    }

    public function responses()
    {
        return $this->hasMany(SuggestionResponse::class, 'suggestion_id')->orderBy('created_at', 'asc');
    }

    public function attachments()
    {
        return $this->hasMany(SuggestionAttachment::class, 'suggestion_id');
    }

    public function forwardHistories()
    {
        return $this->hasMany(SuggestionForwardHistory::class, 'suggestion_id')->orderBy('created_at', 'desc');
    }

    public function auditLogs()
    {
        return $this->hasMany(SuggestionAuditLog::class, 'suggestion_id')->orderBy('created_at', 'desc');
    }

    // Helper status badge label and color
    public function getStatusInfoAttribute(): array
    {
        return match ($this->status) {
            'submetidu' => ['label' => 'Submetidu', 'badge' => 'primary', 'icon' => 'bi-send'],
            'simu_ona' => ['label' => 'Simu Ona', 'badge' => 'info', 'icon' => 'bi-envelope-open'],
            'pendente_analise' => ['label' => 'Pendente Análise', 'badge' => 'warning', 'icon' => 'bi-hourglass-split'],
            'em_analise' => ['label' => 'Iha Análise', 'badge' => 'warning text-dark', 'icon' => 'bi-search'],
            'encaminhadu' => ['label' => 'Encaminhadu', 'badge' => 'info', 'icon' => 'bi-arrow-right-circle'],
            'pendente_resposta' => ['label' => 'Pendente Resposta', 'badge' => 'secondary', 'icon' => 'bi-clock-history'],
            'respondidu' => ['label' => 'Respondidu', 'badge' => 'success', 'icon' => 'bi-reply-fill'],
            'rezolvidu' => ['label' => 'Rezolvidu', 'badge' => 'success', 'icon' => 'bi-check-circle-fill'],
            'la_aprova' => ['label' => 'La Aprova', 'badge' => 'danger', 'icon' => 'bi-x-circle-fill'],
            'arkivadu' => ['label' => 'Arquivadu', 'badge' => 'dark', 'icon' => 'bi-archive-fill'],
            default => ['label' => ucfirst($this->status), 'badge' => 'secondary', 'icon' => 'bi-circle'],
        };
    }

    public function getPriorityBadgeAttribute(): array
    {
        return match ($this->priority) {
            'urjente' => ['label' => 'Urjente', 'badge' => 'danger', 'icon' => 'bi-exclamation-triangle-fill'],
            'importante' => ['label' => 'Importante', 'badge' => 'warning text-dark', 'icon' => 'bi-exclamation-circle'],
            default => ['label' => 'Normal', 'badge' => 'secondary', 'icon' => 'bi-dash-circle'],
        };
    }

    public function getRecipientDisplayAttribute(): string
    {
        if ($this->recipientUser) {
            return $this->recipientUser->name . ' (' . ($this->recipient_title ?? $this->recipient_level) . ')';
        }
        if (!empty($this->recipient_title)) {
            return $this->recipient_title;
        }
        return match ($this->recipient_level) {
            'diretor_geral' => 'Diretor Jerál',
            'diretor_nacional' => 'Diretor Nasionál',
            'chefe_departamento' => 'Chefe Departamentu',
            'chefe_seccao' => 'Chefe Seksaun',
            default => 'Superior Hierárkiku',
        };
    }
}
