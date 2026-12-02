@extends('layouts.app')

@section('title', 'Detallu Relatóriu Atividade Diária')
@section('page_title', 'Detallu Relatóriu Atividade Diária')

@section('content')
<div class="container-fluid px-0">

    <!-- Top Action Card -->
    <div class="card border-0 shadow-sm rounded-3 mb-4 bg-white">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-primary bg-opacity-10 p-3 text-primary me-3">
                        <i class="bi bi-file-earmark-text-fill fs-3"></i>
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <h5 class="fw-bold mb-0 text-dark">Detallu Relatóriu Atividade Diária</h5>
                            {!! $report->getStatusBadgeHtml() !!}
                        </div>
                        <p class="text-muted small mb-0">
                            Funsionáriu: <strong>{{ $report->naran_kompletu }}</strong> | Data: <strong>{{ $report->data_atividade->format('d/m/Y') }}</strong>
                        </p>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('relatorio_atividade.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Fila ba Lista
                    </a>
                    <a href="{{ route('relatorio_atividade.print', $report->id) }}" target="_blank" class="btn btn-outline-danger">
                        <i class="bi bi-printer-fill me-1"></i>Imprime / PDF
                    </a>
                    @if($canEdit)
                        <a href="{{ route('relatorio_atividade.edit', $report->id) }}" class="btn btn-warning">
                            <i class="bi bi-pencil-square me-1"></i>Edita Dadus
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Alerts -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('warning'))
        <div class="alert alert-warning alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('warning') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('info'))
        <div class="alert alert-info alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-info-circle-fill me-2"></i>{{ session('info') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-x-circle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- APPROVAL BANNER IF USER CAN APPROVE -->
    @if($canApprove && in_array($report->status, ['Pendente', 'Revisão']))
        <div class="card border-0 shadow-sm rounded-3 mb-4 bg-primary bg-opacity-10 border-start border-4 border-primary">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div>
                        <h6 class="fw-bold text-primary mb-1">
                            <i class="bi bi-shield-check me-2 fs-5"></i>Painél Avaliasaun Superior Jerárkiku
                        </h6>
                        <p class="text-dark small mb-0">
                            Ita boot iha autorizasaun jerárkika atu avalia relatóriu atividade ne'e. Favor haree konteúdu no fó desizaun:
                        </p>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalRejeita">
                            <i class="bi bi-x-circle me-1"></i>Rejeita
                        </button>
                        <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#modalRevisao">
                            <i class="bi bi-arrow-repeat me-1"></i>Husu Revisão
                        </button>
                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalAprova">
                            <i class="bi bi-check-circle-fill me-1"></i>Aprova Relatóriu
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="row g-4">
        <!-- Main Document Column -->
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm rounded-3 bg-white mb-4">
                <!-- Document Header with Official Emblem Style -->
                <div class="card-body p-4 border-bottom bg-light bg-opacity-50">
                    <div class="d-flex align-items-center gap-3">
                        <img src="{{ file_exists(public_path('images/logo_mi.jpg')) ? asset('images/logo_mi.jpg') : asset('images/logo_rdtl.png') }}" alt="Logo MI" style="width: 65px; height: 65px; object-fit: contain;">
                        <div>
                            <h6 class="mb-0 fw-bold text-dark text-uppercase tracking-wide">República Democrática de Timor-Leste</h6>
                            <h6 class="mb-1 fw-bold text-dark text-uppercase">Ministério do Interior</h6>
                            <span class="badge bg-primary px-2 py-1 text-uppercase" style="letter-spacing: 0.5px;">Relatóriu Atividade Diária Funsionáriu</span>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">
                    <!-- 1. Identidade & Unidade Orgánika -->
                    <h6 class="fw-bold text-dark mb-3 text-uppercase small text-muted border-bottom pb-2">
                        I. Identidade & Unidade Orgánika
                    </h6>
                    <div class="row g-3 mb-4">
                        <div class="col-12 col-md-6">
                            <span class="text-muted small d-block">Naran Kompletu:</span>
                            <span class="fw-bold text-dark fs-6">{{ $report->naran_kompletu }}</span>
                        </div>
                        <div class="col-6 col-md-3">
                            <span class="text-muted small d-block">Númeru ID:</span>
                            <span class="fw-bold text-dark font-monospace">{{ $report->numero_id ?? '-' }}</span>
                        </div>
                        <div class="col-6 col-md-3">
                            <span class="text-muted small d-block">Kargu / Pozisaun:</span>
                            <span class="fw-bold text-primary">{{ $report->kargo ?? 'Staff' }}</span>
                        </div>
                        <div class="col-12">
                            <span class="text-muted small d-block">Hierarkia Estrutura Orgánika:</span>
                            <div class="p-2 rounded bg-light border small text-dark mt-1">
                                <i class="bi bi-buildings text-muted me-1"></i><strong>{{ $report->diresaun_geral ?? 'Diretu ba Ministériu' }}</strong>
                                @if($report->diresaun_nacional)
                                    <span class="text-muted mx-1">&rarr;</span>
                                    <i class="bi bi-diagram-3 text-muted me-1"></i>{{ $report->diresaun_nacional }}
                                @endif
                                @if($report->departamento)
                                    <span class="text-muted mx-1">&rarr;</span>
                                    <i class="bi bi-diagram-2 text-muted me-1"></i>{{ $report->departamento }}
                                @endif
                                @if($report->seccao)
                                    <span class="text-muted mx-1">&rarr;</span>
                                    <span class="badge bg-info bg-opacity-25 text-dark border border-info">{{ $report->seccao }}</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- 2. Data & Oras Servisu -->
                    <h6 class="fw-bold text-dark mb-3 text-uppercase small text-muted border-bottom pb-2">
                        II. Data & Oras Servisu
                    </h6>
                    <div class="row g-3 mb-4">
                        <div class="col-12 col-md-4">
                            <div class="p-3 rounded bg-light border text-center">
                                <span class="text-muted small d-block">Data Atividade:</span>
                                <span class="fw-bold text-dark fs-6">
                                    <i class="bi bi-calendar-event text-primary me-1"></i>{{ $report->data_atividade->translatedFormat('l, d/m/Y') }}
                                </span>
                            </div>
                        </div>
                        <div class="col-6 col-md-4">
                            <div class="p-3 rounded bg-light border text-center">
                                <span class="text-muted small d-block">Hora Entrada:</span>
                                <span class="fw-bold text-success fs-6">
                                    <i class="bi bi-clock me-1"></i>{{ $report->hora_entrada }}
                                </span>
                            </div>
                        </div>
                        <div class="col-6 col-md-4">
                            <div class="p-3 rounded bg-light border text-center">
                                <span class="text-muted small d-block">Hora Sai:</span>
                                <span class="fw-bold text-danger fs-6">
                                    <i class="bi bi-clock-history me-1"></i>{{ $report->hora_sai }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Konteúdu Atividade -->
                    <h6 class="fw-bold text-dark mb-3 text-uppercase small text-muted border-bottom pb-2">
                        III. Deskrisaun Atividade & Rezultadu
                    </h6>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-dark">
                            <i class="bi bi-card-text text-primary me-1"></i>Deskrisaun Atividade Servisu ne'ebé Hala'o:
                        </label>
                        <div class="p-3 rounded-3 bg-light border text-dark" style="white-space: pre-wrap; line-height: 1.6;">{{ $report->deskrisaun_atividade }}</div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-dark">
                            <i class="bi bi-graph-up-arrow text-success me-1"></i>Rezultadu ka Progresu Atividade (Output):
                        </label>
                        <div class="p-3 rounded-3 bg-light border text-dark" style="white-space: pre-wrap; line-height: 1.6;">{{ $report->rezultadu_progresu }}</div>
                    </div>

                    @if($report->observasaun)
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-dark">
                            <i class="bi bi-chat-left-dots text-info me-1"></i>Observasaun / Nota Adisionál:
                        </label>
                        <div class="p-3 rounded-3 bg-light border text-dark" style="white-space: pre-wrap;">{{ $report->observasaun }}</div>
                    </div>
                    @endif

                    @if($report->anexo)
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">
                            <i class="bi bi-paperclip text-secondary me-1"></i>Anexo / Evidénsia Servisu:
                        </label>
                        <div>
                            <a href="{{ asset('storage/' . $report->anexo) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-download me-1"></i>Download / Haree Anexo ({{ basename($report->anexo) }})
                            </a>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Side: Workflow & Approval History -->
        <div class="col-12 col-lg-4">
            <!-- Approval Info Card -->
            <div class="card border-0 shadow-sm rounded-3 bg-white mb-4">
                <div class="card-header bg-light py-3 border-bottom">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-shield-check text-primary me-2"></i>Estadu Aprovasaun
                    </h6>
                </div>
                <div class="card-body p-3">
                    <div class="mb-3 text-center p-3 rounded bg-light border">
                        <span class="text-muted small d-block mb-1">Status Atual:</span>
                        {!! $report->getStatusBadgeHtml() !!}
                    </div>

                    <div class="mb-3">
                        <span class="text-muted small d-block">Superior Responsável:</span>
                        <div class="fw-bold text-dark">{{ $report->superior_kargo ?? 'Superior Jerárkiku' }}</div>
                        <div class="small text-muted">{{ $report->superior_naran ?? '-' }}</div>
                    </div>

                    @if($report->status === 'Aprova' && $report->aprovadoPor)
                        <div class="p-3 rounded-3 bg-success bg-opacity-10 border border-success mb-3">
                            <span class="badge bg-success mb-2"><i class="bi bi-check-circle me-1"></i>Aprovadu</span>
                            <div class="small text-dark">
                                <strong>Aprova Husi:</strong> {{ $report->aprovadoPor->name }}
                            </div>
                            <div class="small text-muted">
                                <strong>Data:</strong> {{ $report->aprovado_em ? $report->aprovado_em->format('d/m/Y H:i') : '-' }}
                            </div>
                            @if($report->komentariu_superior)
                                <div class="mt-2 pt-2 border-top border-success-subtle small text-dark">
                                    <strong>Komentáriu:</strong> {{ $report->komentariu_superior }}
                                </div>
                            @endif
                        </div>
                    @elseif($report->status === 'Rejeita')
                        <div class="p-3 rounded-3 bg-danger bg-opacity-10 border border-danger mb-3">
                            <span class="badge bg-danger mb-2"><i class="bi bi-x-circle me-1"></i>Rejeitadu</span>
                            <div class="small text-dark">
                                <strong>Rejeita Husi:</strong> {{ $report->aprovadoPor ? $report->aprovadoPor->name : '-' }}
                            </div>
                            <div class="small text-muted">
                                <strong>Data:</strong> {{ $report->aprovado_em ? $report->aprovado_em->format('d/m/Y H:i') : '-' }}
                            </div>
                            @if($report->komentariu_superior)
                                <div class="mt-2 pt-2 border-top border-danger-subtle small text-danger">
                                    <strong>Razaun:</strong> {{ $report->komentariu_superior }}
                                </div>
                            @endif
                        </div>
                    @elseif($report->status === 'Revisão')
                        <div class="p-3 rounded-3 bg-warning bg-opacity-25 border border-warning mb-3">
                            <span class="badge bg-warning text-dark mb-2"><i class="bi bi-arrow-repeat me-1"></i>Presiza Revisão</span>
                            @if($report->komentariu_superior)
                                <div class="small text-dark">
                                    <strong>Orientasaun Superior:</strong> {{ $report->komentariu_superior }}
                                </div>
                            @endif
                            @if($canEdit)
                                <div class="mt-2">
                                    <a href="{{ route('relatorio_atividade.edit', $report->id) }}" class="btn btn-warning btn-sm w-100">
                                        <i class="bi bi-pencil-square me-1"></i>Edita & Submete Fali
                                    </a>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="p-3 rounded-3 bg-light text-muted small text-center">
                            <i class="bi bi-hourglass-split me-1"></i>Relatóriu submete ona no hein avaliasaun husi {{ $report->superior_kargo ?? 'superior' }}.
                        </div>
                    @endif

                    <!-- Submisaun metadata -->
                    <div class="border-top pt-3 small text-muted">
                        <div><i class="bi bi-person me-1"></i>Submete husi: <strong>{{ $report->user ? $report->user->name : $report->naran_kompletu }}</strong></div>
                        <div><i class="bi bi-clock me-1"></i>Data Submisaun: {{ $report->created_at->format('d/m/Y H:i') }}</div>
                        @if($report->updated_at != $report->created_at)
                            <div><i class="bi bi-pencil me-1"></i>Últimu Atualiza: {{ $report->updated_at->format('d/m/Y H:i') }}</div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Revision History if present -->
            @if(!empty($report->historico_revisao))
            <div class="card border-0 shadow-sm rounded-3 bg-white">
                <div class="card-header bg-light py-3 border-bottom">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-clock-history text-secondary me-2"></i>Istóriku Revisão
                    </h6>
                </div>
                <div class="card-body p-3 small">
                    @foreach($report->historico_revisao as $rev)
                        <div class="p-2 mb-2 rounded bg-light border">
                            <div class="d-flex justify-content-between text-muted" style="font-size: 0.72rem;">
                                <span>{{ $rev['user'] ?? 'Utilizador' }}</span>
                                <span>{{ \Carbon\Carbon::parse($rev['revisado_em'])->format('d/m/Y H:i') }}</span>
                            </div>
                            <div class="text-dark mt-1">
                                <strong>Nota:</strong> {{ $rev['nota_anterior'] ?? '-' }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Aprova -->
@if($canApprove)
<div class="modal fade" id="modalAprova" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-success text-white">
                <h6 class="modal-title fw-bold"><i class="bi bi-check-circle-fill me-2"></i>Aprova Relatóriu</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('relatorio_atividade.aprova', $report->id) }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <p class="mb-3 text-dark">
                        Ita boot hakarak aprova relatóriu atividade diária ba funsionáriu <strong>{{ $report->naran_kompletu }}</strong> ba data <strong>{{ $report->data_atividade->format('d/m/Y') }}</strong>?
                    </p>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Komentáriu ka Observasaun (Opcional):</label>
                        <textarea name="komentariu" class="form-control" rows="3" placeholder="Hakerek komentáriu avaliasaun se iha..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-success"><i class="bi bi-check-circle-fill me-1"></i>Konfirma Aprova</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Rejeita -->
<div class="modal fade" id="modalRejeita" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-danger text-white">
                <h6 class="modal-title fw-bold"><i class="bi bi-x-circle-fill me-2"></i>Rejeita Relatóriu</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('relatorio_atividade.rejeita', $report->id) }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <p class="mb-3 text-dark">
                        Ita boot hakarak rejeita relatóriu atividade ba funsionáriu <strong>{{ $report->naran_kompletu }}</strong>?
                    </p>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Razaun Rejeisaun *:</label>
                        <textarea name="komentariu" class="form-control" rows="3" placeholder="Esplika razaun tanba sa relatóriu ne'e rejeita..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-danger"><i class="bi bi-x-circle me-1"></i>Konfirma Rejeita</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Revisão -->
<div class="modal fade" id="modalRevisao" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-warning text-dark">
                <h6 class="modal-title fw-bold"><i class="bi bi-arrow-repeat me-2"></i>Husu Revisão Relatóriu</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('relatorio_atividade.revisao', $report->id) }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <p class="mb-3 text-dark">
                        Relatóriu sei fila fali ba funsionáriu <strong>{{ $report->naran_kompletu }}</strong> atu halo koreksaun.
                    </p>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Orientasaun ba Koreksaun / Revisão *:</label>
                        <textarea name="komentariu" class="form-control" rows="3" placeholder="Indika parte ne'ebé presiza hadi'a ka informasaun adisionál ne'ebé presiza..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-warning"><i class="bi bi-arrow-repeat me-1"></i>Haruka ba Revisão</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@endsection
