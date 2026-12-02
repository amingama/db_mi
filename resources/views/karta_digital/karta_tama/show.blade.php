@extends('layouts.app')

@section('title', 'Detallu Karta Tama - ' . $letter->reference_number)
@section('page_title', 'Detallu Karta Tama: ' . $letter->reference_number)

@section('content')
<div class="container-fluid px-0">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Top Action Banner -->
    <div class="card border-0 shadow-sm rounded-3 bg-white mb-3">
        <div class="card-body p-3 p-md-4">
            <div class="row align-items-center g-3">
                <div class="col-12 col-lg-7">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <a href="{{ route('karta_digital.karta_tama.index') }}" class="text-decoration-none text-muted small">
                            <i class="bi bi-arrow-left me-1"></i>Lista Karta Tama
                        </a>
                        <span class="text-muted">/</span>
                        <span class="badge {{ $letter->type === 'externa' ? 'bg-info text-dark' : 'bg-secondary' }}">
                            {{ strtoupper($letter->type) }}
                        </span>
                        @if($letter->priority === 'urjente')
                            <span class="badge bg-danger">URJENTE</span>
                        @endif
                        @if($letter->confidentiality === 'konfidensial' || $letter->confidentiality === 'sekretu')
                            <span class="badge bg-dark"><i class="bi bi-lock-fill me-1"></i>{{ strtoupper($letter->confidentiality) }}</span>
                        @endif
                    </div>
                    <h4 class="fw-bold text-dark font-monospace mb-1">{{ $letter->reference_number }}</h4>
                    <p class="text-muted mb-0 small">{{ $letter->subject }}</p>
                </div>

                <div class="col-12 col-lg-5 text-lg-end d-flex flex-wrap gap-2 justify-content-lg-end">
                    <!-- Distribute Button -->
                    <button type="button" class="btn btn-sm btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#distributeModal">
                        <i class="bi bi-share me-1"></i>Distribui Karta
                    </button>

                    <!-- Disposition Button -->
                    <button type="button" class="btn btn-sm btn-warning shadow-sm text-dark" data-bs-toggle="modal" data-bs-target="#dispositionModal">
                        <i class="bi bi-pencil-square me-1"></i>Kria Despaxu
                    </button>

                    <!-- Archive Button -->
                    @if($letter->status !== 'arquivado')
                        <form action="{{ route('karta_digital.karta_tama.archive', $letter->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tebes atu arkiva karta tama ne\'e?');">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-success">
                                <i class="bi bi-archive me-1"></i>Arkiva
                            </button>
                        </form>
                    @endif

                    <!-- Edit Button -->
                    <a href="{{ route('karta_digital.karta_tama.edit', $letter->id) }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-pencil me-1"></i>Edita
                    </a>

                    <!-- Print Button -->
                    <button type="button" class="btn btn-sm btn-light border" onclick="window.print();">
                        <i class="bi bi-printer me-1"></i>Imprime
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="row g-3 mb-4">
        <!-- Left Column: Letter Details -->
        <div class="col-12 col-xl-7">
            <!-- Metadata Card -->
            <div class="card border-0 shadow-sm rounded-3 bg-white mb-3">
                <div class="card-header bg-white p-3 border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold text-dark mb-0"><i class="bi bi-file-earmark-text-fill text-primary me-2"></i>Dadus Kompletu Karta</h6>
                    <span class="badge bg-light text-dark border">
                        Status: <strong>{{ strtoupper($letter->status) }}</strong>
                    </span>
                </div>
                <div class="card-body p-3 p-md-4">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <small class="text-muted d-block">No. Referénsia Sistema:</small>
                            <span class="fw-bold font-monospace text-primary fs-6">{{ $letter->reference_number }}</span>
                        </div>
                        <div class="col-12 col-md-6">
                            <small class="text-muted d-block">No. Referénsia Orijinál (Remetente):</small>
                            <span class="fw-semibold font-monospace text-dark">{{ $letter->original_reference_number ?: '-' }}</span>
                        </div>
                        <div class="col-6 col-md-3">
                            <small class="text-muted d-block">Data Dokumentu:</small>
                            <span class="fw-semibold text-dark">{{ $letter->document_date ? \Carbon\Carbon::parse($letter->document_date)->format('d/m/Y') : '-' }}</span>
                        </div>
                        <div class="col-6 col-md-3">
                            <small class="text-muted d-block">Data Simu:</small>
                            <span class="fw-semibold text-dark">{{ $letter->received_date ? \Carbon\Carbon::parse($letter->received_date)->format('d/m/Y') : '-' }}</span>
                        </div>
                        <div class="col-6 col-md-3">
                            <small class="text-muted d-block">Oras Simu:</small>
                            <span class="fw-semibold text-dark">{{ $letter->received_time ?: '-' }}</span>
                        </div>
                        <div class="col-6 col-md-3">
                            <small class="text-muted d-block">Kategoria:</small>
                            <span class="badge bg-light text-dark border">{{ $letter->category }}</span>
                        </div>

                        <div class="col-12"><hr class="my-1 text-muted"></div>

                        <!-- Remetente -->
                        <div class="col-12 col-md-6">
                            <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 0.72rem;">Remetente (Husi):</small>
                            <div class="fw-bold text-dark fs-6">{{ $letter->sender_institution_name ?: ($letter->senderInstitution->name ?? 'N/A') }}</div>
                            @if($letter->sender_name)
                                <div class="small text-muted">{{ $letter->sender_name }} ({{ $letter->sender_position ?: 'Autor' }})</div>
                            @endif
                        </div>

                        <!-- Destinatáriu -->
                        <div class="col-12 col-md-6">
                            <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 0.72rem;">Destinatáriu iha MI (Ba):</small>
                            @if($letter->targetDg)
                                <div class="fw-bold text-dark fs-6">{{ $letter->targetDg->naran }}</div>
                            @elseif($letter->targetDn)
                                <div class="fw-bold text-dark fs-6">{{ $letter->targetDn->naran }}</div>
                            @else
                                <div class="fw-bold text-dark fs-6">Ministério do Interior</div>
                            @endif
                            @if($letter->target_name)
                                <div class="small text-muted">{{ $letter->target_name }} ({{ $letter->target_position ?: 'Destinatáriu' }})</div>
                            @endif
                        </div>

                        <div class="col-12"><hr class="my-1 text-muted"></div>

                        <!-- Asuntu & Konteúdu -->
                        <div class="col-12">
                            <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 0.72rem;">Asuntu Karta:</small>
                            <p class="fw-bold text-dark fs-6 mb-2">{{ $letter->subject }}</p>
                        </div>

                        @if($letter->description)
                            <div class="col-12">
                                <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 0.72rem;">Resumu / Deskrisaun:</small>
                                <div class="p-3 rounded bg-light border text-dark small" style="white-space: pre-wrap;">{{ $letter->description }}</div>
                            </div>
                        @endif

                        @if($letter->observations)
                            <div class="col-12">
                                <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 0.72rem;">Observasaun:</small>
                                <div class="p-2 rounded bg-light text-muted small fst-italic">{{ $letter->observations }}</div>
                            </div>
                        @endif

                        <!-- Folder Digital Info -->
                        @if($letter->folder)
                            <div class="col-12">
                                <div class="alert alert-light border d-flex align-items-center gap-2 mb-0 py-2">
                                    <i class="bi bi-folder-fill text-warning fs-5"></i>
                                    <div>
                                        <small class="text-muted d-block" style="font-size: 0.7rem;">Arkivadu iha Folder Digital:</small>
                                        <a href="{{ route('karta_digital.folders.index', ['folder_id' => $letter->folder->id]) }}" class="fw-semibold text-primary text-decoration-none small">
                                            {{ $letter->folder->name }} ({{ $letter->folder->year }})
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Attachments Card -->
            <div class="card border-0 shadow-sm rounded-3 bg-white mb-3">
                <div class="card-header bg-white p-3 border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold text-dark mb-0">
                        <i class="bi bi-paperclip text-success me-2"></i>Failu Anexu ({{ $letter->attachments->count() }})
                    </h6>
                </div>
                <div class="card-body p-3">
                    @forelse($letter->attachments as $att)
                        <div class="p-3 mb-2 rounded bg-light border d-flex align-items-center justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-3 overflow-hidden">
                                <div class="flex-shrink-0">
                                    <i class="{{ $att->getFileIcon() }} fs-2"></i>
                                </div>
                                <div class="overflow-hidden">
                                    <div class="fw-semibold text-dark text-truncate" title="{{ $att->original_name }}">
                                        {{ $att->original_name }}
                                    </div>
                                    <small class="text-muted font-monospace">
                                        {{ $att->getFormattedSize() }} | Uploader: {{ $att->uploader->name ?? 'Sistema' }}
                                    </small>
                                </div>
                            </div>
                            <div class="btn-group btn-group-sm flex-shrink-0">
                                <a href="{{ route('karta_digital.attachments.preview', $att->id) }}" class="btn btn-outline-primary" target="_blank" title="Preview Failu">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('karta_digital.attachments.download', $att->id) }}" class="btn btn-outline-success" title="Download Failu">
                                    <i class="bi bi-download"></i>
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-3 text-muted small fst-italic">
                            La iha failu anexu ne'ebé tau ba karta ne'e.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Right Column: Distribution & Dispositions -->
        <div class="col-12 col-xl-5">
            <!-- Distributions Card -->
            <div class="card border-0 shadow-sm rounded-3 bg-white mb-3">
                <div class="card-header bg-white p-3 border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold text-dark mb-0">
                        <i class="bi bi-share-fill text-info me-2"></i>Distribuisaun ({{ $letter->distributions->count() }})
                    </h6>
                    <button type="button" class="btn btn-xs btn-outline-primary" data-bs-toggle="modal" data-bs-target="#distributeModal">
                        <i class="bi bi-plus"></i> Distribui
                    </button>
                </div>
                <div class="card-body p-3">
                    @forelse($letter->distributions as $dist)
                        <div class="p-3 mb-2 rounded bg-light border">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-bold text-dark small">
                                    {{ $dist->toDg->naran ?? ($dist->toDn->naran ?? ($dist->toUser->name ?? 'Unidade MI')) }}
                                </span>
                                @if($dist->status === 'recebido')
                                    <span class="badge bg-success" style="font-size: 0.65rem;"><i class="bi bi-check2 me-1"></i>Simu Ona</span>
                                @else
                                    <span class="badge bg-warning text-dark" style="font-size: 0.65rem;">Pendente Simu</span>
                                @endif
                            </div>
                            <div class="small text-muted mb-1">
                                Data: {{ $dist->distribution_date ? \Carbon\Carbon::parse($dist->distribution_date)->format('d/m/Y') : '-' }} | Haruka husi: {{ $dist->fromUser->name ?? 'Admin' }}
                            </div>
                            @if($dist->notes)
                                <div class="p-2 rounded bg-white border small text-dark mt-1">{{ $dist->notes }}</div>
                            @endif
                        </div>
                    @empty
                        <div class="text-center py-3 text-muted small fst-italic">
                            Karta ne'e seidauk distribui ba unidade ruma.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Dispositions Card -->
            <div class="card border-0 shadow-sm rounded-3 bg-white mb-3">
                <div class="card-header bg-white p-3 border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold text-dark mb-0">
                        <i class="bi bi-card-text text-warning me-2"></i>Despaxu / Dispozisaun ({{ $letter->dispositions->count() }})
                    </h6>
                    <button type="button" class="btn btn-xs btn-outline-warning text-dark" data-bs-toggle="modal" data-bs-target="#dispositionModal">
                        <i class="bi bi-plus"></i> Despaxu
                    </button>
                </div>
                <div class="card-body p-3">
                    @forelse($letter->dispositions as $disp)
                        <div class="p-3 mb-2 rounded bg-warning bg-opacity-10 border border-warning">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-bold text-dark small">
                                    Despaxu husi: {{ $disp->author_name }}
                                </span>
                                @if($disp->progress_status === 'concluido')
                                    <span class="badge bg-success" style="font-size: 0.65rem;">Konkluidu</span>
                                @elseif($disp->progress_status === 'em_progresso')
                                    <span class="badge bg-info text-dark" style="font-size: 0.65rem;">Em Progresu</span>
                                @else
                                    <span class="badge bg-secondary" style="font-size: 0.65rem;">Pendente</span>
                                @endif
                            </div>
                            <div class="small text-muted mb-2">
                                Data: {{ $disp->disposition_date ? \Carbon\Carbon::parse($disp->disposition_date)->format('d/m/Y') : '-' }} | Destinatáriu: <strong>{{ $disp->to_recipient_label }}</strong>
                            </div>
                            <div class="p-2 rounded bg-white border small text-dark mb-1 fw-semibold">
                                <i class="bi bi-chat-left-quote-fill text-warning me-1"></i>"{{ $disp->instructions }}"
                            </div>
                            @if($disp->deadline_date)
                                <small class="text-danger fw-bold d-block mt-1">
                                    <i class="bi bi-calendar-x me-1"></i>Prazo: {{ \Carbon\Carbon::parse($disp->deadline_date)->format('d/m/Y') }}
                                </small>
                            @endif
                        </div>
                    @empty
                        <div class="text-center py-3 text-muted small fst-italic">
                            Seidauk iha despaxu ba karta ida ne'e.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Audit Trail Card -->
            <div class="card border-0 shadow-sm rounded-3 bg-white mb-3">
                <div class="card-header bg-white p-3 border-bottom">
                    <h6 class="fw-bold text-dark mb-0"><i class="bi bi-clock-history text-secondary me-2"></i>Istóriku & Audit Log</h6>
                </div>
                <div class="card-body p-3" style="max-height: 280px; overflow-y: auto;">
                    @forelse($letter->auditLogs as $log)
                        <div class="d-flex align-items-start gap-2 mb-2 pb-2 border-bottom small">
                            <i class="bi bi-circle-fill text-primary mt-1" style="font-size: 7px;"></i>
                            <div>
                                <span class="fw-semibold text-dark">{{ $log->description }}</span>
                                <small class="text-muted d-block">{{ $log->user->name ?? 'Sistema' }} &bull; {{ $log->created_at->format('d/m/Y H:i') }}</small>
                            </div>
                        </div>
                    @empty
                        <div class="text-muted small text-center py-2">La iha audit log.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Modal Distribui Karta -->
