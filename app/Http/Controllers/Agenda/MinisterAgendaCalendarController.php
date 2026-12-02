<?php

namespace App\Http\Controllers\Agenda;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Agenda\MinisterAgenda;
use App\Models\Agenda\MinisterAgendaCategory;
use App\Models\Agenda\MinisterAgendaPermission;

class MinisterAgendaCalendarController extends Controller
{
    /**
     * Interactive Calendar view.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $categories = MinisterAgendaCategory::where('is_active', true)->orderBy('order_index', 'asc')->get();
        $canManage = MinisterAgendaPermission::canUserManage($user);

        return view('agenda.calendar', compact('categories', 'canManage'));
    }

    /**
     * API JSON feed for FullCalendar / Interaktiv Calendar.
     */
    public function apiEvents(Request $request)
    {
        $user = auth()->user();
        $query = MinisterAgenda::accessibleBy($user)->with('category');

        if ($request->filled('start')) {
            $query->whereDate('activity_date', '>=', substr($request->start, 0, 10));
        }
        if ($request->filled('end')) {
            $query->whereDate('activity_date', '<=', substr($request->end, 0, 10));
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $agendas = $query->get();

        $colorMap = [
            'primary' => '#0b3c68',
            'info' => '#0891b2',
            'success' => '#16a34a',
            'warning' => '#d97706',
            'danger' => '#dc2626',
            'purple' => '#9333ea',
            'teal' => '#0d9488',
            'indigo' => '#4f46e5',
            'orange' => '#ea580c',
            'secondary' => '#64748b',
        ];

        $events = [];
        foreach ($agendas as $ag) {
            $catColor = $colorMap[$ag->category->color ?? 'primary'] ?? '#0b3c68';
            if ($ag->status === 'cancelled') {
                $catColor = '#dc2626';
            } elseif ($ag->status === 'completed') {
                $catColor = '#475569';
            }

            $dateStr = $ag->activity_date->format('Y-m-d');
            $startTime = substr($ag->start_time, 0, 5);
            $endTime = $ag->end_time ? substr($ag->end_time, 0, 5) : null;

            $startIso = $dateStr . 'T' . $startTime;
            $endIso = $endTime ? ($dateStr . 'T' . $endTime) : null;

            $events[] = [
                'id' => $ag->id,
                'title' => $ag->title,
                'start' => $startIso,
                'end' => $endIso,
                'allDay' => false,
                'backgroundColor' => $catColor,
                'borderColor' => $catColor,
                'textColor' => '#ffffff',
                'url' => route('agenda.show', $ag->id),
                'extendedProps' => [
                    'agenda_number' => $ag->agenda_number,
                    'location' => $ag->location,
                    'category' => $ag->category_name,
                    'status' => $ag->status,
                    'status_label' => $ag->status_badge['label'],
                    'priority' => $ag->priority,
                    'time_display' => $startTime . ($endTime ? ' - ' . $endTime : ''),
                    'confidentiality' => $ag->confidentiality,
                ]
            ];
        }

        return response()->json($events);
    }
}
