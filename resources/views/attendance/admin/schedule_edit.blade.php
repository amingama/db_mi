@extends('layouts.app')

@section('title', 'Edita Oráriu Absénsia - Ministério do Interior')

@section('content')
<div class="container-fluid px-4 py-3">

    <!-- Page Header & Breadcrumb -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('attendance.dashboard') }}" class="text-decoration-none">Jestaun Absénsia</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edita Oráriu Absénsia</li>
                </ol>
            </nav>
            <h3 class="fw-bold mb-0 text-dark d-flex align-items-center gap-2">
                <i class="bi bi-clock-history text-warning"></i>
                Edita Oráriu Absénsia Ofisiál
            </h3>
            <p class="text-muted small mb-0">Konfigura oras loke no taka ba pásu 4 absénsia loroloron nian (Super Administrador).</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('attendance.index') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                <i class="bi bi-fingerprint me-1"></i>Haree Tela Absénsia
            </a>
            <a href="{{ route('attendance.working_days.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                <i class="bi bi-calendar-week me-1"></i>Loron Servisu
            </a>
        </div>
    </div>

    <!-- Feedback Alerts -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm p-3 mb-4 d-flex align-items-center gap-3">
            <div class="bg-success text-white rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                <i class="bi bi-check-lg fs-4"></i>
            </div>
            <div class="flex-grow-1">
                <strong class="d-block text-success">Susesu!</strong>
                <span class="small">{{ session('success') }}</span>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(isset($errors) && $errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm p-3 mb-4 d-flex align-items-center gap-3">
            <div class="bg-danger text-white rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                <i class="bi bi-exclamation-triangle fs-4"></i>
            </div>
            <div class="flex-grow-1">
                <strong class="d-block text-danger">Atensaun! Iha erru balun:</strong>
                <ul class="mb-0 small ps-3">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Info Card -->
    <div class="card border-0 rounded-4 shadow-sm mb-4 bg-primary bg-opacity-10 border-start border-4 border-primary">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex align-items-start gap-3">
                <div class="bg-primary text-white rounded-circle p-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 46px; height: 46px;">
                    <i class="bi bi-info-circle-fill fs-4"></i>
                </div>
                <div>
                    <h6 class="fw-bold text-primary mb-1">Mekanizmu Funsionamentu Oráriu Absénsia</h6>
                    <p class="text-muted small mb-0">
                        Bainhira Superadmin altera oras iha pajina ne'e, botaun absénsia iha tela funsionáriu hotu sei loke no taka tuir oráriu foun automátikamente. Oras padrão tuir regra ofisiál mak: 
                        <strong>Dadéer (07:00 - 08:45)</strong>, 
                        <strong>Almoço (11:45 - 13:00)</strong>, 
                        <strong>Loraik (13:01 - 14:30)</strong>, no 
                        <strong>Kalan (17:15 - 19:00)</strong>.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Form -->
    <form action="{{ route('attendance.schedule.update') }}" method="POST">
        @csrf

        <div class="row g-4 mb-4">
            <!-- 1. CLOCK IN DADÉER -->
            <div class="col-md-6 col-xl-3">
                <div class="card h-100 border-0 rounded-4 shadow-sm overflow-hidden border-top border-4 border-success">
                    <div class="card-header bg-white border-0 pt-3 pb-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-success bg-opacity-10 text-success fw-bold px-2 py-1">Pásu 1</span>
                            <span class="badge bg-light text-muted border font-monospace small" id="preview_morning">
                                {{ $scheduleConfig['morning_start'] }} - {{ $scheduleConfig['morning_end'] }}
                            </span>
                        </div>
                    </div>
                    <div class="card-body p-4 text-center">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center p-3 mb-3 bg-success bg-opacity-10 text-success" style="width: 60px; height: 60px;">
                            <i class="bi bi-box-arrow-in-right fs-3"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-1">Clock In Dadéer</h5>
                        <p class="text-muted small mb-3">Absen Pagi (Entrada Dader)</p>

                        <div class="text-start">
                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-secondary">
                                    <i class="bi bi-play-circle me-1 text-success"></i>Oras Hahú Loke (Start)
                                </label>
                                <input type="time" name="morning_start" id="morning_start" class="form-control form-control-lg font-monospace text-center @error('morning_start') is-invalid @enderror" value="{{ old('morning_start', $scheduleConfig['morning_start']) }}" required onchange="updatePreview()">
                                @error('morning_start')
                                    <div class="invalid-feedback small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold text-secondary">
                                    <i class="bi bi-stop-circle me-1 text-danger"></i>Oras Remata Taka (End)
                                </label>
                                <input type="time" name="morning_end" id="morning_end" class="form-control form-control-lg font-monospace text-center @error('morning_end') is-invalid @enderror" value="{{ old('morning_end', $scheduleConfig['morning_end']) }}" required onchange="updatePreview()">
                                @error('morning_end')
                                    <div class="invalid-feedback small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-light border-0 py-2 text-center small text-muted">
                        Padrão: <span class="fw-bold">07:00 - 08:45</span>
                    </div>
                </div>
            </div>

            <!-- 2. CLOCK OUT ALMOÇO -->
            <div class="col-md-6 col-xl-3">
                <div class="card h-100 border-0 rounded-4 shadow-sm overflow-hidden border-top border-4 border-warning">
                    <div class="card-header bg-white border-0 pt-3 pb-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-warning bg-opacity-25 text-warning fw-bold px-2 py-1">Pásu 2</span>
                            <span class="badge bg-light text-muted border font-monospace small" id="preview_lunch">
                                {{ $scheduleConfig['lunch_start'] }} - {{ $scheduleConfig['lunch_end'] }}
                            </span>
                        </div>
                    </div>
                    <div class="card-body p-4 text-center">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center p-3 mb-3 bg-warning bg-opacity-10 text-warning" style="width: 60px; height: 60px;">
                            <i class="bi bi-cup-hot-fill fs-3"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-1">Clock Out Almoço</h5>
                        <p class="text-muted small mb-3">Absen Istirahat Siang (Deskansu)</p>

                        <div class="text-start">
                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-secondary">
                                    <i class="bi bi-play-circle me-1 text-success"></i>Oras Hahú Loke (Start)
                                </label>
                                <input type="time" name="lunch_start" id="lunch_start" class="form-control form-control-lg font-monospace text-center @error('lunch_start') is-invalid @enderror" value="{{ old('lunch_start', $scheduleConfig['lunch_start']) }}" required onchange="updatePreview()">
                                @error('lunch_start')
                                    <div class="invalid-feedback small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold text-secondary">
                                    <i class="bi bi-stop-circle me-1 text-danger"></i>Oras Remata Taka (End)
                                </label>
                                <input type="time" name="lunch_end" id="lunch_end" class="form-control form-control-lg font-monospace text-center @error('lunch_end') is-invalid @enderror" value="{{ old('lunch_end', $scheduleConfig['lunch_end']) }}" required onchange="updatePreview()">
                                @error('lunch_end')
                                    <div class="invalid-feedback small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-light border-0 py-2 text-center small text-muted">
                        Padrão: <span class="fw-bold">11:45 - 13:00</span>
                    </div>
                </div>
            </div>

            <!-- 3. CLOCK IN LORAIK -->
            <div class="col-md-6 col-xl-3">
                <div class="card h-100 border-0 rounded-4 shadow-sm overflow-hidden border-top border-4 border-info">
                    <div class="card-header bg-white border-0 pt-3 pb-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-info bg-opacity-25 text-info fw-bold px-2 py-1">Pásu 3</span>
                            <span class="badge bg-light text-muted border font-monospace small" id="preview_afternoon">
                                {{ $scheduleConfig['afternoon_start'] }} - {{ $scheduleConfig['afternoon_end'] }}
                            </span>
                        </div>
                    </div>
                    <div class="card-body p-4 text-center">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center p-3 mb-3 bg-info bg-opacity-10 text-info" style="width: 60px; height: 60px;">
                            <i class="bi bi-arrow-clockwise fs-3"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-1">Clock In Loraik</h5>
                        <p class="text-muted small mb-3">Absen Masuk Siang (Fila Husi Almoço)</p>

                        <div class="text-start">
                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-secondary">
                                    <i class="bi bi-play-circle me-1 text-success"></i>Oras Hahú Loke (Start)
                                </label>
                                <input type="time" name="afternoon_start" id="afternoon_start" class="form-control form-control-lg font-monospace text-center @error('afternoon_start') is-invalid @enderror" value="{{ old('afternoon_start', $scheduleConfig['afternoon_start']) }}" required onchange="updatePreview()">
                                @error('afternoon_start')
                                    <div class="invalid-feedback small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold text-secondary">
                                    <i class="bi bi-stop-circle me-1 text-danger"></i>Oras Remata Taka (End)
                                </label>
                                <input type="time" name="afternoon_end" id="afternoon_end" class="form-control form-control-lg font-monospace text-center @error('afternoon_end') is-invalid @enderror" value="{{ old('afternoon_end', $scheduleConfig['afternoon_end']) }}" required onchange="updatePreview()">
                                @error('afternoon_end')
                                    <div class="invalid-feedback small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-light border-0 py-2 text-center small text-muted">
                        Padrão: <span class="fw-bold">13:01 - 14:30</span>
                    </div>
                </div>
            </div>

            <!-- 4. CLOCK OUT KALAN -->
            <div class="col-md-6 col-xl-3">
                <div class="card h-100 border-0 rounded-4 shadow-sm overflow-hidden border-top border-4 border-danger">
                    <div class="card-header bg-white border-0 pt-3 pb-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-danger bg-opacity-10 text-danger fw-bold px-2 py-1">Pásu 4</span>
                            <span class="badge bg-light text-muted border font-monospace small" id="preview_evening">
                                {{ $scheduleConfig['evening_start'] }} - {{ $scheduleConfig['evening_end'] }}
                            </span>
                        </div>
                    </div>
                    <div class="card-body p-4 text-center">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center p-3 mb-3 bg-danger bg-opacity-10 text-danger" style="width: 60px; height: 60px;">
                            <i class="bi bi-box-arrow-left fs-3"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-1">Clock Out Kalan</h5>
                        <p class="text-muted small mb-3">Absen Pulang (Remata Servisu)</p>

                        <div class="text-start">
                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-secondary">
                                    <i class="bi bi-play-circle me-1 text-success"></i>Oras Hahú Loke (Start)
                                </label>
                                <input type="time" name="evening_start" id="evening_start" class="form-control form-control-lg font-monospace text-center @error('evening_start') is-invalid @enderror" value="{{ old('evening_start', $scheduleConfig['evening_start']) }}" required onchange="updatePreview()">
                                @error('evening_start')
                                    <div class="invalid-feedback small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold text-secondary">
                                    <i class="bi bi-stop-circle me-1 text-danger"></i>Oras Remata Taka (End)
                                </label>
                                <input type="time" name="evening_end" id="evening_end" class="form-control form-control-lg font-monospace text-center @error('evening_end') is-invalid @enderror" value="{{ old('evening_end', $scheduleConfig['evening_end']) }}" required onchange="updatePreview()">
                                @error('evening_end')
                                    <div class="invalid-feedback small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-light border-0 py-2 text-center small text-muted">
                        Padrão: <span class="fw-bold">17:15 - 19:00</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Bar -->
        <div class="card border-0 rounded-4 shadow-sm bg-white p-3">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" onclick="resetToDefaults()">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>Restaura ba Padrão Ofisiál
                </button>
                <div class="d-flex gap-2">
                    <a href="{{ route('attendance.dashboard') }}" class="btn btn-light rounded-pill px-4">
                        Kansela
                    </a>
                    <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">
                        <i class="bi bi-check2-circle me-1"></i>Salva Konfigurasaun Oráriu
                    </button>
                </div>
            </div>
        </div>
    </form>

</div>

<script>
function updatePreview() {
    const mStart = document.getElementById('morning_start').value || '07:00';
    const mEnd = document.getElementById('morning_end').value || '08:45';
    document.getElementById('preview_morning').innerText = `${mStart} - ${mEnd}`;

    const lStart = document.getElementById('lunch_start').value || '11:45';
    const lEnd = document.getElementById('lunch_end').value || '13:00';
    document.getElementById('preview_lunch').innerText = `${lStart} - ${lEnd}`;

    const aStart = document.getElementById('afternoon_start').value || '13:01';
    const aEnd = document.getElementById('afternoon_end').value || '14:30';
    document.getElementById('preview_afternoon').innerText = `${aStart} - ${aEnd}`;

    const eStart = document.getElementById('evening_start').value || '17:15';
    const eEnd = document.getElementById('evening_end').value || '19:00';
    document.getElementById('preview_evening').innerText = `${eStart} - ${eEnd}`;
}

function resetToDefaults() {
    if (confirm('Ita-boot hakarak duni atu restaura oráriu ba valor padrão ofisiál (07:00-08:45, 11:45-13:00, 13:01-14:30, 17:15-19:00)?')) {
        document.getElementById('morning_start').value = '07:00';
        document.getElementById('morning_end').value = '08:45';
        document.getElementById('lunch_start').value = '11:45';
        document.getElementById('lunch_end').value = '13:00';
        document.getElementById('afternoon_start').value = '13:01';
        document.getElementById('afternoon_end').value = '14:30';
        document.getElementById('evening_start').value = '17:15';
        document.getElementById('evening_end').value = '19:00';
        updatePreview();
    }
}
</script>
@endsection
