@extends('layouts.app')

@section('title', 'Dashboard Karta Digital - Ministério do Interior')
@section('page_title', 'Dashboard Karta Digital')

@section('content')
<div class="container-fluid px-0">

    <!-- Header Banner -->
    <div class="card border-0 shadow-sm rounded-4 bg-white mb-4 overflow-hidden">
        <div class="card-body p-4 position-relative" style="background: linear-gradient(135deg, #072542 0%, #0b3c68 100%);">
            <div class="row align-items-center text-white">
                <div class="col-lg-8">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge bg-warning text-dark px-3 py-1 font-monospace fw-bold">
                            <i class="bi bi-envelope-paper-fill me-1"></i>SISTEMA KARTA DIGITAL
                        </span>
                        <span class="badge bg-white bg-opacity-25 text-white">
                            <i class="bi bi-shield-check me-1"></i>Governo Eletróniku MI
                        </span>
                    </div>
                    <h3 class="fw-bold mb-1">Painél Prinsipál Karta Tama & Karta Sai</h3>
                    <p class="text-white-50 small mb-0">
                        Jestaun integradu ba karta ofisiál, workflow aprovasaun tuir hierarkia organika, distribuisaun, dispozisaun no arquivu digital Ministério do Interior.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                    <div class="d-inline-flex flex-wrap gap-2">
                        <a href="{{ route('karta_digital.karta_tama.create') }}" class="btn btn-warning text-dark fw-bold shadow-sm">
                            <i class="bi bi-inbox-fill me-1"></i>Rejistu Karta Tama
                        </a>
                        <a href="{{ route('karta_digital.karta_sai.create') }}" class="btn btn-light text-primary fw-bold shadow-sm">
                            <i class="bi bi-send-plus-fill me-1"></i>Kria Karta Sai
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert for Approvals waiting for current user -->
    @if($myPendingApprovals->isNotEmpty())
        <div class="alert alert-warning border-warning shadow-sm rounded-3 d-flex align-items-center justify-content-between p-3 mb-4">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle bg-warning text-dark p-2 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                    <i class="bi bi-bell-fill fs-5"></i>
                </div>
                <div>
                    <h6 class="fw-bold mb-0 text-dark">Ita-boot iha {{ $myPendingApprovals->count() }} Karta Sai ne'ebé hein ita-boot nia aprovasaun!</h6>
                    <small class="text-muted">Favor haree no fó despaxu/aprovasaun tuir hierarkia organika.</small>
                </div>
            </div>
            <a href="{{ route('karta_digital.karta_sai.index', ['tab' => 'pendente']) }}" class="btn btn-sm btn-dark px-3 fw-bold">
                Haree Karta Sira <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    @endif

    <!-- 8 KPI Summary Cards -->
    <div class="row g-3 mb-4">
        <!-- 1. Total Karta Tama -->
        <div class="col-6 col-md-3 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 bg-white h-100 p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold">Totál Karta Tama</span>
                    <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-2">
                        <i class="bi bi-inbox-fill fs-5"></i>
                    </div>
                </div>
                <h3 class="fw-bold text-dark mb-0">{{ number_format($totalIncoming) }}</h3>
                <small class="text-muted mt-1 d-block"><i class="bi bi-arrow-down-left text-success me-1"></i>Incoming</small>
            </div>
        </div>

        <!-- 2. Total Karta Sai -->
        <div class="col-6 col-md-3 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 bg-white h-100 p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold">Totál Karta Sai</span>
                    <div class="rounded-3 bg-info bg-opacity-10 text-info p-2">
                        <i class="bi bi-send-fill fs-5"></i>
                    </div>
                </div>
                <h3 class="fw-bold text-dark mb-0">{{ number_format($totalOutgoing) }}</h3>
                <small class="text-muted mt-1 d-block"><i class="bi bi-arrow-up-right text-info me-1"></i>Outgoing</small>
            </div>
        </div>

        <!-- 3. Karta Tama Pendente -->
        <div class="col-6 col-md-3 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 bg-white h-100 p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold">Karta Tama Pendente</span>
                    <div class="rounded-3 bg-warning bg-opacity-10 text-warning p-2">
                        <i class="bi bi-clock-history fs-5"></i>
                    </div>
                </div>
                <h3 class="fw-bold text-warning mb-0">{{ number_format($pendingIncoming) }}</h3>
                <small class="text-muted mt-1 d-block">Hein distribuisaun</small>
            </div>
        </div>

        <!-- 4. Pendente Aprovasaun (Karta Sai) -->
        <div class="col-6 col-md-3 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 bg-white h-100 p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold">Pendente Aprovasaun</span>
                    <div class="rounded-3 bg-danger bg-opacity-10 text-danger p-2">
                        <i class="bi bi-hourglass-split fs-5"></i>
                    </div>
                </div>
                <h3 class="fw-bold text-danger mb-0">{{ number_format($pendingApprovals) }}</h3>
                <small class="text-muted mt-1 d-block">Iha workflow hierarkia</small>
            </div>
        </div>

        <!-- 5. Karta Aprovadu -->
        <div class="col-6 col-md-3 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 bg-white h-100 p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold">Karta Aprovadu</span>
                    <div class="rounded-3 bg-success bg-opacity-10 text-success p-2">
                        <i class="bi bi-check-circle-fill fs-5"></i>
                    </div>
                </div>
                <h3 class="fw-bold text-success mb-0">{{ number_format($approvedOutgoing) }}</h3>
                <small class="text-muted mt-1 d-block">Prontu atu haruka</small>
            </div>
        </div>

        <!-- 6. Karta Rejeitadu -->
        <div class="col-6 col-md-3 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 bg-white h-100 p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold">Karta Rejeitadu</span>
                    <div class="rounded-3 bg-secondary bg-opacity-10 text-secondary p-2">
                        <i class="bi bi-x-circle-fill fs-5"></i>
                    </div>
                </div>
                <h3 class="fw-bold text-secondary mb-0">{{ number_format($rejectedOutgoing) }}</h3>
                <small class="text-muted mt-1 d-block">Presiza revizaun</small>
            </div>
        </div>

        <!-- 7. Karta Enviadu -->
        <div class="col-6 col-md-3 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 bg-white h-100 p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold">Karta Enviadu</span>
                    <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-2">
                        <i class="bi bi-send-check-fill fs-5"></i>
                    </div>
                </div>
                <h3 class="fw-bold text-primary mb-0">{{ number_format($sentOutgoing) }}</h3>
                <small class="text-muted mt-1 d-block">Haruka ona ba esternu</small>
            </div>
        </div>

        <!-- 8. Totál Arquivu Digital -->
        <div class="col-6 col-md-3 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 bg-white h-100 p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-semibold">Folder & Arquivu</span>
                    <div class="rounded-3 text-white p-2" style="background-color: #7c3aed;">
                        <i class="bi bi-folder-fill fs-5"></i>
                    </div>
                </div>
                <h3 class="fw-bold mb-0" style="color: #7c3aed;">{{ number_format($totalFolders) }}</h3>
                <small class="text-muted mt-1 d-block">{{ $totalArchived }} karta arquivadu</small>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row g-3 mb-4">
        <!-- Monthly Trend Chart -->
        <div class="col-12 col-xl-8">
            <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-graph-up me-2 text-primary"></i>Tendénsia Karta Tama & Karta Sai (Tinan {{ $currentYear }})</h6>
                        <small class="text-muted">Komparasaun movimentu karta kada fulan</small>
                    </div>
                    <span class="badge bg-light text-dark border">Mensál</span>
                </div>
                <div class="card-body p-3 p-md-4">
                    <div style="height: 300px;">
                        <canvas id="monthlyTrendChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Destination Institutions Chart -->
        <div class="col-12 col-xl-4">
            <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                <div class="card-header bg-white py-3 px-4 border-bottom">
                    <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-building me-2 text-info"></i>Karta Sai tuir Ministériu & Embaixada</h6>
                    <small class="text-muted">Destinatáriu esternu prinsipál</small>
                </div>
                <div class="card-body p-3 p-md-4">
                    @if($lettersByMinistry->isEmpty() && $lettersByEmbassy->isEmpty())
                        <div class="py-5 text-center text-muted">
                            <i class="bi bi-pie-chart fs-1 d-block mb-2 text-secondary"></i>
                            <span class="small">Seidauk iha dadus karta sai esterna ne'ebé rejistadu.</span>
                        </div>
                    @else
                        <h6 class="small fw-bold text-uppercase text-muted mb-2">Ministériu IX Governu</h6>
                        <ul class="list-group list-group-flush mb-3">
                            @foreach($lettersByMinistry as $lm)
                                <li class="list-group-item px-0 py-1 d-flex justify-content-between align-items-center border-0 small">
                                    <span class="text-truncate me-2"><i class="bi bi-chevron-right text-primary small me-1"></i>{{ $lm->recipient_institution_name }}</span>
                                    <span class="badge bg-primary rounded-pill">{{ $lm->total }}</span>
                                </li>
                            @endforeach
                        </ul>

                        <h6 class="small fw-bold text-uppercase text-muted mb-2">Embaixada</h6>
                        <ul class="list-group list-group-flush">
                            @foreach($lettersByEmbassy as $le)
                                <li class="list-group-item px-0 py-1 d-flex justify-content-between align-items-center border-0 small">
                                    <span class="text-truncate me-2"><i class="bi bi-chevron-right text-info small me-1"></i>{{ $le->recipient_institution_name }}</span>
                                    <span class="badge bg-info rounded-pill">{{ $le->total }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Lists Row -->
    <div class="row g-3">
        <!-- Recent Incoming -->
        <div class="col-12 col-xl-6">
            <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-inbox-fill text-primary me-2"></i>Karta Tama Foun Simu</h6>
                    <a href="{{ route('karta_digital.karta_tama.index') }}" class="btn btn-xs btn-outline-primary">Haree Hotu</a>
                </div>
                <div class="card-body p-0">
                    @if($recentIncoming->isEmpty())
                        <div class="p-4 text-center text-muted small">Seidauk iha karta tama.</div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th>Númeru / Asuntu</th>
                                        <th>Remetente</th>
                                        <th>Data Simu</th>
                                        <th>Status</th>
                                        <th class="text-end">Asaun</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentIncoming as $inc)
                                        <tr>
                                            <td>
                                                <div class="fw-bold text-dark font-monospace">{{ $inc->reference_number }}</div>
                                                <div class="text-truncate text-muted" style="max-width: 180px;">{{ $inc->subject }}</div>
                                            </td>
                                            <td>
                                                <span class="text-truncate d-block" style="max-width: 130px;">
                                                    {{ $inc->sender_institution_name ?? $inc->sender_name }}
                                                </span>
                                            </td>
                                            <td>{{ $inc->received_date?->format('d/m/Y') }}</td>
                                            <td>
                                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary">{{ ucfirst($inc->status) }}</span>
                                            </td>
                                            <td class="text-end">
                                                <a href="{{ route('karta_digital.karta_tama.show', $inc->id) }}" class="btn btn-sm btn-light border py-0 px-2" title="Detallu">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Recent Outgoing -->
        <div class="col-12 col-xl-6">
            <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-send-fill text-info me-2"></i>Karta Sai Foun Rejistadu</h6>
                    <a href="{{ route('karta_digital.karta_sai.index') }}" class="btn btn-xs btn-outline-info">Haree Hotu</a>
                </div>
                <div class="card-body p-0">
                    @if($recentOutgoing->isEmpty())
                        <div class="p-4 text-center text-muted small">Seidauk iha karta sai.</div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th>Númeru / Asuntu</th>
                                        <th>Destinatáriu</th>
                                        <th>Data</th>
                                        <th>Status</th>
                                        <th class="text-end">Asaun</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentOutgoing as $out)
                                        <tr>
                                            <td>
                                                <div class="fw-bold text-dark font-monospace">{{ $out->reference_number }}</div>
                                                <div class="text-truncate text-muted" style="max-width: 180px;">{{ $out->subject }}</div>
                                            </td>
                                            <td>
                                                <span class="text-truncate d-block" style="max-width: 130px;">
                                                    {{ $out->recipient_institution_name ?? $out->recipient_name }}
                                                </span>
                                            </td>
                                            <td>{{ $out->document_date?->format('d/m/Y') }}</td>
                                            <td>
                                                @php
                                                    $badgeColor = match($out->status) {
                                                        'aprovado' => 'success',
                                                        'enviado' => 'primary',
                                                        'rejeitado' => 'danger',
                                                        'pendente_aprovacao', 'em_aprovacao' => 'warning text-dark',
                                                        default => 'secondary',
                                                    };
                                                @endphp
                                                <span class="badge bg-{{ $badgeColor }}">{{ ucfirst(str_replace('_', ' ', $out->status)) }}</span>
                                            </td>
                                            <td class="text-end">
                                                <a href="{{ route('karta_digital.karta_sai.show', $out->id) }}" class="btn btn-sm btn-light border py-0 px-2" title="Detallu">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('monthlyTrendChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'],
                datasets: [
                    {
                        label: 'Karta Tama',
                        data: {!! json_encode(array_values($incomingMonthly)) !!},
                        backgroundColor: '#0b3c68',
                        borderRadius: 6,
                    },
                    {
                        label: 'Karta Sai',
                        data: {!! json_encode(array_values($outgoingMonthly)) !!},
                        backgroundColor: '#0284c7',
                        borderRadius: 6,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    }
});
</script>
@endpush
@endsection
