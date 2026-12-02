@extends('layouts.app')

@section('title', 'Konfigurasaun GPS & Geofencing')
@section('page_title', 'Konfigurasaun GPS & Geofencing')

@section('styles')
<style>
    #settingsMap {
        height: 440px;
        width: 100%;
        border-radius: 12px;
        box-shadow: 0 4px 14px rgba(0,0,0,0.06);
    }
</style>
@endsection

@section('content')
<div class="container-fluid px-0">
    <!-- Header -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px;">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <h4 class="fw-bold mb-1 text-dark">
                        <i class="bi bi-gear-wide-connected text-warning me-2"></i>Konfigurasaun GPS & Geofencing
                    </h4>
                    <p class="text-muted mb-0 small">
                        Define área virtual (Geofence) edifísiu eskritóriu, koordinada latitude/longitude no raio metru atu deteta funsionáriu tama ka sai.
                    </p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('gps.dashboard') }}" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-speedometer2 me-1"></i> Dashboard GPS
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <!-- Configuration Form -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-pin-map-fill text-danger me-2"></i>Parâmetru Geofence Eskritóriu
                    </h6>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('gps.settings.update', $primaryGeofence->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Naran Edifísiu / Área <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $primaryGeofence->name) }}" required>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label small fw-bold">Latitude <span class="text-danger">*</span></label>
                                <input type="number" step="0.0000001" id="geoLat" name="latitude" class="form-control" value="{{ old('latitude', $primaryGeofence->latitude) }}" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold">Longitude <span class="text-danger">*</span></label>
                                <input type="number" step="0.0000001" id="geoLng" name="longitude" class="form-control" value="{{ old('longitude', $primaryGeofence->longitude) }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label small fw-bold mb-0">Raio Geofence (Metru) <span class="text-danger">*</span></label>
                                <span class="badge bg-primary" id="radiusBadge">{{ $primaryGeofence->radius_meters }}m</span>
                            </div>
                            <input type="range" class="form-range" id="radiusRange" min="20" max="1000" step="5" value="{{ old('radius_meters', $primaryGeofence->radius_meters) }}">
                            <input type="number" id="radiusInput" name="radius_meters" class="form-control mt-1" value="{{ old('radius_meters', $primaryGeofence->radius_meters) }}" min="20" max="5000" required>
                            <small class="text-muted" style="font-size: 0.75rem;">
                                Distánsia husi sentru edifísiu ne'ebé konsidera funsionáriu "IN OFFICE".
                            </small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Enderesu Fatin</label>
                            <input type="text" name="address" class="form-control" value="{{ old('address', $primaryGeofence->address) }}" placeholder="Ex: Kaikoli, Díli, Timor-Leste">
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold">Deskrisaun / Nota</label>
                            <textarea name="description" class="form-control" rows="2" placeholder="Informasaun kona-ba área eskritóriu...">{{ old('description', $primaryGeofence->description) }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 fw-bold">
                            <i class="bi bi-save me-1"></i> Salva Konfigurasaun Geofence
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Interactive Map Visualizer -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="fw-bold mb-0 text-dark">
                            <i class="bi bi-map text-primary me-2"></i>Visualizasaun Mapa & Ajuste Interativu
                        </h6>
                        <small class="text-muted">Klike ka dada marker iha mapa atu muda koordinada</small>
                    </div>
                    <button type="button" id="btnResetToOffice" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-geo-alt"></i> Reset ba HQ
                    </button>
                </div>
                <div class="card-body p-3">
                    <div id="settingsMap"></div>
                    <div class="mt-2 small text-muted d-flex justify-content-between">
                        <span><i class="bi bi-info-circle me-1"></i> Sirkulu mean/amarelu hatudu área toleránsia eskritóriu.</span>
                        <span id="currentCoordDisplay">-</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Audit Logs -->
    <div class="card border-0 shadow-sm" style="border-radius: 14px;">
        <div class="card-header bg-white py-3 border-bottom">
            <h6 class="fw-bold mb-0 text-dark">
                <i class="bi bi-shield-check text-success me-2"></i>Istóriku Audit Log Konfigurasaun & Sistema GPS
            </h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.85rem;">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3" style="width: 50px;">#</th>
                            <th>Data & Oras</th>
                            <th>Utilizadór / Aktor</th>
                            <th>Asaun</th>
                            <th>Funsionáriu Alvu</th>
                            <th>Detallu / Parâmetru</th>
                            <th>IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($auditLogs as $idx => $audit)
                            <tr>
                                <td class="ps-3 text-muted">{{ $idx + 1 }}</td>
                                <td>{{ $audit->created_at ? $audit->created_at->format('d/m/Y H:i:s') : '-' }}</td>
                                <td><strong>{{ $audit->user->name ?? 'Sistema' }}</strong></td>
                                <td><span class="badge bg-dark">{{ $audit->action }}</span></td>
                                <td>{{ $audit->target_name ?? '-' }}</td>
                                <td>
                                    @if($audit->details)
                                        <code class="small">{{ json_encode($audit->details) }}</code>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td><small class="text-muted">{{ $audit->ip_address ?? '-' }}</small></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    Seidauk iha audit logs ba konfigurasaun GPS.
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
    const latInput = document.getElementById('geoLat');
    const lngInput = document.getElementById('geoLng');
    const radiusInput = document.getElementById('radiusInput');
    const radiusRange = document.getElementById('radiusRange');
    const radiusBadge = document.getElementById('radiusBadge');
    const coordDisplay = document.getElementById('currentCoordDisplay');

    let initialLat = parseFloat(latInput.value) || -8.5568600;
    let initialLng = parseFloat(lngInput.value) || 125.5786600;
    let initialRadius = parseInt(radiusInput.value, 10) || 100;

    const map = L.map('settingsMap').setView([initialLat, initialLng], 16);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    // Draggable Marker
    const marker = L.marker([initialLat, initialLng], {
        draggable: true
    }).addTo(map).bindPopup('Dada ha\'u atu muda koordinada');

    // Circle
    const circle = L.circle([initialLat, initialLng], {
        color: '#c8102e',
        fillColor: '#fed100',
        fillOpacity: 0.25,
        radius: initialRadius,
        weight: 2
    }).addTo(map);

    function updateCoordinates(lat, lng) {
        lat = parseFloat(lat).toFixed(7);
        lng = parseFloat(lng).toFixed(7);
        latInput.value = lat;
        lngInput.value = lng;
        marker.setLatLng([lat, lng]);
        circle.setLatLng([lat, lng]);
        if (coordDisplay) {
            coordDisplay.innerText = `Lat: ${lat}, Lng: ${lng}`;
        }
    }

    function updateRadius(val) {
        val = parseInt(val, 10);
        if (isNaN(val) || val < 10) val = 10;
        radiusInput.value = val;
        radiusRange.value = Math.min(val, 1000);
        radiusBadge.innerText = val + 'm';
        circle.setRadius(val);
    }

    // Marker drag event
    marker.on('dragend', function (e) {
        const position = marker.getLatLng();
        updateCoordinates(position.lat, position.lng);
    });

    // Map click event
    map.on('click', function (e) {
        updateCoordinates(e.latlng.lat, e.latlng.lng);
    });

    // Inputs change
    latInput.addEventListener('input', () => updateCoordinates(latInput.value, lngInput.value));
    lngInput.addEventListener('input', () => updateCoordinates(latInput.value, lngInput.value));

    radiusRange.addEventListener('input', function () {
        updateRadius(this.value);
    });

    radiusInput.addEventListener('input', function () {
        updateRadius(this.value);
    });

    document.getElementById('btnResetToOffice').addEventListener('click', function () {
        updateCoordinates(-8.5568600, 125.5786600);
        updateRadius(100);
        map.setView([-8.5568600, 125.5786600], 16);
    });

    updateCoordinates(initialLat, initialLng);
    updateRadius(initialRadius);
});
</script>
@endsection
