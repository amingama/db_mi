@extends('layouts.app')

@section('title', 'Karta Sai - Outgoing Correspondence')
@section('page_title', 'Karta Sai (Outgoing Correspondence)')

@section('content')
<div class="container-fluid px-0">

    <!-- Header Card -->
    <div class="card border-0 shadow-sm rounded-3 bg-white mb-3">
        <div class="card-body p-3 p-md-4">
            <div class="row align-items-center g-3">
                <div class="col-12 col-md-7">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="badge bg-warning bg-opacity-25 text-dark px-2 py-1 fs-6 border border-warning">
                            <i class="bi bi-send-fill me-1 text-primary"></i>KARTA SAI
                        </span>
                        <span class="badge bg-light text-secondary border">
                            Ministério do Interior
                        </span>
                    </div>
                    <h4 class="fw-bold text-dark mb-1">Registo no Workflow Karta Sai</h4>
                    <p class="text-muted small mb-0">
                        Jere workflow aprovasaun tuir hierarkia organika, haruka karta ba Ministériu, Embaixada no unidade interna sira.
                    </p>
                </div>
                <div class="col-12 col-md-5 text-md-end">
                    <a href="{{ route('karta_digital.karta_sai.create') }}" class="btn btn-primary px-3 py-2 rounded-3 shadow-sm">
                        <i class="bi bi-plus-circle me-1"></i>Kria Karta Sai Foun
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Tabs -->
    <div class="card border-0 shadow-sm rounded-3 bg-white mb-3">
        <div class="card-body p-2 p-md-3">
            <ul class="nav nav-pills gap-1 flex-nowrap overflow-auto" id="kartaSaiTabs">
                <li class="nav-item">
                    <a class="nav-link {{ $statusTab === 'hotu' ? 'active' : '' }} small fw-semibold" href="{{ route('karta_digital.karta_sai.index', ['tab' => 'hotu']) }}">
                        <i class="bi bi-collection me-1"></i>Hotu
                        <span class="badge bg-secondary ms-1">{{ $countHotu }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $statusTab === 'draft' ? 'active' : '' }} small fw-semibold" href="{{ route('karta_digital.karta_sai.index', ['tab' => 'draft']) }}">
                        <i class="bi bi-file-earmark me-1"></i>Draft
                        <span class="badge bg-secondary ms-1">{{ $countDraft }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $statusTab === 'pendente' ? 'active' : '' }} small fw-semibold" href="{{ route('karta_digital.karta_sai.index', ['tab' => 'pendente']) }}">
                        <i class="bi bi-hourglass-split me-1"></i>Pendente Aprovasaun
                        <span class="badge bg-warning text-dark ms-1">{{ $countPendente }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $statusTab === 'aprovado' ? 'active' : '' }} small fw-semibold" href="{{ route('karta_digital.karta_sai.index', ['tab' => 'aprovado']) }}">
                        <i class="bi bi-check2-circle me-1"></i>Aprovadu
                        <span class="badge bg-success ms-1">{{ $countAprovado }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $statusTab === 'rejeitado' ? 'active' : '' }} small fw-semibold" href="{{ route('karta_digital.karta_sai.index', ['tab' => 'rejeitado']) }}">
                        <i class="bi bi-x-circle me-1"></i>Rejeitadu / Presiza Koresaun
                        <span class="badge bg-danger ms-1">{{ $countRejeitado }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $statusTab === 'enviado' ? 'active' : '' }} small fw-semibold" href="{{ route('karta_digital.karta_sai.index', ['tab' => 'enviado']) }}">
                        <i class="bi bi-send-check me-1"></i>Enviadu
                        <span class="badge bg-info text-dark ms-1">{{ $countEnviado }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $statusTab === 'arquivado' ? 'active' : '' }} small fw-semibold" href="{{ route('karta_digital.karta_sai.index', ['tab' => 'arquivado']) }}">
                        <i class="bi bi-archive me-1"></i>Arquivadu
                        <span class="badge bg-dark ms-1">{{ $countArquivado }}</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="card border-0 shadow-sm rounded-3 bg-white mb-3">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('karta_digital.karta_sai.index') }}" class="row g-2 align-items-center">
                <input type="hidden" name="tab" value="{{ $statusTab }}">

                <div class="col-12 col-md-4 col-lg-3">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Buka No. Ref, Asuntu, Destinatáriu..." value="{{ $search }}">
                    </div>
                </div>

                <div class="col-6 col-md-2">
                    <select name="type" class="form-select form-select-sm">
                        <option value="">-- Destinu Hotu --</option>
                        <option value="externa_ministeriu" {{ $type === 'externa_ministeriu' ? 'selected' : '' }}>Ministériu (Governu)</option>
                        <option value="externa_embaixada" {{ $type === 'externa_embaixada' ? 'selected' : '' }}>Embaixada</option>
                        <option value="interna" {{ $type === 'interna' ? 'selected' : '' }}>Interna (MI)</option>
                        <option value="externa_seluk" {{ $type === 'externa_seluk' ? 'selected' : '' }}>Entidade Seluk</option>
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <select name="priority" class="form-select form-select-sm">
                        <option value="">-- Prioridade Hotu --</option>
                        <option value="baixa" {{ $priority === 'baixa' ? 'selected' : '' }}>Baixa</option>
                        <option value="normal" {{ $priority === 'normal' ? 'selected' : '' }}>Normal</option>
                        <option value="alta" {{ $priority === 'alta' ? 'selected' : '' }}>Alta</option>
                        <option value="urjente" {{ $priority === 'urjente' ? 'selected' : '' }}>Urjente</option>
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <input type="date" name="date_from" class="form-control form-control-sm" value="{{ $dateFrom }}" title="Data Karta Husi">
                </div>

                <div class="col-6 col-md-2">
                    <div class="input-group input-group-sm">
                        <input type="date" name="date_to" class="form-control" value="{{ $dateTo }}" title="Data Karta To'o">
                        <button type="submit" class="btn btn-primary" title="Filtra"><i class="bi bi-funnel-fill"></i></button>
                    </div>
                </div>

                <div class="col-12 col-lg-1 text-end">
                    @if($search || $type || $priority || $dateFrom || $dateTo)
                        <a href="{{ route('karta_digital.karta_sai.index', ['tab' => $statusTab]) }}" class="btn btn-sm btn-outline-secondary w-100" title="Hamoos Filtru">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card border-0 shadow-sm rounded-3 bg-white mb-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 0.88rem;">
                <thead class="table-light text-secondary text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">
                    <tr>
                        <th class="ps-3" style="width: 140px;">No. Referénsia</th>
                        <th style="width: 110px;">Data Karta</th>
                        <th style="min-width: 180px;">Destinatáriu (Ba)</th>
                        <th style="min-width: 240px;">Asuntu / Konteúdu</th>
                        <th style="min-width: 160px;">Unidade Remetente</th>
                        <th style="width: 140px;" class="text-center">Aprovasaun</th>
                        <th style="width: 110px;" class="text-center">Status</th>
                        <th class="pe-3 text-end" style="width: 100px;">Asaun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($outgoingLetters as $item)
                        <tr>
                            <td class="ps-3">
                                <a href="{{ route('karta_digital.karta_sai.show', $item->id) }}" class="fw-bold text-primary text-decoration-none font-monospace">
                                    {{ $item->reference_number }}
                                </a>
                                <span class="badge bg-light text-dark border d-block mt-1 font-monospace" style="font-size: 0.65rem;">
                                    {{ str_replace('_', ' ', strtoupper($item->type)) }}
                                </span>
                            </td>
                            <td>
                                <span class="text-dark fw-semibold">{{ $item->document_date ? \Carbon\Carbon::parse($item->document_date)->format('d/m/Y') : '-' }}</span>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark text-truncate" style="max-width: 220px;" title="{{ $item->recipient_institution_name ?: $item->recipient_name }}">
                                    {{ $item->recipient_institution_name ?: ($item->externalInstitution->name ?? $item->recipient_name ?? 'N/A') }}
                                </div>
                                @if($item->recipient_name && $item->recipient_institution_name)
                                    <small class="text-muted d-block text-truncate" style="max-width: 220px;">{{ $item->recipient_name }}</small>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold text-dark text-truncate" style="max-width: 320px;" title="{{ $item->subject }}">
                                    {{ $item->subject }}
                                </div>
                                <small class="text-muted text-uppercase" style="font-size: 0.72rem;">Kategoria: {{ $item->category }}</small>
                            </td>
                            <td>
                                <div class="text-truncate" style="max-width: 200px;">
                                    @if($item->senderDg)
                                        <small class="text-dark fw-semibold d-block">{{ $item->senderDg->naran }}</small>
                                    @endif
                                    @if($item->senderDn)
                                        <small class="text-muted d-block">{{ $item->senderDn->naran }}</small>
                                    @endif
                                    <small class="text-muted font-monospace" style="font-size: 0.72rem;">Autór: {{ $item->creatorUser->name ?? '-' }}</small>
                                </div>
                            </td>
                            <td class="text-center">
                                @if($item->status === 'draft')
                                    <span class="badge bg-secondary">Draft</span>
                                @elseif($item->status === 'aprovado')
                                    <span class="badge bg-success"><i class="bi bi-check-all me-1"></i>Aprovadu Hotu</span>
                                @elseif($item->status === 'rejeitado')
                                    <span class="badge bg-danger"><i class="bi bi-x me-1"></i>Rejeitadu</span>
                                @elseif($item->status === 'enviado')
                                    <span class="badge bg-info text-dark"><i class="bi bi-send me-1"></i>Enviadu</span>
                                @else
                                    <div class="small">
                                        <span class="badge bg-warning text-dark">Nivel {{ $item->approval_step }}</span>
                                        <small class="text-muted d-block text-truncate" style="max-width: 130px;" title="{{ $item->currentApproverUser->name ?? '-' }}">
                                            Iha: {{ $item->currentApproverUser->name ?? 'Superior' }}
                                        </small>
                                    </div>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($item->status === 'enviado')
                                    <span class="badge bg-info text-dark">Enviadu</span>
                                @elseif($item->status === 'aprovado')
                                    <span class="badge bg-success">Prontu Haruka</span>
                                @elseif($item->status === 'arquivado')
                                    <span class="badge bg-dark">Arquivadu</span>
                                @elseif($item->status === 'draft')
                                    <span class="badge bg-light text-secondary border">Draft</span>
                                @else
                                    <span class="badge bg-warning text-dark">Pendente</span>
                                @endif
                            </td>
                            <td class="pe-3 text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('karta_digital.karta_sai.show', $item->id) }}" class="btn btn-outline-primary" title="Haree Detallu & Workflow">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @if(in_array($item->status, ['draft', 'rejeitado']))
                                        <a href="{{ route('karta_digital.karta_sai.edit', $item->id) }}" class="btn btn-outline-secondary" title="Edita">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bi bi-send fs-1 d-block mb-2 text-secondary"></i>
                                <h6 class="fw-semibold">La iha dadus Karta Sai</h6>
                                <p class="small text-muted mb-0">La hetan karta sai tuir filtru ne'ebé hili.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($outgoingLetters->hasPages())
            <div class="card-footer bg-white p-3 border-top d-flex justify-content-between align-items-center">
                <small class="text-muted">Hatudu {{ $outgoingLetters->firstItem() }} to'o {{ $outgoingLetters->lastItem() }} husi totál {{ $outgoingLetters->total() }} karta</small>
                {{ $outgoingLetters->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
