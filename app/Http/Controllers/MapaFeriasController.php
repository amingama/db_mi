<?php

namespace App\Http\Controllers;

use App\Models\FeriasFeriado;
use App\Models\Funcionario;
use App\Models\MapaFerias;
use App\Models\PublicHoliday;
use App\Models\SystemAuditLog;
use App\Services\MapaFeriasService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class MapaFeriasController extends Controller
{
    public function __construct(private readonly MapaFeriasService $feriasService)
    {
    }

    private function buildFilteredQuery(Request $request, $user)
    {
        $query = MapaFerias::with('funcionario')
            ->whereHas('funcionario', function ($fq) use ($user) {
                Funcionario::applyUserScope($fq, $user);
            });

        if ($request->filled('search')) {
            $s = trim((string) $request->input('search'));
            $query->whereHas('funcionario', function ($fq) use ($s) {
                $fq->where('naran_kompletu', 'like', "%{$s}%")
                   ->orWhere('numero_id', 'like', "%{$s}%");
            });
        }

        if ($request->filled('funsionariu_id')) {
            $query->where('funsionariu_id', (int) $request->input('funsionariu_id'));
        }

        if ($request->filled('diresaun_geral')) {
            $dg = trim((string) $request->input('diresaun_geral'));
            $query->whereHas('funcionario', function ($fq) use ($dg) {
                $fq->where('diresaun_geral', $dg);
            });
        }

        if ($request->filled('year')) {
            $query->whereYear('loron_hahu', (int) $request->input('year'));
        }

        if ($request->filled('month')) {
            $query->whereMonth('loron_hahu', (int) $request->input('month'));
        }

        if ($request->filled('status_saldo')) {
            $ss = $request->input('status_saldo');
            if ($ss === 'negativu') {
                $query->where('restu_loron_licenca', '<', 0);
            } elseif ($ss === 'habis') {
                $query->where('restu_loron_licenca', '<=', 0);
            } elseif ($ss === 'hampir_habis') {
                $query->where('restu_loron_licenca', '>', 0)->where('restu_loron_licenca', '<=', 5);
            } elseif ($ss === 'disponivel') {
                $query->where('restu_loron_licenca', '>', 5);
            }
        }

        $allowedSorts = ['loron_hahu', 'data_remata', 'data_hahu_servico', 'total_loron', 'restu_loron_licenca', 'id'];
        $sortBy = in_array($request->input('sort_by'), $allowedSorts, true)
            ? $request->input('sort_by')
            : 'loron_hahu';
        $sortDir = strtolower((string) $request->input('sort_dir')) === 'asc' ? 'asc' : 'desc';

        $query->orderBy($sortBy, $sortDir)->orderByDesc('id');

        return $query;
    }

    /**
     * Main Mapa Férias Workspace: 5 Statistic Cards, 3 Charts, Filters, Pagination & CRUD.
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        $scopedBase = MapaFerias::whereHas('funcionario', function ($fq) use ($user) {
            Funcionario::applyUserScope($fq, $user);
        });

        $stats = [
            'total_employees'       => Funcionario::visibleToUser($user)->count(),
            'employees_on_ferias'   => (clone $scopedBase)->distinct('funsionariu_id')->count('funsionariu_id'),
            'total_loron'           => (int) (clone $scopedBase)->sum('total_loron'),
            'total_restu_saldo'     => (int) (clone $scopedBase)->sum('restu_loron_licenca'),
            'employees_saldo_habis' => (clone $scopedBase)->where('restu_loron_licenca', '<=', 0)->distinct('funsionariu_id')->count('funsionariu_id'),
        ];

        $chartYear = $request->filled('year') ? (int) $request->input('year') : (int) now('Asia/Dili')->year;

        // Monthly chart (1..12)
        $monthlyCounts = array_fill(1, 12, 0);
        $monthlyRows = (clone $scopedBase)
            ->whereYear('loron_hahu', $chartYear)
            ->selectRaw('MONTH(loron_hahu) as m, SUM(total_loron) as days')
            ->groupBy('m')
            ->get();
        foreach ($monthlyRows as $mr) {
            $monthlyCounts[(int) $mr->m] = (int) $mr->days;
        }

        // Diresaun Jerál chart
        $diresaunRows = MapaFerias::join('funcionarios', 'mapa_ferias.funsionariu_id', '=', 'funcionarios.id')
            ->when(true, fn ($q) => Funcionario::applyUserScope($q, $user, 'funcionarios'))
            ->selectRaw('COALESCE(funcionarios.diresaun_geral, "La iha Diresaun") as dg, SUM(mapa_ferias.total_loron) as days')
            ->groupBy('dg')
            ->orderByDesc('days')
            ->get();

        // Yearly chart
        $yearlyRows = (clone $scopedBase)
            ->selectRaw('YEAR(loron_hahu) as y, SUM(total_loron) as days')
            ->groupBy('y')
            ->orderBy('y')
            ->get();

        $feriasList = $this->buildFilteredQuery($request, $user)
            ->paginate(15)
            ->withQueryString();

        $employees = Funcionario::visibleToUser($user)
            ->orderBy('naran_kompletu')
            ->get();

        $diresaunOptions = Funcionario::visibleToUser($user)
            ->whereNotNull('diresaun_geral')
            ->where('diresaun_geral', '!=', '')
            ->distinct()
            ->orderBy('diresaun_geral')
            ->pluck('diresaun_geral');

        $yearOptions = (clone $scopedBase)
            ->selectRaw('YEAR(loron_hahu) as y')
            ->distinct()
            ->orderByDesc('y')
            ->pluck('y')
            ->push((int) now('Asia/Dili')->year)
            ->unique()
            ->sortDesc()
            ->values();

        return view('ferias.index', compact(
            'feriasList',
            'employees',
            'stats',
            'monthlyCounts',
            'diresaunRows',
            'yearlyRows',
            'diresaunOptions',
            'yearOptions',
            'chartYear'
        ));
    }

    /**
     * AJAX JSON: return employee identity & automatic annual/carry-over Total Loron Licenca.
     */
    public function employeeData(Request $request, $id)
    {
        $user = auth()->user();
        $emp = Funcionario::findOrFail($id);
        if (!$user || !$user->canAccessFuncionario($emp)) {
            abort(403, 'Aksesu la autorizadu.');
        }

        $year = $request->filled('year')
            ? (int) $request->input('year')
            : ($request->filled('loron_hahu') ? Carbon::parse($request->input('loron_hahu'))->year : (int) now('Asia/Dili')->year);
        $excludeId = $request->filled('exclude_id') ? (int) $request->input('exclude_id') : null;
        $quotaInfo = $this->feriasService->resolveAvailableLicenca($emp, $year, $excludeId, $request->input('loron_hahu'));

        return response()->json(array_merge([
            'id'                    => $emp->id,
            'numero_id'             => $emp->numero_id ?: '-',
            'naran_kompletu'        => $emp->naran_kompletu,
            'diresaun_geral'        => $emp->diresaun_geral ?: '-',
            'kargo_actual'          => $emp->kargo_actual ?: ($emp->cargo ?: '-'),
            'klasifikasaun_servisu' => $emp->klasifikasaun_servisu ?: '-',
        ], $quotaInfo));
    }

    /**
     * AJAX JSON: calculate working days & automatic Total/Restu Loron Licenca on backend.
     */
    public function calculatePreview(Request $request)
    {
        $request->validate([
            'funsionariu_id'      => 'nullable|exists:funcionarios,id',
            'exclude_id'          => 'nullable|integer',
            'loron_hahu'          => 'required|date',
            'data_remata'         => 'required|date|after_or_equal:loron_hahu',
            'total_loron_licenca' => 'nullable|integer|min:0',
        ]);

        $calc = $this->feriasService->calculateWorkingDays(
            $request->input('loron_hahu'),
            $request->input('data_remata')
        );

        $quotaInfo = [
            'annual_quota'      => null,
            'available_licenca' => (int) ($request->input('total_loron_licenca') ?? 0),
            'is_carry_over'     => false,
            'can_take_leave'    => true,
            'year'              => Carbon::parse($request->input('loron_hahu'))->year,
        ];

        if ($request->filled('funsionariu_id')) {
            $emp = Funcionario::findOrFail((int) $request->input('funsionariu_id'));
            $excludeId = $request->filled('exclude_id') ? (int) $request->input('exclude_id') : null;
            $quotaInfo = $this->feriasService->resolveAvailableLicenca(
                $emp,
                $quotaInfo['year'],
                $excludeId,
                $request->input('loron_hahu')
            );
        }

        $licenca = $quotaInfo['available_licenca'];
        $restu = $this->feriasService->calculateRestu($calc['total_loron'], $licenca);

        return response()->json(array_merge($calc, $quotaInfo, [
            'total_loron_licenca' => $licenca,
            'restu_loron_licenca' => $restu,
            'is_negative'         => $restu < 0,
        ]));
    }

    /**
     * Store a new annual leave entry (always enforces automatic 20/10 quota & same-year carry-over in backend).
     */
    public function store(Request $request)
    {
        $user = auth()->user();
        if (!$user || !$user->isAdmin()) {
            abort(403, 'Aksesu la autorizadu.');
        }

        $validated = $request->validate([
            'funsionariu_id'      => 'required|exists:funcionarios,id',
            'loron_hahu'          => 'required|date',
            'data_remata'         => 'required|date|after_or_equal:loron_hahu',
            'data_hahu_servico'   => 'nullable|date|after_or_equal:data_remata',
            'observasaun'         => 'nullable|string|max:2000',
        ], [
            'data_remata.after_or_equal'       => 'Data Remata labele sedu liu fali Loron Hahu.',
            'data_hahu_servico.after_or_equal' => 'Data Hahu Servico labele sedu liu fali Data Remata.',
        ]);

        $emp = Funcionario::findOrFail($validated['funsionariu_id']);
        if (!$user->canAccessFuncionario($emp)) {
            abort(403, 'Funsionáriu ne\'e la pertense ba ita-nia Diresaun.');
        }

        $year = Carbon::parse($validated['loron_hahu'])->year;
        $quotaInfo = $this->feriasService->resolveAvailableLicenca($emp, $year, null, $validated['loron_hahu']);

        if (!$quotaInfo['can_take_leave']) {
            return back()->withErrors([
                'loron_hahu' => "Funsionáriu {$emp->naran_kompletu} nia saldo férias ba tinan {$year} hotu ona (0). Labele foti férias tan iha tinan {$year}.",
            ])->withInput();
        }

        $calc = $this->feriasService->calculateWorkingDays($validated['loron_hahu'], $validated['data_remata']);
        $totalLoron = $calc['total_loron'];
        $totalLicenca = (int) $quotaInfo['available_licenca'];
        $restuLicenca = $this->feriasService->calculateRestu($totalLoron, $totalLicenca);

        if ($restuLicenca < 0) {
            return back()->withErrors([
                'data_remata' => "Dadus labele grava tanba Restu Loron Licenca negativu ({$restuLicenca} loron). Total Loron ({$totalLoron}) liu fali saldo férias ({$totalLicenca} loron).",
            ])->withInput();
        }

        $usedOtherDays = $this->feriasService->getUsedWorkingDaysInYear($emp->id, $year);
        if ($usedOtherDays <= $quotaInfo['annual_quota'] && ($usedOtherDays + $totalLoron) > $quotaInfo['annual_quota']) {
            return back()->withErrors([
                'data_remata' => "Dadus labele grava tanba total loron férias iha tinan {$year} (" . ($usedOtherDays + $totalLoron) . " loron) liu fali kouta ({$quotaInfo['annual_quota']} loron) hodi halo Restu Loron Licenca sai negativu.",
            ])->withInput();
        }

        $ferias = MapaFerias::create([
            'funsionariu_id'      => $emp->id,
            'loron_hahu'          => $validated['loron_hahu'],
            'data_remata'         => $validated['data_remata'],
            'total_loron'         => $totalLoron,
            'data_hahu_servico'   => $validated['data_hahu_servico'] ?? $calc['suggested_return_date'],
            'total_loron_licenca' => $totalLicenca,
            'restu_loron_licenca' => $restuLicenca,
            'observasaun'         => $validated['observasaun'] ?? null,
            'created_by'          => $user->name ?? 'admin',
            'updated_by'          => $user->name ?? 'admin',
        ]);

        $this->feriasService->recalculateEmployeeYear($emp->id, $year);
        $ferias->refresh();

        SystemAuditLog::record('Rejistu Mapa Férias', 'mapa_ferias', null, [
            'mapa_ferias_id' => $ferias->id,
            'funsionariu_id' => $emp->id,
            'total_loron'    => $ferias->total_loron,
            'licenca'        => $ferias->total_loron_licenca,
            'restu'          => $ferias->restu_loron_licenca,
        ]);

        return redirect()->route('ferias.index')
            ->with('success', "Dadus férias ba {$emp->naran_kompletu} gravadu ho susessu (Total Loron: {$ferias->total_loron}, Licenca: {$ferias->total_loron_licenca}, Restu: {$ferias->restu_loron_licenca}).");
    }

    /**
     * Update existing leave record and recalculate sequential year chain on backend.
     */
    public function update(Request $request, $id)
    {
        $user = auth()->user();
        if (!$user || !$user->isAdmin()) {
            abort(403, 'Aksesu la autorizadu.');
        }

        $ferias = MapaFerias::with('funcionario')->findOrFail($id);
        $emp = $ferias->funcionario;
        if (!$emp || !$user->canAccessFuncionario($emp)) {
            abort(403, 'Aksesu la autorizadu.');
        }

        $validated = $request->validate([
            'loron_hahu'        => 'required|date',
            'data_remata'       => 'required|date|after_or_equal:loron_hahu',
            'data_hahu_servico' => 'nullable|date|after_or_equal:data_remata',
            'observasaun'       => 'nullable|string|max:2000',
        ], [
            'data_remata.after_or_equal'       => 'Data Remata labele sedu liu fali Loron Hahu.',
            'data_hahu_servico.after_or_equal' => 'Data Hahu Servico labele sedu liu fali Data Remata.',
        ]);

        $oldYear = $ferias->loron_hahu?->year;
        $newYear = Carbon::parse($validated['loron_hahu'])->year;
        $quotaInfo = $this->feriasService->resolveAvailableLicenca($emp, $newYear, $ferias->id, $validated['loron_hahu']);

        if (!$quotaInfo['can_take_leave']) {
            return back()->withErrors([
                'loron_hahu' => "Funsionáriu {$emp->naran_kompletu} nia saldo férias ba tinan {$newYear} hotu ona (0). Labele foti férias tan iha tinan {$newYear}.",
            ])->withInput();
        }

        $calc = $this->feriasService->calculateWorkingDays($validated['loron_hahu'], $validated['data_remata']);
        $totalLoron = $calc['total_loron'];
        $totalLicenca = (int) $quotaInfo['available_licenca'];
        $restuLicenca = $this->feriasService->calculateRestu($totalLoron, $totalLicenca);

        if ($restuLicenca < 0) {
            return back()->withErrors([
                'data_remata' => "Dadus labele atualiza tanba Restu Loron Licenca negativu ({$restuLicenca} loron). Total Loron ({$totalLoron}) liu fali saldo férias ({$totalLicenca} loron).",
            ])->withInput();
        }

        $usedOtherDays = $this->feriasService->getUsedWorkingDaysInYear($emp->id, $newYear, $ferias->id);
        if ($usedOtherDays <= $quotaInfo['annual_quota'] && ($usedOtherDays + $totalLoron) > $quotaInfo['annual_quota']) {
            return back()->withErrors([
                'data_remata' => "Dadus labele atualiza tanba total loron férias iha tinan {$newYear} (" . ($usedOtherDays + $totalLoron) . " loron) liu fali kouta ({$quotaInfo['annual_quota']} loron) hodi halo Restu Loron Licenca sai negativu.",
            ])->withInput();
        }

        $old = $ferias->only(['loron_hahu', 'data_remata', 'total_loron', 'total_loron_licenca', 'restu_loron_licenca']);

        $ferias->update([
            'loron_hahu'          => $validated['loron_hahu'],
            'data_remata'         => $validated['data_remata'],
            'total_loron'         => $totalLoron,
            'data_hahu_servico'   => $validated['data_hahu_servico'] ?? null,
            'total_loron_licenca' => $totalLicenca,
            'restu_loron_licenca' => $restuLicenca,
            'observasaun'         => $validated['observasaun'] ?? null,
            'updated_by'          => $user->name ?? 'admin',
        ]);

        $this->feriasService->recalculateEmployeeYear($emp->id, $newYear);
        if ($oldYear && $oldYear !== $newYear) {
            $this->feriasService->recalculateEmployeeYear($emp->id, $oldYear);
        }
        $ferias->refresh();

        SystemAuditLog::record('Atualiza Mapa Férias', 'mapa_ferias', $old, [
            'mapa_ferias_id' => $ferias->id,
            'total_loron'    => $ferias->total_loron,
            'licenca'        => $ferias->total_loron_licenca,
            'restu'          => $ferias->restu_loron_licenca,
        ]);

        return redirect()->route('ferias.index')
            ->with('success', "Dadus férias atualizadu ho susessu (Total Loron: {$ferias->total_loron}, Licenca: {$ferias->total_loron_licenca}, Restu: {$ferias->restu_loron_licenca}).");
    }

    /**
     * Delete leave entry (Superadmin only) and re-sync same-year carry-over chain.
     */
    public function destroy($id)
    {
        $user = auth()->user();
        if (!$user || !$user->isSuperAdmin()) {
            abort(403, 'Super Admin de\'it mak bele hamoos dadus férias.');
        }

        $ferias = MapaFerias::with('funcionario')->findOrFail($id);
        if ($ferias->funcionario && !$user->canAccessFuncionario($ferias->funcionario)) {
            abort(403, 'Aksesu la autorizadu.');
        }

        $empId = (int) $ferias->funsionariu_id;
        $year  = $ferias->loron_hahu?->year;
        $old = $ferias->toArray();
        $ferias->delete();

        if ($year) {
            $this->feriasService->recalculateEmployeeYear($empId, $year);
        }

        SystemAuditLog::record('Hamos Mapa Férias', 'mapa_ferias', $old, null);

        return redirect()->route('ferias.index')
            ->with('success', 'Rejistu férias hamoos tiha ona husi sistema.');
    }

    /**
     * Detailed leave view with calculation breakdown.
     */
    public function show($id)
    {
        $user = auth()->user();
        $ferias = MapaFerias::with('funcionario')->findOrFail($id);
        if ($ferias->funcionario && !$user->canAccessFuncionario($ferias->funcionario)) {
            abort(403, 'Aksesu la autorizadu.');
        }

        $breakdown = $this->feriasService->calculateWorkingDays(
            $ferias->loron_hahu->format('Y-m-d'),
            $ferias->data_remata->format('Y-m-d')
        );

        return view('ferias.show', compact('ferias', 'breakdown'));
    }

    /**
     * Print single leave record (A4 Portrait).
     */
    public function printSingle($id)
    {
        $user = auth()->user();
        $ferias = MapaFerias::with('funcionario')->findOrFail($id);
        if ($ferias->funcionario && !$user->canAccessFuncionario($ferias->funcionario)) {
            abort(403, 'Aksesu la autorizadu.');
        }

        $records = collect([$ferias]);
        $title = 'MAPA FÉRIAS FUNSIONÁRIU';
        $employee = $ferias->funcionario;
        $autoPrint = true;

        return view('ferias.print_report', compact('records', 'title', 'employee', 'autoPrint'));
    }

    /**
     * Download single leave record PDF (A4 Portrait + RDTL/MI logos).
     */
    public function downloadSinglePdf($id)
    {
        $user = auth()->user();
        $ferias = MapaFerias::with('funcionario')->findOrFail($id);
        if ($ferias->funcionario && !$user->canAccessFuncionario($ferias->funcionario)) {
            abort(403, 'Aksesu la autorizadu.');
        }

        $pdf = $this->feriasService->generatePortraitPdf(
            collect([$ferias]),
            'MAPA FÉRIAS',
            [],
            $ferias->funcionario
        );

        $code = preg_replace('/[^A-Za-z0-9_-]/', '_', (string) ($ferias->funcionario?->numero_id ?? $ferias->id));
        SystemAuditLog::record('Download PDF Mapa Férias', 'mapa_ferias', null, ['mapa_ferias_id' => $ferias->id]);

        return response($pdf, 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="Mapa_Ferias_' . $code . '.pdf"',
            'Content-Length'      => strlen($pdf),
        ]);
    }

    /**
     * Submenu 2: Relatoriu Férias.
     */
    public function relatoriu(Request $request)
    {
        $user = auth()->user();
        $records = $this->buildFilteredQuery($request, $user)->get();

        $employees = Funcionario::visibleToUser($user)->orderBy('naran_kompletu')->get();
        $diresaunOptions = Funcionario::visibleToUser($user)
            ->whereNotNull('diresaun_geral')
            ->where('diresaun_geral', '!=', '')
            ->distinct()
            ->orderBy('diresaun_geral')
            ->pluck('diresaun_geral');

        $yearOptions = MapaFerias::selectRaw('YEAR(loron_hahu) as y')
            ->distinct()
            ->orderByDesc('y')
            ->pluck('y')
            ->push((int) now('Asia/Dili')->year)
            ->unique()
            ->sortDesc()
            ->values();

        $totals = [
            'count'   => $records->count(),
            'loron'   => (int) $records->sum('total_loron'),
            'licenca' => (int) $records->sum('total_loron_licenca'),
            'restu'   => (int) $records->sum('restu_loron_licenca'),
        ];

        return view('ferias.relatoriu', compact('records', 'employees', 'diresaunOptions', 'yearOptions', 'totals'));
    }

    /**
     * Print filtered report (A4 Portrait).
     */
    public function reportPrint(Request $request)
    {
        $user = auth()->user();
        $records = $this->buildFilteredQuery($request, $user)->get();
        $employee = $request->filled('funsionariu_id') ? Funcionario::find((int) $request->input('funsionariu_id')) : null;
        $title = 'MAPA FÉRIAS';
        $autoPrint = true;

        SystemAuditLog::record('Print Relatóriu Férias', 'mapa_ferias', null, ['count' => $records->count()]);

        return view('ferias.print_report', compact('records', 'title', 'employee', 'autoPrint'));
    }

    /**
     * Download filtered report PDF (A4 Portrait + RDTL/MI logos).
     */
    public function reportPdf(Request $request)
    {
        $user = auth()->user();
        $records = $this->buildFilteredQuery($request, $user)->get();
        $employee = $request->filled('funsionariu_id') ? Funcionario::find((int) $request->input('funsionariu_id')) : null;

        $meta = [];
        if ($request->filled('diresaun_geral')) {
            $meta[] = 'Diresaun Jerál / Gabinete: ' . $request->input('diresaun_geral');
        }
        if ($request->filled('year') || $request->filled('month')) {
            $meta[] = 'Periudu: ' . ($request->input('month') ?: 'Hotu') . ' / ' . ($request->input('year') ?: 'Hotu');
        }

        $pdf = $this->feriasService->generatePortraitPdf($records, 'MAPA FÉRIAS', $meta, $employee);
        SystemAuditLog::record('Download PDF Relatóriu Férias', 'exports', null, ['count' => $records->count()]);

        return response($pdf, 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="Mapa_Ferias_Relatoriu_' . date('Ymd_His') . '.pdf"',
            'Content-Length'      => strlen($pdf),
        ]);
    }

    /**
     * Export filtered Mapa Férias as Excel CSV UTF-8 BOM.
     */
    public function exportExcel(Request $request)
    {
        $user = auth()->user();
        $records = $this->buildFilteredQuery($request, $user)->get();

        SystemAuditLog::record('Esporta Excel Mapa Férias', 'exports', null, ['count' => $records->count()]);

        $filename = 'Mapa_Ferias_' . date('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($records) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['#', 'ID Funsionáriu', 'Naran Kompletu', 'Diresaun Jerál', 'Kargo Actual', 'Loron Hahu', 'Data Remata', 'Total Loron', 'Data Hahu Servico', 'Total Loron Licenca', 'Restu Loron Licenca', 'Status']);
            foreach ($records as $idx => $rec) {
                $emp = $rec->funcionario;
                fputcsv($out, [
                    $idx + 1,
                    $emp?->numero_id ?? '-',
                    $emp?->naran_kompletu ?? '-',
                    $emp?->diresaun_geral ?? '-',
                    $emp?->kargo_actual ?: ($emp?->cargo ?: '-'),
                    $rec->loron_hahu ? $rec->loron_hahu->format('d/m/Y') : '-',
                    $rec->data_remata ? $rec->data_remata->format('d/m/Y') : '-',
                    $rec->total_loron,
                    $rec->data_hahu_servico ? $rec->data_hahu_servico->format('d/m/Y') : '-',
                    (int) $rec->total_loron_licenca,
                    (int) $rec->restu_loron_licenca,
                    $rec->balance_status,
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Submenu 3: Kalendáriu Férias (monthly schedule & national holidays grid).
     */
    public function kalendariu(Request $request)
    {
        $user = auth()->user();
        $year  = (int) ($request->input('year') ?: now('Asia/Dili')->year);
        $month = (int) ($request->input('month') ?: now('Asia/Dili')->month);
        $month = max(1, min(12, $month));

        $firstDay = Carbon::create($year, $month, 1, 0, 0, 0, 'Asia/Dili');
        $lastDay  = $firstDay->copy()->endOfMonth();

        $leaves = MapaFerias::with('funcionario')
            ->whereHas('funcionario', fn ($fq) => Funcionario::applyUserScope($fq, $user))
            ->whereDate('loron_hahu', '<=', $lastDay->format('Y-m-d'))
            ->whereDate('data_remata', '>=', $firstDay->format('Y-m-d'))
            ->orderBy('loron_hahu')
            ->get();

        $holidays = PublicHoliday::where('is_active', true)
            ->whereBetween('holiday_date', [
                $firstDay->format('Y-m-d'),
                $lastDay->format('Y-m-d'),
            ])
            ->get()
            ->keyBy(fn ($h) => $h->holiday_date->format('Y-m-d'));

        return view('ferias.kalendariu', compact('year', 'month', 'firstDay', 'lastDay', 'leaves', 'holidays'));
    }

    /**
     * National Holidays Settings Page (ferias_feriados).
     */
    public function feriadosIndex(Request $request)
    {
        return redirect()->route('attendance.holidays.index');
    }

    public function feriadosStore(Request $request)
    {
        if (!auth()->user()?->isAdmin()) {
            abort(403, 'Aksesu la autorizadu.');
        }

        $validated = $request->validate([
            'naran_feriado' => 'required|string|max:200',
            'data_feriado'  => 'required|date',
            'tipo_feriado'  => 'required|string|max:80',
            'deskrisaun'    => 'nullable|string|max:1000',
        ]);

        $feriado = FeriasFeriado::create($validated);
        $recalc = $this->feriasService->recalculateAll();

        SystemAuditLog::record('Aumenta Feriadu Férias', 'ferias_feriados', null, ['id' => $feriado->id, 'recalculated' => $recalc]);

        return redirect()->route('ferias.feriados.index')
            ->with('success', "Feriadu '{$feriado->naran_feriado}' aumenta ho susessu (Rejistu férias {$recalc} atualizadu automátiku).");
    }

    public function feriadosUpdate(Request $request, $id)
    {
        if (!auth()->user()?->isAdmin()) {
            abort(403, 'Aksesu la autorizadu.');
        }

        $feriado = FeriasFeriado::findOrFail($id);
        $validated = $request->validate([
            'naran_feriado' => 'required|string|max:200',
            'data_feriado'  => 'required|date',
            'tipo_feriado'  => 'required|string|max:80',
            'deskrisaun'    => 'nullable|string|max:1000',
        ]);

        $feriado->update($validated);
        $recalc = $this->feriasService->recalculateAll();

        SystemAuditLog::record('Atualiza Feriadu Férias', 'ferias_feriados', null, ['id' => $feriado->id, 'recalculated' => $recalc]);

        return redirect()->route('ferias.feriados.index')
            ->with('success', "Feriadu atualizadu ho susessu (Rejistu férias {$recalc} atualizadu automátiku).");
    }

    public function feriadosDestroy($id)
    {
        if (!auth()->user()?->isSuperAdmin()) {
            abort(403, 'Super Admin de\'it mak bele hamoos feriadu.');
        }

        $feriado = FeriasFeriado::findOrFail($id);
        $old = $feriado->toArray();
        $feriado->delete();
        $recalc = $this->feriasService->recalculateAll();

        SystemAuditLog::record('Hamos Feriadu Férias', 'ferias_feriados', $old, ['recalculated' => $recalc]);

        return redirect()->route('ferias.feriados.index')
            ->with('success', "Feriadu hamoos ona (Rejistu férias {$recalc} atualizadu automátiku).");
    }
}
