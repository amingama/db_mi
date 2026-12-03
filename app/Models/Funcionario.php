<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Funcionario extends Model
{
    use HasFactory;

    protected $table = 'funcionarios';

    protected $guarded = ['id'];

    protected $casts = [
        'data_moris' => 'date',
        'data_falecidu' => 'date',
        'data_status' => 'date',
        'data_nomeacao' => 'date',
        'data_comesa_servisu' => 'date',
        'data_remata_servisu' => 'date',
        'data_emmisaun' => 'date',
        'data_valido' => 'date',
        'idade' => 'integer',
        'idade_ikus' => 'integer',
        'alturas' => 'integer',
        'tinan_servisu' => 'integer',
        'vencimento_salario' => 'decimal:2',
        'vencimento_cargo' => 'decimal:2',
        'vencimento_manual' => 'decimal:2',
        'subsidio_transporte' => 'decimal:2',
        'subsidio_alimentacao' => 'decimal:2',
        'subsidio_fenlae' => 'decimal:2',
        'subsidio_oan' => 'decimal:2',
        'adicional' => 'decimal:2',
        'total_vencimento' => 'decimal:2',
        'taca'             => 'decimal:2',
        'seguranca_social' => 'decimal:2',
        'net_pay'          => 'decimal:2',
    ];

    public function setDistritoServisuAttribute($value)
    {
        $this->attributes['distrito_servisu'] = !empty($value) ? $value : 'Díli';
    }

    public function setFatinServisuAttribute($value)
    {
        $this->attributes['fatin_servisu'] = !empty($value) ? $value : 'Nasionál';
    }

    public function setGrupoSanguineoAttribute($value)
    {
        $this->attributes['grupo_sanguineo'] = !empty($value) ? $value : 'O+';
    }

    public function setBancoAttribute($value)
    {
        $this->attributes['banco'] = !empty($value) ? $value : 'BNU Timor';
    }

    public function setNacionalidadeAttribute($value)
    {
        $this->attributes['nacionalidade'] = !empty($value) ? $value : 'Timorense';
    }

    /**
     * Restrict an Eloquent or Query Builder query on the employees table according to user role & Diresaun scope.
     */
    public static function applyUserScope($query, ?User $user, string $tablePrefix = '')
    {
        if (!$user) {
            return $query;
        }

        $col = fn(string $name) => $tablePrefix !== '' ? "{$tablePrefix}.{$name}" : $name;

        if ($user->isUser()) {
            $empId = $user->employee_id ?? '---';
            return $query->where(function ($q) use ($col, $empId) {
                $q->where($col('numero_id'), $empId)
                  ->orWhere($col('id'), $empId);
            });
        }

        if ($user->role === 'admin') {
            if (($dg = $user->getScopedDiresaunGeral()) !== null) {
                $query->where($col('diresaun_geral'), $dg);
            }
            if (($dn = $user->getScopedDiresaunNacional()) !== null) {
                $query->where($col('diresaun_nacional'), $dn);
            }
        }

        return $query;
    }

    /**
     * Local Eloquent scope restricting visible employees for the given user.
     */
    public function scopeVisibleToUser($query, ?User $user)
    {
        return self::applyUserScope($query, $user);
    }

    public function getProfileCompletion(): array
    {
        $fields = [
            'numero_id' => 'Númeru ID',
            'titlu' => 'Títlu',
            'naran_kompletu' => 'Naran Kompletu',
            'apalido' => 'Apalido',
            'sexo' => 'Jéneru',
            'alturas' => 'Alturas',
            'data_moris' => 'Data Moris',
            'nacionalidade' => 'Nasionálidade',
            'estado_civil' => 'Estadu Sivíl',
            'religiao' => 'Relijiaun',
            'grupo_sanguineo' => 'Grupu Sanguíneu',
            'no_cartao_eleitoral' => 'No. Kartuan Eleitorál',
            'niss' => 'No. NISS',
            'no_payroll' => 'No. Payroll / Vendor',
            'municipio_moris' => 'Munisípiu Moris',
            'posto_moris' => 'Postu Moris',
            'suco_moris' => 'Suku Moris',
            'aldeia_moris' => 'Aldeia Moris',
            'fatin_moris' => 'Fatin Moris Detallu',
            'municipio_hela' => 'Munisípiu Hela',
            'posto_hela' => 'Postu Hela',
            'suco_hela' => 'Suku Hela',
            'aldeia_hela' => 'Aldeia Hela',
            'hela_fatin' => 'Enderesu Hela Fatin',
            'numero_mobile' => 'Númeru Telemóvel',
            'email' => 'Email Ofisiál',
            'banco' => 'Banku',
            'numero_rekening_banco' => 'Númeru Kontu Banku',
            'iban' => 'Númeru IBAN',
            'naran_kontaktu_emergencia' => 'Naran Kontaktu Emerjénsia',
            'relasaun_emergencia' => 'Relasaun Emerjénsia',
            'numero_emergencia' => 'Númeru Emerjénsia',
            'fatin_servisu' => 'Fatin Servisu',
            'distrito_servisu' => 'Munisípiu Servisu',
            'lokalizasaun_edifisiu' => 'Lokalizasaun Edifísiu',
            'kargo_actual' => 'Kargo Actual',
            'diresaun_geral' => 'Diresaun Jerál / Gabinete',
            'diresaun_nacional' => 'Diresaun Nasionál',
            'departamento' => 'Departamentu',
            'seccao' => 'Secção',
            'klasifikasaun_servisu' => 'Klasifikasaun Servisu',
            'relasaun_juridiku' => 'Relasaun Jurídiku',
            'status_servisu' => 'Status Servisu',
            'data_comesa_servisu' => 'Data Hahú Servisu',
            'grau' => 'Grau Salariál',
            'escalao' => 'Eskalaun Salariál',
            'habilitacao_literaria' => 'Habilitasaun Literária',
            'espesialidade' => 'Espesialidade',
            'cargo' => 'Kargu / Pozisaun',
            'categoria_transporte' => 'Tabela ba Transporte',
            'fotografia' => 'Fotografia Funsionáriu',
            'asinatura' => 'Asinatura Dijitál',
        ];

        $filled = 0;
        $total = count($fields);
        $missing = [];

        foreach ($fields as $key => $label) {
            $val = $this->{$key};
            if ($val !== null && trim((string)$val) !== '') {
                $filled++;
            } else {
                $missing[$key] = $label;
            }
        }

        $percentage = $total > 0 ? (int)round(($filled / $total) * 100) : 0;

        return [
            'percentage' => $percentage,
            'filled' => $filled,
            'total' => $total,
            'missing' => $missing,
            'is_complete' => $percentage === 100,
        ];
    }

    public function setReligiaoAttribute($value)
    {
        $this->attributes['religiao'] = !empty($value) ? $value : 'Katolika';
    }

    public function setEstadoCivilAttribute($value)
    {
        $this->attributes['estado_civil'] = !empty($value) ? $value : 'Kazadu';
    }

    public function setStatusServisuAttribute($value)
    {
        $this->attributes['status_servisu'] = !empty($value) ? $value : 'Ativu';
    }

    public function setRelasaunJuridikuAttribute($value)
    {
        $this->attributes['relasaun_juridiku'] = !empty($value) ? $value : 'Permanente';
    }

    public function setVencimentoSalarioAttribute($value)
    {
        $this->attributes['vencimento_salario'] = !is_null($value) && $value !== '' ? (float)$value : 0.00;
    }

    public function setVencimentoCargoAttribute($value)
    {
        $this->attributes['vencimento_cargo'] = !is_null($value) && $value !== '' ? (float)$value : 0.00;
    }

    public function setSubsidioTransporteAttribute($value)
    {
        $this->attributes['subsidio_transporte'] = !is_null($value) && $value !== '' ? (float)$value : 0.00;
    }

    public function setSubsidioAlimentacaoAttribute($value)
    {
        $this->attributes['subsidio_alimentacao'] = !is_null($value) && $value !== '' ? (float)$value : 0.00;
    }

    public function setSubsidioFenlaeAttribute($value)
    {
        $this->attributes['subsidio_fenlae'] = !is_null($value) && $value !== '' ? (float)$value : 0.00;
    }

    public function setSubsidioOanAttribute($value)
    {
        $this->attributes['subsidio_oan'] = !is_null($value) && $value !== '' ? (float)$value : 0.00;
    }

    public function setAdicionalAttribute($value)
    {
        $this->attributes['adicional'] = !is_null($value) && $value !== '' ? (float)$value : 0.00;
    }

    public function setTotalVencimentoAttribute($value)
    {
        $this->attributes['total_vencimento'] = !is_null($value) && $value !== '' ? (float)$value : 0.00;
    }

    public function colocacoes()
    {
        return $this->hasMany(Colocacao::class, 'funcionario_id', 'numero_id');
    }

    public function funcoes()
    {
        return $this->hasMany(Funcao::class, 'funcionario_id', 'numero_id');
    }

    public function escaloesAvaliacoes()
    {
        return $this->hasMany(EscalaoAvaliacao::class, 'funcionario_id', 'numero_id');
    }

    public function cursosFormacoes()
    {
        return $this->hasMany(CursoFormacao::class, 'funcionario_id', 'numero_id');
    }

    public function dadosFamilias()
    {
        return $this->hasMany(DadoFamilia::class, 'funcionario_id', 'numero_id');
    }

    public function arquivosEletronicos()
    {
        return $this->hasMany(ArquivoEletronico::class, 'funcionario_id', 'numero_id');
    }

    public function contactosEmergencia()
    {
        return $this->hasMany(ContactoEmergencia::class, 'funcionario_id', 'numero_id');
    }

    public function promocoesGerais()
    {
        return $this->hasMany(PromocaoGeral::class, 'funcionario_id', 'numero_id');
    }

    public function beneficiarios()
    {
        return $this->hasMany(DadoFamilia::class, 'funcionario_id', 'numero_id');
    }

    public function linguas()
    {
        return $this->hasMany(FuncionarioLingua::class, 'funcionario_id', 'numero_id');
    }

    public function habilitacoes()
    {
        return $this->hasMany(FuncionarioHabilitacao::class, 'funcionario_id', 'numero_id');
    }

    public function cartasConducao()
    {
        return $this->hasMany(CartaConducao::class, 'funcionario_id', 'numero_id');
    }

    public function penasDisciplinares()
    {
        return $this->hasMany(PenaDisciplinar::class, 'funcionario_id', 'numero_id');
    }

    public function salarios()
    {
        return $this->hasMany(FuncionarioSalario::class, 'funcionario_id', 'numero_id');
    }

    public function subsidios()
    {
        return $this->hasMany(FuncionarioSubsidio::class, 'funcionario_id', 'numero_id');
    }

    public function rezignasoes()
    {
        return $this->hasMany(FuncionarioRezignasaun::class, 'funcionario_id', 'numero_id');
    }

    public function diskontus()
    {
        return $this->hasMany(FuncionarioDiskontu::class, 'funcionario_id', 'numero_id');
    }

    public function avaliacoes()
    {
        return $this->hasMany(EscalaoAvaliacao::class, 'funcionario_id', 'numero_id');
    }

    public function nomeacoes()
    {
        return $this->hasMany(Nomeacao::class, 'funcionario_id', 'numero_id');
    }

    public function faltas()
    {
        return $this->hasMany(FuncionarioFalta::class, 'funcionario_id', 'numero_id');
    }

    public function licencas()
    {
        return $this->hasMany(FuncionarioLicenca::class, 'funcionario_id', 'numero_id');
    }

    public function pais()
    {
        return $this->hasMany(FuncionarioPai::class, 'funcionario_id', 'numero_id');
    }

    public function idCards()
    {
        return $this->hasMany(FuncionarioIdCard::class, 'funcionario_id', 'numero_id')->orderByDesc('id');
    }

    public function kontratus()
    {
        return $this->hasMany(KontratuFunsionariu::class, 'funsionariu_id', 'id')->orderByDesc('id');
    }

    public function ferias()
    {
        return $this->hasMany(MapaFerias::class, 'funsionariu_id', 'id')->orderByDesc('loron_hahu');
    }

    public function getDepartamentuAttribute()
    {
        return $this->attributes['departamento'] ?? null;
    }

    public function setDepartamentuAttribute($value)
    {
        $this->attributes['departamento'] = $value;
    }

    /**
     * Calculate exact current age in Timor-Leste timezone (Asia/Dili)
     */
    public function getIdadeAtualAttribute(): int
    {
        if (!$this->data_moris) return (int)($this->idade ?? 0);
        $dob = \Carbon\Carbon::parse($this->data_moris, 'Asia/Dili');
        $today = \Carbon\Carbon::now('Asia/Dili');
        return (int)$dob->diffInYears($today);
    }

    /**
     * Get next birthday Carbon instance in Asia/Dili
     */
    public function getNextBirthdayDateAttribute(): ?\Carbon\Carbon
    {
        if (!$this->data_moris) return null;
        $today = \Carbon\Carbon::now('Asia/Dili')->startOfDay();
        $year = $today->year;
        
        $m = (int)$this->data_moris->month;
        $d = (int)$this->data_moris->day;

        // Handle leap year Feb 29
        if ($m === 2 && $d === 29 && !\Carbon\Carbon::create($year, 1, 1)->isLeapYear()) {
            $d = 28;
        }

        $bdayThisYear = \Carbon\Carbon::create($year, $m, $d, 0, 0, 0, 'Asia/Dili')->startOfDay();
        if ($bdayThisYear->lt($today)) {
            $nextYear = $year + 1;
            if ($m === 2 && (int)$this->data_moris->day === 29 && !\Carbon\Carbon::create($nextYear, 1, 1)->isLeapYear()) {
                $d = 28;
            } else {
                $d = (int)$this->data_moris->day;
            }
            return \Carbon\Carbon::create($nextYear, $m, $d, 0, 0, 0, 'Asia/Dili')->startOfDay();
        }

        return $bdayThisYear;
    }

    /**
     * Calculate days until next birthday (0 = Today, 1 = Tomorrow, etc.)
     */
    public function getDaysUntilBirthdayAttribute(): int
    {
        $nextBday = $this->next_birthday_date;
        if (!$nextBday) return 999;
        $today = \Carbon\Carbon::now('Asia/Dili')->startOfDay();
        return (int)$today->diffInDays($nextBday, false);
    }

    /**
     * Check if birthday is today
     */
    public function getIsBirthdayTodayAttribute(): bool
    {
        if (!$this->data_moris) return false;
        $today = \Carbon\Carbon::now('Asia/Dili');
        $m = (int)$this->data_moris->month;
        $d = (int)$this->data_moris->day;

        if ($m === 2 && $d === 29 && !$today->isLeapYear() && (int)$today->month === 2 && (int)$today->day === 28) {
            return true;
        }

        return ((int)$today->month === $m && (int)$today->day === $d);
    }

    public function statusHistoricos()
    {
        return $this->hasMany(FuncionarioStatusHistorico::class, 'funcionario_id')->latest();
    }
}
