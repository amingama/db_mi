<?php

namespace App\Http\Controllers\Sugestaun;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sugestaun\Suggestion;
use App\Models\Sugestaun\SuggestionCategory;
use Illuminate\Support\Facades\DB;

class SugestaunRelatorioController extends Controller
{
    /**
     * Reports & Analytics Overview.
     */
    public function index(Request $request)
    {
        $query = Suggestion::with(['category']);

        // Date Filter
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        if ($request->filled('category')) {
            $query->where('category_name', $request->category);
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('recipient_level')) {
            $query->where('recipient_level', $request->recipient_level);
        }

        $submissions = (clone $query)->orderBy('created_at', 'desc')->paginate(25)->withQueryString();

        // Statistical KPI aggregates
        $totalCount = (clone $query)->count();
        $byStatus = (clone $query)->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $byCategory = (clone $query)->select('category_name', DB::raw('count(*) as count'))
            ->groupBy('category_name')
            ->pluck('count', 'category_name')
            ->toArray();

        $byPriority = (clone $query)->select('priority', DB::raw('count(*) as count'))
            ->groupBy('priority')
            ->pluck('count', 'priority')
            ->toArray();

        $categories = SuggestionCategory::where('is_active', true)->orderBy('order_index', 'asc')->get();

        return view('sugestaun.relatoriu', compact(
            'submissions',
            'totalCount',
            'byStatus',
            'byCategory',
            'byPriority',
            'categories'
        ));
    }

    /**
     * Export to CSV (Excel compatible, with strictly ANONYMOUS author).
     */
    public function exportCsv(Request $request)
    {
        $query = Suggestion::query();

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        if ($request->filled('category')) {
            $query->where('category_name', $request->category);
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $records = $query->orderBy('created_at', 'desc')->get();

        $filename = 'Relatorio_Sugestoes_Critica_' . date('Ymd_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($records) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for Excel
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // Header (Zero Author Identity)
            fputcsv($handle, [
                'Númeru Protokolu',
                'Títulu',
                'Kategoria',
                'Prioridade',
                'Destinatáriu',
                'Status',
                'Data Submisaun',
                'Data Resposta',
                'Data Rezolvidu',
                'Autor'
            ]);

            foreach ($records as $r) {
                fputcsv($handle, [
                    $r->protocol_number,
                    $r->title,
                    $r->category_name,
                    ucfirst($r->priority),
                    $r->recipient_display,
                    $r->status_info['label'],
                    $r->created_at->format('d/m/Y H:i'),
                    $r->first_responded_at ? $r->first_responded_at->format('d/m/Y H:i') : '-',
                    $r->resolved_at ? $r->resolved_at->format('d/m/Y H:i') : '-',
                    'ANÓNIMU'
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Printable PDF Report View.
     */
    public function printPdf(Request $request)
    {
        $query = Suggestion::query();

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        if ($request->filled('category')) {
            $query->where('category_name', $request->category);
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $submissions = $query->orderBy('created_at', 'desc')->get();
        $totalCount = $submissions->count();

        return view('sugestaun.relatoriu_pdf', compact('submissions', 'totalCount'));
    }
}
