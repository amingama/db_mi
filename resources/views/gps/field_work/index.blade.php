@extends('layouts.app')

@section('title', 'Pedidu Servisu Liur')
@section('page_title', 'Pedidu & Autorizasaun Servisu Liur (Field Work)')

@section('content')
<div class="container-fluid px-0">
    <!-- Header -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px;">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <h4 class="fw-bold mb-1 text-dark">
                        <i class="bi bi-briefcase-fill text-primary me-2"></i>Jestaun Pedidu Servisu Liur
                    </h4>
                    <p class="text-muted mb-0 small">
                        Rejistu pedidu misaun ofisiál iha liur, workflow aprovasaun tuir hirárkia orgánika no ligasaun ba monitorizasaun GPS.
                    </p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('gps.field_work.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-1"></i> Submete Pedidu Foun
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
        <div class="card-body p-3">
            <form action="{{ route('gps.field_work.index') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold text-muted mb-1">Buka Naran / Destinu / Objetivu</label>
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Buka..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-1">Status Pedidu</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">-- Status Hotu --</option>
                        <option value="PENDENTE" {{ request('status') == 'PENDENTE' ? 'selected' : '' }}>PENDENTE</option>
                        <option value="APROVADU" {{ request('status') == 'APROVADU' ? 'selected' : '' }}>APROVADU</option>
                        <option value="EM ANDAMENTO" {{ request('status') == 'EM ANDAMENTO' ? 'selected' : '' }}>EM ANDAMENTO</option>
                        <option value="KOMPLETU" {{ request('status') == 'KOMPLETU' ? 'selected' : '' }}>KOMPLETU</option>
                        <option value="REJEITADU" {{ request('status') == 'REJEITADU' ? 'selected' : '' }}>REJEITADU</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-sm btn-primary flex-grow-1">
                        <i class="bi bi-funnel me-1"></i> Filtra
                    </button>
                    <a href="{{ route('gps.field_work.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Requests Table -->
    <div class="card border-0 shadow-sm" style="border-radius: 14px;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.88rem;">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3" style="width: 50px;">No.</th>
                            <th>Data Servisu</th>
                            <th>Funsionáriu</th>
                            <th>Unidade Orgánika</th>
                            <th>Destinu</th>
                            <th>Oras Sai & Fila</th>
                            <th>Superior Hirárkiku</th>
                            <th>Status</th>
                            <th class="text-end pe-3">Asaun</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $idx => $req)
                            <tr>
                                <td class="ps-3 text-muted fw-bold">{{ $requests->firstItem() + $idx }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $req->data_servisu ? \Carbon\Carbon::parse($req->data_servisu)->format('d/m/Y') : '-' }}</div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $req->naran_kompletu }}</div>
                                    <small class="text-muted">{{ $req->kargo }} (ID: {{ $req->numero_id }})</small>
                                </td>
                                <td>
                                    <div class="small fw-semibold">{{ $req->diresaun_geral ?? '-' }}</div>
                                    <small class="text-muted">{{ $req->departamento ?? $req->diresaun_nacional ?? '-' }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-primary">{{ $req->destinu }}</span>
                                    <div class="small text-muted text-truncate mt-1" style="max-width: 180px;">
                                        {{ $req->objetivu_servisu }}
                                    </div>
                                </td>
                                <td>
                                    <div class="small">
                                        <i class="bi bi-box-arrow-right text-warning"></i> {{ $req->oras_sai_estimadu }}
                                        -
                                        <i class="bi bi-box-arrow-in-left text-success"></i> {{ $req->oras_fila_estimadu }}
                                    </div>
                                    @if($req->oras_sai_real)
                                        <div class="text-muted" style="font-size: 0.72rem;">
                                            Real: {{ \Carbon\Carbon::parse($req->oras_sai_real)->format('H:i') }}
                                            {{ $req->oras_fila_real ? ' - ' . \Carbon\Carbon::parse($req->oras_fila_real)->format('H:i') : '' }}
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="small fw-bold">{{ $req->superior_kargo }}</div>
                                    <small class="text-muted">{{ $req->superior_naran ?: '-' }}</small>
                                </td>
                                <td>
                                    <span class="badge {{ $req->status_badge_class }}">
                                        {{ $req->status }}
                                    </span>
                                </td>
                                <td class="text-end pe-3">
                                    <div class="d-flex justify-content-end gap-1">
                                        <!-- View Modal Trigger -->
                                        <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#viewModal{{ $req->id }}" title="Detallu">
                                            <i class="bi bi-eye"></i>
                                        </button>

                                        <!-- Approval Buttons (Hierarchical) -->
                                        @if($req->canBeApprovedBy(auth()->user()) && $req->status == 'PENDENTE')
                                            <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#aprovaModal{{ $req->id }}" title="Aprova Pedidu">
                                                <i class="bi bi-check-lg"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#rejeitaModal{{ $req->id }}" title="Rejeita Pedidu">
                                                <i class="bi bi-x-lg"></i>
                                            </button>
                                        @endif
                                    </div>

                                    <!-- VIEW DETAILS MODAL -->
                                    <div class="modal fade text-start" id="viewModal{{ $req->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content border-0 shadow">
                                                <div class="modal-header bg-light">
                                                    <h6 class="modal-title fw-bold">Detallu Pedidu Servisu Liur</h6>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <span class="badge {{ $req->status_badge_class }} mb-1">{{ $req->status }}</span>
                                                        <h5 class="fw-bold text-dark mb-0">{{ $req->naran_kompletu }}</h5>
                                                        <small class="text-muted">{{ $req->kargo }} | {{ $req->diresaun_geral }}</small>
                                                    </div>
                                                    <hr>
                                                    <div class="row g-2 mb-2 small">
                                                        <div class="col-6"><strong>Data:</strong> {{ \Carbon\Carbon::parse($req->data_servisu)->format('d/m/Y') }}</div>
                                                        <div class="col-6"><strong>Horáriu Estimadu:</strong> {{ $req->oras_sai_estimadu }} - {{ $req->oras_fila_estimadu }}</div>
                                                        <div class="col-12"><strong>Destinu:</strong> {{ $req->destinu }}</div>
                                                        <div class="col-12"><strong>Objetivu:</strong> {{ $req->objetivu_servisu }}</div>
                                                    </div>
                                                    <div class="p-2 bg-light rounded border mb-2 small">
                                                        <strong>Deskrisaun Atividade:</strong><br>
                                                        {{ $req->deskrisaun_atividade }}
                                                    </div>
                                                    @if($req->nota_aprovador)
                                                        <div class="p-2 bg-warning bg-opacity-10 border border-warning rounded small">
                                                            <strong>Komentáriu Superior:</strong><br>
                                                            {{ $req->nota_aprovador }}
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Taka</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- APPROVE MODAL -->
                                    @if($req->canBeApprovedBy(auth()->user()) && $req->status == 'PENDENTE')
                                    <div class="modal fade text-start" id="aprovaModal{{ $req->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <form action="{{ route('gps.field_work.aprova', $req->id) }}" method="POST" class="modal-content border-0 shadow">
                                                @csrf
                                                <div class="modal-header bg-success text-white">
                                                    <h6 class="modal-title fw-bold"><i class="bi bi-check-circle me-1"></i> Aprova Pedidu Servisu Liur</h6>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p class="small text-muted mb-2">
                                                        Ita boot atu aprova pedidu servisu liur ba <strong>{{ $req->naran_kompletu }}</strong> ba destinu <strong>{{ $req->destinu }}</strong>.
                                                    </p>
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-bold">Observasaun / Nota Aprovasaun (Opsiun)</label>
                                                        <textarea name="nota" class="form-control form-control-sm" rows="2" placeholder="Ex: Autorizadu tuir programa servisu..."></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                                                    <button type="submit" class="btn btn-success btn-sm fw-bold">Konfirma Aprova</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>

                                    <!-- REJECT MODAL -->
                                    <div class="modal fade text-start" id="rejeitaModal{{ $req->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <form action="{{ route('gps.field_work.rejeita', $req->id) }}" method="POST" class="modal-content border-0 shadow">
                                                @csrf
                                                <div class="modal-header bg-danger text-white">
                                                    <h6 class="modal-title fw-bold"><i class="bi bi-x-circle me-1"></i> Rejeita Pedidu Servisu Liur</h6>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p class="small text-muted mb-2">
                                                        Ita boot atu rejeita pedidu servisu liur ba <strong>{{ $req->naran_kompletu }}</strong>.
                                                    </p>
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-bold">Razaun Rejeisaun <span class="text-danger">*</span></label>
                                                        <textarea name="nota" class="form-control form-control-sm" rows="2" placeholder="Razaun tansá pedidu rejeita..." required></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                                                    <button type="submit" class="btn btn-danger btn-sm fw-bold">Konfirma Rejeita</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="bi bi-briefcase fs-1 mb-2 d-block text-secondary"></i>
                                    La iha pedidu servisu liur ne'ebé hetan tuir filtru.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($requests->hasPages())
        <div class="card-footer bg-white py-3 border-top">
            <div class="d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    Hatudu {{ $requests->firstItem() }} to'o {{ $requests->lastItem() }} husi {{ $requests->total() }} pedidu
                </small>
                {{ $requests->links() }}
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
