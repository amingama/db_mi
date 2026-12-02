<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MasterReferencia;
use App\Models\Apalido;
use Illuminate\Validation\Rule;

class MasterReferenciaController extends Controller
{
    /**
     * Display master reference items by type (or default to apalido)
     */
    public function index(Request $request, $tipo = null)
    {
        $tiposMeta = MasterReferencia::getTiposMeta();

        // If tipo passed as query param or route param
        $activeTipo = $tipo ?: $request->query('tipo', 'apalido');

        if (!array_key_exists($activeTipo, $tiposMeta)) {
            $activeTipo = 'apalido';
        }

        $search = $request->query('search', '');
        $statusFilter = $request->query('status', '');

        // Query records for active tipo
        $query = MasterReferencia::where('tipo', $activeTipo);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('valor', 'LIKE', "%{$search}%")
                  ->orWhere('codigo', 'LIKE', "%{$search}%")
                  ->orWhere('descricao', 'LIKE', "%{$search}%");
            });
        }

        if (!empty($statusFilter)) {
            $query->where('status', $statusFilter);
        }

        $records = $query->orderBy('ordem', 'asc')
            ->orderBy('valor', 'asc')
            ->paginate(20)
            ->withQueryString();

        // Calculate counts for each of the 15 types
        $counts = MasterReferencia::selectRaw('tipo, count(*) as total, sum(case when status = "Ativu" then 1 else 0 end) as total_ativu')
            ->groupBy('tipo')
            ->pluck('total', 'tipo')
            ->toArray();

        return view('configurasaun.referencias.index', [
            'tiposMeta' => $tiposMeta,
            'activeTipo' => $activeTipo,
            'meta' => $tiposMeta[$activeTipo],
            'records' => $records,
            'counts' => $counts,
            'search' => $search,
            'statusFilter' => $statusFilter,
        ]);
    }

    /**
     * Store a newly created master reference item
     */
    public function store(Request $request)
    {
        $tiposMeta = MasterReferencia::getTiposMeta();

        if ($request->input('tipo') === 'tabela_salario') {
            $grau = strtoupper(trim((string)$request->input('grau')));
            $esc = trim((string)$request->input('escalao'));
            if (!empty($grau) && !empty($esc) && empty($request->input('valor'))) {
                $request->merge(['valor' => "Grau {$grau} - Eskalaun {$esc}"]);
            }
        }

        $validated = $request->validate([
            'tipo' => ['required', 'string', Rule::in(array_keys($tiposMeta))],
            'valor' => [
                'required',
                'string',
                'max:255',
                Rule::unique('master_referencias')->where(function ($q) use ($request) {
                    return $q->where('tipo', $request->input('tipo'));
                }),
            ],
            'grau' => 'nullable|string|max:20',
            'escalao' => 'nullable|string|max:50',
            'valor_dolar' => 'nullable|numeric|min:0',
            'codigo' => 'nullable|string|max:50',
            'descricao' => 'nullable|string|max:500',
            'ordem' => 'nullable|integer',
            'status' => 'required|in:Ativu,Inativu',
        ], [
            'valor.required' => 'Favor hatama valor / naran ba referénsia.',
            'valor.unique' => 'Valor ne\'e eziste ona iha lista tipu ida-ne\'e.',
            'tipo.in' => 'Tipu referénsia la válidu.',
        ]);

        $validated['ordem'] = $validated['ordem'] ?? 0;

        if ($validated['tipo'] === 'kargo_pozisaun') {
            $valDolar = (float)($request->input('valor_dolar') ?: 0);
            $validated['valor_dolar'] = $valDolar;
            if (empty($validated['codigo'])) {
                $validated['codigo'] = (string)$valDolar;
            }
            if (empty($validated['descricao'])) {
                $validated['descricao'] = 'Vencimentu ba cargo: $' . number_format($valDolar, 2);
            }
        } elseif ($validated['tipo'] === 'tabela_salario') {
            $valDolar = (float)($request->input('valor_dolar') ?: 0);
            $validated['valor_dolar'] = $valDolar;
            $validated['grau'] = strtoupper(trim((string)$request->input('grau')));
            $validated['escalao'] = trim((string)$request->input('escalao'));
            if (empty($validated['codigo'])) {
                $validated['codigo'] = "{$validated['grau']}-{$validated['escalao']}";
            }
            if (empty($validated['descricao'])) {
                $validated['descricao'] = "Grau {$validated['grau']} (Eskalaun {$validated['escalao']}) - Saláriu: $" . number_format($valDolar, 2);
            }
        } elseif ($validated['tipo'] === 'tabela_transporte') {
            $valDolar = (float)($request->input('valor_dolar') ?: 0);
            $validated['valor_dolar'] = $valDolar;
            if (empty($validated['codigo'])) {
                $validated['codigo'] = (string)$valDolar;
            }
            if (empty($validated['descricao'])) {
                $validated['descricao'] = "Subsídiu transporte ba {$validated['valor']}: $" . number_format($valDolar, 2);
            }
        }

        $record = MasterReferencia::create($validated);

        // Sync with apalidos table if type is apalido
        if ($validated['tipo'] === 'apalido') {
            try {
                Apalido::firstOrCreate(['apalido' => trim($validated['valor'])]);
            } catch (\Throwable $e) {}
        }

        // Sync with timor_cargo.json if type is kargo_pozisaun
        if ($validated['tipo'] === 'kargo_pozisaun') {
            self::syncCargoJson();
        } elseif ($validated['tipo'] === 'tabela_salario') {
            self::syncSalarioJson();
        } elseif ($validated['tipo'] === 'tabela_transporte') {
            self::syncTransporteJson();
        }

        $tipoLabel = $tiposMeta[$validated['tipo']]['label'] ?? $validated['tipo'];

        return redirect()->route('config.referensia.tipo', ['tipo' => $validated['tipo']])
            ->with('success', "Item foun ('{$record->valor}') aumentadu ho susessu ba {$tipoLabel}!");
    }

    /**
     * Update an existing master reference item
     */
    public function update(Request $request, $id)
    {
        $record = MasterReferencia::findOrFail($id);
        $tiposMeta = MasterReferencia::getTiposMeta();
        $oldValor = $record->valor;

        if ($record->tipo === 'tabela_salario') {
            $grau = strtoupper(trim((string)$request->input('grau', $record->grau)));
            $esc = trim((string)$request->input('escalao', $record->escalao));
            if (!empty($grau) && !empty($esc) && empty($request->input('valor'))) {
                $request->merge(['valor' => "Grau {$grau} - Eskalaun {$esc}"]);
            }
        }

        $validated = $request->validate([
            'valor' => [
                'required',
                'string',
                'max:255',
                Rule::unique('master_referencias')->where(function ($q) use ($record) {
                    return $q->where('tipo', $record->tipo);
                })->ignore($record->id),
            ],
            'grau' => 'nullable|string|max:20',
            'escalao' => 'nullable|string|max:50',
            'valor_dolar' => 'nullable|numeric|min:0',
            'codigo' => 'nullable|string|max:50',
            'descricao' => 'nullable|string|max:500',
            'ordem' => 'nullable|integer',
            'status' => 'required|in:Ativu,Inativu',
        ], [
            'valor.required' => 'Favor hatama valor / naran ba referénsia.',
            'valor.unique' => 'Valor ne\'e eziste ona iha lista tipu ida-ne\'e.',
        ]);

        $validated['ordem'] = $validated['ordem'] ?? 0;

        if ($record->tipo === 'kargo_pozisaun') {
            $valDolar = (float)($request->input('valor_dolar') ?: 0);
            $validated['valor_dolar'] = $valDolar;
            if (empty($validated['codigo'])) {
                $validated['codigo'] = (string)$valDolar;
            }
            if (empty($validated['descricao'])) {
                $validated['descricao'] = 'Vencimentu ba cargo: $' . number_format($valDolar, 2);
            }
        } elseif ($record->tipo === 'tabela_salario') {
            $valDolar = (float)($request->input('valor_dolar') ?: 0);
            $validated['valor_dolar'] = $valDolar;
            $validated['grau'] = strtoupper(trim((string)$request->input('grau', $record->grau)));
            $validated['escalao'] = trim((string)$request->input('escalao', $record->escalao));
            if (empty($validated['codigo'])) {
                $validated['codigo'] = "{$validated['grau']}-{$validated['escalao']}";
            }
            if (empty($validated['descricao'])) {
                $validated['descricao'] = "Grau {$validated['grau']} (Eskalaun {$validated['escalao']}) - Saláriu: $" . number_format($valDolar, 2);
            }
        } elseif ($record->tipo === 'tabela_transporte') {
            $valDolar = (float)($request->input('valor_dolar') ?: 0);
            $validated['valor_dolar'] = $valDolar;
            if (empty($validated['codigo'])) {
                $validated['codigo'] = (string)$valDolar;
            }
            if (empty($validated['descricao'])) {
                $validated['descricao'] = "Subsídiu transporte ba {$validated['valor']}: $" . number_format($valDolar, 2);
            }
        }

        $record->update($validated);

        // Sync with apalidos table if type is apalido
        if ($record->tipo === 'apalido') {
            try {
                Apalido::where('apalido', $oldValor)->update(['apalido' => trim($validated['valor'])]);
            } catch (\Throwable $e) {}
        }

        // Sync external structures
        if ($record->tipo === 'kargo_pozisaun') {
            self::syncCargoJson();
        } elseif ($record->tipo === 'tabela_salario') {
            self::syncSalarioJson();
        } elseif ($record->tipo === 'tabela_transporte') {
            self::syncTransporteJson();
        }

        $tipoLabel = $tiposMeta[$record->tipo]['label'] ?? $record->tipo;

        return redirect()->route('config.referensia.tipo', ['tipo' => $record->tipo])
            ->with('success', "Item ('{$record->valor}') atualizadu ho susessu iha {$tipoLabel}!");
    }

    /**
     * Remove a master reference item
     */
    public function destroy($id)
    {
        $record = MasterReferencia::findOrFail($id);
        $tipo = $record->tipo;
        $valor = $record->valor;
        $tiposMeta = MasterReferencia::getTiposMeta();

        // Protection: Prevent deletion if status_servisu is in use by funcionarios
        if ($tipo === 'status_servisu') {
            $inUse = \App\Models\Funcionario::where('status_servisu', $valor)->exists();
            if ($inUse) {
                return redirect()->back()->with('error', "Labele hamoos status '{$valor}' tanba sei uza hela husi dadus funsionáriu!");
            }
        }

        // Sync with apalidos table if type is apalido
        if ($tipo === 'apalido') {
            try {
                Apalido::where('apalido', $valor)->delete();
            } catch (\Throwable $e) {}
        }

        $record->delete();

        // Sync external structures
        if ($tipo === 'kargo_pozisaun') {
            self::syncCargoJson();
        } elseif ($tipo === 'tabela_salario') {
            self::syncSalarioJson();
        } elseif ($tipo === 'tabela_transporte') {
            self::syncTransporteJson();
        }

        $tipoLabel = $tiposMeta[$tipo]['label'] ?? $tipo;

        return redirect()->route('config.referensia.tipo', ['tipo' => $tipo])
            ->with('success', "Item ('{$valor}') hamoos ona husi {$tipoLabel}!");
    }

    /**
     * Quick toggle status Ativu / Inativu
     */
    public function toggleStatus($id)
    {
        $record = MasterReferencia::findOrFail($id);
        $record->status = ($record->status === 'Ativu') ? 'Inativu' : 'Ativu';
        $record->save();

        if ($record->tipo === 'kargo_pozisaun') {
            self::syncCargoJson();
        } elseif ($record->tipo === 'tabela_salario') {
            self::syncSalarioJson();
        } elseif ($record->tipo === 'tabela_transporte') {
            self::syncTransporteJson();
        }

        return redirect()->back()
            ->with('success', "Status ba '{$record->valor}' troka ba {$record->status}!");
    }

    /**
     * Generate / sync default standard options matching the primary funcionario forms
     */
    public function generateDefaults(Request $request, $tipo = null)
    {
        $target = $request->input('target_tipo', $tipo ?? 'all');
        $tiposMeta = MasterReferencia::getTiposMeta();
        $allDefaults = MasterReferencia::getDefaultsConfig();

        // Harmonize legacy mappings if present
        if ($target === 'nacionalidade' || $target === 'all' || $target === 'key_three') {
            MasterReferencia::where('tipo', 'nacionalidade')->where('valor', 'Australiana')->delete();
            MasterReferencia::where('tipo', 'nacionalidade')->where('valor', 'Filipina')->delete();
        }
        if ($target === 'estado_civil' || $target === 'all' || $target === 'key_three') {
            MasterReferencia::where('tipo', 'estado_civil')->where('valor', 'Divorsiado')->delete();
            MasterReferencia::where('tipo', 'estado_civil')->where('valor', 'Viúvo')->delete();
        }

        $typesToSync = [];
        if ($target === 'all') {
            $typesToSync = array_keys($allDefaults);
        } elseif ($target === 'key_three') {
            $typesToSync = ['jeneru', 'nacionalidade', 'estado_civil'];
        } elseif (isset($allDefaults[$target])) {
            $typesToSync = [$target];
        } else {
            $typesToSync = ['jeneru', 'nacionalidade', 'estado_civil'];
        }

        $countSynced = 0;
        foreach ($typesToSync as $t) {
            if (isset($allDefaults[$t])) {
                foreach ($allDefaults[$t] as $item) {
                    MasterReferencia::updateOrCreate(
                        ['tipo' => $t, 'valor' => $item['valor']],
                        [
                            'grau' => $item['grau'] ?? null,
                            'escalao' => $item['escalao'] ?? null,
                            'valor_dolar' => $item['valor_dolar'] ?? null,
                            'codigo' => $item['codigo'] ?? null,
                            'descricao' => $item['descricao'] ?? null,
                            'ordem' => $item['ordem'] ?? 0,
                            'status' => 'Ativu',
                        ]
                    );
                    $countSynced++;
                }
            }
        }

        if (in_array('kargo_pozisaun', $typesToSync)) {
            self::syncCargoJson();
        }
        if (in_array('tabela_salario', $typesToSync)) {
            self::syncSalarioJson();
        }
        if (in_array('tabela_transporte', $typesToSync)) {
            self::syncTransporteJson();
        }

        $redirectTipo = (isset($tiposMeta[$target])) ? $target : ($tipo && isset($tiposMeta[$tipo]) ? $tipo : 'jeneru');

        return redirect()->route('config.referensia.tipo', ['tipo' => $redirectTipo])
            ->with('success', "Dadus padraun hamutuk {$countSynced} rejistu jera no sincroniza ho susessu tuir formuláriu prinsipál!");
    }

    /**
     * Synchronize MasterReferencia kargo_pozisaun records with public/data/timor_cargo.json
     */
    public static function syncCargoJson(): void
    {
        try {
            $cargos = MasterReferencia::where('tipo', 'kargo_pozisaun')
                ->where('status', 'Ativu')
                ->orderBy('ordem', 'asc')
                ->orderBy('valor', 'asc')
                ->get();

            $data = [];
            foreach ($cargos as $c) {
                $valorDolar = (float)(($c->valor_dolar !== null && (float)$c->valor_dolar > 0) ? $c->valor_dolar : (is_numeric($c->codigo) ? $c->codigo : ($c->valor_dolar ?? 0)));
                $data[$c->valor] = $valorDolar;
            }

            $path = public_path('data/timor_cargo.json');
            if (file_exists(dirname($path))) {
                file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            }
        } catch (\Throwable $e) {
            \Log::error("Failed to sync timor_cargo.json: " . $e->getMessage());
        }
    }

    /**
     * Synchronize MasterReferencia tabela_salario records with public/data/timor_salarios.json and tabela_salarios_escaloes table
     */
    public static function syncSalarioJson(): void
    {
        try {
            $items = MasterReferencia::where('tipo', 'tabela_salario')
                ->where('status', 'Ativu')
                ->orderBy('grau', 'asc')
                ->orderBy('ordem', 'asc')
                ->get();

            $tree = [];
            foreach ($items as $item) {
                $g = trim($item->grau ?: '');
                $e = trim($item->escalao ?: '');
                $val = (float)($item->valor_dolar ?? (is_numeric($item->codigo) ? $item->codigo : 0));
                if (!empty($g) && !empty($e)) {
                    if (!isset($tree[$g])) {
                        $tree[$g] = [];
                    }
                    $tree[$g][$e] = $val;

                    try {
                        \Illuminate\Support\Facades\DB::table('tabela_salarios_escaloes')->updateOrInsert(
                            ['grau' => $g, 'escalao' => $e],
                            ['vencimento' => $val]
                        );
                    } catch (\Throwable $te) {}
                }
            }

            if (!empty($tree)) {
                $path = public_path('data/timor_salarios.json');
                if (file_exists(dirname($path))) {
                    file_put_contents($path, json_encode($tree, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
                }
            }
        } catch (\Throwable $e) {
            \Log::error("Failed to sync timor_salarios.json: " . $e->getMessage());
        }
    }

    /**
     * Synchronize MasterReferencia tabela_transporte records
     */
    public static function syncTransporteJson(): void
    {
        try {
            $items = MasterReferencia::where('tipo', 'tabela_transporte')
                ->where('status', 'Ativu')
                ->orderBy('ordem', 'asc')
                ->get();

            $data = [];
            foreach ($items as $item) {
                $val = (float)($item->valor_dolar ?? 0);
                $data[$item->valor] = $val;
            }

            $path = public_path('data/timor_transporte_categorias.json');
            file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        } catch (\Throwable $e) {
            \Log::error("Failed to sync timor_transporte_categorias.json: " . $e->getMessage());
        }
    }
}
