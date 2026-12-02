<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Funcionario;
use App\Models\DiresaunGeral;
use App\Models\DiresaunNacional;
use App\Models\Departamento;
use App\Models\Seccao;

class EstruturaOrganizasaunController extends Controller
{
    /**
     * Display the dynamic Organizational Structure page.
     */
    public function index(Request $request)
    {
        $treeData = $this->buildFullHierarchyTree();

        $diresoensGerais = DiresaunGeral::where('status', 'Ativu')->orderBy('naran', 'asc')->get();
        $diresoensNacionais = DiresaunNacional::where('status', 'Ativu')->orderBy('naran', 'asc')->get();
        $departamentos = Departamento::where('status', 'Ativu')->orderBy('naran', 'asc')->get();
        $seccaos = Seccao::where('status', 'Ativu')->orderBy('naran', 'asc')->get();

        $totalFuncionarios = Funcionario::where('status_servisu', 'Ativu')->count();
        $totalGerais = $diresoensGerais->count();
        $totalNacionais = $diresoensNacionais->count();
        $totalDepartamentus = $departamentos->count();
        $totalSeccaos = $seccaos->count();

        return view('estrutura.index', compact(
            'treeData',
            'diresoensGerais',
            'diresoensNacionais',
            'departamentos',
            'seccaos',
            'totalFuncionarios',
            'totalGerais',
            'totalNacionais',
            'totalDepartamentus',
            'totalSeccaos'
        ));
    }

    /**
     * API endpoint returning the dynamic chart tree data as JSON.
     */
    public function getChartData(Request $request)
    {
        $treeData = $this->buildFullHierarchyTree();
        return response()->json($treeData);
    }

    /**
     * Dedicated printable / PDF export view.
     */
    public function printView(Request $request)
    {
        $treeData = $this->buildFullHierarchyTree();
        $dataAtual = now()->format('d/m/Y');
        return view('estrutura.print', compact('treeData', 'dataAtual'));
    }

