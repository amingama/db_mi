@extends('layouts.app')

@section('title', 'Dispozisaun Karta - Despaxu List')
@section('page_title', 'Dispozisaun & Despaxu Karta')

@section('content')
<div class="container-fluid px-0">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Header Card -->
    <div class="card border-0 shadow-sm rounded-3 bg-white mb-3">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge bg-warning bg-opacity-25 text-dark px-2 py-1 fs-6 border border-warning">
                    <i class="bi bi-card-text me-1 text-primary"></i>DISPOZISAUN & DESPAXU
                </span>
                <span class="badge bg-light text-secondary border">Ministério do Interior</span>
            </div>
            <h4 class="fw-bold text-dark mb-1">Jestaun no Seguimentu Despaxu Superior</h4>
            <p class="text-muted small mb-0">Monitoriza orientasaun, prazu remata no progresu implementasaun husi despaxu sira.</p>
        </div>
    </div>

    <!-- Filter Toolbar -->
    <div class="card border-0 shadow-sm rounded-3 bg-white mb-3">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('karta_digital.dispozisaun.index') }}" class="row g-2 align-items-center">
                <div class="col-12 col-md-5">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Buka instruksaun, autor, destinátariu..." value="{{ $search }}">
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">-- Status Progresu Hotu --</option>
                        <option value="pendente" {{ $status === 'pendente' ? 'selected' : '' }}>Pendente</option>
                        <option value="em_progresso" {{ $status === 'em_progresso' ? 'selected' : '' }}>Em Progresu</option>
                        <option value="concluido" {{ $status === 'concluido' ? 'selected' : '' }}>Konkluidu</option>
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <button type="submit" class="btn btn-sm btn-primary w-100"><i class="bi bi-funnel-fill me-1"></i>Filtra</button>
                </div>

                <div class="col-12 col-md-2 text-end">
                    @if($search || $status)
                        <a href="{{ route('karta_digital.dispozisaun.index') }}" class="btn btn-sm btn-outline-secondary">Hamoos</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="card border-0 shadow-sm rounded-3 bg-white mb-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 0.88rem;">
                <thead class="table-light text-secondary text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">
                    <tr>
                        <th class="ps-3">Karta Referénsia</th>
                        <th>Autor Despaxu</th>
                        <th>Destinatáriu Orientasaun</th>
                        <th style="min-width: 250px;">Instruksaun Despaxu</th>
                        <th>Data & Prazu</th>
                        <th class="text-center">Progresu</th>
                        <th class="pe-3 text-end">Asaun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dispositions as $disp)
                        <tr>
                            <td class="ps-3">
                                @if($disp->incoming)
                                    <a href="{{ route('karta_digital.karta_tama.show', $disp->incoming->id) }}" class="fw-bold text-primary font-monospace text-decoration-none">
                                        {{ $disp->incoming->reference_number }}
                                    </a>
                                    <small class="text-muted d-block text-truncate" style="max-width: 200px;">{{ $disp->incoming->subject }}</small>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $disp->author_name }}</div>
                                <small class="text-muted">{{ $disp->authorUser->email ?? '' }}</small>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $disp->to_recipient_label }}</div>
                            </td>
                            <td>
                                <div class="p-2 rounded bg-light border small text-dark" style="max-width: 320px;">
                                    "{{ $disp->instructions }}"
                                </div>
                                @if($disp->response_notes)
                                    <small class="text-success d-block mt-1">
                                        <i class="bi bi-reply-fill me-1"></i>Resposta: {{ $disp->response_notes }}
                                    </small>
                                @endif
                            </td>
                            <td>
                                <div class="small">
                                    <span class="text-muted">Data:</span> {{ $disp->disposition_date ? \Carbon\Carbon::parse($disp->disposition_date)->format('d/m/Y') : '-' }}
                                    @if($disp->deadline_date)
                                        <div class="text-danger fw-bold mt-1">
                                            <i class="bi bi-clock-history me-1"></i>Prazo: {{ \Carbon\Carbon::parse($disp->deadline_date)->format('d/m/Y') }}
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="text-center">
                                @if($disp->progress_status === 'concluido')
                                    <span class="badge bg-success">Konkluidu</span>
                                @elseif($disp->progress_status === 'em_progresso')
                                    <span class="badge bg-info text-dark">Em Progresu</span>
                                @else
                                    <span class="badge bg-warning text-dark">Pendente</span>
                                @endif
                            </td>
                            <td class="pe-3 text-end">
                                <button type="button" class="btn btn-xs btn-outline-primary" data-bs-toggle="modal" data-bs-target="#progressModal_{{ $disp->id }}">
                                    <i class="bi bi-pencil me-1"></i>Atualiza
                                </button>
                            </td>
                        </tr>

                        <!-- Modal Update Progress -->
                        <div class="modal fade" id="progressModal_{{ $disp->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="{{ route('karta_digital.dispozisaun.progress', $disp->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-header bg-warning text-dark">
                                            <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Atualiza Progresu Despaxu</h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body p-3">
                                            <div class="alert alert-light border small mb-3">
                                                <strong>Instruksaun:</strong> {{ $disp->instructions }}
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label small fw-bold">Status Progresu</label>
                                                <select name="progress_status" class="form-select form-select-sm" required>
                                                    <option value="pendente" {{ $disp->progress_status === 'pendente' ? 'selected' : '' }}>Pendente</option>
                                                    <option value="em_progresso" {{ $disp->progress_status === 'em_progresso' ? 'selected' : '' }}>Em Progresu (Ongoing)</option>
                                                    <option value="concluido" {{ $disp->progress_status === 'concluido' ? 'selected' : '' }}>Konkluidu (Completed)</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label small fw-bold">Nota Resposta / Rezultadu Implementasaun</label>
                                                <textarea name="response_notes" class="form-control form-control-sm" rows="3" placeholder="Hakerek progresu servisu ka resposta ba despaxu...">{{ $disp->response_notes }}</textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer bg-light p-2 px-3">
                                            <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Kansela</button>
                                            <button type="submit" class="btn btn-sm btn-primary">Rai Progresu</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-card-text fs-1 d-block mb-2 text-secondary"></i>
                                <h6 class="fw-semibold">La iha dadus despaxu</h6>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($dispositions->hasPages())
            <div class="card-footer bg-white p-3 border-top">
                {{ $dispositions->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
