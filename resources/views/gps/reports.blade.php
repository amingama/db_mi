@extends('layouts.app')

@section('title', 'Relatóriu GPS & Servisu Liur')
@section('page_title', 'Relatóriu GPS & Servisu Liur')

@section('content')
<div class="container-fluid px-0">
    <!-- Header -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px;">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <h4 class="fw-bold mb-1 text-dark">
                        <i class="bi bi-file-earmark-bar-graph text-primary me-2"></i>Relatóriu GPS & Servisu Liur
                    </h4>
                    <p class="text-muted mb-0 small">
                        Analiza no filtra relatóriu movimentu, quilómetru total no misaun servisu ofisiál funsionáriu sira.
                    </p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('gps.exportPdf', request()->query()) }}" target="_blank" class="btn btn-outline-danger">
                        <i class="bi bi-file-earmark-pdf me-1"></i> Imprime / PDF
                    </a>
                    <a href="{{ route('gps.live') }}" class="btn btn-primary">
                        <i class="bi bi-broadcast me-1"></i> Live GPS
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary KPI Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm" style="border-radius: 12px; border-left: 4px solid #0b3c68 !important;">
                <div class="card-body p-3">
                    <span class="text-muted small text-uppercase fw-semibold">Totál Sesaun Filtra</span>
                    <h3 class="fw-bold text-dark mb-0 mt-1">{{ number_format($totalSessions) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm" style="border-radius: 12px; border-left: 4px solid #198754 !important;">
                <div class="card-body p-3">
                    <span class="text-muted small text-uppercase fw-semibold">Totál Distánsia (Km)</span>
                    <h3 class="fw-bold text-success mb-0 mt-1">{{ number_format($totalDistance, 2) }} km</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm" style="border-radius: 12px; border-left: 4px solid #0d6efd !important;">
                <div class="card-body p-3">
                    <span class="text-muted small text-uppercase fw-semibold">Misaun Servisu Liur</span>
                    <h3 class="fw-bold text-primary mb-0 mt-1">{{ number_format($fieldWorkCount) }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
        <div class="card-body p-3">
            <form action="{{ route('gps.reports') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-1">Buka Funsionáriu / ID</label>
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Naran ka ID..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-muted mb-1">Data Hahú</label>
                    <input type="date" name="data_inicio" class="form-control form-control-sm" value="{{ request('data_inicio') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-muted mb-1">Data Remata</label>
                    <input type="date" name="data_fim" class="form-control form-control-sm" value="{{ request('data_fim') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-muted mb-1">Status Sesaun</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">-- Status Hotu --</option>
                        <option value="IN OFFICE" {{ request('status') == 'IN OFFICE' ? 'selected' : '' }}>IN OFFICE</option>
                        <option value="OUTSIDE OFFICE" {{ request('status') == 'OUTSIDE OFFICE' ? 'selected' : '' }}>OUTSIDE OFFICE</option>
                        <option value="ON OFFICIAL DUTY" {{ request('status') == 'ON OFFICIAL DUTY' ? 'selected' : '' }}>ON OFFICIAL DUTY</option>
                        <option value="RETURNED TO OFFICE" {{ request('status') == 'RETURNED TO OFFICE' ? 'selected' : '' }}>RETURNED TO OFFICE</option>
                        <option value="COMPLETED" {{ request('status') == 'COMPLETED' ? 'selected' : '' }}>COMPLETED</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-sm btn-primary flex-grow-1">
                        <i class="bi bi-funnel me-1"></i> Filtra
                    </button>
                    <a href="{{ route('gps.reports') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Report Table -->
    <div class="card border-0 shadow-sm" style="border-radius: 14px;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.88rem;">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3" style="width: 50px;">No.</th>
                            <th>Data</th>
                            <th>Funsionáriu</th>
                            <th>Unidade Orgánika</th>
                            <th>Hahú</th>
                            <th>Remata</th>
                            <th>Durasaun</th>
                            <th>Distánsia</th>
                            <th>Status</th>
                            <th>Misaun / Destinu</th>
                            <th class="text-end pe-3">Asaun</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sessions as $idx => $session)
                            @php
                                $func = $session->funcionario;
                                $mins = $session->start_time && $session->end_time ? $session->start_time->diffInMinutes($session->end_time) : ($session->start_time ? $session->start_time->diffInMinutes(now()) : 0);
                                $hrs = floor($mins / 60);
                                $remainingMins = $mins % 60;
                                $dur = ($hrs > 0 ? "{$hrs}o " : "") . "{$remainingMins}m";
                            @endphp
                            <tr>
                                <td class="ps-3 text-muted fw-bold">{{ $sessions->firstItem() + $idx }}</td>
                                <td>{{ $session->start_time ? $session->start_time->format('d/m/Y') : '-' }}</td>
                                <td>
                                    <strong>{{ $func->naran_kompletu ?? 'N/A' }}</strong>
                                    <div class="small text-muted">{{ $func->kargo_actual ?: ($func->cargo ?? 'Staff') }}</div>
                                </td>
                                <td>
                                    <div class="small">{{ $func->diresaun_geral ?? '-' }}</div>
                                </td>
                                <td>{{ $session->start_time ? $session->start_time->format('H:i') : '-' }}</td>
                                <td>{{ $session->end_time ? $session->end_time->format('H:i') : ($session->is_active ? 'Ativu' : '-') }}</td>
                                <td><span class="badge bg-light text-dark border">{{ $dur }}</span></td>
                                <td><strong>{{ number_format($session->total_distance_km, 2) }} km</strong></td>
                                <td><span class="badge {{ $session->status_badge_class }}">{{ $session->status }}</span></td>
                                <td>
                                    @if($session->fieldWorkRequest)
                                        <span class="badge bg-primary">{{ $session->fieldWorkRequest->destinu }}</span>
                                    @else
                                        <span class="text-muted small">Eskritóriu</span>
                                    @endif
                                </td>
                                <td class="text-end pe-3">
                                    <a href="{{ route('gps.route.detail', $session->id) }}" class="btn btn-sm btn-outline-primary py-0 px-2" title="Haree Rota">
                                        <i class="bi bi-signpost-2"></i> Rota
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center py-5 text-muted">
                                    La iha dadus relatóriu sesaun GPS tuir kritériu ne'ebé hili.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($sessions->hasPages())
        <div class="card-footer bg-white py-3 border-top">
            <div class="d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    Hatudu {{ $sessions->firstItem() }} to'o {{ $sessions->lastItem() }} husi {{ $sessions->total() }} sesaun
                </small>
                {{ $sessions->links() }}
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
