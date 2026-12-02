@extends('layouts.app')

@section('title', 'Karta Tama - Incoming Correspondence')
@section('page_title', 'Karta Tama (Incoming Correspondence)')

@section('content')
<div class="container-fluid px-0">

    <!-- Header Card -->
    <div class="card border-0 shadow-sm rounded-3 bg-white mb-3">
        <div class="card-body p-3 p-md-4">
            <div class="row align-items-center g-3">
                <div class="col-12 col-md-7">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="badge bg-primary bg-opacity-10 text-primary px-2 py-1 fs-6 border border-primary">
                            <i class="bi bi-inbox-fill me-1"></i>KARTA TAMA
                        </span>
                        <span class="badge bg-light text-secondary border">
                            Ministério do Interior
                        </span>
                    </div>
                    <h4 class="fw-bold text-dark mb-1">Registo no Jestaun Karta Tama</h4>
                    <p class="text-muted small mb-0">
                        Monitoriza, distribui, despaxa no arkiva karta tama sira husi instituisaun interna no externa.
                    </p>
                </div>
                <div class="col-12 col-md-5 text-md-end">
                    <a href="{{ route('karta_digital.karta_tama.create') }}" class="btn btn-primary px-3 py-2 rounded-3 shadow-sm">
                        <i class="bi bi-plus-circle me-1"></i>Rejistu Karta Tama Foun
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Tabs -->
    <div class="card border-0 shadow-sm rounded-3 bg-white mb-3">
        <div class="card-body p-2 p-md-3">
            <ul class="nav nav-pills gap-1 flex-nowrap overflow-auto" id="kartaTamaTabs">
                <li class="nav-item">
                    <a class="nav-link {{ $statusTab === 'hotu' ? 'active' : '' }} small fw-semibold" href="{{ route('karta_digital.karta_tama.index', ['tab' => 'hotu']) }}">
                        <i class="bi bi-collection me-1"></i>Hotu (All)
                        <span class="badge bg-secondary ms-1">{{ $countHotu }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $statusTab === 'pendente' ? 'active' : '' }} small fw-semibold" href="{{ route('karta_digital.karta_tama.index', ['tab' => 'pendente']) }}">
                        <i class="bi bi-hourglass-split me-1"></i>Pendente Distribuisaun
                        <span class="badge bg-warning text-dark ms-1">{{ $countPendente }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $statusTab === 'distribuido' ? 'active' : '' }} small fw-semibold" href="{{ route('karta_digital.karta_tama.index', ['tab' => 'distribuido']) }}">
                        <i class="bi bi-send-check me-1"></i>Distribuídu
                        <span class="badge bg-info text-dark ms-1">{{ $countDistribuido }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $statusTab === 'dispozisaun' ? 'active' : '' }} small fw-semibold" href="{{ route('karta_digital.karta_tama.index', ['tab' => 'dispozisaun']) }}">
                        <i class="bi bi-pencil-square me-1"></i>Iha Dispozisaun
                        <span class="badge bg-primary ms-1">{{ $countDispozisaun }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $statusTab === 'arquivado' ? 'active' : '' }} small fw-semibold" href="{{ route('karta_digital.karta_tama.index', ['tab' => 'arquivado']) }}">
                        <i class="bi bi-archive me-1"></i>Arquivadu
                        <span class="badge bg-success ms-1">{{ $countArquivado }}</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="card border-0 shadow-sm rounded-3 bg-white mb-3">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('karta_digital.karta_tama.index') }}" class="row g-2 align-items-center">
                <input type="hidden" name="tab" value="{{ $statusTab }}">

                <div class="col-12 col-md-4 col-lg-3">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Buka No. Ref, Asuntu, Remetente..." value="{{ $search }}">
                    </div>
                </div>

                <div class="col-6 col-md-2">
                    <select name="type" class="form-select form-select-sm">
                        <option value="">-- Tipu Hotu --</option>
                        <option value="externa" {{ $type === 'externa' ? 'selected' : '' }}>Externa</option>
                        <option value="interna" {{ $type === 'interna' ? 'selected' : '' }}>Interna (MI)</option>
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
                    <input type="date" name="date_from" class="form-control form-control-sm" value="{{ $dateFrom }}" title="Data Simu Husi">
                </div>

                <div class="col-6 col-md-2">
                    <div class="input-group input-group-sm">
                        <input type="date" name="date_to" class="form-control" value="{{ $dateTo }}" title="Data Simu To'o">
                        <button type="submit" class="btn btn-primary" title="Filtra"><i class="bi bi-funnel-fill"></i></button>
                    </div>
                </div>

                <div class="col-12 col-lg-1 text-end">
                    @if($search || $type || $priority || $dateFrom || $dateTo)
                        <a href="{{ route('karta_digital.karta_tama.index', ['tab' => $statusTab]) }}" class="btn btn-sm btn-outline-secondary w-100" title="Hamoos Filtru">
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
                        <th style="width: 110px;">Data Simu</th>
                        <th style="min-width: 180px;">Remetente (Husi)</th>
                        <th style="min-width: 240px;">Asuntu / Konteúdu</th>
                        <th style="min-width: 160px;">Destinatáriu (Ba)</th>
                        <th style="width: 90px;" class="text-center">Prioridade</th>
                        <th style="width: 110px;" class="text-center">Status</th>
                        <th style="width: 60px;" class="text-center">Anexu</th>
                        <th class="pe-3 text-end" style="width: 110px;">Asaun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($incomingLetters as $item)
                        <tr>
                            <td class="ps-3">
                                <a href="{{ route('karta_digital.karta_tama.show', $item->id) }}" class="fw-bold text-primary text-decoration-none font-monospace">
                                    {{ $item->reference_number }}
                                </a>
                                @if($item->original_reference_number)
                                    <small class="text-muted d-block font-monospace" style="font-size: 0.73rem;" title="No. Ref Orijinál">
                                        Ref: {{ $item->original_reference_number }}
                                    </small>
                                @endif
                                <span class="badge {{ $item->type === 'externa' ? 'bg-info text-dark' : 'bg-secondary' }}" style="font-size: 0.65rem;">
                                    {{ strtoupper($item->type) }}
                                </span>
                            </td>
                            <td>
                                <span class="text-dark fw-semibold">{{ $item->received_date ? \Carbon\Carbon::parse($item->received_date)->format('d/m/Y') : '-' }}</span>
                                @if($item->received_time)
                                    <small class="text-muted d-block">{{ substr($item->received_time, 0, 5) }}</small>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold text-dark text-truncate" style="max-width: 220px;" title="{{ $item->sender_institution_name ?: $item->sender_name }}">
                                    {{ $item->sender_institution_name ?: ($item->senderInstitution->name ?? $item->sender_name ?? 'N/A') }}
                                </div>
                                @if($item->sender_name && $item->sender_institution_name)
                                    <small class="text-muted d-block text-truncate" style="max-width: 220px;">{{ $item->sender_name }}</small>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold text-dark text-truncate" style="max-width: 320px;" title="{{ $item->subject }}">
                                    {{ $item->subject }}
                                </div>
                                <small class="text-muted text-uppercase" style="font-size: 0.72rem;">Kategoria: {{ $item->category }}</small>
                            </td>
                            <td>
                                <div class="text-truncate" style="max-width: 200px;" title="{{ $item->targetDg->naran ?? $item->target_name }}">
                                    @if($item->targetDg)
                                        <span class="badge bg-light text-dark border">{{ $item->targetDg->codigo ?? 'DG' }}</span>
                                        <small class="text-dark fw-semibold">{{ $item->targetDg->naran }}</small>
                                    @elseif($item->targetDn)
                                        <small class="text-dark fw-semibold">{{ $item->targetDn->naran }}</small>
                                    @elseif($item->target_name)
                                        <small class="text-dark fw-semibold">{{ $item->target_name }}</small>
                                    @else
                                        <span class="text-muted fst-italic">Geral / MI</span>
                                    @endif
                                </div>
                            </td>
                            <td class="text-center">
                                @if($item->priority === 'urjente')
                                    <span class="badge bg-danger">Urjente</span>
                                @elseif($item->priority === 'alta')
                                    <span class="badge bg-warning text-dark">Alta</span>
                                @elseif($item->priority === 'normal')
                                    <span class="badge bg-info text-dark">Normal</span>
                                @else
                                    <span class="badge bg-light text-secondary border">Baixa</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($item->status === 'registado')
                                    <span class="badge bg-secondary">Rejistadu</span>
                                @elseif($item->status === 'pendente_distribuisaun')
                                    <span class="badge bg-warning text-dark">Pendente</span>
                                @elseif($item->status === 'distribuido')
                                    <span class="badge bg-info text-dark">Distribuídu</span>
                                @elseif($item->status === 'em_disposicao')
                                    <span class="badge bg-primary">Dispozisaun</span>
                                @elseif($item->status === 'arquivado')
                                    <span class="badge bg-success">Arquivadu</span>
                                @elseif($item->status === 'anulado')
                                    <span class="badge bg-dark">Anuladu</span>
                                @else
                                    <span class="badge bg-secondary">{{ $item->status }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($item->attachments->count() > 0)
                                    <span class="badge bg-light text-primary border" title="{{ $item->attachments->count() }} failu">
                                        <i class="bi bi-paperclip me-1"></i>{{ $item->attachments->count() }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="pe-3 text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('karta_digital.karta_tama.show', $item->id) }}" class="btn btn-outline-primary" title="Haree Detallu">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('karta_digital.karta_tama.edit', $item->id) }}" class="btn btn-outline-secondary" title="Edita">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary"></i>
                                <h6 class="fw-semibold">La iha dadus Karta Tama</h6>
                                <p class="small text-muted mb-0">La hetan karta tama tuir filtru ne'ebé hili.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($incomingLetters->hasPages())
            <div class="card-footer bg-white p-3 border-top d-flex justify-content-between align-items-center">
                <small class="text-muted">Hatudu {{ $incomingLetters->firstItem() }} to'o {{ $incomingLetters->lastItem() }} husi totál {{ $incomingLetters->total() }} karta</small>
                {{ $incomingLetters->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
