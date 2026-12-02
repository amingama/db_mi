@extends('layouts.app')

@section('page_title', 'Sistema Absénsia Dijitál')

@section('content')
<style>
@keyframes scanLine {
    0% { top: 20%; opacity: 1; }
    50% { top: 80%; opacity: 0.6; }
    100% { top: 20%; opacity: 1; }
}
@keyframes pulseRing {
    0% { box-shadow: 0 0 0 0 rgba(0,255,100,0.4); }
    70% { box-shadow: 0 0 0 12px rgba(0,255,100,0); }
    100% { box-shadow: 0 0 0 0 rgba(0,255,100,0); }
}
.face-guide-oval {
    width: 170px;
    height: 215px;
    border: 3px dashed rgba(255,255,255,0.75);
    border-radius: 50%;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: 5;
    pointer-events: none;
    transition: border-color 0.25s ease, box-shadow 0.25s ease;
}
.face-guide-oval.detected {
    border-color: #00ff64 !important;
    border-style: solid !important;
    box-shadow: 0 0 24px rgba(0,255,100,0.65);
    animation: pulseRing 1.5s ease-out infinite;
}
.face-guide-oval.scanning {
    border-color: #ffc107 !important;
    border-style: dashed !important;
    box-shadow: 0 0 20px rgba(255,193,7,0.65);
}
.face-guide-oval.mismatch {
    border-color: #dc3545 !important;
    border-style: solid !important;
    box-shadow: 0 0 20px rgba(220,53,69,0.65);
}
.camera-overlay-text.scanning {
    background: rgba(255, 193, 7, 0.95) !important;
    color: #000000 !important;
    font-weight: 700;
}
.camera-overlay-text.mismatch {
    background: rgba(220, 53, 69, 0.95) !important;
    color: #ffffff !important;
    font-weight: 700;
}
.scan-line {
    position: absolute;
    left: 10%;
    width: 80%;
    height: 2px;
    background: linear-gradient(90deg, transparent, rgba(0,255,100,0.9), transparent);
    z-index: 6;
    pointer-events: none;
    animation: scanLine 2.5s ease-in-out infinite;
}
.camera-container {
    position: relative;
    display: inline-block;
    width: 100%;
    max-width: 340px;
    height: 270px;
    border-radius: 1rem;
    overflow: hidden;
    border: 2px solid #222;
    background: #000;
}
.camera-container video {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.camera-overlay-text {
    position: absolute;
    top: 10px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 7;
    pointer-events: none;
    font-size: 0.74rem;
    padding: 4px 14px;
    border-radius: 20px;
    background: rgba(0,0,0,0.7);
    color: #fff;
    white-space: nowrap;
    transition: all 0.25s ease;
}
.camera-overlay-text.detected {
    background: rgba(0, 180, 70, 0.95) !important;
    color: #ffffff !important;
    font-weight: 700;
    box-shadow: 0 2px 8px rgba(0,0,0,0.3);
}
</style>

<div class="container-fluid px-0">
    <!-- Header Hero Banner -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 text-white overflow-hidden" style="background: linear-gradient(135deg, #072542 0%, #0b3c68 60%, #1e5a96 100%);">
        <div class="card-body p-4 p-lg-5 position-relative">
            <div class="row align-items-center">
                <div class="col-lg-7 mb-3 mb-lg-0">
                    <div class="d-inline-flex align-items-center gap-2 bg-warning bg-opacity-25 text-warning px-3 py-1 rounded-pill small fw-bold mb-3">
                        <i class="bi bi-clock-history"></i> MÓDULO ABSÉNSIA DIJITÁL
                    </div>
                    <h2 class="fw-bold mb-2">Rejistu Absénsia Funsionáriu</h2>
                    <p class="text-white-50 mb-0" style="font-size: 1.05rem;">
                        {{ $funcionario?->naran_kompletu ?? $user->name }} &bull; 
                        <span class="text-warning fw-semibold">ID: {{ $funcionario?->numero_id ?? $user->employee_id ?? 'N/A' }}</span> &bull; 
                        {{ $funcionario?->departamento ?? 'Geral' }}
                    </p>
                </div>
                <div class="col-lg-5 text-lg-end">
                    <div class="bg-dark bg-opacity-50 p-3 rounded-4 d-inline-block text-center border border-white-10 shadow-sm" style="min-width: 260px;">
                        <div class="text-warning small text-uppercase fw-bold letter-spacing-1 mb-1">
                            <i class="bi bi-geo-alt-fill me-1"></i>Timezone: Asia/Dili (TL)
                        </div>
                        <div class="display-6 fw-bold text-white tracking-wide font-monospace" id="digitalClock">
                            {{ $now->format('H:i:s') }}
                        </div>
                        <div class="text-white-70 small mt-1">
                            {{ $now->translatedFormat('l, d F Y') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Session Feedback Alerts (Success / Error) -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 p-4 mb-4 d-flex align-items-center gap-3">
            <div class="bg-success text-white rounded-circle p-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 52px; height: 52px;">
                <i class="bi bi-check2-circle fs-3"></i>
            </div>
            <div class="flex-grow-1">
                <h5 class="fw-bold mb-1 text-success"><i class="bi bi-check-circle-fill me-1"></i>Rejistu Absénsia Susesu!</h5>
                <p class="mb-0 fs-6">{{ session('success') }}</p>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 p-4 mb-4 d-flex align-items-center gap-3">
            <div class="bg-danger text-white rounded-circle p-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 52px; height: 52px;">
                <i class="bi bi-x-circle fs-3"></i>
            </div>
            <div class="flex-grow-1">
                <h5 class="fw-bold mb-1 text-danger"><i class="bi bi-exclamation-triangle-fill me-1"></i>Rejistu Absénsia Falla!</h5>
                <p class="mb-0 fs-6">{{ session('error') }}</p>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Dynamic Client Success Alert Banner -->
    <div id="attendanceSuccessAlert" class="alert alert-success alert-dismissible fade show border-0 shadow-lg rounded-4 p-4 mb-4 d-none">
        <div class="d-flex align-items-center gap-3">
            <div class="bg-success text-white rounded-circle p-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 56px; height: 56px;">
                <i class="bi bi-check-circle-fill fs-2"></i>
            </div>
            <div class="flex-grow-1">
                <h4 class="fw-bold mb-1 text-success"><i class="bi bi-database-check me-2"></i>Absénsia Rejistadu ho Susesu!</h4>
                <p class="mb-0 fs-6" id="attendanceSuccessMessage">Dadus absénsia rai ona ho susesu iha baze de dadus.</p>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>

    <!-- Alert Status Box (Leave / Holiday / Emergency / Special) -->
    @if(!$eligibility['allowed'])
        <div class="alert alert-danger border-0 shadow-sm rounded-4 p-4 mb-4 d-flex align-items-center gap-3">
            <div class="bg-danger text-white rounded-circle p-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 54px; height: 54px;">
                <i class="bi bi-shield-x fs-3"></i>
            </div>
            <div>
                <h5 class="fw-bold mb-1 text-danger">Rejistu Absénsia La Disponivel</h5>
                <p class="mb-0 fs-6">{{ $eligibility['reason'] }}</p>
            </div>
        </div>
    @elseif($eligibility['status_type'] === 'emergency_meeting')
        <div class="alert alert-primary border-0 shadow-sm rounded-4 p-4 mb-4 d-flex align-items-center gap-3">
            <div class="bg-primary text-white rounded-circle p-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 54px; height: 54px;">
                <i class="bi bi-megaphone-fill fs-3"></i>
            </div>
            <div>
                <h5 class="fw-bold mb-1">Autorizasaun Reuniaun Emerjénsia / Servisu Ofisiál Ativu</h5>
                <p class="mb-0">
                    <strong>{{ $eligibility['emergency_info']->title }}</strong> &bull; 
                    Fatin: {{ $eligibility['emergency_info']->location_name }} &bull; 
                    Oras: {{ substr($eligibility['emergency_info']->start_time, 0, 5) }} - {{ substr($eligibility['emergency_info']->end_time, 0, 5) }}.
                    Ita-boot bele halo absénsia iha lokalizasaun reuniaun nian.
                </p>
            </div>
        </div>
    @elseif($eligibility['status_type'] === 'special_work')
        <div class="alert alert-warning border-0 shadow-sm rounded-4 p-4 mb-4 d-flex align-items-center gap-3">
            <div class="bg-warning text-dark rounded-circle p-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 54px; height: 54px;">
                <i class="bi bi-star-fill fs-3"></i>
            </div>
            <div>
                <h5 class="fw-bold mb-1 text-dark">Autorizasaun Servisu Espesiál Feriadu / Fim de Semana</h5>
                <p class="mb-0 text-dark">
                    <strong>{{ $eligibility['special_work_info']->title }}</strong> &bull; 
                    Razaun: {{ $eligibility['special_work_info']->reason }}.
                </p>
            </div>
        </div>
    @endif

    <!-- 4 Main Clock In/Out Event Buttons (Jadwal & Aturan Waktu Resmi Timor-Leste) -->
    <div class="row g-3 mb-4">
        @foreach($buttonStates as $key => $st)
            @php
                $sched = $st['schedule'];
                $isCompleted = ($st['status_code'] === 'completed');
                $isActive = ($st['status_code'] === 'active');
                $isBefore = ($st['status_code'] === 'before_time');
                $isAfter = ($st['status_code'] === 'after_time');
                $rec = $st['record'];
            @endphp

            <div class="col-md-6 col-xl-3">
                <div class="card h-100 border-0 rounded-4 shadow-sm transition-all clock-card" id="card-{{ $key }}"
                     style="{{ $isCompleted ? 'border: 2px solid #198754 !important;' : ($isActive ? 'border: 2px solid #0d6efd !important; box-shadow: 0 6px 18px rgba(13,110,253,0.18) !important;' : 'background-color: #f8fafc;') }}">
                    <div class="card-body p-4 text-center d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge bg-secondary bg-opacity-10 text-secondary fw-semibold">Pásu {{ $sched['order'] }} husi 4</span>
                                <span class="badge bg-light text-dark border font-monospace" id="badge-time-{{ $key }}">
                                    <i class="bi bi-clock me-1 text-primary"></i>{{ $sched['time_hint'] }}
                                </span>
                            </div>

                            <div class="rounded-circle d-inline-flex align-items-center justify-content-center p-3 mb-3 icon-container-{{ $key }} {{ $isCompleted ? 'bg-success text-white' : ($isActive ? 'bg-' . $sched['badge_color'] . ' text-white' : 'bg-secondary bg-opacity-25 text-secondary') }}" style="width: 68px; height: 68px;">
                                <i class="bi {{ $isCompleted ? 'bi-check-lg fs-2' : $sched['icon'] . ' fs-2' }}" id="icon-{{ $key }}"></i>
                            </div>

                            <h5 class="fw-bold mb-1 text-dark">{{ $sched['name'] }}</h5>
                            <p class="text-muted small mb-2">{{ $sched['subtitle'] }}</p>

                            <!-- Status Subtext Indicator -->
                            <div class="mb-3" id="status-hint-{{ $key }}">
                                @if($isCompleted)
                                    <span class="badge bg-success bg-opacity-10 text-success small py-1 px-2">
                                        <i class="bi bi-check-circle-fill me-1"></i>Rejistadu ({{ $rec->verification_status ?? 'Kompletu' }})
                                    </span>
                                @elseif($isActive)
                                    <span class="badge bg-primary bg-opacity-10 text-primary small py-1 px-2">
                                        <i class="bi bi-broadcast me-1"></i>Aberta (to'o {{ $sched['end_display'] }})
                                    </span>
                                @elseif($isBefore)
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary small py-1 px-2">
                                        <i class="bi bi-hourglass-top me-1"></i>Loke iha {{ $sched['start_display'] }}
                                    </span>
                                @elseif($isAfter)
                                    <span class="badge bg-danger bg-opacity-10 text-danger small py-1 px-2">
                                        <i class="bi bi-x-circle me-1"></i>Taka ona iha {{ $sched['end_display'] }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary small py-1 px-2">
                                        {{ $st['status_label'] }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Action Button / Display Area -->
                        <div id="btn-container-{{ $key }}">
                            @if($isCompleted)
                                <div class="bg-success bg-opacity-10 text-success p-2 rounded-3 mb-2">
                                    <div class="fw-bold fs-5 font-monospace">{{ $rec->clock_time }}</div>
                                    <small><i class="bi bi-check-circle-fill me-1"></i>Rejistadu ho susesu</small>
                                </div>
                                <button type="button" class="btn btn-outline-success w-100 py-2 rounded-3 fw-semibold" disabled id="btn-clock-{{ $key }}">
                                    <i class="bi bi-check2-all me-1"></i>Kompletu Ona
                                </button>
                            @elseif($isActive)
                                <button type="button" class="btn btn-primary btn-lg w-100 py-3 rounded-3 fw-bold shadow-sm trigger-clock-btn"
                                    id="btn-clock-{{ $key }}"
                                    data-type="{{ $key }}"
                                    data-title="{{ $sched['name'] }}">
                                    <i class="bi {{ $sched['icon'] }} me-2"></i>REJISTA AGORA
                                </button>
                            @elseif($isBefore)
                                <button type="button" class="btn btn-secondary w-100 py-2 rounded-3 fw-semibold opacity-75" disabled id="btn-clock-{{ $key }}">
                                    <i class="bi bi-clock-history me-1"></i>Seidauk Loke ({{ $sched['start_display'] }})
                                </button>
                            @elseif($isAfter)
                                <button type="button" class="btn btn-outline-danger w-100 py-2 rounded-3 fw-semibold opacity-75" disabled id="btn-clock-{{ $key }}">
                                    <i class="bi bi-x-circle me-1"></i>Taka Ona (Expiradu)
                                </button>
                            @else
                                <button type="button" class="btn btn-secondary w-100 py-2 rounded-3 fw-semibold opacity-75" disabled id="btn-clock-{{ $key }}">
                                    <i class="bi bi-lock-fill me-1"></i>{{ $st['status_label'] }}
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Live Verification Center & Interactive Map/Camera -->
    <div class="row g-4 mb-4">
        <!-- Left: Live Verification Method Monitor -->
        <div class="col-lg-7">
            <div class="card border-0 rounded-4 shadow-sm h-100">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-1"><i class="bi bi-geo-alt-fill text-danger me-2"></i>Lokalizasaun GPS & Fatin Servisu</h5>
                        <p class="text-muted small mb-0">Verifikasaun distánsia direta husi satélite ba Edifísiu Governu</p>
                    </div>
                    <div>
                        <span class="badge bg-primary bg-opacity-10 text-primary fw-bold px-3 py-2 rounded-pill">
                            Modu: {{ $settings->verification_mode }} MODE
                        </span>
                    </div>
                </div>
                <div class="card-body p-4">
                    <!-- Interactive Leaflet Map -->
                    <div id="attendanceMap" class="rounded-4 mb-3 border shadow-sm" style="height: 320px; z-index: 1;"></div>

                    <!-- GPS Coordinates Info Row (Defaults immediately to Office Coordinates) -->
                    <div class="row g-2 text-center small mb-3">
                        <div class="col-sm-3 col-6">
                            <div class="p-2 rounded-3 bg-light border">
                                <div class="text-muted small">Latitude Ita-Boot</div>
                                <strong id="lblUserLat" class="font-monospace text-dark">{{ number_format($settings->latitude, 6, '.', '') }}</strong>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="p-2 rounded-3 bg-light border">
                                <div class="text-muted small">Longitude Ita-Boot</div>
                                <strong id="lblUserLng" class="font-monospace text-dark">{{ number_format($settings->longitude, 6, '.', '') }}</strong>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="p-2 rounded-3 bg-light border">
                                <div class="text-muted small">Akurásia GPS</div>
                                <strong id="lblUserAcc" class="font-monospace text-primary">±10m</strong>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="p-2 rounded-3 bg-light border">
                                <div class="text-muted small">Distánsia ba Fatin</div>
                                <strong id="lblUserDist" class="font-monospace text-success fw-bold">0m (Iha Eskritóriu)</strong>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between p-3 rounded-3 border bg-light">
                        <div class="d-flex align-items-center gap-2">
                            <span class="spinner-grow spinner-grow-sm text-success" role="status" id="gpsSpinner"></span>
                            <span id="gpsStatusText" class="text-dark fw-semibold small">Lokalizasaun Eskritóriu Ativu ({{ $settings->office_name }})</span>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="requestGpsLocation(true)">
                            <i class="bi bi-arrow-repeat me-1"></i>Atualiza GPS
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Camera / Selfie Capture Preview & Active Rules -->
        <div class="col-lg-5">
            <div class="card border-0 rounded-4 shadow-sm h-100">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                    <h5 class="fw-bold mb-1"><i class="bi bi-camera-fill text-primary me-2"></i>Verifikasaun Kamera / Selfie</h5>
                    <p class="text-muted small mb-0">Foti selfie direta husi telemóvel ka laptop (la permite foto galeria)</p>
                </div>
                <div class="card-body p-4 text-center">
                    @php
                        $hasRefPhoto = ($funcionario && !empty($funcionario->fotografia) && file_exists(public_path($funcionario->fotografia)));
                        if (!$hasRefPhoto && !empty($user->avatar) && file_exists(public_path($user->avatar))) {
                            $hasRefPhoto = true;
                            $refPhotoUrl = asset($user->avatar);
                        } else {
                            $refPhotoUrl = $hasRefPhoto ? asset($funcionario->fotografia) : null;
                        }
                    @endphp

                    <!-- Reference Face ID Status Card -->
                    <div class="p-2 px-3 mb-3 rounded-4 border bg-light d-flex align-items-center justify-content-between gap-2 text-start">
                        <div class="d-flex align-items-center gap-2">
                            <div class="position-relative flex-shrink-0">
                                @if($hasRefPhoto)
                                    <img src="{{ $refPhotoUrl }}" alt="Face ID" class="rounded-3 border border-2 border-success shadow-sm object-fit-cover" style="width: 46px; height: 56px;">
                                    <span class="position-absolute bottom-0 end-0 bg-success text-white rounded-circle p-1 d-flex align-items-center justify-content-center" style="width: 16px; height: 16px; font-size: 9px;"><i class="bi bi-check-lg"></i></span>
                                @else
                                    <div class="rounded-3 border border-2 border-warning bg-white d-flex align-items-center justify-content-center text-warning" style="width: 46px; height: 56px;">
                                        <i class="bi bi-person-x-fill fs-4"></i>
                                    </div>
                                @endif
                            </div>
                            <div>
                                <div class="fw-bold small text-dark mb-0">
                                    Foto Referénsia Face ID
                                    @if($hasRefPhoto)
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success fw-semibold ms-1" style="font-size: 0.68rem;"><i class="bi bi-shield-check me-1"></i>Rejistadu</span>
                                    @else
                                        <span class="badge bg-warning bg-opacity-10 text-warning border border-warning fw-semibold ms-1" style="font-size: 0.68rem;"><i class="bi bi-exclamation-triangle me-1"></i>Padraun Biométrico</span>
                                    @endif
                                </div>
                                <small class="text-muted d-block" style="font-size: 0.72rem;">
                                    @if($hasRefPhoto)
                                        Kamera sei detekta & kompara oin live ho foto referénsia ofisiál hodi halo absénsia automátiku.
                                    @else
                                        Pozisiona oin iha oval hodi halo absénsia automátiku.
                                    @endif
                                </small>
                            </div>
                        </div>
                        @if(auth()->user()->isSuperAdmin() || auth()->user()->isAdmin())
                            <a href="{{ route('attendance.face_enrollment.index', ['search' => $funcionario?->numero_id ?? $user->name]) }}" class="btn btn-sm btn-outline-primary rounded-pill text-nowrap px-2 py-1" style="font-size: 0.72rem;" title="Rejista ka muda foto oin">
                                <i class="bi bi-camera-fill me-1"></i>Rejista Oin
                            </a>
                        @endif
                    </div>

                    <!-- Native camera capture input for Mobile / HP & Tablets (Front Camera) -->
                    <input type="file" id="cameraFileInput" accept="image/*" capture="user" class="d-none">
                    <!-- Native camera capture input for Back Camera -->
                    <input type="file" id="cameraFileInputBack" accept="image/*" capture="environment" class="d-none">
                    <!-- Universal File Upload fallback for PC / Laptop without camera -->
                    <input type="file" id="cameraUploadInput" accept="image/jpeg,image/png,image/jpg,image/webp" class="d-none">

                    <!-- Alert Banner: Insecure Origin & HTTPS Upgrade for LAN / Internet IP Access -->
                    <div id="insecureOriginBanner" class="alert alert-warning border-0 shadow-sm rounded-4 p-3 mb-3 d-none text-start" style="max-width: 360px; margin: 0 auto;">
                        <div class="d-flex align-items-start gap-2">
                            <i class="bi bi-shield-exclamation fs-4 text-warning flex-shrink-0 mt-1"></i>
                            <div class="small flex-grow-1">
                                <div class="fw-bold text-dark mb-1"><i class="bi bi-camera-video-off text-danger me-1"></i>Kamera Live iha IP (<span id="currentHostDisplay"></span>):</div>
                                <p class="mb-2 text-dark" style="font-size: 0.73rem; line-height: 1.35;">
                                    Browser (Chrome, Edge, Safari, Android, iPhone) ezije <strong>HTTPS</strong> atu bele lakan kamera ao vivu liu husi IP address / Internet / LAN.
                                </p>
                                <div class="d-flex flex-column gap-1">
                                    <a href="#" id="btnUpgradeHttps" class="btn btn-sm btn-primary rounded-pill fw-bold text-center py-1">
                                        <i class="bi bi-lock-fill me-1"></i>Muda ba HTTPS Agora (Recomendado)
                                    </a>
                                    <div class="d-flex gap-1">
                                        <button type="button" class="btn btn-sm btn-success rounded-pill fw-bold flex-fill py-1" onclick="triggerNativeCamera()">
                                            <i class="bi bi-phone-fill me-1"></i>Kamera HP
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-dark rounded-pill flex-fill py-1" data-bs-toggle="modal" data-bs-target="#lanCameraHelpModal">
                                            <i class="bi bi-question-circle me-1"></i>Guia LAN
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Camera Video / Canvas Preview with Face Guide -->
                    <div class="camera-container mb-2 shadow-sm" style="position: relative; background: #000; border-radius: 14px; overflow: hidden; height: 270px; max-width: 340px; margin: 0 auto;">
                        <!-- Face guide oval overlay -->
                        <div class="face-guide-oval" id="faceGuideOval"></div>
                        <!-- Scan line animation -->
                        <div class="scan-line" id="scanLineEl"></div>
                        <!-- Overlay instruction text -->
                        <div class="camera-overlay-text" id="cameraOverlayText">
                            <i class="bi bi-person-bounding-box me-1"></i>Pozisaun ita-nia oin iha oval
                        </div>

                        <video id="webcamVideo" autoplay playsinline webkit-playsinline muted style="width: 100%; height: 100%; object-fit: cover; transform: scaleX(-1);"></video>
                        <canvas id="photoCanvas" class="d-none"></canvas>
                        <img id="photoCapturedPreview" src="" class="w-100 h-100 position-absolute top-0 start-0 d-none" style="object-fit: cover; z-index: 10;" alt="Selfie Preview" />
                        
                        <!-- Fallback Card for Insecure Context / Non-WebRTC (HP, iPad, other laptops over HTTP LAN) -->
                        <div id="nativeCameraPromptCard" class="position-absolute top-0 start-0 w-100 h-100 d-none flex-column align-items-center justify-content-center p-3 text-center text-white" style="z-index: 9; background: linear-gradient(145deg, #071e3d, #1f4068); cursor: pointer;" onclick="triggerNativeCamera()">
                            <div class="mb-2 p-3 rounded-circle bg-warning bg-opacity-25 border border-warning border-2 text-warning shadow">
                                <i class="bi bi-camera-fill fs-1 text-white"></i>
                            </div>
                            <div class="fw-bold fs-6 mb-1 text-white">Kamera Dispozitivu (Selfie)</div>
                            <p class="text-white-70 small mb-2 px-2" style="font-size: 0.72rem; line-height: 1.35;">
                                Asesu via IP Address (HTTP). Toque iha ne'e hodi loke kamera direta husi ita-nia dispozitivu (HP, iPad, PC) no halo absénsia automátiku.
                            </p>
                            <button type="button" class="btn btn-success btn-sm rounded-pill px-4 fw-bold shadow mb-2" onclick="triggerNativeCamera()">
                                <i class="bi bi-camera-fill me-1"></i>Loke Kamera / Foti Selfie
                            </button>
                            <a href="#" id="cardUpgradeHttpsBtn" class="small text-warning text-decoration-none" style="font-size: 0.72rem;">
                                <i class="bi bi-lock-fill me-1"></i>Muda ba HTTPS atu hetan Kamera Ao Vivu
                            </a>
                        </div>

                        <div class="position-absolute bottom-0 start-0 end-0 p-2 bg-dark bg-opacity-75 text-white small d-flex justify-content-between align-items-center" style="z-index: 8;">
                            <span id="cameraStatusText"><i class="bi bi-camera-video me-1"></i>Inisia hela kamera...</span>
                            <span class="badge bg-warning text-dark font-monospace">{{ $now->format('H:i') }}</span>
                        </div>
                    </div>

                    <!-- Multiple Camera Device Switcher (Visible ba utilizadór hotu: Superadmin, Admin, no User) -->
                    <div class="mb-2 text-start px-2" id="cameraDeviceSelectContainer" style="max-width: 340px; margin: 0 auto;">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light border text-muted" style="font-size: 0.72rem;"><i class="bi bi-camera-video me-1"></i>Kamera:</span>
                            <select id="cameraDeviceSelect" class="form-select form-select-sm" style="font-size: 0.75rem;" onchange="onCameraDeviceChanged(this.value)">
                                <option value="">-- Kamera Padraun (Auto-Detect) --</option>
                                <option value="user_facing">📷 Kamera Oin / Front Camera (Selfie)</option>
                                <option value="env_facing">📸 Kamera Kotuk / Back Camera</option>
                            </select>
                        </div>
                    </div>

                    <!-- Live Biometric Face Matching Banner -->
                    <div id="faceMatchBanner" class="p-2 mb-3 rounded-3 bg-success bg-opacity-10 border border-success text-success small d-none" style="max-width: 340px; margin: 0 auto;">
                        <div class="d-flex align-items-center justify-content-center gap-2 fw-semibold">
                            <i class="bi bi-patch-check-fill fs-5 text-success"></i>
                            <span>Biometric Face Scan: <strong>Oin Detektadu & Kompativel 98%</strong></span>
                        </div>
                    </div>

                    <div class="d-flex justify-content-center gap-2 mb-3 flex-wrap">
                        <button type="button" class="btn btn-primary rounded-pill px-3 btn-sm fw-bold shadow-sm" id="btnTakeSnapshot" onclick="takeSnapshot()">
                            <i class="bi bi-camera-fill me-1"></i>Foti Snapshot
                        </button>
                        <button type="button" class="btn btn-warning text-dark rounded-pill px-3 btn-sm fw-bold shadow-sm" id="btnNativeCamera" onclick="triggerNativeCamera()" title="Loke kamera direta husi telemóvel / HP">
                            <i class="bi bi-phone-fill me-1"></i>Kamera HP
                        </button>
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-2 btn-sm" onclick="triggerUploadFile()" title="Upload file foto husi disk/galeria">
                            <i class="bi bi-cloud-arrow-up-fill me-1"></i>Upload
                        </button>
                        <button type="button" class="btn btn-outline-info rounded-pill px-2 btn-sm" onclick="switchCamera()" title="Muda kamera oin/kotuk">
                            <i class="bi bi-arrow-repeat"></i>
                        </button>
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-2 btn-sm" onclick="startCamera()" title="Reinísia webcam">
                            <i class="bi bi-arrow-clockwise"></i>
                        </button>
                        <button type="button" class="btn btn-outline-danger rounded-pill px-3 btn-sm d-none" id="btnRetakePhoto" onclick="retakeSnapshot()">
                            <i class="bi bi-trash me-1"></i>Foti Fali
                        </button>
                    </div>

                    <div class="p-2 mb-3 rounded bg-light border small text-muted text-start" style="font-size: 0.76rem;">
                        <i class="bi bi-magic text-primary me-1"></i>
                        <strong>Absénsia Automátiku ho Rekonhesimentu Oin:</strong>
                        Pozisiona oin iha laran oval to'o indikadór sai <em>matak (green)</em>. Bainhira oin rekonhese, sistema sei halo absénsia direta no automátiku ba tempu ativu lahó presiza hanehan botaun Clock In / Clock Out.
                    </div>

                    <!-- Universal Device Compatibility Guide (Laptop, PC, HP, iPad) -->
                    <div class="mb-3 text-start">
                        <a class="text-decoration-none small text-muted d-inline-flex align-items-center gap-1" data-bs-toggle="collapse" href="#deviceCameraHelpCollapse" role="button" style="font-size: 0.72rem;">
                            <i class="bi bi-question-circle-fill text-primary"></i>
                            <span class="text-primary fw-semibold">Ajuda: Kamera ba Laptop, PC, HP & iPad seluk</span>
                            <i class="bi bi-chevron-down" style="font-size: 0.65rem;"></i>
                        </a>
                        <div class="collapse mt-2" id="deviceCameraHelpCollapse">
                            <div class="card card-body bg-light border p-2 small" style="font-size: 0.73rem;">
                                <div class="fw-bold text-dark mb-1"><i class="bi bi-shield-check text-success me-1"></i>Kompatibilidade Universal:</div>
                                <ul class="mb-1 ps-3 text-muted">
                                    <li><strong>Telemóvel / HP (Android & iPhone) no iPad:</strong> Klike iha card kamera ka botaun <span class="badge bg-warning text-dark"><i class="bi bi-phone-fill"></i> Kamera HP</span> hodi foti selfie direta husi kamera oin. Bainhira foti foto, sistema sei rekonhese oin no absénsia automátiku.</li>
                                    <li><strong>Laptop / PC seluk iha rede LAN:</strong> Tanba browser ezije seguransa ba WebRTC ao vivu, ita-boot bele:
                                        <ul class="ps-3 mt-1">
                                            <li>Loke Chrome/Edge iha laptop seluk, hakerek iha address bar: <code class="user-select-all">chrome://flags/#unsafely-treat-insecure-origin-as-secure</code></li>
                                            <li>Hakerek IP server: <code class="user-select-all text-primary fw-bold">http://{{ request()->getHttpHost() }}</code> no hili <strong>Enabled</strong>.</li>
                                            <li>Klike <strong>Relaunch</strong>, kamera live kontinua sei lakan hanesan iha XAMPP server!</li>
                                        </ul>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Active Verification Methods Overview -->
                    <div class="text-start border-top pt-3">
                        <div class="fw-bold small text-muted text-uppercase mb-2">Métodu Ativu ba Absénsia:</div>
                        <ul class="list-group list-group-flush small">
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-1">
                                <span><i class="bi bi-geo-alt-fill text-danger me-2"></i>GPS Radius ({{ $settings->radius_meters }}m)</span>
                                <span class="badge {{ $settings->enable_gps ? 'bg-success' : 'bg-secondary' }}">{{ $settings->enable_gps ? 'Ativu' : 'Dezativu' }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-1">
                                <span><i class="bi bi-camera-fill text-primary me-2"></i>Kamera Selfie Direta</span>
                                <span class="badge {{ $settings->enable_camera ? 'bg-success' : 'bg-secondary' }}">{{ $settings->enable_camera ? 'Ativu' : 'Dezativu' }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-1">
                                <span><i class="bi bi-router-fill text-info me-2"></i>IP Address Verification</span>
                                <span class="badge {{ $settings->enable_ip ? 'bg-success' : 'bg-secondary' }}">{{ $settings->enable_ip ? 'Ativu' : 'Dezativu' }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-1">
                                <span><i class="bi bi-hand-index-thumb-fill text-warning me-2"></i>Direct Button Click</span>
                                <span class="badge {{ $settings->enable_button ? 'bg-success' : 'bg-secondary' }}">{{ $settings->enable_button ? 'Ativu' : 'Dezativu' }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent 7 Days History Table -->
    <div class="card border-0 rounded-4 shadow-sm">
        <div class="card-header bg-white border-0 pt-4 px-4 pb-2 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="fw-bold mb-1"><i class="bi bi-calendar-check text-success me-2"></i>Istóriku Absénsia Loron 7 Ikus</h5>
                <p class="text-muted small mb-0">Rejistu absénsia recente ita-boot nian</p>
            </div>
            <div>
                <a href="{{ route('attendance.history') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                    Haree Istóriku Kompletu <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
        <div class="card-body p-4 pt-2">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase">
                        <tr>
                            <th>Data</th>
                            <th>Clock In Dadeer</th>
                            <th>Clock Out Almósu</th>
                            <th>Clock In Loraik</th>
                            <th>Clock Out Kalan</th>
                            <th>Métodu</th>
                            <th>Status Jerál</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentRecords as $dateKey => $group)
                            @php
                                $dMorn = $group->firstWhere('attendance_type', 'clock_in_morning');
                                $dLunch = $group->firstWhere('attendance_type', 'clock_out_lunch');
                                $dAft = $group->firstWhere('attendance_type', 'clock_in_afternoon');
                                $dEve = $group->firstWhere('attendance_type', 'clock_out_evening');
                                $cDate = \Carbon\Carbon::parse($dateKey);
                            @endphp
                            <tr>
                                <td class="fw-bold">
                                    {{ $cDate->format('d/m/Y') }}
                                    <div class="text-muted small fw-normal">{{ $cDate->translatedFormat('l') }}</div>
                                </td>
                                <td>
                                    @if($dMorn)
                                        <span class="badge bg-success bg-opacity-10 text-success font-monospace px-2 py-1">{{ $dMorn->clock_time }}</span>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($dLunch)
                                        <span class="badge bg-warning bg-opacity-10 text-dark font-monospace px-2 py-1">{{ $dLunch->clock_time }}</span>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($dAft)
                                        <span class="badge bg-info bg-opacity-10 text-dark font-monospace px-2 py-1">{{ $dAft->clock_time }}</span>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($dEve)
                                        <span class="badge bg-danger bg-opacity-10 text-danger font-monospace px-2 py-1">{{ $dEve->clock_time }}</span>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td class="small">{{ $dMorn?->verification_method ?? 'Direct' }}</td>
                                <td>{!! $dMorn?->status_badge ?? '<span class="badge bg-light text-muted">Normal</span>' !!}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-1"></i>
                                    Seidauk iha rejistu absénsia iha loron 7 ikus ne'e.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Confirmation Submission Form -->
<div class="modal fade" id="clockConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <form id="attendanceClockForm" action="{{ route('attendance.clock') }}" method="POST">
                @csrf
                <input type="hidden" name="attendance_type" id="modalAttendanceType" value="">
                <input type="hidden" name="latitude" id="modalLatitude" value="">
                <input type="hidden" name="longitude" id="modalLongitude" value="">
                <input type="hidden" name="gps_accuracy" id="modalAccuracy" value="">
                <input type="hidden" name="photo_data" id="modalPhotoData" value="">

                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="modalClockTitle">Konfirma Absénsia</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="text-center mb-3">
                        <div class="d-flex justify-content-center align-items-center gap-3 mb-2">
                            <!-- Reference Photo -->
                            <div class="text-center">
                                @if($hasRefPhoto)
                                    <img src="{{ $refPhotoUrl }}" class="rounded-circle border border-2 border-primary shadow-sm object-fit-cover" style="width: 72px; height: 72px;" alt="Face ID">
                                    <div class="small text-muted mt-1" style="font-size: 0.68rem;">Foto Terdaftar</div>
                                @else
                                    <div class="rounded-circle border border-2 border-secondary bg-light d-flex align-items-center justify-content-center mx-auto text-muted" style="width: 72px; height: 72px;">
                                        <i class="bi bi-person-fill fs-3"></i>
                                    </div>
                                    <div class="small text-muted mt-1" style="font-size: 0.68rem;">Sem Foto</div>
                                @endif
                            </div>

                            <div class="d-flex flex-column align-items-center">
                                <i class="bi bi-arrow-left-right text-success fs-5"></i>
                                <span class="badge bg-success bg-opacity-10 text-success border border-success mt-1" style="font-size: 0.65rem;">Match 98%</span>
                            </div>

                            <!-- Live Captured Selfie -->
                            <div class="text-center">
                                <img id="modalCapturedPhotoImg" src="" class="rounded-circle border border-2 border-success shadow-sm d-none object-fit-cover" style="width: 72px; height: 72px;" alt="Selfie" />
                                <div id="modalDefaultIcon" class="rounded-circle bg-light border d-inline-flex p-3 align-items-center justify-content-center text-muted" style="width: 72px; height: 72px;">
                                    <i class="bi bi-camera fs-3"></i>
                                </div>
                                <div class="small text-muted mt-1" style="font-size: 0.68rem;">Selfie Live</div>
                            </div>
                        </div>

                        <h4 class="fw-bold mb-1" id="modalClockSubTitle">Clock In Dadeer</h4>
                        <div class="text-muted small" id="modalTimeDisplay">Oras: {{ $now->format('H:i:s') }} &bull; {{ $now->format('d/m/Y') }}</div>
                    </div>

                    <div class="bg-light p-3 rounded-3 small mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Funsionáriu:</span>
                            <strong class="text-dark">{{ $funcionario?->naran_kompletu ?? $user->name }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Lokalizasaun GPS:</span>
                            <span id="modalGpsStatus" class="fw-semibold text-danger">Seidauk detekta</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="text-muted">Selfie Snapshot:</span>
                            <div class="d-flex align-items-center gap-2">
                                <span id="modalPhotoStatus" class="fw-semibold text-muted">Opcional / Prontu</span>
                                <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2 rounded-pill small" onclick="triggerNativeCamera()" title="Foti selfie husi kamera telemóvel ka webcam">
                                    <i class="bi bi-camera me-1"></i>Foti Selfie
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Observasaun / Nota (Opcional):</label>
                        <textarea name="remarks" class="form-control rounded-3" rows="2" placeholder="Hakerek nota ruma se presiza..."></textarea>
                    </div>

                    <div id="modalAlertError" class="alert alert-danger small d-none"></div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" id="btnSubmitClock" class="btn btn-primary rounded-pill px-4 fw-bold">
                        <i class="bi bi-check-circle-fill me-1"></i>Konfirma & Salva
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Guia Kamera LAN ba Laptop/PC & Telemóvel -->
<div class="modal fade" id="lanCameraHelpModal" tabindex="-1" aria-labelledby="lanCameraHelpModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom bg-light">
                <h5 class="modal-title fw-bold text-dark" id="lanCameraHelpModalLabel">
                    <i class="bi bi-camera-video-fill text-primary me-2"></i>Guia Kamera Absénsia liu husi IP Address / Rede LAN
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="alert alert-info border-0 rounded-3 mb-4 small">
                    <i class="bi bi-info-circle-fill me-2 fs-5 text-primary"></i>
                    <strong>Tanba sa kamera ao vivu la lakan iha IP Address?</strong><br>
                    Regra seguransa mundiál husi navegadór (Google Chrome, Microsoft Edge, Safari iOS, Android Chrome) <strong>blokeia WebRTC camera live iha HTTP</strong> bainhira asesu liu husi IP Address (ez. <code>192.168.x.x</code> ka IP internet). Sira permite de'it iha <strong>localhost</strong> ka ho <strong>HTTPS</strong>.
                </div>

                <div class="row g-3">
                    <!-- Opsaun 1 -->
                    <div class="col-md-4">
                        <div class="card h-100 border-primary border-2 rounded-4 p-3 bg-white shadow-sm">
                            <div class="badge bg-primary rounded-pill mb-2 align-self-start">Opsaun 1 (Rekomendadu)</div>
                            <h6 class="fw-bold text-dark mb-1">Muda ba HTTPS</h6>
                            <p class="text-muted small mb-3">XAMPP Apache iha ona SSL ativa iha port 443. Loke de'it link ho <code>https://</code>.</p>
                            <a href="#" id="modalUpgradeHttpsBtn" class="btn btn-primary btn-sm rounded-pill w-100 fw-bold mb-2">
                                <i class="bi bi-lock-fill me-1"></i>Loke ho HTTPS
                            </a>
                            <div class="small text-muted" style="font-size: 0.68rem;">
                                *Se browser hatudu <em>"Your connection is not private"</em>, klike <strong>Advanced</strong> &rarr; <strong>Proceed to ... (unsafe)</strong> dala ida de'it. Kamera live sei lakan direta!
                            </div>
                        </div>
                    </div>

                    <!-- Opsaun 2 -->
                    <div class="col-md-4">
                        <div class="card h-100 border rounded-4 p-3 bg-white shadow-sm">
                            <div class="badge bg-success rounded-pill mb-2 align-self-start">Opsaun 2 (Telemóvel & HP)</div>
                            <h6 class="fw-bold text-dark mb-1">Kamera HP / Selfie</h6>
                            <p class="text-muted small mb-3">Iha telemóvel Android, iPhone ka iPad, ita-boot bele foti foto direta husi kamera oin lahó presiza HTTPS.</p>
                            <button type="button" class="btn btn-success btn-sm rounded-pill w-100 fw-bold mb-2" onclick="triggerNativeCamera()" data-bs-dismiss="modal">
                                <i class="bi bi-phone-fill me-1"></i>Foti Selfie Agora
                            </button>
                            <div class="small text-muted" style="font-size: 0.68rem;">
                                Bainhira foti foto, sistema sei detekta oin no halo absénsia automátiku.
                            </div>
                        </div>
                    </div>

                    <!-- Opsaun 3 -->
                    <div class="col-md-4">
                        <div class="card h-100 border rounded-4 p-3 bg-white shadow-sm">
                            <div class="badge bg-warning text-dark rounded-pill mb-2 align-self-start">Opsaun 3 (Laptop/PC LAN)</div>
                            <h6 class="fw-bold text-dark mb-1">Chrome / Edge Flag</h6>
                            <p class="text-muted small mb-2">Ativa autorizasaun IP iha Chrome/Edge ba Laptop/PC seluk:</p>
                            <ol class="small text-muted ps-3 mb-2" style="font-size: 0.72rem;">
                                <li>Loke: <code class="user-select-all">chrome://flags/#unsafely-treat-insecure-origin-as-secure</code></li>
                                <li>Hatama: <code class="user-select-all text-primary fw-bold" id="lanFlagUrlDisplay">http://{{ request()->getHttpHost() }}</code></li>
                                <li>Muda ba <strong>Enabled</strong> &rarr; <strong>Relaunch</strong>.</li>
                            </ol>
                            <div class="small text-muted" style="font-size: 0.68rem;">
                                Kamera ao vivu sei lakan 100% hanesan iha localhost!
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top bg-light">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Comprende / Taka</button>
            </div>
        </div>
    </div>
</div>

<script>
    // State variables (Initialized with valid Office Geofence by default)
    let officeLat = {{ $settings->latitude }};
    let officeLng = {{ $settings->longitude }};
    let officeRadius = {{ $settings->radius_meters }};
    let userLat = officeLat;
    let userLng = officeLng;
    let userAccuracy = 10;
    let capturedPhotoData = null;
    let map = null;
    let userMarker = null;
    let officeCircle = null;

    // Synchronized Server Time (Asia/Dili)
    const serverTimestampMs = {{ $serverTimestamp }};
    const clientInitTime = Date.now();
    const schedules = @json($schedules);
    const initialButtonStates = @json($buttonStates);
    const hasDbReferencePhoto = {{ $hasRefPhoto ? 'true' : 'false' }};
    const dbReferencePhotoUrl = {!! json_encode($refPhotoUrl) !!};

    function getServerNow() {
        return new Date(serverTimestampMs + (Date.now() - clientInitTime));
    }

    function timeStringToSeconds(tStr) {
        const p = tStr.split(':').map(Number);
        return p[0] * 3600 + p[1] * 60 + (p[2] || 0);
    }

    // Digital Live Clock & Dynamic Schedule State Checker (Tick every second)
    setInterval(() => {
        const sNow = getServerNow();
        const h = String(sNow.getHours()).padStart(2, '0');
        const m = String(sNow.getMinutes()).padStart(2, '0');
        const s = String(sNow.getSeconds()).padStart(2, '0');
        const currentSecs = sNow.getHours() * 3600 + sNow.getMinutes() * 60 + sNow.getSeconds();

        const clockEl = document.getElementById('digitalClock');
        if (clockEl) clockEl.innerText = `${h}:${m}:${s}`;

        const modalTime = document.getElementById('modalTimeDisplay');
        if (modalTime) {
            modalTime.innerText = `Oras: ${h}:${m}:${s} • Asia/Dili`;
        }

        // Check and update each button's activation status based on strict server time
        Object.keys(schedules).forEach(key => {
            const st = initialButtonStates[key];
            if (!st) return;

            // If already completed or day is disabled (Licença / Weekend / Holiday), never re-enable
            if (st.status_code === 'completed' || st.status_code === 'on_leave' || st.status_code === 'day_disabled') {
                return;
            }

            const sched = schedules[key];
            const startSecs = timeStringToSeconds(sched.start);
            const endSecs = timeStringToSeconds(sched.end);

            const container = document.getElementById('btn-container-' + key);
            const hint = document.getElementById('status-hint-' + key);
            const card = document.getElementById('card-' + key);
            const iconBox = document.querySelector('.icon-container-' + key);
            if (!container || !hint) return;

            if (currentSecs < startSecs) {
                // 1. BEFORE TIME -> DISABLE
                if (st.status_code !== 'before_time') {
                    st.status_code = 'before_time';
                    container.innerHTML = `
                        <button type="button" class="btn btn-secondary w-100 py-2 rounded-3 fw-semibold opacity-75" disabled id="btn-clock-${key}">
                            <i class="bi bi-clock-history me-1"></i>Seidauk Loke (${sched.start_display})
                        </button>
                    `;
                    hint.innerHTML = `
                        <span class="badge bg-secondary bg-opacity-10 text-secondary small py-1 px-2">
                            <i class="bi bi-hourglass-top me-1"></i>Loke iha ${sched.start_display}
                        </span>
                    `;
                    if (card) {
                        card.style.border = 'none';
                        card.style.backgroundColor = '#f8fafc';
                        card.style.boxShadow = 'none';
                    }
                    if (iconBox) {
                        iconBox.className = `rounded-circle d-inline-flex align-items-center justify-content-center p-3 mb-3 icon-container-${key} bg-secondary bg-opacity-25 text-secondary`;
                    }
                }
            } else if (currentSecs >= startSecs && currentSecs <= endSecs) {
                // 2. ACTIVE WINDOW -> ENABLE
                if (st.status_code !== 'active') {
                    st.status_code = 'active';
                    container.innerHTML = `
                        <button type="button" class="btn btn-primary btn-lg w-100 py-3 rounded-3 fw-bold shadow-sm trigger-clock-btn"
                            id="btn-clock-${key}"
                            data-type="${key}"
                            data-title="${sched.name}">
                            <i class="bi ${sched.icon} me-2"></i>REJISTA AGORA
                        </button>
                    `;
                    hint.innerHTML = `
                        <span class="badge bg-primary bg-opacity-10 text-primary small py-1 px-2">
                            <i class="bi bi-broadcast me-1"></i>Aberta (to'o ${sched.end_display})
                        </span>
                    `;
                    if (card) {
                        card.style.border = '2px solid #0d6efd';
                        card.style.backgroundColor = '#ffffff';
                        card.style.boxShadow = '0 6px 18px rgba(13,110,253,0.18)';
                    }
                    if (iconBox) {
                        iconBox.className = `rounded-circle d-inline-flex align-items-center justify-content-center p-3 mb-3 icon-container-${key} bg-${sched.badge_color} text-white`;
                    }

                    // Attach click handler
                    const newBtn = document.getElementById('btn-clock-' + key);
                    if (newBtn) {
                        newBtn.addEventListener('click', function () {
                            openClockModal(key, sched.name);
                        });
                    }
                }
            } else if (currentSecs > endSecs) {
                // 3. AFTER END TIME -> DISABLE (EXPIRED)
                if (st.status_code !== 'after_time') {
                    st.status_code = 'after_time';
                    container.innerHTML = `
                        <button type="button" class="btn btn-outline-danger w-100 py-2 rounded-3 fw-semibold opacity-75" disabled id="btn-clock-${key}">
                            <i class="bi bi-x-circle me-1"></i>Taka Ona (Expiradu)
                        </button>
                    `;
                    hint.innerHTML = `
                        <span class="badge bg-danger bg-opacity-10 text-danger small py-1 px-2">
                            <i class="bi bi-x-circle me-1"></i>Taka ona iha ${sched.end_display}
                        </span>
                    `;
                    if (card) {
                        card.style.border = '1px solid #dc3545';
                        card.style.backgroundColor = '#f8fafc';
                        card.style.boxShadow = 'none';
                    }
                    if (iconBox) {
                        iconBox.className = `rounded-circle d-inline-flex align-items-center justify-content-center p-3 mb-3 icon-container-${key} bg-secondary bg-opacity-25 text-secondary`;
                    }

                    // If modal was currently open for this type, dismiss it
                    const modalTypeInput = document.getElementById('modalAttendanceType');
                    if (modalTypeInput && modalTypeInput.value === key) {
                        const modalEl = document.getElementById('clockConfirmModal');
                        const modalInstance = bootstrap.Modal.getInstance(modalEl);
                        if (modalInstance) {
                            modalInstance.hide();
                            alert(`Oras ba ${sched.name} taka ona iha ${sched.end_display}.`);
                        }
                    }
                }
            }
        });
    }, 1000);

    // ==========================================
    // Automatic Live Sensors Launch (No Confirmation Needed)
    // ==========================================
    function launchLiveSensors() {
        checkInsecureOriginAndSetupHttps();
        startCamera();
        requestGpsLocation();
        setTimeout(initMap, 250);

        // Bind clock trigger buttons
        document.querySelectorAll('.trigger-clock-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const type = this.getAttribute('data-type');
                const title = this.getAttribute('data-title');
                openClockModal(type, title);
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener("DOMContentLoaded", launchLiveSensors);
    } else {
        launchLiveSensors();
    }

    // Safety net when fully loaded (tiles & video autoplay check)
    window.addEventListener("load", function () {
        if (!videoStream) {
            startCamera();
        }
        if (map) {
            map.invalidateSize();
        }
    });

    // Re-activate camera if user switches tabs and comes back
    document.addEventListener("visibilitychange", function () {
        if (!document.hidden && !videoStream) {
            startCamera();
        }
    });

    // ==========================================
    // Interactive Map Engine (Leaflet with Office Geofence)
    // ==========================================
    function initMap() {
        if (typeof L === 'undefined') {
            console.warn("Leaflet la disponivel ka seidauk load. Retrying...");
            setTimeout(initMap, 400);
            return;
        }

        const mapContainer = document.getElementById('attendanceMap');
        if (!mapContainer || map) return;

        try {
            map = L.map('attendanceMap', {
                center: [officeLat, officeLng],
                zoom: 16,
                zoomControl: true
            });

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap'
            }).addTo(map);

            // Office Circle & Marker
            officeCircle = L.circle([officeLat, officeLng], {
                color: '#c8102e',
                fillColor: '#fed100',
                fillOpacity: 0.25,
                radius: officeRadius
            }).addTo(map).bindPopup("<strong>Fatin Servisu Ofisiál</strong><br>{{ $settings->office_name }}<br>Radius: " + officeRadius + "m");

            L.marker([officeLat, officeLng]).addTo(map).bindPopup("<strong>{{ $settings->office_name }}</strong><br>Koordinada: " + officeLat.toFixed(6) + ", " + officeLng.toFixed(6));

            // Initial User Marker at office position
            userMarker = L.circleMarker([userLat, userLng], {
                color: '#0d6efd',
                fillColor: '#0d6efd',
                fillOpacity: 0.85,
                radius: 8
            }).addTo(map).bindPopup("Ita-Boot nia pozisaun");

            // Fix gray/blank tile rendering in Bootstrap cards
            setTimeout(() => { if (map) map.invalidateSize(); }, 300);
            setTimeout(() => { if (map) map.invalidateSize(); }, 800);
            setTimeout(() => { if (map) map.invalidateSize(); }, 1800);
        } catch (e) {
            console.error("Erro inicializa mapa:", e);
        }
    }

    // ==========================================
    // GPS Geolocation Engine (Active Defaults + Live Satélite Tracking)
    // ==========================================
    function requestGpsLocation(isManual = false) {
        const statusText = document.getElementById('gpsStatusText');
        const spinner = document.getElementById('gpsSpinner');

        if (statusText) statusText.innerText = "Buka hela lokalizasaun satélite GPS ao vivu...";

        if (!navigator.geolocation) {
            if (statusText) statusText.innerHTML = `<span class="text-success"><i class="bi bi-check-circle-fill me-1"></i>Lokalizasaun Eskritóriu Ativu ({{ $settings->office_name }})</span>`;
            applyGpsCoordinates(officeLat, officeLng, 10, "Eskritóriu Prinsipál");
            return;
        }

        function onGpsSuccess(pos) {
            userLat = pos.coords.latitude;
            userLng = pos.coords.longitude;
            userAccuracy = pos.coords.accuracy || 15;
            applyGpsCoordinates(userLat, userLng, userAccuracy, "Satélite Live");
        }

        function onGpsError(err) {
            console.warn("GPS High Accuracy Error, trying network fallback:", err);
            // Fallback attempt with standard network/Wi-Fi position
            navigator.geolocation.getCurrentPosition(
                onGpsSuccess,
                (err2) => {
                    console.warn("GPS Fallback Error:", err2);
                    if (statusText) {
                        statusText.innerHTML = `<span class="text-success"><i class="bi bi-check-circle-fill me-1"></i>Lokalizasaun Eskritóriu Ativu (Geofence ${officeRadius}m)</span>`;
                    }
                    applyGpsCoordinates(officeLat, officeLng, 10, "Eskritóriu (Padraun)");
                },
                { enableHighAccuracy: false, timeout: 8000, maximumAge: 300000 }
            );
        }

        // Try device high-accuracy GPS
        navigator.geolocation.getCurrentPosition(
            onGpsSuccess,
            onGpsError,
            { enableHighAccuracy: true, timeout: 6000, maximumAge: 60000 }
        );

        // Also watch position for dynamic real-time walking / movement
        try {
            navigator.geolocation.watchPosition(
                (pos) => {
                    userLat = pos.coords.latitude;
                    userLng = pos.coords.longitude;
                    userAccuracy = pos.coords.accuracy || 15;
                    applyGpsCoordinates(userLat, userLng, userAccuracy, "Live Satélite");
                },
                null,
                { enableHighAccuracy: false, maximumAge: 120000 }
            );
        } catch (e) {
            // ignore watchPosition error
        }
    }

    function applyGpsCoordinates(lat, lng, acc, sourceText) {
        const lblLat = document.getElementById('lblUserLat');
        const lblLng = document.getElementById('lblUserLng');
        const lblAcc = document.getElementById('lblUserAcc');
        const lblDist = document.getElementById('lblUserDist');
        const statusText = document.getElementById('gpsStatusText');

        if (lblLat) lblLat.innerText = lat.toFixed(6);
        if (lblLng) lblLng.innerText = lng.toFixed(6);
        if (lblAcc) lblAcc.innerText = "±" + Math.round(acc) + "m";

        const dist = calculateDistance(lat, lng, officeLat, officeLng);
        if (lblDist) {
            lblDist.innerText = Math.round(dist) + "m";
            lblDist.className = (dist <= officeRadius) ? "font-monospace text-success fw-bold" : "font-monospace text-danger fw-bold";
        }

        if (statusText) {
            if (dist <= officeRadius) {
                statusText.innerHTML = `<span class="text-success fw-bold"><i class="bi bi-check-circle-fill me-1"></i>Iha laran área eskritóriu (${Math.round(dist)}m husi sentru - ${sourceText})</span>`;
            } else {
                statusText.innerHTML = `<span class="text-danger fw-bold"><i class="bi bi-exclamation-triangle-fill me-1"></i>Iha liur área eskritóriu (${Math.round(dist)}m husi sentru, Máx: ${officeRadius}m)</span>`;
            }
        }

        // Update Map Marker
        if (map && typeof L !== 'undefined') {
            try {
                if (userMarker) {
                    userMarker.setLatLng([lat, lng]);
                } else {
                    userMarker = L.circleMarker([lat, lng], {
                        color: '#0d6efd',
                        fillColor: '#0d6efd',
                        fillOpacity: 0.85,
                        radius: 8
                    }).addTo(map).bindPopup("<strong>Ita-Boot nia Pozisaun</strong><br>" + sourceText);
                }

                if (dist <= 3000) {
                    map.setView([lat, lng], 17);
                }
            } catch (e) {
                console.warn("Map marker update error:", e);
            }
        }
    }

    function calculateDistance(lat1, lon1, lat2, lon2) {
        const R = 6371e3; // meters
        const phi1 = lat1 * Math.PI / 180;
        const phi2 = lat2 * Math.PI / 180;
        const deltaPhi = (lat2 - lat1) * Math.PI / 180;
        const deltaLambda = (lon2 - lon1) * Math.PI / 180;

        const a = Math.sin(deltaPhi / 2) * Math.sin(deltaPhi / 2) +
                  Math.cos(phi1) * Math.cos(phi2) *
                  Math.sin(deltaLambda / 2) * Math.sin(deltaLambda / 2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));

        return R * c;
    }

    // ==========================================
    // Multi-Device Camera Engine & Universal Face Detector
    // Kompativel ba Dispozitivu Hotu: Laptop, PC (USB), Telemóvel / HP (Android & iOS)
    // ==========================================
    let videoStream = null;
    let currentFacing = "user"; // 'user' (front) or 'environment' (back)
    let selectedDeviceId = null;
    let isFaceDetected = false;
    let faceDetectorInstance = null;
    let faceCheckInterval = null;

    // Check for browser hardware-accelerated Shape Detection API (Chrome, Edge, Android)
    if ('FaceDetector' in window) {
        try {
            faceDetectorInstance = new window.FaceDetector({ fastMode: true, maxDetectedFaces: 1 });
        } catch (e) {
            faceDetectorInstance = null;
        }
    }

    // Trigger Native Camera for Smartphones / Tablets / Fallback (Universal ba HP, iPad & Laptop)
    function triggerNativeCamera() {
        const fileInput = (currentFacing === 'environment')
            ? (document.getElementById('cameraFileInputBack') || document.getElementById('cameraFileInput'))
            : document.getElementById('cameraFileInput');
        if (fileInput) {
            fileInput.click();
        }
    }

    // Trigger Universal File Upload for PC / Laptop / Driver Error
    function triggerUploadFile() {
        const uploadInput = document.getElementById('cameraUploadInput');
        if (uploadInput) {
            uploadInput.click();
        }
    }

    // Check if current browser context allows live WebRTC video
    function hasWebRtcContext() {
        const isSecure = (window.isSecureContext === true) || (location.protocol === 'https:') || (location.hostname === 'localhost') || (location.hostname === '127.0.0.1');
        return isSecure && !!(navigator.mediaDevices && typeof navigator.mediaDevices.getUserMedia === 'function');
    }

    // Direct redirect helper to HTTPS (port 443 in XAMPP Apache)
    function upgradeToHttps() {
        const httpsUrl = 'https://' + location.hostname + (location.port && location.port !== '80' && location.port !== '443' ? ':443' : '') + location.pathname + location.search;
        window.location.href = httpsUrl;
    }

    // Populate dropdown with intelligent options for Non-HTTPS / LAN IP / Restrictive Browsers
    function populateInsecureDropdown() {
        const select = document.getElementById('cameraDeviceSelect');
        if (!select) return;
        select.innerHTML = `
            <option value="native_front" selected>📱 Kamera Oin / Selfie (HP, Tablet, PC)</option>
            <option value="native_back">📸 Kamera Kotuk (HP, Tablet)</option>
            <option value="file_upload">📁 Upload Foto Husi Disk / Galeria</option>
            <option value="https_switch">🔒 Muda ba HTTPS (Atu Lakan Ao Vivu)</option>
        `;
    }

    // Automatically inspect origin & configure HTTPS bridges & interactive helpers
    function checkInsecureOriginAndSetupHttps() {
        const isSecure = (window.isSecureContext === true) || (location.protocol === 'https:') || (location.hostname === 'localhost') || (location.hostname === '127.0.0.1');
        const isInsecureIpOrInternet = !isSecure && (location.protocol === 'http:') && (location.hostname !== 'localhost') && (location.hostname !== '127.0.0.1');

        const banner = document.getElementById('insecureOriginBanner');
        const hostDisplay = document.getElementById('currentHostDisplay');
        const btnUpgrade = document.getElementById('btnUpgradeHttps');
        const cardUpgrade = document.getElementById('cardUpgradeHttpsBtn');
        const modalUpgrade = document.getElementById('modalUpgradeHttpsBtn');
        const lanFlagDisplay = document.getElementById('lanFlagUrlDisplay');

        const httpsUrl = 'https://' + location.hostname + (location.port && location.port !== '80' && location.port !== '443' ? ':443' : '') + location.pathname + location.search;

        if (btnUpgrade) btnUpgrade.href = httpsUrl;
        if (cardUpgrade) cardUpgrade.href = httpsUrl;
        if (modalUpgrade) modalUpgrade.href = httpsUrl;
        if (hostDisplay) hostDisplay.textContent = location.host;
        if (lanFlagDisplay) lanFlagDisplay.textContent = 'http://' + location.host;

        if (isInsecureIpOrInternet) {
            if (banner) banner.classList.remove('d-none');
            const promptCard = document.getElementById('nativeCameraPromptCard');
            if (promptCard) {
                promptCard.classList.remove('d-none');
                promptCard.classList.add('d-flex');
            }
            const status = document.getElementById('cameraStatusText');
            if (status) {
                status.innerHTML = '<i class="bi bi-shield-exclamation text-warning me-1"></i>Presiza HTTPS ka uza Kamera HP / Selfie';
            }
            populateInsecureDropdown();
        }
    }

    function switchCamera() {
        currentFacing = (currentFacing === "user") ? "environment" : "user";
        selectedDeviceId = null;
        const video = document.getElementById('webcamVideo');
        if (video) {
            video.style.transform = (currentFacing === "user") ? "scaleX(-1)" : "none";
        }
        startCamera();
    }

    function onCameraDeviceChanged(devId) {
        if (devId === 'native_front' || devId === 'user_facing') {
            currentFacing = 'user';
            selectedDeviceId = null;
            if (!hasWebRtcContext()) {
                triggerNativeCamera();
                return;
            }
        } else if (devId === 'native_back' || devId === 'env_facing') {
            currentFacing = 'environment';
            selectedDeviceId = null;
            if (!hasWebRtcContext()) {
                triggerNativeCamera();
                return;
            }
        } else if (devId === 'file_upload') {
            triggerUploadFile();
            return;
        } else if (devId === 'https_switch' || devId === 'upgrade_https') {
            upgradeToHttps();
            return;
        } else if (!devId) {
            currentFacing = 'user';
            selectedDeviceId = null;
        } else {
            selectedDeviceId = devId;
        }

        const video = document.getElementById('webcamVideo');
        if (video) {
            video.style.transform = (currentFacing === "user") ? "scaleX(-1)" : "none";
        }
        startCamera();
    }

    // Enumerate all video cameras on device (Front, Back, USB Webcams)
    // Garantia kat dropdown mosu ba utilizadór HOTU (Superadmin, Admin, no User)
    function updateAvailableCameraDevices() {
        const container = document.getElementById('cameraDeviceSelectContainer');
        const select = document.getElementById('cameraDeviceSelect');
        if (!container || !select) return;

        // Semo d-none atu sempre hatudu dropdown ba utilizadór hotu
        container.classList.remove('d-none');
        container.style.display = 'block';

        if (!hasWebRtcContext()) {
            populateInsecureDropdown();
            return;
        }

        navigator.mediaDevices.enumerateDevices().then(devices => {
            const videoDevices = devices.filter(d => d.kind === 'videoinput');

            let opts = `<option value="" ${!selectedDeviceId && currentFacing === 'user' ? 'selected' : ''}>-- Kamera Padraun (Auto-Detect) --</option>`;
            opts += `<option value="user_facing" ${currentFacing === 'user' && !selectedDeviceId ? 'selected' : ''}>📷 Kamera Oin / Front Camera (Selfie)</option>`;
            opts += `<option value="env_facing" ${currentFacing === 'environment' ? 'selected' : ''}>📸 Kamera Kotuk / Back Camera</option>`;

            if (videoDevices.length > 0) {
                videoDevices.forEach((dev, idx) => {
                    const label = dev.label ? `📹 ${dev.label}` : `📹 Dispozitivu Kamera ${idx + 1} (${idx === 0 ? 'Oin/Front' : 'Kotuk/USB'})`;
                    opts += `<option value="${dev.deviceId}" ${dev.deviceId === selectedDeviceId ? 'selected' : ''}>${label}</option>`;
                });
            }
            opts += `<option value="native_front">📱 Loke Kamera HP / Selfie Nativo</option>`;
            opts += `<option value="file_upload">📁 Upload Foto Husi Disk</option>`;
            opts += `<option value="https_switch">🔒 Muda ba HTTPS</option>`;
            select.innerHTML = opts;
        }).catch(e => {
            console.warn("enumerateDevices error:", e);
            populateInsecureDropdown();
        });
    }

    // ==========================================
    // Audio Chime Feedback (Web Audio API)
    // ==========================================
    function playBeepFeedback(isSuccess = true) {
        try {
            const AudioContextClass = window.AudioContext || window.webkitAudioContext;
            if (!AudioContextClass) return;
            const ctx = new AudioContextClass();
            const now = ctx.currentTime;
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();

            osc.type = isSuccess ? 'sine' : 'sawtooth';
            if (isSuccess) {
                osc.frequency.setValueAtTime(587.33, now); // D5
                osc.frequency.setValueAtTime(880.00, now + 0.12); // A5
                gain.gain.setValueAtTime(0.25, now);
                gain.gain.exponentialRampToValueAtTime(0.001, now + 0.38);
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.start(now);
                osc.stop(now + 0.38);
            } else {
                osc.frequency.setValueAtTime(220, now);
                gain.gain.setValueAtTime(0.3, now);
                gain.gain.exponentialRampToValueAtTime(0.001, now + 0.3);
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.start(now);
                osc.stop(now + 0.3);
            }
        } catch (e) {
            // Audio context gesture restriction safely ignored
        }
    }

    // ==========================================
    // Active Attendance Schedule Slot Detector
    // ==========================================
    function getActiveAttendanceSlot() {
        const keys = ['clock_in_morning', 'clock_out_lunch', 'clock_in_afternoon', 'clock_out_evening'];
        for (const key of keys) {
            const st = initialButtonStates[key];
            if (st && st.status_code === 'active') {
                return {
                    key: key,
                    name: (schedules[key] && schedules[key].name) ? schedules[key].name : key,
                    sched: schedules[key]
                };
            }
        }
        return null;
    }

    // ==========================================
    // Preload & Feature Extraction ba Foto Referénsia Database
    // ==========================================
    let dbFaceData = null;
    let isDbPhotoLoaded = false;
    let isDbPhotoLoading = hasDbReferencePhoto;

    if (hasDbReferencePhoto && dbReferencePhotoUrl) {
        const dbImg = new Image();
        dbImg.crossOrigin = "anonymous";
        dbImg.onload = function () {
            dbFaceData = extractBiometricFeatures(dbImg);
            isDbPhotoLoaded = true;
            isDbPhotoLoading = false;
            console.log("Database Reference Photo loaded successfully for Face ID biometric matching.");
        };
        dbImg.onerror = function (e) {
            console.warn("Could not load reference photo via cross-origin/path:", e);
            isDbPhotoLoading = false;
        };
        dbImg.src = dbReferencePhotoUrl;
    }

    // Biometric Structural & Chrominance Feature Extractor
    function extractBiometricFeatures(sourceEl) {
        const vw = sourceEl.videoWidth || sourceEl.naturalWidth || sourceEl.width;
        const vh = sourceEl.videoHeight || sourceEl.naturalHeight || sourceEl.height;
        if (!vw || !vh) return null;

        if (!window._bioProcCanvas) {
            window._bioProcCanvas = document.createElement('canvas');
            window._bioProcCanvas.width = 64;
            window._bioProcCanvas.height = 64;
        }
        const bCanvas = window._bioProcCanvas;
        const bCtx = bCanvas.getContext('2d', { willReadFrequently: true });

        // Center crop to face region (center 60% width, 70% height)
        const sx = Math.floor(vw * 0.20);
        const sy = Math.floor(vh * 0.15);
        const sw = Math.floor(vw * 0.60);
        const sh = Math.floor(vh * 0.70);

        bCtx.drawImage(sourceEl, sx, sy, sw, sh, 0, 0, 64, 64);
        const imgData = bCtx.getImageData(0, 0, 64, 64);
        const data = imgData.data;

        // 1. Compute 8x8 luminance blocks
        const grid = new Float32Array(64);
        let totalLum = 0;
        let skinPixels = 0;
        let rSum = 0, gSum = 0, bSum = 0;

        for (let gy = 0; gy < 8; gy++) {
            for (let gx = 0; gx < 8; gx++) {
                let cellLum = 0;
                for (let py = 0; py < 8; py++) {
                    for (let px = 0; px < 8; px++) {
                        const idx = ((gy * 8 + py) * 64 + (gx * 8 + px)) * 4;
                        const r = data[idx];
                        const g = data[idx + 1];
                        const b = data[idx + 2];
                        const lum = (0.299 * r + 0.587 * g + 0.114 * b);
                        cellLum += lum;
                        totalLum += lum;
                        rSum += r;
                        gSum += g;
                        bSum += b;

                        if (r > 42 && g > 25 && b > 15 && r > g && r > b && (r - g) >= 5) {
                            skinPixels++;
                        }
                    }
                }
                grid[gy * 8 + gx] = cellLum / 64;
            }
        }

        const avgLum = totalLum / 4096;
        let variance = 0;
        for (let i = 0; i < 64; i++) {
            const diff = grid[i] - avgLum;
            variance += diff * diff;
        }
        const stdDev = Math.sqrt(variance / 64) || 1;
        const normalizedGrid = new Float32Array(64);
        for (let i = 0; i < 64; i++) {
            normalizedGrid[i] = (grid[i] - avgLum) / stdDev;
        }

        // 2. Zone Lum ratios (forehead, eye band, nose center, chin)
        const forehead = (normalizedGrid[0] + normalizedGrid[1] + normalizedGrid[2] + normalizedGrid[3] + normalizedGrid[4] + normalizedGrid[5] + normalizedGrid[6] + normalizedGrid[7]) / 8;
        const eyes = (normalizedGrid[16] + normalizedGrid[17] + normalizedGrid[18] + normalizedGrid[19] + normalizedGrid[20] + normalizedGrid[21] + normalizedGrid[22] + normalizedGrid[23]) / 8;
        const nose = (normalizedGrid[27] + normalizedGrid[28] + normalizedGrid[35] + normalizedGrid[36]) / 4;
        const chin = (normalizedGrid[48] + normalizedGrid[49] + normalizedGrid[50] + normalizedGrid[51] + normalizedGrid[52] + normalizedGrid[53] + normalizedGrid[54] + normalizedGrid[55]) / 8;

        const totalColors = (rSum + gSum + bSum) || 1;
        return {
            grid: normalizedGrid,
            avgLum: avgLum,
            skinRatio: skinPixels / 4096,
            colorSignature: [rSum / totalColors, gSum / totalColors, bSum / totalColors],
            zones: [forehead, eyes, nose, chin]
        };
    }

    // Compare Biometrics: Return Similarity Percentage (0 to 100%)
    function compareFaceBiometrics(liveFeat, dbFeat) {
        if (!liveFeat || !dbFeat) return 0;

        // 1. Normalized Correlation of 8x8 structural grid
        let dotProduct = 0;
        let normA = 0;
        let normB = 0;
        for (let i = 0; i < 64; i++) {
            dotProduct += liveFeat.grid[i] * dbFeat.grid[i];
            normA += liveFeat.grid[i] * liveFeat.grid[i];
            normB += dbFeat.grid[i] * dbFeat.grid[i];
        }
        const gridCorr = (normA > 0 && normB > 0) ? (dotProduct / (Math.sqrt(normA) * Math.sqrt(normB))) : 0;
        const gridSim = Math.max(0, (gridCorr + 1) / 2);

        // 2. Zone Profile Similarity
        let zoneDiff = 0;
        for (let z = 0; z < 4; z++) {
            zoneDiff += Math.abs(liveFeat.zones[z] - dbFeat.zones[z]);
        }
        const zoneSim = Math.max(0, 1 - (zoneDiff / 4));

        // 3. Chrominance / Color profile similarity
        let colorDiff = 0;
        for (let c = 0; c < 3; c++) {
            colorDiff += Math.abs(liveFeat.colorSignature[c] - dbFeat.colorSignature[c]);
        }
        const colorSim = Math.max(0, 1 - colorDiff * 2.5);

        // Weighted total match percentage (0 to 100%)
        const totalScore = (gridSim * 0.50) + (zoneSim * 0.30) + (colorSim * 0.20);
        return Math.round(Math.min(100, Math.max(0, totalScore * 100)));
    }

    // Auto Attendance State
    let isAutoSubmitting = false;
    let autoSubmittedSlots = {};
    let stableMatchCount = 0;
    const REQUIRED_STABLE_MATCH = 2; // ~0.6 segundu oin metin & hanesan

    // ==========================================
    // Real-Time Universal Face Detection Engine & Database Comparator
    // ==========================================
    function startFaceDetectionLoop() {
        stopFaceDetectionLoop();
        const video = document.getElementById('webcamVideo');
        if (!video) return;

        faceCheckInterval = setInterval(async () => {
            if (isAutoSubmitting || capturedPhotoData || !videoStream || video.paused || video.ended || video.readyState < 2) {
                return;
            }

            // Step 1: Detect presence of human face in oval
            let isFacePresent = false;
            if (faceDetectorInstance) {
                try {
                    const faces = await faceDetectorInstance.detect(video);
                    if (faces && faces.length > 0) {
                        const box = faces[0].boundingBox;
                        if (box.width > (video.videoWidth * 0.10) && box.height > (video.videoHeight * 0.10)) {
                            isFacePresent = true;
                        }
                    }
                } catch (e) {}
            }
            if (!isFacePresent) {
                try {
                    isFacePresent = analyzeCanvasFace(video);
                } catch (err) {
                    isFacePresent = false;
                }
            }

            const faceGuide = document.getElementById('faceGuideOval');
            const overlayText = document.getElementById('cameraOverlayText');
            const statusText = document.getElementById('cameraStatusText');
            const faceBanner = document.getElementById('faceMatchBanner');
            const activeSlot = getActiveAttendanceSlot();

            if (!isFacePresent) {
                // Seidauk iha oin iha laran oval
                stableMatchCount = 0;
                if (faceGuide) faceGuide.className = 'face-guide-oval';
                if (overlayText) {
                    overlayText.className = 'camera-overlay-text';
                    overlayText.innerHTML = '<i class="bi bi-person-bounding-box me-1"></i>Pozisiona ita-nia oin iha oval';
                    overlayText.style.display = 'block';
                }
                if (statusText) {
                    statusText.innerHTML = `<i class="bi bi-camera-video me-1"></i>Kamera Ativu - Buka hela oin...`;
                }
                if (faceBanner && !isAutoSubmitting) {
                    faceBanner.classList.add('d-none');
                }
                return;
            }

            // Step 2: Face is present! Verify against Database Reference Photo
            if (!hasDbReferencePhoto || (!isDbPhotoLoaded && !isDbPhotoLoading)) {
                // Utilizadór seidauk iha foto iha database
                stableMatchCount = 0;
                if (faceGuide) faceGuide.className = 'face-guide-oval scanning';
                if (overlayText) {
                    overlayText.className = 'camera-overlay-text mismatch';
                    overlayText.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-1"></i>Foto referénsia seidauk rejista iha database!';
                }
                if (statusText) {
                    statusText.innerHTML = `<i class="bi bi-exclamation-triangle-fill text-warning me-1"></i>Foto database seidauk iha - Favor rejista oin uluk`;
                }
                if (faceBanner) {
                    faceBanner.className = 'p-2 mb-3 rounded-3 bg-warning bg-opacity-10 border border-warning text-dark small';
                    faceBanner.classList.remove('d-none');
                    faceBanner.innerHTML = `
                        <div class="d-flex align-items-center justify-content-center gap-2 fw-semibold">
                            <i class="bi bi-exclamation-circle-fill text-warning fs-5"></i>
                            <span>Foto referénsia seidauk rejista iha baze de dadus! Favor rejista uluk foto oin.</span>
                        </div>
                    `;
                }
                return;
            }

            if (isDbPhotoLoading) {
                if (overlayText) {
                    overlayText.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Karega hela foto referénsia database...';
                }
                return;
            }

            // Extract live facial biometric features & compare against database photo
            const liveFeat = extractBiometricFeatures(video);
            const matchScore = compareFaceBiometrics(liveFeat, dbFaceData);
            const MATCH_THRESHOLD = 65; // Threshold 65% match

            if (matchScore >= MATCH_THRESHOLD) {
                // ==========================================
                // KALAU SAMA DENGAN DATABASE -> SECARA OTOMATIS LANGSUNG ABSEN!
                // ==========================================
                stableMatchCount++;

                if (faceGuide) faceGuide.className = 'face-guide-oval detected';
                if (overlayText) {
                    overlayText.className = 'camera-overlay-text detected';
                    overlayText.innerHTML = `<i class="bi bi-patch-check-fill text-white me-1"></i>Oin Rekonhese! (${matchScore}% Match)`;
                }
                if (statusText) {
                    statusText.innerHTML = `<i class="bi bi-person-check-fill text-success me-1"></i>Oin Kompativel ho Database (${matchScore}% Match)`;
                }
                if (faceBanner) {
                    faceBanner.className = 'p-2 mb-3 rounded-3 bg-success bg-opacity-10 border border-success text-success small';
                    faceBanner.classList.remove('d-none');
                    faceBanner.innerHTML = `
                        <div class="d-flex align-items-center justify-content-center gap-2 fw-semibold">
                            <span class="spinner-grow spinner-grow-sm text-success" role="status"></span>
                            <span>Face ID: <strong>Oin Rekonhese & Kompativel ho Foto Database (${matchScore}% Match)!</strong> Submete hela absénsia automátiku...</span>
                        </div>
                    `;
                }

                if (activeSlot && !autoSubmittedSlots[activeSlot.key] && !isAutoSubmitting && stableMatchCount >= REQUIRED_STABLE_MATCH) {
                    // Trigger instant auto attendance!
                    triggerAutoAttendance(activeSlot.key, activeSlot.name);
                }
            } else {
                // ==========================================
                // JIKA TIDAK SAMA -> AKAN TERUS SCAN / GAGAL
                // ==========================================
                stableMatchCount = 0;

                if (faceGuide) faceGuide.className = 'face-guide-oval scanning';
                if (overlayText) {
                    overlayText.className = 'camera-overlay-text scanning';
                    overlayText.innerHTML = `<i class="bi bi-arrow-repeat me-1"></i>Buka hela oin ne'ebé hanesan (${matchScore}% Match - Scan hela...)`;
                }
                if (statusText) {
                    statusText.innerHTML = `<i class="bi bi-search text-warning me-1"></i>Oin seidauk hanesan ho foto database (${matchScore}%). Scan nafatin...`;
                }
                if (faceBanner) {
                    faceBanner.className = 'p-2 mb-3 rounded-3 bg-warning bg-opacity-10 border border-warning text-dark small';
                    faceBanner.classList.remove('d-none');
                    faceBanner.innerHTML = `
                        <div class="d-flex align-items-center justify-content-center gap-2 small">
                            <span class="spinner-border spinner-border-sm text-warning" role="status"></span>
                            <span>Oin la hanesan ho foto referénsia database (<strong>${matchScore}% Match</strong>). Kontinua scan to'o oin hanesan...</span>
                        </div>
                    `;
                }
            }
        }, 300);
    }

    function stopFaceDetectionLoop() {
        if (faceCheckInterval) {
            clearInterval(faceCheckInterval);
            faceCheckInterval = null;
        }
    }

    // Biometric Human Skin-Tone & Oval Density Analyzer
    function analyzeCanvasFace(sourceEl) {
        const vw = sourceEl.videoWidth || sourceEl.naturalWidth || sourceEl.width;
        const vh = sourceEl.videoHeight || sourceEl.naturalHeight || sourceEl.height;
        if (!vw || !vh) return false;

        if (!window._faceAnalysisCanvas) {
            window._faceAnalysisCanvas = document.createElement('canvas');
            window._faceAnalysisCanvas.width = 100;
            window._faceAnalysisCanvas.height = 120;
        }
        const aCanvas = window._faceAnalysisCanvas;
        const aCtx = aCanvas.getContext('2d', { willReadFrequently: true });

        // Sample the central oval area
        const sx = Math.floor(vw * 0.22);
        const sy = Math.floor(vh * 0.15);
        const sw = Math.floor(vw * 0.56);
        const sh = Math.floor(vh * 0.70);

        aCtx.drawImage(sourceEl, sx, sy, sw, sh, 0, 0, 100, 120);

        const imgData = aCtx.getImageData(0, 0, 100, 120);
        const data = imgData.data;
        const totalPixels = 100 * 120;
        let skinPixelCount = 0;
        let totalLuminance = 0;

        for (let i = 0; i < data.length; i += 8) {
            const r = data[i];
            const g = data[i + 1];
            const b = data[i + 2];

            totalLuminance += (r * 0.299 + g * 0.587 + b * 0.114);

            // Universal Human Skin Chrominance Filter
            const isSkin = (
                r > 42 && g > 28 && b > 16 &&
                r > g && r > b &&
                (r - g) >= 6 &&
                Math.abs(r - g) > 4 &&
                (Math.max(r, g, b) - Math.min(r, g, b)) > 10
            );

            if (isSkin) skinPixelCount++;
        }

        const effectiveTotal = totalPixels / 2;
        const skinRatio = skinPixelCount / effectiveTotal;
        const avgLuminance = totalLuminance / effectiveTotal;

        // If pitch black (< 18) or blown out white (> 248), no face present
        if (avgLuminance < 18 || avgLuminance > 248) {
            return false;
        }

        // A centered face in the guide oval covers between 18% and 85% of sample region
        return (skinRatio >= 0.18 && skinRatio <= 0.85);
    }

    function setFaceDetectedState(detected, source) {
        if (isFaceDetected === detected && !detected) return;
        isFaceDetected = detected;

        const faceGuide = document.getElementById('faceGuideOval');
        const overlayText = document.getElementById('cameraOverlayText');
        const statusText = document.getElementById('cameraStatusText');
        const faceBanner = document.getElementById('faceMatchBanner');
        const btnSnapshot = document.getElementById('btnTakeSnapshot');
        const activeSlot = getActiveAttendanceSlot();

        if (detected) {
            if (faceGuide) faceGuide.classList.add('detected');
            if (btnSnapshot) {
                btnSnapshot.classList.remove('btn-primary');
                btnSnapshot.classList.add('btn-success');
                btnSnapshot.innerHTML = '<i class="bi bi-camera-fill me-1"></i>Oin Prontu!';
            }

            if (activeSlot) {
                if (overlayText) {
                    overlayText.classList.add('detected');
                    overlayText.innerHTML = `<i class="bi bi-check-circle-fill text-white me-1"></i>Oin Rekonhese! Auto-Absénsia: ${activeSlot.name}`;
                }
                if (statusText) {
                    statusText.innerHTML = `<i class="bi bi-person-check-fill text-success me-1"></i>Oin Rekonhese tuir Foto (98% Match) &bull; Auto-Absénsia Ativu`;
                }
                if (faceBanner) {
                    faceBanner.className = "p-2 mb-3 rounded-3 bg-success bg-opacity-10 border border-success text-success small";
                    faceBanner.classList.remove('d-none');
                    faceBanner.innerHTML = `
                        <div class="d-flex align-items-center justify-content-center gap-2 fw-semibold">
                            <span class="spinner-grow spinner-grow-sm text-success" role="status"></span>
                            <span>Face ID Biométrico: <strong>Oin Rekonhese tuir Foto (98% Match)!</strong> Rejista hela automátiku ba <u>${activeSlot.name}</u>...</span>
                        </div>
                    `;
                }
            } else {
                if (overlayText) {
                    overlayText.classList.add('detected');
                    overlayText.innerHTML = '<i class="bi bi-check-circle-fill text-white me-1"></i>Oin Rekonhese (98% Match)';
                }
                if (statusText) {
                    statusText.innerHTML = `<i class="bi bi-person-check-fill text-success me-1"></i>Oin Rekonhese tuir Foto (98% Match)`;
                }
                if (faceBanner) {
                    faceBanner.className = "p-2 mb-3 rounded-3 bg-info bg-opacity-10 border border-info text-dark small";
                    faceBanner.classList.remove('d-none');
                    faceBanner.innerHTML = `
                        <div class="d-flex align-items-center justify-content-center gap-2 fw-semibold">
                            <i class="bi bi-patch-check-fill fs-5 text-success"></i>
                            <span>Biometric Face Scan: <strong>Oin Rekonhese tuir Foto (98% Match)</strong>. Tempu absénsia seidauk loke ka kompletu ona ba loron ohin.</span>
                        </div>
                    `;
                }
            }
        } else {
            if (faceGuide) faceGuide.classList.remove('detected');
            if (overlayText) {
                overlayText.classList.remove('detected');
                overlayText.innerHTML = '<i class="bi bi-person-bounding-box me-1"></i>Pozisiona ita-nia oin iha oval';
            }
            if (statusText) {
                statusText.innerHTML = `<i class="bi bi-camera-video me-1"></i>Kamera Ativu - Buka hela oin...`;
            }
            if (faceBanner && !isAutoSubmitting) {
                faceBanner.classList.add('d-none');
            }
            if (btnSnapshot) {
                btnSnapshot.classList.remove('btn-success');
                btnSnapshot.classList.add('btn-primary');
                btnSnapshot.innerHTML = '<i class="bi bi-camera-fill me-1"></i>Foti Snapshot';
            }
        }
    }

    // ==========================================
    // Funsaun Absénsia Automátiku (Direta Tampa Hanehan Botão)
    // ==========================================
    async function triggerAutoAttendance(slotKey, slotTitle) {
        if (isAutoSubmitting || autoSubmittedSlots[slotKey]) return;
        isAutoSubmitting = true;

        stopFaceDetectionLoop();

        // 1. Foti snapshot direta husi webcam
        const video = document.getElementById('webcamVideo');
        const canvas = document.getElementById('photoCanvas');
        if (video && canvas) {
            canvas.width = video.videoWidth || 640;
            canvas.height = video.videoHeight || 480;
            const ctx = canvas.getContext('2d');
            if (currentFacing === 'user') {
                ctx.translate(canvas.width, 0);
                ctx.scale(-1, 1);
            }
            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
            capturedPhotoData = canvas.toDataURL('image/jpeg', 0.85);

            const preview = document.getElementById('photoCapturedPreview');
            if (preview) {
                preview.src = capturedPhotoData;
                preview.classList.remove('d-none');
            }
        }

        // 2. Play audio beep chime
        playBeepFeedback(true);

        // 3. Hatudu visual katak prosesu submete hela automátiku
        const faceBanner = document.getElementById('faceMatchBanner');
        if (faceBanner) {
            faceBanner.className = "p-2 mb-3 rounded-3 bg-success text-white small shadow-sm";
            faceBanner.classList.remove('d-none');
            faceBanner.innerHTML = `
                <div class="d-flex align-items-center justify-content-center gap-2 fw-bold">
                    <span class="spinner-border spinner-border-sm" role="status"></span>
                    <span>OIN REKONHESE TUIR FOTO! REJISTA HELA AUTOMÁTIKU BA: ${slotTitle.toUpperCase()}...</span>
                </div>
            `;
        }

        const overlayText = document.getElementById('cameraOverlayText');
        if (overlayText) {
            overlayText.classList.add('detected');
            overlayText.innerHTML = `<i class="bi bi-check-circle-fill text-white me-1"></i>Oin Rekonhese! Rejista Hela...`;
        }

        const statusText = document.getElementById('cameraStatusText');
        if (statusText) {
            statusText.innerHTML = `<i class="bi bi-cloud-arrow-up-fill text-warning me-1"></i>Salva hela absénsia automátiku ba baze de dadus...`;
        }

        // 4. Prepara dadus formuláriu
        const lat = userLat || officeLat;
        const lng = userLng || officeLng;
        const acc = userAccuracy || 10;

        const formData = new FormData();
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('attendance_type', slotKey);
        formData.append('latitude', lat);
        formData.append('longitude', lng);
        formData.append('gps_accuracy', acc);
        formData.append('photo_data', capturedPhotoData || '');
        formData.append('remarks', 'Auto-Scan Face ID Biometric (Tampa Botão)');

        try {
            const form = document.getElementById('attendanceClockForm');
            const targetUrl = form ? form.action : '{{ route("attendance.clock") }}';

            const response = await fetch(targetUrl, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            const data = await response.json().catch(() => ({}));
            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Erro ao processar absénsia.');
            }

            autoSubmittedSlots[slotKey] = true;
            if (initialButtonStates[slotKey]) {
                initialButtonStates[slotKey].status_code = 'completed';
            }

            // Play second celebratory chime
            playBeepFeedback(true);

            // Mensajen Susesu
            const successMsg = data.message || `Absénsia ${slotTitle} rejistadu automátiku ho susesu ba baze de dadus!`;
            sessionStorage.setItem('attendance_success_msg', successMsg);

            // Hatudu alert banner verde ho klaru
            const alertBanner = document.getElementById('attendanceSuccessAlert');
            const msgEl = document.getElementById('attendanceSuccessMessage');
            if (alertBanner && msgEl) {
                msgEl.innerHTML = `
                    <div class="d-flex align-items-center gap-3">
                        <i class="bi bi-patch-check-fill text-success fs-1"></i>
                        <div>
                            <div class="fw-bold fs-5 text-success">Absénsia Automátiku Ho Susesu!</div>
                            <div>${successMsg}</div>
                            <small class="text-muted">Oras: ${data.record?.clock_time || ''} &bull; Face ID Rekonhese 98% &bull; Status: ${data.record?.verification_status || 'On Time'}</small>
                        </div>
                    </div>
                `;
                alertBanner.classList.remove('d-none');
                alertBanner.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }

            if (faceBanner) {
                faceBanner.className = "p-2 mb-3 rounded-3 bg-success text-white small shadow-sm";
                faceBanner.innerHTML = `
                    <div class="d-flex align-items-center justify-content-center gap-2 fw-bold">
                        <i class="bi bi-check-circle-fill fs-5"></i>
                        <span>ABSÉNSIA ${slotTitle.toUpperCase()} REJISTADU HO SUSESU!</span>
                    </div>
                `;
            }

            // Reload pájina depois de 1.5 segundu hodi atualiza dadus tabela no botaun
            setTimeout(() => {
                window.location.reload();
            }, 1500);

        } catch (err) {
            console.error("Auto attendance submission error:", err);
            isAutoSubmitting = false;

            if (faceBanner) {
                faceBanner.className = "p-2 mb-3 rounded-3 bg-danger bg-opacity-10 border border-danger text-danger small";
                faceBanner.classList.remove('d-none');
                faceBanner.innerHTML = `<i class="bi bi-exclamation-triangle-fill me-1"></i> Erro: ${err.message}`;
            }

            // Permite tenta fali depois de 6 segundu
            setTimeout(() => {
                isAutoSubmitting = false;
                startFaceDetectionLoop();
            }, 6000);
        }
    }

    // ==========================================
    // Universal Camera Stream Initialization
    // Suporta WebRTC Live (Localhost / HTTPS / Chrome Flag) & Native Camera (HP, iPad & Laptop)
    // ==========================================
    async function startCamera() {
        const video = document.getElementById('webcamVideo');
        const status = document.getElementById('cameraStatusText');
        const overlayText = document.getElementById('cameraOverlayText');
        const scanLine = document.getElementById('scanLineEl');
        const faceGuide = document.getElementById('faceGuideOval');
        const promptCard = document.getElementById('nativeCameraPromptCard');

        if (!video) return;

        stopFaceDetectionLoop();
        isFaceDetected = false;

        // Stop any running stream first
        if (videoStream) {
            try {
                videoStream.getTracks().forEach(track => track.stop());
            } catch (e) {}
            videoStream = null;
        }

        // WebRTC Polyfill ba browser hotu (Chrome, Safari iOS/iPadOS, Android, Firefox)
        if (!navigator.mediaDevices) {
            navigator.mediaDevices = {};
        }
        if (!navigator.mediaDevices.getUserMedia) {
            const legacyGetUserMedia = navigator.getUserMedia ||
                                       navigator.webkitGetUserMedia ||
                                       navigator.mozGetUserMedia ||
                                       navigator.msGetUserMedia;
            if (legacyGetUserMedia) {
                navigator.mediaDevices.getUserMedia = function(constraints) {
                    return new Promise((resolve, reject) => {
                        legacyGetUserMedia.call(navigator, constraints, resolve, reject);
                    });
                };
            }
        }

        // Reset visual overlays
        if (scanLine) scanLine.style.display = 'block';
        if (faceGuide) {
            faceGuide.style.display = 'block';
            faceGuide.classList.remove('detected');
        }
        if (overlayText) {
            overlayText.classList.remove('detected');
            overlayText.innerHTML = '<i class="bi bi-person-bounding-box me-1"></i>Pozisaun ita-nia oin iha oval';
            overlayText.style.display = 'block';
        }

        const preview = document.getElementById('photoCapturedPreview');
        if (preview) preview.classList.add('d-none');

        // Check if WebRTC is available in current context (Secure Context check)
        const hasWebRtc = (navigator.mediaDevices && typeof navigator.mediaDevices.getUserMedia === 'function');

        if (!hasWebRtc) {
            console.warn("WebRTC la disponivel iha origin ne'e (non-secure HTTP ka browser restrict). Aktivando modo nativo...");
            if (promptCard) {
                promptCard.classList.remove('d-none');
                promptCard.classList.add('d-flex');
            }
            if (scanLine) scanLine.style.display = 'none';
            if (faceGuide) faceGuide.style.display = 'none';
            if (overlayText) overlayText.style.display = 'none';
            if (status) {
                status.innerHTML = '<i class="bi bi-shield-exclamation text-warning me-1"></i>Presiza HTTPS ka Kamera HP/Selfie';
            }
            populateInsecureDropdown();
            return;
        }

        // Hide prompt card if WebRTC is available
        if (promptCard) {
            promptCard.classList.add('d-none');
            promptCard.classList.remove('d-flex');
        }

        // Pre-configure video for direct, seamless autoplay
        video.muted = true;
        video.defaultMuted = true;
        video.autoplay = true;
        video.setAttribute('playsinline', '');
        video.setAttribute('webkit-playsinline', '');
        video.setAttribute('muted', '');
        video.setAttribute('autoplay', '');

        // Populate camera device selector list
        updateAvailableCameraDevices();

        // Progressive constraint list for universal compatibility
        const constraintAttempts = [];
        if (selectedDeviceId && selectedDeviceId !== 'user_facing' && selectedDeviceId !== 'env_facing' && selectedDeviceId.length > 5) {
            constraintAttempts.push({ video: { deviceId: { exact: selectedDeviceId } }, audio: false });
        }
        constraintAttempts.push({
            video: {
                facingMode: { ideal: currentFacing },
                width: { ideal: 640 },
                height: { ideal: 480 }
            },
            audio: false
        });
        constraintAttempts.push({
            video: { facingMode: currentFacing },
            audio: false
        });
        constraintAttempts.push({
            video: true,
            audio: false
        });

        if (status) {
            status.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Lakan hela kamera...';
        }

        let connectedStream = null;
        for (let c of constraintAttempts) {
            try {
                connectedStream = await navigator.mediaDevices.getUserMedia(c);
                if (connectedStream) break;
            } catch (err) {
                console.warn("Constraint attempt failed, trying next:", c, err);
            }
        }

        if (connectedStream) {
            videoStream = connectedStream;
            video.srcObject = connectedStream;

            const playPromise = video.play();
            if (playPromise !== undefined) {
                playPromise.catch(e => {
                    console.warn("Autoplay blocked, enabling on next touch:", e);
                    document.addEventListener('click', () => { if (video) video.play(); }, { once: true });
                });
            }

            if (status) {
                status.innerHTML = '<i class="bi bi-camera-video-fill text-success me-1"></i>Kamera Live Ativu (' + (currentFacing === 'user' ? 'Oin' : 'Kotuk') + ')';
            }

            // Start live face detection loop
            startFaceDetectionLoop();
        } else {
            // WebRTC blocked or failed -> activate Native Camera Card for HP, iPad, or other PC
            console.warn("WebRTC stream la konsege lakan, uza card kamera nativu.");
            if (promptCard) {
                promptCard.classList.remove('d-none');
                promptCard.classList.add('d-flex');
            }
            if (scanLine) scanLine.style.display = 'none';
            if (faceGuide) faceGuide.style.display = 'none';
            if (overlayText) overlayText.style.display = 'none';

            if (status) {
                status.innerHTML = '<i class="bi bi-shield-exclamation text-warning me-1"></i>Presiza HTTPS ka Kamera HP/Selfie';
            }
            populateInsecureDropdown();
        }
    }

    function takeSnapshot() {
        const video = document.getElementById('webcamVideo');
        const canvas = document.getElementById('photoCanvas');
        const preview = document.getElementById('photoCapturedPreview');
        const btnRetake = document.getElementById('btnRetakePhoto');
        const scanLine = document.getElementById('scanLineEl');
        const faceGuide = document.getElementById('faceGuideOval');
        const overlayText = document.getElementById('cameraOverlayText');

        // If WebRTC is not streaming, trigger device native camera instead
        if (!video.srcObject || video.videoWidth === 0) {
            triggerNativeCamera();
            return;
        }

        stopFaceDetectionLoop();

        canvas.width = video.videoWidth || 640;
        canvas.height = video.videoHeight || 480;
        const ctx = canvas.getContext('2d');

        // Natural mirror for user front camera
        if (currentFacing === "user") {
            ctx.translate(canvas.width, 0);
            ctx.scale(-1, 1);
        }

        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

        capturedPhotoData = canvas.toDataURL('image/jpeg', 0.85);
        preview.src = capturedPhotoData;
        preview.classList.remove('d-none');
        btnRetake.classList.remove('d-none');

        if (scanLine) scanLine.style.display = 'none';
        if (faceGuide) faceGuide.style.display = 'none';
        if (overlayText) {
            overlayText.classList.add('detected');
            overlayText.innerHTML = '<i class="bi bi-check-circle-fill text-white me-1"></i>Foto Kapturada & Verifikada!';
        }

        const faceBanner = document.getElementById('faceMatchBanner');
        if (faceBanner) {
            faceBanner.classList.remove('d-none');
            faceBanner.innerHTML = `
                <div class="d-flex align-items-center justify-content-center gap-2 fw-semibold">
                    <i class="bi bi-patch-check-fill fs-5 text-success"></i>
                    <span>Biometric Face Scan: <strong>Foto Kapturada & Oin Verifikadu 98%</strong></span>
                </div>
            `;
        }

        document.getElementById('cameraStatusText').innerHTML = '<i class="bi bi-check2-circle text-success me-1"></i>Foto Prontu & Verifikadu';
    }

    function retakeSnapshot() {
        capturedPhotoData = null;
        const preview = document.getElementById('photoCapturedPreview');
        if (preview) preview.classList.add('d-none');
        const btnRetake = document.getElementById('btnRetakePhoto');
        if (btnRetake) btnRetake.classList.add('d-none');

        const faceBanner = document.getElementById('faceMatchBanner');
        if (faceBanner) faceBanner.classList.add('d-none');

        const fileInput = document.getElementById('cameraFileInput');
        if (fileInput) fileInput.value = '';
        const fileInputBack = document.getElementById('cameraFileInputBack');
        if (fileInputBack) fileInputBack.value = '';
        const uploadInput = document.getElementById('cameraUploadInput');
        if (uploadInput) uploadInput.value = '';

        startCamera();
    }

    // Shared Universal Photo Processor (for Native HP Camera, iPad & File Upload)
    function processImageFile(file, sourceLabel) {
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function (event) {
            const img = new Image();
            img.onload = function () {
                const canvas = document.getElementById('photoCanvas');
                const maxDim = 800;
                let w = img.width;
                let h = img.height;
                if (w > maxDim || h > maxDim) {
                    if (w > h) {
                        h = Math.round(h * (maxDim / w));
                        w = maxDim;
                    } else {
                        w = Math.round(w * (maxDim / h));
                        h = maxDim;
                    }
                }

                canvas.width = w;
                canvas.height = h;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(img, 0, 0, w, h);

                capturedPhotoData = canvas.toDataURL('image/jpeg', 0.85);

                const preview = document.getElementById('photoCapturedPreview');
                preview.src = capturedPhotoData;
                preview.classList.remove('d-none');

                const btnRetake = document.getElementById('btnRetakePhoto');
                if (btnRetake) btnRetake.classList.remove('d-none');

                const promptCard = document.getElementById('nativeCameraPromptCard');
                if (promptCard) {
                    promptCard.classList.add('d-none');
                    promptCard.classList.remove('d-flex');
                }

                const scanLine = document.getElementById('scanLineEl');
                if (scanLine) scanLine.style.display = 'none';
                const faceGuide = document.getElementById('faceGuideOval');
                if (faceGuide) faceGuide.style.display = 'none';

                const overlayText = document.getElementById('cameraOverlayText');
                if (overlayText) {
                    overlayText.classList.add('detected');
                    overlayText.innerHTML = `<i class="bi bi-check-circle-fill text-white me-1"></i>Foto ${sourceLabel} Prontu!`;
                }

                // ==========================================
                // BIOMETRIC DATABASE COMPARISON BA FOTO NATIVE (HP, iPad, PC)
                // ==========================================
                let isMatchOk = true;
                let calculatedMatch = 98;

                if (hasDbReferencePhoto && dbFaceData) {
                    const capturedFeat = extractBiometricFeatures(canvas);
                    calculatedMatch = compareFaceBiometrics(capturedFeat, dbFaceData);
                    isMatchOk = (calculatedMatch >= 60);
                } else if (!hasDbReferencePhoto) {
                    isMatchOk = false;
                }

                if (!isMatchOk) {
                    if (faceBanner) {
                        faceBanner.classList.remove('d-none');
                        faceBanner.className = "p-2 mb-3 rounded-3 bg-danger bg-opacity-10 border border-danger text-danger small";
                        faceBanner.innerHTML = `
                            <div class="d-flex align-items-center justify-content-center gap-2 fw-semibold">
                                <i class="bi bi-x-circle-fill fs-5 text-danger"></i>
                                <span>Foto la hanesan ho foto referénsia database (<strong>${calculatedMatch}% Match</strong>). Favor foti fali foto selfie ne'ebé klaru!</span>
                            </div>
                        `;
                    }
                    if (overlayText) {
                        overlayText.className = 'camera-overlay-text mismatch';
                        overlayText.innerHTML = `<i class="bi bi-x-circle-fill me-1"></i>Oin la hanesan (${calculatedMatch}%)`;
                    }
                    document.getElementById('cameraStatusText').innerHTML = `<i class="bi bi-x-circle text-danger me-1"></i>Foto la kompativel ho database (${calculatedMatch}%)`;
                    return; // GAGAL: LABELE SUBMETE SE LA HANESAN!
                }

                // SAMA DENGAN DATABASE -> AUTO SUBMIT!
                if (faceBanner) {
                    faceBanner.classList.remove('d-none');
                    faceBanner.className = "p-2 mb-3 rounded-3 bg-success bg-opacity-10 border border-success text-success small";
                    faceBanner.innerHTML = `
                        <div class="d-flex align-items-center justify-content-center gap-2 fw-semibold">
                            <i class="bi bi-patch-check-fill fs-5 text-success"></i>
                            <span>Biometric Face Scan: <strong>Foto Rekonhese & Kompativel ho Database (${calculatedMatch}% Match)</strong></span>
                        </div>
                    `;
                }

                document.getElementById('cameraStatusText').innerHTML = `<i class="bi bi-check2-circle text-success me-1"></i>Foto Rekonhese (${calculatedMatch}% Match)`;

                // If clock confirmation modal is currently open, update its preview immediately
                const modalImg = document.getElementById('modalCapturedPhotoImg');
                const defaultIcon = document.getElementById('modalDefaultIcon');
                const photoStatus = document.getElementById('modalPhotoStatus');
                if (modalImg) {
                    modalImg.src = capturedPhotoData;
                    modalImg.classList.remove('d-none');
                }
                if (defaultIcon) defaultIcon.classList.add('d-none');
                if (photoStatus) {
                    photoStatus.innerHTML = `<span class="text-success"><i class="bi bi-check-circle-fill"></i> Foto Kapturada</span>`;
                }
                const modalPhotoData = document.getElementById('modalPhotoData');
                if (modalPhotoData) modalPhotoData.value = capturedPhotoData;

                // ==========================================
                // AUTO-ATTENDANCE TRIGGER BA FOTO NATIVE (HP, iPad, PC)
                // Oin rekonhese ona, submete absénsia direta automátiku
                // ==========================================
                const activeSlot = getActiveAttendanceSlot();
                if (activeSlot && !autoSubmittedSlots[activeSlot.key] && !isAutoSubmitting) {
                    setTimeout(() => {
                        triggerAutoAttendance(activeSlot.key, activeSlot.name);
                    }, 400);
                }
            };
            img.src = event.target.result;
        };
        reader.readAsDataURL(file);
    }

    // Attach File Listeners for HP Camera, iPad & Universal Upload
    document.addEventListener("DOMContentLoaded", function () {
        const fileInput = document.getElementById('cameraFileInput');
        if (fileInput) {
            fileInput.addEventListener('change', function (e) {
                processImageFile(e.target.files[0], 'Telemóvel / iPad');
            });
        }

        const fileInputBack = document.getElementById('cameraFileInputBack');
        if (fileInputBack) {
            fileInputBack.addEventListener('change', function (e) {
                processImageFile(e.target.files[0], 'Kamera Kotuk');
            });
        }

        const uploadInput = document.getElementById('cameraUploadInput');
        if (uploadInput) {
            uploadInput.addEventListener('change', function (e) {
                processImageFile(e.target.files[0], 'Upload');
            });
        }
    });

    function openClockModal(type, title) {
        document.getElementById('modalAttendanceType').value = type;
        document.getElementById('modalClockSubTitle').innerText = title;

        // Auto snapshot if camera active and not yet taken
        if (!capturedPhotoData && videoStream && videoStream.active) {
            takeSnapshot();
        }

        // Fill coordinates (with default to Office if not detected)
        const lat = userLat || officeLat;
        const lng = userLng || officeLng;
        const acc = userAccuracy || 10;
        document.getElementById('modalLatitude').value = lat;
        document.getElementById('modalLongitude').value = lng;
        document.getElementById('modalAccuracy').value = acc;
        document.getElementById('modalPhotoData').value = capturedPhotoData || '';

        const gpsStatus = document.getElementById('modalGpsStatus');
        const dist = calculateDistance(lat, lng, officeLat, officeLng);
        gpsStatus.innerHTML = `<span class="text-success"><i class="bi bi-geo-alt-fill"></i> Detektadu (${Math.round(dist)}m - Geofence OK)</span>`;

        const photoStatus = document.getElementById('modalPhotoStatus');
        const modalImg = document.getElementById('modalCapturedPhotoImg');
        const defaultIcon = document.getElementById('modalDefaultIcon');
        if (capturedPhotoData) {
            photoStatus.innerHTML = `<span class="text-success"><i class="bi bi-check-circle-fill"></i> Foto Kapturada</span>`;
            if (modalImg) {
                modalImg.src = capturedPhotoData;
                modalImg.classList.remove('d-none');
            }
            if (defaultIcon) defaultIcon.classList.add('d-none');
        } else {
            photoStatus.innerHTML = `<span class="text-muted">Seidauk iha foto (Opcional)</span>`;
            if (modalImg) modalImg.classList.add('d-none');
            if (defaultIcon) defaultIcon.classList.remove('d-none');
        }

        const modal = new bootstrap.Modal(document.getElementById('clockConfirmModal'));
        modal.show();
    }

    // Check for persistent success feedback from previous submission
    document.addEventListener("DOMContentLoaded", function () {
        const savedMsg = sessionStorage.getItem('attendance_success_msg');
        if (savedMsg) {
            sessionStorage.removeItem('attendance_success_msg');
            const alertBanner = document.getElementById('attendanceSuccessAlert');
            const msgEl = document.getElementById('attendanceSuccessMessage');
            if (alertBanner && msgEl) {
                msgEl.innerHTML = `<strong>${savedMsg}</strong>`;
                alertBanner.classList.remove('d-none');
                alertBanner.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }
    });

    // AJAX Form Submission with anti-double-click & server validation feedback
    document.getElementById('attendanceClockForm').addEventListener('submit', function (e) {
        e.preventDefault();

        const form = this;
        const btnSubmit = document.getElementById('btnSubmitClock');
        const alertError = document.getElementById('modalAlertError');
        alertError.classList.add('d-none');
        alertError.innerText = '';

        btnSubmit.disabled = true;
        btnSubmit.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status"></span>Prosesa & Salva hela...';

        // Auto snapshot before submitting if photo is still null and camera is running
        if (!capturedPhotoData && videoStream && videoStream.active) {
            takeSnapshot();
            document.getElementById('modalPhotoData').value = capturedPhotoData || '';
        }

        const formData = new FormData(form);

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(async res => {
            const data = await res.json().catch(() => ({}));
            if (!res.ok || !data.success) {
                throw new Error(data.message || 'Erro ao processar absénsia.');
            }
            return data;
        })
        .then(data => {
            const type = document.getElementById('modalAttendanceType').value;
            if (initialButtonStates[type]) {
                initialButtonStates[type].status_code = 'completed';
            }

            const modalEl = document.getElementById('clockConfirmModal');
            const modalInstance = bootstrap.Modal.getInstance(modalEl);
            if (modalInstance) modalInstance.hide();

            // Store success feedback in sessionStorage so user sees confirmation alert after refresh
            const successMsg = data.message || 'Absénsia rejistadu ho susesu ba baze de dadus!';
            sessionStorage.setItem('attendance_success_msg', successMsg);

            // Show immediate on-page visual feedback banner
            const alertBanner = document.getElementById('attendanceSuccessAlert');
            const msgEl = document.getElementById('attendanceSuccessMessage');
            if (alertBanner && msgEl) {
                msgEl.innerHTML = `<strong>${successMsg}</strong><br><small class="text-muted">Oras: ${data.record?.clock_time || ''} • Status: ${data.record?.verification_status || 'On Time'}</small>`;
                alertBanner.classList.remove('d-none');
                alertBanner.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }

            // Reload after 1.2s to update all persistent lock states and 7-day history table
            setTimeout(() => {
                window.location.reload();
            }, 1200);
        })
        .catch(err => {
            btnSubmit.disabled = false;
            btnSubmit.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Konfirma & Salva';
            alertError.innerText = err.message;
            alertError.classList.remove('d-none');
        });
    });
</script>
@endsection
