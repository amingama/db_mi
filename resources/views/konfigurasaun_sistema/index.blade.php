@extends('layouts.app')

@section('title', 'Sentru Kontrolu Konfigurasaun Sistema - Ministério do Interior')
@section('page_title', 'Sentru Kontrolu Konfigurasaun Sistema')

@section('content')
<div class="container-fluid px-0 px-md-2">
    <!-- Breadcrumb & Header Title -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Konfigurasaun Sistema</li>
                </ol>
            </nav>
            <h3 class="fw-bold text-dark mb-1">
                <i class="bi bi-gear-wide-connected text-primary me-2"></i>Sentru Kontrolu Prinsipál Sistema
            </h3>
            <p class="text-muted small mb-0">
                Painél sentralizadu ba jestaun, identidade visual, seguransa, templates no konfigurasaun jerál aplikasaun.
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('konfigurasaun_sistema.index', ['tab' => 'sistema_info']) }}" class="btn btn-outline-info rounded-pill px-3 shadow-sm btn-sm">
                <i class="bi bi-cpu-fill me-1"></i>Status Servidor
            </a>
            <a href="{{ route('konfigurasaun_sistema.index', ['tab' => 'backup']) }}" class="btn btn-dark rounded-pill px-3 shadow-sm btn-sm">
                <i class="bi bi-database-fill-gear me-1"></i>Backup Base de Dadus
            </a>
        </div>
    </div>

    <!-- Layout: Left Sidebar Nav (16 Submenus) & Right Content Tab Panel -->
    <div class="row g-4">
        <!-- Left: Vertical Submenu Navigator -->
        <div class="col-lg-3 col-xl-3">
            <div class="card border-0 rounded-4 shadow-sm overflow-hidden sticky-top" style="top: 80px; z-index: 10;">
                <div class="card-header bg-primary bg-gradient text-white py-3 px-3 border-0">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-sliders2 fs-5"></i>
                        <div>
                            <h6 class="mb-0 fw-bold">Menu Konfigurasaun</h6>
                            <small class="text-white-50" style="font-size: 0.72rem;">16 Módulu Kontrolu Disponivel</small>
                        </div>
                    </div>
                </div>
                <div class="list-group list-group-flush p-2" id="configNavList" style="max-height: calc(100vh - 180px); overflow-y: auto;">
                    @foreach($submenus as $key => $sub)
                        @php
                            $isActive = ($activeTab === $key);
                        @endphp
                        <a href="{{ route('konfigurasaun_sistema.index', ['tab' => $key]) }}"
                           class="list-group-item list-group-item-action d-flex align-items-center justify-content-between rounded-3 py-2 px-3 mb-1 border-0 transition-all {{ $isActive ? 'bg-primary text-white fw-bold shadow-sm' : 'text-dark' }}">
                            <div class="d-flex align-items-center gap-2 text-truncate">
                                <i class="bi {{ $sub['icon'] }} {{ $isActive ? 'text-white' : 'text-' . $sub['color'] }} fs-6"></i>
                                <span class="small text-truncate" style="font-size: 0.85rem;">{{ $sub['title'] }}</span>
                            </div>
                            <span class="badge {{ $isActive ? 'bg-white text-primary' : 'bg-light text-muted border' }} rounded-pill" style="font-size: 0.65rem;">
                                {{ $loop->iteration }}
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Right: Dynamic Active Submenu Tab Content -->
        <div class="col-lg-9 col-xl-9">
            <div class="card border-0 rounded-4 shadow-sm">
                <!-- Tab Header Banner -->
                @php
                    $curSub = $submenus[$activeTab] ?? $submenus['jeral'];
                @endphp
                <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-3">
                        <div class="p-2 rounded-3 bg-{{ $curSub['color'] }} bg-opacity-10 text-{{ $curSub['color'] }}">
                            <i class="bi {{ $curSub['icon'] }} fs-4"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0 text-dark">{{ $curSub['title'] }}</h5>
                            <small class="text-muted">{{ $curSub['en_title'] }} &bull; Kontrolu sentrál ba Super Admin</small>
                        </div>
                    </div>
                    <div>
                        <span class="badge bg-{{ $curSub['color'] }} bg-opacity-10 text-{{ $curSub['color'] }} border border-{{ $curSub['color'] }} rounded-pill px-3 py-2 font-monospace small">
                            Módulu: {{ strtoupper($activeTab) }}
                        </span>
                    </div>
                </div>

                <div class="card-body p-4">
                    @includeIf('konfigurasaun_sistema.partials.' . $activeTab, [
                        'settings' => $groupedSettings,
                        'tab' => $activeTab,
                        'extraData' => $extraData ?? []
                    ])
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
