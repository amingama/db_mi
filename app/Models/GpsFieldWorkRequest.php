<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GpsFieldWorkRequest extends Model
{
    use HasFactory;

    protected $table = 'gps_field_work_requests';

    protected $guarded = ['id'];

    protected $casts = [
        'data_servisu'      => 'date',
        'aprovado_em'      => 'datetime',
        'oras_sai_real'     => 'datetime',
        'oras_fila_real'    => 'datetime',
        'destinu_latitude'  => 'decimal:7',
        'destinu_longitude' => 'decimal:7',
        'destinu_radius'    => 'integer',
    ];

    public const STATUS_PENDENTE     = 'Pendente';
    public const STATUS_APROVA       = 'Aprova';
    public const STATUS_REJEITA      = 'Rejeita';
    public const STATUS_EM_ANDAMENTO = 'Em Andamento';
    public const STATUS_KOMPLETU     = 'Kompletu';
    public const STATUS_KANSELA      = 'Kansela';

    public function funcionario()
    {
        return $this->belongsTo(Funcionario::class, 'funcionario_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function superior()
    {
        return $this->belongsTo(Funcionario::class, 'superior_id');
    }

    public function aprovadoPor()
    {
        return $this->belongsTo(User::class, 'aprovado_por_user_id');
    }

    public function trackingSessions()
    {
        return $this->hasMany(GpsTrackingSession::class, 'field_work_request_id');
    }

    /**
     * Scope query to records accessible by given user according to organic hierarchy
     */
    public function scopeAccessibleBy($query, User $user)
    {
        if ($user->isAdmin() || $user->isSuperAdmin()) {
            return $query;
        }

        $myFunc = $user->getFuncionarioRecord();
        if (!$myFunc) {
            return $query->where('user_id', $user->id);
        }

        $kargo = trim((string)($myFunc->kargo_actual ?: $myFunc->cargo));

        // Diretor Geral
        if (stripos($kargo, 'Diretor') !== false && stripos($kargo, 'Geral') !== false) {
            return $query->where(function ($q) use ($myFunc, $user) {
                $q->where('diresaun_geral', $myFunc->diresaun_geral)
                  ->orWhere('funcionario_id', $myFunc->id)
                  ->orWhere('user_id', $user->id);
            });
        }

        // Diretor Nacional
        if (stripos($kargo, 'Diretor') !== false && stripos($kargo, 'Nacional') !== false) {
            return $query->where(function ($q) use ($myFunc, $user) {
                $q->where('diresaun_nacional', $myFunc->diresaun_nacional)
                  ->orWhere('funcionario_id', $myFunc->id)
                  ->orWhere('user_id', $user->id);
            });
        }

        // Chefe Departamento
        if (stripos($kargo, 'Chefe') !== false && stripos($kargo, 'Departamento') !== false) {
            return $query->where(function ($q) use ($myFunc, $user) {
                $q->where('departamento', $myFunc->departamento)
                  ->orWhere('funcionario_id', $myFunc->id)
                  ->orWhere('user_id', $user->id);
            });
        }

        // Chefe Seccao
        if (stripos($kargo, 'Chefe') !== false && (stripos($kargo, 'Seccao') !== false || stripos($kargo, 'Seksaun') !== false)) {
            return $query->where(function ($q) use ($myFunc, $user) {
                $q->where(function ($sq) use ($myFunc) {
                    $sq->where('departamento', $myFunc->departamento)
                       ->where('seccao', $myFunc->seccao);
                })
                ->orWhere('funcionario_id', $myFunc->id)
                ->orWhere('user_id', $user->id);
            });
        }

        // Regular Staff: only see own requests
        return $query->where(function ($q) use ($myFunc, $user) {
            $q->where('funcionario_id', $myFunc->id)
              ->orWhere('user_id', $user->id);
        });
    }

    /**
     * Check if user is authorized to approve this field work request
     */
    public function canBeApprovedBy(?User $user): bool
    {
        if (!$user) return false;

        if ($user->isAdmin() || $user->isSuperAdmin()) {
            return true;
        }

        $myFunc = $user->getFuncionarioRecord();
        if (!$myFunc) return false;

        // Cannot approve own request
        if ($this->funcionario_id && $this->funcionario_id == $myFunc->id) {
            return false;
        }
        if ($this->user_id && $this->user_id == $user->id) {
            return false;
        }

        // Direct designated superior
        if ($this->superior_id && $this->superior_id == $myFunc->id) {
            return true;
        }

        $kargo = trim((string)($myFunc->kargo_actual ?: $myFunc->cargo));

        // Chefe Seccao
        if (stripos($kargo, 'Chefe') !== false && (stripos($kargo, 'Seccao') !== false || stripos($kargo, 'Seksaun') !== false)) {
            if (!empty($myFunc->seccao) && !empty($this->seccao) &&
                strcasecmp($myFunc->seccao, $this->seccao) === 0 &&
                strcasecmp((string)$myFunc->departamento, (string)$this->departamento) === 0) {
                return true;
            }
        }

        // Chefe Departamento
        if (stripos($kargo, 'Chefe') !== false && stripos($kargo, 'Departamento') !== false) {
            if (!empty($myFunc->departamento) && !empty($this->departamento) &&
                strcasecmp($myFunc->departamento, $this->departamento) === 0) {
                return true;
            }
        }

        // Diretor Nacional
        if (stripos($kargo, 'Diretor') !== false && stripos($kargo, 'Nacional') !== false) {
            if (!empty($myFunc->diresaun_nacional) && !empty($this->diresaun_nacional) &&
                strcasecmp($myFunc->diresaun_nacional, $this->diresaun_nacional) === 0) {
                return true;
            }
        }

        // Diretor Geral
        if (stripos($kargo, 'Diretor') !== false && stripos($kargo, 'Geral') !== false) {
            if (!empty($myFunc->diresaun_geral) && !empty($this->diresaun_geral) &&
                strcasecmp($myFunc->diresaun_geral, $this->diresaun_geral) === 0) {
                return true;
            }
        }

        return false;
    }

    public function getStatusBadgeHtml(): string
    {
        return match ($this->status) {
            self::STATUS_APROVA       => '<span class="badge bg-success bg-opacity-10 text-success border border-success px-2 py-1"><i class="bi bi-check-circle-fill me-1"></i>Aprovadu</span>',
            self::STATUS_EM_ANDAMENTO => '<span class="badge bg-primary bg-opacity-10 text-primary border border-primary px-2 py-1"><i class="bi bi-geo-alt-fill me-1"></i>Em Andamento</span>',
            self::STATUS_KOMPLETU     => '<span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary px-2 py-1"><i class="bi bi-flag-fill me-1"></i>Kompletu</span>',
            self::STATUS_REJEITA      => '<span class="badge bg-danger bg-opacity-10 text-danger border border-danger px-2 py-1"><i class="bi bi-x-circle-fill me-1"></i>Rejeitadu</span>',
            self::STATUS_KANSELA      => '<span class="badge bg-dark bg-opacity-10 text-dark border border-dark px-2 py-1"><i class="bi bi-slash-circle me-1"></i>Kanseladu</span>',
            default                   => '<span class="badge bg-warning bg-opacity-25 text-dark border border-warning px-2 py-1"><i class="bi bi-clock-history me-1"></i>Pendente</span>',
        };
    }
}