    /**
     * Build the 6-Level Hierarchy Tree dynamically from Database.
     */
    private function buildFullHierarchyTree()
    {
        // 1. Fetch Master Organization Hierarchy (DG -> DN -> DEP -> SECCAO)
        $gerais = DiresaunGeral::where('status', 'Ativu')
            ->with(['diresoesNacionais' => function ($nq) {
                $nq->where('status', 'Ativu')->orderBy('naran', 'asc')
                   ->with(['departamentos' => function ($dq) {
                       $dq->where('status', 'Ativu')->orderBy('naran', 'asc')
                          ->with(['seccaos' => function ($sq) {
                              $sq->where('status', 'Ativu')->orderBy('naran', 'asc');
                          }]);
                   }]);
            }])->orderBy('naran', 'asc')->get();

        // 2. Fetch unattached Diresaun Nasionál (direct under ministry / without DG)
        $unattachedDns = DiresaunNacional::whereNull('diresaun_geral_id')
            ->where('status', 'Ativu')
            ->with(['departamentos' => function ($dq) {
                $dq->where('status', 'Ativu')->orderBy('naran', 'asc')
                   ->with(['seccaos' => function ($sq) {
                       $sq->where('status', 'Ativu')->orderBy('naran', 'asc');
                   }]);
            }])->orderBy('naran', 'asc')->get();

        // 3. Fetch all active employees with required fields
        $funcionarios = Funcionario::where('status_servisu', 'Ativu')
            ->select([
                'id',
                'numero_id',
                'titlu',
                'naran_kompletu',
                'apalido',
                'kargo_actual',
                'cargo',
                'klasifikasaun_servisu',
                'diresaun_geral',
                'diresaun_nacional',
                'departamento',
                'seccao',
                'fotografia',
                'sexo',
                'email',
                'numero_mobile',
                'grau',
                'escalao'
            ])->get();

        // 4. Map & match employees to organizational tree
        $tree = [];
        $latestUpdate = now();

        // Build Level 1 nodes (Diresaun Jerál / Gabinete)
        foreach ($gerais as $g) {
            $dgNode = $this->createDgNode($g);

            // Find Level 1 Diretor Geral employee for this DG
            $dgEmployees = $this->filterEmployeesForUnit($funcionarios, $g->naran, null, null);
            $dgDirectMembers = [];
            foreach ($dgEmployees as $emp) {
                $classification = $this->classifyCargoLevel($emp->kargo_actual, $emp->cargo);
                $formattedEmp = $this->formatEmployeeCard($emp, $classification['level'], $classification['role']);
                $dgDirectMembers[] = $formattedEmp;

                if ($classification['level'] <= 2 && !$dgNode['leader']) {
                    $dgNode['leader'] = $formattedEmp;
                } else {
                    $dgNode['staf_diretu'][] = $formattedEmp;
                }
            }

            // Build Level 2 nodes (Diresaun Nasionál)
            foreach ($g->diresoesNacionais as $dn) {
                $dnNode = $this->createDnNode($dn, $g->naran);

                // Find employees assigned directly to this DN (without specific department)
                $dnEmployees = $this->filterEmployeesForUnit($funcionarios, null, $dn->naran, '');
                $dnDirectMembers = [];
                foreach ($dnEmployees as $emp) {
                    $classification = $this->classifyCargoLevel($emp->kargo_actual, $emp->cargo);
                    $formattedEmp = $this->formatEmployeeCard($emp, $classification['level'], $classification['role']);
                    $dnDirectMembers[] = $formattedEmp;

                    if ($classification['level'] <= 2 && !$dnNode['leader']) {
                        $dnNode['leader'] = $formattedEmp;
                    } else {
                        $dnNode['staf_diretu'][] = $formattedEmp;
                    }
                }

                // Build Level 3 nodes (Departamentu)
                foreach ($dn->departamentos as $dep) {
                    $depNode = $this->createDepNode($dep, $dn->naran, $g->naran);

                    // Find employees assigned directly to this Departamentu (without specific Secção)
                    $depEmployees = $this->filterEmployeesForUnit($funcionarios, null, $dn->naran, $dep->naran, '');
                    $depDirectMembers = [];
                    foreach ($depEmployees as $emp) {
                        $classification = $this->classifyCargoLevel($emp->kargo_actual, $emp->cargo);
                        $formattedEmp = $this->formatEmployeeCard($emp, $classification['level'], $classification['role']);
                        $depDirectMembers[] = $formattedEmp;

                        if ($classification['level'] === 4 && !$depNode['leader']) {
                            $depNode['leader'] = $formattedEmp;
                            $depNode['xefes_departamentu'][] = $formattedEmp;
                        } elseif ($classification['level'] === 5) {
                            $depNode['xefes_seksaun'][] = $formattedEmp;
                        } else {
                            $depNode['staf'][] = $formattedEmp;
                        }
                    }

                    // Build Level 4 nodes (Secção cascade under Departamentu)
                    foreach ($dep->seccaos as $sec) {
                        $secNode = $this->createSeccaoNode($sec, $dep->naran, $dn->naran, $g->naran);

                        $secEmployees = $this->filterEmployeesForUnit($funcionarios, null, $dn->naran, $dep->naran, $sec->naran);
                        $secMembers = [];
                        foreach ($secEmployees as $emp) {
                            $classification = $this->classifyCargoLevel($emp->kargo_actual, $emp->cargo);
                            $formattedEmp = $this->formatEmployeeCard($emp, $classification['level'], $classification['role']);
                            $secMembers[] = $formattedEmp;

                            if ($classification['level'] === 5 && !$secNode['leader']) {
                                $secNode['leader'] = $formattedEmp;
                                $secNode['xefes_seksaun'][] = $formattedEmp;
                            } else {
                                $secNode['staf'][] = $formattedEmp;
                            }
                        }

                        // If secNode has no leader yet, pick first if available or xefes_seksaun
                        if (!$secNode['leader'] && !empty($secNode['xefes_seksaun'])) {
                            $secNode['leader'] = $secNode['xefes_seksaun'][0];
                        } elseif (!$secNode['leader'] && !empty($secMembers)) {
                            $secNode['leader'] = $secMembers[0];
                        }

                        $secNode['membros'] = $secMembers;
                        $secNode['total_funcionarios'] = count($secMembers);
                        $depNode['seccaos'][] = $secNode;
                    }

                    // Department total members: direct + child seccaos
                    $allDepMembers = $depDirectMembers;
                    foreach ($depNode['seccaos'] as $sc) {
                        foreach ($sc['membros'] as $sm) {
                            $allDepMembers[] = $sm;
                        }
                    }
                    $depNode['membros'] = $this->deduplicateEmployees($allDepMembers);

                    // If department leader not yet found, search in allDepMembers for level 4
                    if (!$depNode['leader']) {
                        foreach ($depNode['membros'] as $dm) {
                            if ($dm['level'] === 4) {
                                $depNode['leader'] = $dm;
                                break;
                            }
                        }
                    }

                    // Fallback: If department leader still not found, but department has members, select first member (Image 1 style)
                    if (!$depNode['leader'] && !empty($depNode['membros'])) {
                        $depNode['leader'] = $depNode['membros'][0];
                    }

                    $depNode['total_funcionarios'] = count($depNode['membros']);
                    $dnNode['departamentus'][] = $depNode;
                }

                // DN total members: direct + child departamentus
                $allDnMembers = $dnDirectMembers;
                foreach ($dnNode['departamentus'] as $dp) {
                    foreach ($dp['membros'] as $dpm) {
                        $allDnMembers[] = $dpm;
                    }
                }
                $dnNode['membros'] = $this->deduplicateEmployees($allDnMembers);

                // If DN leader not yet found, search in allDnMembers for level 2
                if (!$dnNode['leader']) {
                    foreach ($dnNode['membros'] as $dnm) {
                        if ($dnm['level'] <= 2) {
                            $dnNode['leader'] = $dnm;
                            break;
                        }
                    }
                }

                // Fallback: If DN leader still not found, but DN has direct members, select first direct member
                if (!$dnNode['leader'] && !empty($dnDirectMembers)) {
                    $dnNode['leader'] = $dnDirectMembers[0];
                }

                $dnNode['total_funcionarios'] = count($dnNode['membros']);
                $dgNode['diresoens_nacionais'][] = $dnNode;
            }

            // DG total members: direct + child diresoens nacionais
            $allDgMembers = $dgDirectMembers;
            foreach ($dgNode['diresoens_nacionais'] as $dnn) {
                foreach ($dnn['membros'] as $dnnm) {
                    $allDgMembers[] = $dnnm;
                }
            }
            $dgNode['membros'] = $this->deduplicateEmployees($allDgMembers);

            // If DG leader not yet found, search in allDgMembers for level 1 or 2 (Diretor Geral, Ministro, Chefe Gabinete, Inspector Geral)
            if (!$dgNode['leader']) {
                foreach ($dgNode['membros'] as $dgm) {
                    if ($dgm['level'] <= 2) {
                        $dgNode['leader'] = $dgm;
                        break;
                    }
                }
            }

            // Fallback: If DG leader still not found, but DG has direct members, select first direct member
            if (!$dgNode['leader'] && !empty($dgDirectMembers)) {
                $dgNode['leader'] = $dgDirectMembers[0];
            }

            $dgNode['total_funcionarios'] = count($dgNode['membros']);
            $tree[] = $dgNode;
        }

        // Process Unattached / Autonomous Directorates under "Gabinete / Diretu ba Ministériu"
        if ($unattachedDns->isNotEmpty()) {
            $unattachedGroup = [
                'id' => 'unattached_ministry',
                'level' => 1,
                'unit_type' => 'Gabinete / Órgaun Autónomu',
                'type_label' => 'DIRETU BA MINISTÉRIU',
                'codigo' => 'GAB-MIN',
                'naran' => 'Gabinete & Órgaun Autónomu (Diretu ba Ministériu)',
                'descricao' => 'Estrutura no Gabinete sira ne\'ebé responde direta ba Ministru ka Sekretáriu de Estadu.',
                'status' => 'Ativu',
                'leader' => null,
                'staf_diretu' => [],
                'membros' => [],
                'diresoens_nacionais' => [],
                'total_funcionarios' => 0
            ];

            foreach ($unattachedDns as $udn) {
                $dnNode = $this->createDnNode($udn, 'Diretu ba Ministériu');

                $dnEmployees = $this->filterEmployeesForUnit($funcionarios, null, $udn->naran, '');
                $dnDirectMembers = [];
                foreach ($dnEmployees as $emp) {
                    $classification = $this->classifyCargoLevel($emp->kargo_actual, $emp->cargo);
                    $formattedEmp = $this->formatEmployeeCard($emp, $classification['level'], $classification['role']);
                    $dnDirectMembers[] = $formattedEmp;

                    if ($classification['level'] <= 2 && !$dnNode['leader']) {
                        $dnNode['leader'] = $formattedEmp;
                    } else {
                        $dnNode['staf_diretu'][] = $formattedEmp;
                    }
                }

                foreach ($udn->departamentos as $dep) {
                    $depNode = $this->createDepNode($dep, $udn->naran, 'Diretu ba Ministériu');

                    // Find employees assigned directly to this Departamentu (without specific Secção)
                    $depEmployees = $this->filterEmployeesForUnit($funcionarios, null, $udn->naran, $dep->naran, '');
                    $depDirectMembers = [];
                    foreach ($depEmployees as $emp) {
                        $classification = $this->classifyCargoLevel($emp->kargo_actual, $emp->cargo);
                        $formattedEmp = $this->formatEmployeeCard($emp, $classification['level'], $classification['role']);
                        $depDirectMembers[] = $formattedEmp;

                        if ($classification['level'] === 4 && !$depNode['leader']) {
                            $depNode['leader'] = $formattedEmp;
                            $depNode['xefes_departamentu'][] = $formattedEmp;
                        } elseif ($classification['level'] === 5) {
                            $depNode['xefes_seksaun'][] = $formattedEmp;
                        } else {
                            $depNode['staf'][] = $formattedEmp;
                        }
                    }

                    // Build Level 4 nodes (Secção cascade under Departamentu)
                    foreach ($dep->seccaos as $sec) {
                        $secNode = $this->createSeccaoNode($sec, $dep->naran, $udn->naran, 'Diretu ba Ministériu');

                        $secEmployees = $this->filterEmployeesForUnit($funcionarios, null, $udn->naran, $dep->naran, $sec->naran);
                        $secMembers = [];
                        foreach ($secEmployees as $emp) {
                            $classification = $this->classifyCargoLevel($emp->kargo_actual, $emp->cargo);
                            $formattedEmp = $this->formatEmployeeCard($emp, $classification['level'], $classification['role']);
                            $secMembers[] = $formattedEmp;

                            if ($classification['level'] === 5 && !$secNode['leader']) {
                                $secNode['leader'] = $formattedEmp;
                                $secNode['xefes_seksaun'][] = $formattedEmp;
                            } else {
                                $secNode['staf'][] = $formattedEmp;
                            }
                        }

                        if (!$secNode['leader'] && !empty($secNode['xefes_seksaun'])) {
                            $secNode['leader'] = $secNode['xefes_seksaun'][0];
                        } elseif (!$secNode['leader'] && !empty($secMembers)) {
                            $secNode['leader'] = $secMembers[0];
                        }

                        $secNode['membros'] = $secMembers;
                        $secNode['total_funcionarios'] = count($secMembers);
                        $depNode['seccaos'][] = $secNode;
                    }

                    $allDepMembers = $depDirectMembers;
                    foreach ($depNode['seccaos'] as $sc) {
                        foreach ($sc['membros'] as $sm) {
                            $allDepMembers[] = $sm;
                        }
                    }
                    $depNode['membros'] = $this->deduplicateEmployees($allDepMembers);

                    if (!$depNode['leader']) {
                        foreach ($depNode['membros'] as $dm) {
                            if ($dm['level'] === 4) {
                                $depNode['leader'] = $dm;
                                break;
                            }
                        }
                    }

                    if (!$depNode['leader'] && !empty($depNode['membros'])) {
                        $depNode['leader'] = $depNode['membros'][0];
                    }

                    $depNode['total_funcionarios'] = count($depNode['membros']);
                    $dnNode['departamentus'][] = $depNode;
                }

                $allDnMembers = $dnDirectMembers;
                foreach ($dnNode['departamentus'] as $dp) {
                    foreach ($dp['membros'] as $dpm) {
                        $allDnMembers[] = $dpm;
                    }
                }
                $dnNode['membros'] = $this->deduplicateEmployees($allDnMembers);

                if (!$dnNode['leader']) {
                    foreach ($dnNode['membros'] as $dnm) {
                        if ($dnm['level'] <= 2) {
                            $dnNode['leader'] = $dnm;
                            break;
                        }
                    }
                }

                if (!$dnNode['leader'] && !empty($dnDirectMembers)) {
                    $dnNode['leader'] = $dnDirectMembers[0];
                }

                $dnNode['total_funcionarios'] = count($dnNode['membros']);
                $unattachedGroup['diresoens_nacionais'][] = $dnNode;
            }

            $allUgMembers = [];
            foreach ($unattachedGroup['diresoens_nacionais'] as $dnn) {
                foreach ($dnn['membros'] as $dnm) {
                    $allUgMembers[] = $dnm;
                }
            }
            $unattachedGroup['membros'] = $this->deduplicateEmployees($allUgMembers);
            $unattachedGroup['total_funcionarios'] = count($unattachedGroup['membros']);

            $tree[] = $unattachedGroup;
        }

        return [
            'updated_at' => $latestUpdate->format('d/m/Y H:i'),
            'total_nodes' => count($tree),
            'nodes' => $tree
        ];
    }

