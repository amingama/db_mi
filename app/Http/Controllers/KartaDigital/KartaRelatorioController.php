<?php

namespace App\Http\Controllers\KartaDigital;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CorrespondenceIncoming;
use App\Models\CorrespondenceOutgoing;
use App\Models\CorrespondenceExternalInstitution;
use App\Models\DiresaunGeral;
use App\Models\DiresaunNacional;
use App\Models\Departamento;
use App\Models\Seccao;
use Illuminate\Support\Carbon;

class KartaRelatorioController extends Controller
{
    public function index(Request $request)
    {
        $reportType = $request->query('report_type', 'incoming'); // incoming, outgoing, all
        $timeFilter = $request->query('time_filter', 'fulan_ne'); // ohin, semana_ne, fulan_ne, tinan_ne, custom
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');
        $status = $request->query('status');
        $priority = $request->query('priority');
        $category = $request->query('category');
        $dgId = $request->query('dg_id');
        $institutionId = $request->query('institution_id');

        // Apply time presets
        $today = Carbon::today();
        if ($timeFilter === 'ohin') {
            $dateFrom = $today->toDateString();
            $dateTo = $today->toDateString();
        } elseif ($timeFilter === 'semana_ne') {
            $dateFrom = $today->copy()->startOfWeek()->toDateString();
            $dateTo = $today->copy()->endOfWeek()->toDateString();
        } elseif ($timeFilter === 'fulan_ne') {
            $dateFrom = $today->copy()->startOfMonth()->toDateString();
            $dateTo = $today->copy()->endOfMonth()->toDateString();
        } elseif ($timeFilter === 'tinan_ne') {
            $dateFrom = $today->copy()->startOfYear()->toDateString();
            $dateTo = $today->copy()->endOfYear()->toDateString();
        }

        $incomingResults = collect();
        $outgoingResults = collect();

        // 1. Incoming letters query
        if ($reportType === 'incoming' || $reportType === 'all') {
            $incQ = CorrespondenceIncoming::with(['senderInstitution', 'targetDg', 'targetDn', 'targetDep']);
            if ($dateFrom) $incQ->whereDate('received_date', '>=', $dateFrom);
            if ($dateTo) $incQ->whereDate('received_date', '<=', $dateTo);
            if ($status) $incQ->where('status', $status);
            if ($priority) $incQ->where('priority', $priority);
            if ($category) $incQ->where('category', $category);
            if ($dgId) $incQ->where('target_dg_id', $dgId);
            if ($institutionId) $incQ->where('sender_institution_id', $institutionId);
            $incomingResults = $incQ->orderBy('received_date', 'desc')->get();
        }

        // 2. Outgoing letters query
        if ($reportType === 'outgoing' || $reportType === 'all') {
            $outQ = CorrespondenceOutgoing::with(['externalInstitution', 'senderDg', 'senderDn', 'creatorUser']);
            if ($dateFrom) $outQ->whereDate('document_date', '>=', $dateFrom);
            if ($dateTo) $outQ->whereDate('document_date', '<=', $dateTo);
            if ($status) $outQ->where('status', $status);
            if ($priority) $outQ->where('priority', $priority);
            if ($category) $outQ->where('category', $category);
            if ($dgId) $outQ->where('sender_dg_id', $dgId);
            if ($institutionId) $outQ->where('external_institution_id', $institutionId);
            $outgoingResults = $outQ->orderBy('document_date', 'desc')->get();
        }

        $diresoensGerais = DiresaunGeral::where('status', 'Ativu')->orderBy('naran')->get();
        $institutions = CorrespondenceExternalInstitution::where('status', 'Ativu')->orderBy('name')->get();

        return view('karta_digital.relatorio.index', compact(
            'reportType',
            'timeFilter',
            'dateFrom',
            'dateTo',
            'status',
            'priority',
            'category',
            'dgId',
            'institutionId',
            'incomingResults',
            'outgoingResults',
            'diresoensGerais',
            'institutions'
        ));
    }

