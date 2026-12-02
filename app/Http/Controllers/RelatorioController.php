<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Funcionario;
use App\Models\Colocacao;
use App\Models\Funcao;
use App\Models\EscalaoAvaliacao;
use App\Models\CursoFormacao;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RelatorioController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Funcionario::query();

        // Se Utilizador baibain (role 'user'), filtra de'it ba nia dadus rasik
        if ($user->isUser()) {
            $empId = $user->employee_id ?? '---';
            $query->where(function ($q) use ($empId) {
                $q->where('numero_id', $empId)
                  ->orWhere('id', $empId);
            });
        }

        if ($request->filled('buka')) {
            $search = $request->buka;
            $query->where(function ($q) use ($search) {
                $q->where('naran_kompletu', 'like', "%{$search}%")
                  ->orWhere('numero_id', 'like', "%{$search}%")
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

        $funcionarios = $query->orderBy('naran_kompletu')->get();

        $municipiosList = Funcionario::whereNotNull('municipio_hela')->distinct()->pluck('municipio_hela')->sort();
        $regimesList = Funcionario::whereNotNull('relasaun_juridiku')->distinct()->pluck('relasaun_juridiku')->sort();
        $grausList = Funcionario::whereNotNull('grau')->distinct()->pluck('grau')->sort();

        return view('relatorios.index', compact('funcionarios', 'municipiosList', 'regimesList', 'grausList'));
    }

    public function exportExcel(Request $request)
    {
        $user = auth()->user();
        $query = Funcionario::query();

        // Se Utilizador baibain (role 'user'), esporta de'it nia dadus rasik
        if ($user->isUser()) {
            $empId = $user->employee_id ?? '---';
            $query->where(function ($q) use ($empId) {
                $q->where('numero_id', $empId)
                  ->orWhere('id', $empId);
            });
        }

        if ($request->filled('buka')) {
            $search = $request->buka;
            $query->where(function ($q) use ($search) {
                $q->where('naran_kompletu', 'like', "%{$search}%")
                  ->orWhere('numero_id', 'like', "%{$search}%")
                  ->orWhere('cargo', 'like', "%{$search}%");
            });
        }
        if ($request->filled('municipio')) $query->where('municipio_hela', $request->municipio);
        if ($request->filled('relasaun_juridiku')) $query->where('relasaun_juridiku', $request->relasaun_juridiku);
        if ($request->filled('sexo')) $query->where('sexo', $request->sexo);
        if ($request->filled('grau')) $query->where('grau', $request->grau);
        if ($request->filled('status')) $query->where('status_servisu', $request->status);

        $funcionarios = $query->orderBy('naran_kompletu')->get();
        \App\Models\SystemAuditLog::record('Esporta Relatóriu Excel', 'exports', null, ['count' => $funcionarios->count()]);
        $filename = 'Relatoriu_Funsionariu_MI_' . date('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($funcionarios) {
            $handle = fopen('php://output', 'w');
            
            // Write UTF-8 BOM for Microsoft Excel compatibility with Tetun accents
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            // Header row
            fputcsv($handle, [
                'Númeru ID',
                'Títlu',
                'Naran Kompletu',
                'Jéneru',
                'Data Moris',
                'Idade',
                'Munisípiu Hela',
                'Postu Hela',
                'Suku Hela',
                'Relasaun Jurídiku',
                'Kargu / Pozisaun',
                'Diresaun Jerál',
                'Diresaun Nasionál',
                'Departamentu',
                'Grau',
                'Eskalaun',
                'Vensimentu Baze ($)',
                'Telemóvel',
                'Email Ofisiál',
                'Status Servisu',
                'Banku',
                'Númeru Kontu Banku',
            ], ';');

            foreach ($funcionarios as $f) {
                fputcsv($handle, [
                    $f->numero_id,
                    $f->titlu ?? '',
                    $f->naran_kompletu,
                    $f->sexo,
                    $f->data_moris ? $f->data_moris->format('d/m/Y') : '',
                    $f->idade ?? '',
                    $f->municipio_hela ?? '',
                    $f->posto_hela ?? '',
                    $f->suco_hela ?? '',
                    $f->relasaun_juridiku ?? '',
                    $f->cargo ?? '',
                    $f->diresaun_geral ?? '',
                    $f->diresaun_nacional ?? '',
                    $f->departamentu ?? '',
                    $f->grau ?? '',
                    $f->escalao ?? '',
                    number_format($f->vencimento_salario, 2, ',', '.'),
                    $f->numero_mobile ?? '',
                    $f->email ?? '',
                    $f->status_servisu,
                    $f->banco ?? '',
                    $f->numero_rekening_banco ?? '',
                ], ';');
            }

            fclose($handle);
        };

        return new StreamedResponse($callback, 200, $headers);
    }

    public function exportPdf(Request $request)
    {
        $user = auth()->user();
        $query = Funcionario::query();

        // Se Utilizador baibain (role 'user'), esporta de'it nia dadus rasik
        if ($user->isUser()) {
            $empId = $user->employee_id ?? '---';
            $query->where(function ($q) use ($empId) {
                $q->where('numero_id', $empId)
                  ->orWhere('id', $empId);
            });
        }

        if ($request->filled('buka')) {
            $search = $request->buka;
            $query->where(function ($q) use ($search) {
                $q->where('naran_kompletu', 'like', "%{$search}%")
                  ->orWhere('numero_id', 'like', "%{$search}%")
                  ->orWhere('cargo', 'like', "%{$search}%");
            });
        }
        if ($request->filled('municipio')) $query->where('municipio_hela', $request->municipio);
        if ($request->filled('relasaun_juridiku')) $query->where('relasaun_juridiku', $request->relasaun_juridiku);
        if ($request->filled('sexo')) $query->where('sexo', $request->sexo);
        if ($request->filled('grau')) $query->where('grau', $request->grau);
        if ($request->filled('status')) $query->where('status_servisu', $request->status);

        $funcionarios = $query->orderBy('naran_kompletu')->get();
        \App\Models\SystemAuditLog::record('Esporta Relatóriu PDF', 'exports', null, ['count' => $funcionarios->count()]);

        return view('relatorios.print_pdf', compact('funcionarios'));
    }

    public function fichaBiograficaPdf($id)
    {
        $user = auth()->user();

        // Se Utilizador baibain (role 'user'), labele imprime ema seluk nia ficha
        if ($user->isUser()) {
            $myRecord = $user->getFuncionarioRecord();
            if (!$myRecord || ($myRecord->id != $id && $myRecord->numero_id !== (string)$id)) {
                abort(403, 'Aksesu la autorizadu. Ita-boot bele imprime de\'it ita-nia ficha rasik.');
            }
        }

        $funcionario = Funcionario::with([
            'colocacoes',
            'funcoes',
            'escaloesAvaliacoes',
            'cursosFormacoes',
            'dadosFamilias',
            'contactosEmergencia',
            'promocoesGerais',
        ])->findOrFail($id);

        return view('relatorios.ficha_pdf', compact('funcionario'));
    }
}