    /**
     * Create Level 1 DG node array.
     */
    private function createDgNode($dg)
    {
        return [
            'id' => $dg->id,
            'level' => 1,
            'unit_type' => 'Direção-Geral',
            'type_label' => 'DIRESAUN JERAL',
            'codigo' => $dg->codigo ?? 'DG',
            'naran' => $dg->naran,
            'descricao' => $dg->descricao,
            'status' => $dg->status,
            'leader' => null,
            'staf_diretu' => [],
            'membros' => [],
            'diresoens_nacionais' => [],
            'total_funcionarios' => 0
        ];
    }

    /**
     * Create Level 2 DN node array.
     */
    private function createDnNode($dn, $parentDgName)
    {
        return [
            'id' => $dn->id,
            'level' => 2,
            'unit_type' => 'Direção Nacional',
            'type_label' => 'DIRESAUN NASIONAL',
            'diresaun_geral_id' => $dn->diresaun_geral_id,
            'parent_dg' => $parentDgName,
            'codigo' => $dn->codigo ?? 'DN',
            'naran' => $dn->naran,
            'descricao' => $dn->descricao,
            'status' => $dn->status,
            'leader' => null,
            'staf_diretu' => [],
            'membros' => [],
            'departamentus' => [],
            'total_funcionarios' => 0
        ];
    }

