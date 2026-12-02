@extends('layouts.app')

@section('page_title', 'Jestaun Loron Servisu & Oráriu')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-1"><i class="bi bi-calendar-week text-primary me-2"></i>Jestaun Loron & Oráriu Servisu</h3>
            <p class="text-muted small mb-0">Ativa/dezativa loron servisu semana nian no define oráriu entrada, almósu, saída no toleránsia atrasu</p>
        </div>
    </div>

    <form action="{{ route('attendance.working_days.update') }}" method="POST">
        @csrf
        <div class="card border-0 rounded-4 shadow-sm mb-4">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small text-uppercase">
                            <tr>
                                <th style="width: 140px;">Loron</th>
                                <th style="width: 100px;">Status</th>
                                <th>Clock In Dadeer</th>
                                <th>Clock Out Almósu</th>
                                <th>Clock In Loraik</th>
                                <th>Clock Out Kalan</th>
                                <th style="width: 120px;">Toleránsia</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($days as $day)
                                <tr class="{{ !$day->is_active ? 'table-light opacity-75' : '' }}">
                                    <td>
                                        <div class="fw-bold fs-6 text-dark">{{ $day->day_name }}</div>
                                        <small class="text-muted">{{ $day->day_of_week <= 5 ? 'Loron Servisu' : 'Fim de Semana' }}</small>
                                    </td>
                                    <td>
                                        <div class="form-check form-switch fs-5">
                                            <input class="form-check-input" type="checkbox" name="days[{{ $day->id }}][is_active]" value="1" {{ $day->is_active ? 'checked' : '' }}>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text bg-light text-muted small">Oras:</span>
                                            <input type="time" name="days[{{ $day->id }}][clock_in_time]" class="form-control font-monospace" value="{{ substr($day->clock_in_time, 0, 5) }}">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text bg-light text-muted small">Oras:</span>
                                            <input type="time" name="days[{{ $day->id }}][clock_out_lunch_time]" class="form-control font-monospace" value="{{ substr($day->clock_out_lunch_time, 0, 5) }}">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text bg-light text-muted small">Oras:</span>
                                            <input type="time" name="days[{{ $day->id }}][clock_in_afternoon_time]" class="form-control font-monospace" value="{{ substr($day->clock_in_afternoon_time, 0, 5) }}">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text bg-light text-muted small">Oras:</span>
                                            <input type="time" name="days[{{ $day->id }}][clock_out_evening_time]" class="form-control font-monospace" value="{{ substr($day->clock_out_evening_time, 0, 5) }}">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group input-group-sm">
                                            <input type="number" name="days[{{ $day->id }}][late_tolerance_minutes]" class="form-control font-monospace text-center" value="{{ $day->late_tolerance_minutes }}" min="0" max="60">
                                            <span class="input-group-text bg-light text-muted small">min</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="border-top pt-4 mt-4 d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 fw-bold shadow-sm">
                        <i class="bi bi-check-circle-fill me-2"></i>SALVA ORÁRIU SERVISU
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
