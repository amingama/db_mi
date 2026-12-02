@extends('layouts.app')

@section('page_title', 'Konfigurasaun Jerál Absénsia')

@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<div class="container-fluid px-0">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-1"><i class="bi bi-gear-wide-connected text-warning me-2"></i>Konfigurasaun Jerál Absénsia</h3>
            <p class="text-muted small mb-0">Define métodu verifikasaun, kordenada fatin servisu, radius GPS no regra verifikasaun</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('attendance.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-3 shadow-sm">
                <i class="bi bi-speedometer2 me-1"></i>Painél Absénsia
            </a>
        </div>
    </div>

    <form method="POST" action="{{ route('attendance.settings.update') }}">
        @csrf
        <div class="row g-4">
            <!-- Left: Verification Methods & Mode Selection -->
            <div class="col-lg-6">
                <div class="card border-0 rounded-4 shadow-sm mb-4 h-100">
                    <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                        <h5 class="fw-bold mb-1"><i class="bi bi-sliders text-primary me-2"></i>Métodu Verifikasaun Absénsia Haat (4)</h5>
                        <p class="text-muted small mb-0">Hili métodu ne'ebé ativu no regra kombinasaun (AND / OR Mode)</p>
                    </div>
                    <div class="card-body p-4">
                        <!-- AND / OR Mode Selection -->
                        <div class="mb-4 p-3 rounded-4 bg-light border">
                            <label class="form-label fw-bold text-dark mb-2">Regra Verifikasaun (Verification Mode):</label>
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="verification_mode" id="modeOR" value="OR" {{ $settings->verification_mode === 'OR' ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold" for="modeOR">
                                        OR MODE (Flexivel)
                                    </label>
                                    <div class="text-muted small">Funsionáriu bele hili ida husi métodu ativu sira (ex: GPS ka Kamera ka Botão).</div>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="verification_mode" id="modeAND" value="AND" {{ $settings->verification_mode === 'AND' ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold" for="modeAND">
                                        AND MODE (Estritu)
                                    </label>
                                    <div class="text-muted small">Métodu hotu ne'ebé ativa tenke pasa hotu (ex: presiza GPS + Foto selfie).</div>
                                </div>
                            </div>
                        </div>

                        <!-- 4 Method Toggles -->
                        <div class="list-group list-group-flush border rounded-4 overflow-hidden mb-4">
                            <!-- 1. GPS Location -->
                            <div class="list-group-item p-3 d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-3 bg-danger bg-opacity-10 text-danger p-2">
                                        <i class="bi bi-geo-alt-fill fs-4"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold">1. GPS Location Verification</div>
                                        <small class="text-muted">Verifika kordenada GPS no distánsia radius husi fatin servisu</small>
                                    </div>
                                </div>
                                <div class="form-check form-switch fs-4">
                                    <input class="form-check-input" type="checkbox" name="enable_gps" value="1" {{ $settings->enable_gps ? 'checked' : '' }}>
                                </div>
                            </div>

                            <!-- 2. Camera Selfie -->
                            <div class="list-group-item p-3 d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-2">
                                        <i class="bi bi-camera-fill fs-4"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold">2. Camera / Selfie Verification</div>
                                        <small class="text-muted">Kamera direta husi telemóvel/laptop, la permite foto husi galeria</small>
                                    </div>
                                </div>
                                <div class="form-check form-switch fs-4">
                                    <input class="form-check-input" type="checkbox" name="enable_camera" value="1" {{ $settings->enable_camera ? 'checked' : '' }}>
                                </div>
                            </div>

                            <!-- 3. IP Address Verification -->
                            <div class="list-group-item p-3 d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-3 bg-info bg-opacity-10 text-info p-2">
                                        <i class="bi bi-router-fill fs-4"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold">3. IP Address Verification</div>
                                        <small class="text-muted">Verifika koneksaun husi rede internet / Wi-Fi ofisiál ne'ebé autorizadu</small>
                                    </div>
                                </div>
                                <div class="form-check form-switch fs-4">
                                    <input class="form-check-input" type="checkbox" name="enable_ip" value="1" {{ $settings->enable_ip ? 'checked' : '' }}>
                                </div>
                            </div>

                            <!-- 4. Direct Button Verification -->
                            <div class="list-group-item p-3 d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-3 bg-warning bg-opacity-10 text-warning p-2">
                                        <i class="bi bi-hand-index-thumb-fill fs-4"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold">4. Direct Button Verification</div>
                                        <small class="text-muted">Klik direta iha botão bazeia ba autentikasaun login atual</small>
                                    </div>
                                </div>
                                <div class="form-check form-switch fs-4">
                                    <input class="form-check-input" type="checkbox" name="enable_button" value="1" {{ $settings->enable_button ? 'checked' : '' }}>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Naran Fatin / Edifísiu:</label>
                            <input type="text" name="office_name" class="form-control rounded-3" value="{{ $settings->office_name }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Timezone Sistema:</label>
                            <input type="text" name="timezone" class="form-control rounded-3 bg-light" value="{{ $settings->timezone }}" readonly>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: GPS Location Map & Radius Settings -->
            <div class="col-lg-6">
                <div class="card border-0 rounded-4 shadow-sm h-100">
                    <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                        <h5 class="fw-bold mb-1"><i class="bi bi-geo-alt-fill text-danger me-2"></i>Lokalizasaun Fatin & Radius GPS</h5>
                        <p class="text-muted small mb-0">Klik iha mapa atu muda pozisaun sentrál fatin servisu nian</p>
                    </div>
                    <div class="card-body p-4">
                        <div id="settingsMap" class="rounded-4 mb-3 border shadow-sm" style="height: 280px; z-index: 1;"></div>

                        <div class="row g-2 mb-3">
                            <div class="col-md-4">
                                <label class="small text-muted fw-semibold">Latitude:</label>
                                <input type="number" step="0.0000001" name="latitude" id="inputLat" class="form-control rounded-3 font-monospace" value="{{ $settings->latitude }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="small text-muted fw-semibold">Longitude:</label>
                                <input type="number" step="0.0000001" name="longitude" id="inputLng" class="form-control rounded-3 font-monospace" value="{{ $settings->longitude }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="small text-muted fw-semibold">Radius (Metru):</label>
                                <input type="number" name="radius_meters" id="inputRadius" class="form-control rounded-3 font-monospace" value="{{ $settings->radius_meters }}" min="10" max="5000" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <button type="button" class="btn btn-outline-primary btn-sm rounded-pill" onclick="detectCurrentLocation()">
                                <i class="bi bi-crosshair me-1"></i>Uza Pozisaun Atual
                            </button>
                            <span class="text-muted small">Radius padraun: 100 metru</span>
                        </div>

                        <div class="border-top pt-3">
                            <button type="submit" class="btn btn-primary btn-lg w-100 rounded-3 fw-bold shadow-sm">
                                <i class="bi bi-check-circle-fill me-2"></i>SALVA KONFIGURASAUN
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    let sMap, sMarker, sCircle;
    let sLat = {{ $settings->latitude }};
    let sLng = {{ $settings->longitude }};
    let sRadius = {{ $settings->radius_meters }};

    document.addEventListener("DOMContentLoaded", function () {
        sMap = L.map('settingsMap').setView([sLat, sLng], 16);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap'
        }).addTo(sMap);

        sMarker = L.marker([sLat, sLng], { draggable: true }).addTo(sMap);
        sCircle = L.circle([sLat, sLng], {
            color: '#c8102e',
            fillColor: '#fed100',
            fillOpacity: 0.25,
            radius: sRadius
        }).addTo(sMap);

        // Map Click
        sMap.on('click', function(e) {
            updateCoordinates(e.latlng.lat, e.latlng.lng);
        });

        // Marker Drag
        sMarker.on('dragend', function(e) {
            const pos = sMarker.getLatLng();
            updateCoordinates(pos.lat, pos.lng);
        });

        // Radius input change
        document.getElementById('inputRadius').addEventListener('input', function() {
            const r = parseInt(this.value) || 100;
            sCircle.setRadius(r);
        });
    });

    function updateCoordinates(lat, lng) {
        document.getElementById('inputLat').value = lat.toFixed(7);
        document.getElementById('inputLng').value = lng.toFixed(7);
        sMarker.setLatLng([lat, lng]);
        sCircle.setLatLng([lat, lng]);
    }

    function detectCurrentLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition((pos) => {
                updateCoordinates(pos.coords.latitude, pos.coords.longitude);
                sMap.setView([pos.coords.latitude, pos.coords.longitude], 17);
            });
        }
    }
</script>
@endsection