    /**
     * Create Level 3 Departamentu node array.
     */
    private function createDepNode($dep, $parentDnName, $parentDgName)
    {
        return [
            'id' => $dep->id,
            'level' => 3,
            'unit_type' => 'Departamento',
            'type_label' => 'DEPARTAMENTU',
            'diresaun_nacional_id' => $dep->diresaun_nacional_id,
            'parent_dn' => $parentDnName,
            'parent_dg' => $parentDgName,
            'codigo' => $dep->codigo ?? 'DEP',
            'naran' => $dep->naran,
            'descricao' => $dep->descricao,
            'status' => $dep->status,
            'leader' => null,
            'xefes_departamentu' => [],
            'xefes_seksaun' => [],
            'staf' => [],
            'membros' => [],
            'seccaos' => [],
            'total_funcionarios' => 0
        ];
    }

    /**
     * Create Level 4 Secção node array.
     */
    private function createSeccaoNode($sec, $parentDepName, $parentDnName, $parentDgName)
    {
        return [
            'id' => $sec->id,
            'level' => 4,
            'unit_type' => 'Secção',
            'type_label' => 'SECCAO',
            'departamento_id' => $sec->departamento_id,
            'parent_dep' => $parentDepName,
            'parent_dn' => $parentDnName,
            'parent_dg' => $parentDgName,
            'codigo' => $sec->codigo ?? 'SEC',
            'naran' => $sec->naran,
            'descricao' => $sec->descricao,
            'status' => $sec->status,
            'leader' => null,
            'xefes_seksaun' => [],
            'staf' => [],
            'membros' => [],
            'total_funcionarios' => 0
        ];
    }

