@extends('layouts.app')

@section('title', 'Painél Sugestões e Crítica Digital')

@section('content')
<div class="container-fluid py-3">

    <!-- Page Header Banner -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 text-white position-relative overflow-hidden" 
         style="background: linear-gradient(135deg, #072542 0%, #0b3c68 55%, #1a5690 100%);">
        <div class="position-absolute end-0 top-0 bottom-0 opacity-10 d-none d-md-flex align-items-center pe-4 pointer-events-none">
            <i class="bi bi-chat-heart-fill" style="font-size: 11rem;"></i>
        </div>
        <div class="card-body p-4 position-relative" style="z-index: 1;">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge bg-warning text-dark px-3 py-1 rounded-pill fw-bold" style="font-size: 0.78rem;">
                            <i class="bi bi-shield-lock-fill me-1"></i> 100% ANÓNIMU & SEGURO
                        </span>
                        <span class="badge bg-white text-primary px-3 py-1 rounded-pill fw-bold" style="font-size: 0.78rem;">
                            <i class="bi bi-building me-1"></i> Ministério do Interior RDTL
                        </span>
                    </div>
                    <h2 class="h3 fw-bold mb-1 text-white">Sugestões e Crítica Digital</h2>
                    <p class="text-white-50 mb-0 small" style="max-width: 650px;">
                        Plataforma ofisiál ba funsionáriu hotu-hotu atu hato'o sugestaun, krítika konstrutiva no proposta hadi'a servisu ho proteksaun anonimatu rigorozu.
                    </p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('sugestaun.create') }}" class="btn btn-warning fw-bold text-dark rounded-pill px-3 shadow-sm">
                        <i class="bi bi-plus-circle-fill me-1"></i> Haruka Sugestaun / Krítika
                    </a>
                    <a href="{{ route('sugestaun.my_submissions') }}" class="btn btn-outline-light rounded-pill px-3">
                        <i class="bi bi-person-fill-lock me-1"></i> Ha'u nia Submisaun 
                        @if(!empty($mySubmissionsCount) && $mySubmissionsCount > 0)
                            <span class="badge bg-warning text-dark ms-1">{{ $mySubmissionsCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('sugestaun.track') }}" class="btn btn-outline-light rounded-pill px-3">
                        <i class="bi bi-search me-1"></i> Akompaña ho Token
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert / Notice on Anonymity -->
    <div class="alert alert-info border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center" role="alert">
        <i class="bi bi-info-circle-fill fs-4 me-3 text-primary"></i>
        <div class="small">
            <strong>Garantia Anonimatu:</strong> Sistema ne'e la rai naran, email, kargu, kontaktu ka foto utilizadór iha rejistu sujestaun. Destinatáriu sira sei haree de'it autor nu'udar <code>ANÓNIMU</code>. Uza Kódigu Protokolu ka Tracking Token privadu atu akompaña resposta.
        </div>
    </div>

    <!-- KPI Metric Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm rounded-3 h-100 bg-white">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="text-muted small fw-semibold">Total Submisaun</span>
                            <h3 class="fw-bold mt-2 mb-0 text-dark">{{ number_format($totalSubmissions) }}</h3>
                        </div>
                        <span class="p-2 bg-primary bg-opacity-10 text-primary rounded-3">
                            <i class="bi bi-collection-fill fs-5"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm rounded-3 h-100 bg-white">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="text-muted small fw-semibold">Pendente Resposta</span>
                            <h3 class="fw-bold mt-2 mb-0 text-warning">{{ number_format($pendenteRespostaCount + $submetiduCount) }}</h3>
                        </div>
                        <span class="p-2 bg-warning bg-opacity-10 text-warning rounded-3">
                            <i class="bi bi-hourglass-split fs-5"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm rounded-3 h-100 bg-white">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="text-muted small fw-semibold">Iha Análise</span>
                            <h3 class="fw-bold mt-2 mb-0 text-info">{{ number_format($emAnaliseCount) }}</h3>
                        </div>
                        <span class="p-2 bg-info bg-opacity-10 text-info rounded-3">
                            <i class="bi bi-search fs-5"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm rounded-3 h-100 bg-white">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="text-muted small fw-semibold">Respondidu</span>
                            <h3 class="fw-bold mt-2 mb-0 text-primary">{{ number_format($respondiduCount) }}</h3>
                        </div>
                        <span class="p-2 bg-primary bg-opacity-10 text-primary rounded-3">
                            <i class="bi bi-chat-dots-fill fs-5"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm rounded-3 h-100 bg-white">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="text-muted small fw-semibold">Rezolvidu</span>
                            <h3 class="fw-bold mt-2 mb-0 text-success">{{ number_format($rezolviduCount) }}</h3>
                        </div>
                        <span class="p-2 bg-success bg-opacity-10 text-success rounded-3">
                            <i class="bi bi-check-circle-fill fs-5"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm rounded-3 h-100 bg-white">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="text-muted small fw-semibold">Arkivadu</span>
                            <h3 class="fw-bold mt-2 mb-0 text-secondary">{{ number_format($arkivaduCount) }}</h3>
                        </div>
                        <span class="p-2 bg-secondary bg-opacity-10 text-secondary rounded-3">
                            <i class="bi bi-archive-fill fs-5"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts & Priority Row -->
    <div class="row g-4 mb-4">
        <!-- Category Distribution Chart -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold text-dark mb-0">
                        <i class="bi bi-pie-chart-fill text-primary me-2"></i>Distribuisaun tuir Kategoria
                    </h5>
                    <span class="badge bg-light text-muted fw-normal">{{ count($categoryBreakdown) }} Kategoria</span>
                </div>
                <div class="card-body p-4">
                    @if($categoryBreakdown->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-inbox display-4 d-block mb-2 text-muted opacity-50"></i>
                            <p class="mb-0">Seidauk iha dadus submisaun kategoria.</p>
                        </div>
                    @else
                        <div style="height: 280px; position: relative;">
                            <canvas id="categoryChart"></canvas>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Priority & Recipient Stats -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                    <h5 class="fw-bold text-dark mb-0">
                        <i class="bi bi-shield-check text-warning me-2"></i>Prioridade & Nivel Destinatáriu
                    </h5>
                </div>
                <div class="card-body p-4">
                    <h6 class="fw-bold text-muted small text-uppercase mb-3">Nivel Prioridade</h6>
                    <div class="row g-2 mb-4">
                        <div class="col-4">
                            <div class="border rounded-3 p-3 text-center bg-danger bg-opacity-10 border-danger border-opacity-25">
                                <span class="badge bg-danger rounded-pill mb-1">Urjente</span>
                                <h4 class="fw-bold mb-0 text-danger">{{ $urgenteCount }}</h4>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="border rounded-3 p-3 text-center bg-warning bg-opacity-10 border-warning border-opacity-25">
                                <span class="badge bg-warning text-dark rounded-pill mb-1">Importante</span>
                                <h4 class="fw-bold mb-0 text-warning">{{ $importanteCount }}</h4>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="border rounded-3 p-3 text-center bg-info bg-opacity-10 border-info border-opacity-25">
                                <span class="badge bg-info text-dark rounded-pill mb-1">Normal</span>
                                <h4 class="fw-bold mb-0 text-info">{{ $normalCount }}</h4>
                            </div>
                        </div>
                    </div>

                    <h6 class="fw-bold text-muted small text-uppercase mb-3">Destinatáriu tuir Hierarkia</h6>
                    <ul class="list-group list-group-flush small">
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span><i class="bi bi-person-fill-check text-primary me-2"></i>Diretor Jerál / Gabinete</span>
                            <span class="badge bg-primary rounded-pill">{{ $levelBreakdown['diretor_geral']->total ?? 0 }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span><i class="bi bi-diagram-3-fill text-info me-2"></i>Diretor Nasionál</span>
                            <span class="badge bg-info text-dark rounded-pill">{{ $levelBreakdown['diretor_nacional']->total ?? 0 }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span><i class="bi bi-diagram-2-fill text-warning me-2"></i>Chefe Departamentu</span>
                            <span class="badge bg-warning text-dark rounded-pill">{{ $levelBreakdown['chefe_departamento']->total ?? 0 }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span><i class="bi bi-folder-check text-success me-2"></i>Chefe Seksaun</span>
                            <span class="badge bg-success rounded-pill">{{ $levelBreakdown['chefe_seccao']->total ?? 0 }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Submissions Table (Zero Author Identity) -->
    <div class="card border-0 shadow-sm rounded-4 bg-white">
        <div class="card-header bg-transparent border-0 pt-4 px-4 pb-2 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="fw-bold text-dark mb-1">
                    <i class="bi bi-clock-history text-primary me-2"></i>Submisaun Recente
                </h5>
                <p class="text-muted small mb-0">Lista submisaun foun ho identidade anónimu rigorozu.</p>
            </div>
            @if(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
                <a href="{{ route('sugestaun.inbox') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                    <i class="bi bi-inbox-fill me-1"></i> Haree Inbox Kompletu
                </a>
            @endif
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="small text-uppercase text-muted">
                            <th class="ps-4">No. Protokolu</th>
                            <th>Kategoria</th>
                            <th>Títulu</th>
                            <th>Destinatáriu</th>
                            <th>Autor</th>
                            <th>Prioridade</th>
                            <th>Status</th>
                            <th>Data</th>
                            <th class="text-end pe-4">Asaun</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentSubmissions as $sub)
                            <tr>
                                <td class="ps-4 fw-bold font-monospace text-primary">
                                    {{ $sub->protocol_number }}
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        {{ $sub->category_name }}
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark text-truncate" style="max-width: 280px;" title="{{ $sub->title }}">
                                        {{ $sub->title }}
                                    </div>
                                </td>
                                <td class="small text-muted">
                                    <i class="bi bi-person-badge me-1"></i>
                                    {{ $sub->recipient_title ?? ucwords(str_replace('_', ' ', $sub->recipient_level)) }}
                                </td>
                                <td>
                                    <span class="badge bg-dark rounded-pill">
                                        <i class="bi bi-incognito me-1"></i> ANÓNIMU
                                    </span>
                                </td>
                                <td>
                                    @if($sub->priority === 'urjente')
                                        <span class="badge bg-danger">Urjente</span>
                                    @elseif($sub->priority === 'importante')
                                        <span class="badge bg-warning text-dark">Importante</span>
                                    @else
                                        <span class="badge bg-info text-dark">Normal</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $statusBadges = [
                                            'submetidu' => ['bg' => 'secondary', 'label' => 'Submetidu'],
                                            'simu_ona' => ['bg' => 'info text-dark', 'label' => 'Simu Ona'],
                                            'em_analise' => ['bg' => 'primary', 'label' => 'Iha Análise'],
                                            'pendente_resposta' => ['bg' => 'warning text-dark', 'label' => 'Pendente Resposta'],
                                            'respondidu' => ['bg' => 'success', 'label' => 'Respondidu'],
                                            'rezolvidu' => ['bg' => 'success', 'label' => 'Rezolvidu'],
                                            'encaminhadu' => ['bg' => 'info text-dark', 'label' => 'Encaminhadu'],
                                            'arkivadu' => ['bg' => 'dark', 'label' => 'Arkivadu'],
                                        ];
                                        $st = $statusBadges[$sub->status] ?? ['bg' => 'secondary', 'label' => ucfirst($sub->status)];
                                    @endphp
                                    <span class="badge bg-{{ $st['bg'] }}">{{ $st['label'] }}</span>
                                </td>
                                <td class="small text-muted">
                                    {{ $sub->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="text-end pe-4">
                                    @if(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
                                        <a href="{{ route('sugestaun.show', $sub->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                            <i class="bi bi-eye me-1"></i> Detallu
                                        </a>
                                    @else
                                        <a href="{{ route('sugestaun.track', ['code' => $sub->protocol_number]) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-2">
                                            <i class="bi bi-search"></i>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-2 opacity-50"></i>
                                    Seidauk iha submisaun rejistada iha sistema.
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
        @if(!$categoryBreakdown->isEmpty())
        const ctx = document.getElementById('categoryChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($categoryBreakdown->pluck('category_name')) !!},
                    datasets: [{
                        label: 'Total Submisaun',
                        data: {!! json_encode($categoryBreakdown->pluck('total')) !!},
                        backgroundColor: '#0b3c68',
                        borderRadius: 6,
                        barThickness: 24,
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
        @endif
    });
</script>
@endpush
@endsection
