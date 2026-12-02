@extends('layouts.app')

@section('title', 'Lista Relatóriu Atividade Diária')
@section('page_title', 'Lista Relatóriu Atividade Diária')

@section('content')
<div class="container-fluid px-0">

    <!-- Top Action & Navigation Card -->
    <div class="card border-0 shadow-sm rounded-3 mb-4 bg-white">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-primary bg-opacity-10 p-3 text-primary me-3">
                        <i class="bi bi-file-earmark-text-fill fs-3"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1 text-dark">Report Atividade Diária</h5>
                        <p class="text-muted small mb-0">
                            Monitorizasaun, jestaun no relatóriu atividade diária funsionáriu tuir estrutura orgánika.
                        </p>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('relatorio_atividade.dashboard') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-speedometer2 me-1"></i>Dashboard
                    </a>
                    <a href="{{ route('relatorio_atividade.exportPdf', request()->all()) }}" target="_blank" class="btn btn-outline-danger">
                        <i class="bi bi-printer-fill me-1"></i>Imprime / PDF
                    </a>
                    <a href="{{ route('relatorio_atividade.create') }}" class="btn btn-primary shadow-sm">
                        <i class="bi bi-plus-circle me-1"></i>Input Relatóriu
                    </a>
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

    <!-- Filter Card -->
    <div class="card border-0 shadow-sm rounded-3 mb-4 bg-white">
        <div class="card-header bg-white py-3 border-bottom">
            <h6 class="fw-bold mb-0 text-dark">
                <i class="bi bi-funnel-fill text-primary me-2"></i>Filtru & Peskiza Relatóriu
            </h6>
        </div>
        <div class="card-body p-3">
            <form action="{{ route('relatorio_atividade.index') }}" method="GET" class="row g-2">
                <div class="col-12 col-md-3">
                    <label class="form-label small fw-bold">Peskiza Palavra-xave</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Naran, ID, atividade..." value="{{ request('search') }}">
                    </div>
                </div>

                <div class="col-6 col-md-2">
                    <label class="form-label small fw-bold">Data Hahú</label>
                    <input type="date" name="data_inicio" class="form-control form-control-sm" value="{{ request('data_inicio') }}">
                </div>

                <div class="col-6 col-md-2">
                    <label class="form-label small fw-bold">Data Remata</label>
                    <input type="date" name="data_fim" class="form-control form-control-sm" value="{{ request('data_fim') }}">
                </div>

                <div class="col-6 col-md-2">
                    <label class="form-label small fw-bold">Status Aprovasaun</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">-- Status Hotu --</option>
                        <option value="Pendente" {{ request('status') === 'Pendente' ? 'selected' : '' }}>Pendente</option>
                        <option value="Aprova" {{ request('status') === 'Aprova' ? 'selected' : '' }}>Aprova</option>
                        <option value="Rejeita" {{ request('status') === 'Rejeita' ? 'selected' : '' }}>Rejeita</option>
                        <option value="Revisão" {{ request('status') === 'Revisão' ? 'selected' : '' }}>Revisão</option>
                    </select>
                </div>

                <div class="col-6 col-md-3">
                    <label class="form-label small fw-bold">Diresaun Jerál</label>
                    <select name="diresaun_geral" class="form-select form-select-sm">
                        <option value="">-- Diresaun Jerál Hotu --</option>
                        @foreach($diresoensGerais as $dg)
                            <option value="{{ $dg->naran }}" {{ request('diresaun_geral') === $dg->naran ? 'selected' : '' }}>{{ $dg->codigo ?? Str::limit($dg->naran, 25) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 d-flex justify-content-end gap-2 pt-2 border-top">
                    @if(request()->hasAny(['search', 'data_inicio', 'data_fim', 'status', 'diresaun_geral', 'diresaun_nacional', 'departamento']))
                        <a href="{{ route('relatorio_atividade.index') }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-x-circle me-1"></i>Hamoos Filtru
                        </a>
                    @endif
                    <button type="submit" class="btn btn-sm btn-primary px-3">
                        <i class="bi bi-funnel me-1"></i>Aplika Filtru
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
            <h6 class="fw-bold mb-0 text-dark">
                <i class="bi bi-table text-primary me-2"></i>Dadus Relatóriu Atividade Diária
            </h6>
            <span class="badge bg-light text-dark border">
                Totál: {{ $reports->total() }} Dadus
            </span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-uppercase text-muted">
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Data & Oras</th>
                        <th>Funsionáriu</th>
                        <th>Unidade Orgánika</th>
                        <th>Atividade & Rezultadu</th>
                        <th class="text-center" style="width: 110px;">Status</th>
                        <th>Superior / Aprovador</th>
                        <th class="text-end" style="width: 140px;">Asaun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reports as $index => $rep)
                    <tr>
                        <td class="text-muted small">{{ $reports->firstItem() + $index }}</td>
                        <td>
                            <div class="fw-bold text-dark">
                                <i class="bi bi-calendar3 text-primary me-1"></i>{{ $rep->data_atividade->format('d/m/Y') }}
                            </div>
                            <small class="text-muted">
                                <i class="bi bi-clock me-1"></i>{{ $rep->hora_entrada }} - {{ $rep->hora_sai }}
                            </small>
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $rep->naran_kompletu }}</div>
                            <small class="text-muted">
                                <span class="badge bg-secondary bg-opacity-10 text-secondary border font-monospace">{{ $rep->numero_id ?? '-' }}</span>
                                {{ $rep->kargo }}
                            </small>
                        </td>
                        <td>
                            <small class="text-dark d-block">
                                <i class="bi bi-buildings text-muted me-1"></i>{{ Str::limit($rep->diresaun_geral, 25) }}
                            </small>
                            @if($rep->departamento)
                                <small class="text-muted d-block" style="font-size: 0.72rem;">
                                    <i class="bi bi-diagram-2 me-1"></i>{{ Str::limit($rep->departamento, 25) }}
                                </small>
                            @endif
                            @if($rep->seccao)
                                <small class="text-info d-block" style="font-size: 0.72rem;">
                                    <i class="bi bi-folder2 me-1"></i>{{ Str::limit($rep->seccao, 25) }}
                                </small>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold text-dark text-truncate" style="max-width: 260px;" title="{{ $rep->deskrisaun_atividade }}">
                                {{ Str::limit($rep->deskrisaun_atividade, 60) }}
                            </div>
                            <small class="text-success text-truncate d-block" style="max-width: 260px;" title="{{ $rep->rezultadu_progresu }}">
                                <i class="bi bi-check2 me-1"></i>{{ Str::limit($rep->rezultadu_progresu, 55) }}
                            </small>
                            @if($rep->anexo)
                                <a href="{{ asset('storage/' . $rep->anexo) }}" target="_blank" class="badge bg-light text-primary border text-decoration-none mt-1">
                                    <i class="bi bi-paperclip me-1"></i>Anexo
                                </a>
                            @endif
                        </td>
                        <td class="text-center">
                            {!! $rep->getStatusBadgeHtml() !!}
                        </td>
                        <td>
                            @if($rep->status === 'Aprova' && $rep->aprovadoPor)
                                <div class="small fw-semibold text-success">
                                    <i class="bi bi-person-check-fill me-1"></i>{{ $rep->aprovadoPor->name }}
                                </div>
                                <small class="text-muted" style="font-size: 0.7rem;">
                                    {{ $rep->aprovado_em ? $rep->aprovado_em->format('d/m/Y H:i') : '' }}
                                </small>
                            @elseif($rep->superior_kargo)
                                <div class="small fw-semibold text-dark">
                                    {{ $rep->superior_kargo }}
                                </div>
                                <small class="text-muted" style="font-size: 0.7rem;">
                                    {{ $rep->superior_naran ?? 'Hein aprovasaun' }}
                                </small>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <!-- Detallu -->
                                <a href="{{ route('relatorio_atividade.show', $rep->id) }}" class="btn btn-light border text-primary" title="Haree Detallu">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <!-- Print single -->
                                <a href="{{ route('relatorio_atividade.print', $rep->id) }}" target="_blank" class="btn btn-light border text-secondary" title="Imprime / PDF">
                                    <i class="bi bi-printer"></i>
                                </a>

                                <!-- Quick Approve (if authorized) -->
                                @if($rep->canBeApprovedBy(auth()->user()) && $rep->status === 'Pendente')
                                    <button type="button" class="btn btn-light border text-success" title="Aprova / Rejeita"
                                            data-bs-toggle="modal" data-bs-target="#modalAprova{{ $rep->id }}">
                                        <i class="bi bi-check-circle"></i>
                                    </button>
                                @endif

                                <!-- Edit (if owner and editable) -->
                                @if($rep->canBeEditedBy(auth()->user()))
                                    <a href="{{ route('relatorio_atividade.edit', $rep->id) }}" class="btn btn-light border text-warning" title="Edita">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                @endif

                                <!-- Delete (if allowed) -->
                                @if($rep->canBeEditedBy(auth()->user()) || auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
                                    <form action="{{ route('relatorio_atividade.destroy', $rep->id) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Ita boot hakarak hamoos relatóriu ne\'e?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-light border text-danger" title="Hamoos">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>

                            <!-- Modal Aprova / Rejeita / Revisão for this row -->
                            @if($rep->canBeApprovedBy(auth()->user()))
                            <div class="modal fade text-start" id="modalAprova{{ $rep->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 shadow">
                                        <div class="modal-header bg-primary text-white">
                                            <h6 class="modal-title fw-bold">
                                                <i class="bi bi-check-circle-fill me-2"></i>Avaliasaun Relatóriu: {{ $rep->naran_kompletu }}
                                            </h6>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body p-3">
                                            <div class="mb-3 p-2 rounded bg-light border small">
                                                <div><strong>Data:</strong> {{ $rep->data_atividade->format('d/m/Y') }} ({{ $rep->hora_entrada }} - {{ $rep->hora_sai }})</div>
                                                <div><strong>Atividade:</strong> {{ Str::limit($rep->deskrisaun_atividade, 150) }}</div>
                                                <div><strong>Rezultadu:</strong> {{ Str::limit($rep->rezultadu_progresu, 120) }}</div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label small fw-bold">Komentáriu / Nota Superior (Opcional ba Aprova, Obrigatóriu ba Revisão/Rejeita)</label>
                                                <textarea id="komentariu_{{ $rep->id }}" class="form-control" rows="3" placeholder="Hakerek komentáriu, feedback ka orientasaun ba funsionáriu..."></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer bg-light d-flex justify-content-between">
                                            <!-- Form Rejeita -->
                                            <form action="{{ route('relatorio_atividade.rejeita', $rep->id) }}" method="POST"
                                                  onsubmit="this.komentariu.value = document.getElementById('komentariu_{{ $rep->id }}').value; return confirm('Ita boot hakarak REJEITA relatóriu ne\'e?');">
                                                @csrf
                                                <input type="hidden" name="komentariu">
                                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                                    <i class="bi bi-x-circle me-1"></i>Rejeita
                                                </button>
                                            </form>

                                            <div class="d-flex gap-2">
                                                <!-- Form Revisão -->
                                                <form action="{{ route('relatorio_atividade.revisao', $rep->id) }}" method="POST"
                                                      onsubmit="const c = document.getElementById('komentariu_{{ $rep->id }}').value; if(!c){ alert('Favor hakerek komentáriu/razaun ba revisaun!'); return false; } this.komentariu.value = c;">
                                                    @csrf
                                                    <input type="hidden" name="komentariu">
                                                    <button type="submit" class="btn btn-warning btn-sm">
                                                        <i class="bi bi-arrow-repeat me-1"></i>Husu Revisão
                                                    </button>
                                                </form>

                                                <!-- Form Aprova -->
                                                <form action="{{ route('relatorio_atividade.aprova', $rep->id) }}" method="POST"
                                                      onsubmit="this.komentariu.value = document.getElementById('komentariu_{{ $rep->id }}').value;">
                                                    @csrf
                                                    <input type="hidden" name="komentariu">
                                                    <button type="submit" class="btn btn-success btn-sm">
                                                        <i class="bi bi-check-circle-fill me-1"></i>Aprova
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary"></i>
                            Seidauk iha dadus relatóriu atividade diária ne'ebé submete.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($reports->hasPages())
        <div class="card-footer bg-white py-3 border-top">
            {{ $reports->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</div>
@endsection
