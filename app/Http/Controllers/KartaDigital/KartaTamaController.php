<?php

namespace App\Http\Controllers\KartaDigital;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CorrespondenceIncoming;
use App\Models\CorrespondenceExternalInstitution;
use App\Models\CorrespondenceAttachment;
use App\Models\CorrespondenceDistribution;
use App\Models\CorrespondenceDisposition;
use App\Models\CorrespondenceNotification;
use App\Models\CorrespondenceAuditLog;
use App\Models\DiresaunGeral;
use App\Models\DiresaunNacional;
use App\Models\Departamento;
use App\Models\Seccao;
use App\Models\Funcionario;
use App\Models\User;
use App\Services\CorrespondenceFolderService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class KartaTamaController extends Controller
{
    public function index(Request $request)
    {
        $statusTab = $request->query('tab', 'hotu');
        $search = $request->query('search');
        $type = $request->query('type');
        $priority = $request->query('priority');
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');

        $query = CorrespondenceIncoming::with([
            'senderInstitution', 'targetDg', 'targetDn', 'targetDep', 'targetSec', 'registeredByUser', 'attachments'
        ]);

        // Filter tabs
        if ($statusTab === 'pendente') {
            $query->whereIn('status', ['registado', 'pendente_distribuisaun']);
        } elseif ($statusTab === 'distribuido') {
            $query->where('status', 'distribuido');
        } elseif ($statusTab === 'dispozisaun') {
            $query->where('status', 'em_disposicao');
        } elseif ($statusTab === 'arquivado') {
            $query->where('status', 'arquivado');
        }

        // Keywords
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('reference_number', 'like', "%{$search}%")
                  ->orWhere('original_reference_number', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhere('sender_institution_name', 'like', "%{$search}%")
                  ->orWhere('sender_name', 'like', "%{$search}%")
                  ->orWhere('target_name', 'like', "%{$search}%");
            });
        }

        if ($type) {
            $query->where('type', $type);
        }

        if ($priority) {
            $query->where('priority', $priority);
        }

        if ($dateFrom) {
            $query->whereDate('received_date', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('received_date', '<=', $dateTo);
        }

        $incomingLetters = $query->orderBy('received_date', 'desc')->paginate(15)->withQueryString();

        // Counts for tab badges
        $countHotu = CorrespondenceIncoming::count();
        $countPendente = CorrespondenceIncoming::whereIn('status', ['registado', 'pendente_distribuisaun'])->count();
        $countDistribuido = CorrespondenceIncoming::where('status', 'distribuido')->count();
        $countDispozisaun = CorrespondenceIncoming::where('status', 'em_disposicao')->count();
        $countArquivado = CorrespondenceIncoming::where('status', 'arquivado')->count();

        return view('karta_digital.karta_tama.index', compact(
            'incomingLetters',
            'statusTab',
            'countHotu',
            'countPendente',
            'countDistribuido',
            'countDispozisaun',
            'countArquivado',
            'search',
            'type',
            'priority',
            'dateFrom',
            'dateTo'
        ));
    }

    public function create()
    {
        $newRef = CorrespondenceIncoming::generateReferenceNumber();
        $externalMinistries = CorrespondenceExternalInstitution::where('type', 'ministry')->where('status', 'Ativu')->orderBy('name')->get();
        $externalEmbassies = CorrespondenceExternalInstitution::where('type', 'embassy')->where('status', 'Ativu')->orderBy('name')->get();
        $diresoensGerais = DiresaunGeral::where('status', 'Ativu')->orderBy('naran')->get();
        $diresoensNacionais = DiresaunNacional::where('status', 'Ativu')->orderBy('naran')->get();
        $departamentos = Departamento::where('status', 'Ativu')->orderBy('naran')->get();
        $seccaos = Seccao::where('status', 'Ativu')->orderBy('naran')->get();
        $funcionarios = Funcionario::where('status_servisu', 'Ativu')->select('id', 'numero_id', 'naran_kompletu', 'kargo_actual', 'cargo')->orderBy('naran_kompletu')->get();

        return view('karta_digital.karta_tama.create', compact(
            'newRef',
            'externalMinistries',
            'externalEmbassies',
            'diresoensGerais',
            'diresoensNacionais',
            'departamentos',
            'seccaos',
            'funcionarios'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'document_date' => 'required|date',
            'received_date' => 'required|date',
            'received_time' => 'nullable|string',
            'subject' => 'required|string|max:500',
            'type' => 'required|in:interna,externa',
            'category' => 'required|string',
            'priority' => 'required|in:baixa,normal,alta,urjente',
            'confidentiality' => 'required|in:publiku,internu,konfidensial,sekretu',
            'original_reference_number' => 'nullable|string|max:150',
            'sender_type' => 'nullable|string',
            'sender_institution_id' => 'nullable|exists:correspondence_external_institutions,id',
            'sender_institution_name' => 'nullable|string|max:255',
            'sender_name' => 'nullable|string|max:200',
            'sender_position' => 'nullable|string|max:150',
            'sender_unit_dg_id' => 'nullable|exists:diresaun_gerals,id',
            'sender_unit_dn_id' => 'nullable|exists:diresaun_nacionals,id',
            'sender_unit_dep_id' => 'nullable|exists:departamentos,id',
            'sender_unit_sec_id' => 'nullable|exists:seccaos,id',
            'target_dg_id' => 'nullable|exists:diresaun_gerals,id',
            'target_dn_id' => 'nullable|exists:diresaun_nacionals,id',
            'target_dep_id' => 'nullable|exists:departamentos,id',
            'target_sec_id' => 'nullable|exists:seccaos,id',
            'target_name' => 'nullable|string|max:200',
            'target_position' => 'nullable|string|max:150',
            'description' => 'nullable|string',
            'observations' => 'nullable|string',
            'attachments.*' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:20480', // 20MB max
        ]);

        $referenceNumber = CorrespondenceIncoming::generateReferenceNumber();

        // If external and institution is chosen, populate institution name
        if ($request->filled('sender_institution_id')) {
            $inst = CorrespondenceExternalInstitution::find($request->sender_institution_id);
            if ($inst) {
                $validated['sender_institution_name'] = $inst->name;
            }
        }

        $letter = CorrespondenceIncoming::create(array_merge($validated, [
            'reference_number' => $referenceNumber,
            'registered_by' => auth()->id(),
            'status' => 'registado',
        ]));

        // Handle File Attachments
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $originalName = $file->getClientOriginalName();
                $extension = strtolower($file->getClientOriginalExtension());
                $fileName = 'KT_' . $letter->id . '_' . Str::random(8) . '.' . $extension;
                $path = $file->storeAs('correspondence/incoming/' . date('Y'), $fileName);

                CorrespondenceAttachment::create([
                    'correspondence_type' => 'incoming',
                    'correspondence_id' => $letter->id,
                    'file_name' => $fileName,
                    'original_name' => $originalName,
                    'file_path' => $path,
                    'file_type' => $extension,
                    'mime_type' => $file->getMimeType(),
                    'file_size' => $file->getSize(),
                    'is_confidential' => in_array($letter->confidentiality, ['konfidensial', 'sekretu']),
                    'uploaded_by' => auth()->id(),
                ]);
            }
        }

        // Auto-File into Digital Folder
        CorrespondenceFolderService::autoFileIncoming($letter);

        // Audit Trail
        CorrespondenceAuditLog::log(
            'create',
            "Rejistu Karta Tama foun '{$letter->reference_number}' husi '{$letter->sender_institution_name}' ho asuntu '{$letter->subject}'.",
            'incoming',
            $letter->id
        );

        return redirect()->route('karta_digital.karta_tama.show', $letter->id)
            ->with('success', "Karta Tama '{$letter->reference_number}' rejista ho susesu no arkiva automatikamente iha Folder Digital.");
    }

    public function show($id)
    {
        $letter = CorrespondenceIncoming::with([
            'senderInstitution', 'targetDg', 'targetDn', 'targetDep', 'targetSec',
            'registeredByUser', 'folder', 'attachments.uploader',
            'distributions.fromUser', 'distributions.toUser', 'distributions.toDg', 'distributions.toDn', 'distributions.toDep', 'distributions.toSec',
            'dispositions.authorUser', 'dispositions.toUser', 'dispositions.toDg', 'dispositions.toDn', 'dispositions.toDep', 'dispositions.toSec',
            'auditLogs'
        ])->findOrFail($id);

        $diresoensGerais = DiresaunGeral::where('status', 'Ativu')->orderBy('naran')->get();
        $diresoensNacionais = DiresaunNacional::where('status', 'Ativu')->orderBy('naran')->get();
        $departamentos = Departamento::where('status', 'Ativu')->orderBy('naran')->get();
        $seccaos = Seccao::where('status', 'Ativu')->orderBy('naran')->get();
        $users = User::where('status', 'Ativu')->orderBy('name')->get();

        return view('karta_digital.karta_tama.show', compact(
            'letter',
            'diresoensGerais',
            'diresoensNacionais',
            'departamentos',
            'seccaos',
            'users'
        ));
    }

    public function edit($id)
    {
        $letter = CorrespondenceIncoming::findOrFail($id);
        $externalMinistries = CorrespondenceExternalInstitution::where('type', 'ministry')->where('status', 'Ativu')->orderBy('name')->get();
        $externalEmbassies = CorrespondenceExternalInstitution::where('type', 'embassy')->where('status', 'Ativu')->orderBy('name')->get();
        $diresoensGerais = DiresaunGeral::where('status', 'Ativu')->orderBy('naran')->get();
        $diresoensNacionais = DiresaunNacional::where('status', 'Ativu')->orderBy('naran')->get();
        $departamentos = Departamento::where('status', 'Ativu')->orderBy('naran')->get();
        $seccaos = Seccao::where('status', 'Ativu')->orderBy('naran')->get();
        $funcionarios = Funcionario::where('status_servisu', 'Ativu')->select('id', 'numero_id', 'naran_kompletu')->orderBy('naran_kompletu')->get();

        return view('karta_digital.karta_tama.edit', compact(
            'letter',
            'externalMinistries',
            'externalEmbassies',
            'diresoensGerais',
            'diresoensNacionais',
            'departamentos',
            'seccaos',
            'funcionarios'
        ));
    }

    public function update(Request $request, $id)
    {
        $letter = CorrespondenceIncoming::findOrFail($id);

        $validated = $request->validate([
            'document_date' => 'required|date',
            'received_date' => 'required|date',
            'received_time' => 'nullable|string',
            'subject' => 'required|string|max:500',
            'category' => 'required|string',
            'priority' => 'required|in:baixa,normal,alta,urjente',
            'confidentiality' => 'required|in:publiku,internu,konfidensial,sekretu',
            'original_reference_number' => 'nullable|string|max:150',
            'sender_institution_name' => 'nullable|string|max:255',
            'sender_name' => 'nullable|string|max:200',
            'sender_position' => 'nullable|string|max:150',
            'description' => 'nullable|string',
            'observations' => 'nullable|string',
            'attachments.*' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:20480',
        ]);

        $letter->update($validated);

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $originalName = $file->getClientOriginalName();
                $extension = strtolower($file->getClientOriginalExtension());
                $fileName = 'KT_' . $letter->id . '_' . Str::random(8) . '.' . $extension;
                $path = $file->storeAs('correspondence/incoming/' . date('Y'), $fileName);

                CorrespondenceAttachment::create([
                    'correspondence_type' => 'incoming',
                    'correspondence_id' => $letter->id,
                    'file_name' => $fileName,
                    'original_name' => $originalName,
                    'file_path' => $path,
                    'file_type' => $extension,
                    'mime_type' => $file->getMimeType(),
                    'file_size' => $file->getSize(),
                    'is_confidential' => in_array($letter->confidentiality, ['konfidensial', 'sekretu']),
                    'uploaded_by' => auth()->id(),
                ]);
            }
        }

        CorrespondenceAuditLog::log(
            'edit',
            "Atualiza dadus Karta Tama '{$letter->reference_number}'.",
            'incoming',
            $letter->id
        );

        return redirect()->route('karta_digital.karta_tama.show', $letter->id)
            ->with('success', "Dadus Karta Tama '{$letter->reference_number}' atualiza ho susesu.");
    }

    public function distribute(Request $request, $id)
    {
        $letter = CorrespondenceIncoming::findOrFail($id);

        $request->validate([
            'to_dg_id' => 'nullable|exists:diresaun_gerals,id',
            'to_dn_id' => 'nullable|exists:diresaun_nacionals,id',
            'to_dep_id' => 'nullable|exists:departamentos,id',
            'to_sec_id' => 'nullable|exists:seccaos,id',
            'to_user_id' => 'nullable|exists:users,id',
            'notes' => 'nullable|string',
        ]);

        $targetLabel = '';
        if ($request->to_sec_id) {
            $sec = Seccao::find($request->to_sec_id);
            $targetLabel = 'Secção: ' . ($sec?->naran ?? '-');
        } elseif ($request->to_dep_id) {
            $dep = Departamento::find($request->to_dep_id);
            $targetLabel = 'Departamentu: ' . ($dep?->naran ?? '-');
        } elseif ($request->to_dn_id) {
            $dn = DiresaunNacional::find($request->to_dn_id);
            $targetLabel = 'Diresaun Nasionál: ' . ($dn?->naran ?? '-');
        } elseif ($request->to_dg_id) {
            $dg = DiresaunGeral::find($request->to_dg_id);
            $targetLabel = 'Diresaun Jerál: ' . ($dg?->naran ?? '-');
        }

        if ($request->to_user_id) {
            $u = User::find($request->to_user_id);
            $targetLabel .= ($targetLabel ? ' / ' : '') . 'Utilizador: ' . ($u?->name ?? '-');
        }

        CorrespondenceDistribution::create([
            'incoming_id' => $letter->id,
            'from_user_id' => auth()->id(),
            'from_unit_label' => auth()->user()->name,
            'to_dg_id' => $request->to_dg_id,
            'to_dn_id' => $request->to_dn_id,
            'to_dep_id' => $request->to_dep_id,
            'to_sec_id' => $request->to_sec_id,
            'to_user_id' => $request->to_user_id,
            'to_unit_label' => $targetLabel,
            'distribution_date' => now(),
            'notes' => $request->notes,
            'status' => 'distribuido',
        ]);

        $letter->update(['status' => 'distribuido']);

        if ($request->to_user_id) {
            CorrespondenceNotification::notifyUser(
                $request->to_user_id,
                'Karta Tama Distribuídu: ' . $letter->reference_number,
                "Ita-boot simu distribuisaun Karta Tama ho asuntu '{$letter->subject}'.",
                route('karta_digital.karta_tama.show', $letter->id),
                'incoming',
                $letter->id
            );
        }

        CorrespondenceAuditLog::log(
            'distribute',
            "Distribui Karta Tama '{$letter->reference_number}' ba '{$targetLabel}'.",
            'incoming',
            $letter->id,
            ['notes' => $request->notes]
        );

        return redirect()->back()->with('success', "Karta Tama distribui ho susesu ba '{$targetLabel}'.");
    }

    public function disposition(Request $request, $id)
    {
        $letter = CorrespondenceIncoming::findOrFail($id);

        $request->validate([
            'instructions' => 'required|string',
            'deadline' => 'nullable|date',
            'to_dg_id' => 'nullable|exists:diresaun_gerals,id',
            'to_dn_id' => 'nullable|exists:diresaun_nacionals,id',
            'to_dep_id' => 'nullable|exists:departamentos,id',
            'to_sec_id' => 'nullable|exists:seccaos,id',
            'to_user_id' => 'nullable|exists:users,id',
        ]);

        $targetLabel = '';
        if ($request->to_sec_id) $targetLabel = 'Secção: ' . Seccao::find($request->to_sec_id)?->naran;
        elseif ($request->to_dep_id) $targetLabel = 'Departamentu: ' . Departamento::find($request->to_dep_id)?->naran;
        elseif ($request->to_dn_id) $targetLabel = 'Dir. Nasionál: ' . DiresaunNacional::find($request->to_dn_id)?->naran;
        elseif ($request->to_dg_id) $targetLabel = 'Dir. Jerál: ' . DiresaunGeral::find($request->to_dg_id)?->naran;

        if ($request->to_user_id) {
            $targetLabel .= ($targetLabel ? ' / ' : '') . User::find($request->to_user_id)?->name;
        }

        CorrespondenceDisposition::create([
            'incoming_id' => $letter->id,
            'author_user_id' => auth()->id(),
            'author_name' => auth()->user()->name,
            'author_position' => auth()->user()->role_label,
            'to_dg_id' => $request->to_dg_id,
            'to_dn_id' => $request->to_dn_id,
            'to_dep_id' => $request->to_dep_id,
            'to_sec_id' => $request->to_sec_id,
            'to_user_id' => $request->to_user_id,
            'to_recipient_label' => $targetLabel,
            'instructions' => $request->instructions,
            'deadline' => $request->deadline,
            'disposition_date' => now(),
            'progress_status' => 'pendente',
        ]);

        $letter->update(['status' => 'em_disposicao']);

        if ($request->to_user_id) {
            CorrespondenceNotification::notifyUser(
                $request->to_user_id,
                'Dispozisaun / Instrusaun Foun: ' . $letter->reference_number,
                "Ita-boot simu instrusaun foun husi " . auth()->user()->name . " ba karta '{$letter->reference_number}'.",
                route('karta_digital.karta_tama.show', $letter->id),
                'incoming',
                $letter->id
            );
        }

        CorrespondenceAuditLog::log(
            'disposition',
            "Kria dispozisaun/despaxu ba Karta Tama '{$letter->reference_number}' dirijidu ba '{$targetLabel}'.",
            'incoming',
            $letter->id,
            ['instructions' => $request->instructions]
        );

        return redirect()->back()->with('success', "Dispozisaun/Despaxu kria ho susesu ba karta '{$letter->reference_number}'.");
    }

    public function archive($id)
    {
        $letter = CorrespondenceIncoming::findOrFail($id);
        $letter->update(['status' => 'arquivado']);

        CorrespondenceAuditLog::log(
            'archive',
            "Karta Tama '{$letter->reference_number}' muda ba status Arquivadu.",
            'incoming',
            $letter->id
        );

        return redirect()->back()->with('success', "Karta Tama '{$letter->reference_number}' arquiva ho susesu.");
    }

    public function annul(Request $request, $id)
    {
        $letter = CorrespondenceIncoming::findOrFail($id);

        $request->validate([
            'anulado_reason' => 'required|string|min:5',
        ]);

        $letter->update([
            'status' => 'anulado',
            'anulado_reason' => $request->anulado_reason,
            'anulado_by' => auth()->id(),
            'anulado_at' => now(),
        ]);

        CorrespondenceAuditLog::log(
            'annul',
            "Karta Tama '{$letter->reference_number}' ANULA ho razaun: {$request->anulado_reason}",
            'incoming',
            $letter->id
        );

        return redirect()->back()->with('warning', "Karta Tama '{$letter->reference_number}' anula ho susesu.");
    }
}
