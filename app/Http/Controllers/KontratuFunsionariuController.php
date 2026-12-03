<?php

namespace App\Http\Controllers;

use App\Models\Funcionario;
use App\Models\KontratuFunsionariu;
use App\Models\KontratuFunsionariuHistoria;
use App\Models\SystemAuditLog;
use App\Services\KontratuPdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KontratuFunsionariuController extends Controller
{
    /**
     * Build scoped, filtered KontratuFunsionariu query matching all search/filter controls.
     */
    private function buildFilteredQuery(Request $request, $user)
    {
        $query = KontratuFunsionariu::with(['funcionario', 'historias'])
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

        if ($request->filled('klasifikasaun_servisu')) {
            $ks = trim((string) $request->input('klasifikasaun_servisu'));
            $query->where('klasifikasaun_servisu', $ks);
        }

        if ($request->filled('diresaun_geral')) {
            $dg = trim((string) $request->input('diresaun_geral'));
            $query->whereHas('funcionario', function ($fq) use ($dg) {
                $fq->where('diresaun_geral', $dg);
            });
        }

        if ($request->filled('status_kontratu')) {
            $st = trim((string) $request->input('status_kontratu'));
            $query->where('status_kontratu', $st);
        }

        if ($request->filled('data_komesa_servisu')) {
            $query->whereDate('data_komesa_servisu', '>=', $request->input('data_komesa_servisu'));
        }

        if ($request->filled('data_remata_servisu')) {
            $query->whereDate('data_remata_servisu', '<=', $request->input('data_remata_servisu'));
        }

        if ($request->filled('razao_renova_kontratu')) {
            $query->where('razao_renova_kontratu', $request->input('razao_renova_kontratu'));
        }

        return $query;
    }

    /**
     * Dashboard statistics, charts, filtered contracts list & CRUD modals.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        KontratuFunsionariu::syncAllStatuses();

        $baseQuery = KontratuFunsionariu::whereHas('funcionario', function ($fq) use ($user) {
            Funcionario::applyUserScope($fq, $user);
        });

        $stats = [
            'total'      => (clone $baseQuery)->count(),
            'ativu'      => (clone $baseQuery)->where('status_kontratu', 'Ativu')->count(),
            'remata'     => (clone $baseQuery)->where('status_kontratu', 'Remata')->count(),
            'atu_remata' => (clone $baseQuery)->where('status_kontratu', 'Atu Remata')->count(),
            'foun'       => (clone $baseQuery)->where('razao_renova_kontratu', 'Foun')->count(),
            'renova'     => (clone $baseQuery)->where('razao_renova_kontratu', 'Renova')->count(),
            'pendente'   => (clone $baseQuery)->where('status_kontratu', 'Pendente')->count(),
            'lakon'      => (clone $baseQuery)->where('razao_renova_kontratu', 'Lakon')->count(),
        ];

        $kontratus = $this->buildFilteredQuery($request, $user)
            ->orderByDesc('id')
            ->get();

        $employees = Funcionario::visibleToUser($user)
            ->orderBy('naran_kompletu')
            ->get();

        $klasifikasaunOptions = Funcionario::visibleToUser($user)
            ->whereNotNull('klasifikasaun_servisu')
            ->where('klasifikasaun_servisu', '!=', '')
            ->distinct()
            ->orderBy('klasifikasaun_servisu')
            ->pluck('klasifikasaun_servisu')
            ->merge([
                'Ajente Administrasaun Públika',
                'Bens de Servisu',
                'Termu Sértu',
                'Assesor Internasional',
                'Assessor Nasional',
            ])
            ->unique()
            ->values();

        $diresaunOptions = Funcionario::visibleToUser($user)
            ->whereNotNull('diresaun_geral')
            ->where('diresaun_geral', '!=', '')
            ->distinct()
            ->orderBy('diresaun_geral')
            ->pluck('diresaun_geral');

        return view('kontratu.index', compact(
            'kontratus',
            'employees',
            'stats',
            'klasifikasaunOptions',
            'diresaunOptions'
        ));
    }

    /**
     * JSON endpoint returning auto-mapped employee profile & template detection.
     */
    public function employeeData($id)
    {
        $user = auth()->user();
        $emp = Funcionario::findOrFail($id);
        if (!$user || !$user->canAccessFuncionario($emp)) {
            abort(403, 'Aksesu la autorizadu.');
        }

        $templateType = KontratuFunsionariu::resolveTemplateType($emp->klasifikasaun_servisu);
        $fallbackAddr = trim(implode(', ', array_filter([
            $emp->aldeia_hela,
            $emp->suco_hela,
            $emp->posto_hela,
            $emp->municipio_hela,
        ])));

        return response()->json([
            'id'                       => $emp->id,
            'numero_id'                => $emp->numero_id,
            'naran_kompletu'           => $emp->naran_kompletu,
            'fatin_moris'              => $emp->fatin_moris ?: ($emp->municipio_moris ?: '-'),
            'data_moris'               => $emp->data_moris ? $emp->data_moris->format('d/m/Y') : '-',
            'hela_fatin'               => $emp->hela_fatin ?: ($fallbackAddr ?: '-'),
            'diresaun_geral'           => $emp->diresaun_geral ?: '-',
            'kargo_actual'             => $emp->kargo_actual ?: ($emp->cargo ?: '-'),
            'klasifikasaun_servisu'    => $emp->klasifikasaun_servisu ?: '',
            'supervisaun'              => $emp->supervisaun ?: '',
            'total_vencimentu_por_mes' => number_format((float) ($emp->total_vencimento ?? 0), 2, '.', ''),
            'data_komesa_servisu'      => $emp->data_comesa_servisu ? $emp->data_comesa_servisu->format('Y-m-d') : '',
            'data_remata_servisu'      => $emp->data_remata_servisu ? $emp->data_remata_servisu->format('Y-m-d') : '',
            'data_emmisaun'            => $emp->data_emmisaun ? $emp->data_emmisaun->format('Y-m-d') : '',
            'data_valido'              => $emp->data_valido ? $emp->data_valido->format('Y-m-d') : '',
            'template_type'            => $templateType,
            'template_label'           => $templateType === KontratuFunsionariu::TEMPLATE_AJENTE
                ? 'KONTRATU BA SERBISU (Ajente Administrasaun Públiku - 2 Páginas)'
                : 'ACORDO KONA-BA SERBISU PERIODO BADAK OU TEMPORÁRIO (Termu Certu)',
        ]);
    }

    /**
     * Store a new contract, generate initial history row, and sync dates back to funcionarios.
     */
    public function store(Request $request)
    {
        $user = auth()->user();
        if (!$user || !$user->isAdmin()) {
            abort(403, 'Aksesu la autorizadu.');
        }

        $validated = $request->validate([
            'funsionariu_id'        => 'required|exists:funcionarios,id',
            'klasifikasaun_servisu' => 'nullable|string|max:150',
            'data_emmisaun'         => 'nullable|date',
            'data_valido'           => 'nullable|date',
            'data_komesa_servisu'   => 'nullable|date',
            'data_remata_servisu'   => 'nullable|date|after_or_equal:data_komesa_servisu',
            'data_renova'           => 'nullable|date',
            'razao_renova_kontratu' => 'required|in:Foun,Renova,Lakon',
            'assina_ona'            => 'nullable|in:Sim,Lae',
            'supervisaun'           => 'nullable|string|max:255',
            'observasaun'           => 'nullable|string|max:2000',
        ]);

        $emp = Funcionario::findOrFail($validated['funsionariu_id']);
        if (!$user->canAccessFuncionario($emp)) {
            abort(403, 'Funsionáriu ne\'e la pertense ba ita-nia Diresaun.');
        }

        $klas = !empty($validated['klasifikasaun_servisu'])
            ? $validated['klasifikasaun_servisu']
            : ($emp->klasifikasaun_servisu ?? 'Bens de Servisu');

        $templateType = KontratuFunsionariu::resolveTemplateType($klas);
        $status       = KontratuFunsionariu::computeStatus($validated['data_komesa_servisu'] ?? null, $validated['data_remata_servisu'] ?? null);
        $salary       = (float) ($emp->total_vencimento ?? 0);

        $kontratu = DB::transaction(function () use ($validated, $emp, $klas, $templateType, $status, $salary, $user) {
            $k = KontratuFunsionariu::create([
                'funsionariu_id'           => $emp->id,
                'klasifikasaun_servisu'    => $klas,
                'template_type'            => $templateType,
                'data_emmisaun'            => $validated['data_emmisaun'] ?? null,
                'data_valido'              => $validated['data_valido'] ?? null,
                'data_komesa_servisu'      => $validated['data_komesa_servisu'] ?? null,
                'data_remata_servisu'      => $validated['data_remata_servisu'] ?? null,
                'data_renova'              => $validated['data_renova'] ?? null,
                'razao_renova_kontratu'    => $validated['razao_renova_kontratu'],
                'assina_ona'               => $validated['assina_ona'] ?? 'Lae',
                'supervisaun'              => $validated['supervisaun'] ?? $emp->supervisaun,
                'total_vencimentu_por_mes' => $salary,
                'status_kontratu'          => $status,
                'observasaun'              => $validated['observasaun'] ?? null,
                'criador'                  => $user->name ?? 'admin',
                'altera_husi'              => $user->name ?? 'admin',
            ]);

            KontratuFunsionariuHistoria::create([
                'kontratu_funsionariu_id' => $k->id,
                'data_renova'             => $validated['data_renova'] ?? null,
                'data_komesa_servisu'     => $validated['data_komesa_servisu'] ?? null,
                'data_remata_servisu'     => $validated['data_remata_servisu'] ?? null,
                'razao_renova_kontratu'   => $validated['razao_renova_kontratu'],
                'data_emmisaun'           => $validated['data_emmisaun'] ?? null,
                'data_valido'             => $validated['data_valido'] ?? null,
                'observasaun'             => $validated['observasaun'] ?? 'Rejistu kontratu inisiál',
                'criador'                 => $user->name ?? 'admin',
            ]);

            return $k;
        });

        $kontratu->syncToFuncionario();

        SystemAuditLog::record('Kria Kontratu Funsionáriu', 'kontratu', null, [
            'kontratu_id'    => $kontratu->id,
            'funsionariu_id' => $emp->id,
            'template_type'  => $templateType,
            'status'         => $status,
        ]);

        return redirect()->route('kontratu.index')
            ->with('success', 'Kontratu foun ba ' . $emp->naran_kompletu . ' kria ho susessu no sinkroniza ho dadus funsionáriu!');
    }

    /**
     * Update an existing contract (without mutating past immutable history rows).
     */
    public function update(Request $request, $id)
    {
        $user = auth()->user();
        if (!$user || !$user->isAdmin()) {
            abort(403, 'Aksesu la autorizadu.');
        }

        $kontratu = KontratuFunsionariu::with('funcionario')->findOrFail($id);
        $emp = $kontratu->funcionario;
        if ($emp && !$user->canAccessFuncionario($emp)) {
            abort(403, 'Aksesu la autorizadu.');
        }

        $validated = $request->validate([
            'klasifikasaun_servisu' => 'nullable|string|max:150',
            'data_emmisaun'         => 'nullable|date',
            'data_valido'           => 'nullable|date',
            'data_komesa_servisu'   => 'nullable|date',
            'data_remata_servisu'   => 'nullable|date|after_or_equal:data_komesa_servisu',
            'data_renova'           => 'nullable|date',
            'razao_renova_kontratu' => 'required|in:Foun,Renova,Lakon',
            'assina_ona'            => 'nullable|in:Sim,Lae',
            'supervisaun'           => 'nullable|string|max:255',
            'observasaun'           => 'nullable|string|max:2000',
        ]);

        $klas = !empty($validated['klasifikasaun_servisu'])
            ? $validated['klasifikasaun_servisu']
            : ($kontratu->klasifikasaun_servisu ?: $emp?->klasifikasaun_servisu);

        $templateType = KontratuFunsionariu::resolveTemplateType($klas);
        $status       = KontratuFunsionariu::computeStatus($validated['data_komesa_servisu'] ?? null, $validated['data_remata_servisu'] ?? null);
        $salary       = $emp ? (float) ($emp->total_vencimento ?? $kontratu->total_vencimentu_por_mes) : (float) $kontratu->total_vencimentu_por_mes;

        $oldValues = $kontratu->only(['klasifikasaun_servisu', 'data_emmisaun', 'data_valido', 'data_komesa_servisu', 'data_remata_servisu', 'razao_renova_kontratu', 'assina_ona', 'status_kontratu']);

        $kontratu->update([
            'klasifikasaun_servisu'    => $klas,
            'template_type'            => $templateType,
            'data_emmisaun'            => $validated['data_emmisaun'] ?? null,
            'data_valido'              => $validated['data_valido'] ?? null,
            'data_komesa_servisu'      => $validated['data_komesa_servisu'] ?? null,
            'data_remata_servisu'      => $validated['data_remata_servisu'] ?? null,
            'data_renova'              => $validated['data_renova'] ?? null,
            'razao_renova_kontratu'    => $validated['razao_renova_kontratu'],
            'assina_ona'               => $validated['assina_ona'] ?? $kontratu->assina_ona ?? 'Lae',
            'supervisaun'              => $validated['supervisaun'] ?? $kontratu->supervisaun,
            'total_vencimentu_por_mes' => $salary,
            'status_kontratu'          => $status,
            'observasaun'              => $validated['observasaun'] ?? null,
            'altera_husi'              => $user->name ?? 'admin',
        ]);

        $kontratu->syncToFuncionario();

        SystemAuditLog::record('Atualiza Kontratu Funsionáriu', 'kontratu', $oldValues, [
            'kontratu_id' => $kontratu->id,
            'status'      => $status,
        ]);

        return redirect()->route('kontratu.index')
            ->with('success', 'Kontratu atualizadu ho susessu no sinkroniza ho dadus funsionáriu!');
    }

    /**
     * Renew a contract: appends an immutable renewal history entry WITHOUT deleting the contract.
     */
    public function renova(Request $request, $id)
    {
        $user = auth()->user();
        if (!$user || !$user->isAdmin()) {
            abort(403, 'Aksesu la autorizadu.');
        }

        $kontratu = KontratuFunsionariu::with('funcionario')->findOrFail($id);
        $emp = $kontratu->funcionario;
        if ($emp && !$user->canAccessFuncionario($emp)) {
            abort(403, 'Aksesu la autorizadu.');
        }

        $validated = $request->validate([
            'data_renova'           => 'required|date',
            'data_komesa_servisu'   => 'required|date',
            'data_remata_servisu'   => 'required|date|after_or_equal:data_komesa_servisu',
            'razao_renova_kontratu' => 'required|in:Foun,Renova,Lakon',
            'data_emmisaun'         => 'nullable|date',
            'data_valido'           => 'nullable|date',
            'observasaun'           => 'nullable|string|max:2000',
        ]);

        $newStatus = KontratuFunsionariu::computeStatus($validated['data_komesa_servisu'], $validated['data_remata_servisu']);

        DB::transaction(function () use ($kontratu, $validated, $newStatus, $user) {
            KontratuFunsionariuHistoria::create([
                'kontratu_funsionariu_id' => $kontratu->id,
                'data_renova'             => $validated['data_renova'],
                'data_komesa_servisu'     => $validated['data_komesa_servisu'],
                'data_remata_servisu'     => $validated['data_remata_servisu'],
                'razao_renova_kontratu'   => $validated['razao_renova_kontratu'],
                'data_emmisaun'           => $validated['data_emmisaun'] ?? null,
                'data_valido'             => $validated['data_valido'] ?? null,
                'observasaun'             => $validated['observasaun'] ?? 'Renovasaun kontratu',
                'criador'                 => $user->name ?? 'admin',
            ]);

            $kontratu->update([
                'data_renova'           => $validated['data_renova'],
                'data_komesa_servisu'   => $validated['data_komesa_servisu'],
                'data_remata_servisu'   => $validated['data_remata_servisu'],
                'razao_renova_kontratu' => $validated['razao_renova_kontratu'],
                'data_emmisaun'         => $validated['data_emmisaun'] ?? $kontratu->data_emmisaun,
                'data_valido'           => $validated['data_valido'] ?? $kontratu->data_valido,
                'status_kontratu'       => $newStatus,
                'altera_husi'           => $user->name ?? 'admin',
            ]);
        });

        $kontratu->refresh()->syncToFuncionario();

        SystemAuditLog::record('Renova Kontratu Funsionáriu', 'kontratu', null, [
            'kontratu_id'   => $kontratu->id,
            'data_renova'   => $validated['data_renova'],
            'razao_renova'  => $validated['razao_renova_kontratu'],
            'new_status'    => $newStatus,
        ]);

        return redirect()->route('kontratu.show', $kontratu->id)
            ->with('success', 'Renovasaun kontratu gravadu iha istóriku ho susessu no sinkronizadu ho dadus funsionáriu!');
    }

    /**
     * Delete contract (Superadmin only).
     */
    public function destroy($id)
    {
        $user = auth()->user();
        if (!$user || !$user->isSuperAdmin()) {
            abort(403, 'Super Admin de\'it mak bele hamoos kontratu.');
        }

        $kontratu = KontratuFunsionariu::with('funcionario')->findOrFail($id);
        if ($kontratu->funcionario && !$user->canAccessFuncionario($kontratu->funcionario)) {
            abort(403, 'Aksesu la autorizadu.');
        }

        $old = $kontratu->toArray();
        $kontratu->delete();

        SystemAuditLog::record('Hamos Kontratu Funsionáriu', 'kontratu', $old, null);

        return redirect()->route('kontratu.index')
            ->with('success', 'Kontratu hamoos tiha ona husi sistema.');
    }

    /**
     * Contract detail page & full renewal timeline history.
     */
    public function show($id)
    {
        $user = auth()->user();
        $kontratu = KontratuFunsionariu::with(['funcionario', 'historias'])->findOrFail($id);
        if ($kontratu->funcionario && !$user->canAccessFuncionario($kontratu->funcionario)) {
            abort(403, 'Aksesu la autorizadu.');
        }

        $docData = KontratuPdfService::buildContractData($kontratu);

        return view('kontratu.show', compact('kontratu', 'docData'));
    }

    /**
     * Preview contract A4 document directly in browser.
     */
    public function preview($id)
    {
        $user = auth()->user();
        $kontratu = KontratuFunsionariu::with('funcionario')->findOrFail($id);
        if ($kontratu->funcionario && !$user->canAccessFuncionario($kontratu->funcionario)) {
            abort(403, 'Aksesu la autorizadu.');
        }

        $docData = KontratuPdfService::buildContractData($kontratu);
        $autoPrint = false;

        return view('kontratu.document', compact('kontratu', 'docData', 'autoPrint'));
    }

    /**
     * Printable A4 contract view (triggers print dialog).
     */
    public function printContract($id)
    {
        $user = auth()->user();
        $kontratu = KontratuFunsionariu::with('funcionario')->findOrFail($id);
        if ($kontratu->funcionario && !$user->canAccessFuncionario($kontratu->funcionario)) {
            abort(403, 'Aksesu la autorizadu.');
        }

        $docData = KontratuPdfService::buildContractData($kontratu);
        $autoPrint = true;

        SystemAuditLog::record('Imprime Kontratu Funsionáriu', 'kontratu', null, [
            'kontratu_id'   => $kontratu->id,
            'template_type' => $kontratu->template_type,
        ]);

        return view('kontratu.document', compact('kontratu', 'docData', 'autoPrint'));
    }

    /**
     * Download genuine multi-page A4 vector PDF with official RDTL & MI logos.
     */
    public function downloadPdf(KontratuPdfService $pdfService, $id)
    {
        $user = auth()->user();
        $kontratu = KontratuFunsionariu::with('funcionario')->findOrFail($id);
        if ($kontratu->funcionario && !$user->canAccessFuncionario($kontratu->funcionario)) {
            abort(403, 'Aksesu la autorizadu.');
        }

        $pdfBytes = $pdfService->generateContractPdf($kontratu);
        $safeCode = preg_replace('/[^A-Za-z0-9_-]/', '_', (string) ($kontratu->funcionario?->numero_id ?? $kontratu->id));
        $filename = 'Kontratu_' . $safeCode . '_' . $kontratu->template_type . '.pdf';

        SystemAuditLog::record('Download PDF Kontratu', 'kontratu', null, [
            'kontratu_id'   => $kontratu->id,
            'template_type' => $kontratu->template_type,
        ]);

        return response($pdfBytes, 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Content-Length'      => strlen($pdfBytes),
        ]);
    }

    /**
     * Printable / Preview Reports (All, Ativu, Remata, Atu Remata, Histori Renova Kontratu).
     */
    public function reportView(Request $request)
    {
        $user = auth()->user();
        KontratuFunsionariu::syncAllStatuses();

        $reportType = $request->input('report_type', 'all');
        [$title, $isHistory, $contracts, $histories] = $this->resolveReportDataset($request, $user, $reportType);

        SystemAuditLog::record('Haree Relatóriu Kontratu (' . $reportType . ')', 'kontratu', null, [
            'report_type' => $reportType,
        ]);

        return view('kontratu.report', compact('title', 'reportType', 'isHistory', 'contracts', 'histories'));
    }

    /**
     * Export filtered contracts (or renewal histories) as Excel CSV UTF-8 BOM.
     */
    public function exportExcel(Request $request)
    {
        $user = auth()->user();
        KontratuFunsionariu::syncAllStatuses();

        $reportType = $request->input('report_type', 'all');
        [$title, $isHistory, $contracts, $histories] = $this->resolveReportDataset($request, $user, $reportType);

        SystemAuditLog::record('Esporta Excel Kontratu', 'exports', null, ['report_type' => $reportType]);

        $filename = 'Relatoriu_Kontratu_' . $reportType . '_' . date('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($isHistory, $contracts, $histories) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            if ($isHistory) {
                fputcsv($out, ['#', 'Númeru ID', 'Naran Completu', 'Klasifikasaun Servisu', 'Data Renova', 'Data Komesa Servisu', 'Data Remata Servisu', 'Razão Renova Kontratu', 'Data Emmisaun', 'Data Valido', 'Criador']);
                foreach ($histories as $idx => $h) {
                    $emp = $h->kontratu?->funcionario;
                    fputcsv($out, [
                        $idx + 1,
                        $emp?->numero_id ?? '-',
                        $emp?->naran_kompletu ?? '-',
                        $h->kontratu?->klasifikasaun_servisu ?? '-',
                        $h->data_renova ? $h->data_renova->format('d/m/Y') : '-',
                        $h->data_komesa_servisu ? $h->data_komesa_servisu->format('d/m/Y') : '-',
                        $h->data_remata_servisu ? $h->data_remata_servisu->format('d/m/Y') : '-',
                        $h->razao_renova_kontratu ?? '-',
                        $h->data_emmisaun ? $h->data_emmisaun->format('d/m/Y') : '-',
                        $h->data_valido ? $h->data_valido->format('d/m/Y') : '-',
                        $h->criador ?? '-',
                    ]);
                }
            } else {
                fputcsv($out, ['#', 'Númeru ID', 'Naran Completu', 'Diresaun Jerál', 'Klasifikasaun Servisu', 'Template', 'Data Emmisaun', 'Data Valido', 'Data Komesa Servisu', 'Data Remata Servisu', 'Data Renova', 'Razão Renova Kontratu', 'Total Vencimentu ($)', 'Status Kontratu']);
                foreach ($contracts as $idx => $k) {
                    $emp = $k->funcionario;
                    fputcsv($out, [
                        $idx + 1,
                        $emp?->numero_id ?? '-',
                        $emp?->naran_kompletu ?? '-',
                        $emp?->diresaun_geral ?? '-',
                        $k->klasifikasaun_servisu ?? '-',
                        $k->template_label,
                        $k->data_emmisaun ? $k->data_emmisaun->format('d/m/Y') : '-',
                        $k->data_valido ? $k->data_valido->format('d/m/Y') : '-',
                        $k->data_komesa_servisu ? $k->data_komesa_servisu->format('d/m/Y') : '-',
                        $k->data_remata_servisu ? $k->data_remata_servisu->format('d/m/Y') : '-',
                        $k->data_renova ? $k->data_renova->format('d/m/Y') : '-',
                        $k->razao_renova_kontratu ?? '-',
                        number_format((float) $k->total_vencimentu_por_mes, 2, '.', ''),
                        $k->status_kontratu,
                    ]);
                }
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Export filtered contracts or renewal histories as multi-page A4 PDF with official RDTL & MI logos.
     */
    public function exportReportPdf(Request $request, KontratuPdfService $pdfService)
    {
        $user = auth()->user();
        KontratuFunsionariu::syncAllStatuses();

        $reportType = $request->input('report_type', 'all');
        [$title, $isHistory, $contracts, $histories] = $this->resolveReportDataset($request, $user, $reportType);

        if ($isHistory) {
            $headers = ['ID', 'Naran Completu', 'Klasifikasaun', 'Data Renova', 'Komesa', 'Remata', 'Razão', 'Valido', 'Criador'];
            $rows = $histories->map(function ($h) {
                $emp = $h->kontratu?->funcionario;
                return [
                    $emp?->numero_id ?? '-',
                    $emp?->naran_kompletu ?? '-',
                    $h->kontratu?->klasifikasaun_servisu ?? '-',
                    $h->data_renova ? $h->data_renova->format('d/m/Y') : '-',
                    $h->data_komesa_servisu ? $h->data_komesa_servisu->format('d/m/Y') : '-',
                    $h->data_remata_servisu ? $h->data_remata_servisu->format('d/m/Y') : '-',
                    $h->razao_renova_kontratu ?? '-',
                    $h->data_valido ? $h->data_valido->format('d/m/Y') : '-',
                    $h->criador ?? '-',
                ];
            })->all();
        } else {
            $headers = ['ID', 'Naran Completu', 'Klasifikasaun', 'Emmisaun', 'Valido', 'Komesa', 'Remata', 'Renova', 'Razão', 'Saláriu ($)', 'Status'];
            $rows = $contracts->map(function ($k) {
                $emp = $k->funcionario;
                return [
                    $emp?->numero_id ?? '-',
                    $emp?->naran_kompletu ?? '-',
                    $k->klasifikasaun_servisu ?? '-',
                    $k->data_emmisaun ? $k->data_emmisaun->format('d/m/Y') : '-',
                    $k->data_valido ? $k->data_valido->format('d/m/Y') : '-',
                    $k->data_komesa_servisu ? $k->data_komesa_servisu->format('d/m/Y') : '-',
                    $k->data_remata_servisu ? $k->data_remata_servisu->format('d/m/Y') : '-',
                    $k->data_renova ? $k->data_renova->format('d/m/Y') : '-',
                    $k->razao_renova_kontratu ?? '-',
                    '$' . number_format((float) $k->total_vencimentu_por_mes, 2),
                    $k->status_kontratu,
                ];
            })->all();
        }

        $pdfBytes = $pdfService->generateReportPdf($title, $headers, $rows, 'Data Impresaun: ' . now('Asia/Dili')->format('d/m/Y H:i'));
        $filename = 'Relatoriu_Kontratu_' . $reportType . '_' . date('Ymd_His') . '.pdf';

        SystemAuditLog::record('Esporta PDF Relatóriu Kontratu', 'exports', null, ['report_type' => $reportType]);

        return response($pdfBytes, 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Content-Length'      => strlen($pdfBytes),
        ]);
    }

    /**
     * Resolve dataset & title for all 5 official report categories.
     */
    private function resolveReportDataset(Request $request, $user, string $reportType): array
    {
        $title = match ($reportType) {
            'ativu'      => 'RELATÓRIU KONTRATU FUNSIONÁRIU ATIVU',
            'remata'     => 'RELATÓRIU KONTRATU FUNSIONÁRIU REMATA',
            'atu_remata' => 'RELATÓRIU KONTRATU FUNSIONÁRIU ATU REMATA',
            'historia'   => 'RELATÓRIU ISTÓRIKU RENOVA KONTRATU',
            default      => 'RELATÓRIU JERÁL KONTRATU FUNSIONÁRIU',
        };

        $isHistory = $reportType === 'historia';
        $contracts = collect();
        $histories = collect();

        if ($isHistory) {
            $filteredIds = $this->buildFilteredQuery($request, $user)->pluck('id');
            $histories = KontratuFunsionariuHistoria::with(['kontratu.funcionario'])
                ->whereIn('kontratu_funsionariu_id', $filteredIds)
                ->orderByDesc('id')
                ->get();
        } else {
            $q = $this->buildFilteredQuery($request, $user);
            if ($reportType === 'ativu') {
                $q->where('status_kontratu', 'Ativu');
            } elseif ($reportType === 'remata') {
                $q->where('status_kontratu', 'Remata');
            } elseif ($reportType === 'atu_remata') {
                $q->where('status_kontratu', 'Atu Remata');
            }
            $contracts = $q->orderByDesc('id')->get();
        }

        return [$title, $isHistory, $contracts, $histories];
    }
}
