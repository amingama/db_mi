@extends('layouts.app')

@section('page_title', 'Painél Absénsia Dijitál (Dashboard)')

@section('content')
<div class="container-fluid px-0">
    <!-- Top Filter Bar -->
    <div class="card border-0 rounded-4 shadow-sm mb-4">
        <div class="card-body p-3 p-lg-4">
            <form method="GET" action="{{ route('attendance.dashboard') }}" class="row g-2 align-items-center">
                <div class="col-md-3">
                    <label class="small text-muted fw-semibold">Hili Data:</label>
                    <input type="date" name="date" class="form-control rounded-3" value="{{ $date }}" onchange="this.form.submit()">
                </div>
                <div class="col-md-3">
                    <label class="small text-muted fw-semibold">Departamentu:</label>
                    <select name="departamento" class="form-select rounded-3" onchange="this.form.submit()">
                        <option value="">-- Departamentu Hotu --</option>
                        @foreach($departamentos as $dept)
                            <option value="{{ $dept }}" {{ request('departamento') === $dept ? 'selected' : '' }}>{{ $dept }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="small text-muted fw-semibold">Buka Funsionáriu:</label>
                    <div class="input-group">
                        <input type="text" name="search" class="form-control rounded-start-3" placeholder="Naran ka Númeru ID..." value="{{ request('search') }}">
                        <button type="submit" class="btn btn-primary rounded-end-3"><i class="bi bi-search"></i></button>
                    </div>
                </div>
                <div class="col-md-2 text-md-end mt-md-4">
                    <a href="{{ route('attendance.export', ['format' => 'excel', 'date' => $date, 'departamento' => request('departamento')]) }}" class="btn btn-outline-success w-100 rounded-3">
                        <i class="bi bi-file-earmark-excel me-1"></i>Esporta CSV
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- 8 Executive Stat Cards -->
    <div class="row g-3 mb-4">
        <!-- 1. Total Funsionáriu -->
        <div class="col-6 col-md-4 col-xl-3">
            <div class="card border-0 rounded-4 shadow-sm p-3 bg-white h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-3">
                        <i class="bi bi-people-fill fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small text-uppercase fw-semibold">Total Funsionáriu</div>
                        <h3 class="fw-bold mb-0 text-dark">{{ $totalFuncionarios }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Presente Ohin -->
        <div class="col-6 col-md-4 col-xl-3">
            <div class="card border-0 rounded-4 shadow-sm p-3 bg-white h-100 border-bottom border-4 border-success">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-success bg-opacity-10 text-success p-3">
                        <i class="bi bi-person-check-fill fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small text-uppercase fw-semibold">Presente Ohin</div>
                        <h3 class="fw-bold mb-0 text-success">{{ $presentTodayCount }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Atrasu (Late) -->
        <div class="col-6 col-md-4 col-xl-3">
            <div class="card border-0 rounded-4 shadow-sm p-3 bg-white h-100 border-bottom border-4 border-warning">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-warning bg-opacity-10 text-warning p-3">
                        <i class="bi bi-alarm-fill fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small text-uppercase fw-semibold">Atrasu (Late)</div>
                        <h3 class="fw-bold mb-0 text-warning">{{ $lateCount }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. Falta / Ausente -->
        <div class="col-6 col-md-4 col-xl-3">
            <div class="card border-0 rounded-4 shadow-sm p-3 bg-white h-100 border-bottom border-4 border-danger">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-danger bg-opacity-10 text-danger p-3">
                        <i class="bi bi-person-x-fill fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small text-uppercase fw-semibold">Ausente / Falta</div>
                        <h3 class="fw-bold mb-0 text-danger">{{ $absentCount }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- 5. Iha Licença -->
        <div class="col-6 col-md-4 col-xl-3">
            <div class="card border-0 rounded-4 shadow-sm p-3 bg-white h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-info bg-opacity-10 text-info p-3">
                        <i class="bi bi-file-earmark-medical-fill fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small text-uppercase fw-semibold">Iha Licença</div>
                        <h3 class="fw-bold mb-0 text-info">{{ $onLeaveCount }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- 6. Reuniaun Emerjénsia -->
        <div class="col-6 col-md-4 col-xl-3">
            <div class="card border-0 rounded-4 shadow-sm p-3 bg-white h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-secondary bg-opacity-10 text-secondary p-3">
                        <i class="bi bi-megaphone-fill fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small text-uppercase fw-semibold">Reuniaun Emerjénsia</div>
                        <h3 class="fw-bold mb-0 text-secondary">{{ $emergencyMeetingCount }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- 7. Total Clock In -->
        <div class="col-6 col-md-4 col-xl-3">
            <div class="card border-0 rounded-4 shadow-sm p-3 bg-white h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-success bg-opacity-10 text-success p-3">
                        <i class="bi bi-box-arrow-in-right fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small text-uppercase fw-semibold">Total Clock In</div>
                        <h3 class="fw-bold mb-0 text-dark">{{ $totalClockIn }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- 8. Total Clock Out -->
        <div class="col-6 col-md-4 col-xl-3">
            <div class="card border-0 rounded-4 shadow-sm p-3 bg-white h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-danger bg-opacity-10 text-danger p-3">
                        <i class="bi bi-box-arrow-left fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small text-uppercase fw-semibold">Total Clock Out</div>
                        <h3 class="fw-bold mb-0 text-dark">{{ $totalClockOut }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Overview Table (Section 12) -->
    <div class="card border-0 rounded-4 shadow-sm">
        <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="fw-bold mb-1">Tabela Overview Absénsia (Data: {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }})</h5>
                <p class="text-muted small mb-0">Monitorizasaun kompletu entrada no saída ba funsionáriu hotu</p>
            </div>
        </div>
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase">
                        <tr>
                            <th>No.</th>
                            <th>Employee ID</th>
                            <th>Naran Kompletu</th>
                            <th>Departamentu</th>
                            <th>Clock In Dadeer</th>
                            <th>Clock Out Almósu</th>
                            <th>Clock In Loraik</th>
                            <th>Clock Out Kalan</th>
                            <th>Métodu</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($funcionarios as $idx => $f)
                            @php
                                $empRecs = $recordsByEmployee->get($f->numero_id);
                                $morn = $empRecs?->firstWhere('attendance_type', 'clock_in_morning');
                                $lunch = $empRecs?->firstWhere('attendance_type', 'clock_out_lunch');
                                $aft = $empRecs?->firstWhere('attendance_type', 'clock_in_afternoon');
                                $eve = $empRecs?->firstWhere('attendance_type', 'clock_out_evening');
                            @endphp
                            <tr>
                                <td class="text-muted small">{{ $funcionarios->firstItem() + $idx }}</td>
                                <td class="fw-bold font-monospace">{{ $f->numero_id }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $f->naran_kompletu }}</div>
                                    <small class="text-muted">{{ $f->diresaun_nacional ?? '-' }}</small>
                                </td>
                                <td class="small">{{ $f->departamento ?? '-' }}</td>
                                <td>
                                    @if($morn)
                                        <span class="badge bg-success bg-opacity-10 text-success font-monospace px-2 py-1">{{ $morn->clock_time }}</span>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($lunch)
                                        <span class="badge bg-warning bg-opacity-10 text-dark font-monospace px-2 py-1">{{ $lunch->clock_time }}</span>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($aft)
                                        <span class="badge bg-info bg-opacity-10 text-dark font-monospace px-2 py-1">{{ $aft->clock_time }}</span>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($eve)
                                        <span class="badge bg-danger bg-opacity-10 text-danger font-monospace px-2 py-1">{{ $eve->clock_time }}</span>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td class="small">{{ $morn?->verification_method ?? '-' }}</td>
                                <td>
                                    @if($morn)
                                        {!! $morn->status_badge !!}
                                    @else
                                        <span class="badge bg-light text-muted">Ausente</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-1"></i>
                                    La iha dadus funsionáriu ne'ebé tuir filtru.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $funcionarios->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
