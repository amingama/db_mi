@extends('layouts.app')

@section('title', 'Kria Pedidu Servisu Liur')
@section('page_title', 'Formuláriu Pedidu Servisu Liur')

@section('styles')
<style>
    #destinationPickerMap {
        height: 280px;
        width: 100%;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
</style>
@endsection

@section('content')
<div class="container-fluid px-0">
    <div class="mb-3">
        <a href="{{ route('gps.field_work.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Fila ba Lista Pedidu
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm" style="border-radius: 14px;">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-0 text-dark">
                            <i class="bi bi-briefcase-fill text-primary me-2"></i>Formuláriu Pedidu Servisu Liur (Official Duty)
                        </h5>
                        <small class="text-muted">Prenxe dadus misaun servisu ofisiál iha liur eskritóriu ba superior nia aprovasaun</small>
                    </div>
                    <span class="badge bg-primary text-white">HIRÁRKIA AUTOMÁTIKU</span>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('gps.field_work.store') }}" method="POST">
                        @csrf

                        <!-- Employee Selection / Info -->
                        @if(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
                            <div class="mb-4 p-3 bg-light rounded border">
                                <label class="form-label small fw-bold text-dark">Hili Funsionáriu <span class="text-danger">*</span></label>
                                <select name="funcionario_id" id="selectFuncionario" class="form-select" onchange="window.location.href='?funcionario_id=' + this.value">
                                    @foreach($allFuncionarios as $f)
                                        <option value="{{ $f->id }}" {{ $activeFunc && $activeFunc->id == $f->id ? 'selected' : '' }}>
                                            {{ $f->naran_kompletu }} (ID: {{ $f->numero_id ?? '-' }}) - {{ $f->kargo_actual ?: ($f->cargo ?? 'Staff') }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @else
                            <input type="hidden" name="funcionario_id" value="{{ $activeFunc->id }}">
                        @endif

                        @if($activeFunc)
                            @php
                                $superiorInfo = \App\Models\RelatorioAtividade::resolveSuperior($activeFunc);
                            @endphp
                            <!-- Employee Summary Badge -->
                            <div class="p-3 mb-4 rounded border" style="background: #f1f5f9;">
                                <div class="row g-2 align-items-center">
                                    <div class="col-md-6">
                                        <div class="fw-bold text-dark fs-6">{{ $activeFunc->naran_kompletu }}</div>
                                        <div class="small text-muted">
                                            <strong>ID:</strong> {{ $activeFunc->numero_id ?? '-' }} &bull;
                                            <strong>Kargu:</strong> {{ $activeFunc->kargo_actual ?: ($activeFunc->cargo ?? 'Staff') }}
                                        </div>
                                        <div class="small text-muted">
                                            <strong>Unidade:</strong> {{ $activeFunc->diresaun_geral ?? '-' }} &bull;
                                            {{ $activeFunc->departamento ?? $activeFunc->diresaun_nacional ?? '-' }}
                                        </div>
                                    </div>
                                    <div class="col-md-6 text-md-end">
                                        <span class="badge bg-secondary text-white mb-1">Superior Aprovadór Jerárkiku</span>
                                        <div class="fw-bold text-dark">{{ $superiorInfo['superior_kargo'] }}</div>
                                        <small class="text-muted">{{ $superiorInfo['superior_naran'] }}</small>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Duty Details -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Data Servisu <span class="text-danger">*</span></label>
                                <input type="date" name="data_servisu" class="form-control" value="{{ old('data_servisu', date('Y-m-d')) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Oras Sai Estimadu <span class="text-danger">*</span></label>
                                <input type="time" name="oras_sai_estimadu" class="form-control" value="{{ old('oras_sai_estimadu', '08:30') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Oras Fila Estimadu <span class="text-danger">*</span></label>
                                <input type="time" name="oras_fila_estimadu" class="form-control" value="{{ old('oras_fila_estimadu', '17:00') }}" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Fatin Destinu <span class="text-danger">*</span></label>
                                <input type="text" name="destinu" class="form-control" placeholder="Ex: Postu Polísia Metinaro, Díli" value="{{ old('destinu') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Objetivu Servisu <span class="text-danger">*</span></label>
                                <input type="text" name="objetivu_servisu" class="form-control" placeholder="Ex: Inspesaun instalasaun no seguransa lokal" value="{{ old('objetivu_servisu') }}" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold">Deskrisaun Atividade Servisu <span class="text-danger">*</span></label>
                            <textarea name="deskrisaun_atividade" class="form-control" rows="3" placeholder="Esplika detallu servisu ne'ebé sei hala'o iha liur..." required>{{ old('deskrisaun_atividade') }}</textarea>
                        </div>

                        <!-- Optional Destination GPS Location Picker -->
                        <div class="card border border-light-subtle bg-light mb-4">
                            <div class="card-header bg-transparent py-2 border-bottom">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold small text-dark"><i class="bi bi-pin-map text-danger me-1"></i>Koordinada Destinu (Opsiun)</span>
                                    <small class="text-muted">Klike iha mapa atu foti koordinada destinu</small>
                                </div>
                            </div>
                            <div class="card-body p-3">
                                <div id="destinationPickerMap" class="mb-3"></div>
                                <div class="row g-2">
                                    <div class="col-md-4">
                                        <label class="form-label small text-muted mb-0">Destinu Latitude</label>
                                        <input type="number" step="0.0000001" id="destLat" name="destinu_latitude" class="form-control form-control-sm" placeholder="-8.55..." value="{{ old('destinu_latitude') }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small text-muted mb-0">Destinu Longitude</label>
                                        <input type="number" step="0.0000001" id="destLng" name="destinu_longitude" class="form-control form-control-sm" placeholder="125.57..." value="{{ old('destinu_longitude') }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small text-muted mb-0">Raio Destinu (Metru)</label>
                                        <input type="number" name="destinu_radius" class="form-control form-control-sm" value="{{ old('destinu_radius', 200) }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('gps.field_work.index') }}" class="btn btn-outline-secondary">
                                Kansela
                            </a>
                            <button type="submit" class="btn btn-primary fw-bold px-4">
                                <i class="bi bi-send-check me-1"></i> Submete Pedidu ba Superior
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const defaultLat = {{ $geofence ? $geofence->latitude : -8.5568600 }};
    const defaultLng = {{ $geofence ? $geofence->longitude : 125.5786600 }};

    const map = L.map('destinationPickerMap').setView([defaultLat, defaultLng], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    let destMarker = null;

    function setDestCoords(lat, lng) {
        document.getElementById('destLat').value = lat.toFixed(7);
        document.getElementById('destLng').value = lng.toFixed(7);

        if (!destMarker) {
            destMarker = L.marker([lat, lng], { draggable: true }).addTo(map)
                .bindPopup('<b>Fatin Destinu</b>');
            destMarker.on('dragend', function (e) {
                const pos = destMarker.getLatLng();
                setDestCoords(pos.lat, pos.lng);
            });
        } else {
            destMarker.setLatLng([lat, lng]);
        }
    }

    map.on('click', function (e) {
        setDestCoords(e.latlng.lat, e.latlng.lng);
    });

    const initLat = parseFloat(document.getElementById('destLat').value);
    const initLng = parseFloat(document.getElementById('destLng').value);
    if (!isNaN(initLat) && !isNaN(initLng)) {
        setDestCoords(initLat, initLng);
        map.setView([initLat, initLng], 15);
    }
});
</script>
@endsection
