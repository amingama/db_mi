@extends('layouts.app')

@section('title', 'Ha\'u-nia GPS Tracker')
@section('page_title', 'Ha\'u-nia GPS Tracker')

@section('styles')
<style>
    #trackerMap {
        height: 380px;
        width: 100%;
        border-radius: 12px;
        box-shadow: 0 4px 14px rgba(0,0,0,0.06);
    }
    .pulse-green {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background-color: #28a745;
        box-shadow: 0 0 0 rgba(40, 167, 69, 0.6);
        animation: pulse 1.8s infinite;
        display: inline-block;
    }
    .pulse-gray {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background-color: #6c757d;
        display: inline-block;
    }
    @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(40, 167, 69, 0.6); }
        70% { box-shadow: 0 0 0 10px rgba(40, 167, 69, 0); }
        100% { box-shadow: 0 0 0 0 rgba(40, 167, 69, 0); }
    }
</style>
@endsection

@section('content')
<div class="container-fluid px-0">
    <!-- Header Banner -->
    <div class="card border-0 shadow-sm mb-4" style="background: linear-gradient(135deg, #0b3c68 0%, #1a568c 100%); color: white; border-radius: 14px;">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <span class="badge bg-warning text-dark mb-2 px-3 py-1 fw-bold">
                        <i class="bi bi-person-bounding-box me-1"></i> PAINÉL PESSOÁL FUNSIONÁRIU
                    </span>
                    <h3 class="fw-bold mb-1">Ha'u-nia GPS Tracker</h3>
                    <p class="mb-0 text-white-50 small">
                        Ativa GPS bainhira hahú servisu ka bainhira hala'o servisu ofisiál iha liur tuir autorizasaun.
                    </p>
                </div>
                <div class="text-md-end">
                    <span class="badge bg-light text-dark px-3 py-2 fs-6">
                        <strong>{{ $myFunc->naran_kompletu }}</strong> ({{ $myFunc->numero_id }})
                    </span>
                    <div class="text-white-50 small mt-1">{{ $myFunc->kargo_actual ?: ($myFunc->cargo ?? 'Staff') }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Field Work Banner (If Any) -->
    @if($todayFieldWork)
    <div class="alert alert-info border-0 shadow-sm mb-4 d-flex align-items-center justify-content-between" style="border-radius: 12px;">
        <div>
            <i class="bi bi-briefcase-fill fs-4 me-2 text-primary"></i>
            <strong>Servisu Liur Aprovadu Ohin:</strong>
            <span class="badge bg-primary ms-1">{{ $todayFieldWork->destinu }}</span>
            <span class="text-muted ms-2">({{ $todayFieldWork->objetivu_servisu }})</span>
        </div>
        <span class="badge bg-success">Aprovadu husi {{ $todayFieldWork->superior_kargo }}</span>
    </div>
    @endif

    <div class="row g-4 mb-4">
        <!-- Tracker Controls Card -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-broadcast text-danger me-2"></i>Status Koneksaun GPS
                    </h6>
                    <div class="d-flex align-items-center gap-2">
                        <span class="{{ $activeSession ? 'pulse-green' : 'pulse-gray' }}" id="statusPulse"></span>
                        <strong class="small" id="statusSessionText">{{ $activeSession ? 'SESAUN ATIVU' : 'PARADU' }}</strong>
                    </div>
                </div>
                <div class="card-body p-4">
                    <!-- Status Display -->
                    <div class="p-3 mb-4 rounded border text-center" id="statusBadgeBox" style="background: #f8fafc;">
                        <small class="text-muted text-uppercase fw-semibold d-block mb-1">Status Lokalizasaun Atual</small>
                        <h4 class="fw-bold mb-1" id="currentLocationStatusText">
                            {{ $activeSession ? $activeSession->status : 'SEIDAUK ATIVA' }}
                        </h4>
                        <div class="small text-muted" id="inOfficeHelperText">
                            {{ $activeSession && $activeSession->is_inside_office ? 'Ita boot iha área eskritóriu laran' : 'Ita boot iha liur eskritóriu' }}
                        </div>
                    </div>

                    <!-- Live Metrics Grid -->
                    <div class="row g-2 mb-4 text-center">
                        <div class="col-6">
                            <div class="p-2 bg-light rounded border">
                                <small class="text-muted d-block" style="font-size: 0.72rem;">Distánsia Totál</small>
                                <strong class="fs-6 text-dark" id="displayDistance">
                                    {{ $activeSession ? number_format($activeSession->total_distance_km, 2) : '0.00' }} km
                                </strong>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 bg-light rounded border">
                                <small class="text-muted d-block" style="font-size: 0.72rem;">Presizaun GPS</small>
                                <strong class="fs-6 text-dark" id="displayAccuracy">-</strong>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 bg-light rounded border">
                                <small class="text-muted d-block" style="font-size: 0.72rem;">Husi Eskritóriu</small>
                                <strong class="fs-6 text-dark" id="displayOfficeDist">-</strong>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 bg-light rounded border">
                                <small class="text-muted d-block" style="font-size: 0.72rem;">Bateria / Velocidade</small>
                                <strong class="fs-6 text-dark" id="displaySpeedBattery">-</strong>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-success btn-lg fw-bold shadow-sm" id="btnStartTracking" style="{{ $activeSession ? 'display: none;' : '' }}">
                            <i class="bi bi-play-circle-fill me-2"></i> Hahú Tracking GPS (Start)
                        </button>
                        <button type="button" class="btn btn-danger btn-lg fw-bold shadow-sm" id="btnStopTracking" style="{{ !$activeSession ? 'display: none;' : '' }}">
                            <i class="bi bi-stop-circle-fill me-2"></i> Para Tracking GPS (Stop)
                        </button>
                    </div>

                    <div class="mt-3 text-center small text-muted">
                        <span id="lastPingStatus">Últimu ping: {{ $activeSession && $activeSession->last_ping_at ? $activeSession->last_ping_at->format('H:i:s') : 'Seidauk iha' }}</span>
                    </div>

                    <!-- Privacy Notice Accordion/Box -->
                    <div class="mt-4 p-3 bg-light rounded border small text-muted">
                        <div class="fw-bold text-dark mb-1">
                            <i class="bi bi-shield-lock-fill text-warning me-1"></i> Avizu Privasidade & Seguransa:
                        </div>
                        <ul class="mb-0 ps-3" style="font-size: 0.78rem;">
                            <li>Sistema grava lokalizasaun bainhira sesaun ativu de'it.</li>
                            <li>Bainhira Ita boot klike <strong>Para (Stop)</strong>, GPS la grava tan movimentu.</li>
                            <li>Dadus uza de'it ba monitorizasaun servisu ofisiál husi Ministério do Interior.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Live Tracker Map -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-geo-alt-fill text-primary me-2"></i>Mapa Lokalizasaun Ha'u-nian
                    </h6>
                    <span class="badge bg-light text-secondary border">OpenStreetMap</span>
                </div>
                <div class="card-body p-3">
                    <div id="trackerMap"></div>
                    <div class="mt-2 small text-muted d-flex justify-content-between">
                        <span><i class="bi bi-circle-fill text-danger me-1"></i> Sirkulu: Área Geofence Eskritóriu ({{ $geofence ? $geofence->radius_meters : 100 }}m)</span>
                        <span id="coordDisplaySpan">-</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const officeLat = {{ $geofence ? $geofence->latitude : -8.5568600 }};
    const officeLng = {{ $geofence ? $geofence->longitude : 125.5786600 }};
    const officeRadius = {{ $geofence ? $geofence->radius_meters : 100 }};

    let activeSessionId = {{ $activeSession ? $activeSession->id : 'null' }};
    let isTrackingActive = {{ $activeSession ? 'true' : 'false' }};
    let watchId = null;
    let pingInterval = null;
    let lastCoords = null;
    let currentBattery = null;

    // Initialize Map
    const map = L.map('trackerMap').setView([officeLat, officeLng], 16);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    // Office Geofence
    L.circle([officeLat, officeLng], {
        color: '#c8102e',
        fillColor: '#fed100',
        fillOpacity: 0.25,
        radius: officeRadius,
        weight: 2
    }).addTo(map).bindPopup('<b>{{ $geofence ? $geofence->name : "Eskritóriu MI" }}</b>');

    // Office HQ Marker
    const officeIcon = L.divIcon({
        className: 'office-pin',
        html: '<div style="background: #c8102e; color: white; border-radius: 50%; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; border: 2px solid white; box-shadow: 0 2px 6px rgba(0,0,0,0.4);"><i class="bi bi-building"></i></div>',
        iconSize: [30, 30],
        iconAnchor: [15, 15]
    });
    L.marker([officeLat, officeLng], { icon: officeIcon }).addTo(map).bindPopup('Edifísiu Prinsipál MI');

    // My Location Marker & Accuracy Circle
    const myIcon = L.divIcon({
        className: 'my-pin',
        html: '<div style="background: #0d6efd; color: white; border-radius: 50%; width: 34px; height: 34px; display: flex; align-items: center; justify-content: center; border: 3px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.4);"><i class="bi bi-person-fill fs-6"></i></div>',
        iconSize: [34, 34],
        iconAnchor: [17, 17]
    });

    let myMarker = null;
    let myAccuracyCircle = null;

    // Detect Battery API if supported
    if ('getBattery' in navigator) {
        navigator.getBattery().then(battery => {
            currentBattery = Math.round(battery.level * 100);
            battery.addEventListener('levelchange', () => {
                currentBattery = Math.round(battery.level * 100);
            });
        });
    }

    // Update marker on map
    function updateMyPosition(lat, lng, accuracy, speed) {
        lastCoords = { lat, lng, accuracy, speed };

        if (!myMarker) {
            myMarker = L.marker([lat, lng], { icon: myIcon }).addTo(map).bindPopup('<b>Ha\'u-nia Lokalizasaun</b>');
            myAccuracyCircle = L.circle([lat, lng], {
                radius: accuracy || 20,
                color: '#0d6efd',
                fillColor: '#0d6efd',
                fillOpacity: 0.15,
                weight: 1
            }).addTo(map);
            map.setView([lat, lng], 17);
        } else {
            myMarker.setLatLng([lat, lng]);
            if (myAccuracyCircle) {
                myAccuracyCircle.setLatLng([lat, lng]);
                myAccuracyCircle.setRadius(accuracy || 20);
            }
        }

        const coordEl = document.getElementById('coordDisplaySpan');
        if (coordEl) coordEl.innerText = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;

        const accEl = document.getElementById('displayAccuracy');
        if (accEl) accEl.innerText = `±${Math.round(accuracy)}m`;

        const sbEl = document.getElementById('displaySpeedBattery');
        if (sbEl) {
            const spdText = speed ? `${(speed * 3.6).toFixed(1)} km/h` : '0 km/h';
            const batText = currentBattery ? ` &bull; ${currentBattery}%` : '';
            sbEl.innerHTML = spdText + batText;
        }
    }

    // Send location ping to server
    function sendPing() {
        if (!isTrackingActive || !lastCoords) return;

        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        fetch("{{ route('gps.api.ping') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                latitude: lastCoords.lat,
                longitude: lastCoords.lng,
                accuracy: lastCoords.accuracy,
                speed: lastCoords.speed ? (lastCoords.speed * 3.6) : 0,
                battery: currentBattery,
                session_id: activeSessionId
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                document.getElementById('currentLocationStatusText').innerText = data.status;
                document.getElementById('displayDistance').innerText = data.total_distance_km + ' km';
                document.getElementById('displayOfficeDist').innerText = data.distance_from_office + 'm';
                document.getElementById('lastPingStatus').innerText = 'Últimu ping: ' + data.last_ping;

                const helper = document.getElementById('inOfficeHelperText');
                if (helper) {
                    helper.innerText = data.is_inside_office ? 'Ita boot iha área eskritóriu laran' : 'Ita boot iha liur eskritóriu';
                }
            }
        })
        .catch(err => console.error("Error sending ping:", err));
    }

    // Start geolocation watcher
    function startWatch() {
        if (!navigator.geolocation) {
            alert("Aparéllu ka navegadór ne'e la suporta Geolocation API.");
            return;
        }

        watchId = navigator.geolocation.watchPosition(
            pos => {
                const { latitude, longitude, accuracy, speed } = pos.coords;
                updateMyPosition(latitude, longitude, accuracy, speed);
            },
            err => {
                console.warn("Geolocation watch error:", err.message);
            },
            {
                enableHighAccuracy: true,
                maximumAge: 10000,
                timeout: 20000
            }
        );

        if (pingInterval) clearInterval(pingInterval);
        pingInterval = setInterval(sendPing, 30000); // ping every 30 seconds
    }

    function stopWatch() {
        if (watchId !== null) {
            navigator.geolocation.clearWatch(watchId);
            watchId = null;
        }
        if (pingInterval) {
            clearInterval(pingInterval);
            pingInterval = null;
        }
    }

    // Start Session Action
    document.getElementById('btnStartTracking').addEventListener('click', function () {
        const btn = this;
        btn.disabled = true;

        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        fetch("{{ route('gps.session.start') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            btn.disabled = false;
            if (data.success) {
                activeSessionId = data.session_id;
                isTrackingActive = true;

                btn.style.display = 'none';
                document.getElementById('btnStopTracking').style.display = 'block';

                const pulse = document.getElementById('statusPulse');
                pulse.className = 'pulse-green';
                document.getElementById('statusSessionText').innerText = 'SESAUN ATIVU';
                document.getElementById('currentLocationStatusText').innerText = data.status;

                startWatch();
                // Send immediate ping if coordinates ready
                setTimeout(sendPing, 2000);
            } else {
                alert(data.message || 'Erro ao iniciar sessão.');
            }
        })
        .catch(err => {
            btn.disabled = false;
            alert("Erro de conexão ao iniciar sessão.");
        });
    });

    // Stop Session Action
    document.getElementById('btnStopTracking').addEventListener('click', function () {
        if (!confirm("Ita boot hakarak duni atu para tracking GPS?")) return;

        const btn = this;
        btn.disabled = true;

        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        fetch("{{ route('gps.session.stop') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            btn.disabled = false;
            if (data.success) {
                isTrackingActive = false;
                stopWatch();

                btn.style.display = 'none';
                document.getElementById('btnStartTracking').style.display = 'block';

                const pulse = document.getElementById('statusPulse');
                pulse.className = 'pulse-gray';
                document.getElementById('statusSessionText').innerText = 'PARADU';
                document.getElementById('currentLocationStatusText').innerText = 'COMPLETED';
            }
        })
        .catch(err => {
            btn.disabled = false;
            alert("Erro de conexão ao parar sessão.");
        });
    });

    // If session was already active on page load, begin watching
    if (isTrackingActive) {
        startWatch();
    } else {
        // Just grab single position for display
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(pos => {
                updateMyPosition(pos.coords.latitude, pos.coords.longitude, pos.coords.accuracy, pos.coords.speed);
            });
        }
    }
});
</script>
@endsection
