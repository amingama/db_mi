<?php

namespace App\Http\Controllers\Sugestaun;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sugestaun\Suggestion;
use App\Models\Sugestaun\SuggestionCategory;
use App\Models\Sugestaun\SuggestionAuthorToken;
use App\Models\Sugestaun\SuggestionAttachment;
use App\Models\Sugestaun\SuggestionResponse;
use App\Models\Sugestaun\SuggestionAuditLog;
use App\Models\DiresaunGeral;
use App\Models\DiresaunNacional;
use App\Models\Departamento;
use App\Models\Seccao;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SugestaunSubmisaunController extends Controller
{
    /**
     * Display the submission creation form.
     */
    public function create()
    {
        $categories = SuggestionCategory::where('is_active', true)->orderBy('order_index', 'asc')->get();
        $diresaunGerals = DiresaunGeral::where('status', 'Ativu')->orderBy('naran', 'asc')->get();
        $diresaunNacionals = DiresaunNacional::where('status', 'Ativu')->orderBy('naran', 'asc')->get();
        $departamentos = Departamento::where('status', 'Ativu')->orderBy('naran', 'asc')->get();
        $seccaos = Seccao::where('status', 'Ativu')->orderBy('naran', 'asc')->get();

        // High-level officials (Directors, Section Heads)
        $superiors = User::whereIn('role', ['superadmin', 'admin'])
            ->orWhereNotNull('employee_id')
            ->orderBy('name', 'asc')
            ->get();

        return view('sugestaun.create', compact(
            'categories',
            'diresaunGerals',
            'diresaunNacionals',
            'departamentos',
            'seccaos',
            'superiors'
        ));
    }

    /**
     * Store a new anonymous suggestion or constructive criticism.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:suggestion_categories,id',
            'recipient_level' => 'required|in:diretor_geral,diretor_nacional,chefe_departamento,chefe_seccao,superior',
            'diresaun_geral_id' => 'nullable|exists:diresaun_gerals,id',
            'diresaun_nacional_id' => 'nullable|exists:diresaun_nacionals,id',
            'departamento_id' => 'nullable|exists:departamentos,id',
            'seccao_id' => 'nullable|exists:seccaos,id',
            'recipient_user_id' => 'nullable|exists:users,id',
            'description' => 'required|string|min:15',
            'solution_proposal' => 'nullable|string',
            'priority' => 'required|in:normal,importante,urjente',
            'anonymity_confirm' => 'required',
            'attachments.*' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240', // 10MB max
        ]);

        $category = SuggestionCategory::findOrFail($request->category_id);

        // Generate unique Protocol Number: SC-YYYY-XXXXXX
        $year = date('Y');
        $lastId = Suggestion::whereYear('created_at', $year)->count() + 1;
        $protocolNumber = sprintf('SC-%s-%06d', $year, $lastId);

        // Generate private, unguessable tracking token (32 hex characters)
        $trackingToken = 'sc_trk_' . Str::random(26);

        // Recipient title resolution
        $recipientTitle = null;
        if ($request->recipient_user_id) {
            $recUser = User::find($request->recipient_user_id);
            $recipientTitle = $recUser ? $recUser->name : null;
        } elseif ($request->seccao_id) {
            $sec = Seccao::find($request->seccao_id);
            $recipientTitle = $sec ? 'Chefe Seksaun ' . $sec->naran : null;
        } elseif ($request->departamento_id) {
            $dep = Departamento::find($request->departamento_id);
            $recipientTitle = $dep ? 'Chefe Departamentu ' . $dep->naran : null;
        } elseif ($request->diresaun_nacional_id) {
            $dn = DiresaunNacional::find($request->diresaun_nacional_id);
            $recipientTitle = $dn ? 'Diretor Nasionál ' . $dn->naran : null;
        } elseif ($request->diresaun_geral_id) {
            $dg = DiresaunGeral::find($request->diresaun_geral_id);
            $recipientTitle = $dg ? 'Diretor Jerál ' . $dg->naran : null;
        }

        DB::beginTransaction();
        try {
            // 1. Create Suggestion Record (STRICTLY NO AUTHOR ID!)
            $suggestion = Suggestion::create([
                'protocol_number' => $protocolNumber,
                'tracking_token' => $trackingToken,
                'title' => $request->title,
                'category_id' => $category->id,
                'category_name' => $category->name,
                'priority' => $request->priority,
                'recipient_level' => $request->recipient_level,
                'diresaun_geral_id' => $request->diresaun_geral_id,
                'diresaun_nacional_id' => $request->diresaun_nacional_id,
                'departamento_id' => $request->departamento_id,
                'seccao_id' => $request->seccao_id,
                'recipient_user_id' => $request->recipient_user_id,
                'recipient_title' => $recipientTitle,
                'description' => $request->description,
                'solution_proposal' => $request->solution_proposal,
                'status' => 'submetidu',
                'current_handler_id' => $request->recipient_user_id,
                'is_anonymous' => true,
            ]);

            // 2. Securely store tracking token for logged-in user in isolated table
            if (auth()->check()) {
                SuggestionAuthorToken::create([
                    'user_id' => auth()->id(),
                    'suggestion_id' => $suggestion->id,
                    'tracking_token' => $trackingToken,
                ]);
            }

            // 3. Handle File Attachments in Private Storage
            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $originalName = $file->getClientOriginalName();
                    $fileType = $file->getClientMimeType() ?: $file->getClientOriginalExtension();
                    $fileSize = $file->getSize();
                    $path = $file->store('private/sugestoes/' . $suggestion->id, 'local');

                    SuggestionAttachment::create([
                        'suggestion_id' => $suggestion->id,
                        'uploaded_by_type' => 'anonymous_author',
                        'original_name' => $originalName,
                        'file_path' => $path,
                        'file_type' => $fileType,
                        'file_size' => $fileSize,
                    ]);
                }
            }

            // 4. Log Audit Event (Without author identity)
            SuggestionAuditLog::log($suggestion->id, null, 'submetidu', 'Sugestaun/Krítika anónimu submetidu ho susesu.');

            DB::commit();

            return redirect()->route('sugestaun.submitted_success', ['token' => $trackingToken]);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Erro ao submeter: ' . $e->getMessage());
        }
    }

    /**
     * Confirmation screen displaying Protocol Number and Private Tracking Token.
     */
    public function submittedSuccess(Request $request)
    {
        $token = $request->query('token');
        $suggestion = Suggestion::where('tracking_token', $token)->firstOrFail();

        return view('sugestaun.submitted_success', compact('suggestion'));
    }

    /**
     * Author's personal submissions list ("Ha'u nia Submisaun").
     */
    public function mySubmissions()
    {
        $user = auth()->user();

        // Query only suggestions associated with user's private tokens
        $suggestionIds = SuggestionAuthorToken::where('user_id', $user->id)
            ->pluck('suggestion_id');

        $submissions = Suggestion::whereIn('id', $suggestionIds)
            ->with(['category', 'responses'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('sugestaun.my_submissions', compact('submissions'));
    }

    /**
     * Public/Direct Tracking Screen by Protocol Number or Tracking Token.
     */
    public function track(Request $request)
    {
        $query = $request->query('code') ?: $request->input('code');
        $suggestion = null;
        $error = null;

        if ($query) {
            $cleaned = trim($query);
            $suggestion = Suggestion::where('tracking_token', $cleaned)
                ->orWhere('protocol_number', $cleaned)
                ->with(['category', 'responses', 'attachments'])
                ->first();

            if (!$suggestion) {
                $error = "La konsege hetan submisaun ho Kódigu / Númeru Protokolu: '{$cleaned}'. Favor verifika fali.";
            }
        }

        return view('sugestaun.track', compact('suggestion', 'query', 'error'));
    }

    /**
     * Anonymous Author sends follow-up clarification message / response.
     */
    public function addClarification(Request $request, $id)
    {
        $request->validate([
            'tracking_token' => 'required|string',
            'message' => 'required|string|min:5',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        ]);

        $suggestion = Suggestion::where('id', $id)
            ->where('tracking_token', $request->tracking_token)
            ->firstOrFail();

        DB::beginTransaction();
        try {
            $response = SuggestionResponse::create([
                'suggestion_id' => $suggestion->id,
                'sender_type' => 'anonymous_author',
                'authority_user_id' => null,
                'sender_display_title' => 'Autor Anónimu',
                'response_type' => 'klarifikasaun_autor',
                'message' => $request->message,
            ]);

            if ($request->hasFile('attachment')) {
                $file = $request->file('attachment');
                $path = $file->store('private/sugestoes/' . $suggestion->id, 'local');

                SuggestionAttachment::create([
                    'suggestion_id' => $suggestion->id,
                    'response_id' => $response->id,
                    'uploaded_by_type' => 'anonymous_author',
                    'original_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'file_type' => $file->getClientMimeType() ?: $file->getClientOriginalExtension(),
                    'file_size' => $file->getSize(),
                ]);
            }

            // Update status to "Iha Análise"
            $suggestion->update([
                'status' => 'em_analise',
            ]);

            SuggestionAuditLog::log($suggestion->id, null, 'klarifikasaun_autor', 'Autor anónimu haruka klarifikasaun adisionál.');

            DB::commit();

            return back()->with('success', 'Klarifikasaun anónimu haruka ona ho susesu ba autoridade responsável!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erro ao enviar clarificação: ' . $e->getMessage());
        }
    }
}
