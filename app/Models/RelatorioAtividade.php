<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class RelatorioAtividade extends Model
{
    use HasFactory;

    protected $table = 'relatorio_atividades';

    protected $guarded = ['id'];

    protected $casts = [
        'data_atividade' => 'date',
        'aprovado_em' => 'datetime',
        'historico_revisao' => 'array',
    ];

    // Status Constants
    public const STATUS_PENDENTE = 'Pendente';
    public const STATUS_APROVA   = 'Aprova';
    public const STATUS_REJEITA  = 'Rejeita';
    public const STATUS_REVISAO  = 'Revisão';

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

    /**
     * Scope query to only reports accessible by the given user
     * according to institutional hierarchy and organic units.
     */
    public function scopeAccessibleBy($query, User $user)
    {
        // 1. SuperAdmin / Admin has full visibility
        if ($user->isAdmin() || $user->isSuperAdmin()) {
            return $query;
        }

        $myFunc = $user->getFuncionarioRecord();
        if (!$myFunc) {
            return $query->where('user_id', $user->id);
        }

        $kargo = trim((string)($myFunc->kargo_actual ?: $myFunc->cargo));

        // 2. Diretor Geral: sees all reports within their Direção-Geral, plus own
        if (stripos($kargo, 'Diretor') !== false && stripos($kargo, 'Geral') !== false) {
            return $query->where(function ($q) use ($myFunc, $user) {
                $q->where('diresaun_geral', $myFunc->diresaun_geral)
                  ->orWhere('funcionario_id', $myFunc->id)
                  ->orWhere('user_id', $user->id);
            });
        }

        // 3. Diretor Nacional: sees all reports within their Direção Nacional, plus own
        if (stripos($kargo, 'Diretor') !== false && stripos($kargo, 'Nacional') !== false) {
            return $query->where(function ($q) use ($myFunc, $user) {
                $q->where('diresaun_nacional', $myFunc->diresaun_nacional)
                  ->orWhere('funcionario_id', $myFunc->id)
                  ->orWhere('user_id', $user->id);
            });
        }

        // 4. Chefe Departamento: sees all reports in their Departamento, plus own
        if (stripos($kargo, 'Chefe') !== false && stripos($kargo, 'Departamento') !== false) {
            return $query->where(function ($q) use ($myFunc, $user) {
                $q->where('departamento', $myFunc->departamento)
                  ->orWhere('funcionario_id', $myFunc->id)
                  ->orWhere('user_id', $user->id);
            });
        }

        // 5. Chefe Seccao: sees reports in their Seccao + Departamento, plus own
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

        // 6. Regular Staff / Employee: sees only their own reports
        return $query->where(function ($q) use ($myFunc, $user) {
            $q->where('funcionario_id', $myFunc->id)
              ->orWhere('user_id', $user->id);
        });
    }

    /**
     * Check if a user is allowed to approve/reject/request revision for this report.
     */
    public function canBeApprovedBy(?User $user): bool
    {
        if (!$user) return false;

        // Admin & SuperAdmin can always approve
        if ($user->isAdmin() || $user->isSuperAdmin()) {
            return true;
        }

        $myFunc = $user->getFuncionarioRecord();
        if (!$myFunc) return false;

        // Cannot approve own report
        if ($this->funcionario_id && $this->funcionario_id == $myFunc->id) {
            return false;
        }
        if ($this->user_id && $this->user_id == $user->id) {
            return false;
        }

        // Directly assigned superior
        if ($this->superior_id && $this->superior_id == $myFunc->id) {
            return true;
        }

        $kargo = trim((string)($myFunc->kargo_actual ?: $myFunc->cargo));

        // Chefe Seccao of same section
        if (stripos($kargo, 'Chefe') !== false && (stripos($kargo, 'Seccao') !== false || stripos($kargo, 'Seksaun') !== false)) {
            if (!empty($myFunc->seccao) && !empty($this->seccao) &&
                strcasecmp($myFunc->seccao, $this->seccao) === 0 &&
                strcasecmp((string)$myFunc->departamento, (string)$this->departamento) === 0) {
                return true;
            }
        }

        // Chefe Departamento of same department
        if (stripos($kargo, 'Chefe') !== false && stripos($kargo, 'Departamento') !== false) {
            if (!empty($myFunc->departamento) && !empty($this->departamento) &&
                strcasecmp($myFunc->departamento, $this->departamento) === 0) {
                return true;
            }
        }

        // Diretor Nacional of same direction
        if (stripos($kargo, 'Diretor') !== false && stripos($kargo, 'Nacional') !== false) {
            if (!empty($myFunc->diresaun_nacional) && !empty($this->diresaun_nacional) &&
                strcasecmp($myFunc->diresaun_nacional, $this->diresaun_nacional) === 0) {
                return true;
            }
        }

        // Diretor Geral of same general direction
        if (stripos($kargo, 'Diretor') !== false && stripos($kargo, 'Geral') !== false) {
            if (!empty($myFunc->diresaun_geral) && !empty($this->diresaun_geral) &&
                strcasecmp($myFunc->diresaun_geral, $this->diresaun_geral) === 0) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if a user can edit/delete this report.
     */
    public function canBeEditedBy(?User $user): bool
    {
        if (!$user) return false;

        if ($user->isAdmin() || $user->isSuperAdmin()) {
            return true;
        }

        $myFunc = $user->getFuncionarioRecord();
        $isOwner = ($this->user_id && $this->user_id == $user->id) || ($myFunc && $this->funcionario_id == $myFunc->id);

        if (!$isOwner) return false;

        // Owner can edit only if Pendente or Revisão
        return in_array($this->status, [self::STATUS_PENDENTE, self::STATUS_REVISAO]);
    }

    /**
     * Automatically resolve immediate supervisor based on organic hierarchy.
     */
    public static function resolveSuperior(Funcionario $f): array
    {
        $kargo = trim((string)($f->kargo_actual ?: $f->cargo));

        // 1. If employee is regular staff in a Seccao (not Chefe Seccao)
        if (!empty($f->seccao) && stripos($kargo, 'Chefe') === false && stripos($kargo, 'Diretor') === false) {
            $chefeSec = Funcionario::where('seccao', $f->seccao)
                ->where('departamento', $f->departamento)
                ->where('id', '!=', $f->id)
                ->where(function ($q) {
                    $q->where('kargo_actual', 'like', '%Chefe%Seccao%')
                      ->orWhere('kargo_actual', 'like', '%Chefe%Seksaun%')
                      ->orWhere('cargo', 'like', '%SEKSAUN%')
                      ->orWhere('cargo', 'like', '%SECCAO%');
                })
                ->first();

            if ($chefeSec) {
                return [
                    'superior_id'    => $chefeSec->id,
                    'superior_kargo' => 'Chefe Seksaun',
                    'superior_naran' => $chefeSec->naran_kompletu,
                ];
            }
        }

        // 2. If employee reports directly to Departamento OR is Chefe Seccao
        if (!empty($f->departamento) && !(stripos($kargo, 'Chefe') !== false && stripos($kargo, 'Departamento') !== false) && stripos($kargo, 'Diretor') === false) {
            $chefeDep = Funcionario::where('departamento', $f->departamento)
                ->where('id', '!=', $f->id)
                ->where(function ($q) {
                    $q->where('kargo_actual', 'like', '%Chefe%Departamento%')
                      ->orWhere('cargo', 'like', '%CHEFE DE DEPARTAMENTO%');
                })
                ->first();

            if ($chefeDep) {
                return [
                    'superior_id'    => $chefeDep->id,
                    'superior_kargo' => 'Chefe Departamentu',
                    'superior_naran' => $chefeDep->naran_kompletu,
                ];
            }
        }

        // 3. If employee reports directly to Diretor Nacional OR is Chefe Departamento
        if (!empty($f->diresaun_nacional) && !(stripos($kargo, 'Diretor') !== false && stripos($kargo, 'Nacional') !== false) && !(stripos($kargo, 'Diretor') !== false && stripos($kargo, 'Geral') !== false)) {
            $dirNac = Funcionario::where('diresaun_nacional', $f->diresaun_nacional)
                ->where('id', '!=', $f->id)
                ->where(function ($q) {
                    $q->where('kargo_actual', 'like', '%Diretor%Nacional%')
                      ->orWhere('cargo', 'like', '%DIRECTOR NACIONAL%');
                })
                ->first();

            if ($dirNac) {
                return [
                    'superior_id'    => $dirNac->id,
                    'superior_kargo' => 'Diretor Nasionál',
                    'superior_naran' => $dirNac->naran_kompletu,
                ];
            }
        }

        // 4. If employee reports directly to Diretor Geral OR is Diretor Nacional
        if (!empty($f->diresaun_geral) && !(stripos($kargo, 'Diretor') !== false && stripos($kargo, 'Geral') !== false)) {
            $dirGer = Funcionario::where('diresaun_geral', $f->diresaun_geral)
                ->where('id', '!=', $f->id)
                ->where(function ($q) {
                    $q->where('kargo_actual', 'like', '%Diretor%Geral%')
                      ->orWhere('cargo', 'like', '%DIRECTOR GERAL%');
                })
                ->first();

            if ($dirGer) {
                return [
                    'superior_id'    => $dirGer->id,
                    'superior_kargo' => 'Diretor Jerál',
                    'superior_naran' => $dirGer->naran_kompletu,
                ];
            }
        }

        // 5. Fallback: Ministry / Cabinet / SuperAdmin
        return [
            'superior_id'    => null,
            'superior_kargo' => 'Ministru / Gabinete',
            'superior_naran' => 'Gabinete Ministru / Administrasaun',
        ];
    }

    /**
     * Check if report submission is allowed for a specific date (Monday - Friday and not holiday).
     */
    public static function checkWorkdaySubmissionAllowed(?string $date = null): array
    {
        $dt = $date ? Carbon::parse($date) : now();
        $dateStr = $dt->format('Y-m-d');
        $dayOfWeek = $dt->dayOfWeek; // 0 = Sunday, 6 = Saturday

        // 1. Weekend check (Saturday / Sunday)
        if ($dayOfWeek === 0 || $dayOfWeek === 6) {
            $dayName = ($dayOfWeek === 0) ? 'Domingu' : 'Sábadu';
            return [
                'allowed' => false,
                'reason'  => "Ohin loron {$dayName} (Fim-de-semana). Formuláriu Relatóriu Atividade Diária taka (DISABLE). Relatóriu bele prenxe de'it iha loron servisu Segunda to'o Sexta-feira.",
                'is_weekend' => true,
                'is_holiday' => false,
                'date' => $dateStr,
            ];
        }

        // 2. Official Holiday check
        $holiday = PublicHoliday::isHoliday($dateStr);
        if ($holiday) {
            $hName = $holiday->holiday_name ?: ($holiday->name ?: 'Feriadu Públiku');
            return [
                'allowed' => false,
                'reason'  => "Ohin loron feriadu ofisiál: '{$hName}'. Formuláriu Relatóriu Atividade Diária taka (DISABLE) tuir regra loron feriadu nian.",
                'is_weekend' => false,
                'is_holiday' => true,
                'holiday_name' => $hName,
                'date' => $dateStr,
            ];
        }

        // 3. Working Days configuration check (if configured in working_days table)
        // Convert Carbon dayOfWeek (0=Sun, 1=Mon, ..., 6=Sat)
        $workingDay = WorkingDay::where('day_of_week', $dayOfWeek)->first();
        if ($workingDay && !$workingDay->is_active) {
            return [
                'allowed' => false,
                'reason'  => "Ohin la'ós loron servisu tuir konfigurasaun oráriu servisu nian.",
                'is_weekend' => false,
                'is_holiday' => false,
                'date' => $dateStr,
            ];
        }

        return [
            'allowed' => true,
            'reason'  => '',
            'is_weekend' => false,
            'is_holiday' => false,
            'date' => $dateStr,
        ];
    }

    public function getStatusBadgeHtml(): string
    {
        return match ($this->status) {
            self::STATUS_APROVA  => '<span class="badge bg-success bg-opacity-10 text-success border border-success px-2 py-1"><i class="bi bi-check-circle-fill me-1"></i>Aprova</span>',
            self::STATUS_REJEITA => '<span class="badge bg-danger bg-opacity-10 text-danger border border-danger px-2 py-1"><i class="bi bi-x-circle-fill me-1"></i>Rejeita</span>',
            self::STATUS_REVISAO => '<span class="badge bg-warning bg-opacity-25 text-dark border border-warning px-2 py-1"><i class="bi bi-arrow-repeat me-1"></i>Revisão</span>',
            default              => '<span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary px-2 py-1"><i class="bi bi-clock-history me-1"></i>Pendente</span>',
        };
    }
}
