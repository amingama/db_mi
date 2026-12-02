<?php

namespace App\Http\Controllers\Agenda;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Agenda\MinisterAgenda;
use App\Models\Agenda\MinisterAgendaCategory;
use Illuminate\Support\Facades\DB;

class MinisterAgendaDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = MinisterAgenda::accessibleBy($user);

        // Date markers
        $today = today();
        $tomorrow = today()->addDay();
        $startOfWeek = today()->startOfWeek();
        $endOfWeek = today()->endOfWeek();
        $startOfMonth = today()->startOfMonth();
        $endOfMonth = today()->endOfMonth();

        // 1. KPI Counters
        $todayAgendas = (clone $query)->whereDate('activity_date', $today)->orderBy('start_time', 'asc')->get();
        $tomorrowAgendas = (clone $query)->whereDate('activity_date', $tomorrow)->orderBy('start_time', 'asc')->get();
        $weekCount = (clone $query)->whereBetween('activity_date', [$startOfWeek, $endOfWeek])->count();
        $monthCount = (clone $query)->whereBetween('activity_date', [$startOfMonth, $endOfMonth])->count();

        // Status counts
        $upcomingCount = (clone $query)->whereIn('status', ['published', 'confirmed', 'rescheduled'])
                                       ->whereDate('activity_date', '>=', $today)
                                       ->count();
        $completedCount = (clone $query)->where('status', 'completed')->count();
        $postponedCount = (clone $query)->where('status', 'postponed')->count();
        $cancelledCount = (clone $query)->where('status', 'cancelled')->count();
        $draftCount = (clone $query)->where('status', 'draft')->count();

        // 2. Monthly Trend Chart (Current Year, all 12 months)
        $currentYear = $today->year;
        $monthlyStats = MinisterAgenda::accessibleBy($user)
            ->whereYear('activity_date', $currentYear)
            ->selectRaw('MONTH(activity_date) as month, count(*) as total')
            ->groupBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $monthlyChartData = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthlyChartData[] = $monthlyStats[$m] ?? 0;
        }

        // 3. Category Distribution
        $categoryBreakdown = MinisterAgendaCategory::withCount(['agendas' => function ($q) use ($user) {
            $q->accessibleBy($user);
        }])->having('agendas_count', '>', 0)->orderBy('agendas_count', 'desc')->get();

        // 4. Upcoming Activities (Next 7 activities)
        $upcomingAgendas = (clone $query)
            ->whereIn('status', ['published', 'confirmed', 'rescheduled'])
            ->whereDate('activity_date', '>=', $today)
            ->orderBy('activity_date', 'asc')
            ->orderBy('start_time', 'asc')
            ->take(7)
            ->get();

        // 5. Recent Completed / Executed Activities
        $recentCompleted = (clone $query)
            ->where('status', 'completed')
            ->orderBy('activity_date', 'desc')
            ->orderBy('start_time', 'desc')
            ->take(5)
            ->get();

        return view('agenda.dashboard', compact(
            'todayAgendas',
            'tomorrowAgendas',
            'weekCount',
            'monthCount',
            'upcomingCount',
            'completedCount',
            'postponedCount',
            'cancelledCount',
            'draftCount',
            'monthlyChartData',
            'categoryBreakdown',
            'upcomingAgendas',
            'recentCompleted',
            'currentYear'
        ));
    }
}
