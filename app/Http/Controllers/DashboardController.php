<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Funcionario;
use App\Models\Colocacao;
use App\Models\Funcao;
use App\Models\EscalaoAvaliacao;
use App\Models\CursoFormacao;
use App\Models\ArquivoEletronico;
use App\Models\InformacaoLegal;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $today = \Carbon\Carbon::now('Asia/Dili');
        $m = (int)$today->month;
        $d = (int)$today->day;
        $isLeap = $today->isLeapYear();

        $aniversariosOhin = Funcionario::visibleToUser($user)->whereNotNull('data_moris')
            ->where(function ($q) use ($m, $d, $isLeap) {
                $q->whereMonth('data_moris', $m);
                if ($m === 2 && $d === 28 && !$isLeap) {
                    $q->where(function ($sub) {
                        $sub->whereDay('data_moris', 28)->orWhereDay('data_moris', 29);
                    });
                } else {
                    $q->whereDay('data_moris', $d);
                }
            })->get();

        // Papan Informasaun Digital (Active & Prioritized notices for Dashboard)
        $papanNotices = \App\Models\Notice::with(['category', 'attachments'])
            ->active()
            ->prioritized()
            ->take(4)
            ->get();

        // Se Utilizador baibain (role 'user'), hatudu de'it nia dadus rasik iha Dashboard
        if ($user->isUser()) {
            $funcionario = $user->getFuncionarioRecord();

            if ($funcionario) {
                $funcionario->load([
                    'colocacoes',
                    'funcoes',
                    'escaloesAvaliacoes',
                    'cursosFormacoes',
                    'dadosFamilias',
                    'contactosEmergencia',
                    'promocoesGerais',
                    'arquivosEletronicos',
                ]);
            }

            return view('dashboard.user', compact('funcionario', 'aniversariosOhin', 'papanNotices'));
        }

        // Superadmin & Admin (filtered by Diresaun scope if assigned on Admin): estatístika funsionáriu
        $baseEmpQuery = Funcionario::visibleToUser($user);
        $totalFuncionarios = (clone $baseEmpQuery)->count();
        $totalMane = (clone $baseEmpQuery)->where('sexo', 'MANE')->count();
        $totalFeto = (clone $baseEmpQuery)->where('sexo', 'FETO')->count();
        $totalPermanente = (clone $baseEmpQuery)->where('relasaun_juridiku', 'Permanente')->count();
        $totalKontratu = (clone $baseEmpQuery)->where('relasaun_juridiku', '!=', 'Permanente')->count();
        $totalCursos = CursoFormacao::count();
        $totalArquivos = ArquivoEletronico::count() + InformacaoLegal::count();
        $totalUsers = User::count();

        // Distribution by Grau
        $grauStats = (clone $baseEmpQuery)->select('grau', DB::raw('count(*) as total'))
            ->whereNotNull('grau')
            ->groupBy('grau')
            ->orderBy('grau')
            ->get();

        // Distribution by Municipality (Hela fatin)
        $municipioStats = (clone $baseEmpQuery)->select('municipio_hela', DB::raw('count(*) as total'))
            ->whereNotNull('municipio_hela')
            ->groupBy('municipio_hela')
            ->orderByDesc('total')
            ->take(6)
            ->get();

        // Recent 5 employees
        $recentFuncionarios = (clone $baseEmpQuery)->orderByDesc('id')->take(5)->get();

        // Recent placements
        $recentColocacoes = Colocacao::with('funcionario')
            ->whereHas('funcionario', fn($q) => Funcionario::applyUserScope($q, $user))
            ->orderByDesc('id')->take(5)->get();

        // Recent legal information
        $recentLegais = InformacaoLegal::orderBy('id')->take(4)->get();

        return view('dashboard.index', compact(
            'totalFuncionarios',
            'totalMane',
            'totalFeto',
            'totalPermanente',
            'totalKontratu',
            'totalCursos',
            'totalArquivos',
            'totalUsers',
            'grauStats',
            'municipioStats',
            'recentFuncionarios',
            'recentColocacoes',
            'recentLegais',
            'aniversariosOhin',
            'papanNotices'
        ));
    }
}
