<?php

namespace App\Http\Controllers\Agenda;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Agenda\MinisterAgenda;
use App\Models\Agenda\MinisterAgendaCategory;
use Illuminate\Support\Facades\DB;

class MinisterAgendaRelatorioController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = MinisterAgenda::accessibleBy($user)->with(['category', 'creator', 'departamento']);

        // Date Period Preset Filters
        $period = $request->query('period', 'all');
        if ($period === 'today') {
            $query->whereDate('activity_date', today());
        } elseif ($period === 'week') {
            $query->whereBetween('activity_date', [today()->startOfWeek(), today()->endOfWeek()]);
        } elseif ($period === 'month') {
            $query->whereYear('activity_date', today()->year)->whereMonth('activity_date', today()->month);
        } elseif ($period === 'year') {
            $query->whereYear('activity_date', today()->year);
        }

        // Custom Date Range
        if ($request->filled('start_date')) {
            $query->whereDate('activity_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('activity_date', '<=', $request->end_date);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        $agendas = (clone $query)->orderBy('activity_date', 'desc')->orderBy('start_time', 'asc')->paginate(25)->withQueryString();

        // Statistical Counters
        $totalCount = (clone $query)->count();
        $statusCounts = (clone $query)->select('status', DB::raw('count(*) as count'))
                                      ->groupBy('status')
                                      ->pluck('count', 'status')
                                      ->toArray();

        $categories = MinisterAgendaCategory::where('is_active', true)->orderBy('order_index', 'asc')->get();

        return view('agenda.relatorio', compact('agendas', 'categories', 'totalCount', 'statusCounts', 'period'));
    }

    public function exportPdf(Request $request)
    {
        $user = auth()->user();
        $query = MinisterAgenda::accessibleBy($user)->with(['category', 'departamento']);

        if ($request->filled('start_date')) {
            $query->whereDate('activity_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('activity_date', '<=', $request->end_date);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $agendas = $query->orderBy('activity_date', 'asc')->orderBy('start_time', 'asc')->get();

        return view('agenda.relatorio_pdf', compact('agendas'));
    }

    public function exportCsv(Request $request)
    {
        $user = auth()->user();
        $query = MinisterAgenda::accessibleBy($user);

        if ($request->filled('start_date')) {
            $query->whereDate('activity_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('activity_date', '<=', $request->end_date);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $records = $query->orderBy('activity_date', 'asc')->get();

        $filename = 'Relatorio_Agenda_Ministru_' . date('Ymd_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($records) {
            $file = fopen('php://output', 'w');
            // Add UTF-8 BOM for Excel compatibility
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($file, [
                'No. Agenda',
                'Títulu Atividade',
                'Kategoria',
                'Data',
                'Oras Hahú',
                'Oras Remata',
                'Fatin / Lokalizasaun',
                'Partisipante',
                'Responsável',
                'Prioridade',
                'Konfidensialidade',
                'Status',
                'Observasaun'
            ]);

            foreach ($records as $r) {
                fputcsv($file, [
                    $r->agenda_number,
                    $r->title,
                    $r->category_name,
                    $r->activity_date->format('d/m/Y'),
                    substr($r->start_time, 0, 5),
                    $r->end_time ? substr($r->end_time, 0, 5) : '',
                    $r->location,
                    $r->participants,
                    $r->responsible_person,
                    ucfirst($r->priority),
                    ucfirst($r->confidentiality),
                    ucfirst($r->status),
                    $r->additional_notes,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
