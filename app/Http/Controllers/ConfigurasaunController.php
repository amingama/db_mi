<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DiresaunGeral;
use App\Models\DiresaunNacional;
use App\Models\Departamento;
use App\Models\Seccao;
use App\Models\Municipio;
use App\Models\Posto;
use App\Models\Suco;
use App\Models\Aldeia;
use Illuminate\Support\Facades\File;

class ConfigurasaunController extends Controller
{
    // =========================================================================
    // 0. DIRESAUN JERÁL (DIREÇÃO-GERAL / GABINETE)
    // =========================================================================
    public function diresaunGeralIndex(Request $request)
    {
        $search = $request->input('search');
        $query = DiresaunGeral::withCount('diresoesNacionais')->orderBy('naran', 'asc');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('naran', 'like', "%{$search}%")
                  ->orWhere('codigo', 'like', "%{$search}%")
                  ->orWhere('descricao', 'like', "%{$search}%");
            });
        }

        $diresoensGerais = $query->paginate(20)->withQueryString();
        return view('configurasaun.diresaun_geral.index', compact('diresoensGerais', 'search'));
    }

    public function diresaunGeralStore(Request $request)
    {
        $validated = $request->validate([
            'naran' => 'required|string|max:255',
            'codigo' => 'nullable|string|max:50',
            'descricao' => 'nullable|string',
            'status' => 'required|in:Ativu,Inativu',
        ]);

        DiresaunGeral::create($validated);
        $this->syncOrgJson();

        return redirect()->route('config.diresaun_geral.index')->with('success', 'Diresaun Jerál foun konsege rejistu ho susesu!');
    }

    public function diresaunGeralUpdate(Request $request, $id)
    {
        $dg = DiresaunGeral::findOrFail($id);

        $validated = $request->validate([
            'naran' => 'required|string|max:255',
            'codigo' => 'nullable|string|max:50',
            'descricao' => 'nullable|string',
            'status' => 'required|in:Ativu,Inativu',
        ]);

        $dg->update($validated);
        $this->syncOrgJson();

        return redirect()->route('config.diresaun_geral.index')->with('success', 'Dadus Diresaun Jerál konsege atualiza!');
    }

    public function diresaunGeralDestroy($id)
    {
        $dg = DiresaunGeral::findOrFail($id);
        $dg->delete();
        $this->syncOrgJson();

        return redirect()->route('config.diresaun_geral.index')->with('success', 'Diresaun Jerál konsege hamoos!');
    }

    // =========================================================================
    // 1. DIRESAUN NASIONÁL (Cascade under Diresaun Jerál)
    // =========================================================================
    public function diresaunIndex(Request $request)
    {
        $geralId = $request->input('diresaun_geral_id');
        $search = $request->input('search');

        $query = DiresaunNacional::with(['diresaunGeral'])->withCount('departamentos')->orderBy('naran', 'asc');

        if ($geralId) {
            $query->where('diresaun_geral_id', $geralId);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('naran', 'like', "%{$search}%")
                  ->orWhere('codigo', 'like', "%{$search}%")
                  ->orWhere('descricao', 'like', "%{$search}%")
                  ->orWhereHas('diresaunGeral', function ($gq) use ($search) {
                      $gq->where('naran', 'like', "%{$search}%");
                  });
            });
        }

        $diresoens = $query->paginate(20)->withQueryString();
        $allDiresoensGerais = DiresaunGeral::where('status', 'Ativu')->orderBy('naran', 'asc')->get();

        return view('configurasaun.diresaun.index', compact('diresoens', 'allDiresoensGerais', 'geralId', 'search'));
    }

    public function diresaunStore(Request $request)
    {
        $validated = $request->validate([
            'diresaun_geral_id' => 'nullable|exists:diresaun_gerals,id',
            'naran' => 'required|string|max:255',
            'codigo' => 'nullable|string|max:50',
            'descricao' => 'nullable|string',
            'status' => 'required|in:Ativu,Inativu',
        ]);

        DiresaunNacional::create($validated);
        $this->syncOrgJson();

        return redirect()->route('config.diresaun.index')->with('success', 'Diresaun Nasionál foun konsege rejistu ho susesu!');
    }

    public function diresaunUpdate(Request $request, $id)
    {
        $diresaun = DiresaunNacional::findOrFail($id);

        $validated = $request->validate([
            'diresaun_geral_id' => 'nullable|exists:diresaun_gerals,id',
            'naran' => 'required|string|max:255',
            'codigo' => 'nullable|string|max:50',
            'descricao' => 'nullable|string',
            'status' => 'required|in:Ativu,Inativu',
        ]);

        $diresaun->update($validated);
        $this->syncOrgJson();

        return redirect()->route('config.diresaun.index')->with('success', 'Dadus Diresaun Nasionál konsege atualiza!');
    }

    public function diresaunDestroy($id)
    {
        $diresaun = DiresaunNacional::findOrFail($id);
        $diresaun->delete();
        $this->syncOrgJson();

        return redirect()->route('config.diresaun.index')->with('success', 'Diresaun Nasionál no departamentu sira konsege hamoos!');
    }

    // =========================================================================
    // 2. DEPARTAMENTU (Cascade with Diresaun Nasionál)
    // =========================================================================
    public function departamentuIndex(Request $request)
    {
        $diresaunId = $request->input('diresaun_id');
        $search = $request->input('search');

        $query = Departamento::with('diresaunNacional.diresaunGeral')->orderBy('naran', 'asc');

        if ($diresaunId) {
            $query->where('diresaun_nacional_id', $diresaunId);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('naran', 'like', "%{$search}%")
                  ->orWhere('codigo', 'like', "%{$search}%")
                  ->orWhereHas('diresaunNacional', function ($dq) use ($search) {
                      $dq->where('naran', 'like', "%{$search}%");
                  });
            });
        }

        $departamentos = $query->paginate(20)->withQueryString();
        $allDiresoens = DiresaunNacional::with('diresaunGeral')->where('status', 'Ativu')->orderBy('naran', 'asc')->get();
        $allDiresoensGerais = DiresaunGeral::where('status', 'Ativu')->orderBy('naran', 'asc')->get();

        return view('configurasaun.departamentu.index', compact('departamentos', 'allDiresoens', 'allDiresoensGerais', 'diresaunId', 'search'));
    }

    public function departamentuStore(Request $request)
    {
        $validated = $request->validate([
            'diresaun_nacional_id' => 'required|exists:diresaun_nacionals,id',
            'naran' => 'required|string|max:255',
            'codigo' => 'nullable|string|max:50',
            'descricao' => 'nullable|string',
            'status' => 'required|in:Ativu,Inativu',
        ]);

        Departamento::create($validated);
        $this->syncOrgJson();

        return redirect()->route('config.departamentu.index', ['diresaun_id' => $validated['diresaun_nacional_id']])
            ->with('success', 'Departamentu foun konsege rejistu!');
    }

    public function departamentuUpdate(Request $request, $id)
    {
        $dep = Departamento::findOrFail($id);

        $validated = $request->validate([
            'diresaun_nacional_id' => 'required|exists:diresaun_nacionals,id',
            'naran' => 'required|string|max:255',
            'codigo' => 'nullable|string|max:50',
            'descricao' => 'nullable|string',
            'status' => 'required|in:Ativu,Inativu',
        ]);

        $dep->update($validated);
        $this->syncOrgJson();

        return redirect()->route('config.departamentu.index', ['diresaun_id' => $validated['diresaun_nacional_id']])
            ->with('success', 'Dadus Departamentu konsege atualiza!');
    }

    public function departamentuDestroy($id)
    {
        $dep = Departamento::findOrFail($id);
        $diresaunId = $dep->diresaun_nacional_id;
        $dep->delete();
        $this->syncOrgJson();

        return redirect()->route('config.departamentu.index', ['diresaun_id' => $diresaunId])
            ->with('success', 'Departamentu konsege hamoos!');
    }

    // =========================================================================
    // 2b. SECÇÃO / SECCAO (Cascade under Departamentu)
    // =========================================================================
    public function seccaoIndex(Request $request)
    {
        $departamentoId = $request->input('departamento_id');
        $diresaunId = $request->input('diresaun_id');
        $geralId = $request->input('geral_id');
        $search = $request->input('search');

        $query = Seccao::with('departamento.diresaunNacional.diresaunGeral')->orderBy('naran', 'asc');

        if ($departamentoId) {
            $query->where('departamento_id', $departamentoId);
        } elseif ($diresaunId) {
            $query->whereHas('departamento', function ($dq) use ($diresaunId) {
                $dq->where('diresaun_nacional_id', $diresaunId);
            });
        } elseif ($geralId) {
            $query->whereHas('departamento.diresaunNacional', function ($nq) use ($geralId) {
                $nq->where('diresaun_geral_id', $geralId);
            });
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('naran', 'like', "%{$search}%")
                  ->orWhere('codigo', 'like', "%{$search}%")
                  ->orWhereHas('departamento', function ($depQ) use ($search) {
                      $depQ->where('naran', 'like', "%{$search}%");
                  });
            });
        }

        $seccaos = $query->paginate(20)->withQueryString();

        $allDepartamentos = Departamento::with('diresaunNacional.diresaunGeral')->where('status', 'Ativu')->orderBy('naran', 'asc')->get();
        $allDiresoens = DiresaunNacional::with('diresaunGeral')->where('status', 'Ativu')->orderBy('naran', 'asc')->get();
        $allDiresoensGerais = DiresaunGeral::where('status', 'Ativu')->orderBy('naran', 'asc')->get();

        return view('configurasaun.seccao.index', compact(
            'seccaos',
            'allDepartamentos',
            'allDiresoens',
            'allDiresoensGerais',
            'departamentoId',
            'diresaunId',
            'geralId',
            'search'
        ));
    }

    public function seccaoStore(Request $request)
    {
        $validated = $request->validate([
            'departamento_id' => 'required|exists:departamentos,id',
            'naran' => 'required|string|max:255',
            'codigo' => 'nullable|string|max:50',
            'descricao' => 'nullable|string',
            'status' => 'required|in:Ativu,Inativu',
        ]);

        Seccao::create($validated);
        $this->syncOrgJson();

        return redirect()->route('config.seccao.index', ['departamento_id' => $validated['departamento_id']])
            ->with('success', 'Secção foun konsege rejistu ho susesu!');
    }

    public function seccaoUpdate(Request $request, $id)
    {
        $sec = Seccao::findOrFail($id);

        $validated = $request->validate([
            'departamento_id' => 'required|exists:departamentos,id',
            'naran' => 'required|string|max:255',
            'codigo' => 'nullable|string|max:50',
            'descricao' => 'nullable|string',
            'status' => 'required|in:Ativu,Inativu',
        ]);

        $sec->update($validated);
        $this->syncOrgJson();

        return redirect()->route('config.seccao.index', ['departamento_id' => $validated['departamento_id']])
            ->with('success', 'Dadus Secção konsege atualiza!');
    }

    public function seccaoDestroy($id)
    {
        $sec = Seccao::findOrFail($id);
        $depId = $sec->departamento_id;
        $sec->delete();
        $this->syncOrgJson();

        return redirect()->route('config.seccao.index', ['departamento_id' => $depId])
            ->with('success', 'Secção konsege hamoos!');
    }

    // =========================================================================
    // 3. MUNISÍPIU
    // =========================================================================
    public function municipioIndex(Request $request)
    {
        $search = $request->input('search');
        $query = Municipio::withCount('postos')->orderBy('naran', 'asc');

        if ($search) {
            $query->where('naran', 'like', "%{$search}%")
                  ->orWhere('codigo', 'like', "%{$search}%");
        }

        $municipios = $query->paginate(20)->withQueryString();
        return view('configurasaun.municipio.index', compact('municipios', 'search'));
    }

    public function municipioStore(Request $request)
    {
        $validated = $request->validate([
            'naran' => 'required|string|max:255|unique:municipios,naran',
            'codigo' => 'nullable|string|max:50',
        ]);

        $validated['naran'] = strtoupper(trim($validated['naran']));
        Municipio::create($validated);
        $this->syncGeoJson();

        return redirect()->route('config.municipio.index')->with('success', 'Munisípiu foun konsege rejistu!');
    }

    public function municipioUpdate(Request $request, $id)
    {
        $municipio = Municipio::findOrFail($id);

        $validated = $request->validate([
            'naran' => 'required|string|max:255|unique:municipios,naran,' . $id,
            'codigo' => 'nullable|string|max:50',
        ]);

        $validated['naran'] = strtoupper(trim($validated['naran']));
        $municipio->update($validated);
        $this->syncGeoJson();

        return redirect()->route('config.municipio.index')->with('success', 'Dadus Munisípiu konsege atualiza!');
    }

    public function municipioDestroy($id)
    {
        $municipio = Municipio::findOrFail($id);
        $municipio->delete();
        $this->syncGeoJson();

        return redirect()->route('config.municipio.index')->with('success', 'Munisípiu no nia postu/suku sira konsege hamoos!');
    }

    // =========================================================================
    // 4. POSTU ADMINISTRATIVU (Cascade with Munisípiu)
    // =========================================================================
    public function postoIndex(Request $request)
    {
        $municipioId = $request->input('municipio_id');
        $search = $request->input('search');

        $query = Posto::with('municipio')->withCount('sucos')->orderBy('naran', 'asc');

        if ($municipioId) {
            $query->where('municipio_id', $municipioId);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('naran', 'like', "%{$search}%")
                  ->orWhere('codigo', 'like', "%{$search}%")
                  ->orWhereHas('municipio', function ($mq) use ($search) {
                      $mq->where('naran', 'like', "%{$search}%");
                  });
            });
        }

        $postos = $query->paginate(20)->withQueryString();
        $allMunicipios = Municipio::orderBy('naran', 'asc')->get();

        return view('configurasaun.posto.index', compact('postos', 'allMunicipios', 'municipioId', 'search'));
    }

    public function postoStore(Request $request)
    {
        $validated = $request->validate([
            'municipio_id' => 'required|exists:municipios,id',
            'naran' => 'required|string|max:255',
            'codigo' => 'nullable|string|max:50',
        ]);

        $validated['naran'] = strtoupper(trim($validated['naran']));
        Posto::create($validated);
        $this->syncGeoJson();

        return redirect()->route('config.posto.index', ['municipio_id' => $validated['municipio_id']])
            ->with('success', 'Postu Administrativu foun konsege rejistu!');
    }

    public function postoUpdate(Request $request, $id)
    {
        $posto = Posto::findOrFail($id);

        $validated = $request->validate([
            'municipio_id' => 'required|exists:municipios,id',
            'naran' => 'required|string|max:255',
            'codigo' => 'nullable|string|max:50',
        ]);

        $validated['naran'] = strtoupper(trim($validated['naran']));
        $posto->update($validated);
        $this->syncGeoJson();

        return redirect()->route('config.posto.index', ['municipio_id' => $validated['municipio_id']])
            ->with('success', 'Dadus Postu Administrativu konsege atualiza!');
    }

    public function postoDestroy($id)
    {
        $posto = Posto::findOrFail($id);
        $municipioId = $posto->municipio_id;
        $posto->delete();
        $this->syncGeoJson();

        return redirect()->route('config.posto.index', ['municipio_id' => $municipioId])
            ->with('success', 'Postu Administrativu konsege hamoos!');
    }

    // =========================================================================
    // 5. SUKU (Cascade with Postu Administrativu)
    // =========================================================================
    public function sucoIndex(Request $request)
    {
        $municipioId = $request->input('municipio_id');
        $postoId = $request->input('posto_id');
        $search = $request->input('search');

        $query = Suco::with(['posto.municipio'])->withCount('aldeias')->orderBy('naran', 'asc');

        if ($postoId) {
            $query->where('posto_id', $postoId);
        } elseif ($municipioId) {
            $query->whereHas('posto', function ($pq) use ($municipioId) {
                $pq->where('municipio_id', $municipioId);
            });
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('naran', 'like', "%{$search}%")
                  ->orWhere('codigo', 'like', "%{$search}%")
                  ->orWhereHas('posto', function ($pq) use ($search) {
                      $pq->where('naran', 'like', "%{$search}%")
                         ->orWhereHas('municipio', function ($mq) use ($search) {
                             $mq->where('naran', 'like', "%{$search}%");
                         });
                  });
            });
        }

        $sucos = $query->paginate(25)->withQueryString();
        $allMunicipios = Municipio::orderBy('naran', 'asc')->get();
        $allPostos = Posto::orderBy('naran', 'asc')->get(['id', 'municipio_id', 'naran']);
        $filterPostos = $municipioId ? Posto::where('municipio_id', $municipioId)->orderBy('naran', 'asc')->get() : collect();

        return view('configurasaun.suco.index', compact('sucos', 'allMunicipios', 'allPostos', 'filterPostos', 'municipioId', 'postoId', 'search'));
    }

    public function sucoStore(Request $request)
    {
        $validated = $request->validate([
            'posto_id' => 'required|exists:postos,id',
            'naran' => 'required|string|max:255',
            'codigo' => 'nullable|string|max:50',
        ]);

        $validated['naran'] = strtoupper(trim($validated['naran']));
        Suco::create($validated);
        $this->syncGeoJson();

        return redirect()->route('config.suco.index', ['posto_id' => $validated['posto_id']])
            ->with('success', 'Suku foun konsege rejistu!');
    }

    public function sucoUpdate(Request $request, $id)
    {
        $suco = Suco::findOrFail($id);

        $validated = $request->validate([
            'posto_id' => 'required|exists:postos,id',
            'naran' => 'required|string|max:255',
            'codigo' => 'nullable|string|max:50',
        ]);

        $validated['naran'] = strtoupper(trim($validated['naran']));
        $suco->update($validated);
        $this->syncGeoJson();

        return redirect()->route('config.suco.index', ['posto_id' => $validated['posto_id']])
            ->with('success', 'Dadus Suku konsege atualiza!');
    }

    public function sucoDestroy($id)
    {
        $suco = Suco::findOrFail($id);
        $postoId = $suco->posto_id;
        $suco->delete();
        $this->syncGeoJson();

        return redirect()->route('config.suco.index', ['posto_id' => $postoId])
            ->with('success', 'Suku konsege hamoos!');
    }

    // =========================================================================
    // 6. ALDEIA (Cascade with Suku)
    // =========================================================================
    public function aldeiaIndex(Request $request)
    {
        $municipioId = $request->input('municipio_id');
        $postoId = $request->input('posto_id');
        $sucoId = $request->input('suco_id');
        $search = $request->input('search');

        $query = Aldeia::with(['suco.posto.municipio'])->orderBy('naran', 'asc');

        if ($sucoId) {
            $query->where('suco_id', $sucoId);
        } elseif ($postoId) {
            $query->whereHas('suco', function ($sq) use ($postoId) {
                $sq->where('posto_id', $postoId);
            });
        } elseif ($municipioId) {
            $query->whereHas('suco.posto', function ($pq) use ($municipioId) {
                $pq->where('municipio_id', $municipioId);
            });
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('naran', 'like', "%{$search}%")
                  ->orWhere('codigo', 'like', "%{$search}%")
                  ->orWhereHas('suco', function ($sq) use ($search) {
                      $sq->where('naran', 'like', "%{$search}%");
                  });
            });
        }

        $aldeias = $query->paginate(30)->withQueryString();
        $allMunicipios = Municipio::orderBy('naran', 'asc')->get();
        $allPostos = Posto::orderBy('naran', 'asc')->get(['id', 'municipio_id', 'naran']);
        $allSucos = Suco::orderBy('naran', 'asc')->get(['id', 'posto_id', 'naran']);
        $filterPostos = $municipioId ? Posto::where('municipio_id', $municipioId)->orderBy('naran', 'asc')->get() : collect();
        $filterSucos = $postoId ? Suco::where('posto_id', $postoId)->orderBy('naran', 'asc')->get() : collect();

        return view('configurasaun.aldeia.index', compact(
            'aldeias', 'allMunicipios', 'allPostos', 'allSucos', 'filterPostos', 'filterSucos',
            'municipioId', 'postoId', 'sucoId', 'search'
        ));
    }

    public function aldeiaStore(Request $request)
    {
        $validated = $request->validate([
            'suco_id' => 'required|exists:sucos,id',
            'naran' => 'required|string|max:255',
            'codigo' => 'nullable|string|max:50',
        ]);

        $validated['naran'] = strtoupper(trim($validated['naran']));
        Aldeia::create($validated);
        $this->syncGeoJson();

        return redirect()->route('config.aldeia.index', ['suco_id' => $validated['suco_id']])
            ->with('success', 'Aldeia foun konsege rejistu!');
    }

    public function aldeiaUpdate(Request $request, $id)
    {
        $aldeia = Aldeia::findOrFail($id);

        $validated = $request->validate([
            'suco_id' => 'required|exists:sucos,id',
            'naran' => 'required|string|max:255',
            'codigo' => 'nullable|string|max:50',
        ]);

        $validated['naran'] = strtoupper(trim($validated['naran']));
        $aldeia->update($validated);
        $this->syncGeoJson();

        return redirect()->route('config.aldeia.index', ['suco_id' => $validated['suco_id']])
            ->with('success', 'Dadus Aldeia konsege atualiza!');
    }

    public function aldeiaDestroy($id)
    {
        $aldeia = Aldeia::findOrFail($id);
        $sucoId = $aldeia->suco_id;
        $aldeia->delete();
        $this->syncGeoJson();

        return redirect()->route('config.aldeia.index', ['suco_id' => $sucoId])
            ->with('success', 'Aldeia konsege hamoos!');
    }

    // =========================================================================
    // AJAX CASCADE HELPERS
    // =========================================================================
    public function getDiresoensByGeral($geralId)
    {
        $diresoens = DiresaunNacional::where('diresaun_geral_id', $geralId)->where('status', 'Ativu')->orderBy('naran', 'asc')->get(['id', 'naran']);
        return response()->json($diresoens);
    }

    public function getDepartamentosByDiresaun($diresaunId)
    {
        $departamentos = Departamento::where('diresaun_nacional_id', $diresaunId)->where('status', 'Ativu')->orderBy('naran', 'asc')->get(['id', 'naran']);
        return response()->json($departamentos);
    }

    public function getSeccaosByDepartamento($departamentoId)
    {
        if (is_numeric($departamentoId)) {
            $seccaos = Seccao::where('departamento_id', $departamentoId)
                ->where('status', 'Ativu')
                ->orderBy('naran', 'asc')
                ->get(['id', 'naran']);
        } else {
            $seccaos = Seccao::whereHas('departamento', function ($q) use ($departamentoId) {
                $q->where('naran', $departamentoId);
            })->where('status', 'Ativu')->orderBy('naran', 'asc')->get(['id', 'naran']);
        }

        return response()->json($seccaos);
    }

    public function getPostosByMunicipio($municipioId)
    {
        $postos = Posto::where('municipio_id', $municipioId)->orderBy('naran', 'asc')->get(['id', 'naran']);
        return response()->json($postos);
    }

    public function getSucosByPosto($postoId)
    {
        $sucos = Suco::where('posto_id', $postoId)->orderBy('naran', 'asc')->get(['id', 'naran']);
        return response()->json($sucos);
    }

    public function getAldeiasBySuco($sucoId)
    {
        $aldeias = Aldeia::where('suco_id', $sucoId)->orderBy('naran', 'asc')->get(['id', 'naran']);
        return response()->json($aldeias);
    }

    // =========================================================================
    // JSON CACHE SYNC HELPERS
    // =========================================================================
    private function syncOrgJson()
    {
        try {
            // Full 3-level tree: Diresaun Jerál -> Diresaun Nasionál -> Departamentu
            $gerais = DiresaunGeral::with(['diresoesNacionais' => function ($nq) {
                $nq->where('status', 'Ativu')->orderBy('naran', 'asc')
                   ->with(['departamentos' => function ($dq) {
                       $dq->where('status', 'Ativu')->orderBy('naran', 'asc');
                   }]);
            }])->where('status', 'Ativu')->orderBy('naran', 'asc')->get();

            $fullOrgTree = [];
            $dnFlatMap = [];

            foreach ($gerais as $g) {
                $gNaran = $g->naran;
                $fullOrgTree[$gNaran] = [];

                foreach ($g->diresoesNacionais as $dn) {
                    $dnNaran = $dn->naran;
                    $deps = $dn->departamentos->pluck('naran')->toArray();
                    $fullOrgTree[$gNaran][$dnNaran] = $deps;
                    $dnFlatMap[$dnNaran] = $deps;
                }
            }

            // Also include unattached active Diresaun Nasionál
            $unattachedDns = DiresaunNacional::whereNull('diresaun_geral_id')
                ->where('status', 'Ativu')
                ->with(['departamentos' => function ($q) {
                    $q->where('status', 'Ativu')->orderBy('naran', 'asc');
                }])->get();

            if ($unattachedDns->isNotEmpty()) {
                $fullOrgTree['Seluk / Diretu ba Ministériu'] = [];
                foreach ($unattachedDns as $udn) {
                    $udnNaran = $udn->naran;
                    $deps = $udn->departamentos->pluck('naran')->toArray();
                    $fullOrgTree['Seluk / Diretu ba Ministériu'][$udnNaran] = $deps;
                    $dnFlatMap[$udnNaran] = $deps;
                }
            }

            // Write full 3-level tree
            File::put(public_path('data/timor_org_full.json'), json_encode($fullOrgTree, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            // Keep legacy 2-level map for backwards compatibility
            File::put(public_path('data/timor_org.json'), json_encode($dnFlatMap, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        } catch (\Exception $e) {
            \Log::error('Sync Org JSON error: ' . $e->getMessage());
        }
    }

    private function syncGeoJson()
    {
        try {
            $municipios = Municipio::with(['postos.sucos.aldeias'])->orderBy('naran', 'asc')->get();

            $geoTree = [];
            foreach ($municipios as $m) {
                $mNaran = $m->naran;
                $geoTree[$mNaran] = [];
                foreach ($m->postos as $p) {
                    $pNaran = $p->naran;
                    $geoTree[$mNaran][$pNaran] = [];
                    foreach ($p->sucos as $s) {
                        $sNaran = $s->naran;
                        $geoTree[$mNaran][$pNaran][$sNaran] = $s->aldeias->pluck('naran')->toArray();
                    }
                }
            }

            $path = public_path('data/timor_geo.json');
            File::put($path, json_encode($geoTree, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        } catch (\Exception $e) {
            \Log::error('Sync Geo JSON error: ' . $e->getMessage());
        }
    }
}
