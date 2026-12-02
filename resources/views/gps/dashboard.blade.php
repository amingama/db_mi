@extends('layouts.app')

@section('title', 'Dashboard GPS Tracking')
@section('page_title', 'Dashboard GPS Tracking & Servisu Liur')

@section('content')
<div class="container-fluid px-0">
    <!-- Header Banner -->
    <div class="card border-0 shadow-sm mb-4" style="background: linear-gradient(135deg, #072542 0%, #0b3c68 60%, #1a568c 100%); color: white; border-radius: 14px;">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <span class="badge bg-warning text-dark mb-2 px-3 py-1 fw-bold">
                        <i class="bi bi-broadcast me-1"></i> SISTEMA MONITORIZASAUN GPS
                    </span>
                    <h3 class="fw-bold mb-1">Painél Prinsipál GPS & Servisu Liur</h3>
                    <p class="mb-0 text-white-50" style="font-size: 0.95rem;">
                        Monitorizasaun lokalizasaun, movimentu, no atividade ofisiál funsionáriu sira iha tempu reál.
                    </p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('gps.live') }}" class="btn btn-warning fw-bold text-dark shadow-sm">
                        <i class="bi bi-map-fill me-1"></i> Live GPS Map
                    </a>
                    <a href="{{ route('gps.field_work.create') }}" class="btn btn-outline-light shadow-sm">
                        <i class="bi bi-plus-circle me-1"></i> Pedidu Servisu Liur
                    </a>
                    <a href="{{ route('gps.my_tracker') }}" class="btn btn-success shadow-sm">
                        <i class="bi bi-person-bounding-box me-1"></i> Ha'u-nia Tracker
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- 7 KPI CARDS -->
    <div class="row g-3 mb-4">
        <!-- Total Funcionarios -->
        <div class="col-6 col-md-3 col-xl">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; border-left: 4px solid #0b3c68 !important;">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted small text-uppercase fw-semibold" style="font-size: 0.72rem;">Total Funsionáriu</span>
                            <h3 class="fw-bold text-dark mb-0 mt-1">{{ number_format($totalFuncionarios) }}</h3>
                        </div>
                        <div class="p-2 bg-primary bg-opacity-10 rounded-circle text-primary">
                            <i class="bi bi-people-fill fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- In Office -->
        <div class="col-6 col-md-3 col-xl">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; border-left: 4px solid #198754 !important;">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted small text-uppercase fw-semibold" style="font-size: 0.72rem;">Iha Eskritóriu</span>
                            <h3 class="fw-bold text-success mb-0 mt-1">{{ number_format($countInOffice) }}</h3>
                        </div>
                        <div class="p-2 bg-success bg-opacity-10 rounded-circle text-success">
                            <i class="bi bi-building-check fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Outside Office -->
        <div class="col-6 col-md-3 col-xl">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; border-left: 4px solid #fd7e14 !important;">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted small text-uppercase fw-semibold" style="font-size: 0.72rem;">Iha Liur (Sai)</span>
                            <h3 class="fw-bold text-warning mb-0 mt-1">{{ number_format($countOutside) }}</h3>
                        </div>
                        <div class="p-2 bg-warning bg-opacity-10 rounded-circle text-warning">
                            <i class="bi bi-box-arrow-right fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Official Duty -->
        <div class="col-6 col-md-3 col-xl">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; border-left: 4px solid #0d6efd !important;">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted small text-uppercase fw-semibold" style="font-size: 0.72rem;">Servisu Ofisiál</span>
                            <h3 class="fw-bold text-primary mb-0 mt-1">{{ number_format($countOfficialDuty) }}</h3>
                        </div>
                        <div class="p-2 bg-primary bg-opacity-10 rounded-circle text-primary">
                            <i class="bi bi-briefcase-fill fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- GPS Active -->
        <div class="col-6 col-md-3 col-xl">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; border-left: 4px solid #20c997 !important;">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted small text-uppercase fw-semibold" style="font-size: 0.72rem;">GPS Ativu</span>
                            <h3 class="fw-bold text-info mb-0 mt-1">{{ number_format($countActiveGps) }}</h3>
                        </div>
                        <div class="p-2 bg-info bg-opacity-10 rounded-circle text-info">
                            <i class="bi bi-geo-alt-fill fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Location Unavailable -->
        <div class="col-6 col-md-3 col-xl">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; border-left: 4px solid #6c757d !important;">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted small text-uppercase fw-semibold" style="font-size: 0.72rem;">GPS La Disponivel</span>
                            <h3 class="fw-bold text-secondary mb-0 mt-1">{{ number_format($countUnavailable) }}</h3>
                        </div>
                        <div class="p-2 bg-secondary bg-opacity-10 rounded-circle text-secondary">
                            <i class="bi bi-geo fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Field Work -->
        <div class="col-6 col-md-3 col-xl">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; border-left: 4px solid #dc3545 !important;">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted small text-uppercase fw-semibold" style="font-size: 0.72rem;">Pedidu Pendente</span>
                            <h3 class="fw-bold text-danger mb-0 mt-1">{{ number_format($pendingFieldWorkCount) }}</h3>
                        </div>
                        <div class="p-2 bg-danger bg-opacity-10 rounded-circle text-danger">
                            <i class="bi bi-hourglass-split fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN SECTION: LIVE PREVIEW MAP & RECENT ALERTS -->
    <div class="row g-4 mb-4">
        <!-- Live Mini Map -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                    <div class="d-flex align-items-center gap-2">
                        <span class="spinner-grow spinner-grow-sm text-danger" role="status"></span>
                        <h6 class="fw-bold mb-0 text-dark">Live Map Preview (Tempu Reál)</h6>
                    </div>
                    <div class="d-flex gap-2 align-items-center">
                        <small class="text-muted" id="lastUpdatedPreview">Atualizadu: Agora</small>
                        <a href="{{ route('gps.live') }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-arrows-fullscreen me-1"></i> Mapa Kompletu
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div id="previewMap" style="height: 400px; width: 100%; border-bottom-left-radius: 14px; border-bottom-right-radius: 14px;"></div>
                </div>
            </div>
        </div>

        <!-- Movement Alerts & Status Feed -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-bell-fill text-warning me-2"></i>Notifikasaun Movimentu
                    </h6>
                    <span class="badge bg-light text-dark">{{ count($recentLogs) }} Ikus</span>
                </div>
                <div class="card-body p-3" style="max-height: 400px; overflow-y: auto;">
                    @forelse($recentLogs as $log)
                        <div class="d-flex align-items-start gap-2 mb-3 pb-2 border-bottom border-light">
                            <div class="rounded-circle p-2 mt-1 {{ $log->status_at_time == 'OUTSIDE OFFICE' ? 'bg-warning bg-opacity-25 text-warning' : ($log->status_at_time == 'RETURNED TO OFFICE' ? 'bg-success bg-opacity-25 text-success' : 'bg-primary bg-opacity-25 text-primary') }}">
                                <i class="bi {{ $log->status_at_time == 'OUTSIDE OFFICE' ? 'bi-box-arrow-right' : ($log->status_at_time == 'RETURNED TO OFFICE' ? 'bi-box-arrow-in-left' : 'bi-geo-alt') }} fs-6"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between">
                                    <strong class="small text-dark">{{ $log->funcionario->naran_kompletu ?? 'Funsionáriu' }}</strong>
                                    <small class="text-muted" style="font-size: 0.72rem;">{{ $log->recorded_at ? $log->recorded_at->format('H:i') : '' }}</small>
                                </div>
                                <div class="small text-muted" style="font-size: 0.8rem;">
                                    <span class="badge {{ $log->status_badge_class }} py-0 px-1">{{ $log->status_at_time }}</span>
                                    • Distánsia: {{ round($log->distance_from_office_meters) }}m husi eskritóriu
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-bell-slash fs-2 mb-2 d-block"></i>
                            <p class="small mb-0">Seidauk iha rejistu movimentu foun ohin loron.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- EMPLOYEE MONITORING TABLE -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px;">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
            <div>
                <h6 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-table text-primary me-2"></i>Tabela Monitorizasaun Funsionáriu (Sesaun Ativu)
                </h6>
                <small class="text-muted">Lista funsionáriu ne'ebé GPS ativu ka iha servisu liur</small>
            </div>
            <a href="{{ route('gps.history') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-clock-history me-1"></i> Haree Istóriku Kompletu
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.88rem;">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3" style="width: 50px;">No.</th>
                            <th>Naran Funsionáriu</th>
                            <th>Unidade Orgánika</th>
                            <th>Oras Hahú / Sai</th>
                            <th>Status GPS</th>
                            <th>Lokalizasaun Koordinada</th>
                            <th>Destinu Servisu</th>
                            <th>Atualizadu Ikus</th>
                            <th class="text-end pe-3">Asaun</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($activeSessions as $idx => $session)
                            @php $func = $session->funcionario; @endphp
                            <tr>
                                <td class="ps-3 text-muted fw-bold">{{ $idx + 1 }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $func->naran_kompletu ?? 'N/A' }}</div>
                                    <small class="text-muted">{{ $func->kargo_actual ?: ($func->cargo ?? 'Staff') }} (ID: {{ $func->numero_id ?? '-' }})</small>
                                </td>
                                <td>
                                    <div class="small fw-semibold">{{ $func->diresaun_geral ?? '-' }}</div>
                                    <small class="text-muted">{{ $func->departamento ?? $func->diresaun_nacional ?? '-' }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        <i class="bi bi-clock me-1 text-primary"></i>{{ $session->start_time ? $session->start_time->format('H:i') : '-' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge {{ $session->status_badge_class }}">
                                        {{ $session->status }}
                                    </span>
                                    @if($session->current_battery)
                                        <div class="small text-muted mt-1" style="font-size: 0.72rem;">
                                            <i class="bi bi-battery-charging text-success me-1"></i>{{ $session->current_battery }}%
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @if($session->current_latitude && $session->current_longitude)
                                        <code class="small text-dark">{{ number_format($session->current_latitude, 5) }}, {{ number_format($session->current_longitude, 5) }}</code>
                                        <div class="small text-muted" style="font-size: 0.72rem;">
                                            Presizaun: &plusmn;{{ round($session->current_accuracy ?? 0) }}m
                                        </div>
                                    @else
                                        <span class="text-muted small">Seidauk iha pontu</span>
                                    @endif
                                </td>
                                <td>
                                    @if($session->fieldWorkRequest)
                                        <span class="badge bg-info text-dark">
                                            <i class="bi bi-geo-alt-fill me-1"></i>{{ $session->fieldWorkRequest->destinu }}
                                        </span>
                                        <div class="small text-muted text-truncate" style="max-width: 150px;">
                                            {{ $session->fieldWorkRequest->objetivu_servisu }}
                                        </div>
                                    @else
                                        <span class="text-muted small">Eskritóriu Prinsipál</span>
                                    @endif
                                </td>
                                <td>
                                    <small class="text-muted">
                                        {{ $session->last_ping_at ? $session->last_ping_at->diffForHumans() : 'Seidauk iha ping' }}
                                    </small>
                                </td>
                                <td class="text-end pe-3">
                                    <a href="{{ route('gps.route.detail', $session->id) }}" class="btn btn-sm btn-outline-primary" title="Haree Rota">
                                        <i class="bi bi-signpost-2"></i> Rota
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-4 text-muted">
                                    <i class="bi bi-geo-alt fs-2 mb-2 d-block"></i>
                                    La iha sesaun GPS ne'ebé ativu iha momentu ne'e.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ANALYTICS CHARTS -->
    <div class="row g-4 mb-4">
        <!-- Distribution Chart -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-pie-chart-fill text-primary me-2"></i>Status Distribusaun Funsionáriu
                    </h6>
                </div>
                <div class="card-body p-4 d-flex align-items-center justify-content-center">
                    <div style="max-width: 320px; width: 100%;">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Org Unit Breakdown -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-bar-chart-fill text-success me-2"></i>Funsionáriu tuir Diresaun Jerál
                    </h6>
                </div>
                <div class="card-body p-4">
                    <canvas id="unitChart" height="180"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Initialize Leaflet Mini-Map
    const officeLat = {{ $geofence ? $geofence->latitude : -8.5568600 }};
    const officeLng = {{ $geofence ? $geofence->longitude : 125.5786600 }};
    const officeRadius = {{ $geofence ? $geofence->radius_meters : 100 }};

    const map = L.map('previewMap').setView([officeLat, officeLng], 15);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    // Office Circle
    const officeCircle = L.circle([officeLat, officeLng], {
        color: '#c8102e',
        fillColor: '#fed100',
        fillOpacity: 0.25,
        radius: officeRadius,
        weight: 2
    }).addTo(map).bindPopup('<b>{{ $geofence ? $geofence->name : "Eskritóriu MI" }}</b><br>Radius: ' + officeRadius + 'm');

    // Office Headquarters Marker
    const officeIcon = L.divIcon({
        className: 'office-pin',
        html: '<div style="background: #c8102e; color: white; border-radius: 50%; width: 34px; height: 34px; display: flex; align-items: center; justify-content: center; border: 2px solid white; box-shadow: 0 2px 6px rgba(0,0,0,0.4);"><i class="bi bi-building"></i></div>',
        iconSize: [34, 34],
        iconAnchor: [17, 17]
    });
    L.marker([officeLat, officeLng], { icon: officeIcon }).addTo(map)
        .bindPopup('<b>Edifísiu Prinsipál MI</b>');

    // Add active sessions markers
    let markersLayer = L.layerGroup().addTo(map);

    function refreshMarkers() {
        fetch("{{ route('gps.api.live_positions') }}")
            .then(res => res.json())
            .then(data => {
                markersLayer.clearLayers();
                if (data.positions && data.positions.length > 0) {
                    data.positions.forEach(p => {
                        if (!p.latitude || !p.longitude) return;

                        let color = '#20c997';
                        if (p.status === 'OUTSIDE OFFICE') color = '#fd7e14';
                        if (p.status === 'ON OFFICIAL DUTY') color = '#0d6efd';
                        if (p.status === 'LOCATION UNAVAILABLE') color = '#6c757d';

                        const userIcon = L.divIcon({
                            className: 'user-marker',
                            html: `<div style="background: ${color}; color: white; border-radius: 50%; width: 28px; height: 28px; display: flex; align-items: center; justify-content: center; border: 2px solid white; box-shadow: 0 2px 6px rgba(0,0,0,0.35); font-size: 13px;"><i class="bi bi-person-fill"></i></div>`,
                            iconSize: [28, 28],
                            iconAnchor: [14, 14]
                        });

                        const popupHtml = `
                            <div style="min-width: 180px;">
                                <strong style="font-size: 13px;">${p.naran}</strong><br>
                                <span class="badge" style="background:${color}; color:white;">${p.status}</span><br>
                                <small class="text-muted">${p.kargo} - ${p.diresaun_geral}</small><br>
                                <small>Velocidade: ${p.speed || 0} km/h</small><br>
                                <small>Ping: ${p.last_ping}</small>
                            </div>
                        `;

                        L.marker([p.latitude, p.longitude], { icon: userIcon })
                            .addTo(markersLayer)
                            .bindPopup(popupHtml);
                    });
                }
                const now = new Date();
                const timeStr = now.toLocaleTimeString('tet-TL', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
                const el = document.getElementById('lastUpdatedPreview');
                if (el) el.innerText = 'Atualizadu: ' + timeStr;
            })
            .catch(err => console.error("Error refreshing live positions:", err));
    }

    refreshMarkers();
    setInterval(refreshMarkers, 20000); // Polling every 20s

    // 2. Status Distribution Pie Chart
    const ctxStatus = document.getElementById('statusChart').getContext('2d');
    new Chart(ctxStatus, {
        type: 'doughnut',
        data: {
            labels: ['Iha Eskritóriu', 'Iha Liur', 'Servisu Ofisiál', 'GPS La Disponivel'],
            datasets: [{
                data: [{{ $countInOffice }}, {{ $countOutside }}, {{ $countOfficialDuty }}, {{ $countUnavailable }}],
                backgroundColor: ['#198754', '#fd7e14', '#0d6efd', '#6c757d'],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });

    // 3. Org Unit Bar Chart
    const ctxUnit = document.getElementById('unitChart').getContext('2d');
    const unitLabels = {!! json_encode($unitBreakdown->pluck('unidade')) !!};
    const unitData = {!! json_encode($unitBreakdown->pluck('total')) !!};

    new Chart(ctxUnit, {
        type: 'bar',
        data: {
            labels: unitLabels,
            datasets: [{
                label: 'Total Funsionáriu',
                data: unitData,
                backgroundColor: '#0b3c68',
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 } },
                x: { ticks: { autoSkip: false, maxRotation: 45, minRotation: 0 } }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });
});
</script>
@endsection
