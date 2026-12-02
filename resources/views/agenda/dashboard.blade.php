@extends('layouts.app')

@section('title', 'Painél Agenda Ministru do Interior')

@section('content')
<div class="container-fluid py-3">

    <!-- Hero Banner -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 text-white position-relative overflow-hidden" 
         style="background: linear-gradient(135deg, #072542 0%, #0b3c68 55%, #195286 100%);">
        <div class="position-absolute end-0 top-0 bottom-0 opacity-10 d-none d-md-flex align-items-center pe-4 pointer-events-none">
            <i class="bi bi-calendar-check-fill" style="font-size: 11rem;"></i>
        </div>
        <div class="card-body p-4 position-relative" style="z-index: 1;">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge bg-warning text-dark px-3 py-1 rounded-pill fw-bold" style="font-size: 0.78rem;">
                            <i class="bi bi-star-fill me-1"></i> GABINETE MINISTRU DO INTERIOR
                        </span>
                        <span class="badge bg-white text-primary px-3 py-1 rounded-pill fw-bold" style="font-size: 0.78rem;">
                            <i class="bi bi-building me-1"></i> Sistema Institusionál
                        </span>
                    </div>
                    <h2 class="h3 fw-bold mb-1 text-white">Agenda Ministru do Interior</h2>
                    <p class="text-white-50 mb-0 small" style="max-width: 680px;">
                        Plataforma ofisiál ba jestaun no informasaun atividade institusionál Ministru do Interior – inklui reuniaun, vizita servisu, enkontru ofisiál, viajen, serimónia no audénsia.
                    </p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('agenda.calendar') }}" class="btn btn-warning fw-bold text-dark rounded-pill px-3 shadow-sm">
                        <i class="bi bi-calendar3 me-1"></i> Kalendáriu Digital
                    </a>
                    <a href="{{ route('agenda.index') }}" class="btn btn-outline-light rounded-pill px-3">
                        <i class="bi bi-list-task me-1"></i> Lista Atividade
                    </a>
                    @if(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin() || \App\Models\Agenda\MinisterAgendaPermission::canUserManage(auth()->user()))
                        <a href="{{ route('agenda.create') }}" class="btn btn-light fw-bold text-primary rounded-pill px-3 shadow-sm">
                            <i class="bi bi-plus-circle-fill me-1"></i> Kria Agenda Foun
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Alert / Notice for Notification & Coordination -->
    <div class="alert alert-light border shadow-sm rounded-3 mb-4 d-flex align-items-center" role="alert">
        <i class="bi bi-info-circle-fill fs-4 me-3 text-primary"></i>
        <div class="small">
            <strong>Informasaun ba Estrutura MI:</strong> Agenda ne'ebé publika iha plataforma ne'e mak referénsia ofisiál ba oráriu no atividade institusionál Ministru nian atu fasilita preparasaun, koordenasaun no servisu integradu.
        </div>
    </div>

    <!-- Quick KPI Counters -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3 col-xl-2">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="text-muted small fw-semibold">Ohin Loron</span>
                            <h3 class="fw-bold mt-2 mb-0 text-primary">{{ $todayAgendas->count() }}</h3>
                        </div>
                        <span class="p-2 bg-primary bg-opacity-10 text-primary rounded-3">
                            <i class="bi bi-calendar-event fs-5"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3 col-xl-2">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="text-muted small fw-semibold">Aban</span>
                            <h3 class="fw-bold mt-2 mb-0 text-info">{{ $tomorrowAgendas->count() }}</h3>
                        </div>
                        <span class="p-2 bg-info bg-opacity-10 text-info rounded-3">
                            <i class="bi bi-calendar2-day fs-5"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3 col-xl-2">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="text-muted small fw-semibold">Semana Ida</span>
                            <h3 class="fw-bold mt-2 mb-0 text-warning">{{ $weekCount }}</h3>
                        </div>
                        <span class="p-2 bg-warning bg-opacity-10 text-warning rounded-3">
                            <i class="bi bi-calendar-week fs-5"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3 col-xl-2">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="text-muted small fw-semibold">Fulan Ida</span>
                            <h3 class="fw-bold mt-2 mb-0 text-success">{{ $monthCount }}</h3>
                        </div>
                        <span class="p-2 bg-success bg-opacity-10 text-success rounded-3">
                            <i class="bi bi-calendar-month fs-5"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3 col-xl-2">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="text-muted small fw-semibold">Remata Ona</span>
                            <h3 class="fw-bold mt-2 mb-0 text-dark">{{ $completedCount }}</h3>
                        </div>
                        <span class="p-2 bg-dark bg-opacity-10 text-dark rounded-3">
                            <i class="bi bi-check2-circle fs-5"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3 col-xl-2">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="text-muted small fw-semibold">Adia / Kansela</span>
                            <h3 class="fw-bold mt-2 mb-0 text-danger">{{ $postponedCount + $cancelledCount }}</h3>
                        </div>
                        <span class="p-2 bg-danger bg-opacity-10 text-danger rounded-3">
                            <i class="bi bi-x-circle fs-5"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Grid: Today's Agenda & Upcoming Activities -->
    <div class="row g-4 mb-4">
        <!-- Left: Today's Agenda Detailed Cards -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                <div class="card-header bg-transparent border-0 pt-4 px-4 pb-2 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold text-dark mb-0">
                            <i class="bi bi-clock-history text-danger me-2"></i>Agenda Ministru ba Ohin Loron
                        </h5>
                        <small class="text-muted">{{ today()->format('l, d F Y') }}</small>
                    </div>
                    <span class="badge bg-primary rounded-pill px-3 py-1">{{ $todayAgendas->count() }} Atividade</span>
                </div>
                <div class="card-body p-4">
                    @forelse($todayAgendas as $todayAg)
                        <div class="p-3 mb-3 rounded-4 border-start border-4 border-primary bg-light shadow-sm transition-all hover-shadow">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <div>
                                    <span class="badge bg-dark rounded-pill font-monospace me-1">{{ substr($todayAg->start_time, 0, 5) }} {{ $todayAg->end_time ? '- ' . substr($todayAg->end_time, 0, 5) : '' }}</span>
                                    <span class="badge bg-light text-dark border">{{ $todayAg->category_name }}</span>
                                    <span class="badge {{ $todayAg->status_badge['class'] }}">{{ $todayAg->status_badge['label'] }}</span>
                                </div>
                                <span class="badge bg-white text-muted border font-monospace small">{{ $todayAg->agenda_number }}</span>
                            </div>
                            <h6 class="fw-bold text-dark mb-1">
                                <a href="{{ route('agenda.show', $todayAg->id) }}" class="text-dark text-decoration-none hover-primary">
                                    {{ $todayAg->title }}
                                </a>
                            </h6>
                            <div class="small text-muted mb-2">
                                <i class="bi bi-geo-alt-fill text-danger me-1"></i> {{ $todayAg->location }}
                            </div>
                            @if($todayAg->participants)
                                <div class="small text-muted text-truncate" style="max-width: 480px;">
                                    <i class="bi bi-people-fill text-primary me-1"></i> {{ $todayAg->participants }}
                                </div>
                            @endif
                            <div class="text-end mt-2">
                                <a href="{{ route('agenda.show', $todayAg->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1">
                                    <i class="bi bi-eye me-1"></i> Haree Detallu
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-calendar-check display-4 text-muted opacity-50 d-block mb-2"></i>
                            <h6 class="fw-bold">Seidauk iha agenda ofisiál ba ohin loron.</h6>
                            <p class="small text-muted mb-0">Ita-boot bele haree agenda ba aban ka semana oin iha kalendáriu.</p>
                        </div>
                    @endforelse

                    @if($tomorrowAgendas->isNotEmpty())
                        <div class="border-top pt-3 mt-3">
                            <h6 class="fw-bold text-muted small text-uppercase mb-2">
                                <i class="bi bi-arrow-right-circle text-info me-1"></i>Previsaun ba Aban ({{ today()->addDay()->format('d/m/Y') }}):
                            </h6>
                            <ul class="list-group list-group-flush small">
                                @foreach($tomorrowAgendas as $tomAg)
                                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                                        <div>
                                            <span class="fw-bold text-dark">{{ substr($tomAg->start_time, 0, 5) }}</span> &bull; 
                                            <a href="{{ route('agenda.show', $tomAg->id) }}" class="text-dark text-decoration-none">
                                                {{ $tomAg->title }}
                                            </a>
                                            <div class="text-muted" style="font-size: 0.75rem;"><i class="bi bi-geo-alt"></i> {{ $tomAg->location }}</div>
                                        </div>
                                        <span class="badge {{ $tomAg->status_badge['class'] }}">{{ $tomAg->status_badge['label'] }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right: Monthly Trend Chart & Category Breakdown -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                <div class="card-header bg-transparent border-0 pt-4 px-4 pb-2 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold text-dark mb-0">
                        <i class="bi bi-graph-up-arrow text-primary me-2"></i>Estatístika Atividade Fulan-Fulan ({{ $currentYear }})
                    </h5>
                    <a href="{{ route('agenda.relatorio') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                        Relatóriu Kompletu
                    </a>
                </div>
                <div class="card-body p-4">
                    <div style="height: 240px; position: relative;" class="mb-4">
                        <canvas id="monthlyAgendaChart"></canvas>
                    </div>

                    <h6 class="fw-bold text-dark text-uppercase small mb-3">Distribuisaun tuir Kategoria Atividade:</h6>
                    <div class="row g-2">
                        @foreach($categoryBreakdown->take(6) as $cBreak)
                            <div class="col-6">
                                <div class="p-2 border rounded-3 bg-light d-flex justify-content-between align-items-center">
                                    <div class="small fw-semibold text-truncate me-2">
                                        <i class="bi {{ $cBreak->icon }} text-primary me-1"></i> {{ $cBreak->name }}
                                    </div>
                                    <span class="badge bg-primary rounded-pill">{{ $cBreak->agendas_count }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Upcoming Published Activities Table -->
    <div class="card border-0 shadow-sm rounded-4 bg-white">
        <div class="card-header bg-transparent border-0 pt-4 px-4 pb-2 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="fw-bold text-dark mb-1">
                    <i class="bi bi-calendar-event-fill text-warning me-2"></i>Atividade Sira ne'ebé Sei Hala'o (Upcoming)
                </h5>
                <p class="text-muted small mb-0">Oráriu atividade Ministru nian ne'ebé konfirmadu no publika ona.</p>
            </div>
            <div>
                <a href="{{ route('agenda.index') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                    <i class="bi bi-arrow-right me-1"></i> Haree Lista Kompletu
                </a>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="small text-uppercase text-muted">
                            <th class="ps-4">No. Agenda</th>
                            <th>Data & Oras</th>
                            <th>Kategoria</th>
                            <th>Títulu Atividade</th>
                            <th>Fatin / Lokalizasaun</th>
                            <th>Prioridade</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Asaun</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($upcomingAgendas as $ag)
                            <tr>
                                <td class="ps-4 fw-bold font-monospace text-primary">
                                    {{ $ag->agenda_number }}
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $ag->activity_date->format('d/m/Y') }}</div>
                                    <small class="text-muted">{{ substr($ag->start_time, 0, 5) }} {{ $ag->end_time ? '- ' . substr($ag->end_time, 0, 5) : '' }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        {{ $ag->category_name }}
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark text-truncate" style="max-width: 280px;" title="{{ $ag->title }}">
                                        <a href="{{ route('agenda.show', $ag->id) }}" class="text-dark text-decoration-none">
                                            {{ $ag->title }}
                                        </a>
                                    </div>
                                    @if($ag->participants)
                                        <small class="text-muted d-block text-truncate" style="max-width: 280px;">
                                            <i class="bi bi-people me-1"></i>{{ $ag->participants }}
                                        </small>
                                    @endif
                                </td>
                                <td class="small text-muted">
                                    <i class="bi bi-geo-alt-fill text-danger me-1"></i> {{ $ag->location }}
                                </td>
                                <td>
                                    <span class="badge {{ $ag->priority_badge['class'] }}">{{ $ag->priority_badge['label'] }}</span>
                                </td>
                                <td>
                                    <span class="badge {{ $ag->status_badge['class'] }}">{{ $ag->status_badge['label'] }}</span>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('agenda.show', $ag->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                        Detallu
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-2 opacity-50"></i>
                                    Seidauk iha atividade foun ne'ebé marka atu hala'o.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('monthlyAgendaChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'],
                    datasets: [{
                        label: 'Total Atividade',
                        data: {!! json_encode($monthlyChartData) !!},
                        backgroundColor: '#0b3c68',
                        borderRadius: 6,
                        barThickness: 20,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0 }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush
@endsection
