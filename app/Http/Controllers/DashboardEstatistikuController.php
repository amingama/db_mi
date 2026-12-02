<?php

namespace App\Http\Controllers;

use App\Models\Funcionario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardEstatistikuController extends Controller
{
    /**
     * Resolve the authoritative employee table name from MySQL without assumptions.
     */
    private function getSourceTable(): string
    {
        return Schema::hasTable('dadus_funsionarius_all')
            ? 'dadus_funsionarius_all'
            : 'funcionarios';
    }

    /**
     * Apply all validated Global Filters to a Query Builder instance.
     */
    private function applyFilters($query, Request $request, string $table)
    {
        // Automatically enforce role / Admin Diresaun scoping before global filters
        Funcionario::applyUserScope($query, auth()->user());

        $exactMap = [
            'diresaun_geral'    => 'diresaun_geral',
            'diresaun_nacional' => 'diresaun_nacional',
            'departamento'      => 'departamento',
            'municipio'         => 'municipio_hela',
            'posto'             => 'posto_hela',
            'suco'              => 'suco_hela',
            'aldeia'            => 'aldeia_hela',
            'sexo'              => 'sexo',
            'status'            => 'status_servisu',
        ];

        foreach ($exactMap as $param => $column) {
            if ($request->filled($param) && Schema::hasColumn($table, $column)) {
                $val = trim((string) $request->input($param));
                if ($val === '__EMPTY__') {
                    $query->where(function ($q) use ($column) {
                        $q->whereNull($column)->orWhere($column, '');
                    });
                } else {
                    $query->where($column, $val);
                }
            }
        }

        // Periode Tahun (YEAR of data_comesa_servisu)
        if ($request->filled('tinan') && Schema::hasColumn($table, 'data_comesa_servisu')) {
            $year = filter_var($request->input('tinan'), FILTER_VALIDATE_INT);
            if ($year !== false && $year >= 1900 && $year <= 2100) {
                $query->whereYear('data_comesa_servisu', $year);
            }
        }

        // Optional search term (shared between DataTable & Exports)
        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            if ($search !== '') {
                $searchableCols = array_values(array_filter([
                    'numero_id',
                    'naran_kompletu',
                    'apalido',
                    'cargo',
                    'kargo_actual',
                    'diresaun_geral',
                    'diresaun_nacional',
                    'departamento',
                    'seccao',
                    'municipio_hela',
                    'posto_hela',
                    'suco_hela',
                    'aldeia_hela',
                    'email',
                    'numero_mobile',
                    'status_servisu',
                    'relasaun_juridiku',
                ], fn($c) => Schema::hasColumn($table, $c)));

                if (!empty($searchableCols)) {
                    $query->where(function ($q) use ($searchableCols, $search) {
                        foreach ($searchableCols as $idx => $col) {
                            if ($idx === 0) {
                                $q->where($col, 'like', "%{$search}%");
                            } else {
                                $q->orWhere($col, 'like', "%{$search}%");
                            }
                        }
                    });
                }
            }
        }

        return $query;
    }

    /**
     * Build dynamic filter dropdown options directly from existing database records.
     */
    private function getFilterOptions(Request $request, string $table): array
    {
        $distinctValues = function (string $col, array $parentFilters = []) use ($table) {
            if (!Schema::hasColumn($table, $col)) {
                return [];
            }
            $q = DB::table($table)
                ->whereNotNull($col)
                ->where($col, '!=', '');

            Funcionario::applyUserScope($q, auth()->user());

            foreach ($parentFilters as $pCol => $pVal) {
                if ($pVal !== null && $pVal !== '' && $pVal !== '__EMPTY__' && Schema::hasColumn($table, $pCol)) {
                    $q->where($pCol, $pVal);
                }
            }

            return $q->distinct()->orderBy($col)->pluck($col)->values()->toArray();
        };

        $dg = trim((string) $request->input('diresaun_geral', ''));
        $dn = trim((string) $request->input('diresaun_nacional', ''));
        $mun = trim((string) $request->input('municipio', ''));
        $posto = trim((string) $request->input('posto', ''));
        $suco = trim((string) $request->input('suco', ''));

        $years = [];
        if (Schema::hasColumn($table, 'data_comesa_servisu')) {
            $yearsQuery = DB::table($table)->whereNotNull('data_comesa_servisu');
            Funcionario::applyUserScope($yearsQuery, auth()->user());
            $years = $yearsQuery
                ->selectRaw('DISTINCT YEAR(data_comesa_servisu) as yr')
                ->orderByDesc('yr')
                ->pluck('yr')
                ->filter()
                ->values()
                ->toArray();
        }

        return [
            'diresaun_geral'    => $distinctValues('diresaun_geral'),
            'diresaun_nacional' => $distinctValues('diresaun_nacional', ['diresaun_geral' => $dg]),
            'departamento'      => $distinctValues('departamento', ['diresaun_geral' => $dg, 'diresaun_nacional' => $dn]),
            'municipio'         => $distinctValues('municipio_hela'),
            'posto'             => $distinctValues('posto_hela', ['municipio_hela' => $mun]),
            'suco'              => $distinctValues('suco_hela', ['municipio_hela' => $mun, 'posto_hela' => $posto]),
            'aldeia'            => $distinctValues('aldeia_hela', ['municipio_hela' => $mun, 'posto_hela' => $posto, 'suco_hela' => $suco]),
            'sexo'              => $distinctValues('sexo'),
            'status'            => $distinctValues('status_servisu'),
            'tinan'             => $years,
        ];
    }

    /**
     * API Endpoint: Return all KPIs, Global Filter options, and 9 Chart datasets dynamically from MySQL.
     */
    public function stats(Request $request)
    {
        $table = $this->getSourceTable();
        $baseQuery = $this->applyFilters(DB::table($table), $request, $table);

        // 1. KPI Statistics (SQL Aggregations)
        $total = (clone $baseQuery)->count();
        $totalMane = Schema::hasColumn($table, 'sexo')
            ? (clone $baseQuery)->where('sexo', 'MANE')->count()
            : 0;
        $totalFeto = Schema::hasColumn($table, 'sexo')
            ? (clone $baseQuery)->where('sexo', 'FETO')->count()
            : 0;

        $statusBreakdown = Schema::hasColumn($table, 'status_servisu')
            ? (clone $baseQuery)
                ->selectRaw("COALESCE(NULLIF(TRIM(status_servisu), ''), 'La Definidu') as label, COUNT(*) as total")
                ->groupBy('label')
                ->orderByDesc('total')
                ->get()
            : collect();

        $totalAtivu = Schema::hasColumn($table, 'status_servisu')
            ? (clone $baseQuery)->where('status_servisu', 'Ativu')->count()
            : 0;

        $totalDirecaoGeral = Schema::hasColumn($table, 'diresaun_geral')
            ? (clone $baseQuery)->whereNotNull('diresaun_geral')->where('diresaun_geral', '!=', '')->distinct()->count('diresaun_geral')
            : 0;

        $totalDirecaoNacional = Schema::hasColumn($table, 'diresaun_nacional')
            ? (clone $baseQuery)->whereNotNull('diresaun_nacional')->where('diresaun_nacional', '!=', '')->distinct()->count('diresaun_nacional')
            : 0;

        $totalDivizaun = Schema::hasColumn($table, 'departamento')
            ? (clone $baseQuery)->whereNotNull('departamento')->where('departamento', '!=', '')->distinct()->count('departamento')
            : 0;

        $totalMunicipio = Schema::hasColumn($table, 'municipio_hela')
            ? (clone $baseQuery)->whereNotNull('municipio_hela')->where('municipio_hela', '!=', '')->distinct()->count('municipio_hela')
            : 0;

        // 2. Pie Chart Datasets (Gender, Status, Categoria/Regime, Grau, Habilitacao)
        $groupCount = function (string $col, string $emptyLabel = 'La Definidu') use ($baseQuery, $table) {
            if (!Schema::hasColumn($table, $col)) {
                return [];
            }
            return (clone $baseQuery)
                ->selectRaw("COALESCE(NULLIF(TRIM({$col}), ''), ?) as label, COUNT(*) as total", [$emptyLabel])
                ->groupBy('label')
                ->orderByDesc('total')
                ->get()
                ->toArray();
        };

        $pieData = [
            'gender'      => $groupCount('sexo'),
            'status'      => $groupCount('status_servisu'),
            'regime'      => $groupCount('relasaun_juridiku'),
            'categoria'   => $groupCount('categoria'),
            'grau'        => $groupCount('grau'),
            'habilitacao' => $groupCount('habilitacao_literaria'),
        ];

        // 3. Column Chart Datasets (Direção Geral, Direção Nacional, Divizaun/Departamento, Município)
        $columnData = [
            'diresaun_geral'    => $groupCount('diresaun_geral'),
            'diresaun_nacional' => $groupCount('diresaun_nacional'),
            'divizaun'          => $groupCount('departamento'),
            'municipio'         => $groupCount('municipio_hela'),
        ];

        // 4. Bar Chart Ranking Datasets (Cargo, Unidade Servisu, Habilitasaun, Munisípiu)
        $barData = [
            'cargo'       => $groupCount('cargo', 'La iha Kargu'),
            'unidade'     => $groupCount('departamento', 'Diretu / La Definidu'),
            'kargo_actual'=> $groupCount('kargo_actual', 'Sem Cargo'),
            'grau'        => $groupCount('grau', 'La Definidu'),
        ];

        // 5. Line & Area Chart (Time-series using ONLY real date columns)
        $allowedDateFields = ['data_comesa_servisu', 'created_at'];
        $dateField = in_array($request->input('date_field'), $allowedDateFields, true)
            ? $request->input('date_field')
            : 'data_comesa_servisu';

        $allowedGranularities = ['year', 'month', 'day'];
        $granularity = in_array($request->input('granularity'), $allowedGranularities, true)
            ? $request->input('granularity')
            : 'year';

        $timelineSeries = [];
        $nullDateCount = 0;

        if (Schema::hasColumn($table, $dateField)) {
            $nullDateCount = (clone $baseQuery)->whereNull($dateField)->count();

            $dateFormat = match ($granularity) {
                'year'  => '%Y',
                'month' => '%Y-%m',
                'day'   => '%Y-%m-%d',
            };

            $rows = (clone $baseQuery)
                ->whereNotNull($dateField)
                ->selectRaw("DATE_FORMAT({$dateField}, '{$dateFormat}') as period, COUNT(*) as total")
                ->groupBy('period')
                ->orderBy('period', 'asc')
                ->get();

            $running = 0;
            foreach ($rows as $r) {
                $running += (int) $r->total;
                $timelineSeries[] = [
                    'period'     => $r->period,
                    'count'      => (int) $r->total,
                    'cumulative' => $running,
                ];
            }
        }

        // 6. Histogram 3D Datasets (Age, Masa Kerja / Tinan Servisu, Net Pay)
        $histogram3d = [
            'idade'         => $this->buildAgeHistogram(clone $baseQuery, $table),
            'tinan_servisu' => $this->buildTenureHistogram(clone $baseQuery, $table),
            'net_pay'       => $this->buildSalaryHistogram(clone $baseQuery, $table),
        ];

        // 7. General Multi-Category Comparison Chart (Grouped by Gender across Direção / Município / Grau)
        $generalData = [
            'direcao_gender'   => $this->buildCrossTabGender(clone $baseQuery, $table, 'diresaun_geral'),
            'divizaun_gender'  => $this->buildCrossTabGender(clone $baseQuery, $table, 'departamento'),
            'municipio_gender' => $this->buildCrossTabGender(clone $baseQuery, $table, 'municipio_hela'),
            'grau_gender'      => $this->buildCrossTabGender(clone $baseQuery, $table, 'grau'),
        ];

        return response()->json([
            'source_table' => $table,
            'timestamp'    => now('Asia/Dili')->format('d/m/Y H:i:s'),
            'kpis' => [
                'total_funsionarius'     => $total,
                'total_mane'             => $totalMane,
                'total_feto'             => $totalFeto,
                'total_ativu'            => $totalAtivu,
                'status_breakdown'       => $statusBreakdown,
                'total_direcao_geral'    => $totalDirecaoGeral,
                'total_direcao_nacional' => $totalDirecaoNacional,
                'total_divizaun'         => $totalDivizaun,
                'total_municipio'        => $totalMunicipio,
            ],
            'filters' => $this->getFilterOptions($request, $table),
            'charts' => [
                'pie'         => $pieData,
                'column'      => $columnData,
                'bar'         => $barData,
                'timeline'    => [
                    'date_field'      => $dateField,
                    'granularity'     => $granularity,
                    'null_date_count' => $nullDateCount,
                    'points'          => $timelineSeries,
                ],
                'histogram3d' => $histogram3d,
                'general'     => $generalData,
            ],
        ]);
    }

    /**
     * Build age bracket distribution from actual DB fields (`idade` or `data_moris`).
     */
    private function buildAgeHistogram($query, string $table): array
    {
        if (!Schema::hasColumn($table, 'idade') && !Schema::hasColumn($table, 'data_moris')) {
            return ['available' => false, 'bins' => [], 'valid_count' => 0];
        }

        $ageExpr = (Schema::hasColumn($table, 'idade') && Schema::hasColumn($table, 'data_moris'))
            ? "COALESCE(idade, TIMESTAMPDIFF(YEAR, data_moris, CURDATE()))"
            : (Schema::hasColumn($table, 'idade') ? "idade" : "TIMESTAMPDIFF(YEAR, data_moris, CURDATE())");

        $ages = $query
            ->selectRaw("{$ageExpr} as computed_age")
            ->where(function ($q) use ($table) {
                if (Schema::hasColumn($table, 'idade')) {
                    $q->whereNotNull('idade');
                }
                if (Schema::hasColumn($table, 'data_moris')) {
                    $q->orWhereNotNull('data_moris');
                }
            })
            ->pluck('computed_age');

        $bins = [
            '< 20 Tinan'   => 0,
            '20–29 Tinan'  => 0,
            '30–39 Tinan'  => 0,
            '40–49 Tinan'  => 0,
            '50–59 Tinan'  => 0,
            '60+ Tinan'    => 0,
        ];

        $valid = 0;
        foreach ($ages as $age) {
            if ($age === null) {
                continue;
            }
            $a = (int) $age;
            $valid++;
            if ($a < 20) $bins['< 20 Tinan']++;
            elseif ($a <= 29) $bins['20–29 Tinan']++;
            elseif ($a <= 39) $bins['30–39 Tinan']++;
            elseif ($a <= 49) $bins['40–49 Tinan']++;
            elseif ($a <= 59) $bins['50–59 Tinan']++;
            else $bins['60+ Tinan']++;
        }

        return [
            'available'   => $valid > 0,
            'valid_count' => $valid,
            'bins'        => collect($bins)->map(fn($count, $label) => ['label' => $label, 'count' => $count])->values()->toArray(),
        ];
    }

    /**
     * Build tenure (masa kerja) bracket distribution from `tinan_servisu`.
     */
    private function buildTenureHistogram($query, string $table): array
    {
        if (!Schema::hasColumn($table, 'tinan_servisu')) {
            return ['available' => false, 'bins' => [], 'valid_count' => 0];
        }

        $tenures = $query->whereNotNull('tinan_servisu')->pluck('tinan_servisu');

        $bins = [
            '0–2 Tinan'   => 0,
            '3–5 Tinan'   => 0,
            '6–10 Tinan'  => 0,
            '11–20 Tinan' => 0,
            '21+ Tinan'   => 0,
        ];

        $valid = 0;
        foreach ($tenures as $t) {
            if ($t === null) {
                continue;
            }
            $y = (int) $t;
            $valid++;
            if ($y <= 2) $bins['0–2 Tinan']++;
            elseif ($y <= 5) $bins['3–5 Tinan']++;
            elseif ($y <= 10) $bins['6–10 Tinan']++;
            elseif ($y <= 20) $bins['11–20 Tinan']++;
            else $bins['21+ Tinan']++;
        }

        return [
            'available'   => $valid > 0,
            'valid_count' => $valid,
            'bins'        => collect($bins)->map(fn($count, $label) => ['label' => $label, 'count' => $count])->values()->toArray(),
        ];
    }

    /**
     * Build salary bracket distribution from `net_pay`.
     */
    private function buildSalaryHistogram($query, string $table): array
    {
        if (!Schema::hasColumn($table, 'net_pay')) {
            return ['available' => false, 'bins' => [], 'valid_count' => 0];
        }

        $salaries = $query->whereNotNull('net_pay')->pluck('net_pay');

        $bins = [
            '< $250'        => 0,
            '$250–$499'     => 0,
            '$500–$999'     => 0,
            '$1,000–$1,499' => 0,
            '$1,500+'       => 0,
        ];

        $valid = 0;
        foreach ($salaries as $s) {
            if ($s === null) {
                continue;
            }
            $val = (float) $s;
            $valid++;
            if ($val < 250) $bins['< $250']++;
            elseif ($val < 500) $bins['$250–$499']++;
            elseif ($val < 1000) $bins['$500–$999']++;
            elseif ($val < 1500) $bins['$1,000–$1,499']++;
            else $bins['$1,500+']++;
        }

        return [
            'available'   => $valid > 0,
            'valid_count' => $valid,
            'bins'        => collect($bins)->map(fn($count, $label) => ['label' => $label, 'count' => $count])->values()->toArray(),
        ];
    }

    /**
     * Build Mane vs Feto cross-tabulation for a given category column.
     */
    private function buildCrossTabGender($query, string $table, string $categoryCol): array
    {
        if (!Schema::hasColumn($table, $categoryCol) || !Schema::hasColumn($table, 'sexo')) {
            return [];
        }

        return $query
            ->selectRaw("
                COALESCE(NULLIF(TRIM({$categoryCol}), ''), 'La Definidu') as label,
                SUM(CASE WHEN sexo = 'MANE' THEN 1 ELSE 0 END) as mane,
                SUM(CASE WHEN sexo = 'FETO' THEN 1 ELSE 0 END) as feto,
                COUNT(*) as total
            ")
            ->groupBy('label')
            ->orderByDesc('total')
            ->get()
            ->toArray();
    }

    /**
     * API Endpoint: Server-side paginated, sorted, searchable interactive Data Table.
     */
    public function tableData(Request $request)
    {
        $table = $this->getSourceTable();
        $query = $this->applyFilters(DB::table($table), $request, $table);

        // Strict whitelist for sort columns to prevent SQL injection
        $allowedSortCols = [
            'id',
            'numero_id',
            'naran_kompletu',
            'sexo',
            'idade',
            'diresaun_geral',
            'diresaun_nacional',
            'departamento',
            'municipio_hela',
            'posto_hela',
            'suco_hela',
            'aldeia_hela',
            'status_servisu',
            'relasaun_juridiku',
            'cargo',
            'grau',
            'data_comesa_servisu',
            'tinan_servisu',
            'net_pay',
        ];

        $sortBy = in_array($request->input('sort_by'), $allowedSortCols, true)
            ? $request->input('sort_by')
            : 'naran_kompletu';

        $sortDir = strtolower((string) $request->input('sort_dir')) === 'desc' ? 'desc' : 'asc';
        $perPage = max(5, min(100, (int) $request->input('per_page', 10)));

        if (Schema::hasColumn($table, $sortBy)) {
            $query->orderBy($sortBy, $sortDir);
        }

        $selectCols = array_values(array_filter([
            'id',
            'numero_id',
            'titlu',
            'naran_kompletu',
            'sexo',
            'data_moris',
            'idade',
            'diresaun_geral',
            'diresaun_nacional',
            'departamento',
            'seccao',
            'municipio_hela',
            'posto_hela',
            'suco_hela',
            'aldeia_hela',
            'status_servisu',
            'relasaun_juridiku',
            'categoria',
            'cargo',
            'kargo_actual',
            'grau',
            'escalao',
            'data_comesa_servisu',
            'tinan_servisu',
            'habilitacao_literaria',
            'net_pay',
            'fotografia',
        ], fn($c) => Schema::hasColumn($table, $c)));

        $paginator = $query->select($selectCols)->paginate($perPage);

        return response()->json([
            'data'         => $paginator->items(),
            'current_page' => $paginator->currentPage(),
            'last_page'    => $paginator->lastPage(),
            'per_page'     => $paginator->perPage(),
            'total'        => $paginator->total(),
            'from'         => $paginator->firstItem() ?? 0,
            'to'           => $paginator->lastItem() ?? 0,
        ]);
    }

    /**
     * API Endpoint: Fetch complete detail of a single employee record for modal inspection.
     */
    public function detail($id)
    {
        $table = $this->getSourceTable();
        $record = DB::table($table)->where('id', (int) $id)->first();

        if (!$record) {
            return response()->json(['message' => 'Dadus la hetan.'], 404);
        }

        $user = auth()->user();
        if ($user && !$user->canAccessFuncionario($record)) {
            return response()->json(['message' => 'Aksesu la autorizadu ba dadus Diresaun seluk.'], 403);
        }

        return response()->json([
            'record' => $record,
            'profile_url' => route('funcionarios.show', $record->id),
        ]);
    }

    /**
     * Export filtered dataset to UTF-8 BOM CSV (Excel-ready).
     */
    public function exportExcel(Request $request): StreamedResponse
    {
        $table = $this->getSourceTable();
        $query = $this->applyFilters(DB::table($table), $request, $table);

        $rows = $query->orderBy('naran_kompletu')->get();
        \App\Models\SystemAuditLog::record('Esporta Dashboard Excel', 'exports', null, ['count' => $rows->count()]);
        $filename = 'Dashboard_Estatistiku_Funsionarius_' . date('Ymd_His') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $callback = function () use ($rows) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for Microsoft Excel
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, [
                'Númeru ID',
                'Títlu',
                'Naran Kompletu',
                'Jéneru',
                'Data Moris',
                'Idade',
                'Diresaun Jerál',
                'Diresaun Nasionál',
                'Divizaun / Departamentu',
                'Secção',
                'Kargu',
                'Kategoria',
                'Relasaun Jurídiku',
                'Status Servisu',
                'Grau',
                'Eskalaun',
                'Município',
                'Posto Administrativo',
                'Suco',
                'Aldeia',
                'Data Hahú Servisu',
                'Tinan Servisu',
                'Habilitasaun',
                'Vensimentu Líquidu ($)',
            ], ';');

            foreach ($rows as $r) {
                fputcsv($handle, [
                    $r->numero_id ?? '',
                    $r->titlu ?? '',
                    $r->naran_kompletu ?? '',
                    $r->sexo ?? '',
                    $r->data_moris ?? '',
                    $r->idade ?? '',
                    $r->diresaun_geral ?? '',
                    $r->diresaun_nacional ?? '',
                    $r->departamento ?? '',
                    $r->seccao ?? '',
                    $r->cargo ?? ($r->kargo_actual ?? ''),
                    $r->categoria ?? '',
                    $r->relasaun_juridiku ?? '',
                    $r->status_servisu ?? '',
                    $r->grau ?? '',
                    $r->escalao ?? '',
                    $r->municipio_hela ?? '',
                    $r->posto_hela ?? '',
                    $r->suco_hela ?? '',
                    $r->aldeia_hela ?? '',
                    $r->data_comesa_servisu ?? '',
                    $r->tinan_servisu ?? '',
                    $r->habilitacao_literaria ?? '',
                    isset($r->net_pay) ? number_format((float) $r->net_pay, 2, ',', '.') : '0,00',
                ], ';');
            }

            fclose($handle);
        };

        return new StreamedResponse($callback, 200, $headers);
    }

    /**
     * Export filtered dataset and KPI summary to Official Print/PDF View.
     */
    public function exportPdf(Request $request)
    {
        $table = $this->getSourceTable();
        $query = $this->applyFilters(DB::table($table), $request, $table);
        $rows = (clone $query)->orderBy('naran_kompletu')->get();
        \App\Models\SystemAuditLog::record('Esporta Dashboard PDF', 'exports', null, ['count' => $rows->count()]);

        $summary = [
            'total'     => $rows->count(),
            'mane'      => $rows->where('sexo', 'MANE')->count(),
            'feto'      => $rows->where('sexo', 'FETO')->count(),
            'ativu'     => $rows->where('status_servisu', 'Ativu')->count(),
            'direcao'   => $rows->pluck('diresaun_geral')->filter()->unique()->count(),
            'divizaun'  => $rows->pluck('departamento')->filter()->unique()->count(),
            'municipio' => $rows->pluck('municipio_hela')->filter()->unique()->count(),
        ];

        $activeFilters = array_filter([
            'Diresaun Jerál'       => $request->input('diresaun_geral'),
            'Diresaun Nasionál'    => $request->input('diresaun_nacional'),
            'Divizaun'             => $request->input('departamento'),
            'Munisípiu'            => $request->input('municipio'),
            'Posto Administrativo' => $request->input('posto'),
            'Suco'                 => $request->input('suco'),
            'Aldeia'               => $request->input('aldeia'),
            'Jéneru'               => $request->input('sexo'),
            'Status'               => $request->input('status'),
            'Tinan'                => $request->input('tinan'),
            'Buka'                 => $request->input('search'),
        ]);

        return view('dashboard.estatistiku_pdf', compact('rows', 'summary', 'activeFilters'));
    }
}