<div class="modal fade" id="distributeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('karta_digital.karta_tama.distribute', $letter->id) }}" method="POST">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h6 class="modal-title fw-bold"><i class="bi bi-share me-2"></i>Distribui Karta Ba Unidade Orgánika</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-3">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Diresaun Jerál Destinu</label>
                        <select name="to_unit_dg_id" class="form-select form-select-sm">
                            <option value="">-- Hili Diresaun Jerál --</option>
                            @foreach($diresoensGerais as $dg)
                                <option value="{{ $dg->id }}">{{ $dg->naran }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Diresaun Nasionál Destinu</label>
                        <select name="to_unit_dn_id" class="form-select form-select-sm">
                            <option value="">-- Hili Diresaun Nasionál --</option>
                            @foreach($diresoensNacionais as $dn)
                                <option value="{{ $dn->id }}">{{ $dn->naran }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Departamentu Destinu</label>
                        <select name="to_unit_dep_id" class="form-select form-select-sm">
                            <option value="">-- Hili Departamentu --</option>
                            @foreach($departamentos as $dep)
                                <option value="{{ $dep->id }}">{{ $dep->naran }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Utilizador Destinu (Opcional)</label>
                        <select name="to_user_id" class="form-select form-select-sm">
                            <option value="">-- Hili Utilizador --</option>
                            @foreach($users as $u)
                                <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Data Distribuisaun</label>
                        <input type="date" name="distribution_date" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nota Distribuisaun</label>
                        <textarea name="notes" class="form-control form-control-sm" rows="3" placeholder="Nota adisionál ba distribuisaun..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light p-2 px-3">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-sm btn-primary">Konfirma Distribuisaun</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Kria Despaxu / Dispozisaun -->
<div class="modal fade" id="dispositionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('karta_digital.karta_tama.disposition', $letter->id) }}" method="POST">
                @csrf
                <div class="modal-header bg-warning text-dark">
                    <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Kria Despaxu / Dispozisaun Superior</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-3">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Instruksaun Despaxu <span class="text-danger">*</span></label>
                        <textarea name="instructions" class="form-control form-control-sm" rows="4" placeholder="Hakerek despaxu ka orientasaun superior nian..." required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Data Despaxu <span class="text-danger">*</span></label>
                        <input type="date" name="disposition_date" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Prazo Remata (Deadline Date)</label>
                        <input type="date" name="deadline_date" class="form-control form-control-sm">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Destinatáriu Despaxu (Unidade / Ema)</label>
                        <input type="text" name="to_recipient_label" class="form-control form-control-sm" placeholder="Ezemplu: Diretor Nacional RH atu halo analiza...">
                    </div>
                </div>
                <div class="modal-footer bg-light p-2 px-3">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-sm btn-warning text-dark fw-bold">Rai Despaxu</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
