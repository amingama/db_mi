@extends('layouts.app')

@section('title', 'Detallu Karta Sai - ' . $letter->reference_number)
@section('page_title', 'Detallu Karta Sai: ' . $letter->reference_number)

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
                        <a href="{{ route('karta_digital.karta_sai.index') }}" class="text-decoration-none text-muted small">
                            <i class="bi bi-arrow-left me-1"></i>Lista Karta Sai
                        </a>
                        <span class="text-muted">/</span>
                        <span class="badge bg-light text-dark border font-monospace">
                            {{ str_replace('_', ' ', strtoupper($letter->type)) }}
                        </span>
                        @if($letter->status === 'aprovado')
                            <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Aprovadu Hotu</span>
                        @elseif($letter->status === 'rejeitado')
                            <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Presiza Koresaun</span>
                        @elseif($letter->status === 'enviado')
                            <span class="badge bg-info text-dark"><i class="bi bi-send-check me-1"></i>Enviadu</span>
                        @else
                            <span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split me-1"></i>Pendente Aprovasaun</span>
                        @endif
                    </div>
                    <h4 class="fw-bold text-dark font-monospace mb-1">{{ $letter->reference_number }}</h4>
                    <p class="text-muted mb-0 small">{{ $letter->subject }}</p>
                </div>

                <div class="col-12 col-lg-5 text-lg-end d-flex flex-wrap gap-2 justify-content-lg-end">
                    <!-- Action for current approver -->
                    @if($isApprover && in_array($letter->status, ['pendente_aprovacao', 'em_aprovacao']))
                        <button type="button" class="btn btn-sm btn-success shadow-sm" data-bs-toggle="modal" data-bs-target="#modalApprove">
                            <i class="bi bi-check-lg me-1"></i>Aprova Karta
                        </button>
                        <button type="button" class="btn btn-sm btn-danger shadow-sm" data-bs-toggle="modal" data-bs-target="#modalReject">
                            <i class="bi bi-x-lg me-1"></i>Rejeita / Koresaun
                        </button>
                    @endif

                    <!-- If Approved -> Send Button -->
                    @if($letter->status === 'aprovado')
                        <button type="button" class="btn btn-sm btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalSend">
                            <i class="bi bi-send-fill me-1"></i>Haruka Karta (Envia)
                        </button>
                    @endif

                    <!-- If Draft -> Submit Approval Button -->
                    @if($letter->status === 'draft')
                        <form action="{{ route('karta_digital.karta_sai.submit_approval', $letter->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Submete karta sai ne\'e ba workflow aprovasaun?');">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-primary shadow-sm">
                                <i class="bi bi-send-check me-1"></i>Submete ba Aprovasaun
                            </button>
                        </form>
                    @endif

                    <!-- Archive -->
                    @if($letter->status !== 'arquivado')
                        <form action="{{ route('karta_digital.karta_sai.archive', $letter->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Arkiva karta sai ne\'e?');">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-archive me-1"></i>Arkiva
                            </button>
                        </form>
                    @endif

                    <!-- Print -->
                    <button type="button" class="btn btn-sm btn-light border" onclick="window.print();">
                        <i class="bi bi-printer me-1"></i>Imprime
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Grid -->
    <div class="row g-3 mb-4">
        <!-- Left: Letter Details -->
        <div class="col-12 col-xl-7">
            <!-- Metadata Card -->
            <div class="card border-0 shadow-sm rounded-3 bg-white mb-3">
                <div class="card-header bg-white p-3 border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold text-dark mb-0"><i class="bi bi-file-earmark-text-fill text-primary me-2"></i>Dadus Karta Sai</h6>
                    <span class="badge bg-light text-dark border">Data: {{ $letter->document_date ? \Carbon\Carbon::parse($letter->document_date)->format('d/m/Y') : '-' }}</span>
                </div>
                <div class="card-body p-3 p-md-4">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <small class="text-muted d-block">No. Referénsia Karta:</small>
                            <span class="fw-bold font-monospace text-primary fs-6">{{ $letter->reference_number }}</span>
                        </div>
                        <div class="col-6 col-md-3">
                            <small class="text-muted d-block">Kategoria:</small>
                            <span class="badge bg-light text-dark border">{{ $letter->category }}</span>
                        </div>
                        <div class="col-6 col-md-3">
                            <small class="text-muted d-block">Prioridade:</small>
                            <span class="badge {{ $letter->priority === 'urjente' ? 'bg-danger' : 'bg-info text-dark' }}">{{ strtoupper($letter->priority) }}</span>
                        </div>

                        <div class="col-12"><hr class="my-1 text-muted"></div>

                        <!-- Destinatáriu -->
                        <div class="col-12 col-md-6">
                            <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 0.72rem;">Destinatáriu (Ba Sé):</small>
                            <div class="fw-bold text-dark fs-6">{{ $letter->recipient_institution_name ?: ($letter->externalInstitution->name ?? 'N/A') }}</div>
                            @if($letter->recipient_name)
                                <div class="small text-muted">{{ $letter->recipient_name }} ({{ $letter->recipient_position ?: 'Destinatáriu' }})</div>
                            @endif
                        </div>

                        <!-- Remetente MI -->
                        <div class="col-12 col-md-6">
                            <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 0.72rem;">Remetente iha MI:</small>
                            <div class="fw-bold text-dark fs-6">{{ $letter->senderDg->naran ?? 'Ministério do Interior' }}</div>
                            @if($letter->senderDn)
                                <div class="small text-muted">{{ $letter->senderDn->naran }}</div>
                            @endif
                            <small class="text-muted d-block font-monospace" style="font-size: 0.73rem;">Autór: {{ $letter->creatorUser->name ?? '-' }}</small>
                        </div>

                        <div class="col-12"><hr class="my-1 text-muted"></div>

                        <!-- Asuntu -->
                        <div class="col-12">
                            <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 0.72rem;">Asuntu Karta:</small>
                            <p class="fw-bold text-dark fs-6 mb-2">{{ $letter->subject }}</p>
                        </div>

                        @if($letter->description)
                            <div class="col-12">
                                <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 0.72rem;">Konteúdu / Minuta:</small>
                                <div class="p-3 rounded bg-light border text-dark small" style="white-space: pre-wrap;">{{ $letter->description }}</div>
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

            <!-- Attachments -->
            <div class="card border-0 shadow-sm rounded-3 bg-white mb-3">
                <div class="card-header bg-white p-3 border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold text-dark mb-0"><i class="bi bi-paperclip text-success me-2"></i>Failu Anexu ({{ $letter->attachments->count() }})</h6>
                </div>
                <div class="card-body p-3">
                    @forelse($letter->attachments as $att)
                        <div class="p-3 mb-2 rounded bg-light border d-flex align-items-center justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-3 overflow-hidden">
                                <i class="{{ $att->getFileIcon() }} fs-2"></i>
                                <div class="overflow-hidden">
                                    <div class="fw-semibold text-dark text-truncate">{{ $att->original_name }}</div>
                                    <small class="text-muted font-monospace">{{ $att->getFormattedSize() }} | {{ $att->uploader->name ?? 'Sistema' }}</small>
                                </div>
                            </div>
                            <div class="btn-group btn-group-sm flex-shrink-0">
                                <a href="{{ route('karta_digital.attachments.preview', $att->id) }}" class="btn btn-outline-primary" target="_blank"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('karta_digital.attachments.download', $att->id) }}" class="btn btn-outline-success"><i class="bi bi-download"></i></a>
                            </div>
                        </div>
                    @empty
                        <div class="text-muted small fst-italic text-center py-3">La iha failu anexu.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Right: Hierarchical Approval Workflow Timeline -->
        <div class="col-12 col-xl-5">
            <div class="card border-0 shadow-sm rounded-3 bg-white mb-3">
                <div class="card-header bg-white p-3 border-bottom">
                    <h6 class="fw-bold text-dark mb-0">
                        <i class="bi bi-diagram-3-fill text-primary me-2"></i>Workflow Aprovasaun Hierárkika
                    </h6>
                </div>
                <div class="card-body p-3 p-md-4">
                    @if($letter->approvals->isEmpty())
                        <div class="text-center py-4 text-muted small">
                            <i class="bi bi-hourglass-top fs-2 text-warning d-block mb-2"></i>
                            Karta ne'e seidauk submete ba workflow aprovasaun (Status: Draft).
                        </div>
                    @else
                        <div class="approval-timeline position-relative ps-4 border-start border-2 border-primary ms-2">
                            @foreach($letter->approvals as $appr)
                                <div class="timeline-step position-relative mb-4">
                                    <!-- Indicator Dot -->
                                    <span class="position-absolute translate-middle rounded-circle border border-2 border-white d-flex align-items-center justify-content-center shadow-sm"
                                          style="left: -17px; top: 12px; width: 28px; height: 28px; 
                                          background: {{ $appr->status === 'aprovado' ? '#059669' : ($appr->status === 'rejeitado' ? '#dc2626' : ($appr->status === 'pendente' ? '#f59e0b' : '#94a3b8')) }}; color: white; font-size: 12px;">
                                        @if($appr->status === 'aprovado')
                                            <i class="bi bi-check-lg"></i>
                                        @elseif($appr->status === 'rejeitado')
                                            <i class="bi bi-x-lg"></i>
                                        @else
                                            {{ $appr->step_order }}
                                        @endif
                                    </span>

                                    <!-- Content Card -->
                                    <div class="card border-0 rounded-3 shadow-sm p-3 {{ $appr->status === 'pendente' ? 'border border-warning bg-warning bg-opacity-10' : 'bg-light' }}">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="badge {{ $appr->status === 'aprovado' ? 'bg-success' : ($appr->status === 'rejeitado' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                                NIVEL {{ $appr->step_order }}: {{ strtoupper($appr->role_name) }}
                                            </span>
                                            <small class="text-muted font-monospace" style="font-size: 0.7rem;">
                                                {{ $appr->action_at ? \Carbon\Carbon::parse($appr->action_at)->format('d/m/Y H:i') : 'Pendente' }}
                                            </small>
                                        </div>
                                        <div class="fw-bold text-dark fs-6">{{ $appr->approver_name }}</div>
                                        <small class="text-muted d-block">{{ $appr->approver_position }}</small>

                                        @if($appr->notes)
                                            <div class="p-2 rounded bg-white border mt-2 small text-dark fst-italic">
                                                <i class="bi bi-chat-quote-fill me-1 text-primary"></i>"{{ $appr->notes }}"
                                            </div>
                                        @endif

                                        @if($appr->status === 'rejeitado' && $appr->rejection_reason)
                                            <div class="alert alert-danger py-1 px-2 mt-2 mb-0 small">
                                                <strong>Razaun:</strong> {{ $appr->rejection_reason }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Delivery & Sending Info (if sent) -->
            @if($letter->status === 'enviado')
                <div class="card border-0 shadow-sm rounded-3 bg-white mb-3">
                    <div class="card-header bg-white p-3 border-bottom">
                        <h6 class="fw-bold text-dark mb-0"><i class="bi bi-send-check-fill text-info me-2"></i>Komprovativu Enviu</h6>
                    </div>
                    <div class="card-body p-3">
                        <div class="row g-2 small">
                            <div class="col-6"><span class="text-muted">Data Envia:</span></div>
                            <div class="col-6 fw-semibold text-dark">{{ $letter->sent_date ? \Carbon\Carbon::parse($letter->sent_date)->format('d/m/Y') : '-' }}</div>
                            <div class="col-6"><span class="text-muted">Métodu Enviu:</span></div>
                            <div class="col-6 fw-semibold text-dark text-capitalize">{{ $letter->delivery_method ?: '-' }}</div>
                            <div class="col-6"><span class="text-muted">Operadór Enviu:</span></div>
                            <div class="col-6 fw-semibold text-dark">{{ $letter->sentByUser->name ?? '-' }}</div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

</div>

<!-- Modal Approve -->
<div class="modal fade" id="modalApprove" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('karta_digital.karta_sai.approve_action', $letter->id) }}" method="POST">
                @csrf
                <input type="hidden" name="action" value="approve">
                <div class="modal-header bg-success text-white">
                    <h6 class="modal-title fw-bold"><i class="bi bi-check-circle-fill me-2"></i>Konfirma Aprovasaun Karta Sai</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-3">
                    <p class="small text-muted mb-3">
                        Ita-boot atu aprova Karta Sai <strong>{{ $letter->reference_number }}</strong> tuir kompeténsia hierárkika. Karta sei avansa ba nivel tuirmai ka sai Aprovadu Finál.
                    </p>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nota Aprovasaun (Opcional)</label>
                        <textarea name="notes" class="form-control" rows="3" placeholder="Hakerek nota ka despaxu aprovasaun..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light p-2 px-3">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-sm btn-success px-3 fw-bold">Konfirma Aprovasaun</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Reject / Correction -->
