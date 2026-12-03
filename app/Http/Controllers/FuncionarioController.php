<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Funcionario;
use App\Models\Colocacao;
use App\Models\Funcao;
use App\Models\EscalaoAvaliacao;
use App\Models\CursoFormacao;
use App\Models\DadoFamilia;
use App\Models\ArquivoEletronico;
use App\Models\ContactoEmergencia;
use App\Models\PromocaoGeral;
use App\Models\Apalido;
use App\Models\DiresaunGeral;
use App\Models\DiresaunNacional;
use App\Models\Departamento;
use App\Models\MasterReferencia;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class FuncionarioController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Funcionario::visibleToUser($user);

        if ($request->filled('buka')) {
            $search = $request->buka;
            $query->where(function ($q) use ($search) {
                $q->where('naran_kompletu', 'like', "%{$search}%")
                  ->orWhere('apalido', 'like', "%{$search}%")
                  ->orWhere('numero_id', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('numero_mobile', 'like', "%{$search}%")
                  ->orWhere('cargo', 'like', "%{$search}%");
            });
        }

        if ($request->filled('municipio')) {
            $query->where('municipio_hela', $request->municipio);
        }

        if ($request->filled('relasaun_juridiku')) {
            $query->where('relasaun_juridiku', $request->relasaun_juridiku);
        }

        if ($request->filled('sexo')) {
            $query->where('sexo', $request->sexo);
        }

        if ($request->filled('grau')) {
            $query->where('grau', $request->grau);
        }

        if ($request->filled('status')) {
            $query->where('status_servisu', $request->status);
        }

        $funcionarios = $query->orderBy('naran_kompletu')->paginate(12)->withQueryString();

        // Reference lists for filter dropdowns (scoped to visible employees)
        $municipiosList = Funcionario::visibleToUser($user)->whereNotNull('municipio_hela')->distinct()->pluck('municipio_hela')->sort();
        $regimesList = Funcionario::visibleToUser($user)->whereNotNull('relasaun_juridiku')->distinct()->pluck('relasaun_juridiku')->sort();
        $grausList = Funcionario::visibleToUser($user)->whereNotNull('grau')->distinct()->pluck('grau')->sort();

        return view('funcionarios.index', compact('funcionarios', 'municipiosList', 'regimesList', 'grausList'));
    }

    public function show($id)
    {
        $user = auth()->user();

        // Se Utilizador baibain (role 'user'), labele haree ema seluk nia dadus
        if ($user->isUser()) {
            $myRecord = $user->getFuncionarioRecord();
            if (!$myRecord || ($myRecord->id != $id && $myRecord->numero_id !== (string)$id)) {
                abort(403, 'Aksesu la autorizadu. Ita-boot bele haree de\'it ita-nia dadus rasik.');
            }
        }

        $funcionario = Funcionario::with([
            'colocacoes',
            'funcoes',
            'escaloesAvaliacoes',
            'cursosFormacoes',
            'dadosFamilias',
            'arquivosEletronicos',
            'contactosEmergencia',
            'promocoesGerais',
            'beneficiarios',
            'linguas',
            'habilitacoes',
            'cartasConducao',
            'penasDisciplinares',
            'salarios',
            'subsidios',
            'rezignasoes',
            'diskontus',
            'avaliacoes',
            'nomeacoes',
            'faltas',
            'licencas',
            'pais',
            'idCards',
        ])->findOrFail($id);

        if ($user && !$user->canAccessFuncionario($funcionario)) {
            abort(403, 'Aksesu la autorizadu. Funsionáriu ne\'e la pertense ba ita-nia Diresaun.');
        }

        return view('funcionarios.show', compact('funcionario'));
    }

    private function getOrgTreeData()
    {
        $gerais = DiresaunGeral::where('status', 'Ativu')->orderBy('naran', 'asc')->get();
        $dns = DiresaunNacional::with(['departamentos' => function ($q) {
            $q->where('status', 'Ativu')->orderBy('naran', 'asc')
              ->with(['seccaos' => function ($sq) {
                  $sq->where('status', 'Ativu')->orderBy('naran', 'asc');
              }]);
        }, 'diresaunGeral'])->where('status', 'Ativu')->orderBy('naran', 'asc')->get();

        $orgTree    = [];
        $dnToDg     = [];
        $dnToDeps   = [];
        $depToSeccaos = []; // nama departamento -> array nama seccao

        foreach ($gerais as $g) {
            $orgTree[$g->naran] = [];
        }

        foreach ($dns as $dn) {
            $parentName = $dn->diresaunGeral ? $dn->diresaunGeral->naran : 'Diretu ba Ministériu / Gabinete';
            if (!isset($orgTree[$parentName])) {
                $orgTree[$parentName] = [];
            }
            $deps = $dn->departamentos->pluck('naran')->toArray();
            $orgTree[$parentName][$dn->naran] = $deps;
            $dnToDg[$dn->naran]   = $parentName;
            $dnToDeps[$dn->naran] = $deps;

            // Build depToSeccaos: keyed by departamento name
            foreach ($dn->departamentos as $dep) {
                $depToSeccaos[$dep->naran] = $dep->seccaos->pluck('naran')->toArray();
            }
        }

        return [
            'diresoensGerais'  => $gerais,
            'diresoensNacionais' => $dns,
            'orgTree'          => $orgTree,
            'dnToDg'           => $dnToDg,
            'dnToDeps'         => $dnToDeps,
            'depToSeccaos'     => $depToSeccaos,
        ];
    }

    private function getFormDataFiles(): array
    {
        $geoTree = [];
        $geoPath = public_path('data/timor_geo.json');
        if (file_exists($geoPath)) {
            $geoTree = json_decode(file_get_contents($geoPath), true) ?: [];
        }

        $salariosTree = [];
        try {
            $dbSalarios = MasterReferencia::where('tipo', 'tabela_salario')
                ->where('status', 'Ativu')
                ->orderBy('grau', 'asc')
                ->orderBy('ordem', 'asc')
                ->get();
            if ($dbSalarios->isNotEmpty()) {
                foreach ($dbSalarios as $s) {
                    $g = strtoupper(trim((string)$s->grau));
                    $e = trim((string)$s->escalao);
                    if (empty($g) || empty($e)) {
                        if (!empty($s->codigo) && strpos($s->codigo, '-') !== false) {
                            $parts = explode('-', $s->codigo, 2);
                            if (empty($g)) $g = strtoupper(trim($parts[0]));
                            if (empty($e)) $e = trim($parts[1]);
                        }
                        if ((empty($g) || empty($e)) && preg_match('/Grau\s+([A-G])\s*-\s*Eskalaun\s*([0-9]+[°˚]?)/i', $s->valor, $m)) {
                            if (empty($g)) $g = strtoupper(trim($m[1]));
                            if (empty($e)) $e = trim($m[2]);
                        }
                    }
                    if ($g && $e) {
                        if (!isset($salariosTree[$g])) {
                            $salariosTree[$g] = [];
                        }
                        $val = (float)(($s->valor_dolar !== null && (float)$s->valor_dolar > 0) ? $s->valor_dolar : (is_numeric($s->codigo) ? $s->codigo : ($s->valor_dolar ?? 0)));
                        $salariosTree[$g][$e] = $val;
                    }
                }
            }
        } catch (\Throwable $e) {}

        if (empty($salariosTree)) {
            $salPath = public_path('data/timor_salarios.json');
            if (file_exists($salPath)) {
                $salariosTree = json_decode(file_get_contents($salPath), true) ?: [];
            }
        }

        $cargoTree = [];
        try {
            $dbCargos = MasterReferencia::where('tipo', 'kargo_pozisaun')
                ->where('status', 'Ativu')
                ->orderBy('ordem', 'asc')
                ->orderBy('valor', 'asc')
                ->get();
            if ($dbCargos->isNotEmpty()) {
                foreach ($dbCargos as $c) {
                    $val = (float)(($c->valor_dolar !== null && (float)$c->valor_dolar > 0) ? $c->valor_dolar : (is_numeric($c->codigo) ? $c->codigo : ($c->valor_dolar ?? 0)));
                    $cargoTree[$c->valor] = $val;
                }
            }
        } catch (\Throwable $e) {}

        if (empty($cargoTree)) {
            $cargoPath = public_path('data/timor_cargo.json');
            if (file_exists($cargoPath)) {
                $cargoTree = json_decode(file_get_contents($cargoPath), true) ?: [];
            }
        }

        $transporteTree = [];
        $transPath = public_path('data/timor_transporte.json');
        if (file_exists($transPath)) {
            $transporteTree = json_decode(file_get_contents($transPath), true) ?: [];
        }

        $transporteCategorias = [];
        try {
            $dbTrans = MasterReferencia::where('tipo', 'tabela_transporte')
                ->where('status', 'Ativu')
                ->orderBy('ordem', 'asc')
                ->get();
            if ($dbTrans->isNotEmpty()) {
                foreach ($dbTrans as $t) {
                    $val = (float)(($t->valor_dolar !== null && (float)$t->valor_dolar > 0) ? $t->valor_dolar : (is_numeric($t->codigo) ? $t->codigo : ($t->valor_dolar ?? 0)));
                    $transporteCategorias[$t->valor] = $val;
                }
            }
        } catch (\Throwable $e) {}

        if (empty($transporteCategorias)) {
            $transporteCategorias = [
                'Diretor Geral' => 150.00,
                'Diretor Nasional' => 100.00,
                'Chefe Departamento' => 75.00,
                'Chefe Seksaun' => 50.00,
                'No Kargu' => 25.00,
            ];
        }

        $grauTree = [];
        try {
            $dbGraus = MasterReferencia::where('tipo', 'grau_salarial')
                ->where('status', 'Ativu')
                ->orderBy('ordem', 'asc')
                ->get();
            if ($dbGraus->isNotEmpty()) {
                foreach ($dbGraus as $g) {
                    $val = (float)(($g->valor_dolar !== null && (float)$g->valor_dolar > 0) ? $g->valor_dolar : (is_numeric($g->codigo) ? $g->codigo : ($g->valor_dolar ?? 0)));
                    $grauTree[$g->valor] = $val;
                }
            }
        } catch (\Throwable $e) {}

        if (empty($grauTree)) {
            $grauTree = [
                'A' => 571.00,
                'B' => 430.00,
                'C' => 343.00,
                'D' => 272.00,
                'E' => 204.00,
                'F' => 171.00,
                'G' => 115.00,
            ];
        }

        return [
            'geoTree' => $geoTree,
            'salariosTree' => $salariosTree,
            'cargoTree' => $cargoTree,
            'grauTree' => $grauTree,
            'transporteTree' => $transporteTree,
            'transporteCategorias' => $transporteCategorias,
        ];
    }

    private function getMasterRefOptions(): array
    {
        return [
            'apalidos' => MasterReferencia::getOptions('apalido', Apalido::orderBy('apalido')->pluck('apalido')->toArray()),
            'jeneruOptions' => MasterReferencia::getOptions('jeneru', ['MANE', 'FETO']),
            'jeneruItems' => MasterReferencia::getDetailedOptions('jeneru'),
            'titluOptions' => MasterReferencia::getOptions('titlu', ['Sr.', 'Sra.', 'Lic.', 'Bach.', 'Dr.', 'Dra.', 'Eng.', 'Pe.', 'Me.', 'Prof.']),
            'titluItems' => MasterReferencia::getDetailedOptions('titlu'),
            'nacionalidadeOptions' => MasterReferencia::getOptions('nacionalidade', ['Timorense', 'Estranjeiru', 'Indonézia', 'Portuguesa', 'Austrália', 'Filipinas', 'Seluk']),
            'nacionalidadeItems' => MasterReferencia::getDetailedOptions('nacionalidade'),
            'estadoCivilOptions' => MasterReferencia::getOptions('estado_civil', ['Solteiru', 'Kazadu', 'Divorsiadu', 'Viúvu']),
            'estadoCivilItems' => MasterReferencia::getDetailedOptions('estado_civil'),
            'religiaoOptions' => MasterReferencia::getOptions('religiao', ['Katolika', 'Protestante', 'Islam', 'Hindu', 'Budista', 'Seluk']),
            'religiaoItems' => MasterReferencia::getDetailedOptions('religiao'),
            'grupoSanguineoOptions' => MasterReferencia::getOptions('grupo_sanguineo', ['O+', 'A+', 'B+', 'AB+', 'O-', 'A-', 'B-', 'AB-']),
            'grupoSanguineoItems' => MasterReferencia::getDetailedOptions('grupo_sanguineo'),
            'bancoOptions' => MasterReferencia::getOptions('banco', ['BNU Timor', 'BNCTL', 'Mandiri Dili', 'BRI Timor-Leste', 'Telemor Fintech', 'Seluk']),
            'bancoItems' => MasterReferencia::getDetailedOptions('banco'),
            'relasaunOptions' => MasterReferencia::getOptions('relasaun', ['Espoza', 'Espozu', 'Oan Mane', 'Oan Feto', 'Aman', 'Inan', 'Maun', 'Biin', 'Alin', 'Tiu', 'Tia', 'Sobrinhu / Sobrinha', 'Kolega', 'Seluk']),
            'relasaunItems' => MasterReferencia::getDetailedOptions('relasaun'),
            'kargoActualOptions' => MasterReferencia::getOptions('kargo_actual', [
                'Ministro (a)', 'Chefe Gabinete', 'Diretor (a) Geral', 'Inspector (a) Geral',
                'Diretor Nacional (a)', 'Diretor (a) Nacional', 'Sub Inspector (a) Geral', 'Sub-Inspector (a) Geral',
                'Diretor (a) Distrital', 'Chefe Departamento', 'Chefe Seccao', 'Assessor (a)',
                'Técnico (a) Superior', 'Técnico (a)', 'Ofisiál', 'Assistente / Apoio', 'Guarda', 'Sem Cargo', 'Seluk'
            ]),
            'kargoActualItems' => MasterReferencia::getDetailedOptions('kargo_actual'),
            'klasifikasaunServisuOptions' => MasterReferencia::getOptions('klasifikasaun_servisu', [
                'Funsionáriu Públiku', 'Lateral Entry', 'Apontamento Polítiku',
                'Ajente Administrasaun Públika', 'Bens de Servisu', 'Assessor Nasional', 'Termu Sértu', 'Assesor Internasional', 'Seluk'
            ]),
            'klasifikasaunServisuItems' => MasterReferencia::getDetailedOptions('klasifikasaun_servisu'),
            'relasaunJuridikuOptions' => MasterReferencia::getOptions('relasaun_juridiku', [
                'Permanente', 'Contrato de Trabalho', 'Nomeação Política', 'Comissão de Serviço', 'Requisitado', 'Estagiário', 'Seluk'
            ]),
            'relasaunJuridikuItems' => MasterReferencia::getDetailedOptions('relasaun_juridiku'),
            'grauOptions' => MasterReferencia::getOptions('grau_salarial', ['A', 'B', 'C', 'D', 'E', 'F', 'G']),
            'grauItems' => MasterReferencia::getDetailedOptions('grau_salarial'),
            'habilitacaoOptions' => MasterReferencia::getOptions('habilitacao_literaria', [
                'Ensino Primário', 'Ensino Pré-Secundário', 'Ensino Secundário', 'Bacharelato', 'Licenciatura', 'Pós-Graduação', 'Mestrado', 'Doutoramento'
            ]),
            'habilitacaoItems' => MasterReferencia::getDetailedOptions('habilitacao_literaria'),
            'espesialidadeOptions' => MasterReferencia::getOptions('espesialidade', [
                'Administração Pública', 'Gestão e Liderança', 'Direito e Ciências Jurídicas', 'Economia e Finanças Públicas',
                'Engenharia Informática e TI', 'Recursos Humanos', 'Logística e Património', 'Segurança e Defesa',
                'Contabilidade e Auditoria', 'Relações Internacionais', 'Comunicação Social', 'Secretariado Executivo', 'Seluk'
            ]),
            'espesialidadeItems' => MasterReferencia::getDetailedOptions('espesialidade'),
            'statusServisuOptions' => MasterReferencia::getOptions('status_servisu', ['Ativu', 'Lisensa', 'Afastadu', 'Falecidu', 'Reformadu', 'Suspensaun']),
            'statusServisuItems' => MasterReferencia::getDetailedOptions('status_servisu'),
        ];
    }

    private function enforceUserDiresaunScope(Request $request): void
    {
        $user = auth()->user();
        if (!$user) {
            return;
        }
        if (($scopedDg = $user->getScopedDiresaunGeral()) !== null) {
            $request->merge(['diresaun_geral' => $scopedDg]);
        }
        if (($scopedDn = $user->getScopedDiresaunNacional()) !== null) {
            $request->merge(['diresaun_nacional' => $scopedDn]);
        }
    }

    public function create()
    {
        $user = auth()->user();
        $org = $this->getOrgTreeData();
        $formData = $this->getFormDataFiles();
        $masterRefs = $this->getMasterRefOptions();

        return view('funcionarios.create', array_merge($org, $formData, $masterRefs, [
            'scopedDg' => $user?->getScopedDiresaunGeral(),
            'scopedDn' => $user?->getScopedDiresaunNacional(),
        ]));
    }

    public function store(Request $request)
    {
        $this->enforceUserDiresaunScope($request);

        $validated = $request->validate([
            'numero_id' => 'required|string|max:50|unique:funcionarios,numero_id',
            'titlu' => 'nullable|string|max:50',
            'naran_kompletu' => 'required|string|max:255',
            'apalido' => 'nullable|string|max:100',
            'sexo' => 'required|in:MANE,FETO',
            'alturas' => 'nullable|numeric|min:50|max:250',
            'data_moris' => 'nullable|date',
            'idade' => 'nullable|integer',
            'nacionalidade' => 'nullable|string|max:100',
            'fatin_moris' => 'nullable|string|max:150',
            'municipio_moris' => 'nullable|string|max:100',
            'posto_moris' => 'nullable|string|max:100',
            'suco_moris' => 'nullable|string|max:100',
            'aldeia_moris' => 'nullable|string|max:100',
            'hela_fatin' => 'nullable|string|max:255',
            'municipio_hela' => 'nullable|string|max:100',
            'posto_hela' => 'nullable|string|max:100',
            'suco_hela' => 'nullable|string|max:100',
            'aldeia_hela' => 'nullable|string|max:100',
            'estado_civil' => 'nullable|string|max:50',
            'religiao' => 'nullable|string|max:50',
            'grupo_sanguineo' => 'nullable|string|max:10',
            'no_cartao_eleitoral' => 'nullable|string|max:50',
            'no_bilhete_identidade' => 'nullable|string|max:50',
            'no_payroll' => 'nullable|string|max:50',
            'niss' => 'nullable|string|max:50',
            'cargo' => 'nullable|string|max:150',
            'categoria' => 'nullable|string|max:100',
            'klasifikasaun_servisu' => 'nullable|string|max:100',
            'kargo_actual' => 'nullable|string|max:150',
            'supervisaun' => 'nullable|string|max:255',
            'diresaun_geral' => 'required|string|max:150',
            'diresaun_nacional' => 'nullable|string|max:150',
            'departamento' => 'nullable|string|max:150',
            'seccao' => 'nullable|string|max:150',
            'categoria_colocacao' => 'nullable|string|max:100',
            'municipio_colocacao' => 'nullable|string|max:100',
            'posto_colocacao' => 'nullable|string|max:100',
            'fatin_colocacao' => 'nullable|string|max:255',
            'relasaun_juridiku' => 'required|string|max:100',
            'fatin_servisu' => 'nullable|string|max:100',
            'tipo_fatin_servisu' => 'nullable|string|max:50',
            'distrito_servisu' => 'nullable|string|max:100',
            'lokalizasaun_edifisiu' => 'nullable|string|max:150',
            'data_comesa_servisu' => 'nullable|date',
            'data_remata_servisu' => 'nullable|date',
            'tinan_servisu' => 'nullable|integer',
            'data_emmisaun' => 'nullable|date',
            'data_valido' => 'nullable|date',
            'grau' => 'nullable|string|max:50',
            'escalao' => 'nullable|string|max:50',
            'vencimento_salario' => 'nullable|numeric|min:0',
            'vencimento_cargo' => 'nullable|numeric|min:0',
            'vencimento_manual' => 'nullable|numeric|min:0',
            'categoria_transporte' => 'nullable|string|max:100',
            'subsidio_transporte' => 'nullable|numeric|min:0',
            'subsidio_alimentacao' => 'nullable|numeric|min:0',
            'subsidio_fenlae' => 'nullable|numeric|min:0',
            'subsidio_oan' => 'nullable|numeric|min:0',
            'adicional' => 'nullable|numeric|min:0',
            'total_vencimento' => 'nullable|numeric|min:0',
            'taca' => 'nullable|numeric|min:0',
            'seguranca_social' => 'nullable|numeric|min:0',
            'habilitacao_literaria' => 'nullable|string|max:150',
            'espesialidade' => 'nullable|string|max:150',
            'numero_mobile' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:150',
            'naran_kontaktu_emergencia' => 'nullable|string|max:150',
            'relasaun_emergencia' => 'nullable|string|max:50',
            'numero_emergencia' => 'nullable|string|max:50',
            'status_servisu' => 'required|string|max:50',
            'data_status' => 'nullable|required_if:status_servisu,Lisensa Ho Vensimentu,Lisensa La Ho Vensimentu,Transferensia,Reformadu,Suspensaun,Inatividade,Demisaun,Destakamentu,Permuta|date',
            'tipo_suspensaun' => 'nullable|required_if:status_servisu,Suspensaun|in:20-120,121-240',
            'tipo_inatividade' => 'nullable|required_if:status_servisu,Inatividade|in:Periudu Tinan 1,Periudu Tinan 2',
            'observasaun_status' => 'nullable|string|max:2000',
            'data_falecidu' => 'nullable|required_if:status_servisu,Falecidu|date|after_or_equal:data_moris',
            'idade_ikus' => 'nullable|integer',
            'banco' => 'nullable|string|max:100',
            'numero_rekening_banco' => 'nullable|string|max:100',
            'iban' => 'nullable|string|max:50',
            'fotografia' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'fotografia_base64' => 'nullable|string',
            'asinatura' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
            'observacao' => 'nullable|string',
        ], [
            'numero_id.required' => 'Favor prenxé Númeru ID funsionáriu.',
            'numero_id.unique' => 'Númeru ID ne\'e rejistadu ona iha sistema.',
            'naran_kompletu.required' => 'Favor prenxé naran kompletu.',
            'sexo.required' => 'Favor hili jéneru (Mane / Feto).',
            'diresaun_geral.required' => 'Favor hili Diresaun Jerál / Gabinete.',
            'relasaun_juridiku.required' => 'Favor hili relasaun jurídiku.',
            'data_falecidu.required_if' => 'Favor prenxé Data Falecidu bainhira Status Servisu mak Falecidu.',
            'data_falecidu.after_or_equal' => 'Data Falecidu labele sedu liu fali Data Moris.',
            'data_status.required_if' => 'Favor prenxé Data ba status servisu ne\'ebé hili.',
            'tipo_suspensaun.required_if' => 'Favor hili tipu suspensaun (20-120 ka 121-240).',
            'tipo_inatividade.required_if' => 'Favor hili tipu inatividade (Periudu Tinan 1 ka Periudu Tinan 2).',
            'fotografia.image' => 'File fotografia tenke imajen (JPG, PNG, JPEG, WEBP).',
            'fotografia.max' => 'Tamañu imajen labele liu 3MB.',
            'asinatura.image' => 'File asinatura tenke imajen (PNG, JPG, SVG, WEBP).',
            'asinatura.max' => 'Tamañu asinatura labele liu 2MB.',
        ]);

        // Auto-calculate age from data_moris
        if (!empty($validated['data_moris'])) {
            $validated['idade'] = \Carbon\Carbon::parse($validated['data_moris'])->age;
        }

        // Handle Falecidu: calculate idade_ikus from data_moris and data_falecidu
        if (($validated['status_servisu'] ?? null) === 'Falecidu') {
            if (!empty($validated['data_falecidu']) && !empty($validated['data_moris'])) {
                $moris = \Carbon\Carbon::parse($validated['data_moris']);
                $falecidu = \Carbon\Carbon::parse($validated['data_falecidu']);
                if ($falecidu->gte($moris)) {
                    $validated['idade_ikus'] = $moris->diffInYears($falecidu);
                } else {
                    $validated['idade_ikus'] = null;
                }
            } else {
                $validated['idade_ikus'] = null;
            }
        } else {
            $validated['data_falecidu'] = null;
            $validated['idade_ikus'] = null;
        }

        // Clean conditional status fields
        $statusServisu = $validated['status_servisu'] ?? '';
        $statusesRequiringDate = [
            'Lisensa Ho Vensimentu', 'Lisensa La Ho Vensimentu', 'Transferensia',
            'Reformadu', 'Suspensaun', 'Inatividade', 'Demisaun', 'Destakamentu', 'Permuta'
        ];
        if (!in_array($statusServisu, $statusesRequiringDate)) {
            $validated['data_status'] = null;
        }
        if ($statusServisu !== 'Suspensaun') {
            $validated['tipo_suspensaun'] = null;
        }
        if ($statusServisu !== 'Inatividade') {
            $validated['tipo_inatividade'] = null;
        }
        if ($statusServisu === 'Ativu' || $statusServisu === 'Falecidu') {
            $validated['observasaun_status'] = null;
        }

        // Auto-calculate service years from data_comesa_servisu
        if (!empty($validated['data_comesa_servisu'])) {
            $validated['tinan_servisu'] = \Carbon\Carbon::parse($validated['data_comesa_servisu'])->diffInYears(now());
        }

        // Sync klasifikasaun_servisu and categoria
        if (!empty($validated['klasifikasaun_servisu']) && empty($validated['categoria'])) {
            $validated['categoria'] = $validated['klasifikasaun_servisu'];
        } elseif (!empty($validated['categoria']) && empty($validated['klasifikasaun_servisu'])) {
            $validated['klasifikasaun_servisu'] = $validated['categoria'];
        }

        // Handle Photo Upload (File or Webcam/HP Base64)
        if ($request->hasFile('fotografia')) {
            $file = $request->file('fotografia');
            $filename = 'foto_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $dir = public_path('uploads/fotografias');
            if (!file_exists($dir)) {
                mkdir($dir, 0777, true);
            }
            $file->move($dir, $filename);
            $validated['fotografia'] = 'uploads/fotografias/' . $filename;
        } elseif ($request->filled('fotografia_base64')) {
            $base64 = $request->input('fotografia_base64');
            if (preg_match('/^data:image\/(\w+);base64,/', $base64, $matches)) {
                $ext = strtolower($matches[1]);
                $allowed = ['jpg', 'jpeg', 'png', 'webp'];
                $ext = in_array($ext, $allowed) ? ($ext === 'jpeg' ? 'jpg' : $ext) : 'jpg';
                $imageData = substr($base64, strpos($base64, ',') + 1);
                $imageData = base64_decode($imageData);
                if ($imageData !== false) {
                    $filename = 'foto_' . time() . '_' . uniqid() . '.' . $ext;
                    $dir = public_path('uploads/fotografias');
                    if (!file_exists($dir)) {
                        mkdir($dir, 0777, true);
                    }
                    file_put_contents($dir . '/' . $filename, $imageData);
                    $validated['fotografia'] = 'uploads/fotografias/' . $filename;
                }
            }
        }

        // Handle Digital Signature Upload
        if ($request->hasFile('asinatura')) {
            $file = $request->file('asinatura');
            $filename = 'sign_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/asinaturas'), $filename);
            $validated['asinatura'] = 'uploads/asinaturas/' . $filename;
        }

        // Non-career classifications (Lateral Entry, Apontamentu Polítiku, Termu Sértu, Assessór Internasionál, Assessór Nasionál) do not use Grau/Eskalaun
        if (!empty($validated['klasifikasaun_servisu']) && self::isNonCareerKlasifikasaun($validated['klasifikasaun_servisu'])) {
            $validated['grau'] = null;
            $validated['escalao'] = null;
        }

        // Auto-assign vencimento_cargo & vencimento_salario based on Grau from master_referencias
        if (!empty($validated['grau'])) {
            $grauRef = MasterReferencia::where('tipo', 'grau_salarial')
                ->where('valor', $validated['grau'])
                ->first();
            if ($grauRef && (float)$grauRef->valor_dolar > 0) {
                if (empty($validated['vencimento_cargo']) || empty($validated['cargo'])) {
                    $validated['vencimento_cargo'] = (float)$grauRef->valor_dolar;
                }
                if (empty($validated['vencimento_salario'])) {
                    $validated['vencimento_salario'] = (float)$grauRef->valor_dolar;
                }
            }
        }

        // Auto-assign salary based on Grau and Eskalaun from master_referencias tabela_salario or tabela_salarios_escaloes
        if (!empty($validated['grau']) && !empty($validated['escalao'])) {
            $salarioTab = MasterReferencia::where('tipo', 'tabela_salario')
                ->where('grau', $validated['grau'])
                ->where('escalao', $validated['escalao'])
                ->first();
            if ($salarioTab && (float)$salarioTab->valor_dolar > 0) {
                $validated['vencimento_salario'] = (float)$salarioTab->valor_dolar;
            } else {
                $salarioRow = DB::table('tabela_salarios_escaloes')
                    ->where('grau', $validated['grau'])
                    ->where('escalao', $validated['escalao'])
                    ->first();
                if ($salarioRow) {
                    $validated['vencimento_salario'] = (float)$salarioRow->vencimento;
                }
            }
        } elseif (!empty($validated['klasifikasaun_servisu']) && self::isNonCareerKlasifikasaun($validated['klasifikasaun_servisu'])) {
            if (empty($validated['vencimento_salario'])) {
                $validated['vencimento_salario'] = 0.00;
            }
        }

        // Auto-assign vencimento_cargo if cargo is provided
        if (!empty($validated['cargo'])) {
            $cargoRef = MasterReferencia::where('tipo', 'kargo_pozisaun')
                ->where('valor', $validated['cargo'])
                ->first();
            if ($cargoRef && (float)$cargoRef->valor_dolar > 0) {
                $validated['vencimento_cargo'] = (float)$cargoRef->valor_dolar;
            } else {
                $cargoPath = public_path('data/timor_cargo.json');
                if (file_exists($cargoPath)) {
                    $cargoData = json_decode(file_get_contents($cargoPath), true);
                    if (isset($cargoData[$validated['cargo']])) {
                        $validated['vencimento_cargo'] = (float)$cargoData[$validated['cargo']];
                    }
                }
            }
        }

        // Auto-assign subsidio_transporte based on categoria_transporte from master_referencias tabela_transporte
        if (!empty($validated['categoria_transporte'])) {
            $catClean = trim(preg_replace('/\s*\(\$[0-9]+(\.[0-9]+)?\)/', '', $validated['categoria_transporte']));
            $transRef = MasterReferencia::where('tipo', 'tabela_transporte')
                ->where(function($q) use ($validated, $catClean) {
                    $q->where('valor', $validated['categoria_transporte'])
                      ->orWhere('valor', $catClean)
                      ->orWhere('valor', 'LIKE', "%{$catClean}%");
                })
                ->first();
            if ($transRef && (float)$transRef->valor_dolar > 0) {
                $validated['subsidio_transporte'] = (float)$transRef->valor_dolar;
            } else {
                $transportMap = [
                    'Diretor Geral' => 150.00,
                    'Diretor Nasional' => 100.00,
                    'Chefe Departamento' => 75.00,
                    'Chefe Seksaun' => 50.00,
                    'No Kargu' => 25.00,
                ];
                foreach ($transportMap as $tk => $tv) {
                    if (stripos($validated['categoria_transporte'], $tk) !== false) {
                        $validated['subsidio_transporte'] = $tv;
                        break;
                    }
                }
            }
        } else {
            $validated['subsidio_transporte'] = 0.00;
        }

        // Safe fallbacks for required and non-null database fields
        $validated['fatin_servisu'] = !empty($validated['fatin_servisu']) ? $validated['fatin_servisu'] : 'Nasionál';
        $validated['distrito_servisu'] = !empty($validated['distrito_servisu']) ? $validated['distrito_servisu'] : 'Díli';
        $validated['tipo_fatin_servisu'] = $validated['fatin_servisu'];
        $validated['grupo_sanguineo'] = !empty($validated['grupo_sanguineo']) ? $validated['grupo_sanguineo'] : 'O+';
        $validated['banco'] = !empty($validated['banco']) ? $validated['banco'] : 'BNU Timor';
        $validated['nacionalidade'] = !empty($validated['nacionalidade']) ? $validated['nacionalidade'] : 'Timorense';
        $validated['religiao'] = !empty($validated['religiao']) ? $validated['religiao'] : 'Katolika';
        $validated['estado_civil'] = !empty($validated['estado_civil']) ? $validated['estado_civil'] : 'Kazadu';
        $validated['status_servisu'] = !empty($validated['status_servisu']) ? $validated['status_servisu'] : 'Ativu';
        $validated['relasaun_juridiku'] = !empty($validated['relasaun_juridiku']) ? $validated['relasaun_juridiku'] : 'Permanente';

        $validated['vencimento_salario'] = (float)($validated['vencimento_salario'] ?? 0);
        $validated['vencimento_cargo'] = (float)($validated['vencimento_cargo'] ?? 0);
        $validated['vencimento_manual'] = (float)($validated['vencimento_manual'] ?? 0);

        if (self::isSpecialVensimentuKlasifikasaun($validated['klasifikasaun_servisu'] ?? null)) {
            $validated['cargo'] = null;
            $validated['vencimento_cargo'] = 0.00;
            $validated['grau'] = null;
            $validated['escalao'] = null;
            $validated['vencimento_salario'] = 0.00;
        } else {
            $validated['vencimento_manual'] = 0.00;
        }

        $validated['subsidio_transporte'] = (float)($validated['subsidio_transporte'] ?? 0);
        $validated['subsidio_alimentacao'] = (float)($validated['subsidio_alimentacao'] ?? 0);
        $validated['subsidio_fenlae'] = (float)($validated['subsidio_fenlae'] ?? 0);
        $validated['subsidio_oan'] = (float)($validated['subsidio_oan'] ?? 0);
        $validated['adicional'] = (float)($validated['adicional'] ?? 0);

        // Server-side total calculation
        $validated['total_vencimento'] = 
            $validated['vencimento_salario'] +
            $validated['vencimento_cargo'] +
            $validated['vencimento_manual'] +
            $validated['subsidio_transporte'] +
            $validated['subsidio_alimentacao'] +
            $validated['subsidio_fenlae'] +
            $validated['subsidio_oan'] +
            $validated['adicional'];

        // Taca: 10% of (total - 500) if total > 500, else 0
        $total = $validated['total_vencimento'];
        $validated['taca'] = $total > 500 ? round(($total - 500) * 0.10, 2) : 0;

        // Segurança Social: 4% of total_vencimento
        $validated['seguranca_social'] = round($total * 0.04, 2);

        // Net Pay: Total Vencimentu - Taca - Seguransa Sosiál
        $validated['net_pay'] = round($total - $validated['taca'] - $validated['seguranca_social'], 2);

        $currentUserName = auth()->user()->name ?? 'admin';
        $validated['criador'] = $currentUserName;
        $validated['altera_husi'] = $currentUserName;
        $validated['operador_mudanca'] = $currentUserName;

        $funcionario = Funcionario::create($validated);

        try {
            \App\Models\FuncionarioStatusHistorico::create([
                'funcionario_id' => $funcionario->id,
                'status_servisu' => $funcionario->status_servisu,
                'data_status' => $funcionario->data_status,
                'data_falecidu' => $funcionario->data_falecidu,
                'idade_ikus' => $funcionario->idade_ikus,
                'tipo_suspensaun' => $funcionario->tipo_suspensaun,
                'tipo_inatividade' => $funcionario->tipo_inatividade,
                'observasaun' => $funcionario->observasaun_status,
                'operador_mudanca' => auth()->user() ? auth()->user()->name : 'Sistema',
            ]);
        } catch (\Throwable $e) {}

        if (!empty($validated['naran_kontaktu_emergencia']) || !empty($validated['numero_emergencia'])) {
            ContactoEmergencia::create([
                'funcionario_id' => $funcionario->numero_id,
                'naran_kontaktu' => $validated['naran_kontaktu_emergencia'] ?? '',
                'numero_mobile' => $validated['numero_emergencia'] ?? '',
                'relasaun' => $validated['relasaun_emergencia'] ?? '',
            ]);
        }

        \App\Models\SystemAuditLog::record('Rejistu Funsionáriu Foun', 'funcionarios', null, [
            'id' => $funcionario->id,
            'numero_id' => $funcionario->numero_id,
            'naran_kompletu' => $funcionario->naran_kompletu,
        ]);

        return redirect()->route('funcionarios.show', $funcionario->id)
            ->with('success', 'Funsionáriu foun (' . $funcionario->naran_kompletu . ') rejistadu ho susessu!');
    }

    public function edit($id)
    {
        $funcionario = Funcionario::with('contactosEmergencia')->findOrFail($id);
        $user = auth()->user();
        if ($user && !$user->canAccessFuncionario($funcionario)) {
            abort(403, 'Aksesu la autorizadu. Funsionáriu ne\'e la pertense ba ita-nia Diresaun.');
        }
        if (empty($funcionario->naran_kontaktu_emergencia) && $funcionario->contactosEmergencia && $funcionario->contactosEmergencia->count() > 0) {
            $firstContact = $funcionario->contactosEmergencia->first();
            $funcionario->naran_kontaktu_emergencia = $firstContact->naran_kontaktu;
            $funcionario->numero_emergencia = $firstContact->numero_mobile;
            $funcionario->relasaun_emergencia = $firstContact->relasaun;
        }
        $apalidos = Apalido::orderBy('apalido')->pluck('apalido');
        $org = $this->getOrgTreeData();
        $formData = $this->getFormDataFiles();
        $masterRefs = $this->getMasterRefOptions();

        // Auto-resolve parent Diresaun Jerál if employee record has DN but DG is empty
        if (empty($funcionario->diresaun_geral) && !empty($funcionario->diresaun_nacional)) {
            if (isset($org['dnToDg'][$funcionario->diresaun_nacional])) {
                $funcionario->diresaun_geral = $org['dnToDg'][$funcionario->diresaun_nacional];
            } else {
                // Match by substring/case
                foreach ($org['dnToDg'] as $dnKey => $dgVal) {
                    if (strcasecmp($dnKey, $funcionario->diresaun_nacional) === 0 || stripos($dnKey, $funcionario->diresaun_nacional) !== false || stripos($funcionario->diresaun_nacional, $dnKey) !== false) {
                        $funcionario->diresaun_geral = $dgVal;
                        break;
                    }
                }
            }
        }

        return view('funcionarios.edit', array_merge([
            'funcionario' => $funcionario,
            'scopedDg'    => $user?->getScopedDiresaunGeral(),
            'scopedDn'    => $user?->getScopedDiresaunNacional(),
        ], $org, $formData, $masterRefs));
    }

    public function update(Request $request, $id)
    {
        $funcionario = Funcionario::findOrFail($id);
        $user = auth()->user();
        if ($user && !$user->canAccessFuncionario($funcionario)) {
            abort(403, 'Aksesu la autorizadu. Funsionáriu ne\'e la pertense ba ita-nia Diresaun.');
        }
        $isSuperAdmin = $user && $user->isSuperAdmin();
        $oldNumeroId = $funcionario->numero_id;

        // Security RBAC: User and Admin cannot alter numero_id under any circumstances
        if (!$isSuperAdmin) {
            $request->merge(['numero_id' => $oldNumeroId]);
        }
        $this->enforceUserDiresaunScope($request);

        $validated = $request->validate([
            'numero_id' => 'required|string|max:50|unique:funcionarios,numero_id,' . $funcionario->id,
            'titlu' => 'nullable|string|max:50',
            'naran_kompletu' => 'required|string|max:255',
            'apalido' => 'nullable|string|max:100',
            'sexo' => 'required|in:MANE,FETO',
            'alturas' => 'nullable|numeric|min:50|max:250',
            'data_moris' => 'nullable|date',
            'idade' => 'nullable|integer',
            'nacionalidade' => 'nullable|string|max:100',
            'fatin_moris' => 'nullable|string|max:150',
            'municipio_moris' => 'nullable|string|max:100',
            'posto_moris' => 'nullable|string|max:100',
            'suco_moris' => 'nullable|string|max:100',
            'aldeia_moris' => 'nullable|string|max:100',
            'hela_fatin' => 'nullable|string|max:255',
            'municipio_hela' => 'nullable|string|max:100',
            'posto_hela' => 'nullable|string|max:100',
            'suco_hela' => 'nullable|string|max:100',
            'aldeia_hela' => 'nullable|string|max:100',
            'estado_civil' => 'nullable|string|max:50',
            'religiao' => 'nullable|string|max:50',
            'grupo_sanguineo' => 'nullable|string|max:10',
            'no_cartao_eleitoral' => 'nullable|string|max:50',
            'no_bilhete_identidade' => 'nullable|string|max:50',
            'no_payroll' => 'nullable|string|max:50',
            'niss' => 'nullable|string|max:50',
            'cargo' => 'nullable|string|max:150',
            'categoria' => 'nullable|string|max:100',
            'klasifikasaun_servisu' => 'nullable|string|max:100',
            'kargo_actual' => 'nullable|string|max:150',
            'supervisaun' => 'nullable|string|max:255',
            'diresaun_geral' => 'required|string|max:150',
            'diresaun_nacional' => 'nullable|string|max:150',
            'departamento' => 'nullable|string|max:150',
            'seccao' => 'nullable|string|max:150',
            'categoria_colocacao' => 'nullable|string|max:100',
            'municipio_colocacao' => 'nullable|string|max:100',
            'posto_colocacao' => 'nullable|string|max:100',
            'fatin_colocacao' => 'nullable|string|max:255',
            'relasaun_juridiku' => 'required|string|max:100',
            'fatin_servisu' => 'nullable|string|max:100',
            'tipo_fatin_servisu' => 'nullable|string|max:50',
            'distrito_servisu' => 'nullable|string|max:100',
            'lokalizasaun_edifisiu' => 'nullable|string|max:150',
            'data_comesa_servisu' => 'nullable|date',
            'data_remata_servisu' => 'nullable|date',
            'tinan_servisu' => 'nullable|integer',
            'data_emmisaun' => 'nullable|date',
            'data_valido' => 'nullable|date',
            'grau' => 'nullable|string|max:50',
            'escalao' => 'nullable|string|max:50',
            'vencimento_salario' => 'nullable|numeric|min:0',
            'vencimento_cargo' => 'nullable|numeric|min:0',
            'vencimento_manual' => 'nullable|numeric|min:0',
            'categoria_transporte' => 'nullable|string|max:100',
            'subsidio_transporte' => 'nullable|numeric|min:0',
            'subsidio_alimentacao' => 'nullable|numeric|min:0',
            'subsidio_fenlae' => 'nullable|numeric|min:0',
            'subsidio_oan' => 'nullable|numeric|min:0',
            'adicional' => 'nullable|numeric|min:0',
            'total_vencimento' => 'nullable|numeric|min:0',
            'taca' => 'nullable|numeric|min:0',
            'seguranca_social' => 'nullable|numeric|min:0',
            'habilitacao_literaria' => 'nullable|string|max:150',
            'espesialidade' => 'nullable|string|max:150',
            'numero_mobile' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:150',
            'naran_kontaktu_emergencia' => 'nullable|string|max:150',
            'relasaun_emergencia' => 'nullable|string|max:50',
            'numero_emergencia' => 'nullable|string|max:50',
            'status_servisu' => 'required|string|max:50',
            'data_status' => 'nullable|required_if:status_servisu,Lisensa Ho Vensimentu,Lisensa La Ho Vensimentu,Transferensia,Reformadu,Suspensaun,Inatividade,Demisaun,Destakamentu,Permuta|date',
            'tipo_suspensaun' => 'nullable|required_if:status_servisu,Suspensaun|in:20-120,121-240',
            'tipo_inatividade' => 'nullable|required_if:status_servisu,Inatividade|in:Periudu Tinan 1,Periudu Tinan 2',
            'observasaun_status' => 'nullable|string|max:2000',
            'data_falecidu' => 'nullable|required_if:status_servisu,Falecidu|date|after_or_equal:data_moris',
            'idade_ikus' => 'nullable|integer',
            'banco' => 'nullable|string|max:100',
            'numero_rekening_banco' => 'nullable|string|max:100',
            'iban' => 'nullable|string|max:50',
            'fotografia' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'fotografia_base64' => 'nullable|string',
            'asinatura' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
            'observacao' => 'nullable|string',
        ], [
            'numero_id.required' => 'Favor prenxé Númeru ID funsionáriu.',
            'numero_id.unique' => 'Númeru ID ne\'e rejistadu ona iha sistema.',
            'naran_kompletu.required' => 'Favor prenxé naran kompletu.',
            'sexo.required' => 'Favor hili jéneru (Mane / Feto).',
            'diresaun_geral.required' => 'Favor hili Diresaun Jerál / Gabinete.',
            'relasaun_juridiku.required' => 'Favor hili relasaun jurídiku.',
            'data_falecidu.required_if' => 'Favor prenxé Data Falecidu bainhira Status Servisu mak Falecidu.',
            'data_falecidu.after_or_equal' => 'Data Falecidu labele sedu liu fali Data Moris.',
            'data_status.required_if' => 'Favor prenxé Data ba status servisu ne\'ebé hili.',
            'tipo_suspensaun.required_if' => 'Favor hili tipu suspensaun (20-120 ka 121-240).',
            'tipo_inatividade.required_if' => 'Favor hili tipu inatividade (Periudu Tinan 1 ka Periudu Tinan 2).',
            'fotografia.image' => 'File fotografia tenke imajen (JPG, PNG, JPEG, WEBP).',
            'fotografia.max' => 'Tamañu imajen labele liu 3MB.',
            'asinatura.image' => 'File asinatura tenke imajen (PNG, JPG, SVG, WEBP).',
            'asinatura.max' => 'Tamañu asinatura labele liu 2MB.',
        ]);

        // Auto-calculate age from data_moris
        if (!empty($validated['data_moris'])) {
            $validated['idade'] = \Carbon\Carbon::parse($validated['data_moris'])->age;
        }

        // Handle Falecidu: calculate idade_ikus from data_moris and data_falecidu
        if (($validated['status_servisu'] ?? null) === 'Falecidu') {
            if (!empty($validated['data_falecidu']) && !empty($validated['data_moris'])) {
                $moris = \Carbon\Carbon::parse($validated['data_moris']);
                $falecidu = \Carbon\Carbon::parse($validated['data_falecidu']);
                if ($falecidu->gte($moris)) {
                    $validated['idade_ikus'] = $moris->diffInYears($falecidu);
                } else {
                    $validated['idade_ikus'] = null;
                }
            } else {
                $validated['idade_ikus'] = null;
            }
        } else {
            $validated['data_falecidu'] = null;
            $validated['idade_ikus'] = null;
        }

        // Clean conditional status fields
        $statusServisu = $validated['status_servisu'] ?? '';
        $statusesRequiringDate = [
            'Lisensa Ho Vensimentu', 'Lisensa La Ho Vensimentu', 'Transferensia',
            'Reformadu', 'Suspensaun', 'Inatividade', 'Demisaun', 'Destakamentu', 'Permuta'
        ];
        if (!in_array($statusServisu, $statusesRequiringDate)) {
            $validated['data_status'] = null;
        }
        if ($statusServisu !== 'Suspensaun') {
            $validated['tipo_suspensaun'] = null;
        }
        if ($statusServisu !== 'Inatividade') {
            $validated['tipo_inatividade'] = null;
        }
        if ($statusServisu === 'Ativu' || $statusServisu === 'Falecidu') {
            $validated['observasaun_status'] = null;
        }

        // Auto-calculate service years from data_comesa_servisu
        if (!empty($validated['data_comesa_servisu'])) {
            $validated['tinan_servisu'] = \Carbon\Carbon::parse($validated['data_comesa_servisu'])->diffInYears(now());
        }

        // Sync klasifikasaun_servisu and categoria
        if (!empty($validated['klasifikasaun_servisu']) && empty($validated['categoria'])) {
            $validated['categoria'] = $validated['klasifikasaun_servisu'];
        } elseif (!empty($validated['categoria']) && empty($validated['klasifikasaun_servisu'])) {
            $validated['klasifikasaun_servisu'] = $validated['categoria'];
        }

        // Handle Photo Upload & remove old file if replaced (File or Webcam/HP Base64)
        if ($request->hasFile('fotografia')) {
            if (!empty($funcionario->fotografia) && file_exists(public_path($funcionario->fotografia))) {
                @unlink(public_path($funcionario->fotografia));
            }
            $file = $request->file('fotografia');
            $filename = 'foto_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $dir = public_path('uploads/fotografias');
            if (!file_exists($dir)) {
                mkdir($dir, 0777, true);
            }
            $file->move($dir, $filename);
            $validated['fotografia'] = 'uploads/fotografias/' . $filename;
        } elseif ($request->filled('fotografia_base64')) {
            $base64 = $request->input('fotografia_base64');
            if (preg_match('/^data:image\/(\w+);base64,/', $base64, $matches)) {
                $ext = strtolower($matches[1]);
                $allowed = ['jpg', 'jpeg', 'png', 'webp'];
                $ext = in_array($ext, $allowed) ? ($ext === 'jpeg' ? 'jpg' : $ext) : 'jpg';
                $imageData = substr($base64, strpos($base64, ',') + 1);
                $imageData = base64_decode($imageData);
                if ($imageData !== false) {
                    if (!empty($funcionario->fotografia) && file_exists(public_path($funcionario->fotografia))) {
                        @unlink(public_path($funcionario->fotografia));
                    }
                    $filename = 'foto_' . time() . '_' . uniqid() . '.' . $ext;
                    $dir = public_path('uploads/fotografias');
                    if (!file_exists($dir)) {
                        mkdir($dir, 0777, true);
                    }
                    file_put_contents($dir . '/' . $filename, $imageData);
                    $validated['fotografia'] = 'uploads/fotografias/' . $filename;
                }
            }
        }

        // Handle Digital Signature Upload & remove old file if replaced
        if ($request->hasFile('asinatura')) {
            if (!empty($funcionario->asinatura) && file_exists(public_path($funcionario->asinatura))) {
                @unlink(public_path($funcionario->asinatura));
            }
            $file = $request->file('asinatura');
            $filename = 'sign_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/asinaturas'), $filename);
            $validated['asinatura'] = 'uploads/asinaturas/' . $filename;
        }

        // Non-career classifications (Lateral Entry, Apontamentu Polítiku, Termu Sértu, Assessór Internasionál, Assessór Nasionál) do not use Grau/Eskalaun
        if (!empty($validated['klasifikasaun_servisu']) && self::isNonCareerKlasifikasaun($validated['klasifikasaun_servisu'])) {
            $validated['grau'] = null;
            $validated['escalao'] = null;
        }

        // Auto-assign vencimento_cargo & vencimento_salario based on Grau from master_referencias
        if (!empty($validated['grau'])) {
            $grauRef = MasterReferencia::where('tipo', 'grau_salarial')
                ->where('valor', $validated['grau'])
                ->first();
            if ($grauRef && (float)$grauRef->valor_dolar > 0) {
                if (empty($validated['vencimento_cargo']) || empty($validated['cargo'])) {
                    $validated['vencimento_cargo'] = (float)$grauRef->valor_dolar;
                }
                if (empty($validated['vencimento_salario'])) {
                    $validated['vencimento_salario'] = (float)$grauRef->valor_dolar;
                }
            }
        }

        // Auto-assign salary based on Grau and Eskalaun from master_referencias tabela_salario or tabela_salarios_escaloes
        if (!empty($validated['grau']) && !empty($validated['escalao'])) {
            $salarioTab = MasterReferencia::where('tipo', 'tabela_salario')
                ->where('grau', $validated['grau'])
                ->where('escalao', $validated['escalao'])
                ->first();
            if ($salarioTab && (float)$salarioTab->valor_dolar > 0) {
                $validated['vencimento_salario'] = (float)$salarioTab->valor_dolar;
            } else {
                $salarioRow = DB::table('tabela_salarios_escaloes')
                    ->where('grau', $validated['grau'])
                    ->where('escalao', $validated['escalao'])
                    ->first();
                if ($salarioRow) {
                    $validated['vencimento_salario'] = (float)$salarioRow->vencimento;
                }
            }
        } elseif (!empty($validated['klasifikasaun_servisu']) && self::isNonCareerKlasifikasaun($validated['klasifikasaun_servisu'])) {
            if (empty($validated['vencimento_salario'])) {
                $validated['vencimento_salario'] = 0.00;
            }
        }

        // Auto-assign vencimento_cargo if cargo is provided
        if (!empty($validated['cargo'])) {
            $cargoRef = MasterReferencia::where('tipo', 'kargo_pozisaun')
                ->where('valor', $validated['cargo'])
                ->first();
            if ($cargoRef && (float)$cargoRef->valor_dolar > 0) {
                $validated['vencimento_cargo'] = (float)$cargoRef->valor_dolar;
            } else {
                $cargoPath = public_path('data/timor_cargo.json');
                if (file_exists($cargoPath)) {
                    $cargoData = json_decode(file_get_contents($cargoPath), true);
                    if (isset($cargoData[$validated['cargo']])) {
                        $validated['vencimento_cargo'] = (float)$cargoData[$validated['cargo']];
                    }
                }
            }
        }

        // Auto-assign subsidio_transporte based on categoria_transporte from master_referencias tabela_transporte
        if (!empty($validated['categoria_transporte'])) {
            $catClean = trim(preg_replace('/\s*\(\$[0-9]+(\.[0-9]+)?\)/', '', $validated['categoria_transporte']));
            $transRef = MasterReferencia::where('tipo', 'tabela_transporte')
                ->where(function($q) use ($validated, $catClean) {
                    $q->where('valor', $validated['categoria_transporte'])
                      ->orWhere('valor', $catClean)
                      ->orWhere('valor', 'LIKE', "%{$catClean}%");
                })
                ->first();
            if ($transRef && (float)$transRef->valor_dolar > 0) {
                $validated['subsidio_transporte'] = (float)$transRef->valor_dolar;
            } else {
                $transportMap = [
                    'Diretor Geral' => 150.00,
                    'Diretor Nasional' => 100.00,
                    'Chefe Departamento' => 75.00,
                    'Chefe Seksaun' => 50.00,
                    'No Kargu' => 25.00,
                ];
                foreach ($transportMap as $tk => $tv) {
                    if (stripos($validated['categoria_transporte'], $tk) !== false) {
                        $validated['subsidio_transporte'] = $tv;
                        break;
                    }
                }
            }
        } else {
            $validated['subsidio_transporte'] = 0.00;
        }

        // Safe fallbacks for required and non-null database fields
        $validated['fatin_servisu'] = !empty($validated['fatin_servisu']) ? $validated['fatin_servisu'] : 'Nasionál';
        $validated['distrito_servisu'] = !empty($validated['distrito_servisu']) ? $validated['distrito_servisu'] : 'Díli';
        $validated['tipo_fatin_servisu'] = $validated['fatin_servisu'];
        $validated['grupo_sanguineo'] = !empty($validated['grupo_sanguineo']) ? $validated['grupo_sanguineo'] : 'O+';
        $validated['banco'] = !empty($validated['banco']) ? $validated['banco'] : 'BNU Timor';
        $validated['nacionalidade'] = !empty($validated['nacionalidade']) ? $validated['nacionalidade'] : 'Timorense';
        $validated['religiao'] = !empty($validated['religiao']) ? $validated['religiao'] : 'Katolika';
        $validated['estado_civil'] = !empty($validated['estado_civil']) ? $validated['estado_civil'] : 'Kazadu';
        $validated['status_servisu'] = !empty($validated['status_servisu']) ? $validated['status_servisu'] : 'Ativu';
        $validated['relasaun_juridiku'] = !empty($validated['relasaun_juridiku']) ? $validated['relasaun_juridiku'] : 'Permanente';

        $validated['vencimento_salario'] = (float)($validated['vencimento_salario'] ?? 0);
        $validated['vencimento_cargo'] = (float)($validated['vencimento_cargo'] ?? 0);
        $validated['vencimento_manual'] = (float)($validated['vencimento_manual'] ?? 0);

        if (self::isSpecialVensimentuKlasifikasaun($validated['klasifikasaun_servisu'] ?? null)) {
            $validated['cargo'] = null;
            $validated['vencimento_cargo'] = 0.00;
            $validated['grau'] = null;
            $validated['escalao'] = null;
            $validated['vencimento_salario'] = 0.00;
        } else {
            $validated['vencimento_manual'] = 0.00;
        }

        $validated['subsidio_transporte'] = (float)($validated['subsidio_transporte'] ?? 0);
        $validated['subsidio_alimentacao'] = (float)($validated['subsidio_alimentacao'] ?? 0);
        $validated['subsidio_fenlae'] = (float)($validated['subsidio_fenlae'] ?? 0);
        $validated['subsidio_oan'] = (float)($validated['subsidio_oan'] ?? 0);
        $validated['adicional'] = (float)($validated['adicional'] ?? 0);

        // Server-side total calculation
        $validated['total_vencimento'] = 
            $validated['vencimento_salario'] +
            $validated['vencimento_cargo'] +
            $validated['vencimento_manual'] +
            $validated['subsidio_transporte'] +
            $validated['subsidio_alimentacao'] +
            $validated['subsidio_fenlae'] +
            $validated['subsidio_oan'] +
            $validated['adicional'];

        // Taca: 10% of (total - 500) if total > 500, else 0
        $total = $validated['total_vencimento'];
        $validated['taca'] = $total > 500 ? round(($total - 500) * 0.10, 2) : 0;

        // Segurança Social: 4% of total_vencimento
        $validated['seguranca_social'] = round($total * 0.04, 2);

        // Net Pay: Total Vencimentu - Taca - Seguransa Sosiál
        $validated['net_pay'] = round($total - $validated['taca'] - $validated['seguranca_social'], 2);

        $currentUserName = auth()->user()->name ?? 'admin';
        $validated['altera_husi'] = $currentUserName;
        $validated['operador_mudanca'] = $currentUserName;
        unset($validated['criador']);

        $newNumeroId = $validated['numero_id'];

        if ($isSuperAdmin && $oldNumeroId !== $newNumeroId) {
            DB::transaction(function () use ($funcionario, $oldNumeroId, $newNumeroId, $validated) {
                // Cascade update all related child tables where numero_id is used as foreign key
                $tablesToUpdate = [
                    'colocacoes' => 'funcionario_id',
                    'funcoes' => 'funcionario_id',
                    'escaloes_avaliacoes' => 'funcionario_id',
                    'cursos_formacoes' => 'funcionario_id',
                    'dados_familias' => 'funcionario_id',
                    'arquivos_eletronicos' => 'funcionario_id',
                    'contactos_emergencias' => 'funcionario_id',
                    'promocoes_gerais' => 'funcionario_id',
                    'funcionario_linguas' => 'funcionario_id',
                    'funcionario_habilitacoes' => 'funcionario_id',
                    'cartas_conducao' => 'funcionario_id',
                    'penas_disciplinares' => 'funcionario_id',
                    'funcionario_salarios' => 'funcionario_id',
                    'funcionario_subsidios' => 'funcionario_id',
                    'funcionario_rezignasaun' => 'funcionario_id',
                    'funcionario_diskontus' => 'funcionario_id',
                    'nomeacoes' => 'funcionario_id',
                    'funcionario_faltas' => 'funcionario_id',
                    'funcionario_licencas' => 'funcionario_id',
                    'funcionario_pais' => 'funcionario_id',
                    'attendance_records' => 'employee_id',
                    'users' => 'employee_id',
                ];

                foreach ($tablesToUpdate as $tbl => $col) {
                    if (Schema::hasTable($tbl) && Schema::hasColumn($tbl, $col)) {
                        DB::table($tbl)->where($col, $oldNumeroId)->update([$col => $newNumeroId]);
                    }
                }

                if (Schema::hasTable('emergency_authorization_employees')) {
                    DB::table('emergency_authorization_employees')->where('funcionario_id', $oldNumeroId)->update(['funcionario_id' => $newNumeroId]);
                }
                if (Schema::hasTable('special_workday_employees')) {
                    DB::table('special_workday_employees')->where('funcionario_id', $oldNumeroId)->update(['funcionario_id' => $newNumeroId]);
                }
                if (Schema::hasTable('relatorio_atividades') && Schema::hasColumn('relatorio_atividades', 'numero_id')) {
                    DB::table('relatorio_atividades')->where('numero_id', $oldNumeroId)->update(['numero_id' => $newNumeroId]);
                }
                if (Schema::hasTable('gps_tracking') && Schema::hasColumn('gps_tracking', 'numero_id')) {
                    DB::table('gps_tracking')->where('numero_id', $oldNumeroId)->update(['numero_id' => $newNumeroId]);
                }

                $funcionario->update($validated);

                // Audit Log recording ID lama, ID baru, operator, timestamp
                \App\Models\SystemAuditLog::record(
                    'Muda Númeru ID Funsionáriu',
                    'funcionarios',
                    ['numero_id' => $oldNumeroId, 'funcionario_name' => $funcionario->naran_kompletu],
                    [
                        'numero_id' => $newNumeroId,
                        'funcionario_name' => $funcionario->naran_kompletu,
                        'altera_husi' => auth()->user() ? auth()->user()->name : 'Superadmin',
                        'data_altera' => now()->format('Y-m-d H:i:s'),
                    ]
                );
            });
        } else {
            $validated['numero_id'] = $oldNumeroId; // Guard against any unauthorized alteration
            $funcionario->update($validated);
            \App\Models\SystemAuditLog::record('Atualiza Dadus Funsionáriu', 'funcionarios', null, [
                'id' => $funcionario->id,
                'numero_id' => $funcionario->numero_id,
                'naran_kompletu' => $funcionario->naran_kompletu,
            ]);
        }

        try {
            \App\Models\FuncionarioStatusHistorico::create([
                'funcionario_id' => $funcionario->id,
                'status_servisu' => $funcionario->status_servisu,
                'data_status' => $funcionario->data_status,
                'data_falecidu' => $funcionario->data_falecidu,
                'idade_ikus' => $funcionario->idade_ikus,
                'tipo_suspensaun' => $funcionario->tipo_suspensaun,
                'tipo_inatividade' => $funcionario->tipo_inatividade,
                'observasaun' => $funcionario->observasaun_status,
                'operador_mudanca' => auth()->user() ? auth()->user()->name : 'Sistema',
            ]);
        } catch (\Throwable $e) {}

        if (!empty($validated['naran_kontaktu_emergencia']) || !empty($validated['numero_emergencia'])) {
            ContactoEmergencia::updateOrCreate(
                ['funcionario_id' => $funcionario->numero_id],
                [
                    'naran_kontaktu' => $validated['naran_kontaktu_emergencia'] ?? '',
                    'numero_mobile' => $validated['numero_emergencia'] ?? '',
                    'relasaun' => $validated['relasaun_emergencia'] ?? '',
                ]
            );
        }

        return redirect()->route('funcionarios.show', $funcionario->id)
            ->with('success', 'Dadus funsionáriu (' . $funcionario->naran_kompletu . ') atualizadu ho susessu!');
    }

    public function destroy($id)
    {
        $funcionario = Funcionario::findOrFail($id);
        $user = auth()->user();
        if ($user && !$user->canAccessFuncionario($funcionario)) {
            abort(403, 'Aksesu la autorizadu. Funsionáriu ne\'e la pertense ba ita-nia Diresaun.');
        }
        $name = $funcionario->naran_kompletu;
        $numId = $funcionario->numero_id;

        $funcionario->delete();

        \App\Models\SystemAuditLog::record('Apaga Funsionáriu', 'funcionarios', ['id' => $id, 'numero_id' => $numId, 'naran_kompletu' => $name], null);

        return redirect()->route('funcionarios.index')
            ->with('success', 'Funsionáriu (' . $name . ') apaga tiha ona husi sistema.');
    }

    /**
     * Normalize Klasifikasaun Servisu label for rule matching (lowercase, ASCII, collapsed spaces).
     */
    private static function normalizeKlasifikasaun(?string $rawVal): string
    {
        if (empty($rawVal)) {
            return '';
        }
        $v = mb_strtolower($rawVal, 'UTF-8');
        if (function_exists('normalizer_normalize')) {
            $norm = normalizer_normalize($v, \Normalizer::FORM_D);
            if ($norm !== false) {
                $v = preg_replace('~[\p{Mn}]~u', '', $norm);
            }
        }
        return trim(preg_replace('/\s+/', ' ', $v));
    }

    /**
     * Classifications where Kargu/Pozisaun is disabled and manual Vensimentu ($) applies:
     * Apontamento Politiku, Termu Sertu, Assesor Internasional, Assesor Nasional.
     */
    public static function isSpecialVensimentuKlasifikasaun(?string $rawVal): bool
    {
        $v = self::normalizeKlasifikasaun($rawVal);
        if ($v === '') {
            return false;
        }
        if (str_contains($v, 'apontament') && (str_contains($v, 'polit') || str_contains($v, 'poit'))) {
            return true;
        }
        if (str_contains($v, 'termu sert') || str_contains($v, 'termo cert') || str_contains($v, 'termu cert')) {
            return true;
        }
        if ((str_contains($v, 'assesor') || str_contains($v, 'assessor')) && (str_contains($v, 'internas') || str_contains($v, 'internac'))) {
            return true;
        }
        if ((str_contains($v, 'assesor') || str_contains($v, 'assessor')) && (str_contains($v, 'nasion') || str_contains($v, 'nacion'))) {
            return true;
        }
        return false;
    }

    /**
     * Check if a job classification is a non-career category where Grau and Eskalaun are disabled
     */
    public static function isNonCareerKlasifikasaun(?string $rawVal): bool
    {
        $v = self::normalizeKlasifikasaun($rawVal);
        if ($v === '') {
            return false;
        }
        if (str_contains($v, 'lateral entry')) {
            return true;
        }
        return self::isSpecialVensimentuKlasifikasaun($rawVal);
    }
}
