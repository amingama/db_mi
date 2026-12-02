@extends('layouts.app')

@section('title', 'Live GPS Tracking Map')
@section('page_title', 'Live GPS Tracking - Tempu Reál')

@section('styles')
<style>
    #liveMapContainer {
        position: relative;
        height: calc(100vh - 180px);
        min-height: 550px;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 4px 16px rgba(0,0,0,0.08);
    }
    #liveMap {
        width: 100%;
        height: 100%;
    }
    .map-floating-panel {
        position: absolute;
        top: 15px;
        right: 15px;
        z-index: 1000;
        width: 340px;
        max-height: calc(100% - 30px);
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(8px);
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        display: flex;
        flex-direction: column;
        transition: transform 0.3s ease;
    }
    .map-floating-panel.collapsed {
        transform: translateX(360px);
    }
    .panel-toggle-btn {
        position: absolute;
        top: 15px;
        right: 15px;
        z-index: 999;
        display: none;
    }
    .pulse-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background-color: #28a745;
        box-shadow: 0 0 0 rgba(40, 167, 69, 0.6);
        animation: pulse 1.8s infinite;
        display: inline-block;
    }
    @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(40, 167, 69, 0.6); }
        70% { box-shadow: 0 0 0 10px rgba(40, 167, 69, 0); }
        100% { box-shadow: 0 0 0 0 rgba(40, 167, 69, 0); }
    }
    .user-list-item {
        cursor: pointer;
        transition: background 0.15s ease;
    }
    .user-list-item:hover {
        background: #f0f4f8;
    }
    .status-badge-office { background-color: #198754; color: white; }
    .status-badge-outside { background-color: #fd7e14; color: white; }
    .status-badge-duty { background-color: #0d6efd; color: white; }
    .status-badge-returned { background-color: #20c997; color: white; }
    .status-badge-unavail { background-color: #6c757d; color: white; }
</style>
@endsection

@section('content')
<div class="container-fluid px-0">
    <!-- Filter Bar -->
    <div class="card border-0 shadow-sm mb-3" style="border-radius: 12px;">
        <div class="card-body p-3">
            <div class="row g-2 align-items-center">
                <div class="col-md-3">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" id="filterSearch" class="form-control" placeholder="Buka naran ka ID funsionáriu...">
                    </div>
                </div>
                <div class="col-md-2">
                    <select id="filterStatus" class="form-select form-select-sm">
                        <option value="">-- Status Hotu --</option>
                        <option value="IN OFFICE">IN OFFICE (Eskritóriu)</option>
                        <option value="OUTSIDE OFFICE">OUTSIDE OFFICE (Sai Liur)</option>
                        <option value="ON OFFICIAL DUTY">ON OFFICIAL DUTY (Servisu Ofisiál)</option>
                        <option value="RETURNED TO OFFICE">RETURNED (Fila Eskritóriu)</option>
                        <option value="LOCATION UNAVAILABLE">UNAVAILABLE (La Disponivel)</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select id="filterDG" class="form-select form-select-sm">
                        <option value="">-- Diresaun Jerál Hotu --</option>
                        @foreach($diresoensGerais as $dg)
                            <option value="{{ $dg->naran }}">{{ $dg->naran }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 d-flex justify-content-md-end gap-2 align-items-center">
                    <div class="d-flex align-items-center me-2">
                        <span class="pulse-dot me-2" id="liveIndicator"></span>
                        <span class="small fw-semibold text-muted" id="statusPollingText">Live (15s)</span>
                    </div>
                    <button class="btn btn-sm btn-outline-secondary" id="btnToggleAutoRefresh" title="Pause / Play Auto Refresh">
                        <i class="bi bi-pause-fill" id="btnPauseIcon"></i>
                    </button>
                    <button class="btn btn-sm btn-primary" id="btnManualRefresh" title="Atualiza Agora">
                        <i class="bi bi-arrow-clockwise me-1"></i> Atualiza
                    </button>
                    <button class="btn btn-sm btn-outline-dark" id="btnToggleListPanel" title="Hatudu/Subar Lista Funsionáriu">
                        <i class="bi bi-list-task"></i> Lista
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Map & Floating Panel Container -->
    <div id="liveMapContainer">
        <!-- Leaflet Map Canvas -->
        <div id="liveMap"></div>

        <!-- Floating Sidebar with Active Personnel -->
        <div class="map-floating-panel" id="floatingListPanel">
            <div class="p-3 border-bottom d-flex justify-content-between align-items-center bg-white" style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
                <div>
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-people-fill text-primary me-2"></i>Funsionáriu Ativu
                    </h6>
                    <small class="text-muted" id="activePersonnelCount">0 detetadu</small>
                </div>
                <button type="button" class="btn-close" id="btnClosePanel" aria-label="Close"></button>
            </div>
            <div class="p-2 overflow-auto flex-grow-1" id="personnelListContainer" style="max-height: 480px;">
                <div class="text-center py-5 text-muted">
                    <div class="spinner-border spinner-border-sm text-primary mb-2" role="status"></div>
                    <p class="small mb-0">Hein dadus GPS tempu reál...</p>
                </div>
            </div>
            <div class="p-2 border-top bg-light text-center small text-muted" style="border-bottom-left-radius: 12px; border-bottom-right-radius: 12px;">
                <span id="lastUpdatedTime">Atualizadu: -</span>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Initial coordinates for Headquarters (Ministério do Interior, Dili)
    const officeLat = {{ $defaultGeofence ? $defaultGeofence->latitude : -8.5568600 }};
    const officeLng = {{ $defaultGeofence ? $defaultGeofence->longitude : 125.5786600 }};
    const officeRadius = {{ $defaultGeofence ? $defaultGeofence->radius_meters : 100 }};

    // Initialize Map
    const map = L.map('liveMap', {
        zoomControl: true,
        maxZoom: 19
    }).setView([officeLat, officeLng], 15);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors | Gov TL'
    }).addTo(map);

    // Geofences layer
    const geofencesLayer = L.layerGroup().addTo(map);

    // Render Office Circle
    const officeCircle = L.circle([officeLat, officeLng], {
        color: '#c8102e',
        fillColor: '#fed100',
        fillOpacity: 0.22,
        radius: officeRadius,
        weight: 2.5
    }).addTo(geofencesLayer);

    const officeIcon = L.divIcon({
        className: 'office-hq-pin',
        html: '<div style="background: #c8102e; color: white; border-radius: 50%; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border: 2.5px solid white; box-shadow: 0 3px 8px rgba(0,0,0,0.5);"><i class="bi bi-building fs-6"></i></div>',
        iconSize: [36, 36],
        iconAnchor: [18, 18]
    });
    L.marker([officeLat, officeLng], { icon: officeIcon }).addTo(geofencesLayer)
        .bindPopup('<strong>Ministério do Interior</strong><br>Edifísiu Prinsipál (Raio: ' + officeRadius + 'm)');

    // Layer group for personnel markers
    const markersLayer = L.layerGroup().addTo(map);
    let markersMap = {}; // sessionId -> marker
    let allPositions = [];
    let isAutoRefresh = true;
    let refreshInterval = null;

    // Helper: Marker Icon by status
    function getMarkerIcon(status) {
        let color = '#198754';
        let icon = 'bi-person-fill';

        if (status === 'OUTSIDE OFFICE') {
            color = '#fd7e14';
            icon = 'bi-box-arrow-right';
        } else if (status === 'ON OFFICIAL DUTY') {
            color = '#0d6efd';
            icon = 'bi-briefcase-fill';
        } else if (status === 'RETURNED TO OFFICE') {
            color = '#20c997';
            icon = 'bi-box-arrow-in-left';
        } else if (status === 'LOCATION UNAVAILABLE') {
            color = '#6c757d';
            icon = 'bi-geo';
        }

        return L.divIcon({
            className: 'custom-emp-marker',
            html: `<div style="background: ${color}; color: white; border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border: 2px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.35); font-size: 14px;"><i class="bi ${icon}"></i></div>`,
            iconSize: [32, 32],
            iconAnchor: [16, 16],
            popupAnchor: [0, -16]
        });
    }

    // Helper: Badge class
    function getBadgeClass(status) {
        if (status === 'IN OFFICE') return 'status-badge-office';
        if (status === 'OUTSIDE OFFICE') return 'status-badge-outside';
        if (status === 'ON OFFICIAL DUTY') return 'status-badge-duty';
        if (status === 'RETURNED TO OFFICE') return 'status-badge-returned';
        return 'status-badge-unavail';
    }

    // Fetch live positions from API
    function fetchLivePositions() {
        const search = document.getElementById('filterSearch').value.trim();
        const status = document.getElementById('filterStatus').value;
        const dg = document.getElementById('filterDG').value;

        const params = new URLSearchParams();
        if (search) params.append('search', search);
        if (status) params.append('status', status);
        if (dg) params.append('diresaun_geral', dg);

        fetch("{{ route('gps.api.live_positions') }}?" + params.toString())
            .then(res => res.json())
            .then(data => {
                allPositions = data.positions || [];
                renderMarkers(allPositions);
                renderPersonnelList(allPositions);

                const countEl = document.getElementById('activePersonnelCount');
                if (countEl) countEl.innerText = `${allPositions.length} funsionáriu ativu`;

                const timeEl = document.getElementById('lastUpdatedTime');
                if (timeEl) timeEl.innerText = `Atualizadu: ${data.timestamp || new Date().toLocaleTimeString()}`;
            })
            .catch(err => {
                console.error("Error fetching live GPS positions:", err);
            });
    }

    // Render Markers on Map
    function renderMarkers(positions) {
        markersLayer.clearLayers();
        markersMap = {};

        positions.forEach(p => {
            if (!p.latitude || !p.longitude) return;

            const icon = getMarkerIcon(p.status);
            const badgeClass = getBadgeClass(p.status);

            const popupContent = `
                <div style="min-width: 220px; font-family: inherit;">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <strong class="text-dark" style="font-size: 14px;">${p.naran}</strong>
                    </div>
                    <div class="mb-2">
                        <span class="badge ${badgeClass} px-2 py-1" style="font-size: 11px;">${p.status}</span>
                    </div>
                    <div class="small text-muted mb-1">
                        <div><strong>ID:</strong> ${p.numero_id} | <strong>Kargu:</strong> ${p.kargo}</div>
                        <div><strong>Unidade:</strong> ${p.diresaun_geral}</div>
                        ${p.destinu ? `<div><i class="bi bi-geo-alt-fill text-danger"></i> <strong>Destinu:</strong> ${p.destinu}</div>` : ''}
                    </div>
                    <hr class="my-1">
                    <div class="d-flex justify-content-between text-muted" style="font-size: 11px;">
                        <span><i class="bi bi-speedometer2"></i> ${p.speed || 0} km/h</span>
                        <span><i class="bi bi-battery-charging text-success"></i> ${p.battery ? p.battery + '%' : '-'}</span>
                        <span><i class="bi bi-clock"></i> ${p.last_ping_exact || '-'}</span>
                    </div>
                    <div class="mt-2 text-end">
                        <a href="/gps/route/${p.session_id}" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 11px;">
                            <i class="bi bi-signpost-2"></i> Haree Rota
                        </a>
                    </div>
                </div>
            `;

            const marker = L.marker([p.latitude, p.longitude], { icon: icon })
                .addTo(markersLayer)
                .bindPopup(popupContent);

            markersMap[p.session_id] = marker;
        });
    }

    // Render Personnel List in Floating Sidebar
    function renderPersonnelList(positions) {
        const container = document.getElementById('personnelListContainer');
        if (!container) return;

        if (positions.length === 0) {
            container.innerHTML = `
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-person-x fs-2 mb-1 d-block"></i>
                    <p class="small mb-0">La iha funsionáriu ativu tuir filtru ne'e.</p>
                </div>
            `;
            return;
        }

        let html = '';
        positions.forEach(p => {
            const badgeClass = getBadgeClass(p.status);
            html += `
                <div class="p-2 mb-1 rounded user-list-item border border-light" onclick="focusOnEmployee(${p.session_id}, ${p.latitude}, ${p.longitude})">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="fw-bold text-dark small text-truncate" style="max-width: 170px;">${p.naran}</div>
                        <span class="badge ${badgeClass} py-0 px-1" style="font-size: 10px;">${p.status}</span>
                    </div>
                    <div class="d-flex justify-content-between text-muted mt-1" style="font-size: 11px;">
                        <span class="text-truncate" style="max-width: 160px;">${p.diresaun_geral}</span>
                        <span>${p.last_ping}</span>
                    </div>
                    ${p.destinu ? `<div class="text-primary small text-truncate mt-1" style="font-size: 11px;"><i class="bi bi-geo-alt-fill text-danger"></i> ${p.destinu}</div>` : ''}
                </div>
            `;
        });
        container.innerHTML = html;
    }

    // Window global to pan and open popup from list
    window.focusOnEmployee = function (sessionId, lat, lng) {
        if (!lat || !lng) return;
        map.flyTo([lat, lng], 17, { duration: 1.2 });
        if (markersMap[sessionId]) {
            setTimeout(() => {
                markersMap[sessionId].openPopup();
            }, 600);
        }
    };

    // Auto-refresh control
    function startAutoRefresh() {
        if (refreshInterval) clearInterval(refreshInterval);
        refreshInterval = setInterval(fetchLivePositions, 15000); // 15 seconds
        isAutoRefresh = true;
        const icon = document.getElementById('btnPauseIcon');
        if (icon) { icon.className = 'bi bi-pause-fill'; }
        const text = document.getElementById('statusPollingText');
        if (text) { text.innerText = 'Live (15s)'; }
        const dot = document.getElementById('liveIndicator');
        if (dot) { dot.style.display = 'inline-block'; }
    }

    function stopAutoRefresh() {
        if (refreshInterval) clearInterval(refreshInterval);
        isAutoRefresh = false;
        const icon = document.getElementById('btnPauseIcon');
        if (icon) { icon.className = 'bi bi-play-fill'; }
        const text = document.getElementById('statusPollingText');
        if (text) { text.innerText = 'Pauzado'; }
        const dot = document.getElementById('liveIndicator');
        if (dot) { dot.style.display = 'none'; }
    }

    document.getElementById('btnToggleAutoRefresh').addEventListener('click', function () {
        if (isAutoRefresh) stopAutoRefresh();
        else startAutoRefresh();
    });

    document.getElementById('btnManualRefresh').addEventListener('click', function () {
        fetchLivePositions();
    });

    // Filter event listeners
    document.getElementById('filterSearch').addEventListener('input', fetchLivePositions);
    document.getElementById('filterStatus').addEventListener('change', fetchLivePositions);
    document.getElementById('filterDG').addEventListener('change', fetchLivePositions);

    // Floating panel collapse toggle
    const floatingPanel = document.getElementById('floatingListPanel');
    document.getElementById('btnClosePanel').addEventListener('click', function () {
        floatingPanel.classList.add('collapsed');
    });
    document.getElementById('btnToggleListPanel').addEventListener('click', function () {
        floatingPanel.classList.toggle('collapsed');
    });

    // Initial fetch & loop
    fetchLivePositions();
    startAutoRefresh();
});
</script>
@endsection
