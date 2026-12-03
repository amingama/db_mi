@extends('layouts.app')

@section('title', 'Kalendáriu Férias')
@section('page_title', 'Submenu Kalendáriu Férias')

@section('content')
<div class="card border-0 shadow-sm rounded-3 mb-3">
    <div class="card-header bg-dark text-white py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h6 class="fw-bold mb-0"><i class="bi bi-calendar3 text-warning me-2"></i>Kalendáriu Férias &bull; {{ $firstDay->format('F Y') }}</h6>
            <small class="text-white-50">Ajenda férias funsionáriu sira no Feriadu Públiku (husi Absensia Digital)</small>
        </div>
        <form action="{{ route('ferias.kalendariu') }}" method="GET" class="d-flex gap-2 align-items-center">
            <select name="month" class="form-select form-select-sm" style="width: auto;">
                @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ $month === $m ? 'selected' : '' }}>{{ \Carbon\Carbon::create(null, $m, 1)->format('F') }}</option>
                @endfor
            </select>
            <select name="year" class="form-select form-select-sm" style="width: auto;">
                @for($y = now()->year - 2; $y <= now()->year + 2; $y++)
                    <option value="{{ $y }}" {{ $year === $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
            <button type="submit" class="btn btn-warning btn-sm fw-bold text-dark">Haree</button>
        </form>
    </div>

    <div class="card-body p-3">
        @php
            $startDow = $firstDay->dayOfWeekIso; // 1 (Mon) .. 7 (Sun)
            $daysInMonth = $firstDay->daysInMonth;
        @endphp

        <div class="table-responsive">
            <table class="table table-bordered align-top mb-0" style="table-layout: fixed;">
                <thead class="table-light text-center small">
                    <tr>
                        <th>Segunda</th>
                        <th>Tersa</th>
                        <th>Kuarta</th>
                        <th>Kinta</th>
                        <th>Sexta</th>
                        <th class="text-danger">Sábado</th>
                        <th class="text-danger">Domingo</th>
                    </tr>
                </thead>
                <tbody>
                    @php $cell = 1; $day = 1; @endphp
                    @while($day <= $daysInMonth)
                        <tr>
                            @for($col = 1; $col <= 7; $col++)
                                @if(($cell < $startDow) || ($day > $daysInMonth))
                                    <td class="bg-light" style="height: 105px;"></td>
                                @else
                                    @php
                                        $curDate = \Carbon\Carbon::create($year, $month, $day, 0, 0, 0, 'Asia/Dili');
                                        $dateStr = $curDate->format('Y-m-d');
                                        $isWeekend = $curDate->isWeekend();
                                        $holiday = $holidays->get($dateStr);
                                        $dayLeaves = $leaves->filter(fn($l) => $l->loron_hahu && $l->data_remata && $curDate->between($l->loron_hahu->startOfDay(), $l->data_remata->startOfDay()));
                                    @endphp
                                    <td class="{{ $holiday ? 'bg-danger bg-opacity-10' : ($isWeekend ? 'bg-light' : '') }}" style="height: 105px; font-size: 0.75rem;">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="fw-bold {{ $isWeekend || $holiday ? 'text-danger' : 'text-dark' }}">{{ $day }}</span>
                                            @if($holiday)
                                                <span class="badge bg-danger text-truncate" style="max-width: 90px;" title="{{ $holiday->holiday_name }}">{{ $holiday->holiday_name }}</span>
                                            @endif
                                        </div>
                                        @foreach($dayLeaves as $dl)
                                            <a href="{{ route('ferias.show', $dl->id) }}" class="d-block text-decoration-none badge bg-primary text-white text-truncate mb-1 text-start" title="{{ $dl->funcionario?->naran_kompletu }}">
                                                {{ $dl->funcionario?->naran_kompletu }}
                                            </a>
                                        @endforeach
                                    </td>
                                    @php $day++; @endphp
                                @endif
                                @php $cell++; @endphp
                            @endfor
                        </tr>
                    @endwhile
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
