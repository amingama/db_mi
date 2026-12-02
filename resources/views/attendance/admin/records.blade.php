@extends('layouts.app')

@section('page_title', 'Rejistu Kompletu Absénsia')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-1"><i class="bi bi-card-checklist text-primary me-2"></i>Rejistu Kompletu Absénsia</h3>
            <p class="text-muted small mb-0">Haree detalle transasaun absénsia hotu, inklui foto selfie no kordenada GPS</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('attendance.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-3 shadow-sm">
                <i class="bi bi-speedometer2 me-1"></i>Painél Absénsia
            </a>
        </div>
    </div>

    <!-- Filters Card -->
    <div class="card border-0 rounded-4 shadow-sm mb-4">
        <div class="card-body p-3 p-lg-4">
            <form method="GET" action="{{ route('attendance.records') }}" class="row g-2 align-items-center">
                <div class="col-md-3">
                    <label class="small text-muted fw-semibold">Hili Data:</label>
                    <input type="date" name="date" class="form-control rounded-3" value="{{ request('date', date('Y-m-d')) }}">
                </div>
                <div class="col-md-2">
                    <label class="small text-muted fw-semibold">Tipu Eventu:</label>
                    <select name="type" class="form-select rounded-3">
                        <option value="">-- Hotu --</option>
                        <option value="clock_in_morning" {{ request('type') == 'clock_in_morning' ? 'selected' : '' }}>Clock In Dadeer</option>
                        <option value="clock_out_lunch" {{ request('type') == 'clock_out_lunch' ? 'selected' : '' }}>Clock Out Almósu</option>
                        <option value="clock_in_afternoon" {{ request('type') == 'clock_in_afternoon' ? 'selected' : '' }}>Clock In Loraik</option>
                        <option value="clock_out_evening" {{ request('type') == 'clock_out_evening' ? 'selected' : '' }}>Clock Out Kalan</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="small text-muted fw-semibold">Status:</label>
                    <select name="status" class="form-select rounded-3">
                        <option value="">-- Hotu --</option>
                        <option value="On Time" {{ request('status') == 'On Time' ? 'selected' : '' }}>Pontuál (On Time)</option>
                        <option value="Late" {{ request('status') == 'Late' ? 'selected' : '' }}>Atrasu (Late)</option>
                        <option value="Early Departure" {{ request('status') == 'Early Departure' ? 'selected' : '' }}>Sai Seduk</option>
                        <option value="Emergency Meeting" {{ request('status') == 'Emergency Meeting' ? 'selected' : '' }}>Reuniaun Emerjénsia</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="small text-muted fw-semibold">Buka Naran / ID:</label>
                    <input type="text" name="search" class="form-control rounded-3" placeholder="ID ka Naran..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2 text-md-end mt-md-4">
                    <button type="submit" class="btn btn-primary w-100 rounded-3">
                        <i class="bi bi-filter me-1"></i>Filtra
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Records Table -->
    <div class="card border-0 rounded-4 shadow-sm">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase">
                        <tr>
                            <th>Data & Oras</th>
                            <th>Funsionáriu</th>
                            <th>Tipu Absénsia</th>
                            <th>Métodu</th>
                            <th>Distánsia & IP</th>
                            <th>Foto Selfie</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($records as $r)
                            <tr>
                                <td>
                                    <div class="fw-bold font-monospace">{{ $r->attendance_date->format('d/m/Y') }}</div>
                                    <div class="text-primary font-monospace fw-bold fs-6">{{ $r->clock_time }}</div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $r->funcionario?->naran_kompletu ?? $r->user?->name ?? 'N/A' }}</div>
                                    <small class="text-muted">ID: {{ $r->employee_id }} &bull; {{ $r->funcionario?->departamento ?? '-' }}</small>
                                </td>
                                <td>
                                    <span class="fw-semibold">{{ $r->type_label }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $r->verification_method }}</span>
                                </td>
                                <td class="small">
                                    @if($r->distance_from_office)
                                        <div><i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ round($r->distance_from_office) }}m</div>
                                    @endif
                                    <div class="text-muted font-monospace"><i class="bi bi-router me-1"></i>{{ $r->ip_address ?? '-' }}</div>
                                </td>
                                <td>
                                    @if($r->photo_path)
                                        <a href="{{ asset($r->photo_path) }}" target="_blank" class="d-inline-block rounded-circle overflow-hidden border border-2 border-primary" style="width: 44px; height: 44px;">
                                            <img src="{{ asset($r->photo_path) }}" class="w-100 h-100 object-fit-cover" alt="Selfie" />
                                        </a>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td>{!! $r->status_badge !!}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-1"></i>
                                    La iha rejistu absénsia ne'ebé tuir filtru.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $records->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
