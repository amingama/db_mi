<?php

namespace App\Http\Controllers\Agenda;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Agenda\MinisterAgenda;
use App\Models\Agenda\MinisterAgendaCategory;
use App\Models\Agenda\MinisterAgendaAttachment;
use App\Models\Agenda\MinisterAgendaNotification;
use App\Models\Agenda\MinisterAgendaAuditLog;
use App\Models\Agenda\MinisterAgendaPermission;
use App\Models\Departamento;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MinisterAgendaController extends Controller
{
    /**
     * Display list of published / accessible agendas.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = MinisterAgenda::accessibleBy($user)->with(['category', 'creator', 'departamento']);

        // Filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }
        if ($request->filled('confidentiality')) {
            $query->where('confidentiality', $request->confidentiality);
        }
        if ($request->filled('start_date')) {
            $query->whereDate('activity_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('activity_date', '<=', $request->end_date);
        }
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                  ->orWhere('agenda_number', 'like', "%{$s}%")
                  ->orWhere('location', 'like', "%{$s}%")
                  ->orWhere('description', 'like', "%{$s}%")
                  ->orWhere('participants', 'like', "%{$s}%");
            });
        }

        $agendas = $query->orderBy('activity_date', 'desc')
                         ->orderBy('start_time', 'asc')
                         ->paginate(15)
                         ->withQueryString();

        $categories = MinisterAgendaCategory::where('is_active', true)->orderBy('order_index', 'asc')->get();
        $canManage = MinisterAgendaPermission::canUserManage($user);

        return view('agenda.index', compact('agendas', 'categories', 'canManage'));
    }

    /**
     * Show form to create new agenda.
     */
    public function create()
    {
        $user = auth()->user();
        if (!MinisterAgendaPermission::canUserManage($user)) {
            abort(403, 'Ita-boot la iha autorizasaun atu kria Agenda Ministru.');
        }

        $categories = MinisterAgendaCategory::where('is_active', true)->orderBy('order_index', 'asc')->get();
        $departamentos = Departamento::where('status', 'Ativu')->orderBy('naran', 'asc')->get();
        $officials = User::orderBy('name', 'asc')->get();

        return view('agenda.create', compact('categories', 'departamentos', 'officials'));
    }

    /**
     * Store new agenda.
     */
    public function store(Request $request)
    {
        $user = auth()->user();
        if (!MinisterAgendaPermission::canUserManage($user)) {
            abort(403, 'Ita-boot la iha autorizasaun atu kria Agenda Ministru.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:minister_agenda_categories,id',
            'activity_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'nullable',
            'location' => 'required|string|max:255',
            'location_maps_url' => 'nullable|url|max:500',
            'objective' => 'nullable|string',
            'description' => 'nullable|string',
            'entities_involved' => 'nullable|string',
            'participants' => 'nullable|string',
            'responsible_person' => 'nullable|string|max:255',
            'departamento_id' => 'nullable|exists:departamentos,id',
            'priority' => 'required|in:normal,alta,urgente',
            'confidentiality' => 'required|in:public,internal_mi,confidential_cabinet',
            'status' => 'required|in:draft,published,confirmed',
            'status_notes' => 'nullable|string',
            'additional_notes' => 'nullable|string',
            'attachments.*' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        ]);

        $category = MinisterAgendaCategory::findOrFail($request->category_id);
        $departamento = $request->departamento_id ? Departamento::find($request->departamento_id) : null;

        // Generate unique agenda number: AG-YYYY-XXXXXX
        $year = date('Y', strtotime($request->activity_date));
        $count = MinisterAgenda::whereYear('activity_date', $year)->count() + 1;
        $agendaNumber = sprintf('AG-%s-%06d', $year, $count);

        DB::beginTransaction();
        try {
            $agenda = MinisterAgenda::create([
                'agenda_number' => $agendaNumber,
                'title' => $request->title,
                'slug' => Str::slug($request->title) . '-' . time(),
                'category_id' => $category->id,
                'category_name' => $category->name,
                'description' => $request->description,
                'activity_date' => $request->activity_date,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'location' => $request->location,
                'location_maps_url' => $request->location_maps_url,
                'objective' => $request->objective,
                'entities_involved' => $request->entities_involved,
                'participants' => $request->participants,
                'responsible_person' => $request->responsible_person,
                'departamento_id' => $departamento ? $departamento->id : null,
                'department_name' => $departamento ? $departamento->naran : null,
                'priority' => $request->priority,
                'confidentiality' => $request->confidentiality,
                'status' => $request->status,
                'status_notes' => $request->status_notes,
                'additional_notes' => $request->additional_notes,
                'created_by' => $user->id,
                'published_at' => ($request->status !== 'draft') ? now() : null,
            ]);

            // Handle file attachments
            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $originalName = $file->getClientOriginalName();
                    $fileType = $file->getClientMimeType() ?: $file->getClientOriginalExtension();
                    $fileSize = $file->getSize();
                    $path = $file->store('agenda_docs/' . $agenda->id, 'public');

                    MinisterAgendaAttachment::create([
                        'agenda_id' => $agenda->id,
                        'file_name' => $originalName,
                        'file_path' => $path,
                        'file_type' => $fileType,
                        'file_size' => $fileSize,
                        'uploaded_by' => $user->id,
                    ]);
                }
            }

            // Audit Log
            MinisterAgendaAuditLog::log($agenda->id, 'create', "Agenda foun kriadu: {$agenda->title}");

            // Broadcast notification if published
            if ($agenda->status !== 'draft') {
                MinisterAgendaNotification::createBroadcast(
                    $agenda->id,
                    "Agenda Foun Ministru: {$agenda->title}",
                    "Agenda foun Ministru nian ba data {$agenda->activity_date->format('d/m/Y')} iha {$agenda->location} publika ona.",
                    'published'
                );
            }

            DB::commit();

            return redirect()->route('agenda.show', $agenda->id)->with('success', 'Agenda foun Ministru nian rejistadu ho susesu!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Erro ao registrar agenda: ' . $e->getMessage());
        }
    }

    /**
     * Show agenda details.
     */
    public function show($id)
    {
        $user = auth()->user();
        $agenda = MinisterAgenda::accessibleBy($user)
            ->with(['category', 'creator', 'updater', 'departamento', 'attachments.uploader', 'auditLogs.user'])
            ->findOrFail($id);

        $canManage = MinisterAgendaPermission::canUserManage($user);

        return view('agenda.show', compact('agenda', 'canManage'));
    }

    /**
     * Show edit form.
     */
    public function edit($id)
    {
        $user = auth()->user();
        if (!MinisterAgendaPermission::canUserManage($user)) {
            abort(403, 'Ita-boot la iha autorizasaun atu edita Agenda Ministru.');
        }

        $agenda = MinisterAgenda::findOrFail($id);
        $categories = MinisterAgendaCategory::where('is_active', true)->orderBy('order_index', 'asc')->get();
        $departamentos = Departamento::where('status', 'Ativu')->orderBy('naran', 'asc')->get();

        return view('agenda.edit', compact('agenda', 'categories', 'departamentos'));
    }

    /**
     * Update agenda.
     */
    public function update(Request $request, $id)
    {
        $user = auth()->user();
        if (!MinisterAgendaPermission::canUserManage($user)) {
            abort(403, 'Ita-boot la iha autorizasaun atu edita Agenda Ministru.');
        }

        $agenda = MinisterAgenda::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:minister_agenda_categories,id',
            'activity_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'nullable',
            'location' => 'required|string|max:255',
            'location_maps_url' => 'nullable|url|max:500',
            'objective' => 'nullable|string',
            'description' => 'nullable|string',
            'entities_involved' => 'nullable|string',
            'participants' => 'nullable|string',
            'responsible_person' => 'nullable|string|max:255',
            'departamento_id' => 'nullable|exists:departamentos,id',
            'priority' => 'required|in:normal,alta,urgente',
            'confidentiality' => 'required|in:public,internal_mi,confidential_cabinet',
            'status' => 'required|in:draft,published,confirmed,rescheduled,postponed,cancelled,completed',
            'status_notes' => 'nullable|string',
            'additional_notes' => 'nullable|string',
            'attachments.*' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        ]);

        $category = MinisterAgendaCategory::findOrFail($request->category_id);
        $departamento = $request->departamento_id ? Departamento::find($request->departamento_id) : null;

        $oldDate = $agenda->activity_date->format('Y-m-d');
        $oldTime = $agenda->start_time;
        $oldLocation = $agenda->location;
        $oldStatus = $agenda->status;

        $isRescheduled = ($oldDate !== $request->activity_date || $oldTime !== $request->start_time || $oldLocation !== $request->location);

        DB::beginTransaction();
        try {
            $agenda->update([
                'title' => $request->title,
                'category_id' => $category->id,
                'category_name' => $category->name,
                'description' => $request->description,
                'activity_date' => $request->activity_date,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'location' => $request->location,
                'location_maps_url' => $request->location_maps_url,
                'objective' => $request->objective,
                'entities_involved' => $request->entities_involved,
                'participants' => $request->participants,
                'responsible_person' => $request->responsible_person,
                'departamento_id' => $departamento ? $departamento->id : null,
                'department_name' => $departamento ? $departamento->naran : null,
                'priority' => $request->priority,
                'confidentiality' => $request->confidentiality,
                'status' => ($isRescheduled && $request->status !== 'completed' && $request->status !== 'cancelled' && $request->status !== 'draft') ? 'rescheduled' : $request->status,
                'status_notes' => $request->status_notes,
                'additional_notes' => $request->additional_notes,
                'updated_by' => $user->id,
                'published_at' => ($agenda->published_at ?: ($request->status !== 'draft' ? now() : null)),
                'completed_at' => ($request->status === 'completed' ? ($agenda->completed_at ?: now()) : null),
            ]);

            // Handle new attachments
            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $originalName = $file->getClientOriginalName();
                    $fileType = $file->getClientMimeType() ?: $file->getClientOriginalExtension();
                    $fileSize = $file->getSize();
                    $path = $file->store('agenda_docs/' . $agenda->id, 'public');

                    MinisterAgendaAttachment::create([
                        'agenda_id' => $agenda->id,
                        'file_name' => $originalName,
                        'file_path' => $path,
                        'file_type' => $fileType,
                        'file_size' => $fileSize,
                        'uploaded_by' => $user->id,
                    ]);
                }
            }

            // Audit log
            MinisterAgendaAuditLog::log($agenda->id, 'update', "Atualiza dadus agenda: {$agenda->title}");

            // Notify if rescheduled or status changed
            if ($isRescheduled && $agenda->status !== 'draft') {
                MinisterAgendaNotification::createBroadcast(
                    $agenda->id,
                    "Atualizasaun Oráriu/Lokalizasaun: {$agenda->title}",
                    "Iha mudansa data, oras ka fatin ba agenda Ministru nian ba loron {$agenda->activity_date->format('d/m/Y')} iha {$agenda->location}.",
                    'rescheduled'
                );
            } elseif ($oldStatus !== $agenda->status && $agenda->status !== 'draft') {
                MinisterAgendaNotification::createBroadcast(
                    $agenda->id,
                    "Status Agenda Atualizadu: {$agenda->title}",
                    "Status agenda Ministru muda ba: " . strtoupper($agenda->status),
                    $agenda->status
                );
            }

            DB::commit();

            return redirect()->route('agenda.show', $agenda->id)->with('success', 'Dadus agenda atualizadu ho susesu!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Erro ao atualizar agenda: ' . $e->getMessage());
        }
    }

    /**
     * Quick status update action.
     */
    public function updateStatus(Request $request, $id)
    {
        $user = auth()->user();
        if (!MinisterAgendaPermission::canUserManage($user)) {
            abort(403, 'Ita-boot la iha autorizasaun atu muda status agenda.');
        }

        $request->validate([
            'status' => 'required|in:draft,published,confirmed,rescheduled,postponed,cancelled,completed',
            'status_notes' => 'nullable|string',
        ]);

        $agenda = MinisterAgenda::findOrFail($id);
        $oldStatus = $agenda->status;

        $updateData = [
            'status' => $request->status,
            'status_notes' => $request->status_notes ?: $agenda->status_notes,
            'updated_by' => $user->id,
        ];

        if ($request->status === 'completed' && !$agenda->completed_at) {
            $updateData['completed_at'] = now();
        }
        if ($request->status === 'published' && !$agenda->published_at) {
            $updateData['published_at'] = now();
        }

        $agenda->update($updateData);

        MinisterAgendaAuditLog::log(
            $agenda->id,
            $request->status,
            "Muda status husi {$oldStatus} ba {$request->status}. Nota: {$request->status_notes}"
        );

        if ($agenda->status !== 'draft') {
            MinisterAgendaNotification::createBroadcast(
                $agenda->id,
                "Status Agenda: {$agenda->title} (" . strtoupper($request->status) . ")",
                "Status agenda Ministru nian atualizadu ba: " . strtoupper($request->status) . ($request->status_notes ? " - {$request->status_notes}" : ''),
                $request->status
            );
        }

        return back()->with('success', 'Status agenda atualizadu ho susesu!');
    }

    /**
     * Soft delete agenda.
     */
    public function destroy($id)
    {
        $user = auth()->user();
        if (!MinisterAgendaPermission::canUserManage($user)) {
            abort(403, 'Ita-boot la iha autorizasaun atu hamoos agenda.');
        }

        $agenda = MinisterAgenda::findOrFail($id);
        MinisterAgendaAuditLog::log($agenda->id, 'deleted', "Hamoos agenda: {$agenda->title}");
        $agenda->delete();

        return redirect()->route('agenda.index')->with('success', 'Agenda hamoos ona ho susesu!');
    }

    /**
     * Download attachment.
     */
    public function downloadAttachment($id)
    {
        $attachment = MinisterAgendaAttachment::findOrFail($id);
        if (!Storage::disk('public')->exists($attachment->file_path)) {
            abort(404, 'Ficheiro la hetan.');
        }

        return Storage::disk('public')->download($attachment->file_path, $attachment->file_name);
    }
}
