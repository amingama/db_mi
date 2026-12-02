@extends('layouts.app')

@section('page_title', 'Kalendáriu Absénsia Mensál')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-1"><i class="bi bi-calendar3 text-primary me-2"></i>Kalendáriu Absénsia Mensál</h3>
            <p class="text-muted small mb-0">Visualizasaun interativa ho kódigu kór ba loron servisu, feriadu, servisu espesiál no reuniaun</p>
        </div>
        <div class="d-flex gap-2 align-items-center">
            <form method="GET" action="{{ route('attendance.calendar') }}" class="d-flex gap-2">
                <input type="month" name="month" class="form-control rounded-pill px-3 shadow-sm" value="{{ $month }}" onchange="this.form.submit()">
            </form>
        </div>
    </div>

    <!-- Color Legend Card (Section 15) -->
    <div class="card border-0 rounded-4 shadow-sm mb-4">
        <div class="card-body p-3">
            <div class="d-flex flex-wrap gap-4 align-items-center justify-content-center small fw-semibold">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-circle d-inline-block" style="width: 14px; height: 14px; background-color: #198754;"></span>
                    <span>Verde = Loron Servisu (Working Day)</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-circle d-inline-block" style="width: 14px; height: 14px; background-color: #dc3545;"></span>
                    <span>Mean = Loron Feriadu (Holiday)</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-circle d-inline-block" style="width: 14px; height: 14px; background-color: #ffc107;"></span>
                    <span>Kinur = Servisu Espesiál (Special Work)</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-circle d-inline-block" style="width: 14px; height: 14px; background-color: #0d6efd;"></span>
                    <span>Azul = Reuniaun Emerjénsia / Ofisiál</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-circle d-inline-block" style="width: 14px; height: 14px; background-color: #6c757d;"></span>
                    <span>Cinza = Loron La Iha Servisu (Off-Day)</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Calendar Grid Card -->
    <div class="card border-0 rounded-4 shadow-sm overflow-hidden">
        <div class="card-body p-4">
            <!-- Day Headers -->
            <div class="row g-2 text-center small fw-bold text-uppercase text-muted mb-2">
                <div class="col">Segunda</div>
                <div class="col">Tersa</div>
                <div class="col">Kuarta</div>
                <div class="col">Kinta</div>
                <div class="col">Sexta</div>
                <div class="col text-danger">Sábadu</div>
                <div class="col text-danger">Domingu</div>
            </div>

            @php
                $firstDayOfMonth = $startDate->copy();
                $firstDayOfWeek = $firstDayOfMonth->dayOfWeekIso; // 1 (Mon) to 7 (Sun)
                $daysInMonth = $startDate->daysInMonth;
                $calendarCells = [];

                // Pad leading days from previous month
                for ($i = 1; $i < $firstDayOfWeek; $i++) {
                    $calendarCells[] = null;
                }

                // Add days of this month
                for ($d = 1; $d <= $daysInMonth; $d++) {
                    $cellDate = $startDate->copy()->day($d);
                    $calendarCells[] = $cellDate;
                }

                // Pad trailing days to complete full week row
                while (count($calendarCells) % 7 !== 0) {
                    $calendarCells[] = null;
                }
            @endphp

            <div class="row g-2">
                @foreach($calendarCells as $cell)
                    @if($cell === null)
                        <div class="col" style="flex: 0 0 14.285%; max-width: 14.285%;">
                            <div class="card border-0 bg-light rounded-3 p-2 text-muted opacity-25" style="min-height: 110px;"></div>
                        </div>
                    @else
                        @php
                            $dStr = $cell->format('Y-m-d');
                            $dow = $cell->dayOfWeekIso;
                            $wDay = $workingDays->get($dow);
                            $holiday = $holidays->get($dStr);
                            $specialWork = $specialWorks->get($dStr);
                            $emergency = $emergencyMeetings->get($dStr);
                            $pCount = $dailyPresentCounts->get($dStr, 0);

                            // Determine Color Code
                            if ($holiday) {
                                $borderClass = 'border-danger border-2';
                                $bgClass = 'bg-danger bg-opacity-10';
                                $badgeColor = 'danger';
                                $badgeText = $holiday->holiday_name;
                            } elseif ($specialWork) {
                                $borderClass = 'border-warning border-2';
                                $bgClass = 'bg-warning bg-opacity-10';
                                $badgeColor = 'warning text-dark';
                                $badgeText = 'Servisu Espesiál';
                            } elseif ($emergency) {
                                $borderClass = 'border-primary border-2';
                                $bgClass = 'bg-primary bg-opacity-10';
                                $badgeColor = 'primary';
                                $badgeText = 'Reuniaun Emerjénsia';
                            } elseif (!$wDay || !$wDay->is_active) {
                                $borderClass = 'border-secondary border-1';
                                $bgClass = 'bg-secondary bg-opacity-10';
                                $badgeColor = 'secondary';
                                $badgeText = 'Deskansu';
                            } else {
                                $borderClass = 'border-success border-2';
                                $bgClass = 'bg-success bg-opacity-10';
                                $badgeColor = 'success';
                                $badgeText = 'Loron Servisu';
                            }

                            $isToday = $cell->isToday();
                        @endphp

                        <div class="col" style="flex: 0 0 14.285%; max-width: 14.285%;">
                            <div class="card {{ $borderClass }} {{ $bgClass }} rounded-3 p-2 h-100 position-relative shadow-sm transition-all" style="min-height: 110px;">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fs-5 fw-bold {{ $isToday ? 'text-primary' : 'text-dark' }}">
                                        {{ $cell->day }}
                                        @if($isToday)
                                            <span class="badge bg-primary rounded-pill small ms-1" style="font-size: 0.6rem;">OHIN</span>
                                        @endif
                                    </span>
                                    <span class="badge bg-{{ $badgeColor }} small text-truncate" style="max-width: 80px;" title="{{ $badgeText }}">
                                        {{ $badgeText }}
                                    </span>
                                </div>

                                <div class="mt-auto small">
                                    @if($pCount > 0)
                                        <a href="{{ route('attendance.dashboard', ['date' => $dStr]) }}" class="d-block text-success fw-bold small text-decoration-none">
                                            <i class="bi bi-people-fill me-1"></i>{{ $pCount }} Presente
                                        </a>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
