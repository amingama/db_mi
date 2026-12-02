@extends('layouts.app')

@section('page_title', 'Autorizasaun Reuniaun Emerjénsia')

@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<div class="container-fluid px-0">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-1"><i class="bi bi-megaphone-fill text-primary me-2"></i>Reuniaun Emerjénsia & Servisu Ofisiál</h3>
            <p class="text-muted small mb-0">Superadmin fó autorizasaun ba funsionáriu atu halo absénsia iha fatin reuniaun liur ka servisu ofisiál</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-primary rounded-pill px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#createEmergencyModal">
                <i class="bi bi-plus-circle me-1"></i>Kria Autorizasaun Foun
            </button>
        </div>
    </div>

    <!-- Authorizations List -->
    <div class="card border-0 rounded-4 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase">
                        <tr>
                            <th>Data & Oras</th>
                            <th>Naran Reuniaun / Atividade</th>
                            <th>Modalidade</th>
                            <th>Fatin & Radius</th>
                            <th>Funsionáriu Autorizadu</th>
                            <th>Status</th>
                            <th class="text-end">Asaun</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($authorizations as $a)
                            <tr>
                                <td>
                                    <div class="fw-bold font-monospace">{{ $a->meeting_date->format('d/m/Y') }}</div>
                                    <small class="text-primary font-monospace fw-semibold">{{ substr($a->start_time, 0, 5) }} - {{ substr($a->end_time, 0, 5) }}</small>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $a->title }}</div>
                                    <small class="text-muted">{{ $a->objective ?? '-' }}</small>
                                </td>
                                <td>
                                    <span class="badge {{ $a->authorization_type === 'Emergency Meeting' ? 'bg-primary' : 'bg-info text-dark' }}">
                                        {{ $a->authorization_type }}
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark"><i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $a->location_name }}</div>
                                    <small class="text-muted">Radius: {{ $a->radius_meters }}m</small>
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach($a->employees as $emp)
                                            <span class="badge bg-light text-dark border small">
                                                {{ $emp->funcionario?->naran_kompletu ?? $emp->funcionario_id }}
                                            </span>
                                        @endforeach
                                    </div>
                                </td>
                                <td>
                                    @php
                                        $sColor = match($a->status) {
                                            'Approved' => 'success',
                                            'Active' => 'primary',
                                            'Completed' => 'secondary',
                                            'Cancelled' => 'danger',
                                            'Expired' => 'dark',
                                            default => 'warning'
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $sColor }}">{{ $a->status }}</span>
                                </td>
                                <td class="text-end">
                                    <div class="dropdown d-inline">
                                        <button class="btn btn-sm btn-outline-secondary rounded-pill px-3 dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                            Muda Status
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                            <li><form action="{{ route('attendance.emergency.status', $a->id) }}" method="POST">@csrf<input type="hidden" name="status" value="Approved"><button class="dropdown-item">Aprovadu (Approved)</button></form></li>
                                            <li><form action="{{ route('attendance.emergency.status', $a->id) }}" method="POST">@csrf<input type="hidden" name="status" value="Active"><button class="dropdown-item">Ativu (Active)</button></form></li>
                                            <li><form action="{{ route('attendance.emergency.status', $a->id) }}" method="POST">@csrf<input type="hidden" name="status" value="Completed"><button class="dropdown-item">Kompletu (Completed)</button></form></li>
                                            <li><form action="{{ route('attendance.emergency.status', $a->id) }}" method="POST">@csrf<input type="hidden" name="status" value="Cancelled"><button class="dropdown-item text-danger">Kansela (Cancelled)</button></form></li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-1"></i>
                                    Seidauk iha autorizasaun reuniaun emerjénsia.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $authorizations->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Modal Create Emergency Meeting Authorization -->
<div class="modal fade" id="createEmergencyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 shadow">
            <form action="{{ route('attendance.emergency.store') }}" method="POST">
                @csrf
                <input type="hidden" name="superadmin_lat" id="emgAdminLat" value="">
                <input type="hidden" name="superadmin_lng" id="emgAdminLng" value="">
                <input type="hidden" name="superadmin_gps_accuracy" id="emgAdminAcc" value="">

                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Kria Autorizasaun Reuniaun Emerjénsia / Servisu Ofisiál</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Naran Reuniaun / Atividade:</label>
                            <input type="text" name="title" class="form-control rounded-3" placeholder="Ex: Reuniaun Emerjénsia Konsellu Ministru" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Modalidade:</label>
                            <select name="authorization_type" class="form-select rounded-3">
                                <option value="Emergency Meeting">Authorized Outside Office (Reuniaun Emerjénsia)</option>
                                <option value="Official Duty">Authorized Official Duty (Servisu Ofisiál)</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Data Reuniaun:</label>
                            <input type="date" name="meeting_date" class="form-control rounded-3" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Oras Hahú:</label>
                            <input type="time" name="start_time" class="form-control rounded-3" value="08:30" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Oras Remata:</label>
                            <input type="time" name="end_time" class="form-control rounded-3" value="17:00" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold">Fatin Reuniaun / Lokalizasaun:</label>
                            <input type="text" name="location_name" class="form-control rounded-3" placeholder="Ex: Palásiu Governu / Sala Konferénsia" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Radius GPS Fatin (Metru):</label>
                            <input type="number" name="radius_meters" class="form-control rounded-3" value="100" min="20" max="5000">
                        </div>

                        <!-- Superadmin GPS Live Capture -->
                        <div class="col-12">
                            <div class="p-3 rounded-3 bg-light border d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-bold small text-dark"><i class="bi bi-geo-alt-fill text-danger me-1"></i>GPS Superadmin (Smartphone/Laptop):</div>
                                    <div id="emgAdminGpsText" class="text-muted small">Deteta hela GPS...</div>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="captureAdminGps()">
                                    <i class="bi bi-crosshair me-1"></i>Kaptura GPS Superadmin
                                </button>
                            </div>
                        </div>

                        <!-- Employee Selection Multiple -->
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Hili Funsionáriu sira ne'ebé Autorizadu:</label>
                            <select name="employee_ids[]" class="form-select rounded-3" multiple size="5" required>
                                @foreach($funcionarios as $f)
                                    <option value="{{ $f->numero_id }}">{{ $f->numero_id }} - {{ $f->naran_kompletu }} ({{ $f->departamento ?? 'Geral' }})</option>
                                @endforeach
                            </select>
                            <small class="text-muted">Hanehan Ctrl / Shift atu hili funsionáriu liu ida.</small>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-semibold">Objetivu / Observasaun:</label>
                            <textarea name="objective" class="form-control rounded-3" rows="2" placeholder="Deskrisaun atividade..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Salva & Ativa Autorizasaun</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function captureAdminGps() {
        const text = document.getElementById('emgAdminGpsText');
        text.innerText = "Buka hela GPS...";

        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    document.getElementById('emgAdminLat').value = pos.coords.latitude;
                    document.getElementById('emgAdminLng').value = pos.coords.longitude;
                    document.getElementById('emgAdminAcc').value = pos.coords.accuracy;
                    text.innerHTML = `<span class="text-success fw-bold">Kapturadu: ${pos.coords.latitude.toFixed(6)}, ${pos.coords.longitude.toFixed(6)} (±${Math.round(pos.coords.accuracy)}m)</span>`;
                },
                (err) => {
                    text.innerHTML = `<span class="text-danger">La bele hetan GPS: ${err.message}</span>`;
                },
                { enableHighAccuracy: true }
            );
        }
    }

    document.addEventListener("DOMContentLoaded", function () {
        captureAdminGps();
    });
</script>
@endsection