    /**
     * Deduplicate employees by ID.
     */
    private function deduplicateEmployees(array $employees): array
    {
        $seen = [];
        $unique = [];
        foreach ($employees as $emp) {
            $id = $emp['id'] ?? null;
            if ($id && !isset($seen[$id])) {
                $seen[$id] = true;
                $unique[] = $emp;
            } elseif (!$id) {
                $unique[] = $emp;
            }
        }
        return $unique;
    }

    /**
     * Classify employee into organizational hierarchy level based on kargo_actual and cargo strings.
     * Prioritizes kargo_actual dropdown field as requested.
     */
    private function classifyCargoLevel($kargoActual, $cargo = null)
    {
        $ka = mb_strtolower(trim($kargoActual ?? ''));
        $cg = mb_strtolower(trim($cargo ?? ''));

        // 1. If kargo_actual is provided, prioritize it
        if (!empty($ka) && $ka !== 'sem cargo' && $ka !== 'seluk') {
            // Level 1: Ministro / Diretor Geral / Inspector Geral
            if (str_contains($ka, 'ministro') ||
                str_contains($ka, 'ministra') ||
                str_contains($ka, 'vice-ministro')) {
                return ['level' => 1, 'role' => 'Ministro (a)'];
            }

            if ((str_contains($ka, 'inspector (a) geral') && !str_contains($ka, 'sub')) ||
                (str_contains($ka, 'inspector geral') && !str_contains($ka, 'sub')) ||
                (str_contains($ka, 'inspector-geral') && !str_contains($ka, 'sub')) ||
                (str_contains($ka, 'inspektór jerál') && !str_contains($ka, 'sub'))) {
                return ['level' => 1, 'role' => 'Inspector (a) Geral'];
            }

            if (str_contains($ka, 'diretor (a) geral') ||
                str_contains($ka, 'diretor geral') ||
                str_contains($ka, 'director geral') ||
                str_contains($ka, 'director-geral') ||
                str_contains($ka, 'directora geral') ||
                str_contains($ka, 'diretór jerál')) {
                return ['level' => 1, 'role' => 'Diresaun Geral'];
            }

            // Level 2: Diretor Nacional / Sub Inspector Geral / Chefe Gabinete
            if (str_contains($ka, 'sub inspector') ||
                str_contains($ka, 'sub-inspector')) {
                return ['level' => 2, 'role' => 'Sub Inspector (a) Geral'];
            }

            if (str_contains($ka, 'chefe gabinete') ||
                str_contains($ka, 'chefe de gabinete') ||
                str_contains($ka, 'xefe gabinete')) {
                return ['level' => 2, 'role' => 'Chefe Gabinete'];
            }

            if (str_contains($ka, 'diretor (a) distrital') ||
                str_contains($ka, 'diretor distrital')) {
                return ['level' => 2, 'role' => 'Diretor (a) Distrital'];
            }

            if (str_contains($ka, 'diretor (a) nacional') ||
                str_contains($ka, 'diretor nacional (a)') ||
                str_contains($ka, 'diretor nacional') ||
                str_contains($ka, 'director nacional') ||
                str_contains($ka, 'directora nacional') ||
                str_contains($ka, 'diretór nasionál')) {
                return ['level' => 2, 'role' => 'Diresaun Nasional'];
            }

            // Level 4: Chefe Departamento
            if (str_contains($ka, 'chefe departamento') ||
                str_contains($ka, 'chefe de departamento') ||
                str_contains($ka, 'xefe departamentu')) {
                return ['level' => 4, 'role' => 'Departamentu'];
            }

            // Level 5: Chefe Secção
            if (str_contains($ka, 'chefe seccao') ||
                str_contains($ka, 'chefe de seccao') ||
                str_contains($ka, 'chefe secção') ||
                str_contains($ka, 'chefe de secção') ||
                str_contains($ka, 'xefe seksaun') ||
                str_contains($ka, 'xefe seccao')) {
                return ['level' => 5, 'role' => 'Secção'];
            }

            // Level 6: Other specific title from kargo_actual -> role is 'User' (matching Image 1 & 2)
            return ['level' => 6, 'role' => 'User'];
        }

        // 2. Fallback to cargo if kargo_actual is empty or "Sem Cargo"
        if (!empty($cg)) {
            if (str_contains($cg, 'ministro') || str_contains($cg, 'ministra')) {
                return ['level' => 1, 'role' => 'Ministro (a)'];
            }
            if ((str_contains($cg, 'inspector-geral') && !str_contains($cg, 'sub')) ||
                (str_contains($cg, 'inspektór jerál') && !str_contains($cg, 'sub')) ||
                (str_contains($cg, 'inspector geral') && !str_contains($cg, 'sub'))) {
                return ['level' => 1, 'role' => 'Inspector (a) Geral'];
            }
            if (str_contains($cg, 'diretor geral') ||
                str_contains($cg, 'director geral') ||
                str_contains($cg, 'director-geral') ||
                str_contains($cg, 'directora geral') ||
                str_contains($cg, 'diretór jerál')) {
                return ['level' => 1, 'role' => 'Diresaun Geral'];
            }

            if (str_contains($cg, 'sub-inspector') || str_contains($cg, 'sub inspector')) {
                return ['level' => 2, 'role' => 'Sub Inspector (a) Geral'];
            }
            if (str_contains($cg, 'chefe gabinete') || str_contains($cg, 'chefe do gabinete') || str_contains($cg, 'xefe gabinete')) {
                return ['level' => 2, 'role' => 'Chefe Gabinete'];
            }
            if (str_contains($cg, 'diretor nacional') ||
                str_contains($cg, 'directora nacional') ||
                str_contains($cg, 'director nacional') ||
                str_contains($cg, 'diretór nasionál')) {
                return ['level' => 2, 'role' => 'Diresaun Nasional'];
            }

            if (str_contains($cg, 'chefe de departamento') ||
                str_contains($cg, 'xefe departamentu') ||
                str_contains($cg, 'chefe departamento') ||
                str_contains($cg, 'chefe dep') ||
                str_contains($cg, 'xefe dep')) {
                return ['level' => 4, 'role' => 'Departamentu'];
            }

            if (str_contains($cg, 'chefe de secção') ||
                str_contains($cg, 'chefe de seccao') ||
                str_contains($cg, 'xefe seksaun') ||
                str_contains($cg, 'xefe seccao') ||
                str_contains($cg, 'chefe secção') ||
                str_contains($cg, 'chefe seccão')) {
                return ['level' => 5, 'role' => 'Secção'];
            }

            return ['level' => 6, 'role' => 'User'];
        }

        return ['level' => 6, 'role' => 'User'];
    }

