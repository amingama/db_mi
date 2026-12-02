<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterReferencia extends Model
{
    use HasFactory;

    protected $table = 'master_referencias';

    protected $fillable = [
        'tipo',
        'codigo',
        'valor',
        'grau',
        'escalao',
        'valor_dolar',
        'descricao',
        'ordem',
        'status',
    ];

    /**
     * Map of the 15 supported master reference types with their metadata
     */
    public static function getTiposMeta(): array
    {
        return [
            'apalido' => [
                'label' => 'Apalido',
                'sub' => 'Sobrenome / Família',
                'icon' => 'bi-person-badge',
                'color' => 'primary',
                'field_name' => 'apalido',
            ],
            'jeneru' => [
                'label' => 'Jéneru / Seksu',
                'sub' => 'Identidade Jéneru Funsionáriu',
                'icon' => 'bi-gender-ambiguous',
                'color' => 'info',
                'field_name' => 'sexo',
            ],
            'titlu' => [
                'label' => 'Títlu Tratamentu',
                'sub' => 'Títlu Honorífiku / Akadémiku',
                'icon' => 'bi-award',
                'color' => 'warning',
                'field_name' => 'titlu',
            ],
            'nacionalidade' => [
                'label' => 'Nasionálidade',
                'sub' => 'Sidadania / Nasaun',
                'icon' => 'bi-flag',
                'color' => 'success',
                'field_name' => 'nacionalidade',
            ],
            'estado_civil' => [
                'label' => 'Estadu Sivíl',
                'sub' => 'Status Matrimoniál',
                'icon' => 'bi-heart-fill',
                'color' => 'danger',
                'field_name' => 'estado_civil',
            ],
            'religiao' => [
                'label' => 'Relijiaun',
                'sub' => 'Krensa / Konfisaun Relijioza',
                'icon' => 'bi-sun-fill',
                'color' => 'warning',
                'field_name' => 'religiao',
            ],
            'grupo_sanguineo' => [
                'label' => 'Grupu Sanguíneu',
                'sub' => 'Tipu Ran Funsionáriu',
                'icon' => 'bi-droplet-fill',
                'color' => 'danger',
                'field_name' => 'grupo_sanguineo',
            ],
            'banco' => [
                'label' => 'Banku',
                'sub' => 'Instituisaun Bankária ba Saláriu',
                'icon' => 'bi-bank2',
                'color' => 'primary',
                'field_name' => 'banco',
            ],
            'relasaun' => [
                'label' => 'Relasaun Emersiénsia',
                'sub' => 'Grau Parentesku Família',
                'icon' => 'bi-people-fill',
                'color' => 'info',
                'field_name' => 'relasaun_emergencia',
            ],
            'kargo_actual' => [
                'label' => 'Kargo Actual',
                'sub' => 'Funsaun / Pozisaun Efetivu',
                'icon' => 'bi-person-workspace',
                'color' => 'primary',
                'field_name' => 'kargo_actual',
            ],
            'klasifikasaun_servisu' => [
                'label' => 'Klasifikasaun Servisu',
                'sub' => 'Kategoria Servisu Públiku',
                'icon' => 'bi-briefcase-fill',
                'color' => 'secondary',
                'field_name' => 'klasifikasaun_servisu',
            ],
            'relasaun_juridiku' => [
                'label' => 'Relasaun Jurídiku',
                'sub' => 'Vínkulu Kontratu / Nomeasaun',
                'icon' => 'bi-file-earmark-text-fill',
                'color' => 'dark',
                'field_name' => 'relasaun_juridiku',
            ],
            'habilitacao_literaria' => [
                'label' => 'Habilitasaun Literária',
                'sub' => 'Nivel Eskolaridade / Ensinu',
                'icon' => 'bi-mortarboard-fill',
                'color' => 'primary',
                'field_name' => 'habilitacao_literaria',
            ],
            'espesialidade' => [
                'label' => 'Espesialidade',
                'sub' => 'Área Téknika / Kursu Maiór',
                'icon' => 'bi-stars',
                'color' => 'warning',
                'field_name' => 'espesialidade',
            ],
            'kargo_pozisaun' => [
                'label' => 'Kargu / Pozisaun',
                'sub' => 'Kargu ba Vencimentu & Remunerasaun ($)',
                'icon' => 'bi-briefcase-fill',
                'color' => 'primary',
                'field_name' => 'cargo',
                'has_dolar' => true,
            ],
            'status_servisu' => [
                'label' => 'Status Servisu',
                'sub' => 'Kondisaun / Status Funsionáriu',
                'icon' => 'bi-person-check-fill',
                'color' => 'danger',
                'field_name' => 'status_servisu',
            ],
            'grau_salarial' => [
                'label' => 'Grau Salariál',
                'sub' => 'Nivel Grau & Vencimentu Salariál ($)',
                'icon' => 'bi-award-fill',
                'color' => 'warning',
                'field_name' => 'grau',
                'has_dolar' => true,
            ],
            'tabela_salario' => [
                'label' => 'Grau, Eskalaun & Saláriu Baze',
                'sub' => 'Tabela Saláriu Baze Funsionáriu ($)',
                'icon' => 'bi-cash-coin',
                'color' => 'success',
                'field_name' => 'salario_baze',
                'has_dolar' => true,
                'has_grau_escalao' => true,
            ],
            'tabela_transporte' => [
                'label' => 'Tabela ba Transporte',
                'sub' => 'Subsídiu ba Transporte tuir Kategoria ($)',
                'icon' => 'bi-bus-front',
                'color' => 'info',
                'field_name' => 'categoria_transporte',
                'has_dolar' => true,
            ],
            'escalao' => [
                'label' => 'Eskalaun',
                'sub' => 'Nivel Eskalaun ba Karreira & Saláriu',
                'icon' => 'bi-bar-chart-steps',
                'color' => 'primary',
                'field_name' => 'escalao',
            ],
        ];
    }

    public function scopeTipo($query, string $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    public function scopeAtivu($query)
    {
        return $query->where('status', 'Ativu');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('ordem', 'asc')->orderBy('valor', 'asc');
    }

    /**
     * Get active options list for a specific type with optional fallback
     */
    public static function getOptions(string $tipo, array $fallbacks = []): array
    {
        $records = static::where('tipo', $tipo)
            ->where('status', 'Ativu')
            ->orderBy('ordem', 'asc')
            ->orderBy('valor', 'asc')
            ->pluck('valor')
            ->toArray();

        if (empty($records) && !empty($fallbacks)) {
            return $fallbacks;
        }

        return $records;
    }

    /**
     * Get detailed active options (valor, codigo, descricao) for dropdowns
     */
    public static function getDetailedOptions(string $tipo, array $fallbacks = []): array
    {
        $records = static::where('tipo', $tipo)
            ->where('status', 'Ativu')
            ->orderBy('ordem', 'asc')
            ->orderBy('valor', 'asc')
            ->get(['id', 'valor', 'codigo', 'descricao', 'valor_dolar', 'grau', 'escalao'])
            ->toArray();

        if (empty($records) && !empty($fallbacks)) {
            return array_map(function ($fb) {
                if (is_array($fb)) {
                    return $fb;
                }
                return ['id' => null, 'valor' => $fb, 'codigo' => '', 'descricao' => $fb, 'valor_dolar' => 0];
            }, $fallbacks);
        }

        return $records;
    }

    /**
     * Get active Eskalaun options for forms (e.g. Avaliasaun Dezempeñu & Progresaun Eskalaun)
     */
    public static function getEscalaoOptions(): array
    {
        // 1. Try from master_referencias where tipo = 'escalao' and status = 'Ativu'
        $fromMaster = static::where('tipo', 'escalao')
            ->where('status', 'Ativu')
            ->orderBy('ordem', 'asc')
            ->pluck('valor')
            ->toArray();
        if (!empty($fromMaster)) {
            return $fromMaster;
        }

        // 2. Try distinct escalao from tabela_salario
        $fromTabela = static::where('tipo', 'tabela_salario')
            ->whereNotNull('escalao')
            ->where('escalao', '!=', '')
            ->where('status', 'Ativu')
            ->distinct()
            ->orderByRaw("CAST(REPLACE(escalao, '°', '') AS UNSIGNED) ASC")
            ->pluck('escalao')
            ->toArray();
        if (!empty($fromTabela)) {
            return $fromTabela;
        }

        return ['1°', '2°', '3°', '4°', '5°', '6°', '7°', '8°', '9°', '10°'];
    }

    /**
     * Get default standard options matching exactly the primary funcionario forms
     */
    public static function getDefaultsConfig(?string $tipo = null): array
    {
        $allDefaults = [
            'jeneru' => [
                ['valor' => 'MANE', 'codigo' => 'M', 'descricao' => 'Mane (Masculino)', 'ordem' => 1],
                ['valor' => 'FETO', 'codigo' => 'F', 'descricao' => 'Feto (Feminino)', 'ordem' => 2],
            ],
            'nacionalidade' => [
                ['valor' => 'Timorense', 'codigo' => 'TLS', 'descricao' => 'Timorense', 'ordem' => 1],
                ['valor' => 'Estranjeiru', 'codigo' => 'EST', 'descricao' => 'Estranjeiru', 'ordem' => 2],
                ['valor' => 'Indonézia', 'codigo' => 'IDN', 'descricao' => 'Indonézia', 'ordem' => 3],
                ['valor' => 'Portuguesa', 'codigo' => 'PRT', 'descricao' => 'Portuguesa', 'ordem' => 4],
                ['valor' => 'Austrália', 'codigo' => 'AUS', 'descricao' => 'Austrália', 'ordem' => 5],
                ['valor' => 'Filipinas', 'codigo' => 'PHL', 'descricao' => 'Filipinas', 'ordem' => 6],
                ['valor' => 'Seluk', 'codigo' => 'SLK', 'descricao' => 'Seluk', 'ordem' => 7],
            ],
            'estado_civil' => [
                ['valor' => 'Solteiru', 'codigo' => 'S', 'descricao' => 'Solteiru / Solteira', 'ordem' => 1],
                ['valor' => 'Kazadu', 'codigo' => 'K', 'descricao' => 'Kazadu / Kazada', 'ordem' => 2],
                ['valor' => 'Divorsiadu', 'codigo' => 'D', 'descricao' => 'Divorsiadu / Divorsiada', 'ordem' => 3],
                ['valor' => 'Viúvu', 'codigo' => 'V', 'descricao' => 'Viúvu / Viúva', 'ordem' => 4],
            ],
            'titlu' => [
                ['valor' => 'Sr.', 'codigo' => 'SR', 'descricao' => 'Senhor', 'ordem' => 1],
                ['valor' => 'Sra.', 'codigo' => 'SRA', 'descricao' => 'Senhora', 'ordem' => 2],
                ['valor' => 'Lic.', 'codigo' => 'LIC', 'descricao' => 'Licenciado (a)', 'ordem' => 3],
                ['valor' => 'Bach.', 'codigo' => 'BACH', 'descricao' => 'Bacharel', 'ordem' => 4],
                ['valor' => 'Dr.', 'codigo' => 'DR', 'descricao' => 'Doutor', 'ordem' => 5],
                ['valor' => 'Dra.', 'codigo' => 'DRA', 'descricao' => 'Doutora', 'ordem' => 6],
                ['valor' => 'Eng.', 'codigo' => 'ENG', 'descricao' => 'Engenheiro', 'ordem' => 7],
                ['valor' => 'Pe.', 'codigo' => 'PE', 'descricao' => 'Padre', 'ordem' => 8],
                ['valor' => 'Me.', 'codigo' => 'ME', 'descricao' => 'Mestre', 'ordem' => 9],
                ['valor' => 'Prof.', 'codigo' => 'PROF', 'descricao' => 'Professor (a)', 'ordem' => 10],
            ],
            'religiao' => [
                ['valor' => 'Katolika', 'codigo' => 'KAT', 'descricao' => 'Igreja Katólika Romana', 'ordem' => 1],
                ['valor' => 'Protestante', 'codigo' => 'PROT', 'descricao' => 'Igreja Protestante / Evanjélika', 'ordem' => 2],
                ['valor' => 'Islam', 'codigo' => 'ISL', 'descricao' => 'Relijiaun Islámika', 'ordem' => 3],
                ['valor' => 'Hindu', 'codigo' => 'HIN', 'descricao' => 'Relijiaun Indu', 'ordem' => 4],
                ['valor' => 'Budista', 'codigo' => 'BUD', 'descricao' => 'Relijiaun Budista', 'ordem' => 5],
                ['valor' => 'Seluk', 'codigo' => 'SLK', 'descricao' => 'Relijiaun Seluk', 'ordem' => 6],
            ],
            'grupo_sanguineo' => [
                ['valor' => 'O+', 'codigo' => 'O+', 'descricao' => 'Tipu Ran O Pozitivu', 'ordem' => 1],
                ['valor' => 'A+', 'codigo' => 'A+', 'descricao' => 'Tipu Ran A Pozitivu', 'ordem' => 2],
                ['valor' => 'B+', 'codigo' => 'B+', 'descricao' => 'Tipu Ran B Pozitivu', 'ordem' => 3],
                ['valor' => 'AB+', 'codigo' => 'AB+', 'descricao' => 'Tipu Ran AB Pozitivu', 'ordem' => 4],
                ['valor' => 'O-', 'codigo' => 'O-', 'descricao' => 'Tipu Ran O Negativu', 'ordem' => 5],
                ['valor' => 'A-', 'codigo' => 'A-', 'descricao' => 'Tipu Ran A Negativu', 'ordem' => 6],
                ['valor' => 'B-', 'codigo' => 'B-', 'descricao' => 'Tipu Ran B Negativu', 'ordem' => 7],
                ['valor' => 'AB-', 'codigo' => 'AB-', 'descricao' => 'Tipu Ran AB Negativu', 'ordem' => 8],
            ],
            'banco' => [
                ['valor' => 'BNU Timor', 'codigo' => 'BNU', 'descricao' => 'Banco Nacional Ultramarino Timor', 'ordem' => 1],
                ['valor' => 'BNCTL', 'codigo' => 'BNCTL', 'descricao' => 'Banco Nacional de Comércio de Timor-Leste', 'ordem' => 2],
                ['valor' => 'Mandiri Dili', 'codigo' => 'MDR', 'descricao' => 'Bank Mandiri Sucursal Dili', 'ordem' => 3],
                ['valor' => 'BRI Timor-Leste', 'codigo' => 'BRI', 'descricao' => 'Bank Rakyat Indonesia Dili', 'ordem' => 4],
                ['valor' => 'Telemor Fintech', 'codigo' => 'MSN', 'descricao' => 'Mosan / Telemor Fintech', 'ordem' => 5],
                ['valor' => 'Seluk', 'codigo' => 'SLK', 'descricao' => 'Instituisaun Bankária Seluk', 'ordem' => 6],
            ],
            'relasaun' => [
                ['valor' => 'Espoza', 'codigo' => 'ESP', 'descricao' => 'Kaben feto', 'ordem' => 1],
                ['valor' => 'Espozu', 'codigo' => 'ESZ', 'descricao' => 'Kaben mane', 'ordem' => 2],
                ['valor' => 'Oan Mane', 'codigo' => 'OM', 'descricao' => 'Oan mane', 'ordem' => 3],
                ['valor' => 'Oan Feto', 'codigo' => 'OF', 'descricao' => 'Oan feto', 'ordem' => 4],
                ['valor' => 'Aman', 'codigo' => 'AM', 'descricao' => 'Pai / Aman', 'ordem' => 5],
                ['valor' => 'Inan', 'codigo' => 'IN', 'descricao' => 'Mãe / Inan', 'ordem' => 6],
                ['valor' => 'Maun', 'codigo' => 'MN', 'descricao' => 'Maun boot', 'ordem' => 7],
                ['valor' => 'Biin', 'codigo' => 'BN', 'descricao' => 'Biin boot', 'ordem' => 8],
                ['valor' => 'Alin', 'codigo' => 'AL', 'descricao' => 'Alin ikun', 'ordem' => 9],
                ['valor' => 'Tiu', 'codigo' => 'TU', 'descricao' => 'Tiu familiár', 'ordem' => 10],
                ['valor' => 'Tia', 'codigo' => 'TA', 'descricao' => 'Tia familiár', 'ordem' => 11],
                ['valor' => 'Sobrinhu / Sobrinha', 'codigo' => 'SB', 'descricao' => 'Sobrinhu / Sobrinha', 'ordem' => 12],
                ['valor' => 'Kolega', 'codigo' => 'KL', 'descricao' => 'Kolega serbisu / belun', 'ordem' => 13],
                ['valor' => 'Seluk', 'codigo' => 'SLK', 'descricao' => 'Relasaun familiár seluk', 'ordem' => 14],
            ],
            'kargo_actual' => [
                ['valor' => 'Diretor (a) Geral', 'codigo' => 'DG', 'descricao' => 'Diretor Jerál', 'ordem' => 1],
                ['valor' => 'Inspector (a) Geral', 'codigo' => 'IG', 'descricao' => 'Inspetor Jerál', 'ordem' => 2],
                ['valor' => 'Diretor (a) Nacional', 'codigo' => 'DN', 'descricao' => 'Diretor Nasionál', 'ordem' => 3],
                ['valor' => 'Sub-Inspector (a) Geral', 'codigo' => 'SIG', 'descricao' => 'Sub-Inspetor Jerál', 'ordem' => 4],
                ['valor' => 'Diretor (a) Distrital', 'codigo' => 'DD', 'descricao' => 'Diretor Distritál / Munisipál', 'ordem' => 5],
                ['valor' => 'Chefe Departamento', 'codigo' => 'CD', 'descricao' => 'Xefe Departamentu', 'ordem' => 6],
                ['valor' => 'Chefe Seccao', 'codigo' => 'CS', 'descricao' => 'Xefe Seksaun', 'ordem' => 7],
                ['valor' => 'Assessor (a)', 'codigo' => 'ASS', 'descricao' => 'Asesór / Konsulentu', 'ordem' => 8],
                ['valor' => 'Técnico (a) Superior', 'codigo' => 'TS', 'descricao' => 'Tékniku Superiór', 'ordem' => 9],
                ['valor' => 'Técnico (a)', 'codigo' => 'TEC', 'descricao' => 'Tékniku Públiku', 'ordem' => 10],
                ['valor' => 'Ofisiál', 'codigo' => 'OFI', 'descricao' => 'Ofisiál Administrativu', 'ordem' => 11],
                ['valor' => 'Assistente / Apoio', 'codigo' => 'AST', 'descricao' => 'Asistente Apoiu Operasionál', 'ordem' => 12],
                ['valor' => 'Guarda', 'codigo' => 'GRD', 'descricao' => 'Guarda / Seguransa', 'ordem' => 13],
                ['valor' => 'Sem Cargo', 'codigo' => 'SC', 'descricao' => 'La kaer kargu xefia', 'ordem' => 14],
                ['valor' => 'Seluk', 'codigo' => 'SLK', 'descricao' => 'Kargu seluk', 'ordem' => 15],
            ],
            'klasifikasaun_servisu' => [
                ['valor' => 'Funsionáriu Públiku', 'codigo' => 'FP', 'descricao' => 'Funsionáriu Públiku Efetivu', 'ordem' => 1],
                ['valor' => 'Lateral Entry', 'codigo' => 'LE', 'descricao' => 'Lateral Entry', 'ordem' => 2],
                ['valor' => 'Apontamento Polítiku', 'codigo' => 'AP', 'descricao' => 'Apontamentu Polítiku', 'ordem' => 3],
                ['valor' => 'Ajente Administrasaun Públika', 'codigo' => 'AAP', 'descricao' => 'Ajente Kontratadu Administrasaun', 'ordem' => 4],
                ['valor' => 'Bens de Servisu', 'codigo' => 'BS', 'descricao' => 'Prestasaun Bens de Servisu', 'ordem' => 5],
                ['valor' => 'Assessor Nasional', 'codigo' => 'AN', 'descricao' => 'Assessór Nasionál', 'ordem' => 6],
                ['valor' => 'Termu Sértu', 'codigo' => 'TS', 'descricao' => 'Traballadór ba Termu Sértu', 'ordem' => 7],
                ['valor' => 'Assesor Internasional', 'codigo' => 'AI', 'descricao' => 'Assessór Internasionál', 'ordem' => 8],
                ['valor' => 'Seluk', 'codigo' => 'SLK', 'descricao' => 'Kategoria Klasifikasaun Seluk', 'ordem' => 9],
            ],
            'relasaun_juridiku' => [
                ['valor' => 'Permanente', 'codigo' => 'PERM', 'descricao' => 'Nomeasaun Definitiva / Permanente', 'ordem' => 1],
                ['valor' => 'Contrato de Trabalho', 'codigo' => 'CT', 'descricao' => 'Kontratu Traballu ba Tempu Indeterminado/Determinado', 'ordem' => 2],
                ['valor' => 'Nomeação Política', 'codigo' => 'NP', 'descricao' => 'Nomeasaun Polítika IX Governu', 'ordem' => 3],
                ['valor' => 'Comissão de Serviço', 'codigo' => 'CS', 'descricao' => 'Komisaun Servisu ba Kargu Xefia', 'ordem' => 4],
                ['valor' => 'Requisitado', 'codigo' => 'REQ', 'descricao' => 'Rekizitadu husi Instituisaun Seluk', 'ordem' => 5],
                ['valor' => 'Estagiário', 'codigo' => 'EST', 'descricao' => 'Estajiáriu / Treinamentu Prátiku', 'ordem' => 6],
                ['valor' => 'Seluk', 'codigo' => 'SLK', 'descricao' => 'Relasaun Jurídika Seluk', 'ordem' => 7],
            ],
            'grau_salarial' => [
                ['valor' => 'A', 'codigo' => 'GRAU-A', 'descricao' => 'Grau Salariál A (Nivel Superiór)', 'ordem' => 1],
                ['valor' => 'B', 'codigo' => 'GRAU-B', 'descricao' => 'Grau Salariál B', 'ordem' => 2],
                ['valor' => 'C', 'codigo' => 'GRAU-C', 'descricao' => 'Grau Salariál C (Tékniku)', 'ordem' => 3],
                ['valor' => 'D', 'codigo' => 'GRAU-D', 'descricao' => 'Grau Salariál D (Administrativu)', 'ordem' => 4],
                ['valor' => 'E', 'codigo' => 'GRAU-E', 'descricao' => 'Grau Salariál E (Apoiu)', 'ordem' => 5],
                ['valor' => 'F', 'codigo' => 'GRAU-F', 'descricao' => 'Grau Salariál F (Báziku / Operasionál)', 'ordem' => 6],
            ],
            'habilitacao_literaria' => [
                ['valor' => 'Ensino Primário', 'codigo' => 'EP', 'descricao' => 'Ensinu Báziku Siklu 1-2', 'ordem' => 1],
                ['valor' => 'Ensino Pré-Secundário', 'codigo' => 'EPS', 'descricao' => 'Ensinu Báziku Siklu 3 (Pre-Sekundáriu)', 'ordem' => 2],
                ['valor' => 'Ensino Secundário', 'codigo' => 'ES', 'descricao' => 'Ensinu Sekundáriu Jerál / Tékniku-Vokasionál', 'ordem' => 3],
                ['valor' => 'Bacharelato', 'codigo' => 'BACH', 'descricao' => 'Diplomadu Bacharelatu (D3)', 'ordem' => 4],
                ['valor' => 'Licenciatura', 'codigo' => 'LIC', 'descricao' => 'Graduadu Lisensiatura (S1)', 'ordem' => 5],
                ['valor' => 'Pós-Graduação', 'codigo' => 'POS', 'descricao' => 'Diploma Pós-Graduasaun', 'ordem' => 6],
                ['valor' => 'Mestrado', 'codigo' => 'MEST', 'descricao' => 'Graduadu Mestradu (S2)', 'ordem' => 7],
                ['valor' => 'Doutoramento', 'codigo' => 'DOUT', 'descricao' => 'Graduadu Doutoramentu (S3 / PhD)', 'ordem' => 8],
            ],
            'espesialidade' => [
                ['valor' => 'Administração Pública', 'codigo' => 'AP', 'descricao' => 'Administrasaun Públika no Guvernasaun', 'ordem' => 1],
                ['valor' => 'Gestão e Liderança', 'codigo' => 'GL', 'descricao' => 'Jestaun Estratéjika no Lideransa', 'ordem' => 2],
                ['valor' => 'Direito e Ciências Jurídicas', 'codigo' => 'DIR', 'descricao' => 'Direitu no Siénsia Jurídika', 'ordem' => 3],
                ['valor' => 'Economia e Finanças Públicas', 'codigo' => 'ECO', 'descricao' => 'Ekonomia no Jestaun Finansas Públikas', 'ordem' => 4],
                ['valor' => 'Engenharia Informática e TI', 'codigo' => 'TI', 'descricao' => 'Teknolojia Informasaun no Komunikasaun', 'ordem' => 5],
                ['valor' => 'Recursos Humanos', 'codigo' => 'RH', 'descricao' => 'Jestaun Rekursus Umanus', 'ordem' => 6],
                ['valor' => 'Logística e Património', 'codigo' => 'LOG', 'descricao' => 'Lojístika, Patrimóniu no Aprovizionamentu', 'ordem' => 7],
                ['valor' => 'Segurança e Defesa', 'codigo' => 'SEG', 'descricao' => 'Seguransa no Defeza Sivíl', 'ordem' => 8],
                ['valor' => 'Contabilidade e Auditoria', 'codigo' => 'CONT', 'descricao' => 'Kontabilidade no Auditoria Interna', 'ordem' => 9],
                ['valor' => 'Relações Internacionais', 'codigo' => 'RI', 'descricao' => 'Relasoens Internasionais no Diplomásia', 'ordem' => 10],
                ['valor' => 'Comunicação Social', 'codigo' => 'CS', 'descricao' => 'Jornalizmu no Komunikasaun Sosiál', 'ordem' => 11],
                ['valor' => 'Secretariado Executivo', 'codigo' => 'SEC', 'descricao' => 'Sekretariadu Ezekutivu no Protocolu', 'ordem' => 12],
                ['valor' => 'Seluk', 'codigo' => 'SLK', 'descricao' => 'Área Espesialidade Seluk', 'ordem' => 13],
            ],
            'kargo_pozisaun' => [
                ['valor' => 'DIRECTOR GERAL', 'valor_dolar' => 1261.00, 'codigo' => '1261', 'descricao' => 'Vencimentu ba cargo: $1,261.00', 'ordem' => 1],
                ['valor' => 'DIRECTOR NACIONAL', 'valor_dolar' => 955.00, 'codigo' => '955', 'descricao' => 'Vencimentu ba cargo: $955.00', 'ordem' => 2],
                ['valor' => 'DIRECTOR MUNICIPAL', 'valor_dolar' => 755.00, 'codigo' => '755', 'descricao' => 'Vencimentu ba cargo: $755.00', 'ordem' => 3],
                ['valor' => 'INSPECTOR-GERAL', 'valor_dolar' => 1261.00, 'codigo' => '1261', 'descricao' => 'Vencimentu ba cargo: $1,261.00', 'ordem' => 4],
                ['valor' => 'INSPECTOR-GERAL ADJUNTO', 'valor_dolar' => 955.00, 'codigo' => '955', 'descricao' => 'Vencimentu ba cargo: $955.00', 'ordem' => 5],
                ['valor' => 'CHEFE DE DEPARTAMENTO', 'valor_dolar' => 634.00, 'codigo' => '634', 'descricao' => 'Vencimentu ba cargo: $634.00', 'ordem' => 6],
                ['valor' => 'CHEFE DE SECÇÃO', 'valor_dolar' => 424.00, 'codigo' => '424', 'descricao' => 'Vencimentu ba cargo: $424.00', 'ordem' => 7],
                ['valor' => 'COORDENADOR', 'valor_dolar' => 500.00, 'codigo' => '500', 'descricao' => 'Vencimentu ba cargo: $500.00', 'ordem' => 8],
                ['valor' => 'ASSESSOR', 'valor_dolar' => 500.00, 'codigo' => '500', 'descricao' => 'Vencimentu ba cargo: $500.00', 'ordem' => 9],
                ['valor' => 'TÉCNICO SUPERIOR', 'valor_dolar' => 250.00, 'codigo' => '250', 'descricao' => 'Vencimentu ba cargo: $250.00', 'ordem' => 10],
                ['valor' => 'TÉCNICO', 'valor_dolar' => 200.00, 'codigo' => '200', 'descricao' => 'Vencimentu ba cargo: $200.00', 'ordem' => 11],
                ['valor' => 'OFICIAL', 'valor_dolar' => 150.00, 'codigo' => '150', 'descricao' => 'Vencimentu ba cargo: $150.00', 'ordem' => 12],
                ['valor' => 'ASSISTENTE / SECRETÁRIA', 'valor_dolar' => 150.00, 'codigo' => '150', 'descricao' => 'Vencimentu ba cargo: $150.00', 'ordem' => 13],
                ['valor' => 'MOTORISTA / OPERACIONAL', 'valor_dolar' => 100.00, 'codigo' => '100', 'descricao' => 'Vencimentu ba cargo: $100.00', 'ordem' => 14],
                ['valor' => 'SEM CARGO', 'valor_dolar' => 0.00, 'codigo' => '0', 'descricao' => 'Vencimentu ba cargo: $0.00', 'ordem' => 15],
            ],
            'status_servisu' => [
                ['codigo' => 'SS001', 'valor' => 'Ativu', 'descricao' => 'Funsionáriu Ativu (Em Funções)', 'ordem' => 1],
                ['codigo' => 'SS002', 'valor' => 'Lisensa Ho Vensimentu', 'descricao' => 'Lisensa Ho Vensimentu', 'ordem' => 2],
                ['codigo' => 'SS003', 'valor' => 'Lisensa La Ho Vensimentu', 'descricao' => 'Lisensa La Ho Vensimentu', 'ordem' => 3],
                ['codigo' => 'SS004', 'valor' => 'Transferensia', 'descricao' => 'Transferensia ba Fatin / Instituisaun Seluk', 'ordem' => 4],
                ['codigo' => 'SS005', 'valor' => 'Reformadu', 'descricao' => 'Funsionáriu Reforma (Aposentado)', 'ordem' => 5],
                ['codigo' => 'SS006', 'valor' => 'Suspensaun', 'descricao' => 'Funsionáriu Suspensaun (Suspenso)', 'ordem' => 6],
                ['codigo' => 'SS007', 'valor' => 'Inatividade', 'descricao' => 'Funsionáriu Inatividade', 'ordem' => 7],
                ['codigo' => 'SS008', 'valor' => 'Demisaun', 'descricao' => 'Demisaun Funsionáriu', 'ordem' => 8],
                ['codigo' => 'SS009', 'valor' => 'Destakamentu', 'descricao' => 'Destakamentu Servisu', 'ordem' => 9],
                ['codigo' => 'SS010', 'valor' => 'Permuta', 'descricao' => 'Permuta Funsionáriu', 'ordem' => 10],
                ['codigo' => 'SS011', 'valor' => 'Falecidu', 'descricao' => 'Funsionáriu Hakotu Iis (Falecido)', 'ordem' => 11],
            ],
            'tabela_salario' => [
                ['valor' => 'Grau A - Eskalaun 1°', 'grau' => 'A', 'escalao' => '1°', 'valor_dolar' => 571.00, 'codigo' => 'A-1', 'descricao' => 'Grau A (Técnico Superior) - Saláriu: $571.00', 'ordem' => 1],
                ['valor' => 'Grau A - Eskalaun 2°', 'grau' => 'A', 'escalao' => '2°', 'valor_dolar' => 589.00, 'codigo' => 'A-2', 'descricao' => 'Grau A (Técnico Superior) - Saláriu: $589.00', 'ordem' => 2],
                ['valor' => 'Grau A - Eskalaun 3°', 'grau' => 'A', 'escalao' => '3°', 'valor_dolar' => 606.00, 'codigo' => 'A-3', 'descricao' => 'Grau A (Técnico Superior) - Saláriu: $606.00', 'ordem' => 3],
                ['valor' => 'Grau B - Eskalaun 1°', 'grau' => 'B', 'escalao' => '1°', 'valor_dolar' => 430.00, 'codigo' => 'B-1', 'descricao' => 'Grau B (Técnico Superior) - Saláriu: $430.00', 'ordem' => 4],
                ['valor' => 'Grau C - Eskalaun 1°', 'grau' => 'C', 'escalao' => '1°', 'valor_dolar' => 343.00, 'codigo' => 'C-1', 'descricao' => 'Grau C (Técnico Profesional) - Saláriu: $343.00', 'ordem' => 5],
                ['valor' => 'Grau D - Eskalaun 1°', 'grau' => 'D', 'escalao' => '1°', 'valor_dolar' => 272.00, 'codigo' => 'D-1', 'descricao' => 'Grau D (Técnico Profesional) - Saláriu: $272.00', 'ordem' => 6],
                ['valor' => 'Grau E - Eskalaun 1°', 'grau' => 'E', 'escalao' => '1°', 'valor_dolar' => 204.00, 'codigo' => 'E-1', 'descricao' => 'Grau E (Técnico Administrativu) - Saláriu: $204.00', 'ordem' => 7],
                ['valor' => 'Grau F - Eskalaun 1°', 'grau' => 'F', 'escalao' => '1°', 'valor_dolar' => 171.00, 'codigo' => 'F-1', 'descricao' => 'Grau F (Assistente) - Saláriu: $171.00', 'ordem' => 8],
                ['valor' => 'Grau G - Eskalaun 1°', 'grau' => 'G', 'escalao' => '1°', 'valor_dolar' => 115.00, 'codigo' => 'G-1', 'descricao' => 'Grau G (Assistente) - Saláriu: $115.00', 'ordem' => 9],
            ],
            'tabela_transporte' => [
                ['valor' => 'Diretor Geral', 'codigo' => 'DG', 'valor_dolar' => 150.00, 'descricao' => 'Subsídiu transporte ba Diretor Geral ($150/mês)', 'ordem' => 1],
                ['valor' => 'Diretor Nasional', 'codigo' => 'DN', 'valor_dolar' => 100.00, 'descricao' => 'Subsídiu transporte ba Diretor Nasional ($100/mês)', 'ordem' => 2],
                ['valor' => 'Chefe Departamento', 'codigo' => 'CD', 'valor_dolar' => 75.00, 'descricao' => 'Subsídiu transporte ba Chefe Departamento ($75/mês)', 'ordem' => 3],
                ['valor' => 'Chefe Seksaun', 'codigo' => 'CS', 'valor_dolar' => 50.00, 'descricao' => 'Subsídiu transporte ba Chefe Seksaun ($50/mês)', 'ordem' => 4],
                ['valor' => 'No Kargu', 'codigo' => 'NK', 'valor_dolar' => 25.00, 'descricao' => 'Subsídiu transporte ba Funsionáriu baibain / Sem Cargo ($25/mês)', 'ordem' => 5],
            ],
            'escalao' => [
                ['valor' => '1°', 'codigo' => 'ESC-1', 'descricao' => 'Eskalaun 1°', 'ordem' => 1],
                ['valor' => '2°', 'codigo' => 'ESC-2', 'descricao' => 'Eskalaun 2°', 'ordem' => 2],
                ['valor' => '3°', 'codigo' => 'ESC-3', 'descricao' => 'Eskalaun 3°', 'ordem' => 3],
                ['valor' => '4°', 'codigo' => 'ESC-4', 'descricao' => 'Eskalaun 4°', 'ordem' => 4],
                ['valor' => '5°', 'codigo' => 'ESC-5', 'descricao' => 'Eskalaun 5°', 'ordem' => 5],
                ['valor' => '6°', 'codigo' => 'ESC-6', 'descricao' => 'Eskalaun 6°', 'ordem' => 6],
                ['valor' => '7°', 'codigo' => 'ESC-7', 'descricao' => 'Eskalaun 7°', 'ordem' => 7],
                ['valor' => '8°', 'codigo' => 'ESC-8', 'descricao' => 'Eskalaun 8°', 'ordem' => 8],
                ['valor' => '9°', 'codigo' => 'ESC-9', 'descricao' => 'Eskalaun 9°', 'ordem' => 9],
                ['valor' => '10°', 'codigo' => 'ESC-10', 'descricao' => 'Eskalaun 10°', 'ordem' => 10],
            ],
        ];

        if ($tipo !== null) {
            return $allDefaults[$tipo] ?? [];
        }

        return $allDefaults;
    }
}
