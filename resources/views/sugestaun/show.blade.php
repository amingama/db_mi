@extends('layouts.app')

@section('title', 'Analiza Sugestaun: ' . $suggestion->protocol_number)

@section('content')
<div class="container-fluid py-3">

    <!-- Header & Navigation -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="{{ route('sugestaun.dashboard') }}">Sugestões e Crítica</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('sugestaun.inbox') }}">Inbox</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $suggestion->protocol_number }}</li>
                </ol>
            </nav>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <h3 class="fw-bold text-dark mb-0 font-monospace">{{ $suggestion->protocol_number }}</h3>
                <span class="badge bg-light text-dark border">{{ $suggestion->category_name }}</span>
                @if($suggestion->priority === 'urjente')
                    <span class="badge bg-danger">Urjente</span>
                @elseif($suggestion->priority === 'importante')
                    <span class="badge bg-warning text-dark">Importante</span>
                @else
                    <span class="badge bg-info text-dark">Normal</span>
                @endif
                <span class="badge bg-dark rounded-pill"><i class="bi bi-incognito me-1"></i> Autor: ANÓNIMU</span>
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('sugestaun.inbox') }}" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i> Fila ba Inbox
            </a>
            @if($suggestion->status !== 'rezolvidu' && $suggestion->status !== 'arkivadu')
                <form action="{{ route('sugestaun.mark_resolved', $suggestion->id) }}" method="POST" onsubmit="return confirm('Konfirma atu marka kazu ne\'e nu\'udar Rezolvidu?')">
                    @csrf
                    <button type="submit" class="btn btn-success rounded-pill px-3 shadow-sm">
                        <i class="bi bi-check-circle-fill me-1"></i> Marka Rezolvidu
                    </button>
                </form>
                <button type="button" class="btn btn-outline-primary rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#forwardModal">
                    <i class="bi bi-share-fill me-1"></i> Encaminha
                </button>
            @endif
            @if($suggestion->status !== 'arkivadu')
                <form action="{{ route('sugestaun.archive', $suggestion->id) }}" method="POST" onsubmit="return confirm('Konfirma atu arkiva submisaun ne\'e?')">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary rounded-pill px-3">
                        <i class="bi bi-archive-fill me-1"></i> Arkiva
                    </button>
                </form>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        <!-- Left: Full Details & Thread -->
        <div class="col-lg-8">
            <!-- Content Card -->
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
                <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-3">
                    <div>
                        <h4 class="fw-bold text-dark mb-1">{{ $suggestion->title }}</h4>
                        <div class="text-muted small">
                            <i class="bi bi-clock me-1"></i> Simu iha {{ $suggestion->created_at->format('d/m/Y H:i:s') }}
                        </div>
                    </div>
                    <div>
                        @php
                            $statusBadges = [
                                'submetidu' => ['bg' => 'secondary', 'label' => 'Submetidu'],
                                'simu_ona' => ['bg' => 'info text-dark', 'label' => 'Simu Ona'],
                                'em_analise' => ['bg' => 'primary', 'label' => 'Iha Análise'],
                                'pendente_resposta' => ['bg' => 'warning text-dark', 'label' => 'Pendente Resposta'],
                                'respondidu' => ['bg' => 'success', 'label' => 'Respondidu'],
                                'rezolvidu' => ['bg' => 'success', 'label' => 'Rezolvidu'],
                                'encaminhadu' => ['bg' => 'info text-dark', 'label' => 'Encaminhadu'],
                                'arkivadu' => ['bg' => 'dark', 'label' => 'Arkivadu'],
                            ];
                            $st = $statusBadges[$suggestion->status] ?? ['bg' => 'secondary', 'label' => ucfirst($suggestion->status)];
                        @endphp
                        <span class="badge bg-{{ $st['bg'] }} fs-6 px-3 py-2 rounded-pill shadow-sm">
                            Status: {{ $st['label'] }}
                        </span>
                    </div>
                </div>

                <!-- Description -->
                <h6 class="fw-bold text-dark text-uppercase small mb-2">Konteúdu / Deskrisaun:</h6>
                <div class="p-3 bg-light rounded-3 text-dark mb-4" style="white-space: pre-line; line-height: 1.6;">
                    {{ $suggestion->description }}
                </div>

                <!-- Solution Proposal -->
                @if($suggestion->solution_proposal)
                    <h6 class="fw-bold text-dark text-uppercase small mb-2">Proposta ba Solusaun husi Autor:</h6>
                    <div class="p-3 bg-success bg-opacity-10 rounded-3 text-dark border border-success border-opacity-25 mb-4" style="white-space: pre-line; line-height: 1.6;">
                        <i class="bi bi-lightbulb-fill text-warning me-1"></i> {{ $suggestion->solution_proposal }}
                    </div>
                @endif

                <!-- Attachments -->
                @if($suggestion->attachments->whereNull('response_id')->count() > 0)
                    <h6 class="fw-bold text-dark text-uppercase small mb-2">Anexu Inicial Submisaun:</h6>
                    <div class="d-flex flex-wrap gap-2 mb-2">
                        @foreach($suggestion->attachments->whereNull('response_id') as $att)
                            <a href="{{ route('sugestaun.download_attachment', $att->id) }}" class="btn btn-outline-secondary btn-sm rounded-pill">
                                <i class="bi bi-paperclip me-1"></i> {{ $att->original_name }}
                                <span class="text-muted small">({{ number_format($att->file_size / 1024, 1) }} KB)</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Dialogue & Response History Thread -->
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
                <h5 class="fw-bold text-dark border-bottom pb-3 mb-4">
                    <i class="bi bi-chat-left-text-fill text-primary me-2"></i>Istóriku Komunikasaun & Resposta
                </h5>

                @if($suggestion->responses->isEmpty())
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-chat-square-dots display-6 d-block mb-2 opacity-50"></i>
                        <p class="mb-0">Seidauk iha resposta ka klarifikasaun rejistada.</p>
                    </div>
                @else
                    <div class="d-flex flex-column gap-3 mb-4">
                        @foreach($suggestion->responses as $resp)
                            @if($resp->sender_type === 'authority')
                                <div class="p-3 rounded-4 {{ $resp->response_type === 'nota_interna' ? 'bg-warning bg-opacity-10 border border-warning' : 'bg-primary bg-opacity-10 border border-primary border-opacity-25' }}">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="p-2 {{ $resp->response_type === 'nota_interna' ? 'bg-warning text-dark' : 'bg-primary text-white' }} rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                                <i class="bi {{ $resp->response_type === 'nota_interna' ? 'bi-journal-text' : 'bi-shield-check' }}"></i>
                                            </span>
                                            <div>
                                                <span class="fw-bold text-dark">{{ $resp->sender_display_title }}</span>
                                                @if($resp->response_type === 'nota_interna')
                                                    <span class="badge bg-warning text-dark ms-1">Nota Interna (Superiores)</span>
                                                @elseif($resp->response_type === 'husu_informasaun')
                                                    <span class="badge bg-info text-dark ms-1">Pedidu Klarifikasaun</span>
                                                @else
                                                    <span class="badge bg-success ms-1">Resposta Ofisiál</span>
                                                @endif
                                            </div>
                                        </div>
                                        <small class="text-muted">{{ $resp->created_at->format('d/m/Y H:i') }}</small>
                                    </div>
                                    <div class="text-dark ps-2" style="white-space: pre-line; line-height: 1.6;">
                                        {{ $resp->message }}
                                    </div>
                                    @if($resp->attachments->count() > 0)
                                        <div class="mt-2 ps-2">
                                            @foreach($resp->attachments as $rAtt)
                                                <a href="{{ route('sugestaun.download_attachment', $rAtt->id) }}" class="btn btn-sm btn-outline-primary rounded-pill py-0 px-2 small">
                                                    <i class="bi bi-paperclip"></i> {{ $rAtt->original_name }}
                                                </a>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @else
                                <!-- Anonymous Author Clarification -->
                                <div class="p-3 rounded-4 bg-light border">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="p-2 bg-dark text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                                <i class="bi bi-incognito"></i>
                                            </span>
                                            <div>
                                                <span class="fw-bold text-dark">Autor Anónimu</span>
                                                <span class="badge bg-dark rounded-pill ms-1">Klarifikasaun Autor</span>
                                            </div>
                                        </div>
                                        <small class="text-muted">{{ $resp->created_at->format('d/m/Y H:i') }}</small>
                                    </div>
                                    <div class="text-dark ps-2" style="white-space: pre-line; line-height: 1.6;">
                                        {{ $resp->message }}
                                    </div>
                                    @if($resp->attachments->count() > 0)
                                        <div class="mt-2 ps-2">
                                            @foreach($resp->attachments as $rAtt)
                                                <a href="{{ route('sugestaun.download_attachment', $rAtt->id) }}" class="btn btn-sm btn-outline-secondary rounded-pill py-0 px-2 small">
                                                    <i class="bi bi-paperclip"></i> {{ $rAtt->original_name }}
                                                </a>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif

                <!-- Authority Response Action Box -->
                @if($suggestion->status !== 'arkivadu')
                    <div class="border-top pt-4">
                        <h6 class="fw-bold text-dark mb-3">
                            <i class="bi bi-reply-all-fill text-primary me-1"></i>Haruka Resposta ka Pedidu ba Autor
                        </h6>

                        <form action="{{ route('sugestaun.respond', $suggestion->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-dark small">Tipu Resposta <span class="text-danger">*</span></label>
                                    <select name="response_type" class="form-select" required>
                                        <option value="resposta_ofisial">Resposta Ofisiál (Autor sei haree)</option>
                                        <option value="husu_informasaun">Husu Informasaun / Klarifikasaun Adisionál</option>
                                        <option value="nota_interna">Nota Interna (Superiores de'it, autor labele haree)</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-dark small">Atualiza Status</label>
                                    <select name="mark_status" class="form-select">
                                        <option value="respondidu" selected>Respondidu</option>
                                        <option value="em_analise">Iha Análise (Em Análise)</option>
                                        <option value="pendente_resposta">Pendente Resposta Autor</option>
                                        <option value="rezolvidu">Rezolvidu</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-dark small">Mensajen Resposta <span class="text-danger">*</span></label>
                                <textarea name="message" class="form-control" rows="4" 
                                          placeholder="Hakerek resposta ofisiál, pedidu klarifikasaun ka desizaun lideransa nian..." required></textarea>
                            </div>

                            <div class="row g-2 align-items-center">
                                <div class="col-md-7">
                                    <input type="file" name="attachment" class="form-control form-control-sm" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                    <div class="form-text small">Anexu dokumentu / despaxu ofisiál (Máximu 10MB)</div>
                                </div>
                                <div class="col-md-5 text-end">
                                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm fw-bold">
                                        <i class="bi bi-send-fill me-1"></i> Submete Resposta
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                @endif
            </div>

            <!-- Forward History (if any) -->
            @if($suggestion->forwardHistories->count() > 0)
                <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                        <i class="bi bi-arrow-repeat text-info me-1"></i>Istóriku Encaminhamentu
                    </h6>
                    <ul class="list-group list-group-flush small">
                        @foreach($suggestion->forwardHistories as $fwd)
                            <li class="list-group-item px-0">
                                <div class="d-flex justify-content-between">
                                    <strong>{{ $fwd->fromUser->name ?? 'Admin' }} → {{ $fwd->toUser->name ?? 'Destinatáriu' }}</strong>
                                    <span class="text-muted">{{ $fwd->created_at->format('d/m/Y H:i') }}</span>
                                </div>
                                @if($fwd->notes)
                                    <div class="text-muted mt-1"><em>Nota: "{{ $fwd->notes }}"</em></div>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <!-- Right: Recipient & Audit Sidebar -->
        <div class="col-lg-4">
            <!-- Recipient Metadata Box -->
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
                <h5 class="fw-bold text-dark border-bottom pb-3 mb-3">
                    <i class="bi bi-diagram-3-fill text-warning me-2"></i>Destinatáriu & Unidade
                </h5>

                <ul class="list-group list-group-flush small">
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted">Destinatáriu Ofisiál:</span>
                        <span class="fw-bold text-primary text-end">
                            {{ $suggestion->recipient_title ?? ucwords(str_replace('_', ' ', $suggestion->recipient_level)) }}
                        </span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted">Nivel:</span>
                        <span class="badge bg-light text-dark border">{{ ucwords(str_replace('_', ' ', $suggestion->recipient_level)) }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted">Autor Submisaun:</span>
                        <span class="badge bg-dark rounded-pill"><i class="bi bi-incognito me-1"></i> ANÓNIMU</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted">Primeira Leitura:</span>
                        <span class="text-dark">{{ $suggestion->read_at ? $suggestion->read_at->format('d/m/Y H:i') : 'Foun' }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted">Data Rezolusaun:</span>
                        <span class="text-dark">{{ $suggestion->resolved_at ? $suggestion->resolved_at->format('d/m/Y H:i') : 'Pendente' }}</span>
                    </li>
                </ul>
            </div>

            <!-- Audit Trail (Without Author Identity) -->
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                    <i class="bi bi-shield-shaded text-secondary me-1"></i>Audit Trail (Atividade)
                </h6>
                <div class="timeline small">
                    @forelse($suggestion->auditLogs as $log)
                        <div class="border-start border-2 border-primary ps-3 pb-3 position-relative">
                            <span class="position-absolute top-0 start-0 translate-middle p-1 bg-primary rounded-circle" style="left: -1px;"></span>
                            <div class="fw-bold text-dark">{{ $log->description }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">
                                {{ $log->user ? $log->user->name : 'Sistema / Anónimu' }} &bull; {{ $log->created_at->format('d/m/Y H:i') }}
                            </div>
                        </div>
                    @empty
                        <div class="text-muted small">Seidauk iha rejistu atividade.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Forward Modal -->
<div class="modal fade" id="forwardModal" tabindex="-1" aria-labelledby="forwardModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <form action="{{ route('sugestaun.forward', $suggestion->id) }}" method="POST">
                @csrf
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold" id="forwardModalLabel">
                        <i class="bi bi-share-fill text-primary me-2"></i>Encaminha Submisaun ba Lideransa Seluk
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark small">Hili Lideransa / Unidade Destinatáriu <span class="text-danger">*</span></label>
                        <select name="to_user_id" class="form-select" required>
                            <option value="">-- Hili Destinatáriu --</option>
                            @foreach($forwardUsers as $fu)
                                <option value="{{ $fu->id }}">{{ $fu->name }} ({{ strtoupper($fu->role) }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark small">Nivel Hierárkiku (Opsionál)</label>
                        <input type="text" name="forward_level" class="form-control" placeholder="Ezemplu: Diretor Jerál, Gabinete Ministru">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark small">Nota / Despaxu ba Encaminhamentu</label>
                        <textarea name="notes" class="form-control" rows="3" placeholder="Razaun ka instrusaun ba encaminhamentu ne'e..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Konfirma Encaminha</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
