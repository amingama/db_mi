<?php

namespace App\Http\Controllers\Sugestaun;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sugestaun\Suggestion;
use App\Models\Sugestaun\SuggestionCategory;
use App\Models\Sugestaun\SuggestionResponse;
use Illuminate\Support\Facades\DB;

class SugestaunDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        // Base Query - Filterable by user's role/jurisdiction if not superadmin
        $query = Suggestion::query();

        // KPI Counters
        $totalSubmissions = (clone $query)->count();
        $submetiduCount = (clone $query)->whereIn('status', ['submetidu', 'simu_ona'])->count();
        $emAnaliseCount = (clone $query)->whereIn('status', ['em_analise', 'pendente_analise'])->count();
        $pendenteRespostaCount = (clone $query)->where('status', 'pendente_resposta')->count();
        $respondiduCount = (clone $query)->where('status', 'respondidu')->count();
        $rezolviduCount = (clone $query)->where('status', 'rezolvidu')->count();
        $encaminhaduCount = (clone $query)->where('status', 'encaminhadu')->count();
        $arkivaduCount = (clone $query)->where('status', 'arkivadu')->count();

        // Priority breakdown
        $urgenteCount = (clone $query)->where('priority', 'urjente')->count();
        $importanteCount = (clone $query)->where('priority', 'importante')->count();
        $normalCount = (clone $query)->where('priority', 'normal')->count();

        // Category breakdown for Chart
        $categoryBreakdown = Suggestion::select('category_name', DB::raw('count(*) as total'))
            ->groupBy('category_name')
            ->orderBy('total', 'desc')
            ->get();

        // Recipient level breakdown for Chart
        $levelBreakdown = Suggestion::select('recipient_level', DB::raw('count(*) as total'))
            ->groupBy('recipient_level')
            ->get()
            ->keyBy('recipient_level');

        // Recent Submissions (Zero author identity displayed)
        $recentSubmissions = Suggestion::with(['category'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // User's own submissions count (from isolated token table)
        $mySubmissionsCount = DB::table('suggestion_author_tokens')->where('user_id', $user->id)->count();

        return view('sugestaun.dashboard', compact(
            'totalSubmissions',
            'submetiduCount',
            'emAnaliseCount',
            'pendenteRespostaCount',
            'respondiduCount',
            'rezolviduCount',
            'encaminhaduCount',
            'arkivaduCount',
            'urgenteCount',
            'importanteCount',
            'normalCount',
            'categoryBreakdown',
            'levelBreakdown',
            'recentSubmissions',
            'mySubmissionsCount'
        ));
    }
}