    public function print(Request $request)
    {
        $reportType = $request->query('report_type', 'incoming');
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');
        $status = $request->query('status');
        $priority = $request->query('priority');
        $category = $request->query('category');
        $dgId = $request->query('dg_id');

        $incomingResults = collect();
        $outgoingResults = collect();

        if ($reportType === 'incoming' || $reportType === 'all') {
            $incQ = CorrespondenceIncoming::with(['senderInstitution', 'targetDg', 'targetDn', 'targetDep']);
            if ($dateFrom) $incQ->whereDate('received_date', '>=', $dateFrom);
            if ($dateTo) $incQ->whereDate('received_date', '<=', $dateTo);
            if ($status) $incQ->where('status', $status);
            if ($priority) $incQ->where('priority', $priority);
            if ($category) $incQ->where('category', $category);
            if ($dgId) $incQ->where('target_dg_id', $dgId);
            $incomingResults = $incQ->orderBy('received_date', 'desc')->get();
        }

        if ($reportType === 'outgoing' || $reportType === 'all') {
            $outQ = CorrespondenceOutgoing::with(['externalInstitution', 'senderDg', 'senderDn', 'creatorUser']);
            if ($dateFrom) $outQ->whereDate('document_date', '>=', $dateFrom);
            if ($dateTo) $outQ->whereDate('document_date', '<=', $dateTo);
            if ($status) $outQ->where('status', $status);
            if ($priority) $outQ->where('priority', $priority);
            if ($category) $outQ->where('category', $category);
            if ($dgId) $outQ->where('sender_dg_id', $dgId);
            $outgoingResults = $outQ->orderBy('document_date', 'desc')->get();
        }

        return view('karta_digital.relatorio.print', compact(
            'reportType',
            'dateFrom',
            'dateTo',
            'status',
            'incomingResults',
            'outgoingResults'
        ));
    }

    public function exportCsv(Request $request)
    {
        $reportType = $request->query('report_type', 'incoming');
        $fileName = 'Relatorio_Karta_Digital_' . date('Ymd_His') . '.csv';

        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function () use ($reportType, $request) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM

            if ($reportType === 'incoming') {
                fputcsv($file, ['Númeru Rejistu', 'Númeru Orijinál', 'Data Karta', 'Data Simu', 'Asuntu', 'Tipu', 'Remetente', 'Destinatáriu MI', 'Prioridade', 'Konfidensialidade', 'Status']);
                $items = CorrespondenceIncoming::with('senderInstitution')->orderBy('received_date', 'desc')->get();
                foreach ($items as $item) {
                    fputcsv($file, [
                        $item->reference_number,
                        $item->original_reference_number ?? '-',
                        $item->document_date?->format('d/m/Y') ?? '-',
                        $item->received_date?->format('d/m/Y') ?? '-',
                        $item->subject,
                        strtoupper($item->type),
                        $item->sender_institution_name ?? $item->sender_name,
                        $item->target_name ?? '-',
                        ucfirst($item->priority),
                        ucfirst($item->confidentiality),
                        ucfirst($item->status),
                    ]);
                }
            } else {
                fputcsv($file, ['Númeru Karta', 'Data Karta', 'Asuntu', 'Tipu', 'Emisór MI', 'Destinatáriu', 'Prioridade', 'Konfidensialidade', 'Status', 'Data Haruka']);
                $items = CorrespondenceOutgoing::orderBy('document_date', 'desc')->get();
                foreach ($items as $item) {
                    fputcsv($file, [
                        $item->reference_number,
                        $item->document_date?->format('d/m/Y') ?? '-',
                        $item->subject,
                        strtoupper($item->type),
                        $item->sender_name ?? '-',
                        $item->recipient_institution_name ?? $item->recipient_name,
                        ucfirst($item->priority),
                        ucfirst($item->confidentiality),
                        ucfirst($item->status),
                        $item->sent_date?->format('d/m/Y') ?? '-',
                    ]);
                }
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
