@extends('layouts.app')

@section('title', 'Dashboard Relatóriu Atividade Diária')
@section('page_title', 'Dashboard Relatóriu Atividade Diária')

@section('content')
<div class="container-fluid px-0">

    <!-- Header & Quick Navigation Card -->
    <div class="card border-0 shadow-sm rounded-3 mb-4 bg-white">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-warning bg-opacity-10 p-3 text-warning me-3">
                        <i class="bi bi-speedometer2 fs-3 text-warning"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1 text-dark">Dashboard Relatóriu Atividade Diária</h5>
                        <p class="text-muted small mb-0">
                            Sumáriu estatístika, taxa submisaun no análize relatóriu atividade diária Funsionáriu MI.
                        </p>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('relatorio_atividade.index') }}" class="btn btn-outline-primary">
                        <i class="bi bi-file-earmark-text me-1"></i>Report Kompletu
                    </a>
                    <a href="{{ route('relatorio_atividade.create') }}" class="btn btn-primary shadow-sm">
                        <i class="bi bi-pencil-square me-1"></i>Input Relatóriu
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Today's Status Banner -->
    <div class="card border-0 shadow-sm rounded-3 mb-4 {{ $todayWorkdayStatus['allowed'] ? 'bg-primary bg-opacity-10 border-primary' : 'bg-warning bg-opacity-10 border-warning' }}">
        <div class="card-body p-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center">
                <i class="bi {{ $todayWorkdayStatus['allowed'] ? 'bi-calendar-check-fill text-primary' : 'bi-lock-fill text-warning' }} fs-4 me-3"></i>
                <div>
                    <span class="fw-bold text-dark d-block">
                        Ohin: {{ now()->translatedFormat('l, d F Y') }}
                    </span>
                    <small class="text-muted">
                        @if($todayWorkdayStatus['allowed'])
                            <span class="badge bg-success bg-opacity-25 text-success border border-success me-1">Loron Servisu Ativu</span>
                            Formuláriu relatóriu atividade diária ABERTO atu prenxe.
                        @else
                            <span class="badge bg-danger bg-opacity-25 text-danger border border-danger me-1">Formuláriu Taka (DISABLE)</span>
                            {{ $todayWorkdayStatus['reason'] }}
                        @endif
                    </small>
                </div>
            </div>
            <div>
                @if($todayWorkdayStatus['allowed'])
                    <a href="{{ route('relatorio_atividade.create') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-plus-circle me-1"></i>Prenxe Relatóriu Ohin
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- 4 KPI Summary Cards -->
    <div class="row g-3 mb-4">
        <!-- Total Submitted -->
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted small text-uppercase fw-bold">Totál Submete</span>
                        <div class="rounded-circle bg-primary bg-opacity-10 p-2 text-primary">
                            <i class="bi bi-journal-check fs-5"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold text-dark mb-0">{{ number_format($totalSubmitted) }}</h3>
                    <small class="text-muted" style="font-size: 0.72rem;">Relatóriu atividade diária</small>
                </div>
            </div>
        </div>

        <!-- Pending Approval -->
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted small text-uppercase fw-bold">Pendente</span>
                        <div class="rounded-circle bg-warning bg-opacity-10 p-2 text-warning">
                            <i class="bi bi-clock-history fs-5"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold text-warning mb-0">{{ number_format($totalPending) }}</h3>
                    <small class="text-muted" style="font-size: 0.72rem;">Hein avaliasaun superior</small>
                </div>
            </div>
        </div>

        <!-- Approved -->
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted small text-uppercase fw-bold">Aprovadu</span>
                        <div class="rounded-circle bg-success bg-opacity-10 p-2 text-success">
                            <i class="bi bi-check-circle-fill fs-5"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold text-success mb-0">{{ number_format($totalApproved) }}</h3>
                    <small class="text-muted" style="font-size: 0.72rem;">
                        {{ $totalSubmitted > 0 ? round(($totalApproved / $totalSubmitted) * 100, 1) : 0 }}% husi totál
                    </small>
                </div>
            </div>
        </div>

        <!-- Rejected / Revisão -->
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted small text-uppercase fw-bold">Rejeita / Revisão</span>
                        <div class="rounded-circle bg-danger bg-opacity-10 p-2 text-danger">
                            <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold text-danger mb-0">
                        {{ number_format($totalRejected) }}
                        <span class="text-muted fs-6 fw-normal">/ {{ number_format($totalRevisao) }}</span>
                    </h3>
                    <small class="text-muted" style="font-size: 0.72rem;">Rejeitadu / Presiza hadi'a</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts & Breakdowns Row -->
    <div class="row g-4 mb-4">
        <!-- Monthly Breakdown (Current Year) -->
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-bar-chart-line text-primary me-2"></i>Evolusaun Relatóriu Mensál (Tinan {{ $selectedYear }})
                    </h6>
                    <form action="{{ route('relatorio_atividade.dashboard') }}" method="GET" class="d-flex align-items-center gap-1">
                        <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
                            @for($y = now()->year; $y >= now()->year - 3; $y--)
                                <option value="{{ $y }}" {{ $selectedYear == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </form>
                </div>
                <div class="card-body p-3">
                    @php
                        $maxMonthCount = max(max($monthlyCounts), 1);
                        $monthNames = [1 => 'Jan', 2 => 'Fev', 3 => 'Mar', 4 => 'Abr', 5 => 'Mai', 6 => 'Jun', 7 => 'Jul', 8 => 'Ago', 9 => 'Set', 10 => 'Out', 11 => 'Nov', 12 => 'Dez'];
                    @endphp
                    <div class="d-flex align-items-end justify-content-between gap-1 pt-4 pb-2" style="height: 220px;">
                        @foreach($monthlyCounts as $mNum => $cnt)
                            @php
                                $pct = round(($cnt / $maxMonthCount) * 100);
                            @endphp
                            <div class="d-flex flex-column align-items-center flex-grow-1" style="height: 100%;">
                                <div class="w-100 d-flex flex-column align-items-center justify-content-end flex-grow-1">
                                    <span class="small fw-bold text-dark mb-1" style="font-size: 0.7rem;">{{ $cnt > 0 ? $cnt : '' }}</span>
                                    <div class="w-75 rounded-top bg-primary {{ $cnt > 0 ? 'bg-opacity-75' : 'bg-opacity-10' }}"
                                         style="height: {{ max($pct, 4) }}%; transition: height 0.3s ease;"
                                         title="Fulan {{ $monthNames[$mNum] }}: {{ $cnt }} relatóriu">
                                    </div>
                                </div>
                                <span class="text-muted small mt-2 fw-semibold" style="font-size: 0.72rem;">{{ $monthNames[$mNum] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Breakdown by Organic Unit (Diresaun Geral) -->
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-pie-chart text-info me-2"></i>Tuir Unidade Orgánika
                    </h6>
                </div>
                <div class="card-body p-3">
                    @forelse($unitBreakdown as $ub)
                        @php
                            $pctUnit = $totalSubmitted > 0 ? round(($ub->total / $totalSubmitted) * 100, 1) : 0;
                        @endphp
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center small mb-1">
                                <span class="fw-semibold text-dark text-truncate" style="max-width: 220px;" title="{{ $ub->unidade }}">
                                    {{ Str::limit($ub->unidade, 28) }}
                                </span>
                                <span class="fw-bold text-primary">{{ $ub->total }} <small class="text-muted">({{ $pctUnit }}%)</small></span>
                            </div>
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $pctUnit }}%;"></div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted small">
                            Seidauk iha dadus unidade orgánika.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Row: Recent Reports & Top Submitters -->
    <div class="row g-4">
        <!-- Recent Submissions Table -->
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm rounded-3 bg-white">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-clock-history text-primary me-2"></i>Relatóriu Foin Lalais Submete
                    </h6>
                    <a href="{{ route('relatorio_atividade.index') }}" class="btn btn-sm btn-link text-decoration-none">
                        Haree Hotu <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light text-muted">
                            <tr>
                                <th>Data</th>
                                <th>Funsionáriu</th>
                                <th>Atividade</th>
                                <th class="text-center">Status</th>
                                <th class="text-end">Asaun</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentReports as $rep)
                            <tr>
                                <td class="fw-bold text-dark">{{ $rep->data_atividade->format('d/m/Y') }}</td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $rep->naran_kompletu }}</div>
                                    <small class="text-muted">{{ Str::limit($rep->departamento ?? $rep->diresaun_geral, 20) }}</small>
                                </td>
                                <td>
                                    <span class="text-truncate d-block" style="max-width: 250px;">{{ Str::limit($rep->deskrisaun_atividade, 50) }}</span>
                                </td>
                                <td class="text-center">{!! $rep->getStatusBadgeHtml() !!}</td>
                                <td class="text-end">
                                    <a href="{{ route('relatorio_atividade.show', $rep->id) }}" class="btn btn-sm btn-light border text-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    Seidauk iha relatóriu submete foin lalais.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Top Submitters List -->
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 bg-white">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-award text-warning me-2"></i>Funsionáriu Ativu Liu
                    </h6>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush small">
                        @forelse($topFuncionarios as $tf)
                            <li class="list-group-item d-flex align-items-center justify-content-between p-3">
                                <div>
                                    <div class="fw-bold text-dark">{{ $tf->naran_kompletu }}</div>
                                    <small class="text-muted d-block">{{ Str::limit($tf->departamento ?? $tf->diresaun_geral, 24) }}</small>
                                </div>
                                <span class="badge bg-primary rounded-pill">{{ $tf->total_reports }} relatóriu</span>
                            </li>
                        @empty
                            <li class="list-group-item text-center py-4 text-muted">
                                Seidauk iha dadus funsionáriu.
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
