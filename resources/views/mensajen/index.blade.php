@extends('layouts.app')

@section('page_title', 'Mensajen Internu (Komunikasaun Institusionál)')

@section('content')
<style>
    /* WhatsApp Web Style UI */
    .chat-app-container {
        height: calc(100vh - 120px);
        min-height: 580px;
        background: #ffffff;
        border-radius: 14px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        overflow: hidden;
        display: flex;
        border: 1px solid #e2e8f0;
    }

    /* Left Sidebar */
    .chat-sidebar {
        width: 380px;
        min-width: 320px;
        max-width: 420px;
        border-right: 1px solid #e9ecef;
        background: #ffffff;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .chat-sidebar-header {
        background: #f0f2f5;
        padding: 12px 16px;
        border-bottom: 1px solid #e2e8f0;
    }

    .chat-sidebar-search {
        padding: 10px 14px;
        background: #ffffff;
        border-bottom: 1px solid #f1f3f5;
    }

    .chat-filter-pills {
        padding: 6px 14px 10px 14px;
        display: flex;
        gap: 6px;
        overflow-x: auto;
        white-space: nowrap;
    }

    .chat-filter-pills .pill-btn {
        padding: 4px 12px;
        border-radius: 16px;
        font-size: 0.78rem;
        font-weight: 500;
        border: 1px solid #e2e8f0;
        background: #f8f9fa;
        color: #495057;
        text-decoration: none;
        transition: all 0.15s ease-in-out;
    }

    .chat-filter-pills .pill-btn.active,
    .chat-filter-pills .pill-btn:hover {
        background: #0d6efd;
        color: #ffffff;
        border-color: #0d6efd;
    }

    .chat-conv-list {
        flex: 1;
        overflow-y: auto;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .chat-conv-item {
        display: flex;
        align-items: center;
        padding: 12px 16px;
        border-bottom: 1px solid #f8f9fa;
        cursor: pointer;
        transition: background 0.15s ease;
        text-decoration: none;
        color: inherit;
        position: relative;
    }

    .chat-conv-item:hover {
        background: #f8f9fa;
        color: inherit;
    }

    .chat-conv-item.active {
        background: #eef2f6;
        border-left: 4px solid #0d6efd;
    }

    .avatar-wrapper {
        position: relative;
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        margin-right: 12px;
    }

    .avatar-img {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        object-fit: cover;
        background: #dee2e6;
    }

    .status-dot {
        position: absolute;
        bottom: 1px;
        right: 1px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        border: 2px solid #ffffff;
    }
    .status-dot.online { background-color: #28a745; }
    .status-dot.busy { background-color: #dc3545; }
    .status-dot.away { background-color: #fd7e14; }
    .status-dot.offline { background-color: #adb5bd; }

    .chat-conv-info {
        flex: 1;
        min-width: 0;
    }

    .chat-conv-title {
        font-size: 0.92rem;
        font-weight: 600;
        color: #212529;
        margin-bottom: 2px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .chat-conv-title .title-text {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .chat-conv-title .time-text {
        font-size: 0.72rem;
        font-weight: 400;
        color: #6c757d;
        flex-shrink: 0;
        margin-left: 6px;
    }

    .chat-conv-snippet {
        font-size: 0.8rem;
        color: #6c757d;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        display: flex;
        align-items: center;
    }

    /* Right Chat Main Window */
    .chat-main {
        flex: 1;
        display: flex;
        flex-direction: column;
        height: 100%;
        background: #efeae2;
        position: relative;
    }

    .chat-header {
        background: #f0f2f5;
        padding: 10px 18px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        z-index: 10;
    }

    /* WhatsApp-like message background pattern */
    .chat-messages-container {
        flex: 1;
        overflow-y: auto;
        padding: 20px 24px;
        display: flex;
        flex-direction: column;
        gap: 10px;
        background-color: #efeae2;
        background-image: radial-gradient(#d3c7b8 0.75px, transparent 0.75px), radial-gradient(#d3c7b8 0.75px, #efeae2 0.75px);
        background-size: 30px 30px;
        background-position: 0 0, 15px 15px;
    }

    /* Message Bubbles */
    .message-row {
        display: flex;
        margin-bottom: 2px;
    }

    .message-row.outgoing {
        justify-content: flex-end;
    }

    .message-row.incoming {
        justify-content: flex-start;
    }

    .message-bubble {
        max-width: 68%;
        min-width: 140px;
        padding: 7px 12px 6px 12px;
        border-radius: 8px;
        position: relative;
        font-size: 0.88rem;
        line-height: 1.38;
        box-shadow: 0 1px 2px rgba(0,0,0,0.13);
        word-wrap: break-word;
    }

    .message-row.outgoing .message-bubble {
        background-color: #d9fdd3;
        border-top-right-radius: 2px;
        color: #111b21;
    }

    .message-row.incoming .message-bubble {
        background-color: #ffffff;
        border-top-left-radius: 2px;
        color: #111b21;
    }

    .bubble-sender {
        font-size: 0.76rem;
        font-weight: 700;
        color: #198754;
        margin-bottom: 3px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .bubble-meta {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 4px;
        font-size: 0.68rem;
        color: #667781;
        margin-top: 3px;
        user-select: none;
    }

    .reply-preview-box {
        background: rgba(0,0,0,0.05);
        border-left: 4px solid #198754;
        padding: 4px 8px;
        border-radius: 4px;
        margin-bottom: 6px;
        font-size: 0.76rem;
    }

    .reply-preview-box .reply-sender {
        font-weight: 600;
        color: #198754;
    }

    .attachment-card {
        background: rgba(255,255,255,0.7);
        border: 1px solid rgba(0,0,0,0.08);
        border-radius: 8px;
        padding: 8px 10px;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .attachment-img-preview {
        max-width: 100%;
        max-height: 280px;
        border-radius: 6px;
        cursor: pointer;
        transition: opacity 0.2s;
    }

    .attachment-img-preview:hover {
        opacity: 0.95;
    }

    .chat-footer {
        background: #f0f2f5;
        padding: 10px 16px;
        border-top: 1px solid #e2e8f0;
        position: relative;
    }

    .reply-banner, .file-banner {
        background: #ffffff;
        border-left: 4px solid #0d6efd;
        padding: 6px 12px;
        border-radius: 6px;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 0.8rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }

    .date-badge {
        align-self: center;
        background: rgba(255, 255, 255, 0.92);
        color: #54656f;
        padding: 4px 14px;
        border-radius: 8px;
        font-size: 0.74rem;
        font-weight: 500;
        box-shadow: 0 1px 2px rgba(0,0,0,0.08);
        margin: 6px 0;
    }

    .empty-chat-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 100%;
        color: #6c757d;
        text-align: center;
        padding: 30px;
        background: #f8f9fa;
    }

    .bubble-actions {
        opacity: 0;
        position: absolute;
        top: 2px;
        right: 4px;
        transition: opacity 0.15s ease-in-out;
    }

    .message-bubble:hover .bubble-actions {
        opacity: 1;
    }

    .bubble-actions .dropdown-toggle::after {
        display: none;
    }

    @media (max-width: 768px) {
        .chat-sidebar {
            width: 100%;
            max-width: 100%;
            display: {{ $activeConversation ? 'none' : 'flex' }};
        }
        .chat-main {
            display: {{ $activeConversation ? 'flex' : 'none' }};
        }
    }
</style>

<div class="container-fluid px-0">
    <!-- Main Chat Shell -->
    <div class="chat-app-container">

        <!-- ============================================================ -->
        <!-- SIDEBAR (PARTE KARUK)                                         -->
        <!-- ============================================================ -->
        <div class="chat-sidebar">
            <!-- Sidebar Header -->
            <div class="chat-sidebar-header d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <div class="avatar-wrapper" style="width: 40px; height: 40px;">
                        <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="avatar-img" style="width: 40px; height: 40px;">
                        <span class="status-dot {{ $user->presence_status }}" id="currentUserDot"></span>
                    </div>
                    <div>
                        <div class="fw-bold text-dark small mb-0 text-truncate" style="max-width: 130px;" title="{{ $user->name }}">{{ $user->name }}</div>
                        <div class="dropdown">
                            <a href="#" class="dropdown-toggle text-decoration-none text-muted" style="font-size: 0.7rem;" data-bs-toggle="dropdown" id="presenceDropdownLabel">
                                {{ ucfirst($user->presence_status ?? 'online') }}
                            </a>
                            <ul class="dropdown-menu shadow-sm border-0 small">
                                <li><a class="dropdown-item py-1" href="javascript:void(0)" onclick="setPresence('online')"><span class="badge bg-success me-1">&bull;</span> Online</a></li>
                                <li><a class="dropdown-item py-1" href="javascript:void(0)" onclick="setPresence('busy')"><span class="badge bg-danger me-1">&bull;</span> Busy / Ocupado</a></li>
                                <li><a class="dropdown-item py-1" href="javascript:void(0)" onclick="setPresence('away')"><span class="badge bg-warning text-dark me-1">&bull;</span> Away / Ausente</a></li>
                                <li><a class="dropdown-item py-1" href="javascript:void(0)" onclick="setPresence('offline')"><span class="badge bg-secondary me-1">&bull;</span> Offline</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Quick Action Buttons -->
                <div class="d-flex align-items-center gap-1">
                    <button type="button" class="btn btn-light rounded-circle shadow-sm btn-sm" title="Mensajen Foun (Diretu)" data-bs-toggle="modal" data-bs-target="#modalNewChat" style="width: 34px; height: 34px;">
                        <i class="bi bi-chat-plus-fill text-primary"></i>
                    </button>
                    <button type="button" class="btn btn-light rounded-circle shadow-sm btn-sm" title="Kria Grupu Foun" data-bs-toggle="modal" data-bs-target="#modalNewGroup" style="width: 34px; height: 34px;">
                        <i class="bi bi-people-fill text-success"></i>
                    </button>
                </div>
            </div>

            <!-- Search Bar -->
            <div class="chat-sidebar-search">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control bg-light border-start-0" id="convSearchInput" placeholder="Buka konversasaun ka funsionáriu..." onkeyup="filterConversationsList()">
                </div>
            </div>

            <!-- Filter Pills -->
            <div class="chat-filter-pills">
                <a href="{{ route('mensajen.index', ['filter' => 'all']) }}" class="pill-btn {{ $filter === 'all' ? 'active' : '' }}">Hotu-hotu</a>
                <a href="{{ route('mensajen.index', ['filter' => 'unread']) }}" class="pill-btn {{ $filter === 'unread' ? 'active' : '' }}">
                    Seidauk Lee
                    @if(!empty($totalUnreadMessagesCount) && $totalUnreadMessagesCount > 0)
                        <span class="badge bg-danger rounded-pill ms-1">{{ $totalUnreadMessagesCount }}</span>
                    @endif
                </a>
                <a href="{{ route('mensajen.index', ['filter' => 'direct']) }}" class="pill-btn {{ $filter === 'direct' ? 'active' : '' }}">Diretu</a>
                <a href="{{ route('mensajen.index', ['filter' => 'group']) }}" class="pill-btn {{ $filter === 'group' ? 'active' : '' }}">Grupu</a>
            </div>

            <!-- Conversation List -->
            <div class="chat-conv-list" id="convListContainer">
                @forelse($conversations as $conv)
                    @php
                        $isActive = $activeConversation && $activeConversation->id === $conv->id;
                        $displayTitle = $conv->getDisplayTitle($user);
                        $displayAvatar = $conv->getDisplayAvatar($user);
                        $otherUser = $conv->getOtherUser($user);
                        $unreadCount = $conv->unreadCountFor($user);
                        $lastMsg = $conv->lastMessage;
                    @endphp
                    <a href="{{ route('mensajen.index', ['id' => $conv->id, 'filter' => $filter]) }}" 
                       class="chat-conv-item {{ $isActive ? 'active' : '' }}" 
                       data-title="{{ strtolower($displayTitle) }}"
                       data-conv-id="{{ $conv->id }}">
                        <div class="avatar-wrapper">
                            <img src="{{ $displayAvatar }}" alt="{{ $displayTitle }}" class="avatar-img">
                            @if($conv->isDirect() && $otherUser)
                                <span class="status-dot {{ $otherUser->presence_status }}"></span>
                            @endif
                        </div>
                        <div class="chat-conv-info">
                            <div class="chat-conv-title">
                                <span class="title-text">{{ $displayTitle }}</span>
                                <span class="time-text">
                                    @if($conv->last_message_at)
                                        {{ $conv->last_message_at->isToday() ? $conv->last_message_at->format('H:i') : $conv->last_message_at->format('d/m') }}
                                    @endif
                                </span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="chat-conv-snippet">
                                    @if($lastMsg)
                                        @if($lastMsg->user_id === $user->id)
                                            <span class="text-primary me-1"><i class="bi bi-check2-all"></i></span>
                                        @endif
                                        @if($lastMsg->attachments->isNotEmpty())
                                            <i class="bi bi-paperclip me-1"></i>
                                        @endif
                                        <span>{{ Str::limit($lastMsg->body ?: 'Arkivu anexo', 32) }}</span>
                                    @else
                                        <span class="fst-italic text-muted">Hahú konversasaun...</span>
                                    @endif
                                </div>
                                @if($unreadCount > 0)
                                    <span class="badge rounded-pill bg-success fw-bold" style="font-size: 0.7rem;">{{ $unreadCount }}</span>
                                @endif
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="text-center text-muted p-4 small">
                        <i class="bi bi-chat-square-text fs-2 d-block text-secondary mb-2"></i>
                        Seidauk iha konversasaun.<br>
                        Klik iha botão <strong>Mensajen Foun</strong> atu hahú.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- ============================================================ -->
        <!-- CHAT WINDOW (PARTE LOOS)                                      -->
        <!-- ============================================================ -->
        <div class="chat-main">
            @if($activeConversation)
                @php
                    $activeTitle = $activeConversation->getDisplayTitle($user);
                    $activeAvatar = $activeConversation->getDisplayAvatar($user);
                    $otherUser = $activeConversation->getOtherUser($user);
                    $isGroup = $activeConversation->isGroup();
                @endphp

                <!-- Active Chat Header -->
                <div class="chat-header">
                    <div class="d-flex align-items-center gap-2">
                        <!-- Back to List button for Mobile -->
                        <a href="{{ route('mensajen.index') }}" class="btn btn-sm btn-light d-md-none me-1">
                            <i class="bi bi-arrow-left"></i>
                        </a>

                        <div class="avatar-wrapper" style="width: 42px; height: 42px;">
                            <img src="{{ $activeAvatar }}" alt="{{ $activeTitle }}" class="avatar-img" style="width: 42px; height: 42px;">
                            @if(!$isGroup && $otherUser)
                                <span class="status-dot {{ $otherUser->presence_status }}"></span>
                            @endif
                        </div>

                        <div>
                            <h6 class="mb-0 fw-bold text-dark" style="font-size: 0.95rem;">{{ $activeTitle }}</h6>
                            <small class="text-muted" style="font-size: 0.74rem;">
                                @if($isGroup)
                                    <i class="bi bi-people-fill text-primary me-1"></i>
                                    {{ $activeConversation->members->count() }} membru: 
                                    {{ Str::limit($activeConversation->members->pluck('user.name')->implode(', '), 45) }}
                                @else
                                    @if($otherUser)
                                        <span class="badge bg-light text-dark border me-1">{{ $otherUser->presence_label }}</span>
                                        @if($otherUserFunc = $otherUser->getFuncionarioRecord())
                                            &bull; {{ $otherUserFunc->kargo_actual ?? $otherUserFunc->departamentu ?? 'Funsionáriu' }}
                                        @endif
                                    @endif
                                @endif
                            </small>
                        </div>
                    </div>

                    <!-- Header Options -->
                    <div class="d-flex align-items-center gap-1">
                        @if($isGroup)
                            <button type="button" class="btn btn-light btn-sm rounded-circle shadow-sm" title="Informasaun Grupu & Membru" data-bs-toggle="modal" data-bs-target="#modalGroupInfo" style="width: 36px; height: 36px;">
                                <i class="bi bi-info-circle-fill text-primary"></i>
                            </button>
                        @endif
                    </div>
                </div>

                <!-- Message Bubbles Container -->
                <div class="chat-messages-container" id="messagesContainer">
                    @php $lastDate = null; @endphp
                    @forelse($messages as $msg)
                        @php
                            $msgDate = $msg->created_at->format('Y-m-d');
                            $isOutgoing = $msg->user_id === $user->id;
                        @endphp

                        @if($lastDate !== $msgDate)
                            <div class="date-badge">
                                @if($msg->created_at->isToday())
                                    Ohin
                                @elseif($msg->created_at->isYesterday())
                                    Horisehik
                                @else
                                    {{ $msg->created_at->format('d/m/Y') }}
                                @endif
                            </div>
                            @php $lastDate = $msgDate; @endphp
                        @endif

                        <div class="message-row {{ $isOutgoing ? 'outgoing' : 'incoming' }}" id="msg-row-{{ $msg->id }}" data-msg-id="{{ $msg->id }}">
                            <div class="message-bubble position-relative">

                                <!-- Message Dropdown Actions -->
                                <div class="dropdown bubble-actions">
                                    <button class="btn btn-sm btn-link text-muted p-0" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 0.75rem;">
                                        <i class="bi bi-chevron-down"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 small">
                                        <li>
                                            <a class="dropdown-item py-1" href="javascript:void(0)" onclick="setReply({{ $msg->id }}, '{{ addslashes($msg->sender->name ?? 'Utilizador') }}', '{{ addslashes(Str::limit($msg->body ?? 'Arkivu', 40)) }}')">
                                                <i class="bi bi-reply-fill text-primary me-2"></i>Responde (Reply)
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item py-1" href="javascript:void(0)" onclick="copyMessageText('{{ addslashes($msg->body) }}')">
                                                <i class="bi bi-clipboard me-2"></i>Kopia Mensajen
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item py-1" href="javascript:void(0)" onclick="toggleStarMessage({{ $msg->id }})">
                                                <i class="bi bi-star-fill text-warning me-2"></i>Favoritu (Star)
                                            </a>
                                        </li>
                                        @if($isOutgoing || $user->isSuperAdmin())
                                            <li><hr class="dropdown-divider my-1"></li>
                                            <li>
                                                <a class="dropdown-item py-1 text-danger" href="javascript:void(0)" onclick="deleteMessage({{ $msg->id }})">
                                                    <i class="bi bi-trash3-fill me-2"></i>Apaga Mensajen
                                                </a>
                                            </li>
                                        @endif
                                    </ul>
                                </div>

                                <!-- Sender Name for Group Chat -->
                                @if($isGroup && !$isOutgoing)
                                    <div class="bubble-sender">
                                        <i class="bi bi-person-fill"></i>
                                        <span>{{ $msg->sender->name ?? 'Utilizador' }}</span>
                                    </div>
                                @endif

                                <!-- Reply Box Preview -->
                                @if($msg->replyTo)
                                    <div class="reply-preview-box">
                                        <div class="reply-sender">{{ $msg->replyTo->sender->name ?? 'Utilizador' }}</div>
                                        <div class="text-truncate text-muted">{{ Str::limit($msg->replyTo->body ?: 'Arkivu anexo', 50) }}</div>
                                    </div>
                                @endif

                                <!-- Attachments -->
                                @if($msg->attachments->isNotEmpty())
                                    @foreach($msg->attachments as $att)
                                        @if($att->is_image)
                                            <div class="mb-2">
                                                <a href="{{ asset($att->file_path) }}" target="_blank">
                                                    <img src="{{ asset($att->file_path) }}" alt="{{ $att->file_name }}" class="attachment-img-preview">
                                                </a>
                                                <div class="small text-muted mt-1" style="font-size: 0.7rem;">
                                                    <i class="bi bi-image me-1"></i>{{ $att->file_name }} ({{ $att->human_file_size }})
                                                </div>
                                            </div>
                                        @else
                                            <div class="attachment-card">
                                                <i class="{{ $att->icon_class }} fs-2"></i>
                                                <div class="flex-grow-1 min-w-0" style="overflow: hidden;">
                                                    <div class="fw-semibold text-truncate small" title="{{ $att->file_name }}">{{ $att->file_name }}</div>
                                                    <div class="text-muted" style="font-size: 0.7rem;">{{ $att->human_file_size }}</div>
                                                </div>
                                                <a href="{{ route('mensajen.download', $att->id) }}" class="btn btn-sm btn-outline-primary" title="Download">
                                                    <i class="bi bi-download"></i>
                                                </a>
                                            </div>
                                        @endif
                                    @endforeach
                                @endif

                                <!-- Body Text -->
                                @if($msg->body)
                                    <div class="message-text" style="white-space: pre-wrap;">{{ $msg->body }}</div>
                                @endif

                                <!-- Meta Info (Time + Read receipt) -->
                                <div class="bubble-meta">
                                    <span>{{ $msg->created_at->format('H:i') }}</span>
                                    @if($isOutgoing)
                                        <i class="bi bi-check2-all text-primary" title="Haruka ona"></i>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="empty-chat-state">
                            <i class="bi bi-chat-heart-fill fs-1 text-success mb-2"></i>
                            <h6 class="fw-bold">Konversasaun Foun</h6>
                            <p class="small text-muted mb-0">Hakerek mensajen dahuluk atu komesa ko'alia ho membru ka kolega servisu.</p>
                        </div>
                    @endforelse
                </div>

                <!-- Footer Input Area -->
                <div class="chat-footer">
                    <!-- Reply Banner (Hidden by default) -->
                    <div id="replyBanner" class="reply-banner d-none">
                        <div>
                            <span class="fw-bold text-primary small d-block">Responde ba <span id="replySenderName"></span>:</span>
                            <span class="text-muted small text-truncate d-block" id="replyPreviewText" style="max-width: 450px;"></span>
                        </div>
                        <button type="button" class="btn btn-sm btn-link text-danger p-0" onclick="cancelReply()">
                            <i class="bi bi-x-circle-fill fs-5"></i>
                        </button>
                    </div>

                    <!-- File Selected Banner (Hidden by default) -->
                    <div id="fileBanner" class="file-banner d-none">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-file-earmark-check-fill text-success fs-5"></i>
                            <div>
                                <span class="fw-semibold small d-block" id="fileNamePreview"></span>
                                <span class="text-muted small" id="fileSizePreview"></span>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-link text-danger p-0" onclick="cancelFile()">
                            <i class="bi bi-x-circle-fill fs-5"></i>
                        </button>
                    </div>

                    <!-- Message Form -->
                    <form id="messageForm" enctype="multipart/form-data" onsubmit="handleSendMessage(event)">
                        @csrf
                        <input type="hidden" name="conversation_id" value="{{ $activeConversation->id }}">
                        <input type="hidden" name="reply_to_id" id="replyToInput" value="">
                        <input type="file" name="attachment" id="chatFileInput" class="d-none" 
                               accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png,.webp,.zip,.txt" 
                               onchange="handleFileSelected(this)">

                        <div class="input-group">
                            <button class="btn btn-light text-secondary border" type="button" onclick="document.getElementById('chatFileInput').click()" title="Anexa Arkivu (PDF, Word, Excel, Imagem, ZIP to'o 25MB)">
                                <i class="bi bi-paperclip fs-5"></i>
                            </button>
                            <textarea class="form-control" name="body" id="messageBodyInput" rows="1" 
                                      placeholder="Hakerek mensajen... (Enter atu haruka, Shift+Enter ba liña foun)" 
                                      style="resize: none;" onkeydown="handleTextareaKeydown(event)"></textarea>
                            <button class="btn btn-success px-3" type="submit" id="btnSend">
                                <i class="bi bi-send-fill"></i>
                            </button>
                        </div>
                    </form>
                </div>

            @else
                <!-- No Conversation Selected (Welcome State) -->
                <div class="empty-chat-state">
                    <img src="{{ asset('images/logo_rdtl.png') }}" alt="RDTL Logo" class="mb-3" style="width: 80px; height: 80px; object-fit: contain; filter: drop-shadow(0 4px 8px rgba(0,0,0,0.1));">
                    <h5 class="fw-bold text-dark mb-1">MENSAJEN INTERNU (DB_MI)</h5>
                    <p class="text-muted small mb-3" style="max-width: 420px;">
                        Sistema komunikasaun internu seguru no privadu ba utilizadór no funsionáriu sira iha Ministériu do Interior.
                    </p>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-primary btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#modalNewChat">
                            <i class="bi bi-chat-plus-fill me-1"></i> Mensajen Foun
                        </button>
                        <button type="button" class="btn btn-outline-success btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#modalNewGroup">
                            <i class="bi bi-people-fill me-1"></i> Kria Grupu
                        </button>
                    </div>
                    <div class="mt-4 pt-3 border-top text-muted small" style="font-size: 0.75rem;">
                        <i class="bi bi-shield-lock-fill text-success me-1"></i>
                        Komunikasaun protejidu no internu de'it iha rede Ministériu do Interior.
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- MODAL 1: MENSAJEN FOUN (START 1-ON-1 CHAT)                   -->
<!-- ============================================================ -->
<div class="modal fade" id="modalNewChat" tabindex="-1" aria-labelledby="modalNewChatLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h6 class="modal-title fw-bold" id="modalNewChatLabel"><i class="bi bi-chat-plus-fill me-2"></i>Hahú Mensajen Foun</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3">
                <div class="mb-3">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control" id="contactSearchInput" placeholder="Buka tuir naran, kargu, diresaun..." onkeyup="filterContactsList()">
                    </div>
                </div>

                <div class="list-group list-group-flush" id="contactsListGroup" style="max-height: 400px; overflow-y: auto;">
                    @forelse($contacts as $contact)
                        @php
                            $cf = $contact->getFuncionarioRecord();
                            $kargu = $cf ? ($cf->kargo_actual ?? $cf->departamentu ?? 'Funsionáriu') : 'Utilizador';
                            $dir = $cf ? ($cf->diresaun_nacional ?? $cf->diresaun_geral ?? '') : '';
                        @endphp
                        <form action="{{ route('mensajen.start_direct') }}" method="POST" class="mb-0">
                            @csrf
                            <input type="hidden" name="recipient_id" value="{{ $contact->id }}">
                            <button type="submit" class="list-group-item list-group-item-action contact-item d-flex align-items-center gap-3 py-2 px-2 border-0 rounded-2 mb-1" 
                                    data-search="{{ strtolower($contact->name . ' ' . $kargu . ' ' . $dir) }}">
                                <div class="avatar-wrapper" style="width: 42px; height: 42px; margin-right: 0;">
                                    <img src="{{ $contact->avatar_url }}" alt="{{ $contact->name }}" class="avatar-img" style="width: 42px; height: 42px;">
                                    <span class="status-dot {{ $contact->presence_status }}"></span>
                                </div>
                                <div class="flex-grow-1 text-start">
                                    <div class="fw-bold small text-dark">{{ $contact->name }}</div>
                                    <div class="text-muted" style="font-size: 0.72rem;">
                                        <span class="badge bg-light text-dark border">{{ $kargu }}</span>
                                        @if($dir) <span class="ms-1">&bull; {{ $dir }}</span> @endif
                                    </div>
                                </div>
                                <i class="bi bi-send text-primary"></i>
                            </button>
                        </form>
                    @empty
                        <div class="text-center text-muted p-3 small">La iha utilizadór seluk.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- MODAL 2: GRUPU FOUN (CREATE NEW GROUP)                       -->
<!-- ============================================================ -->
<div class="modal fade" id="modalNewGroup" tabindex="-1" aria-labelledby="modalNewGroupLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('mensajen.create_group') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header bg-success text-white">
                    <h6 class="modal-title fw-bold" id="modalNewGroupLabel"><i class="bi bi-people-fill me-2"></i>Kria Grupu Foun</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-3">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Naran Grupu <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control form-control-sm" placeholder="Ez: Departamentu Finansas, Diretor Jerál..." required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Deskrisaun Grupu (Opsionál)</label>
                        <textarea name="description" class="form-control form-control-sm" rows="2" placeholder="Ez: Grupu komunikasaun interna ba servisu..."></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Fotografia Grupu (Opsionál)</label>
                        <input type="file" name="avatar" class="form-control form-control-sm" accept="image/*">
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-bold">Hili Membru sira <span class="text-danger">*</span></label>
                        <div class="input-group input-group-sm mb-2">
                            <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control" id="groupMemberSearchInput" placeholder="Buka membru..." onkeyup="filterGroupMembersList()">
                        </div>

                        <div class="border rounded p-2" id="groupMembersChecklist" style="max-height: 220px; overflow-y: auto;">
                            @foreach($contacts as $c)
                                @php
                                    $cf = $c->getFuncionarioRecord();
                                    $kargu = $cf ? ($cf->kargo_actual ?? $cf->departamentu ?? 'Funsionáriu') : 'Utilizador';
                                @endphp
                                <div class="form-check py-1 group-member-item" data-search="{{ strtolower($c->name . ' ' . $kargu) }}">
                                    <input class="form-check-input" type="checkbox" name="members[]" value="{{ $c->id }}" id="chkMember_{{ $c->id }}">
                                    <label class="form-check-label small d-flex align-items-center gap-2" for="chkMember_{{ $c->id }}">
                                        <img src="{{ $c->avatar_url }}" alt="{{ $c->name }}" class="rounded-circle" style="width: 24px; height: 24px; object-fit: cover;">
                                        <span class="fw-semibold">{{ $c->name }}</span>
                                        <span class="text-muted" style="font-size: 0.72rem;">({{ $kargu }})</span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-2 bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-success btn-sm fw-bold">
                        <i class="bi bi-check-circle-fill me-1"></i> Kria Grupu Agora
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- MODAL 3: INFORMASAUN GRUPU & MEMBRU (IF ACTIVE GROUP)        -->
<!-- ============================================================ -->
@if($activeConversation && $activeConversation->isGroup())
<div class="modal fade" id="modalGroupInfo" tabindex="-1" aria-labelledby="modalGroupInfoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h6 class="modal-title fw-bold text-dark" id="modalGroupInfoLabel">
                    <i class="bi bi-info-circle-fill text-primary me-2"></i>Informasaun Grupu
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3">
                <div class="text-center mb-3">
                    <img src="{{ $activeConversation->getDisplayAvatar($user) }}" alt="{{ $activeConversation->title }}" class="rounded-circle shadow-sm mb-2" style="width: 72px; height: 72px; object-fit: cover;">
                    <h6 class="fw-bold mb-1">{{ $activeConversation->title }}</h6>
                    <p class="text-muted small mb-1">{{ $activeConversation->description ?: 'La iha deskrisaun' }}</p>
                    <span class="badge bg-light text-muted border">Kria iha {{ $activeConversation->created_at->format('d/m/Y') }}</span>
                </div>

                <div class="d-flex align-items-center justify-content-between mb-2">
                    <h6 class="fw-bold small mb-0">Lista Membru ({{ $activeConversation->members->count() }})</h6>
                    @if($activeConversation->created_by === $user->id || $user->isSuperAdmin())
                        <button type="button" class="btn btn-outline-primary btn-sm py-0" data-bs-toggle="collapse" data-bs-target="#collapseAddMember">
                            <i class="bi bi-person-plus-fill me-1"></i> Aumenta Membru
                        </button>
                    @endif
                </div>

                <!-- Add Member Form Collapse -->
                @if($activeConversation->created_by === $user->id || $user->isSuperAdmin())
                <div class="collapse mb-3" id="collapseAddMember">
                    <div class="card card-body bg-light border p-2">
                        <form action="{{ route('mensajen.add_member', $activeConversation->id) }}" method="POST">
                            @csrf
                            <label class="form-label small fw-bold mb-1">Hili utilizadór atu aumenta:</label>
                            <div class="input-group input-group-sm">
                                <select name="user_id" class="form-select form-select-sm" required>
                                    <option value="">-- Hili Utilizadór --</option>
                                    @php
                                        $existingMemberIds = $activeConversation->members->pluck('user_id')->toArray();
                                    @endphp
                                    @foreach($contacts as $c)
                                        @if(!in_array($c->id, $existingMemberIds))
                                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-primary btn-sm">Aumenta</button>
                            </div>
                        </form>
                    </div>
                </div>
                @endif

                <!-- Members List -->
                <div class="list-group list-group-flush border rounded" style="max-height: 260px; overflow-y: auto;">
                    @foreach($activeConversation->members as $member)
                        @php $mUser = $member->user; @endphp
                        @if($mUser)
                            <div class="list-group-item d-flex align-items-center justify-content-between py-2 px-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar-wrapper" style="width: 32px; height: 32px; margin-right: 0;">
                                        <img src="{{ $mUser->avatar_url }}" alt="{{ $mUser->name }}" class="avatar-img" style="width: 32px; height: 32px;">
                                        <span class="status-dot {{ $mUser->presence_status }}"></span>
                                    </div>
                                    <div>
                                        <div class="fw-semibold small text-dark">
                                            {{ $mUser->name }}
                                            @if($mUser->id === $user->id) <span class="badge bg-secondary" style="font-size: 0.65rem;">Ha'u</span> @endif
                                        </div>
                                        <div class="text-muted" style="font-size: 0.68rem;">
                                            @if($member->role === 'admin')
                                                <span class="badge bg-success" style="font-size: 0.65rem;">Admin Grupu</span>
                                            @else
                                                <span class="text-muted">Membru</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                @if(($activeConversation->created_by === $user->id || $user->isSuperAdmin()) && $mUser->id !== $user->id)
                                    <form action="{{ route('mensajen.remove_member', ['id' => $activeConversation->id, 'userId' => $mUser->id]) }}" method="POST" onsubmit="return confirm('Tebes atu hasai membru ne\'e husi grupu?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-link text-danger p-0" title="Hasai husi Grupu">
                                            <i class="bi bi-person-x-fill"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- JavaScript Logic -->
<script>
    const ACTIVE_CONV_ID = {{ $activeConversation ? $activeConversation->id : 'null' }};
    const CURRENT_USER_ID = {{ $user->id }};
    let lastMessageId = {{ $messages->isNotEmpty() ? $messages->last()->id : 0 }};
    let pollingInterval = null;

    document.addEventListener('DOMContentLoaded', function () {
        scrollToBottom();

        // Start Polling if a conversation is active
        if (ACTIVE_CONV_ID) {
            pollingInterval = setInterval(fetchNewMessages, 3000);
        }

        // Global unread badge polling every 10 seconds
        setInterval(pollUnreadCount, 10000);
    });

    function scrollToBottom() {
        const container = document.getElementById('messagesContainer');
        if (container) {
            container.scrollTop = container.scrollHeight;
        }
    }

    // Auto-expand and Enter key handling in textarea
    function handleTextareaKeydown(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            document.getElementById('messageForm').dispatchEvent(new Event('submit', { cancelable: true }));
        }
    }

    // Reply Handling
    function setReply(msgId, senderName, previewText) {
        document.getElementById('replyToInput').value = msgId;
        document.getElementById('replySenderName').innerText = senderName;
        document.getElementById('replyPreviewText').innerText = previewText;
        document.getElementById('replyBanner').classList.remove('d-none');
        document.getElementById('messageBodyInput').focus();
    }

    function cancelReply() {
        document.getElementById('replyToInput').value = '';
        document.getElementById('replyBanner').classList.add('d-none');
    }

    // File Selected Handling
    function handleFileSelected(input) {
        if (input.files && input.files[0]) {
            const file = input.files[0];
            const sizeInMB = (file.size / (1024 * 1024)).toFixed(2);
            if (file.size > 25 * 1024 * 1024) {
                alert('Tamanhu arkivu boot liu! Máksimu 25MB.');
                input.value = '';
                return;
            }
            document.getElementById('fileNamePreview').innerText = file.name;
            document.getElementById('fileSizePreview').innerText = sizeInMB + ' MB';
            document.getElementById('fileBanner').classList.remove('d-none');
        }
    }

    function cancelFile() {
        document.getElementById('chatFileInput').value = '';
        document.getElementById('fileBanner').classList.add('d-none');
    }

    // Copy Message Text
    function copyMessageText(text) {
        navigator.clipboard.writeText(text).then(() => {
            alert('Mensajen kópia ona ba clipboard!');
        });
    }

    // Toggle Star Message
    function toggleStarMessage(msgId) {
        fetch(`/mensajen/favoritu/${msgId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                alert(data.is_starred ? 'Mensajen tau ona iha Favoritu!' : 'Mensajen hasai ona husi Favoritu.');
            }
        });
    }

    // Delete Message
    function deleteMessage(msgId) {
        if (!confirm('Tebes atu apaga mensajen ne\'e?')) return;

        fetch(`/mensajen/apaga/${msgId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                const el = document.getElementById(`msg-row-${msgId}`);
                if (el) el.remove();
            } else {
                alert(data.message || 'Falla atu apaga.');
            }
        });
    }

    // Update Presence Status
    function setPresence(status) {
        fetch('{{ route("mensajen.presence") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ status: status })
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                const dot = document.getElementById('currentUserDot');
                if (dot) {
                    dot.className = 'status-dot ' + status;
                }
                const label = document.getElementById('presenceDropdownLabel');
                if (label) {
                    label.innerText = status.charAt(0).toUpperCase() + status.slice(1);
                }
            }
        });
    }

    // Send Message via AJAX
    function handleSendMessage(e) {
        e.preventDefault();
        const bodyInput = document.getElementById('messageBodyInput');
        const fileInput = document.getElementById('chatFileInput');
        const btnSend = document.getElementById('btnSend');

        const bodyVal = bodyInput.value.trim();
        const hasFile = fileInput.files && fileInput.files.length > 0;

        if (!bodyVal && !hasFile) {
            return;
        }

        const formData = new FormData(document.getElementById('messageForm'));
        btnSend.disabled = true;

        fetch('{{ route("mensajen.send") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            btnSend.disabled = false;
            if (data.status === 'success') {
                bodyInput.value = '';
                cancelReply();
                cancelFile();
                // Append message immediately
                appendMessageToContainer(data.message);
                lastMessageId = Math.max(lastMessageId, data.message.id);
                scrollToBottom();
            } else {
                alert(data.message || 'Falla haruka mensajen.');
            }
        })
        .catch(err => {
            btnSend.disabled = false;
            console.error('Send error:', err);
        });
    }

    // Polling new messages
    function fetchNewMessages() {
        if (!ACTIVE_CONV_ID) return;

        fetch(`/mensajen/mensajen-foun/${ACTIVE_CONV_ID}?after_id=${lastMessageId}`, {
            headers: { 'Accept': 'application/json' }
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success' && data.messages && data.messages.length > 0) {
                let shouldScroll = false;
                data.messages.forEach(msg => {
                    // Check if already appended
                    if (!document.getElementById(`msg-row-${msg.id}`)) {
                        appendMessageToContainer(msg);
                        lastMessageId = Math.max(lastMessageId, msg.id);
                        shouldScroll = true;
                    }
                });
                if (shouldScroll) {
                    scrollToBottom();
                }
            }
        })
        .catch(err => console.error('Poll error:', err));
    }

    // Append single message to DOM
    function appendMessageToContainer(msg) {
        const container = document.getElementById('messagesContainer');
        if (!container) return;

        // Remove empty state if present
        const emptyState = container.querySelector('.empty-chat-state');
        if (emptyState) emptyState.remove();

        const isOutgoing = msg.user_id === CURRENT_USER_ID;
        const row = document.createElement('div');
        row.className = `message-row ${isOutgoing ? 'outgoing' : 'incoming'}`;
        row.id = `msg-row-${msg.id}`;
        row.setAttribute('data-msg-id', msg.id);

        let attachmentsHtml = '';
        if (msg.attachments && msg.attachments.length > 0) {
            msg.attachments.forEach(att => {
                if (att.is_image) {
                    attachmentsHtml += `
                        <div class="mb-2">
                            <a href="${att.file_url}" target="_blank">
                                <img src="${att.file_url}" alt="${att.file_name}" class="attachment-img-preview">
                            </a>
                            <div class="small text-muted mt-1" style="font-size: 0.7rem;">
                                <i class="bi bi-image me-1"></i>${att.file_name} (${att.human_size})
                            </div>
                        </div>`;
                } else {
                    attachmentsHtml += `
                        <div class="attachment-card">
                            <i class="${att.icon_class} fs-2"></i>
                            <div class="flex-grow-1 min-w-0" style="overflow: hidden;">
                                <div class="fw-semibold text-truncate small">${att.file_name}</div>
                                <div class="text-muted" style="font-size: 0.7rem;">${att.human_size}</div>
                            </div>
                            <a href="${att.download_url}" class="btn btn-sm btn-outline-primary" title="Download">
                                <i class="bi bi-download"></i>
                            </a>
                        </div>`;
                }
            });
        }

        let replyHtml = '';
        if (msg.reply_to) {
            replyHtml = `
                <div class="reply-preview-box">
                    <div class="reply-sender">${msg.reply_to.sender_name}</div>
                    <div class="text-truncate text-muted">${msg.reply_to.snippet}</div>
                </div>`;
        }

        row.innerHTML = `
            <div class="message-bubble position-relative">
                <div class="dropdown bubble-actions">
                    <button class="btn btn-sm btn-link text-muted p-0" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 0.75rem;">
                        <i class="bi bi-chevron-down"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 small">
                        <li><a class="dropdown-item py-1" href="javascript:void(0)" onclick="setReply(${msg.id}, '${escapeHtml(msg.sender_name)}', '${escapeHtml(msg.body || 'Arkivu')}')"><i class="bi bi-reply-fill text-primary me-2"></i>Responde</a></li>
                        <li><a class="dropdown-item py-1" href="javascript:void(0)" onclick="copyMessageText('${escapeHtml(msg.body || '')}')"><i class="bi bi-clipboard me-2"></i>Kopia</a></li>
                        <li><a class="dropdown-item py-1" href="javascript:void(0)" onclick="toggleStarMessage(${msg.id})"><i class="bi bi-star-fill text-warning me-2"></i>Favoritu</a></li>
                        ${isOutgoing ? `<li><hr class="dropdown-divider my-1"></li><li><a class="dropdown-item py-1 text-danger" href="javascript:void(0)" onclick="deleteMessage(${msg.id})"><i class="bi bi-trash3-fill me-2"></i>Apaga</a></li>` : ''}
                    </ul>
                </div>
                ${!isOutgoing ? `<div class="bubble-sender"><i class="bi bi-person-fill"></i><span>${escapeHtml(msg.sender_name)}</span></div>` : ''}
                ${replyHtml}
                ${attachmentsHtml}
                ${msg.body ? `<div class="message-text" style="white-space: pre-wrap;">${escapeHtml(msg.body)}</div>` : ''}
                <div class="bubble-meta">
                    <span>${msg.created_at_time || 'Just now'}</span>
                    ${isOutgoing ? `<i class="bi bi-check2-all text-primary"></i>` : ''}
                </div>
            </div>`;

        container.appendChild(row);
    }

    function escapeHtml(text) {
        if (!text) return '';
        const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
        return text.replace(/[&<>"']/g, m => map[m]);
    }

    // Filter conversation list in sidebar
    function filterConversationsList() {
        const val = document.getElementById('convSearchInput').value.toLowerCase();
        const items = document.querySelectorAll('.chat-conv-item');
        items.forEach(item => {
            const title = item.getAttribute('data-title') || '';
            item.style.display = title.includes(val) ? 'flex' : 'none';
        });
    }

    // Filter contacts in New Chat modal
    function filterContactsList() {
        const val = document.getElementById('contactSearchInput').value.toLowerCase();
        const items = document.querySelectorAll('.contact-item');
        items.forEach(item => {
            const search = item.getAttribute('data-search') || '';
            item.style.display = search.includes(val) ? 'flex' : 'none';
        });
    }

    // Filter members in Group modal
    function filterGroupMembersList() {
        const val = document.getElementById('groupMemberSearchInput').value.toLowerCase();
        const items = document.querySelectorAll('.group-member-item');
        items.forEach(item => {
            const search = item.getAttribute('data-search') || '';
            item.style.display = search.includes(val) ? 'block' : 'none';
        });
    }

    // Poll unread summary
    function pollUnreadCount() {
        fetch('{{ route("mensajen.unread_count") }}', {
            headers: { 'Accept': 'application/json' }
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                const total = data.total_unread || 0;
                const navBadge = document.getElementById('nav-unread-badge');
                const sidebarBadge = document.getElementById('sidebar-unread-badge');

                if (navBadge) {
                    if (total > 0) {
                        navBadge.innerText = total;
                        navBadge.classList.remove('d-none');
                    } else {
                        navBadge.classList.add('d-none');
                    }
                }
                if (sidebarBadge) {
                    if (total > 0) {
                        sidebarBadge.innerText = total;
                        sidebarBadge.classList.remove('d-none');
                    } else {
                        sidebarBadge.classList.add('d-none');
                    }
                }
            }
        })
        .catch(err => console.error('Unread poll error:', err));
    }
</script>
@endsection
