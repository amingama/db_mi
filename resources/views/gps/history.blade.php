@extends('layouts.app')

@section('title', 'Istóriku Viajen & Sesaun GPS')
@section('page_title', 'Istóriku Viajen & Sesaun GPS')

@section('content')
<div class="container-fluid px-0">
    <!-- Header -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px;">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <h4 class="fw-bold mb-1 text-dark">
                        <i class="bi bi-clock-history text-info me-2"></i>Istóriku Viajen & Sesaun GPS
                    </h4>
                    <p class="text-muted mb-0 small">
                        Rejistu kompletu sesaun tracking, distánsia ne'ebé funsionáriu la'o, no rota pontu GPS sira.
                    </p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('gps.live') }}" class="btn btn-outline-danger">
                        <i class="bi bi-broadcast me-1"></i> Live GPS
                    </a>
                    <a href="{{ route('gps.reports') }}" class="btn btn-outline-primary">
                        <i class="bi bi-file-earmark-bar-graph me-1"></i> Relatóriu GPS
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters Card -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
        <div class="card-body p-3">
            <form action="{{ route('gps.history') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-1">Buka Funsionáriu / ID</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Naran ka ID..." value="{{ request('search') }}">
                    </div>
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
                    <label class="form-label small fw-semibold text-muted mb-1">Status</label>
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
                    <a href="{{ route('gps.history') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Sessions Table -->
    <div class="card border-0 shadow-sm" style="border-radius: 14px;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.88rem;">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3" style="width: 50px;">No.</th>
                            <th>Data & Oras</th>
                            <th>Funsionáriu</th>
                            <th>Unidade Orgánika</th>
                            <th>Destinu / Servisu Liur</th>
                            <th>Durasaun</th>
                            <th>Distánsia Totál</th>
                            <th>Status Ikus</th>
                            <th>Pontu GPS</th>
                            <th class="text-end pe-3">Asaun</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sessions as $idx => $session)
                            @php
                                $func = $session->funcionario;
                                $duration = '-';
                                if ($session->start_time && $session->end_time) {
                                    $mins = $session->start_time->diffInMinutes($session->end_time);
                                    $hrs = floor($mins / 60);
                                    $remainingMins = $mins % 60;
                                    $duration = ($hrs > 0 ? "{$hrs}o " : "") . "{$remainingMins}m";
                                } elseif ($session->start_time) {
                                    $mins = $session->start_time->diffInMinutes(now());
                                    $hrs = floor($mins / 60);
                                    $remainingMins = $mins % 60;
                                    $duration = ($hrs > 0 ? "{$hrs}o " : "") . "{$remainingMins}m (la'o hela)";
                                }
                            @endphp
                            <tr>
                                <td class="ps-3 text-muted fw-bold">{{ $sessions->firstItem() + $idx }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $session->start_time ? $session->start_time->format('d/m/Y') : '-' }}</div>
                                    <small class="text-muted">
                                        {{ $session->start_time ? $session->start_time->format('H:i') : '-' }}
                                        -
                                        {{ $session->end_time ? $session->end_time->format('H:i') : ($session->is_active ? 'Ativu' : '-') }}
                                    </small>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $func->naran_kompletu ?? 'N/A' }}</div>
                                    <small class="text-muted">{{ $func->kargo_actual ?: ($func->cargo ?? 'Staff') }} (ID: {{ $func->numero_id ?? '-' }})</small>
                                </td>
                                <td>
                                    <div class="small fw-semibold">{{ $func->diresaun_geral ?? '-' }}</div>
                                    <small class="text-muted">{{ $func->departamento ?? $func->diresaun_nacional ?? '-' }}</small>
                                </td>
                                <td>
                                    @if($session->fieldWorkRequest)
                                        <span class="badge bg-primary text-white">
                                            <i class="bi bi-briefcase-fill me-1"></i>{{ $session->fieldWorkRequest->destinu }}
                                        </span>
                                        <div class="small text-muted text-truncate" style="max-width: 150px;">
                                            {{ $session->fieldWorkRequest->objetivu_servisu }}
                                        </div>
                                    @else
                                        <span class="badge bg-light text-secondary border">Eskritóriu Prinsipál</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        <i class="bi bi-stopwatch me-1 text-primary"></i>{{ $duration }}
                                    </span>
                                </td>
                                <td>
                                    <span class="fw-bold text-dark">{{ number_format($session->total_distance_km, 2) }} km</span>
                                </td>
                                <td>
                                    <span class="badge {{ $session->status_badge_class }}">
                                        {{ $session->status }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-secondary rounded-pill">
                                        {{ $session->location_logs_count ?? $session->locationLogs->count() }} pontu
                                    </span>
                                </td>
                                <td class="text-end pe-3">
                                    <a href="{{ route('gps.route.detail', $session->id) }}" class="btn btn-sm btn-outline-primary" title="Haree Detallu Rota">
                                        <i class="bi bi-map me-1"></i> Haree Rota
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-5 text-muted">
                                    <i class="bi bi-clock-history fs-1 mb-2 d-block text-secondary"></i>
                                    La iha sesaun GPS ka istóriku viajen ne'ebé hetan tuir filtru.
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
                    Hatudu {{ $sessions->firstItem() }} to'o {{ $sessions->lastItem() }} husi totál {{ $sessions->total() }} sesaun
                </small>
                {{ $sessions->links() }}
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
