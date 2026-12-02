@extends('layouts.app')

@section('title', 'Loron Moris Funsionáriu')
@section('page_title', 'Módulu Loron Moris Funsionáriu (Aniversáriu)')

@section('content')
<style>
    .bday-card {
        border: none;
        border-radius: 16px;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        background: #ffffff;
        overflow: hidden;
    }
    .bday-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 28px rgba(0,0,0,0.1) !important;
    }
    .bday-hero-banner {
        background: linear-gradient(135deg, #f43f5e 0%, #ec4899 35%, #8b5cf6 70%, #3b82f6 100%);
        border-radius: 20px;
        color: #ffffff;
        position: relative;
        overflow: hidden;
    }
    .bday-stat-card {
        border-radius: 14px;
        border: 1px solid rgba(0,0,0,0.06);
        transition: all 0.2s ease;
    }
    .bday-stat-card:hover {
        transform: translateY(-3px);
    }
    .bday-avatar-box {
        width: 82px;
        height: 102px;
        border-radius: 12px;
        object-fit: cover;
        box-shadow: 0 4px 10px rgba(0,0,0,0.12);
        border: 3px solid #ffffff;
    }
    .bday-ribbon-today {
        background: linear-gradient(135deg, #ef4444, #f59e0b);
        color: #ffffff;
        font-weight: 700;
        font-size: 0.72rem;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        border-radius: 20px;
        padding: 3px 12px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .bday-tab-pill .nav-link {
        border-radius: 12px;
        font-weight: 600;
        padding: 10px 18px;
        color: #4b5563;
        border: 1px solid transparent;
        transition: all 0.2s;
    }
    .bday-tab-pill .nav-link.active {
        background: #0d6efd;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.25);
    }
    .bday-tab-pill .nav-link:hover:not(.active) {
        background: #e5e7eb;
    }
    .floating-balloon {
        position: absolute;
        opacity: 0.18;
        pointer-events: none;
        user-select: none;
    }
</style>

<!-- Hero Festive Banner -->
<div class="bday-hero-banner shadow-sm p-4 p-md-5 mb-4 position-relative">
    <div class="floating-balloon" style="top: -15px; right: 20px; font-size: 6rem;">🎈</div>
    <div class="floating-balloon" style="bottom: -20px; right: 180px; font-size: 5rem;">🎉</div>
    <div class="floating-balloon" style="top: 20px; right: 340px; font-size: 4rem;">🎂</div>

    <div class="row align-items-center position-relative">
        <div class="col-12 col-lg-8">
            <div class="d-inline-flex align-items-center gap-2 bg-white bg-opacity-20 px-3 py-1 rounded-pill mb-3">
                <i class="bi bi-calendar2-heart-fill text-warning"></i>
                <span class="small fw-semibold">Sistema Jestaun & Notifikasaun Aniversáriu MI</span>
            </div>
            <h2 class="fw-bold mb-2 text-white">🎂 Loron Moris Funsionáriu Públiku</h2>
            <p class="mb-3 text-white text-opacity-90 lead" style="font-size: 1.05rem;">
                Identifika no selebra aniversáriu kolega funsionáriu sira husi Ministério do Interior iha loron ohin, semana ne'e, no fulan tuirmai ho mensajen parabéns amigavel.
            </p>
            <div class="d-flex flex-wrap gap-2 text-white small">
                <span><i class="bi bi-clock-history me-1"></i>Data Atual: <strong>{{ $today->translatedFormat('d F Y') }}</strong> (Timor-Leste / Asia-Dili)</span>
                <span class="mx-2">•</span>
                <span><i class="bi bi-person-check-fill me-1"></i>Totál Funsionáriu ho Data Moris: <strong>{{ number_format($totalRegistadu) }}</strong></span>
            </div>
        </div>
        <div class="col-12 col-lg-4 text-lg-end mt-3 mt-lg-0">
            @if($totalOhin > 0)
                <div class="d-inline-block bg-white text-dark p-3 rounded-4 shadow-sm text-start" style="min-width: 200px;">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="fs-3">🎂</span>
                        <div>
                            <span class="badge bg-danger">OHIN!</span>
                            <h4 class="fw-bold mb-0 text-danger">{{ $totalOhin }} Funsionáriu</h4>
                        </div>
                    </div>
                    <small class="text-muted d-block">Selebra tinan foun ohin loron!</small>
                </div>
            @else
                <div class="d-inline-block bg-white bg-opacity-15 p-3 rounded-4 border border-white border-opacity-25 text-start" style="min-width: 200px;">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="fs-4">🎈</span>
                        <div>
                            <span class="badge bg-warning text-dark">Informasaun</span>
                            <h6 class="fw-bold mb-0 text-white">La iha ohin</h6>
                        </div>
                    </div>
                    <small class="text-white text-opacity-75 d-block">Sei selebra iha loron tuirmai.</small>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- 4 Statistics Counter Cards -->
<div class="row g-3 mb-4">
    <!-- Stat 1: Ohin -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card bday-stat-card shadow-sm p-3 bg-white h-100 border-start border-4 border-danger">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-bold text-uppercase">Aniversáriu Ohin</span>
                    <h2 class="fw-bold mb-0 text-danger mt-1">{{ $totalOhin }}</h2>
                    <small class="text-muted">Loron {{ $today->format('d/m/Y') }}</small>
                </div>
                <div class="rounded-circle bg-danger bg-opacity-10 text-danger d-flex align-items-center justify-content-center" style="width: 52px; height: 52px; font-size: 1.6rem;">
                    🎂
                </div>
            </div>
        </div>
    </div>

    <!-- Stat 2: Semana Ne'e -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card bday-stat-card shadow-sm p-3 bg-white h-100 border-start border-4 border-warning">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-bold text-uppercase">Semana Ne'e (7 Loron)</span>
                    <h2 class="fw-bold mb-0 text-warning mt-1">{{ $totalSemana }}</h2>
                    <small class="text-muted">Loron 7 tuirmai</small>
                </div>
                <div class="rounded-circle bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center" style="width: 52px; height: 52px; font-size: 1.6rem;">
                    🎉
                </div>
            </div>
        </div>
    </div>

    <!-- Stat 3: Fulan Ne'e -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card bday-stat-card shadow-sm p-3 bg-white h-100 border-start border-4 border-primary">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-bold text-uppercase">Fulan Ne'e ({{ $fulanList[$currentMonth] ?? '' }})</span>
                    <h2 class="fw-bold mb-0 text-primary mt-1">{{ $totalFulanNe }}</h2>
                    <small class="text-muted">Durante fulan atual</small>
                </div>
                <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width: 52px; height: 52px; font-size: 1.6rem;">
                    🗓️
                </div>
            </div>
        </div>
    </div>

    <!-- Stat 4: Fulan Tuirmai -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card bday-stat-card shadow-sm p-3 bg-white h-100 border-start border-4 border-info">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-bold text-uppercase">Fulan Tuirmai ({{ $fulanList[$nextMonth] ?? '' }})</span>
                    <h2 class="fw-bold mb-0 text-info mt-1">{{ $totalFulanTuirmai }}</h2>
                    <small class="text-muted">Prosimu fulan</small>
                </div>
                <div class="rounded-circle bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center" style="width: 52px; height: 52px; font-size: 1.6rem;">
                    🎈
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Search & Filter Card -->
<div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
    <div class="card-body p-3 p-md-4">
        <form method="GET" action="{{ route('loron_moris.index') }}" class="row g-2 align-items-end">
            <input type="hidden" name="tab" id="activeTabInput" value="{{ $activeTab }}">

            <div class="col-12 col-md-4">
                <label class="form-label small fw-bold text-muted mb-1"><i class="bi bi-search me-1"></i>Buka Naran ka Númeru ID</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Naran, ID, ka Kargu..." value="{{ request('search') }}">
                </div>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold text-muted mb-1"><i class="bi bi-diagram-3 me-1"></i>Diresaun Nasionál</label>
                <select name="diresaun_nacional" class="form-select form-select-sm">
                    <option value="">-- Hotu-hotu --</option>
                    @foreach($diresoensList as $dn)
                        <option value="{{ $dn }}" {{ request('diresaun_nacional') == $dn ? 'selected' : '' }}>{{ $dn }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold text-muted mb-1"><i class="bi bi-calendar-month me-1"></i>Filtra Fulan Moris</label>
                <select name="fulan" class="form-select form-select-sm">
                    <option value="">-- Hili Fulan --</option>
                    @foreach($fulanList as $mNum => $mName)
                        <option value="{{ $mNum }}" {{ (request('fulan') == $mNum || $selectedMonth == $mNum) ? 'selected' : '' }}>
                            {{ $mNum }}. {{ $mName }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm w-100 fw-semibold">
                    <i class="bi bi-funnel-fill me-1"></i>Filtra
                </button>
                @if(request()->hasAny(['search', 'diresaun_nacional', 'departamento', 'fulan']))
                    <a href="{{ route('loron_moris.index') }}" class="btn btn-outline-secondary btn-sm" title="Hamoos Filtru">
                        <i class="bi bi-x-circle"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Navigation Tabs -->
<ul class="nav bday-tab-pill nav-pills gap-2 mb-4" id="bdayTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link {{ $activeTab === 'ohin' ? 'active' : '' }}" id="ohin-tab" data-bs-toggle="pill" data-bs-target="#ohin-pane" type="button" role="tab" onclick="setTab('ohin')">
            <span class="me-1">🎂</span> Loron Moris Ohin
            @if($totalOhin > 0)
                <span class="badge bg-danger ms-1">{{ $totalOhin }}</span>
            @endif
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link {{ $activeTab === 'semana' ? 'active' : '' }}" id="semana-tab" data-bs-toggle="pill" data-bs-target="#semana-pane" type="button" role="tab" onclick="setTab('semana')">
            <span class="me-1">🎉</span> Semana Ne'e (7 Loron)
            @if($totalSemana > 0)
                <span class="badge bg-warning text-dark ms-1">{{ $totalSemana }}</span>
            @endif
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link {{ $activeTab === 'fulan' ? 'active' : '' }}" id="fulan-tab" data-bs-toggle="pill" data-bs-target="#fulan-pane" type="button" role="tab" onclick="setTab('fulan')">
            <span class="me-1">🗓️</span> Fulan Ne'e ({{ $fulanList[$currentMonth] ?? '' }})
            <span class="badge bg-secondary ms-1">{{ $totalFulanNe }}</span>
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link {{ $activeTab === 'tuirmai' ? 'active' : '' }}" id="tuirmai-tab" data-bs-toggle="pill" data-bs-target="#tuirmai-pane" type="button" role="tab" onclick="setTab('tuirmai')">
            <span class="me-1">🎈</span> Fulan Tuirmai ({{ $fulanList[$nextMonth] ?? '' }})
            <span class="badge bg-secondary ms-1">{{ $totalFulanTuirmai }}</span>
        </button>
    </li>
    @if($selectedMonth)
    <li class="nav-item" role="presentation">
        <button class="nav-link {{ $activeTab === 'custom' ? 'active' : '' }}" id="custom-tab" data-bs-toggle="pill" data-bs-target="#custom-pane" type="button" role="tab" onclick="setTab('custom')">
            <span class="me-1">🔍</span> Fulan {{ $fulanList[$selectedMonth] ?? '' }}
            <span class="badge bg-info text-dark ms-1">{{ $aniversariosCustom->count() }}</span>
        </button>
    </li>
    @endif
</ul>

<!-- Tab Contents -->
<div class="tab-content" id="bdayTabsContent">

    <!-- ============================================================= -->
    <!-- TAB A: LORON MORIS OHIN                                       -->
    <!-- ============================================================= -->
    <div class="tab-pane fade {{ $activeTab === 'ohin' ? 'show active' : '' }}" id="ohin-pane" role="tabpanel">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-cake2-fill text-danger me-2"></i>Funsionáriu Selebra Aniversáriu Ohin ({{ $today->format('d/m/Y') }})</h5>
            <span class="badge bg-danger fs-6 px-3 py-1">{{ $aniversariosOhin->count() }} Funsionáriu</span>
        </div>

        @if($aniversariosOhin->count() > 0)
            <div class="row g-3">
                @foreach($aniversariosOhin as $func)
                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="card bday-card shadow-sm h-100 border border-danger border-2">
                            <!-- Card Header Ribbon -->
                            <div class="p-3 text-white" style="background: linear-gradient(135deg, #ef4444 0%, #ec4899 100%);">
                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="bday-ribbon-today shadow-sm">
                                        🎂 Selebra Ohin Loron!
                                    </span>
                                    <span class="badge bg-white text-danger fw-bold font-monospace fs-6">
                                        {{ $func->idade_agora }} Tinan
                                    </span>
                                </div>
                            </div>

                            <div class="card-body p-3">
                                <div class="d-flex gap-3 align-items-start mb-3">
                                    <div class="position-relative flex-shrink-0">
                                        @if($func->fotografia && file_exists(public_path($func->fotografia)))
                                            <img src="{{ asset($func->fotografia) }}" alt="{{ $func->naran_kompletu }}" class="bday-avatar-box">
                                        @else
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($func->naran_kompletu) }}&size=128&background=ec4899&color=fff" alt="{{ $func->naran_kompletu }}" class="bday-avatar-box">
                                        @endif
                                        <span class="position-absolute bottom-0 end-0 badge rounded-pill bg-warning text-dark border border-white" style="font-size: 0.75rem;">🎂</span>
                                    </div>

                                    <div class="flex-grow-1 min-w-0">
                                        <h6 class="fw-bold text-dark mb-1 text-truncate" title="{{ $func->naran_kompletu }}">
                                            <a href="{{ route('funcionarios.show', $func->id) }}" class="text-dark text-decoration-none hover-primary">
                                                {{ $func->titlu ? $func->titlu . ' ' : '' }}{{ $func->naran_kompletu }}
                                            </a>
                                        </h6>
                                        <div class="text-primary fw-semibold small mb-1 text-truncate">
                                            <i class="bi bi-briefcase me-1"></i>{{ $func->cargo ?? 'Funsionáriu Públiku' }}
                                        </div>
                                        <div class="text-muted small text-truncate" style="font-size: 0.78rem;">
                                            <i class="bi bi-diagram-3 me-1"></i>{{ $func->diresaun_nacional ?? ($func->diresaun_geral ?? 'Ministério do Interior') }}
                                        </div>
                                        @if($func->departamento)
                                            <div class="text-secondary small text-truncate" style="font-size: 0.75rem;">
                                                <i class="bi bi-diagram-2 me-1"></i>{{ $func->departamento }}
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Date & Details Box -->
                                <div class="p-2 rounded-3 bg-light mb-3" style="font-size: 0.8rem;">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="text-muted"><i class="bi bi-calendar-event me-1"></i>Data Moris:</span>
                                        <strong>{{ $func->data_moris ? $func->data_moris->format('d/m/Y') : '-' }}</strong>
                                    </div>
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="text-muted"><i class="bi bi-balloon me-1"></i>Idade Kompleta:</span>
                                        <strong class="text-danger">{{ $func->idade_agora }} Tinan</strong>
                                    </div>
                                    @if($func->numero_mobile)
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted"><i class="bi bi-telephone me-1"></i>Kontaktu:</span>
                                        <span class="font-monospace text-dark">{{ $func->numero_mobile }}</span>
                                    </div>
                                    @endif
                                </div>

                                <!-- Mensajen Parabéns Box -->
                                <div class="p-2 rounded-3 border border-warning bg-warning bg-opacity-10 mb-3" style="font-size: 0.78rem;">
                                    <div class="fw-bold text-dark mb-1"><i class="bi bi-chat-heart-fill text-danger me-1"></i>Mensajen Parabéns:</div>
                                    <p class="text-muted mb-0 fst-italic">
                                        "PARABÉNS BA LORON MORIS! Ami hato'o parabéns no hakarak atu ita hetan saúde di'ak, kontente, susesu no bensaun iha ita-nia moris no servisu. Feliz Aniversáriu!"
                                    </p>
                                </div>

                                <!-- Action Buttons -->
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-outline-danger btn-sm flex-fill fw-semibold" onclick="openGreetingModal('{{ addslashes($func->naran_kompletu) }}', '{{ $func->idade_agora }}', '{{ $func->data_moris ? $func->data_moris->format('d/m/Y') : '' }}', '{{ $func->numero_mobile }}')">
                                        <i class="bi bi-gift-fill me-1"></i>Hato'o Parabéns
                                    </button>
                                    @if($func->numero_mobile)
                                    <a href="https://api.whatsapp.com/send?phone={{ preg_replace('/[^0-9]/', '', $func->numero_mobile) }}&text={{ urlencode("🎂 PARABÉNS BA LORON MORIS!\n\nPrezadu/a " . $func->naran_kompletu . ",\n\nAmi hato'o parabéns no hakarak atu ita hetan saúde di'ak, kontente, susesu no bensaun iha ita-nia moris no servisu iha Ministério do Interior.\n\nFeliz Aniversáriu ba dala " . $func->idade_agora . " tinan! 🎉🎈") }}" target="_blank" class="btn btn-success btn-sm px-2" title="Fahe via WhatsApp">
                                        <i class="bi bi-whatsapp"></i>
                                    </a>
                                    @endif
                                    <a href="{{ route('funcionarios.show', $func->id) }}" class="btn btn-light btn-sm px-2 text-secondary" title="Haree Perfil">
                                        <i class="bi bi-person-bounding-box"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- Empty state when no birthdays today -->
            <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
                <div class="mb-3" style="font-size: 4rem;">🎈</div>
                <h4 class="fw-bold text-dark mb-2">Ohin la iha funsionáriu ida ne'ebé selebra loron moris.</h4>
                <p class="text-muted mb-4 mx-auto" style="max-width: 500px;">
                    La iha rejistu aniversáriu ba loron ohin (<strong>{{ $today->format('d/m/Y') }}</strong>). Ita-boot bele haree lista aniversáriu durante semana ne'e ka durante fulan ne'e iha tab sira leten.
                </p>
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-primary btn-sm px-3" onclick="setTab('semana')">
                        <i class="bi bi-calendar-week me-1"></i>Haree Semana Ne'e ({{ $totalSemana }})
                    </button>
                    <button type="button" class="btn btn-outline-secondary btn-sm px-3" onclick="setTab('fulan')">
                        <i class="bi bi-calendar-month me-1"></i>Haree Fulan {{ $fulanList[$currentMonth] ?? '' }} ({{ $totalFulanNe }})
                    </button>
                </div>
            </div>
        @endif
    </div>

    <!-- ============================================================= -->
    <!-- TAB B: LORON MORIS IHA SEMANA NE'E (Next 7 Days)              -->
    <!-- ============================================================= -->
    <div class="tab-pane fade {{ $activeTab === 'semana' ? 'show active' : '' }}" id="semana-pane" role="tabpanel">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-calendar2-week-fill text-warning me-2"></i>Loron Moris Durante Loron 7 Tuirmai</h5>
            <span class="badge bg-warning text-dark fs-6 px-3 py-1">{{ $aniversariosSemana->count() }} Funsionáriu</span>
        </div>

        @if($aniversariosSemana->count() > 0)
            <div class="row g-3">
                @foreach($aniversariosSemana as $func)
                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="card bday-card shadow-sm h-100 border">
                            <div class="p-3 bg-light border-bottom d-flex align-items-center justify-content-between">
                                <span class="badge bg-warning text-dark font-monospace fw-bold">
                                    <i class="bi bi-hourglass-split me-1"></i>Falta {{ $func->dias_restante }} {{ $func->dias_restante == 1 ? 'loron' : 'loron' }}
                                </span>
                                <span class="badge bg-secondary font-monospace">
                                    Sei halo {{ $func->idade_aniversariu }} Tinan
                                </span>
                            </div>

                            <div class="card-body p-3">
                                <div class="d-flex gap-3 align-items-start mb-3">
                                    <div class="flex-shrink-0">
                                        @if($func->fotografia && file_exists(public_path($func->fotografia)))
                                            <img src="{{ asset($func->fotografia) }}" alt="{{ $func->naran_kompletu }}" class="bday-avatar-box">
                                        @else
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($func->naran_kompletu) }}&size=128&background=0d6efd&color=fff" alt="{{ $func->naran_kompletu }}" class="bday-avatar-box">
                                        @endif
                                    </div>
                                    <div class="flex-grow-1 min-w-0">
                                        <h6 class="fw-bold text-dark mb-1 text-truncate" title="{{ $func->naran_kompletu }}">
                                            <a href="{{ route('funcionarios.show', $func->id) }}" class="text-dark text-decoration-none hover-primary">
                                                {{ $func->titlu ? $func->titlu . ' ' : '' }}{{ $func->naran_kompletu }}
                                            </a>
                                        </h6>
                                        <div class="text-primary fw-semibold small mb-1 text-truncate">
                                            <i class="bi bi-briefcase me-1"></i>{{ $func->cargo ?? 'Funsionáriu Públiku' }}
                                        </div>
                                        <div class="text-muted small text-truncate" style="font-size: 0.78rem;">
                                            <i class="bi bi-diagram-3 me-1"></i>{{ $func->diresaun_nacional ?? ($func->diresaun_geral ?? 'Ministério do Interior') }}
                                        </div>
                                    </div>
                                </div>

                                <div class="p-2 rounded-3 bg-light mb-3" style="font-size: 0.8rem;">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="text-muted"><i class="bi bi-calendar-event me-1"></i>Data Aniversáriu:</span>
                                        <strong>{{ $func->data_moris ? $func->data_moris->format('d') . ' ' . ($fulanList[(int)$func->data_moris->month] ?? '') : '-' }}</strong>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted"><i class="bi bi-person me-1"></i>Idade Agora:</span>
                                        <span>{{ $func->idade_agora }} Tinan</span>
                                    </div>
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-outline-primary btn-sm flex-fill" onclick="openGreetingModal('{{ addslashes($func->naran_kompletu) }}', '{{ $func->idade_aniversariu }}', '{{ $func->data_moris ? $func->data_moris->format('d/m/Y') : '' }}', '{{ $func->numero_mobile }}')">
                                        <i class="bi bi-chat-heart me-1"></i>Mensajen Parabéns
                                    </button>
                                    @if($func->numero_mobile)
                                    <a href="https://api.whatsapp.com/send?phone={{ preg_replace('/[^0-9]/', '', $func->numero_mobile) }}&text={{ urlencode("🎂 PARABÉNS ANTISIPADU BA LORON MORIS!\n\nPrezadu/a " . $func->naran_kompletu . ",\n\nAmi hato'o parabéns ba ita ne'ebé lakleur sei selebra aniversáriu ba dala " . $func->idade_aniversariu . " tinan!\n\nSaúde di'ak no susesu nafatin! 🎉🎈") }}" target="_blank" class="btn btn-outline-success btn-sm px-2">
                                        <i class="bi bi-whatsapp"></i>
                                    </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
                <i class="bi bi-calendar-x fs-1 text-muted mb-3"></i>
                <h5 class="fw-bold text-dark">La iha funsionáriu ne'ebé selebra aniversáriu durante loron 7 tuirmai.</h5>
                <p class="text-muted mb-0 small">Favor haree tab Fulan Ne'e ka Fulan Tuirmai atu haree lista kompletu.</p>
            </div>
        @endif
    </div>

    <!-- ============================================================= -->
    <!-- TAB C: LORON MORIS IHA FULAN NE'E                             -->
    <!-- ============================================================= -->
    <div class="tab-pane fade {{ $activeTab === 'fulan' ? 'show active' : '' }}" id="fulan-pane" role="tabpanel">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-calendar3 text-primary me-2"></i>Lista Funsionáriu Selebra Aniversáriu iha Fulan {{ $fulanList[$currentMonth] ?? '' }} (Organiza tuir Data)</h5>
            <span class="badge bg-primary fs-6 px-3 py-1">{{ $aniversariosFulan->count() }} Funsionáriu</span>
        </div>

        @if($aniversariosFulan->count() > 0)
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 50px;">Loron</th>
                                <th style="width: 60px;">Foto</th>
                                <th>Naran Kompletu & ID</th>
                                <th>Kargu & Diresaun</th>
                                <th>Data Moris</th>
                                <th>Idade Agora</th>
                                <th>Status</th>
                                <th style="width: 130px;" class="text-center">Asaun</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($aniversariosFulan as $func)
                            @php
                                $isTodayRow = ($func->data_moris->day === (int)$today->day);
                            @endphp
                            <tr class="{{ $isTodayRow ? 'table-warning fw-semibold' : '' }}">
                                <td class="text-center">
                                    <span class="badge {{ $isTodayRow ? 'bg-danger' : 'bg-primary' }} fs-6 px-2 py-1 font-monospace">
                                        {{ str_pad($func->data_moris->day, 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                </td>
                                <td>
                                    @if($func->fotografia && file_exists(public_path($func->fotografia)))
                                        <img src="{{ asset($func->fotografia) }}" alt="{{ $func->naran_kompletu }}" class="rounded-3 object-fit-cover shadow-sm" style="width: 40px; height: 50px;">
                                    @else
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($func->naran_kompletu) }}&size=64&background=6c757d&color=fff" alt="{{ $func->naran_kompletu }}" class="rounded-3 shadow-sm" style="width: 40px; height: 50px;">
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('funcionarios.show', $func->id) }}" class="text-dark text-decoration-none fw-bold hover-primary">
                                        {{ $func->titlu ? $func->titlu . ' ' : '' }}{{ $func->naran_kompletu }}
                                    </a>
                                    <small class="text-muted d-block font-monospace">{{ $func->numero_id }}</small>
                                </td>
                                <td>
                                    <span class="text-dark fw-semibold small d-block">{{ $func->cargo ?? 'Funsionáriu Públiku' }}</span>
                                    <small class="text-muted">{{ $func->diresaun_nacional ?? ($func->diresaun_geral ?? 'MI') }}</small>
                                    @if($func->departamento)
                                        <small class="text-secondary d-block" style="font-size: 0.72rem;">{{ $func->departamento }}</small>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $func->data_moris ? $func->data_moris->format('d/m/Y') : '-' }}</strong>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $func->idade_agora }} Tinan</span>
                                </td>
                                <td>
                                    @if($isTodayRow)
                                        <span class="badge bg-danger animate__animated animate__pulse animate__infinite">🎂 Ohin!</span>
                                    @elseif($func->data_moris->day < (int)$today->day)
                                        <span class="badge bg-light text-muted border">Liu ona</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Falta {{ $func->dias_restante }} loron</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-danger" title="Hato'o Parabéns" onclick="openGreetingModal('{{ addslashes($func->naran_kompletu) }}', '{{ $func->idade_aniversariu }}', '{{ $func->data_moris ? $func->data_moris->format('d/m/Y') : '' }}', '{{ $func->numero_mobile }}')">
                                            <i class="bi bi-gift-fill"></i>
                                        </button>
                                        @if($func->numero_mobile)
                                        <a href="https://api.whatsapp.com/send?phone={{ preg_replace('/[^0-9]/', '', $func->numero_mobile) }}&text={{ urlencode("🎂 PARABÉNS BA LORON MORIS!\n\nPrezadu/a " . $func->naran_kompletu . ",\n\nAmi hato'o parabéns no votus saúde di'ak no susesu nafatin iha servisu!\n\nFeliz Aniversáriu! 🎉🎈") }}" target="_blank" class="btn btn-outline-success" title="WhatsApp">
                                            <i class="bi bi-whatsapp"></i>
                                        </a>
                                        @endif
                                        <a href="{{ route('funcionarios.show', $func->id) }}" class="btn btn-outline-secondary" title="Haree Perfil">
                                            <i class="bi bi-person-fill"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
                <i class="bi bi-calendar-x fs-1 text-muted mb-3"></i>
                <h5 class="fw-bold text-dark">La iha funsionáriu ne'ebé moris iha fulan {{ $fulanList[$currentMonth] ?? '' }}.</h5>
            </div>
        @endif
    </div>

    <!-- ============================================================= -->
    <!-- TAB D: LORON MORIS IHA FULAN TUIRMAI                          -->
    <!-- ============================================================= -->
    <div class="tab-pane fade {{ $activeTab === 'tuirmai' ? 'show active' : '' }}" id="tuirmai-pane" role="tabpanel">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-calendar-plus-fill text-info me-2"></i>Lista Funsionáriu Selebra Aniversáriu iha Fulan Tuirmai: {{ $fulanList[$nextMonth] ?? '' }}</h5>
            <span class="badge bg-info text-dark fs-6 px-3 py-1">{{ $aniversariosTuirmai->count() }} Funsionáriu</span>
        </div>

        @if($aniversariosTuirmai->count() > 0)
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 50px;">Loron</th>
                                <th style="width: 60px;">Foto</th>
                                <th>Naran Kompletu & ID</th>
                                <th>Kargu & Diresaun</th>
                                <th>Data Moris</th>
                                <th>Idade Agora</th>
                                <th>Sei Halo</th>
                                <th style="width: 120px;" class="text-center">Asaun</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($aniversariosTuirmai as $func)
                            <tr>
                                <td class="text-center">
                                    <span class="badge bg-info text-dark fs-6 px-2 py-1 font-monospace">
                                        {{ str_pad($func->data_moris->day, 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                </td>
                                <td>
                                    @if($func->fotografia && file_exists(public_path($func->fotografia)))
                                        <img src="{{ asset($func->fotografia) }}" alt="{{ $func->naran_kompletu }}" class="rounded-3 object-fit-cover shadow-sm" style="width: 40px; height: 50px;">
                                    @else
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($func->naran_kompletu) }}&size=64&background=0dcaf0&color=000" alt="{{ $func->naran_kompletu }}" class="rounded-3 shadow-sm" style="width: 40px; height: 50px;">
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('funcionarios.show', $func->id) }}" class="text-dark text-decoration-none fw-bold hover-primary">
                                        {{ $func->titlu ? $func->titlu . ' ' : '' }}{{ $func->naran_kompletu }}
                                    </a>
                                    <small class="text-muted d-block font-monospace">{{ $func->numero_id }}</small>
                                </td>
                                <td>
                                    <span class="text-dark fw-semibold small d-block">{{ $func->cargo ?? 'Funsionáriu Públiku' }}</span>
                                    <small class="text-muted">{{ $func->diresaun_nacional ?? ($func->diresaun_geral ?? 'MI') }}</small>
                                </td>
                                <td>
                                    <strong>{{ $func->data_moris ? $func->data_moris->format('d/m/Y') : '-' }}</strong>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $func->idade_agora }} Tinan</span>
                                </td>
                                <td>
                                    <span class="badge bg-success font-monospace">{{ $func->idade_aniversariu }} Tinan</span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('funcionarios.show', $func->id) }}" class="btn btn-outline-secondary btn-sm" title="Haree Perfil">
                                        <i class="bi bi-person-fill me-1"></i>Perfil
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
                <i class="bi bi-calendar-x fs-1 text-muted mb-3"></i>
                <h5 class="fw-bold text-dark">La iha funsionáriu ne'ebé moris iha fulan {{ $fulanList[$nextMonth] ?? '' }}.</h5>
            </div>
        @endif
    </div>

    <!-- ============================================================= -->
    <!-- TAB E: CUSTOM MONTH                                           -->
    <!-- ============================================================= -->
    @if($selectedMonth)
    <div class="tab-pane fade {{ $activeTab === 'custom' ? 'show active' : '' }}" id="custom-pane" role="tabpanel">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-calendar-check-fill text-info me-2"></i>Lista Funsionáriu Moris iha Fulan {{ $fulanList[$selectedMonth] ?? '' }}</h5>
            <span class="badge bg-info text-dark fs-6 px-3 py-1">{{ $aniversariosCustom->count() }} Funsionáriu</span>
        </div>

        @if($aniversariosCustom->count() > 0)
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 50px;">Loron</th>
                                <th style="width: 60px;">Foto</th>
                                <th>Naran Kompletu & ID</th>
                                <th>Kargu & Diresaun</th>
                                <th>Data Moris</th>
                                <th>Idade Agora</th>
                                <th style="width: 120px;" class="text-center">Asaun</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($aniversariosCustom as $func)
                            <tr>
                                <td class="text-center">
                                    <span class="badge bg-primary fs-6 px-2 py-1 font-monospace">
                                        {{ str_pad($func->data_moris->day, 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                </td>
                                <td>
                                    @if($func->fotografia && file_exists(public_path($func->fotografia)))
                                        <img src="{{ asset($func->fotografia) }}" alt="{{ $func->naran_kompletu }}" class="rounded-3 object-fit-cover shadow-sm" style="width: 40px; height: 50px;">
                                    @else
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($func->naran_kompletu) }}&size=64&background=6c757d&color=fff" alt="{{ $func->naran_kompletu }}" class="rounded-3 shadow-sm" style="width: 40px; height: 50px;">
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('funcionarios.show', $func->id) }}" class="text-dark text-decoration-none fw-bold hover-primary">
                                        {{ $func->titlu ? $func->titlu . ' ' : '' }}{{ $func->naran_kompletu }}
                                    </a>
                                    <small class="text-muted d-block font-monospace">{{ $func->numero_id }}</small>
                                </td>
                                <td>
                                    <span class="text-dark fw-semibold small d-block">{{ $func->cargo ?? 'Funsionáriu Públiku' }}</span>
                                    <small class="text-muted">{{ $func->diresaun_nacional ?? ($func->diresaun_geral ?? 'MI') }}</small>
                                </td>
                                <td><strong>{{ $func->data_moris ? $func->data_moris->format('d/m/Y') : '-' }}</strong></td>
                                <td><span class="badge bg-light text-dark border">{{ $func->idade_agora }} Tinan</span></td>
                                <td class="text-center">
                                    <a href="{{ route('funcionarios.show', $func->id) }}" class="btn btn-outline-secondary btn-sm">
                                        <i class="bi bi-person-fill me-1"></i>Perfil
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
                <i class="bi bi-calendar-x fs-1 text-muted mb-3"></i>
                <h5 class="fw-bold text-dark">La iha funsionáriu ne'ebé moris iha fulan {{ $fulanList[$selectedMonth] ?? '' }}.</h5>
            </div>
        @endif
    </div>
    @endif

