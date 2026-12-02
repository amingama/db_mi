@extends('layouts.app')

@section('page_title', 'Istóriku Absénsia Ha\'u-nian')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-1"><i class="bi bi-clock-history text-primary me-2"></i>Istóriku Absénsia</h3>
            <p class="text-muted small mb-0">Rejistu kompletu absénsia dadeer, almósu no kalan ba fulan hili nian</p>
        </div>
        <div class="d-flex gap-2 align-items-center">
            <form method="GET" action="{{ route('attendance.history') }}" class="d-flex gap-2">
                <input type="month" name="month" class="form-control rounded-pill px-3 shadow-sm" value="{{ $month }}" onchange="this.form.submit()">
            </form>
            <a href="{{ route('attendance.index') }}" class="btn btn-outline-primary rounded-pill px-3 shadow-sm">
                <i class="bi bi-arrow-left me-1"></i>Fila ba Rejistu
            </a>
        </div>
    </div>

    <!-- Monthly Summary Stat Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 rounded-4 shadow-sm p-3 bg-white">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-success bg-opacity-10 text-success p-3">
                        <i class="bi bi-calendar-check fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small text-uppercase fw-semibold">Total Loron Servisu</div>
                        <h3 class="fw-bold mb-0">{{ $totalDaysWorked }} <small class="fs-6 text-muted">Loron</small></h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 rounded-4 shadow-sm p-3 bg-white">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-warning bg-opacity-10 text-warning p-3">
                        <i class="bi bi-alarm fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small text-uppercase fw-semibold">Total Atrasu (Late)</div>
                        <h3 class="fw-bold mb-0 text-warning">{{ $lateCount }} <small class="fs-6 text-muted">Dala</small></h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 rounded-4 shadow-sm p-3 bg-white">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-3">
                        <i class="bi bi-person-badge fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small text-uppercase fw-semibold">Funsionáriu</div>
                        <div class="fw-bold text-dark text-truncate">{{ $funcionario?->naran_kompletu ?? $user->name }}</div>
                        <small class="text-muted">ID: {{ $funcionario?->numero_id ?? $user->employee_id }}</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- History Records Table -->
    <div class="card border-0 rounded-4 shadow-sm">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase">
                        <tr>
                            <th>Data</th>
                            <th>Clock In Dadeer</th>
                            <th>Clock Out Almósu</th>
                            <th>Clock In Loraik</th>
                            <th>Clock Out Kalan</th>
                            <th>Métodu Verifikasaun</th>
                            <th>Status & Distánsia</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($records as $dateStr => $dayRecords)
                            @php
                                $dMorn = $dayRecords->firstWhere('attendance_type', 'clock_in_morning');
                                $dLunch = $dayRecords->firstWhere('attendance_type', 'clock_out_lunch');
                                $dAft = $dayRecords->firstWhere('attendance_type', 'clock_in_afternoon');
                                $dEve = $dayRecords->firstWhere('attendance_type', 'clock_out_evening');
                                $cDate = \Carbon\Carbon::parse($dateStr);
                            @endphp
                            <tr>
                                <td class="fw-bold">
                                    {{ $cDate->format('d/m/Y') }}
                                    <div class="text-muted small fw-normal">{{ $cDate->translatedFormat('l') }}</div>
                                </td>
                                <td>
                                    @if($dMorn)
                                        <span class="badge bg-success bg-opacity-10 text-success font-monospace px-2 py-1">{{ $dMorn->clock_time }}</span>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($dLunch)
                                        <span class="badge bg-warning bg-opacity-10 text-dark font-monospace px-2 py-1">{{ $dLunch->clock_time }}</span>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($dAft)
                                        <span class="badge bg-info bg-opacity-10 text-dark font-monospace px-2 py-1">{{ $dAft->clock_time }}</span>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($dEve)
                                        <span class="badge bg-danger bg-opacity-10 text-danger font-monospace px-2 py-1">{{ $dEve->clock_time }}</span>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td>
                                    <small class="text-muted">{{ $dMorn?->verification_method ?? 'Direct' }}</small>
                                </td>
                                <td>
                                    {!! $dMorn?->status_badge ?? '<span class="badge bg-light text-muted">Normal</span>' !!}
                                    @if($dMorn && $dMorn->distance_from_office)
                                        <div class="text-muted small mt-1 font-monospace">{{ round($dMorn->distance_from_office) }}m husi fatin</div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-calendar-x fs-1 d-block mb-2"></i>
                                    La iha rejistu absénsia ba fulan {{ $month }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