<div class="modal fade" id="modalReject" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('karta_digital.karta_sai.approve_action', $letter->id) }}" method="POST">
                @csrf
                <input type="hidden" name="action" value="reject">
                <div class="modal-header bg-danger text-white">
                    <h6 class="modal-title fw-bold"><i class="bi bi-x-circle-fill me-2"></i>Rejeita / Haruka Fila ba Koresaun</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-3">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Razaun Rejeisaun / Pontu Koresaun <span class="text-danger">*</span></label>
                        <textarea name="rejection_reason" class="form-control" rows="4" placeholder="Esplika razaun rejeita ka parte sira ne'ebé presiza korrije..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light p-2 px-3">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-sm btn-danger px-3 fw-bold">Haruka ba Koresaun</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Send / Envia -->
<div class="modal fade" id="modalSend" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('karta_digital.karta_sai.send', $letter->id) }}" method="POST">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h6 class="modal-title fw-bold"><i class="bi bi-send-fill me-2"></i>Haruka Karta (Envia)</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-3">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Data Haruka (Sent Date) <span class="text-danger">*</span></label>
                        <input type="date" name="sent_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Métodu Entrega <span class="text-danger">*</span></label>
                        <select name="delivery_method" class="form-select" required>
                            <option value="estafeta">Estafeta / Protokolu Fisiku</option>
                            <option value="email">Email Ofisiál</option>
                            <option value="diretu">Entrega Direta</option>
                            <option value="seluk">Seluk</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nota / No. Expedisaun</label>
                        <textarea name="delivery_notes" class="form-control" rows="2" placeholder="Ezemplu: Simu husi Sekretariadu Gabinete Primeiro-Ministro..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light p-2 px-3">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-sm btn-primary px-3 fw-bold">Konfirma Haruka</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