    /**
     * Filter employee collection matching unit strings with robust fuzzy and substring matching.
     */
    private function filterEmployeesForUnit($employees, $dgName = null, $dnName = null, $depName = null, $secName = null)
    {
        return $employees->filter(function ($emp) use ($dgName, $dnName, $depName, $secName) {
            // If matching Secção
            if ($secName !== null && $secName !== '') {
                if (empty($emp->seccao)) return false;
                return $this->namesMatch($emp->seccao, $secName);
            }

            // If matching Departamentu
            if ($depName !== null && $depName !== '') {
                if (empty($emp->departamento)) return false;
                $matchesDep = $this->namesMatch($emp->departamento, $depName);
                if (!$matchesDep) return false;

                // If secName was explicitly passed as empty string '', only take employees with no seccao
                if ($secName === '') {
                    return empty($emp->seccao);
                }
                return true;
            }

            // If matching Diresaun Nasionál (without department or all)
            if ($dnName !== null) {
                if (empty($emp->diresaun_nacional)) return false;
                $matchesDn = $this->namesMatch($emp->diresaun_nacional, $dnName);
                if (!$matchesDn) return false;

                // If depName was explicitly passed as empty string '', only take employees with no department
                if ($depName === '') {
                    return empty($emp->departamento);
                }
                return true;
            }

            // If matching Diresaun Jerál directly (without DN)
            if ($dgName !== null) {
                if (!empty($emp->diresaun_geral) && $this->namesMatch($emp->diresaun_geral, $dgName)) {
                    return empty($emp->diresaun_nacional);
                }
                return false;
            }

            return false;
        });
    }

