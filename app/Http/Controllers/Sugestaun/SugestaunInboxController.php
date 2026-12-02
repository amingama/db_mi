<?php

namespace App\Http\Controllers\Sugestaun;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sugestaun\Suggestion;
use App\Models\Sugestaun\SuggestionCategory;
use App\Models\Sugestaun\SuggestionResponse;
use App\Models\Sugestaun\SuggestionAttachment;
use App\Models\Sugestaun\SuggestionForwardHistory;
use App\Models\Sugestaun\SuggestionAuditLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SugestaunInboxController extends Controller
{
    private function authorizeSuggestion(User $user, Suggestion $suggestion): void
    {
        if ($user->isSuperAdmin() || $user->isAdmin()) {
            return;
        }

        if ((int)$suggestion->recipient_user_id === (int)$user->id || (int)$suggestion->current_handler_id === (int)$user->id) {
            return;
        }

        $func = $user->getFuncionarioRecord();
        if ($func) {
            if (($func->departamento_id && (int)$suggestion->departamento_id === (int)$func->departamento_id)
                || ($func->seccao_id && (int)$suggestion->seccao_id === (int)$func->seccao_id)
                || ($func->diresaun_nacional_id && (int)$suggestion->diresaun_nacional_id === (int)$func->diresaun_nacional_id)
                || ($func->diresaun_geral_id && (int)$suggestion->diresaun_geral_id === (int)$func->diresaun_geral_id)) {
                return;
            }
        }

        abort(403, 'Aksesu la autorizadu ba submisaun ida-ne\'e.');
    }

    /**
     * List suggestions received by this authority / unit.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Suggestion::with(['category', 'recipientUser', 'currentHandler']);

        // Permission Scope:
        // Superadmin & Admin see all submissions
        // Section Heads / Department Heads / Directors see what is directed to them or their unit
        if (!$user->isSuperAdmin() && !$user->isAdmin()) {
            $query->where(function ($q) use ($user) {
                $q->where('recipient_user_id', $user->id)
                  ->orWhere('current_handler_id', $user->id);

                $func = $user->getFuncionarioRecord();
                if ($func) {
                    if ($func->departamento) {
                        $q->orWhere('departamento_id', $func->departamento_id);
                    }
                    if ($func->seccao_id) {
                        $q->orWhere('seccao_id', $func->seccao_id);
                    }
                    if ($func->diresaun_nacional_id) {
                        $q->orWhere('diresaun_nacional_id', $func->diresaun_nacional_id);
                    }
                    if ($func->diresaun_geral_id) {
                        $q->orWhere('diresaun_geral_id', $func->diresaun_geral_id);
                    }
                }
            });
        }

        // Status Filter tabs
        $statusTab = $request->query('status', 'all');
        if ($statusTab === 'pendente_resposta') {
            $query->whereIn('status', ['submetidu', 'simu_ona', 'pendente_resposta', 'pendente_analise']);
        } elseif ($statusTab === 'em_analise') {
            $query->where('status', 'em_analise');
        } elseif ($statusTab === 'respondidu') {
            $query->where('status', 'respondidu');
        } elseif ($statusTab === 'rezolvidu') {
            $query->where('status', 'rezolvidu');
        } elseif ($statusTab === 'arkivadu') {
            $query->where('status', 'arkivadu');
        }

        // Additional Filters
        if ($request->filled('category')) {
            $query->where('category_name', $request->category);
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('protocol_number', 'like', "%{$s}%")
                  ->orWhere('title', 'like', "%{$s}%")
                  ->orWhere('description', 'like', "%{$s}%");
            });
        }

        $suggestions = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();
        $categories = SuggestionCategory::where('is_active', true)->orderBy('order_index', 'asc')->get();

        // Counters for Submenu & Tabs
        $counts = [
            'all' => Suggestion::count(),
            'pendente' => Suggestion::whereIn('status', ['submetidu', 'simu_ona', 'pendente_resposta', 'pendente_analise'])->count(),
            'em_analise' => Suggestion::where('status', 'em_analise')->count(),
            'respondidu' => Suggestion::where('status', 'respondidu')->count(),
            'rezolvidu' => Suggestion::where('status', 'rezolvidu')->count(),
            'arkivadu' => Suggestion::where('status', 'arkivadu')->count(),
        ];

        return view('sugestaun.inbox', compact('suggestions', 'categories', 'statusTab', 'counts'));
    }

    /**
     * Show detailed view of a suggestion for recipient analysis.
     */
    public function show($id)
    {
        $user = auth()->user();
        $suggestion = Suggestion::with([
            'category',
            'responses.authorityUser',
            'attachments',
            'forwardHistories.fromUser',
            'forwardHistories.toUser',
            'auditLogs.user'
        ])->findOrFail($id);

        $this->authorizeSuggestion($user, $suggestion);

        // Mark as read / in analysis on first opening by authority
        if (!$suggestion->read_at) {
            $suggestion->update([
                'read_at' => now(),
                'status' => ($suggestion->status === 'submetidu') ? 'em_analise' : $suggestion->status,
                'current_handler_id' => $user->id,
            ]);
            SuggestionAuditLog::log($suggestion->id, $user->id, 'lee', 'Autoridade loke no lee konteúdu submisaun.');
        }

        // Available superiors/colleagues for forwarding
        $forwardUsers = User::where('id', '!=', $user->id)
            ->where(function ($q) {
                $q->whereIn('role', ['superadmin', 'admin'])
                  ->orWhereNotNull('employee_id');
            })
            ->orderBy('name', 'asc')
            ->get();

        return view('sugestaun.show', compact('suggestion', 'forwardUsers'));
    }

    /**
     * Authority sends official response or requests additional clarification.
     */
    public function respond(Request $request, $id)
    {
        $request->validate([
            'response_type' => 'required|in:resposta_ofisial,husu_informasaun,nota_interna',
            'message' => 'required|string|min:5',
            'mark_status' => 'nullable|in:respondidu,rezolvidu,pendente_resposta,em_analise',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        ]);

        $user = auth()->user();
        $suggestion = Suggestion::findOrFail($id);
        $this->authorizeSuggestion($user, $suggestion);

        // Resolve title for responder (e.g. Diretor Jerál, Chefe Departamentu, or User Name)
        $func = $user->getFuncionarioRecord();
        $responderTitle = $func ? ($func->kargo_actual ?? $func->cargo ?? $user->name) : $user->name;

        DB::beginTransaction();
        try {
            $response = SuggestionResponse::create([
                'suggestion_id' => $suggestion->id,
                'sender_type' => 'authority',
                'authority_user_id' => $user->id,
                'sender_display_title' => $responderTitle,
                'response_type' => $request->response_type,
                'message' => $request->message,
            ]);

            if ($request->hasFile('attachment')) {
                $file = $request->file('attachment');
                $path = $file->store('private/sugestoes/' . $suggestion->id, 'local');

                SuggestionAttachment::create([
                    'suggestion_id' => $suggestion->id,
                    'response_id' => $response->id,
                    'uploaded_by_type' => 'authority',
                    'original_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'file_type' => $file->getClientMimeType() ?: $file->getClientOriginalExtension(),
                    'file_size' => $file->getSize(),
                ]);
            }

            // Update suggestion status
            $newStatus = $request->mark_status ?: ($request->response_type === 'husu_informasaun' ? 'pendente_resposta' : 'respondidu');
            $updateData = ['status' => $newStatus];
            if (!$suggestion->first_responded_at) {
                $updateData['first_responded_at'] = now();
            }
            if ($newStatus === 'rezolvidu' && !$suggestion->resolved_at) {
                $updateData['resolved_at'] = now();
            }

            $suggestion->update($updateData);

            $actionText = match ($request->response_type) {
                'husu_informasaun' => 'Husu informasaun adisionál ba autor anónimu.',
                'nota_interna' => 'Rejista nota interna.',
                default => 'Haruka resposta ofisiál.',
            };
            SuggestionAuditLog::log($suggestion->id, $user->id, 'responde', $actionText);

            DB::commit();

            return back()->with('success', 'Resposta rejistada ho susesu!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erro ao responder: ' . $e->getMessage());
        }
    }

    /**
     * Forward suggestion to another authority or department.
     */
    public function forward(Request $request, $id)
    {
        $request->validate([
            'to_user_id' => 'required|exists:users,id',
            'forward_level' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        $user = auth()->user();
        $suggestion = Suggestion::findOrFail($id);
        $this->authorizeSuggestion($user, $suggestion);
        $toUser = User::findOrFail($request->to_user_id);

        DB::beginTransaction();
        try {
            SuggestionForwardHistory::create([
                'suggestion_id' => $suggestion->id,
                'from_user_id' => $user->id,
                'to_user_id' => $toUser->id,
                'forward_level' => $request->forward_level ?: 'Superior Hierárkiku',
                'notes' => $request->notes,
            ]);

            $suggestion->update([
                'status' => 'encaminhadu',
                'current_handler_id' => $toUser->id,
            ]);

            SuggestionAuditLog::log($suggestion->id, $user->id, 'encaminhadu', "Encaminha submisaun ba {$toUser->name}.");

            DB::commit();

            return back()->with('success', "Submisaun encaminhadu ho susesu ba {$toUser->name}!");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erro ao encaminhar: ' . $e->getMessage());
        }
    }

    /**
     * Mark suggestion as Resolved.
     */
    public function markResolved(Request $request, $id)
    {
        $user = auth()->user();
        $suggestion = Suggestion::findOrFail($id);
        $this->authorizeSuggestion($user, $suggestion);

        $suggestion->update([
            'status' => 'rezolvidu',
            'resolved_at' => now(),
        ]);

        SuggestionAuditLog::log($suggestion->id, $user->id, 'rezolvidu', 'Marka kazu nu\'udar Rezolvidu.');

        return back()->with('success', 'Submisaun marka nu\'udar Rezolvidu ho susesu!');
    }

    /**
     * Archive suggestion.
     */
    public function archive(Request $request, $id)
    {
        $user = auth()->user();
        $suggestion = Suggestion::findOrFail($id);
        $this->authorizeSuggestion($user, $suggestion);

        $suggestion->update([
            'status' => 'arkivadu',
            'archived_at' => now(),
        ]);

        SuggestionAuditLog::log($suggestion->id, $user->id, 'arkiva', 'Submisaun arquivadu.');

        return back()->with('success', 'Submisaun arquivadu ho susesu!');
    }

    /**
     * Download an attachment securely.
     */
    public function downloadAttachment($id)
    {
        $attachment = SuggestionAttachment::with('suggestion')->findOrFail($id);
        $this->authorizeSuggestion(auth()->user(), $attachment->suggestion);
        if (!Storage::disk('local')->exists($attachment->file_path)) {
            abort(404, 'Ficheiro la hetan.');
        }

        return Storage::disk('local')->download($attachment->file_path, $attachment->original_name);
    }
}
