@extends('layouts.app')

@section('title', 'Akompaña Sugestaun / Krítika')

@section('content')
<div class="container-fluid py-3">

    <!-- Header & Breadcrumbs -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="{{ route('sugestaun.dashboard') }}">Sugestões e Crítica</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Akompañamentu Anónimu</li>
                </ol>
            </nav>
            <h3 class="fw-bold text-dark mb-0">
                <i class="bi bi-search text-warning me-2"></i>Akompaña Submisaun Anónimu
            </h3>
            <p class="text-muted small mb-0">
                Hatama Númeru Protokolu (<code>SC-2026-XXXXXX</code>) ka Tracking Token atu haree progresso no resposta lideransa.
            </p>
        </div>
        <div>
            <a href="{{ route('sugestaun.my_submissions') }}" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="bi bi-person-fill-lock me-1"></i> Ha'u nia Submisaun
            </a>
        </div>
    </div>

    <!-- Tracking Input Bar Card -->
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
        <form action="{{ route('sugestaun.track') }}" method="GET">
            <div class="row g-2 align-items-center">
                <div class="col-md-9 col-lg-10">
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-light border-end-0 text-muted">
                            <i class="bi bi-key-fill text-warning fs-4"></i>
                        </span>
                        <input type="text" name="code" class="form-control border-start-0 font-monospace" 
                               placeholder="Hatama Númeru Protokolu (SC-2026-...) ka Tracking Token (sc_trk_...)" 
                               value="{{ $query ?? '' }}" required>
                    </div>
                </div>
                <div class="col-md-3 col-lg-2">
                    <button type="submit" class="btn btn-warning btn-lg fw-bold text-dark rounded-3 w-100 shadow-sm">
                        <i class="bi bi-search me-1"></i> Buka
                    </button>
                </div>
            </div>
        </form>
    </div>

    @if($error)
        <div class="alert alert-danger border-0 shadow-sm rounded-4 p-4 text-center mb-4">
            <i class="bi bi-exclamation-octagon display-4 text-danger d-block mb-2"></i>
            <h5 class="fw-bold">{{ $error }}</h5>
            <p class="text-muted small mb-0">Favór verifika fali kódigu protokolu ka tracking token ne'ebé ita-boot kopia bainhira submete.</p>
        </div>
    @endif

    @if($suggestion)
        <!-- Result Details Card -->
        <div class="row g-4">
            <!-- Left: Main Thread & Details -->
            <div class="col-lg-8">
                <!-- Info Header Box -->
                <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 border-bottom pb-3 mb-3">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="badge bg-primary font-monospace fs-6 px-3 py-1">{{ $suggestion->protocol_number }}</span>
                                <span class="badge bg-light text-dark border">{{ $suggestion->category_name }}</span>
                                @if($suggestion->priority === 'urjente')
                                    <span class="badge bg-danger">Urjente</span>
                                @elseif($suggestion->priority === 'importante')
                                    <span class="badge bg-warning text-dark">Importante</span>
                                @else
                                    <span class="badge bg-info text-dark">Normal</span>
                                @endif
                            </div>
                            <h4 class="fw-bold text-dark mb-1">{{ $suggestion->title }}</h4>
                            <div class="small text-muted">
                                <i class="bi bi-clock me-1"></i> Submetidu iha {{ $suggestion->created_at->format('d/m/Y H:i:s') }}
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

                    <!-- Progress Stepper -->
                    <div class="py-3 px-2 mb-3 bg-light rounded-3">
                        <div class="d-flex justify-content-between text-center small position-relative">
                            <div class="flex-fill">
                                <i class="bi bi-check-circle-fill text-success fs-5 d-block"></i>
                                <span class="fw-bold text-dark">Submetidu</span>
                            </div>
                            <div class="flex-fill">
                                <i class="bi {{ $suggestion->read_at ? 'bi-check-circle-fill text-success' : 'bi-circle text-muted' }} fs-5 d-block"></i>
                                <span class="{{ $suggestion->read_at ? 'fw-bold text-dark' : 'text-muted' }}">Iha Análise</span>
                            </div>
                            <div class="flex-fill">
                                <i class="bi {{ $suggestion->first_responded_at ? 'bi-check-circle-fill text-success' : 'bi-circle text-muted' }} fs-5 d-block"></i>
                                <span class="{{ $suggestion->first_responded_at ? 'fw-bold text-dark' : 'text-muted' }}">Respondidu</span>
                            </div>
                            <div class="flex-fill">
                                <i class="bi {{ $suggestion->resolved_at ? 'bi-check-circle-fill text-success' : 'bi-circle text-muted' }} fs-5 d-block"></i>
                                <span class="{{ $suggestion->resolved_at ? 'fw-bold text-dark' : 'text-muted' }}">Rezolvidu</span>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <h6 class="fw-bold text-dark text-uppercase small mb-2">Deskrisaun Submisaun:</h6>
                    <div class="p-3 bg-light rounded-3 text-dark mb-3" style="white-space: pre-line; line-height: 1.6;">
                        {{ $suggestion->description }}
                    </div>

                    @if($suggestion->solution_proposal)
                        <h6 class="fw-bold text-dark text-uppercase small mb-2">Proposta ba Solusaun:</h6>
                        <div class="p-3 bg-success bg-opacity-10 rounded-3 text-dark border border-success border-opacity-25 mb-3" style="white-space: pre-line; line-height: 1.6;">
                            <i class="bi bi-lightbulb-fill text-warning me-1"></i> {{ $suggestion->solution_proposal }}
                        </div>
                    @endif

                    <!-- Attachments -->
                    @if($suggestion->attachments->whereNull('response_id')->count() > 0)
                        <h6 class="fw-bold text-dark text-uppercase small mb-2">Anexu Inicial:</h6>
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

                <!-- 2-Way Response & Clarification Thread -->
                <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
                    <h5 class="fw-bold text-dark border-bottom pb-3 mb-4">
                        <i class="bi bi-chat-left-dots-fill text-primary me-2"></i>Komunikasaun & Resposta Oficial
                    </h5>

                    @if($suggestion->responses->isEmpty())
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-hourglass display-6 d-block mb-2 text-warning"></i>
                            <p class="mb-0">Seidauk iha resposta ofisiál husi lideransa.</p>
                            <small class="text-muted">Favor vizita fali pájina ne'e ho kódigu tracking atu haree atualizasaun.</small>
                        </div>
                    @else
                        <div class="d-flex flex-column gap-3 mb-4">
                            @foreach($suggestion->responses as $resp)
                                @if($resp->sender_type === 'authority')
                                    <!-- Authority Response Bubble -->
                                    <div class="p-3 rounded-4 bg-primary bg-opacity-10 border border-primary border-opacity-25 ms-0 me-md-5">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="p-2 bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                                    <i class="bi bi-shield-check"></i>
                                                </span>
                                                <div>
                                                    <span class="fw-bold text-primary">{{ $resp->sender_display_title }}</span>
                                                    <span class="badge bg-primary text-white ms-1" style="font-size: 0.65rem;">Lideransa</span>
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
                                    <!-- Anonymous Author Clarification Bubble -->
                                    <div class="p-3 rounded-4 bg-light border ms-md-5 me-0">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="p-2 bg-dark text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                                    <i class="bi bi-incognito"></i>
                                                </span>
                                                <span class="fw-bold text-dark">Autor Anónimu</span>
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

                    <!-- Reply / Clarification Form for Anonymous Author -->
                    @if($suggestion->status !== 'arkivadu' && $suggestion->status !== 'rezolvidu')
                        <div class="border-top pt-4">
                            <h6 class="fw-bold text-dark mb-2">
                                <i class="bi bi-reply-fill text-warning me-1"></i>Haruka Klarifikasaun ka Resposta Anónimu
                            </h6>
                            <p class="text-muted small mb-3">
                                Se lideransa husu informasaun adisionál ka ita-boot hakarak hatutan detalhe ruma, hakerek iha ne'e. Ita-boot nia identidade sei nafatin 100% anónimu.
                            </p>

                            <form action="{{ route('sugestaun.add_clarification', $suggestion->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="tracking_token" value="{{ $suggestion->tracking_token }}">

                                <div class="mb-3">
                                    <textarea name="message" class="form-control" rows="3" 
                                              placeholder="Hakerek klarifikasaun ka resposta anónimu ba lideransa..." required></textarea>
                                </div>

                                <div class="row g-2 align-items-center mb-3">
                                    <div class="col-md-7">
                                        <input type="file" name="attachment" class="form-control form-control-sm" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                        <div class="form-text small">Anexu opsionál (Máximu 10MB)</div>
                                    </div>
                                    <div class="col-md-5 text-end">
                                        <button type="submit" class="btn btn-warning fw-bold text-dark rounded-pill px-4 shadow-sm w-100">
                                            <i class="bi bi-send-fill me-1"></i> Haruka Klarifikasaun
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right: Metadata & Security Summary -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
                    <h5 class="fw-bold text-dark border-bottom pb-3 mb-3">
                        <i class="bi bi-info-circle text-primary me-2"></i>Informasaun Submisaun
                    </h5>

                    <ul class="list-group list-group-flush small">
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Destinatáriu:</span>
                            <span class="fw-bold text-primary text-end">
                                {{ $suggestion->recipient_title ?? ucwords(str_replace('_', ' ', $suggestion->recipient_level)) }}
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Nivel Hierárkiku:</span>
                            <span class="badge bg-light text-dark border">{{ ucwords(str_replace('_', ' ', $suggestion->recipient_level)) }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Autor:</span>
                            <span class="badge bg-dark rounded-pill"><i class="bi bi-incognito me-1"></i> ANÓNIMU</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Primeira Resposta:</span>
                            <span class="text-dark">{{ $suggestion->first_responded_at ? $suggestion->first_responded_at->format('d/m/Y H:i') : 'Seidauk' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Data Rezolusaun:</span>
                            <span class="text-dark">{{ $suggestion->resolved_at ? $suggestion->resolved_at->format('d/m/Y H:i') : 'Pendente' }}</span>
                        </li>
                    </ul>
                </div>

                <div class="card border-0 shadow-sm rounded-4 bg-light p-4">
                    <h6 class="fw-bold text-dark mb-2">
                        <i class="bi bi-shield-lock-fill text-success me-1"></i>Proteksaun Privacidade
                    </h6>
                    <p class="text-muted small mb-0">
                        Kódigu Tracking Token ida ne'e mak xave úniku ba ita-boot atu asesu no haruka klarifikasaun ba submisaun ida ne'e. 
                        Sistema la rai ligasaun pesoál entre ita-boot nia utilizadór no submisaun ba parte destinatáriu.
                    </p>
                </div>
            </div>
        </div>
    @endif

</div>
@endsection
