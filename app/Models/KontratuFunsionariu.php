<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KontratuFunsionariu extends Model
{
    use HasFactory;

    public const TEMPLATE_TERMU_CERTU = 'termu_certu';
    public const TEMPLATE_AJENTE = 'ajente';

    public const RAZAOS = ['Foun', 'Renova', 'Lakon'];
    public const STATUSES = ['Ativu', 'Atu Remata', 'Remata', 'Pendente'];

    protected $table = 'kontratu_funsionariu';

    protected $guarded = ['id'];

    protected $casts = [
        'data_emmisaun'            => 'date',
        'data_valido'              => 'date',
        'data_komesa_servisu'      => 'date',
        'data_remata_servisu'      => 'date',
        'data_renova'              => 'date',
        'total_vencimentu_por_mes' => 'decimal:2',
    ];

    public function funcionario()
    {
        return $this->belongsTo(Funcionario::class, 'funsionariu_id', 'id');
    }

    public function historias()
    {
        return $this->hasMany(KontratuFunsionariuHistoria::class, 'kontratu_funsionariu_id')->orderByDesc('id');
    }

    /**
     * Normalize string for accent-insensitive comparison.
     */
    private static function normalizeText(?string $value): string
    {
        $v = mb_strtolower(trim((string) $value), 'UTF-8');
        if ($v === '') {
            return '';
        }
        if (function_exists('normalizer_normalize')) {
            $norm = normalizer_normalize($v, \Normalizer::FORM_D);
            if ($norm !== false) {
                $v = preg_replace('~[\p{Mn}]~u', '', $norm);
            }
        }
        return trim(preg_replace('/\s+/', ' ', $v));
    }

    /**
     * Determine contract template category automatically from Klasifikasaun Servisu.
     *
     * Termu Certu: Bens de Servisu, Termu Sértu, Assesor Internasional, Assesor/Assessor Nasional.
     * Ajente: Ajente Administrasaun Públika / Ajente Administrasaun Públiku.
     */
    public static function resolveTemplateType(?string $klasifikasaun): string
    {
        $norm = self::normalizeText($klasifikasaun);
        $ajenteCandidates = [
            'ajente administrasaun publiku',
            'ajente administrasaun publika',
        ];
        if (in_array($norm, $ajenteCandidates, true) || str_contains($norm, 'ajente administrasaun')) {
            return self::TEMPLATE_AJENTE;
        }

        $termuCandidates = [
            'bens de servisu',
            'termu sertu',
            'termu certu',
            'assesor internasional',
            'assessor internasional',
            'assesor nasional',
            'assessor nasional',
        ];
        if (in_array($norm, $termuCandidates, true)) {
            return self::TEMPLATE_TERMU_CERTU;
        }

        return self::TEMPLATE_TERMU_CERTU;
    }

    /**
     * Compute automatic contract status from start & end dates (Asia/Dili timezone).
     */
    public static function computeStatus($komesa, $remata): string
    {
        if (empty($komesa) || empty($remata)) {
            return 'Pendente';
        }

        try {
            $today = Carbon::now('Asia/Dili')->startOfDay();
            $end = Carbon::parse($remata, 'Asia/Dili')->startOfDay();

            if ($end->lt($today)) {
                return 'Remata';
            }
            if ($end->lte($today->copy()->addDays(30))) {
                return 'Atu Remata';
            }
            return 'Ativu';
        } catch (\Throwable $e) {
            return 'Pendente';
        }
    }

    /**
     * Recompute dynamic status on read if dates are present.
     */
    public function getDynamicStatusAttribute(): string
    {
        return self::computeStatus($this->data_komesa_servisu, $this->data_remata_servisu);
    }

    /**
     * Human-readable template label.
     */
    public function getTemplateLabelAttribute(): string
    {
        return $this->template_type === self::TEMPLATE_AJENTE
            ? 'Ajente Administrasaun Públiku (2 Páginas)'
            : 'Termu Certu';
    }

    /**
     * Duration in full/rounded months between start and end dates.
     */
    public function getDurasaunFulanAttribute(): int
    {
        if (!$this->data_komesa_servisu || !$this->data_remata_servisu) {
            return 12;
        }
        try {
            $start = Carbon::parse($this->data_komesa_servisu);
            $end = Carbon::parse($this->data_remata_servisu);
            $months = (int) round($start->floatDiffInMonths($end));
            return max(1, $months);
        } catch (\Throwable $e) {
            return 12;
        }
    }

    /**
     * Synchronize contract dates & supervisaun back to the funcionarios table.
     */
    public function syncToFuncionario(): void
    {
        $func = $this->funcionario;
        if (!$func) {
            return;
        }

        $updates = [
            'data_komesa_servisu' => $func->data_comesa_servisu,
        ];
        unset($updates['data_komesa_servisu']);

        $payload = [];
        if ($this->data_komesa_servisu) {
            $payload['data_comesa_servisu'] = $this->data_komesa_servisu->format('Y-m-d');
            $payload['tinan_servisu'] = Carbon::parse($this->data_komesa_servisu)->diffInYears(now());
        }
        if ($this->data_remata_servisu) {
            $payload['data_remata_servisu'] = $this->data_remata_servisu->format('Y-m-d');
        }
        if ($this->data_emmisaun) {
            $payload['data_emmisaun'] = $this->data_emmisaun->format('Y-m-d');
        }
        if ($this->data_valido) {
            $payload['data_valido'] = $this->data_valido->format('Y-m-d');
        }
        if (!empty($this->supervisaun)) {
            $payload['supervisaun'] = $this->supervisaun;
        }

        if (!empty($payload)) {
            $func->forceFill($payload)->saveQuietly();
        }
    }

    /**
     * Refresh status_kontratu across contracts cleanly based on current Asia/Dili date.
     */
    public static function syncAllStatuses(): void
    {
        self::chunkById(200, function ($rows) {
            foreach ($rows as $row) {
                $computed = self::computeStatus($row->data_komesa_servisu, $row->data_remata_servisu);
                if ($row->status_kontratu !== $computed) {
                    $row->forceFill(['status_kontratu' => $computed])->saveQuietly();
                }
            }
        });
    }
}
