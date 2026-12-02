<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Conversation;
use App\Models\ConversationMember;
use App\Models\Message;
use App\Models\MessageAttachment;
use App\Models\MessageStarred;
use App\Models\User;
use App\Models\Funcionario;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MensajenInternuController extends Controller
{
    /**
     * Display the main WhatsApp-style internal messaging interface
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        // Update current user presence
        $user->update([
            'last_seen_at' => now(),
            'presence_status' => $user->presence_status ?: 'online',
        ]);

        // Get all conversations user is a member of
        $convQuery = $user->conversations()
            ->with(['members.user', 'lastMessage.sender', 'lastMessage.attachments'])
            ->orderByDesc('last_message_at');

        $filter = $request->get('filter', 'all');
        $search = $request->get('search', '');

        // Optional filter: type (direct / group) or unread
        if ($filter === 'direct') {
            $convQuery->where('type', 'direct');
        } elseif ($filter === 'group') {
            $convQuery->where('type', 'group');
        }

        $conversations = $convQuery->get();

        // Compute unread counts and display info
        foreach ($conversations as $c) {
            $c->unread_count = $c->unreadCountFor($user->id);
            $c->display_title = $c->getDisplayTitle($user->id);
            $c->other_user = $c->getOtherUser($user->id);
        }

        if ($request->get('filter') === 'unread') {
            $conversations = $conversations->filter(fn($c) => $c->unread_count > 0)->values();
        }

        // Active conversation
        $activeConversation = null;
        $activeMessages = collect();
        $activeConversationId = $request->get('c') ?: $request->get('id');

        if ($activeConversationId) {
            $activeConversation = Conversation::with(['members.user', 'creator'])
                ->where('id', $activeConversationId)
                ->whereHas('members', fn($q) => $q->where('user_id', $user->id))
                ->first();

            if ($activeConversation) {
                // Mark conversation as read for current user
                $lastMsg = Message::where('conversation_id', $activeConversation->id)->orderByDesc('id')->first();
                ConversationMember::where('conversation_id', $activeConversation->id)
                    ->where('user_id', $user->id)
                    ->update([
                        'last_read_message_id' => $lastMsg ? $lastMsg->id : null,
                        'last_read_at' => now(),
                    ]);

                // Load messages
                $activeMessages = Message::with(['sender', 'replyTo', 'attachments', 'stars'])
                    ->where('conversation_id', $activeConversation->id)
                    ->orderBy('created_at', 'asc')
                    ->take(200)
                    ->get();

                $activeConversation->display_title = $activeConversation->getDisplayTitle($user->id);
                $activeConversation->other_user = $activeConversation->getOtherUser($user->id);
            }
        }

        // Contact directory for New Chat modal (Users & Funcionarios)
        $directoryUsers = User::where('id', '!=', $user->id)
            ->where('status', 'Ativu')
            ->orderBy('name')
            ->get();

        // Also fetch active funcionarios with position/dept info for the contact directory
        $directoryFuncionarios = Funcionario::select('id', 'numero_id', 'naran_kompletu', 'cargo', 'diresaun_nacional', 'departamento', 'fotografia', 'email')
            ->whereNotNull('naran_kompletu')
            ->orderBy('naran_kompletu')
            ->take(150)
            ->get();

        // Directorate & Department list for creating pre-built department groups
        $diresoensList = Funcionario::whereNotNull('diresaun_nacional')->distinct()->pluck('diresaun_nacional')->sort();
        $departamentosList = Funcionario::whereNotNull('departamento')->distinct()->pluck('departamento')->sort();

        $contacts = $directoryUsers;
        $messages = $activeMessages;

        return view('mensajen.index', compact(
            'user',
            'conversations',
            'activeConversation',
            'activeMessages',
            'messages',
            'contacts',
            'directoryUsers',
            'directoryFuncionarios',
            'diresoensList',
            'departamentosList',
            'filter',
            'search'
        ));
    }

    /**
     * AJAX endpoint to poll for new messages in the active conversation
     */
    public function getMessages(Request $request, $id)
    {
        $user = auth()->user();
        $user->update(['last_seen_at' => now()]);

        $conversation = Conversation::where('id', $id)
            ->whereHas('members', fn($q) => $q->where('user_id', $user->id))
            ->firstOrFail();

        $query = Message::with(['sender', 'replyTo', 'attachments', 'stars'])
            ->where('conversation_id', $conversation->id);

        if ($request->filled('after_id')) {
            $query->where('id', '>', (int)$request->after_id);
        }

        $messages = $query->orderBy('created_at', 'asc')->get();

        // Mark as read
        $lastMsg = $messages->last() ?: Message::where('conversation_id', $conversation->id)->orderByDesc('id')->first();
        if ($lastMsg) {
            ConversationMember::where('conversation_id', $conversation->id)
                ->where('user_id', $user->id)
                ->update([
                    'last_read_message_id' => $lastMsg->id,
                    'last_read_at' => now(),
                ]);
        }

        // Check if other user is online (for direct chats)
        $otherUser = $conversation->getOtherUser($user->id);
        $otherUserStatus = null;
        if ($otherUser) {
            $otherUser->refresh();
            $otherUserStatus = [
                'is_online' => $otherUser->is_online,
                'presence_label' => $otherUser->presence_label,
                'last_seen' => $otherUser->last_seen_at ? $otherUser->last_seen_at->diffForHumans() : 'Deskoñesidu',
            ];
        }

        return response()->json([
            'status' => 'success',
            'messages' => $messages,
            'other_user_status' => $otherUserStatus,
            'unread_total' => $user->unreadMessagesCount(),
        ]);
    }

    /**
     * Send a new message (text and/or file attachments)
     */
    public function sendMessage(Request $request)
    {
        $request->validate([
            'conversation_id' => 'required|exists:conversations,id',
            'body' => 'nullable|string|max:5000',
            'reply_to_id' => 'nullable|exists:messages,id',
            'attachment' => 'nullable|file|max:25600', // Max 25MB
        ]);

        $user = auth()->user();
        $user->update(['last_seen_at' => now()]);

        $conversation = Conversation::where('id', $request->conversation_id)
            ->whereHas('members', fn($q) => $q->where('user_id', $user->id))
            ->firstOrFail();

        $request->validate([
            'conversation_id' => 'required|integer|exists:conversations,id',
            'body'            => 'nullable|string|max:5000',
            'reply_to_id'     => 'nullable|integer|exists:messages,id',
            'attachment'      => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,webp,txt,zip|max:10240',
        ]);

        // Message must have body or attachment
        if (empty(trim((string)$request->body)) && !$request->hasFile('attachment')) {
            return response()->json([
                'status' => 'error',
                'message' => 'Favor hakerek mensajen ka hili arkivu ida atu haruka.'
            ], 422);
        }

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'user_id' => $user->id,
            'body' => trim((string)$request->body),
            'reply_to_id' => $request->reply_to_id ?: null,
        ]);

        // Handle attachment upload
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $originalName = $file->getClientOriginalName();
            $extension = strtolower($file->getClientOriginalExtension());
            $fileSize = $file->getSize();

            $uploadDir = public_path('uploads/mensajen_files');
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $fileName = 'msg_' . time() . '_' . Str::random(8) . '.' . $extension;
            $file->move($uploadDir, $fileName);
            $filePath = 'uploads/mensajen_files/' . $fileName;

            MessageAttachment::create([
                'message_id' => $message->id,
                'file_path' => $filePath,
                'file_name' => $originalName,
                'file_size' => $fileSize,
                'file_type' => $extension,
            ]);
        }

        // Update conversation last_message
        $conversation->update([
            'last_message_id' => $message->id,
            'last_message_at' => now(),
        ]);

        // Mark as read for sender
        ConversationMember::where('conversation_id', $conversation->id)
            ->where('user_id', $user->id)
            ->update([
                'last_read_message_id' => $message->id,
                'last_read_at' => now(),
            ]);

        $message->load(['sender', 'replyTo', 'attachments']);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => $message,
            ]);
        }

        return redirect()->route('mensajen.index', ['c' => $conversation->id]);
    }

    /**
     * Start or open a direct 1-on-1 chat
     */
    public function startDirectChat(Request $request)
    {
        $user = auth()->user();

        // Can receive user_id directly or funcionario_id or recipient_id
        $targetUserId = $request->user_id ?: $request->recipient_id;

        if (!$targetUserId && $request->filled('funcionario_id')) {
            $func = Funcionario::find($request->funcionario_id);
            if ($func) {
                // Find or auto-provision a user account for employee if missing
                $targetUser = User::where('employee_id', $func->numero_id)->first();
                if (!$targetUser) {
                    $cleanUsername = 'user_' . strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $func->numero_id ?: $func->id));
                    $targetUser = User::firstOrCreate(
                        ['email' => $func->email ?: ($cleanUsername . '@mi.gov.tl')],
                        [
                            'name' => $func->naran_kompletu,
                            'username' => $cleanUsername,
                            'password' => \Illuminate\Support\Facades\Hash::make(Str::random(24)),
                            'role' => 'user',
                            'employee_id' => $func->numero_id,
                            'status' => 'Ativu',
                        ]
                    );
                }
                $targetUserId = $targetUser->id;
            }
        }

        if (!$targetUserId || (int)$targetUserId === (int)$user->id) {
            return redirect()->route('mensajen.index')->with('error', 'Utilizadór inválidu.');
        }

        // Check if direct conversation already exists
        $existingConvId = DB::table('conversations as c')
            ->join('conversation_members as m1', 'c.id', '=', 'm1.conversation_id')
            ->join('conversation_members as m2', 'c.id', '=', 'm2.conversation_id')
            ->where('c.type', 'direct')
            ->where('m1.user_id', $user->id)
            ->where('m2.user_id', $targetUserId)
            ->value('c.id');

        if ($existingConvId) {
            return redirect()->route('mensajen.index', ['c' => $existingConvId]);
        }

        // Create new direct conversation
        $conv = Conversation::create([
            'type' => 'direct',
            'created_by' => $user->id,
            'last_message_at' => now(),
        ]);

        ConversationMember::create([
            'conversation_id' => $conv->id,
            'user_id' => $user->id,
            'role' => 'admin',
        ]);

        ConversationMember::create([
            'conversation_id' => $conv->id,
            'user_id' => $targetUserId,
            'role' => 'member',
        ]);

        return redirect()->route('mensajen.index', ['c' => $conv->id]);
    }

    /**
     * Create a new group chat
     */
    public function createGroup(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:150',
            'description' => 'nullable|string|max:1000',
            'members' => 'required|array|min:1',
            'members.*' => 'exists:users,id',
            'avatar' => 'nullable|image|max:3072',
        ], [
            'title.required' => 'Favor fó naran ba grupu foun.',
            'members.required' => 'Favor hili membru pelumenus ida ba grupu.',
        ]);

        $user = auth()->user();

        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $filename = 'grp_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/mensajen_files'), $filename);
            $avatarPath = 'uploads/mensajen_files/' . $filename;
        }

        $group = Conversation::create([
            'type' => 'group',
            'title' => trim($request->title),
            'description' => $request->description,
            'avatar' => $avatarPath,
            'created_by' => $user->id,
            'last_message_at' => now(),
        ]);

        // Add creator as Admin
        ConversationMember::create([
            'conversation_id' => $group->id,
            'user_id' => $user->id,
            'role' => 'admin',
        ]);

        // Add selected members
        foreach ($request->members as $memberId) {
            if ((int)$memberId !== (int)$user->id) {
                ConversationMember::create([
                    'conversation_id' => $group->id,
                    'user_id' => $memberId,
                    'role' => 'member',
                ]);
            }
        }

        // Create welcome system message
        $sysMsg = Message::create([
            'conversation_id' => $group->id,
            'user_id' => $user->id,
            'body' => "🎉 {$user->name} kria grupu \"{$group->title}\".",
        ]);

        $group->update(['last_message_id' => $sysMsg->id]);

        return redirect()->route('mensajen.index', ['c' => $group->id])
            ->with('success', 'Grupu "' . $group->title . '" kria ho susessu!');
    }

    /**
     * Add member to an existing group
     */
    public function addMember(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $user = auth()->user();
        $group = Conversation::where('id', $id)->where('type', 'group')->firstOrFail();

        // Check user is admin of group or system admin
        $isGroupAdmin = ConversationMember::where('conversation_id', $group->id)
            ->where('user_id', $user->id)
            ->where('role', 'admin')
            ->exists() || $user->isAdmin();

        if (!$isGroupAdmin) {
            return back()->with('error', 'Ita la iha autorizasaun atu aumenta membru ba grupu ne\'e.');
        }

        $alreadyMember = ConversationMember::where('conversation_id', $group->id)
            ->where('user_id', $request->user_id)
            ->exists();

        if (!$alreadyMember) {
            ConversationMember::create([
                'conversation_id' => $group->id,
                'user_id' => $request->user_id,
                'role' => 'member',
            ]);

            $newMember = User::find($request->user_id);
            Message::create([
                'conversation_id' => $group->id,
                'user_id' => $user->id,
                'body' => "👋 {$user->name} aumenta {$newMember->name} ba grupu.",
            ]);
        }

        return back()->with('success', 'Membru foun aumenta tiha ona.');
    }

    /**
     * Leave or remove member from group
     */
    public function removeMember(Request $request, $id, $userId)
    {
        $currentUser = auth()->user();
        $group = Conversation::where('id', $id)->where('type', 'group')->firstOrFail();

        $isSelf = (int)$currentUser->id === (int)$userId;
        $isGroupAdmin = ConversationMember::where('conversation_id', $group->id)
            ->where('user_id', $currentUser->id)
            ->where('role', 'admin')
            ->exists() || $currentUser->isAdmin();

        if (!$isSelf && !$isGroupAdmin) {
            return back()->with('error', 'Ita la iha autorizasaun atu hasai membru ne\'e.');
        }

        ConversationMember::where('conversation_id', $group->id)
            ->where('user_id', $userId)
            ->delete();

        $targetUser = User::find($userId);
        $actionText = $isSelf ? "sai husi grupu" : "hasai {$targetUser->name} husi grupu";

        Message::create([
            'conversation_id' => $group->id,
            'user_id' => $currentUser->id,
            'body' => "ℹ️ {$currentUser->name} {$actionText}.",
        ]);

        if ($isSelf) {
            return redirect()->route('mensajen.index')->with('success', 'Ita sai tiha ona husi grupu.');
        }

        return back()->with('success', 'Membru hasai tiha ona.');
    }

    /**
     * Download message attachment with security check
     */
    public function downloadAttachment($id)
    {
        $user = auth()->user();
        $attachment = MessageAttachment::with('message.conversation.members')->findOrFail($id);

        // Verify user is member of conversation
        $isMember = $attachment->message->conversation->members->contains('user_id', $user->id) || $user->isSuperAdmin();
        if (!$isMember) {
            abort(403, 'Aksesu la autorizadu ba arkivu ne\'e.');
        }

        $fullPath = public_path($attachment->file_path);
        if (!file_exists($fullPath)) {
            abort(404, 'Arkivu la hetan iha servidór.');
        }

        return response()->download($fullPath, $attachment->file_name);
    }

    /**
     * Soft delete message
     */
    public function deleteMessage($id)
    {
        $user = auth()->user();
        $message = Message::with('conversation.members')->findOrFail($id);

        $isSender = (int)$message->user_id === (int)$user->id;
        $isAdmin = $user->isSuperAdmin();

        if (!$isSender && !$isAdmin) {
            return response()->json(['status' => 'error', 'message' => 'La iha autorizasaun atu apaga mensajen ne\'e.'], 403);
        }

        $message->update([
            'is_deleted' => true,
            'body' => '🚫 Mensajen ne\'e apaga ona.',
        ]);

        return response()->json(['status' => 'success']);
    }

    /**
     * Star / Unstar message
     */
    public function toggleStar($id)
    {
        $user = auth()->user();
        $message = Message::with('conversation.members')->findOrFail($id);
        $isMember = $message->conversation->members->contains('user_id', $user->id) || $user->isSuperAdmin();
        if (!$isMember) {
            return response()->json(['status' => 'error', 'message' => 'Aksesu la autorizadu.'], 403);
        }

        $star = MessageStarred::where('user_id', $user->id)->where('message_id', $id)->first();

        if ($star) {
            $star->delete();
            return response()->json(['status' => 'unstarred']);
        }

        MessageStarred::create([
            'user_id' => $user->id,
            'message_id' => $id,
        ]);

        return response()->json(['status' => 'starred']);
    }

    /**
     * Update manual presence status (online, busy, away, offline)
     */
    public function updatePresence(Request $request)
    {
        $request->validate([
            'status' => 'required|in:online,busy,away,offline',
        ]);

        $user = auth()->user();
        $user->update([
            'presence_status' => $request->status,
            'last_seen_at' => now(),
        ]);

        return response()->json(['status' => 'success', 'presence' => $request->status]);
    }

    /**
     * Lightweight unread count poller for navbar & sidebar
     */
    public function getUnreadSummary()
    {
        $user = auth()->user();
        $user->update(['last_seen_at' => now()]);

        return response()->json([
            'status' => 'success',
            'unread_total' => $user->unreadMessagesCount(),
        ]);
    }
}
