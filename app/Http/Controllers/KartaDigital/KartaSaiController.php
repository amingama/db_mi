<?php

namespace App\Http\Controllers\KartaDigital;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CorrespondenceOutgoing;
use App\Models\CorrespondenceExternalInstitution;
use App\Models\CorrespondenceAttachment;
use App\Models\CorrespondenceRecipient;
use App\Models\CorrespondenceApproval;
use App\Models\CorrespondenceNotification;
use App\Models\CorrespondenceAuditLog;
use App\Models\DiresaunGeral;
use App\Models\DiresaunNacional;
use App\Models\Departamento;
use App\Models\Seccao;
use App\Models\Funcionario;
use App\Models\User;
use App\Services\CorrespondenceApprovalService;
use App\Services\CorrespondenceFolderService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class KartaSaiController extends Controller
{
    public function index(Request $request)
    {
        $statusTab = $request->query('tab', 'hotu');
        $search = $request->query('search');
        $type = $request->query('type');
        $priority = $request->query('priority');
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');

        $query = CorrespondenceOutgoing::with([
            'externalInstitution', 'senderDg', 'senderDn', 'senderDep', 'senderSec',
            'creatorUser', 'currentApproverUser', 'attachments', 'approvals'
        ]);

        if ($statusTab === 'draft') {
            $query->where('status', 'draft');
        } elseif ($statusTab === 'pendente') {
            $query->whereIn('status', ['pendente_aprovacao', 'em_aprovacao']);
        } elseif ($statusTab === 'aprovado') {
            $query->where('status', 'aprovado');
        } elseif ($statusTab === 'rejeitado') {
            $query->where('status', 'rejeitado');
        } elseif ($statusTab === 'enviado') {
            $query->where('status', 'enviado');
        } elseif ($statusTab === 'arquivado') {
            $query->where('status', 'arquivado');
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('reference_number', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhere('recipient_institution_name', 'like', "%{$search}%")
                  ->orWhere('recipient_name', 'like', "%{$search}%")
                  ->orWhere('sender_name', 'like', "%{$search}%");
            });
        }

        if ($type) {
            $query->where('type', $type);
        }

        if ($priority) {
            $query->where('priority', $priority);
        }

        if ($dateFrom) {
            $query->whereDate('document_date', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('document_date', '<=', $dateTo);
        }

        $outgoingLetters = $query->orderBy('document_date', 'desc')->paginate(15)->withQueryString();

        $countHotu = CorrespondenceOutgoing::count();
        $countDraft = CorrespondenceOutgoing::where('status', 'draft')->count();
        $countPendente = CorrespondenceOutgoing::whereIn('status', ['pendente_aprovacao', 'em_aprovacao'])->count();
        $countAprovado = CorrespondenceOutgoing::where('status', 'aprovado')->count();
        $countRejeitado = CorrespondenceOutgoing::where('status', 'rejeitado')->count();
        $countEnviado = CorrespondenceOutgoing::where('status', 'enviado')->count();
        $countArquivado = CorrespondenceOutgoing::where('status', 'arquivado')->count();

        return view('karta_digital.karta_sai.index', compact(
            'outgoingLetters',
            'statusTab',
            'countHotu',
            'countDraft',
            'countPendente',
            'countAprovado',
            'countRejeitado',
            'countEnviado',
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
        $newRef = CorrespondenceOutgoing::generateReferenceNumber();
        $externalMinistries = CorrespondenceExternalInstitution::where('type', 'ministry')->where('status', 'Ativu')->orderBy('name')->get();
        $externalEmbassies = CorrespondenceExternalInstitution::where('type', 'embassy')->where('status', 'Ativu')->orderBy('name')->get();
        $diresoensGerais = DiresaunGeral::where('status', 'Ativu')->orderBy('naran')->get();
        $diresoensNacionais = DiresaunNacional::where('status', 'Ativu')->orderBy('naran')->get();
        $departamentos = Departamento::where('status', 'Ativu')->orderBy('naran')->get();
        $seccaos = Seccao::where('status', 'Ativu')->orderBy('naran')->get();
        $userFunc = auth()->user()->getFuncionarioRecord();

        return view('karta_digital.karta_sai.create', compact(
            'newRef',
            'externalMinistries',
            'externalEmbassies',
            'diresoensGerais',
            'diresoensNacionais',
            'departamentos',
            'seccaos',
            'userFunc'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'document_date' => 'required|date',
            'subject' => 'required|string|max:500',
            'type' => 'required|in:interna,externa',
            'category' => 'required|string',
            'priority' => 'required|in:baixa,normal,alta,urjente',
            'confidentiality' => 'required|in:publiku,internu,konfidensial,sekretu',
            'sender_dg_id' => 'nullable|exists:diresaun_gerals,id',
            'sender_dn_id' => 'nullable|exists:diresaun_nacionals,id',
            'sender_dep_id' => 'nullable|exists:departamentos,id',
            'sender_sec_id' => 'nullable|exists:seccaos,id',
            'sender_name' => 'nullable|string|max:200',
            'sender_position' => 'nullable|string|max:150',
            'destination_type' => 'nullable|string',
            'external_institution_id' => 'nullable|exists:correspondence_external_institutions,id',
            'recipient_institution_name' => 'nullable|string|max:255',
            'recipient_name' => 'nullable|string|max:200',
            'recipient_position' => 'nullable|string|max:150',
            'recipient_address' => 'nullable|string',
            'recipient_email' => 'nullable|email|max:150',
            'recipient_phone' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'observations' => 'nullable|string',
            'action_type' => 'required|in:draft,submit',
            'attachments.*' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:20480',
        ]);

        $referenceNumber = CorrespondenceOutgoing::generateReferenceNumber();

        // If external and selected institution from database
        if ($request->filled('external_institution_id')) {
            $inst = CorrespondenceExternalInstitution::find($request->external_institution_id);
            if ($inst) {
                $validated['recipient_institution_name'] = $inst->name;
                if (empty($validated['recipient_name'])) $validated['recipient_name'] = $inst->leader_name;
                if (empty($validated['recipient_position'])) $validated['recipient_position'] = $inst->leader_title;
                if (empty($validated['recipient_address'])) $validated['recipient_address'] = $inst->address;
                if (empty($validated['recipient_email'])) $validated['recipient_email'] = $inst->email;
                if (empty($validated['recipient_phone'])) $validated['recipient_phone'] = $inst->phone;
            }
        }

        $letter = CorrespondenceOutgoing::create(array_merge($validated, [
            'reference_number' => $referenceNumber,
            'creator_user_id' => auth()->id(),
            'creator_funcionario_id' => auth()->user()->getFuncionarioRecord()?->id,
            'status' => 'draft',
        ]));

        // Handle File Attachments
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $originalName = $file->getClientOriginalName();
                $extension = strtolower($file->getClientOriginalExtension());
                $fileName = 'KS_' . $letter->id . '_' . Str::random(8) . '.' . $extension;
                $path = $file->storeAs('correspondence/outgoing/' . date('Y'), $fileName);

                CorrespondenceAttachment::create([
                    'correspondence_type' => 'outgoing',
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
        CorrespondenceFolderService::autoFileOutgoing($letter);

        // Audit Trail
        CorrespondenceAuditLog::log(
            'create',
            "Kria Karta Sai foun '{$letter->reference_number}' ho asuntu '{$letter->subject}'.",
            'outgoing',
            $letter->id
        );

        // If user pressed "Submete ba Aprovasaun Diretu"
        if ($request->action_type === 'submit') {
            CorrespondenceApprovalService::buildChain($letter);

            return redirect()->route('karta_digital.karta_sai.show', $letter->id)
                ->with('success', "Karta Sai '{$letter->reference_number}' kria no submete kedas ba workflow aprovasaun tuir hierarkia organika.");
        }

        return redirect()->route('karta_digital.karta_sai.show', $letter->id)
            ->with('success', "Karta Sai '{$letter->reference_number}' rai hanesan Draft.");
    }

    public function show($id)
    {
        $letter = CorrespondenceOutgoing::with([
            'externalInstitution', 'senderDg', 'senderDn', 'senderDep', 'senderSec',
            'creatorUser', 'creatorFuncionario', 'folder', 'attachments.uploader',
            'approvals.approverUser', 'approvals.approverFuncionario',
            'currentApproverUser', 'finalApprovedByUser', 'sentByUser',
            'auditLogs'
        ])->findOrFail($id);

        $currentUser = auth()->user();
        $isApprover = ($letter->current_approver_user_id === $currentUser->id || $currentUser->isSuperAdmin()) &&
                      in_array($letter->status, ['pendente_aprovacao', 'em_aprovacao']);

        return view('karta_digital.karta_sai.show', compact('letter', 'isApprover'));
    }

    public function edit($id)
    {
        $letter = CorrespondenceOutgoing::findOrFail($id);

        // Can only edit if Draft or Needs Correction
        if (!in_array($letter->status, ['draft', 'precisa_correcao', 'rejeitado'])) {
            return redirect()->route('karta_digital.karta_sai.show', $letter->id)
                ->with('warning', 'Karta ne\'e la bele edita tanba iha hela prosesu aprovasaun ka aprova ona.');
        }

        $externalMinistries = CorrespondenceExternalInstitution::where('type', 'ministry')->where('status', 'Ativu')->orderBy('name')->get();
        $externalEmbassies = CorrespondenceExternalInstitution::where('type', 'embassy')->where('status', 'Ativu')->orderBy('name')->get();
        $diresoensGerais = DiresaunGeral::where('status', 'Ativu')->orderBy('naran')->get();
        $diresoensNacionais = DiresaunNacional::where('status', 'Ativu')->orderBy('naran')->get();
        $departamentos = Departamento::where('status', 'Ativu')->orderBy('naran')->get();
        $seccaos = Seccao::where('status', 'Ativu')->orderBy('naran')->get();

        return view('karta_digital.karta_sai.edit', compact(
            'letter',
            'externalMinistries',
            'externalEmbassies',
            'diresoensGerais',
            'diresoensNacionais',
            'departamentos',
            'seccaos'
        ));
    }

    public function update(Request $request, $id)
    {
        $letter = CorrespondenceOutgoing::findOrFail($id);

        $validated = $request->validate([
            'document_date' => 'required|date',
            'subject' => 'required|string|max:500',
            'category' => 'required|string',
            'priority' => 'required|in:baixa,normal,alta,urjente',
            'confidentiality' => 'required|in:publiku,internu,konfidensial,sekretu',
            'sender_name' => 'nullable|string|max:200',
            'sender_position' => 'nullable|string|max:150',
            'recipient_institution_name' => 'nullable|string|max:255',
            'recipient_name' => 'nullable|string|max:200',
            'recipient_position' => 'nullable|string|max:150',
            'recipient_address' => 'nullable|string',
            'recipient_email' => 'nullable|email|max:150',
            'recipient_phone' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'observations' => 'nullable|string',
            'attachments.*' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:20480',
        ]);

        $letter->update($validated);

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $originalName = $file->getClientOriginalName();
                $extension = strtolower($file->getClientOriginalExtension());
                $fileName = 'KS_' . $letter->id . '_' . Str::random(8) . '.' . $extension;
                $path = $file->storeAs('correspondence/outgoing/' . date('Y'), $fileName);

                CorrespondenceAttachment::create([
                    'correspondence_type' => 'outgoing',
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
            "Atualiza dadus Karta Sai '{$letter->reference_number}'.",
            'outgoing',
            $letter->id
        );

        return redirect()->route('karta_digital.karta_sai.show', $letter->id)
            ->with('success', "Dadus Karta Sai '{$letter->reference_number}' atualiza ho susesu.");
    }

    public function submitApproval($id)
    {
        $letter = CorrespondenceOutgoing::findOrFail($id);

        CorrespondenceApprovalService::buildChain($letter);

        return redirect()->back()
            ->with('success', "Karta Sai '{$letter->reference_number}' submete ho susesu ba workflow aprovasaun tuir hierarkia.");
    }

    public function approveAction(Request $request, $id)
    {
        $letter = CorrespondenceOutgoing::findOrFail($id);

        $request->validate([
            'action' => 'required|in:aprovado,rejeitado,precisa_correcao',
            'comments' => 'nullable|string',
        ]);

        $success = CorrespondenceApprovalService::processAction(
            $letter,
            auth()->user(),
            $request->action,
            $request->comments
        );

        if (!$success) {
            return redirect()->back()->with('error', 'La bele procesa asaun aprovasaun.');
        }

        $msg = match ($request->action) {
            'aprovado' => "Ita-boot aprova ona Karta Sai '{$letter->reference_number}'.",
            'rejeitado' => "Ita-boot rejeita ona Karta Sai '{$letter->reference_number}'.",
            'precisa_correcao' => "Ita-boot husu ona koreksaun ba Karta Sai '{$letter->reference_number}'.",
        };

        return redirect()->route('karta_digital.karta_sai.show', $letter->id)->with('success', $msg);
    }

    public function send(Request $request, $id)
    {
        $letter = CorrespondenceOutgoing::findOrFail($id);

        if ($letter->status !== 'aprovado') {
            return redirect()->back()->with('error', 'Karta tenke hetan aprovasaun kompletu antes haruka.');
        }

        $letter->update([
            'status' => 'enviado',
            'sent_date' => now()->toDateString(),
            'sent_time' => now()->toTimeString(),
            'sent_by' => auth()->id(),
        ]);

        CorrespondenceAuditLog::log(
            'send',
            "Karta Sai '{$letter->reference_number}' haruka ofisialmente ba destinatáriu '{$letter->recipient_institution_name}'.",
            'outgoing',
            $letter->id
        );

        return redirect()->back()->with('success', "Karta Sai '{$letter->reference_number}' marka ona hanesan ENVIADU (haruka ona).");
    }

    public function archive($id)
    {
        $letter = CorrespondenceOutgoing::findOrFail($id);
        $letter->update(['status' => 'arquivado']);

        CorrespondenceAuditLog::log(
            'archive',
            "Karta Sai '{$letter->reference_number}' muda ba status Arquivadu.",
            'outgoing',
            $letter->id
        );

        return redirect()->back()->with('success', "Karta Sai '{$letter->reference_number}' arquiva ho susesu.");
    }

    public function annul(Request $request, $id)
    {
        $letter = CorrespondenceOutgoing::findOrFail($id);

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
            "Karta Sai '{$letter->reference_number}' ANULA ho razaun: {$request->anulado_reason}",
            'outgoing',
            $letter->id
        );

        return redirect()->back()->with('warning', "Karta Sai '{$letter->reference_number}' anula ho susesu.");
    }
}
