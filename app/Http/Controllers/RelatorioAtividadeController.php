<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RelatorioAtividade;
use App\Models\Funcionario;
use App\Models\DiresaunGeral;
use App\Models\DiresaunNacional;
use App\Models\Departamento;
use App\Models\Seccao;
use App\Models\PublicHoliday;
use App\Models\WorkingDay;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class RelatorioAtividadeController extends Controller
{
    /**
     * 1. Dashboard Relatóriu Atividade Diária
     */
    public function dashboard(Request $request)
    {
        $user = auth()->user();
        $query = RelatorioAtividade::accessibleBy($user);

        // Optional Year / Month filter for dashboard
        $selectedYear = $request->input('year', now()->year);
        $selectedMonth = $request->input('month');

        $filteredQuery = clone $query;
        if ($selectedYear) {
            $filteredQuery->whereYear('data_atividade', $selectedYear);
        }
        if ($selectedMonth) {
            $filteredQuery->whereMonth('data_atividade', $selectedMonth);
        }

        // Summary Counts
        $totalSubmitted = (clone $filteredQuery)->count();
        $totalPending   = (clone $filteredQuery)->where('status', RelatorioAtividade::STATUS_PENDENTE)->count();
        $totalApproved  = (clone $filteredQuery)->where('status', RelatorioAtividade::STATUS_APROVA)->count();
        $totalRejected  = (clone $filteredQuery)->where('status', RelatorioAtividade::STATUS_REJEITA)->count();
        $totalRevisao   = (clone $filteredQuery)->where('status', RelatorioAtividade::STATUS_REVISAO)->count();

        // Monthly Breakdown for current selected year
        $monthlyCounts = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthlyCounts[$m] = (clone $query)
                ->whereYear('data_atividade', $selectedYear)
                ->whereMonth('data_atividade', $m)
                ->count();
        }

        // Unit Breakdown (by Direção Geral)
        $unitBreakdown = (clone $filteredQuery)
            ->selectRaw('COALESCE(diresaun_geral, "Seluk / Diretu") as unidade, count(*) as total')
            ->groupBy('unidade')
            ->orderBy('total', 'desc')
            ->get();

        // Status Breakdown
        $statusBreakdown = [
            'Pendente' => $totalPending,
            'Aprova'   => $totalApproved,
            'Rejeita'  => $totalRejected,
            'Revisão'  => $totalRevisao,
        ];

        // Top Submitters
        $topFuncionarios = (clone $filteredQuery)
            ->selectRaw('funcionario_id, naran_kompletu, diresaun_geral, diresaun_nacional, departamento, count(*) as total_reports')
            ->groupBy('funcionario_id', 'naran_kompletu', 'diresaun_geral', 'diresaun_nacional', 'departamento')
            ->orderBy('total_reports', 'desc')
            ->take(10)
            ->get();

        // Recent 10 reports
        $recentReports = (clone $query)->with(['funcionario', 'user'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // Today's Workday/Holiday Status
        $todayWorkdayStatus = RelatorioAtividade::checkWorkdaySubmissionAllowed();

        return view('relatorio_atividade.dashboard', compact(
            'totalSubmitted',
            'totalPending',
            'totalApproved',
            'totalRejected',
            'totalRevisao',
            'monthlyCounts',
            'unitBreakdown',
            'statusBreakdown',
            'topFuncionarios',
            'recentReports',
            'selectedYear',
            'selectedMonth',
            'todayWorkdayStatus'
        ));
    }

    /**
     * 2. Report / Lista Relatóriu Atividade Diária
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = RelatorioAtividade::accessibleBy($user)->with(['funcionario', 'user', 'superior', 'aprovadoPor']);

        // Filters
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('naran_kompletu', 'like', "%{$search}%")
                  ->orWhere('numero_id', 'like', "%{$search}%")
                  ->orWhere('deskrisaun_atividade', 'like', "%{$search}%")
                  ->orWhere('rezultadu_progresu', 'like', "%{$search}%");
            });
        }

        if ($dataInicio = $request->input('data_inicio')) {
            $query->whereDate('data_atividade', '>=', $dataInicio);
        }

        if ($dataFim = $request->input('data_fim')) {
            $query->whereDate('data_atividade', '<=', $dataFim);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($dg = $request->input('diresaun_geral')) {
            $query->where('diresaun_geral', $dg);
        }

        if ($dn = $request->input('diresaun_nacional')) {
            $query->where('diresaun_nacional', $dn);
        }

        if ($dep = $request->input('departamento')) {
            $query->where('departamento', $dep);
        }

        if ($sec = $request->input('seccao')) {
            $query->where('seccao', $sec);
        }

        if ($funcId = $request->input('funcionario_id')) {
            $query->where('funcionario_id', $funcId);
        }

        $reports = $query->orderBy('data_atividade', 'desc')->paginate(15)->withQueryString();

        // Filter Dropdown options
        $diresoensGerais = DiresaunGeral::where('status', 'Ativu')->orderBy('naran', 'asc')->get();
        $diresoensNacionais = DiresaunNacional::where('status', 'Ativu')->orderBy('naran', 'asc')->get();
        $departamentos = Departamento::where('status', 'Ativu')->orderBy('naran', 'asc')->get();
        $seccaos = Seccao::where('status', 'Ativu')->orderBy('naran', 'asc')->get();

        return view('relatorio_atividade.index', compact(
            'reports',
            'diresoensGerais',
            'diresoensNacionais',
            'departamentos',
            'seccaos'
        ));
    }

    /**
     * 3. Input Relatóriu (Formuláriu Foun)
     */
    public function create(Request $request)
    {
        $user = auth()->user();
        $myFunc = $user->getFuncionarioRecord();

        // Check if today is weekend or holiday
        $selectedDate = $request->input('data', now()->format('Y-m-d'));
        $workdayStatus = RelatorioAtividade::checkWorkdaySubmissionAllowed($selectedDate);

        // If admin/superadmin, allow selecting other employees if needed
        $allFuncionarios = [];
        if ($user->isAdmin() || $user->isSuperAdmin()) {
            $allFuncionarios = Funcionario::orderBy('naran_kompletu', 'asc')->get();
        }

        // Active employee for the form
        $selectedFuncId = $request->input('funcionario_id', $myFunc ? $myFunc->id : null);
        $activeFunc = null;
        if ($selectedFuncId) {
            $activeFunc = Funcionario::find($selectedFuncId);
        } elseif ($myFunc) {
            $activeFunc = $myFunc;
        }

        $resolvedSuperior = $activeFunc ? RelatorioAtividade::resolveSuperior($activeFunc) : null;

        return view('relatorio_atividade.create', compact(
            'activeFunc',
            'resolvedSuperior',
            'workdayStatus',
            'selectedDate',
            'allFuncionarios'
        ));
    }

    /**
     * 4. Rai Relatóriu Foun (Store)
     */
    public function store(Request $request)
    {
        $user = auth()->user();
        $dataAtividade = $request->input('data_atividade', now()->format('Y-m-d'));

        // Rule: Workday and holiday check (Monday - Friday and not holiday)
        $workdayStatus = RelatorioAtividade::checkWorkdaySubmissionAllowed($dataAtividade);
        if (!$workdayStatus['allowed'] && !($user->isAdmin() || $user->isSuperAdmin())) {
            return redirect()->back()
                ->withInput()
                ->with('error', $workdayStatus['reason']);
        }

        $validated = $request->validate([
            'funcionario_id'        => 'required|exists:funcionarios,id',
            'data_atividade'        => 'required|date',
            'hora_entrada'          => 'required|string|max:10',
            'hora_sai'              => 'required|string|max:10',
            'deskrisaun_atividade'  => 'required|string',
            'rezultadu_progresu'    => 'required|string',
            'observasaun'           => 'nullable|string',
            'anexo'                 => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx,xlsx|max:10240',
        ]);

        $funcionario = Funcionario::findOrFail($validated['funcionario_id']);

        if (!$user->isAdmin() && !$user->isSuperAdmin()) {
            $myFunc = $user->getFuncionarioRecord();
            if (!$myFunc || (int)$myFunc->id !== (int)$funcionario->id) {
                abort(403, 'Ita boot bele submete de\'it relatóriu ba ita-nia an rasik.');
            }
        }

        // Check if report already exists for this employee on this date
        $existing = RelatorioAtividade::where('funcionario_id', $funcionario->id)
            ->whereDate('data_atividade', $validated['data_atividade'])
            ->whereIn('status', [RelatorioAtividade::STATUS_PENDENTE, RelatorioAtividade::STATUS_APROVA])
            ->first();

        if ($existing) {
            return redirect()->back()
                ->withInput()
                ->with('error', "Relatóriu ba data {$validated['data_atividade']} submete ona ho status '{$existing->status}'. Labele duplika relatóriu iha loron ne'ebé hanesan.");
        }

        // Auto-resolve superior hierarchical approver
        $superiorInfo = RelatorioAtividade::resolveSuperior($funcionario);

        // Handle attachment file upload
        $anexoPath = null;
        if ($request->hasFile('anexo')) {
            $anexoPath = $request->file('anexo')->store('relatorios_atividades', 'public');
        }

        $report = RelatorioAtividade::create([
            'funcionario_id'        => $funcionario->id,
            'user_id'               => $user->id,
            'naran_kompletu'        => $funcionario->naran_kompletu,
            'numero_id'             => $funcionario->numero_id,
            'kargo'                 => $funcionario->kargo_actual ?: $funcionario->cargo,
            'diresaun_geral'        => $funcionario->diresaun_geral,
            'diresaun_nacional'     => $funcionario->diresaun_nacional,
            'departamento'          => $funcionario->departamento,
            'seccao'                => $funcionario->seccao,
            'data_atividade'        => $validated['data_atividade'],
            'hora_entrada'          => $validated['hora_entrada'],
            'hora_sai'              => $validated['hora_sai'],
            'deskrisaun_atividade'  => $validated['deskrisaun_atividade'],
            'rezultadu_progresu'    => $validated['rezultadu_progresu'],
            'observasaun'           => $validated['observasaun'] ?? null,
            'anexo'                 => $anexoPath,
            'status'                => RelatorioAtividade::STATUS_PENDENTE,
            'superior_id'           => $superiorInfo['superior_id'],
            'superior_kargo'        => $superiorInfo['superior_kargo'],
            'superior_naran'        => $superiorInfo['superior_naran'],
        ]);

        return redirect()->route('relatorio_atividade.show', $report->id)
            ->with('success', "Relatóriu Atividade Diária ba data {$report->data_atividade->format('d/m/Y')} konsege submete ho susesu! Hein aprovasaun husi {$report->superior_kargo}.");
    }

    /**
     * 5. Hatudu Detallu Relatóriu (Show)
     */
    public function show($id)
    {
        $user = auth()->user();
        $report = RelatorioAtividade::accessibleBy($user)
            ->with(['funcionario', 'user', 'superior', 'aprovadoPor'])
            ->findOrFail($id);

        $canApprove = $report->canBeApprovedBy($user);
        $canEdit = $report->canBeEditedBy($user);

        return view('relatorio_atividade.show', compact('report', 'canApprove', 'canEdit'));
    }

    /**
     * 6. Formuláriu Edita (Edit)
     */
    public function edit($id)
    {
        $user = auth()->user();
        $report = RelatorioAtividade::accessibleBy($user)->findOrFail($id);

        if (!$report->canBeEditedBy($user)) {
            return redirect()->route('relatorio_atividade.show', $report->id)
                ->with('error', "Ita boot la iha permisaun atu edita relatóriu ne'e, ka relatóriu ne'e aprova ona.");
        }

        return view('relatorio_atividade.edit', compact('report'));
    }

    /**
     * 7. Atualiza Dadus Relatóriu (Update)
     */
    public function update(Request $request, $id)
    {
        $user = auth()->user();
        $report = RelatorioAtividade::accessibleBy($user)->findOrFail($id);

        if (!$report->canBeEditedBy($user)) {
            return redirect()->route('relatorio_atividade.show', $report->id)
                ->with('error', "Ita boot la iha permisaun atu edita relatóriu ne'e.");
        }

        $validated = $request->validate([
            'hora_entrada'          => 'required|string|max:10',
            'hora_sai'              => 'required|string|max:10',
            'deskrisaun_atividade'  => 'required|string',
            'rezultadu_progresu'    => 'required|string',
            'observasaun'           => 'nullable|string',
            'anexo'                 => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx,xlsx|max:10240',
        ]);

        if ($request->hasFile('anexo')) {
            if ($report->anexo) {
                Storage::disk('public')->delete($report->anexo);
            }
            $report->anexo = $request->file('anexo')->store('relatorios_atividades', 'public');
        }

        // If status was Revisão, track history and reset to Pendente
        $history = $report->historico_revisao ?? [];
        if ($report->status === RelatorioAtividade::STATUS_REVISAO) {
            $history[] = [
                'revisado_em' => now()->toIso8601String(),
                'user'        => $user->name,
                'nota_anterior' => $report->komentariu_superior,
            ];
            $report->status = RelatorioAtividade::STATUS_PENDENTE;
            $report->historico_revisao = $history;
        }

        $report->hora_entrada         = $validated['hora_entrada'];
        $report->hora_sai             = $validated['hora_sai'];
        $report->deskrisaun_atividade = $validated['deskrisaun_atividade'];
        $report->rezultadu_progresu   = $validated['rezultadu_progresu'];
        $report->observasaun          = $validated['observasaun'] ?? null;
        $report->save();

        return redirect()->route('relatorio_atividade.show', $report->id)
            ->with('success', "Dadus relatóriu atividade diária konsege atualiza ho susesu!");
    }

    /**
     * 8. Asaun Aprova husi Superior Jerárkiku
     */
    public function aprova(Request $request, $id)
    {
        $user = auth()->user();
        $report = RelatorioAtividade::findOrFail($id);

        if (!$report->canBeApprovedBy($user)) {
            return redirect()->back()->with('error', "Ita boot la iha permisaun jerárkika atu aprova relatóriu ne'e.");
        }

        $report->status = RelatorioAtividade::STATUS_APROVA;
        $report->aprovado_por_user_id = $user->id;
        $report->aprovado_em = now();
        if ($request->filled('komentariu')) {
            $report->komentariu_superior = $request->input('komentariu');
        }
        $report->save();

        return redirect()->back()->with('success', "Relatóriu atividade ba {$report->naran_kompletu} konsege APROVA ho susesu!");
    }

    /**
     * 9. Asaun Rejeita husi Superior Jerárkiku
     */
    public function rejeita(Request $request, $id)
    {
        $user = auth()->user();
        $report = RelatorioAtividade::findOrFail($id);

        if (!$report->canBeApprovedBy($user)) {
            return redirect()->back()->with('error', "Ita boot la iha permisaun jerárkika atu rejeita relatóriu ne'e.");
        }

        $report->status = RelatorioAtividade::STATUS_REJEITA;
        $report->aprovado_por_user_id = $user->id;
        $report->aprovado_em = now();
        $report->komentariu_superior = $request->input('komentariu', 'Relatóriu rejeitadu.');
        $report->save();

        return redirect()->back()->with('warning', "Relatóriu atividade ba {$report->naran_kompletu} REJEITA ona.");
    }

    /**
     * 10. Asaun Husu Revisão husi Superior Jerárkiku
     */
    public function revisao(Request $request, $id)
    {
        $user = auth()->user();
        $report = RelatorioAtividade::findOrFail($id);

        if (!$report->canBeApprovedBy($user)) {
            return redirect()->back()->with('error', "Ita boot la iha permisaun jerárkika atu husu revisaun.");
        }

        $request->validate([
            'komentariu' => 'required|string',
        ]);

        $report->status = RelatorioAtividade::STATUS_REVISAO;
        $report->aprovado_por_user_id = $user->id;
        $report->komentariu_superior = $request->input('komentariu');
        $report->save();

        return redirect()->back()->with('info', "Relatóriu muda ona ba status REVISÃO. Funsionáriu tenke halo koreksaun tuir orientasaun.");
    }

    /**
     * 11. Hamoos Relatóriu (Destroy)
     */
    public function destroy($id)
    {
        $user = auth()->user();
        $report = RelatorioAtividade::findOrFail($id);

        if (!$report->canBeEditedBy($user) && !$user->isAdmin() && !$user->isSuperAdmin()) {
            return redirect()->back()->with('error', "Ita boot la iha permisaun atu hamoos relatóriu ne'e.");
        }

        if ($report->anexo) {
            Storage::disk('public')->delete($report->anexo);
        }

        $report->delete();

        return redirect()->route('relatorio_atividade.index')
            ->with('success', "Relatóriu atividade konsege hamoos.");
    }

    /**
     * 12. Imprime Relatóriu Úniku (Print / PDF Single)
     */
    public function printSingle($id)
    {
        $user = auth()->user();
        $report = RelatorioAtividade::accessibleBy($user)
            ->with(['funcionario', 'user', 'superior', 'aprovadoPor'])
            ->findOrFail($id);

        return view('relatorio_atividade.print_single', compact('report'));
    }

    /**
     * 13. Esporta Lista Relatóriu ba Print / PDF
     */
    public function exportPdf(Request $request)
    {
        $user = auth()->user();
        $query = RelatorioAtividade::accessibleBy($user)->with(['funcionario', 'user', 'superior', 'aprovadoPor']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('naran_kompletu', 'like', "%{$search}%")
                  ->orWhere('numero_id', 'like', "%{$search}%");
            });
        }
        if ($dataInicio = $request->input('data_inicio')) {
            $query->whereDate('data_atividade', '>=', $dataInicio);
        }
        if ($dataFim = $request->input('data_fim')) {
            $query->whereDate('data_atividade', '<=', $dataFim);
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($dg = $request->input('diresaun_geral')) {
            $query->where('diresaun_geral', $dg);
        }
        if ($dn = $request->input('diresaun_nacional')) {
            $query->where('diresaun_nacional', $dn);
        }
        if ($dep = $request->input('departamento')) {
            $query->where('departamento', $dep);
        }

        $reports = $query->orderBy('data_atividade', 'asc')->get();

        return view('relatorio_atividade.print_list', compact('reports', 'request'));
    }
}