</div>

<!-- Modal Hato'o Parabéns & Kopia Mensajen -->
<div class="modal fade" id="greetingModal" tabindex="-1" aria-labelledby="greetingModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #f43f5e, #8b5cf6);">
                <h5 class="modal-title fw-bold" id="greetingModalLabel">
                    🎂 Hato'o Parabéns ba Loron Moris
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="text-center mb-3">
                    <span class="display-4">🎉</span>
                    <h5 class="fw-bold mb-1 text-dark" id="modalEmployeeName">Naran Funsionáriu</h5>
                    <span class="badge bg-warning text-dark font-monospace fs-6" id="modalEmployeeAge">-- Tinan</span>
                </div>

                <label class="form-label small fw-bold text-muted mb-1"><i class="bi bi-chat-quote-fill me-1 text-primary"></i>Mensajen Parabéns Ofisiál:</label>
                <div class="position-relative mb-3">
                    <textarea id="greetingMessageText" class="form-control font-monospace" rows="6" readonly style="font-size: 0.88rem; background-color: #f8fafc;"></textarea>
                </div>

                <div class="alert alert-success d-none py-2 px-3 small rounded-3" id="copySuccessAlert">
                    <i class="bi bi-check-circle-fill me-1"></i>Mensajen kopiadu tiha ona ba ita-nia clipboard!
                </div>
            </div>
            <div class="modal-footer bg-light p-3 d-flex justify-content-between">
                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">
                    Taka
                </button>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline-primary btn-sm fw-semibold" onclick="copyGreetingText()">
                        <i class="bi bi-clipboard-check me-1"></i>Kopia Mensajen
                    </button>
                    <a href="#" id="modalWhatsappBtn" target="_blank" class="btn btn-success btn-sm fw-semibold">
                        <i class="bi bi-whatsapp me-1"></i>Fahe ba WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function setTab(tabName) {
        const input = document.getElementById('activeTabInput');
        if (input) input.value = tabName;
    }

    function openGreetingModal(name, age, birthDate, mobile) {
        document.getElementById('modalEmployeeName').textContent = name;
        document.getElementById('modalEmployeeAge').textContent = age ? (age + ' Tinan') : '';

        const msg = `🎂 PARABÉNS BA LORON MORIS! 🎉\n\nPrezadu/a ${name},\n\nIha loron espesiál ne'e, ami hato'o parabéns no votus susesu ba ita-boot ne'ebé selebra aniversáriu ba dala ${age} tinan!\n\nAmi hato'o parabéns no hakarak atu ita hetan saúde di'ak, kontente, susesu no bensaun iha ita-nia moris no servisu iha Ministério do Interior (MI).\n\nFeliz Aniversáriu! 🎈✨`;

        document.getElementById('greetingMessageText').value = msg;
        document.getElementById('copySuccessAlert').classList.add('d-none');

        const cleanMobile = (mobile || '').replace(/[^0-9]/g, '');
        let waUrl = `https://api.whatsapp.com/send?text=${encodeURIComponent(msg)}`;
        if (cleanMobile) {
            waUrl = `https://api.whatsapp.com/send?phone=${cleanMobile}&text=${encodeURIComponent(msg)}`;
        }
        document.getElementById('modalWhatsappBtn').href = waUrl;

        const modal = new bootstrap.Modal(document.getElementById('greetingModal'));
        modal.show();
    }

    function copyGreetingText() {
        const copyText = document.getElementById('greetingMessageText');
        copyText.select();
        copyText.setSelectionRange(0, 99999);
        navigator.clipboard.writeText(copyText.value).then(() => {
            const alertBox = document.getElementById('copySuccessAlert');
            alertBox.classList.remove('d-none');
            setTimeout(() => {
                alertBox.classList.add('d-none');
            }, 3000);
        });
    }
</script>
@endsection