    /**
     * Check if two unit names match (accounting for acronyms, accents, and whitespace).
     */
    private function namesMatch($name1, $name2)
    {
        if (empty($name1) || empty($name2)) return false;

        $normalize = function($str) {
            $s = mb_strtolower(trim($str));
            $s = preg_replace('/\s*\(.*?\)\s*/', '', $s);
            $s = str_replace(['ã', 'á', 'à', 'â', 'ä'], 'a', $s);
            $s = str_replace(['é', 'ê', 'è', 'ë'], 'e', $s);
            $s = str_replace(['í', 'ì', 'ï'], 'i', $s);
            $s = str_replace(['ó', 'õ', 'ô', 'ò', 'ö'], 'o', $s);
            $s = str_replace(['ú', 'ù', 'ü'], 'u', $s);
            $s = str_replace(['ç'], 'c', $s);
            $s = str_replace(['cc'], 'c', $s);
            $s = preg_replace('/[^a-z0-9]/', '', $s);
            return $s;
        };

        $c1 = $normalize($name1);
        $c2 = $normalize($name2);

        if ($c1 === $c2) return true;
        if (!empty($c1) && !empty($c2) && (str_contains($c1, $c2) || str_contains($c2, $c1))) {
            return true;
        }

        return false;
    }

    /**
     * Format employee record into standardized card data array.
     */
    private function formatEmployeeCard($emp, $level, $roleLabel)
    {
        $fullName = ($emp->titlu ? $emp->titlu . ' ' : '') . $emp->naran_kompletu . ($emp->apalido ? ' (' . $emp->apalido . ')' : '');

        $photoUrl = null;
        if (!empty($emp->fotografia)) {
            $foto = trim($emp->fotografia);
            if (str_starts_with($foto, 'http://') || str_starts_with($foto, 'https://')) {
                $photoUrl = $foto;
            } else {
                $cleanPath = ltrim(str_replace('\\', '/', $foto), '/');
                $photoUrl = asset($cleanPath);
            }
        }

        $cargoDisplay = !empty($emp->kargo_actual) && $emp->kargo_actual !== 'Sem Cargo' && $emp->kargo_actual !== 'Seluk'
            ? $emp->kargo_actual
            : (!empty($emp->cargo) ? $emp->cargo : $roleLabel);

        return [
            'id' => $emp->id,
            'numero_id' => $emp->numero_id,
            'naran_kompletu' => $emp->naran_kompletu,
            'naran_formatadu' => $fullName,
            'kargo_actual' => $emp->kargo_actual,
            'cargo' => $emp->cargo,
            'cargo_display' => $cargoDisplay,
            'role_label' => $roleLabel,
            'level' => $level,
            'fotografia' => $photoUrl,
            'sexo' => $emp->sexo,
            'email' => $emp->email,
            'numero_mobile' => $emp->numero_mobile,
            'grau' => $emp->grau,
            'escalao' => $emp->escalao,
            'initials' => $this->getInitials($emp->naran_kompletu),
            'profile_url' => route('funcionarios.show', $emp->id)
        ];
    }

    /**
     * Get two-letter initials for avatar badge.
     */
    private function getInitials($name)
    {
        $parts = explode(' ', trim($name ?? ''));
        if (count($parts) >= 2) {
            return strtoupper(mb_substr($parts[0], 0, 1) . mb_substr($parts[count($parts) - 1], 0, 1));
        }
        return strtoupper(mb_substr($name ?? 'F', 0, 2));
    }
}
