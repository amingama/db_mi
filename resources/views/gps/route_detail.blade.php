@extends('layouts.app')

@section('title', 'Detallu Rota Viajen GPS')
@section('page_title', 'Detallu Rota Viajen GPS')

@section('styles')
<style>
    #routeMap {
        height: 520px;
        width: 100%;
        border-radius: 12px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.06);
    }
    .playback-card {
        background: #ffffff;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
    }
</style>
@endsection

@section('content')
<div class="container-fluid px-0">
    <!-- Header Back Navigation -->
    <div class="mb-3 d-flex justify-content-between align-items-center">
        <a href="{{ route('gps.history') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Fila ba Istóriku
        </a>
        <div class="d-flex gap-2">
            <a href="{{ route('gps.live') }}" class="btn btn-sm btn-outline-danger">
                <i class="bi bi-broadcast me-1"></i> Live Map
            </a>
            <button onclick="window.print()" class="btn btn-sm btn-outline-dark">
                <i class="bi bi-printer me-1"></i> Imprime Rota
            </button>
        </div>
    </div>

    <!-- Summary Info Card -->
    @php
        $func = $session->funcionario;
        $fw = $session->fieldWorkRequest;
        $mins = $session->start_time && $session->end_time ? $session->start_time->diffInMinutes($session->end_time) : ($session->start_time ? $session->start_time->diffInMinutes(now()) : 0);
        $hrs = floor($mins / 60);
        $remainingMins = $mins % 60;
        $durationFormatted = ($hrs > 0 ? "{$hrs} oras " : "") . "{$remainingMins} minutu";
    @endphp

    <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px; border-left: 5px solid #0b3c68 !important;">
        <div class="card-body p-4">
            <div class="row g-3 align-items-center">
                <div class="col-lg-6">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle bg-primary bg-opacity-10 p-3 text-primary">
                            <i class="bi bi-person-badge-fill fs-2"></i>
                        </div>
                        <div>
                            <span class="badge {{ $session->status_badge_class }} mb-1">{{ $session->status }}</span>
                            <h4 class="fw-bold mb-0 text-dark">{{ $func->naran_kompletu ?? 'N/A' }}</h4>
                            <div class="text-muted small">
                                <strong>ID:</strong> {{ $func->numero_id ?? '-' }} &bull;
                                <strong>Kargu:</strong> {{ $func->kargo_actual ?: ($func->cargo ?? 'Staff') }} &bull;
                                <strong>Unidade:</strong> {{ $func->diresaun_geral ?? '-' }}
                            </div>
                        </div>
                    </div>
                    @if($fw)
                        <div class="mt-3 p-3 bg-light rounded border">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <i class="bi bi-briefcase-fill text-primary"></i>
                                <strong class="text-dark">Servisu Liur Ofisiál:</strong>
                                <span class="badge bg-primary">{{ $fw->destinu }}</span>
                            </div>
                            <div class="small text-muted mb-1"><strong>Objetivu:</strong> {{ $fw->objetivu_servisu }}</div>
                            <div class="small text-muted"><strong>Deskrisaun:</strong> {{ $fw->deskrisaun_atividade }}</div>
                        </div>
                    @endif
                </div>

                <div class="col-lg-6">
                    <div class="row g-2 text-center">
                        <div class="col-4">
                            <div class="p-3 bg-light rounded border">
                                <small class="text-muted text-uppercase fw-semibold" style="font-size: 0.7rem;">Distánsia Totál</small>
                                <h4 class="fw-bold text-dark mb-0 mt-1">{{ number_format($session->total_distance_km, 2) }} km</h4>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 bg-light rounded border">
                                <small class="text-muted text-uppercase fw-semibold" style="font-size: 0.7rem;">Durasaun</small>
                                <h4 class="fw-bold text-dark mb-0 mt-1" style="font-size: 1.2rem;">{{ $durationFormatted }}</h4>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 bg-light rounded border">
                                <small class="text-muted text-uppercase fw-semibold" style="font-size: 0.7rem;">Pontu GPS</small>
                                <h4 class="fw-bold text-primary mb-0 mt-1">{{ count($logs) }} pontu</h4>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3 small text-muted d-flex justify-content-between px-2">
                        <span><i class="bi bi-clock-history me-1"></i> Hahú: <strong>{{ $session->start_time ? $session->start_time->format('d/m/Y H:i:s') : '-' }}</strong></span>
                        <span><i class="bi bi-flag-fill me-1"></i> Remata: <strong>{{ $session->end_time ? $session->end_time->format('d/m/Y H:i:s') : ($session->is_active ? 'La\'o hela' : '-') }}</strong></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MAP & PLAYBACK SECTION -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px;">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0 text-dark">
                <i class="bi bi-map-fill text-danger me-2"></i>Mapa Rota & Trajetória GPS
            </h6>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-secondary">{{ count($logs) }} pontu gravadu</span>
            </div>
        </div>
        <div class="card-body p-3">
            <!-- Map Canvas -->
            <div id="routeMap"></div>

            <!-- Route Playback Controls -->
            @if(count($logs) > 1)
            <div class="playback-card p-3 mt-3 shadow-sm">
                <div class="row g-2 align-items-center">
                    <div class="col-auto">
                        <button id="btnPlayPause" class="btn btn-primary btn-sm px-3">
                            <i class="bi bi-play-fill me-1" id="playIcon"></i> <span id="playText">Play Rota</span>
                        </button>
                        <button id="btnReset" class="btn btn-outline-secondary btn-sm ms-1">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </button>
                    </div>
                    <div class="col">
                        <input type="range" class="form-range" id="routeSlider" min="0" max="{{ count($logs) - 1 }}" value="0">
                    </div>
                    <div class="col-auto text-end small text-muted" style="min-width: 140px;">
                        <span id="playbackTimeDisplay">--:--:--</span>
                    </div>
                    <div class="col-auto">
                        <select id="playSpeed" class="form-select form-select-sm" style="width: 80px;">
                            <option value="1">1x</option>
                            <option value="2" selected>2x</option>
                            <option value="5">5x</option>
                            <option value="10">10x</option>
                        </select>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- BREADCRUMBS GPS LOG TABLE -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px;">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0 text-dark">
                <i class="bi bi-list-check text-success me-2"></i>Rejistu Pontu GPS (Breadcrumbs)
            </h6>
            <small class="text-muted">Totál {{ count($logs) }} pontu gravadu husi aparéllu</small>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.85rem;">
                    <thead class="table-light sticky-top">
                        <tr>
                            <th class="ps-3" style="width: 50px;">#</th>
                            <th>Oras Gravadu</th>
                            <th>Koordinada (Lat, Lng)</th>
                            <th>Presizaun (Accuracy)</th>
                            <th>Velocidade</th>
                            <th>Distánsia husi Eskritóriu</th>
                            <th>Status iha Momentu</th>
                            <th>Bateria</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $idx => $log)
                            <tr>
                                <td class="ps-3 text-muted fw-bold">{{ $idx + 1 }}</td>
                                <td>
                                    <strong>{{ $log->recorded_at ? $log->recorded_at->format('H:i:s') : '-' }}</strong>
                                </td>
                                <td>
                                    <code>{{ number_format($log->latitude, 6) }}, {{ number_format($log->longitude, 6) }}</code>
                                </td>
                                <td>&plusmn;{{ round($log->accuracy ?? 0) }} metru</td>
                                <td>{{ number_format($log->speed ?? 0, 1) }} km/h</td>
                                <td>{{ round($log->distance_from_office_meters) }}m</td>
                                <td>
                                    <span class="badge {{ $log->status_badge_class }}">
                                        {{ $log->status_at_time }}
                                    </span>
                                </td>
                                <td>
                                    @if($log->battery_level)
                                        <i class="bi bi-battery-charging text-success me-1"></i>{{ $log->battery_level }}%
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    Seidauk iha pontu koordinada gravadu ba sesaun ne'e.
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

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const logs = {!! json_encode($logs) !!};
    const officeLat = {{ $geofence ? $geofence->latitude : -8.5568600 }};
    const officeLng = {{ $geofence ? $geofence->longitude : 125.5786600 }};
    const officeRadius = {{ $geofence ? $geofence->radius_meters : 100 }};

    // Center point
    let initialLat = officeLat;
    let initialLng = officeLng;
    if (logs.length > 0 && logs[0].latitude && logs[0].longitude) {
        initialLat = logs[0].latitude;
        initialLng = logs[0].longitude;
    }

    const map = L.map('routeMap').setView([initialLat, initialLng], 14);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    // Office Geofence Circle
    L.circle([officeLat, officeLng], {
        color: '#c8102e',
        fillColor: '#fed100',
        fillOpacity: 0.2,
        radius: officeRadius,
        weight: 2
    }).addTo(map).bindPopup('<b>{{ $geofence ? $geofence->name : "Eskritóriu Prinsipál" }}</b>');

    // Office Icon
    const officeIcon = L.divIcon({
        className: 'office-pin',
        html: '<div style="background: #c8102e; color: white; border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border: 2px solid white; box-shadow: 0 2px 6px rgba(0,0,0,0.4);"><i class="bi bi-building"></i></div>',
        iconSize: [32, 32],
        iconAnchor: [16, 16]
    });
    L.marker([officeLat, officeLng], { icon: officeIcon }).addTo(map).bindPopup('Edifísiu Prinsipál');

    if (logs.length > 0) {
        const polylinePoints = [];
        const bounds = L.latLngBounds();

        logs.forEach((log, index) => {
            const lat = parseFloat(log.latitude);
            const lng = parseFloat(log.longitude);
            polylinePoints.push([lat, lng]);
            bounds.extend([lat, lng]);

            // Add intermediate dots
            const isStart = index === 0;
            const isEnd = index === logs.length - 1;

            if (isStart) {
                const startIcon = L.divIcon({
                    className: 'start-marker',
                    html: '<div style="background: #198754; color: white; border-radius: 50%; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; border: 2px solid white; box-shadow: 0 2px 6px rgba(0,0,0,0.4);"><i class="bi bi-geo-alt-fill"></i></div>',
                    iconSize: [30, 30],
                    iconAnchor: [15, 15]
                });
                L.marker([lat, lng], { icon: startIcon }).addTo(map)
                    .bindPopup(`<b>Pontu Hahú</b><br>Oras: ${log.recorded_at ? new Date(log.recorded_at).toLocaleTimeString() : '-'}`);
            } else if (isEnd) {
                const endIcon = L.divIcon({
                    className: 'end-marker',
                    html: '<div style="background: #dc3545; color: white; border-radius: 50%; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; border: 2px solid white; box-shadow: 0 2px 6px rgba(0,0,0,0.4);"><i class="bi bi-flag-fill"></i></div>',
                    iconSize: [30, 30],
                    iconAnchor: [15, 15]
                });
                L.marker([lat, lng], { icon: endIcon }).addTo(map)
                    .bindPopup(`<b>Pontu Remata / Ikus</b><br>Oras: ${log.recorded_at ? new Date(log.recorded_at).toLocaleTimeString() : '-'}`);
            } else if (index % 3 === 0) {
                // Circle markers every few points to avoid crowding
                L.circleMarker([lat, lng], {
                    radius: 4,
                    color: '#0b3c68',
                    fillColor: '#ffffff',
                    fillOpacity: 0.9,
                    weight: 2
                }).addTo(map).bindPopup(`
                    <b>Pontu #${index + 1}</b><br>
                    Oras: ${log.recorded_at ? new Date(log.recorded_at).toLocaleTimeString() : '-'}<br>
                    Velocidade: ${log.speed || 0} km/h<br>
                    Distánsia husi Eskritóriu: ${Math.round(log.distance_from_office_meters || 0)}m
                `);
            }
        });

        // Draw Polyline
        const polyline = L.polyline(polylinePoints, {
            color: '#0d6efd',
            weight: 4,
            opacity: 0.85,
            dashArray: '8, 6'
        }).addTo(map);

        map.fitBounds(bounds, { padding: [50, 50] });

        // Playback Runner Marker
        const runnerIcon = L.divIcon({
            className: 'runner-marker',
            html: '<div style="background: #fed100; color: #000; border-radius: 50%; width: 26px; height: 26px; display: flex; align-items: center; justify-content: center; border: 2px solid #c8102e; box-shadow: 0 2px 8px rgba(0,0,0,0.5);"><i class="bi bi-cursor-fill"></i></div>',
            iconSize: [26, 26],
            iconAnchor: [13, 13]
        });

        let runnerMarker = L.marker(polylinePoints[0], { icon: runnerIcon }).addTo(map);

        // Playback Variables
        let isPlaying = false;
        let playIndex = 0;
        let playInterval = null;

        const slider = document.getElementById('routeSlider');
        const playBtn = document.getElementById('btnPlayPause');
        const resetBtn = document.getElementById('btnReset');
        const speedSelect = document.getElementById('playSpeed');
        const timeDisplay = document.getElementById('playbackTimeDisplay');

        function updatePlayback(idx) {
            playIndex = idx;
            if (slider) slider.value = idx;
            const pt = polylinePoints[idx];
            if (pt) {
                runnerMarker.setLatLng(pt);
            }
            if (logs[idx] && timeDisplay) {
                const rec = logs[idx].recorded_at;
                timeDisplay.innerText = rec ? new Date(rec).toLocaleTimeString() : `Pontu #${idx + 1}`;
            }
        }

        function playStep() {
            if (playIndex >= polylinePoints.length - 1) {
                stopPlayback();
                return;
            }
            playIndex++;
            updatePlayback(playIndex);
        }

        function startPlayback() {
            if (playIndex >= polylinePoints.length - 1) {
                playIndex = 0;
            }
            const speed = parseInt(speedSelect ? speedSelect.value : 2, 10);
            const delay = Math.max(80, Math.floor(600 / speed));

            if (playInterval) clearInterval(playInterval);
            playInterval = setInterval(playStep, delay);
            isPlaying = true;

            if (document.getElementById('playIcon')) {
                document.getElementById('playIcon').className = 'bi bi-pause-fill me-1';
            }
            if (document.getElementById('playText')) {
                document.getElementById('playText').innerText = 'Pause';
            }
        }

        function stopPlayback() {
            if (playInterval) clearInterval(playInterval);
            isPlaying = false;
            if (document.getElementById('playIcon')) {
                document.getElementById('playIcon').className = 'bi bi-play-fill me-1';
            }
            if (document.getElementById('playText')) {
                document.getElementById('playText').innerText = 'Play Rota';
            }
        }

        if (playBtn) {
            playBtn.addEventListener('click', function () {
                if (isPlaying) stopPlayback();
                else startPlayback();
            });
        }

        if (resetBtn) {
            resetBtn.addEventListener('click', function () {
                stopPlayback();
                updatePlayback(0);
            });
        }

        if (slider) {
            slider.addEventListener('input', function () {
                stopPlayback();
                updatePlayback(parseInt(this.value, 10));
            });
        }

        if (speedSelect) {
            speedSelect.addEventListener('change', function () {
                if (isPlaying) {
                    stopPlayback();
                    startPlayback();
                }
            });
        }

        // Initialize display at first point
        updatePlayback(0);
    }
});
</script>
@endsection
