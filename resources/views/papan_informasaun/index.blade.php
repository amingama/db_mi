@extends('layouts.app')

@section('page_title', 'Papan Informasaun Digital')

@section('content')
<style>
    .notice-card {
        border: none;
        border-radius: 14px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        background: #ffffff;
        display: flex;
        flex-direction: column;
        height: 100%;
        overflow: hidden;
    }
    .notice-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }
    .notice-banner-img {
        width: 100%;
        height: 160px;
        object-fit: cover;
    }
    .badge-foun-pulse {
        animation: pulseAnimation 2s infinite;
    }
    @keyframes pulseAnimation {
        0% { transform: scale(0.96); box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7); }
        70% { transform: scale(1.04); box-shadow: 0 0 0 8px rgba(220, 53, 69, 0); }
        100% { transform: scale(0.96); box-shadow: 0 0 0 0 rgba(220, 53, 69, 0); }
    }
    .badge-kritiku-glow {
        box-shadow: 0 0 10px rgba(220, 53, 69, 0.5);
    }
    .cat-pill {
        border-radius: 20px;
        font-size: 0.82rem;
        font-weight: 500;
        padding: 6px 14px;
        text-decoration: none;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #f8f9fa;
        color: #495057;
        border: 1px solid #e9ecef;
    }
    .cat-pill.active, .cat-pill:hover {
        background: #0b3c68;
        color: #ffffff;
        border-color: #0b3c68;
    }
</style>

<div class="container-fluid px-0">
    <!-- Top Header & Actions -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1 d-flex align-items-center gap-2">
                <i class="bi bi-megaphone-fill text-warning"></i>
                PAPAN INFORMASAUN DIGITAL
            </h4>
            <p class="text-muted small mb-0">
                Fatin ofisiál ba anúnsiu, avizu, komunikadu, reuniaun no atividade sira iha Ministériu do Interior.
            </p>
        </div>

        @if(auth()->user()->canManageNotices())
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('papan_informasaun.create') }}" class="btn btn-primary shadow-sm fw-semibold">
                    <i class="bi bi-plus-circle-fill me-1"></i> Publika Informasaun Foun
                </a>
            </div>
        @endif
    </div>

    <!-- Alert / Flash Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- 4 Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card card-stat p-3 bg-white h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">Anúnsiu Ativu</span>
                        <h3 class="fw-bold mb-0 text-primary mt-1">{{ number_format($totalAtivu) }}</h3>
                        <small class="text-success"><i class="bi bi-broadcast me-1"></i>Publika daudaun</small>
                    </div>
                    <div class="icon-box bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-megaphone-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card card-stat p-3 bg-white h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">Foun ba Ha'u</span>
                        <h3 class="fw-bold mb-0 text-danger mt-1">{{ number_format($totalFoun) }}</h3>
                        <small class="text-muted"><i class="bi bi-envelope-open me-1"></i>Seidauk lee</small>
                    </div>
                    <div class="icon-box bg-danger bg-opacity-10 text-danger">
                        <i class="bi bi-bell-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card card-stat p-3 bg-white h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">Urjente & Krítiku</span>
                        <h3 class="fw-bold mb-0 text-warning mt-1">{{ number_format($totalUrgenteKritiku) }}</h3>
                        <small class="text-danger fw-semibold"><i class="bi bi-exclamation-octagon-fill me-1"></i>Presiza atensaun</small>
                    </div>
                    <div class="icon-box bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-shield-exclamation"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card card-stat p-3 bg-white h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">Arkivadu</span>
                        <h3 class="fw-bold mb-0 text-secondary mt-1">{{ number_format($totalArkivadu) }}</h3>
                        <small class="text-muted"><i class="bi bi-archive-fill me-1"></i>Validade remata</small>
                    </div>
                    <div class="icon-box bg-secondary bg-opacity-10 text-secondary">
                        <i class="bi bi-folder-check"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Bar Card -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white p-3 p-md-4">
        <!-- Status Tabs -->
        <ul class="nav nav-pills mb-3 border-bottom pb-2">
            <li class="nav-item">
                <a class="nav-link {{ $statusFilter === 'ativu' ? 'active' : '' }} py-1 px-3 fw-semibold small" href="{{ route('papan_informasaun.index', array_merge(request()->query(), ['status' => 'ativu'])) }}">
                    <i class="bi bi-check-circle-fill me-1"></i> Ativu & Válidu
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $statusFilter === 'foun' ? 'active' : '' }} py-1 px-3 fw-semibold small" href="{{ route('papan_informasaun.index', array_merge(request()->query(), ['status' => 'foun'])) }}">
                    <i class="bi bi-sparkles me-1"></i> Seidauk Lee (Foun)
                    @if($totalFoun > 0)
                        <span class="badge bg-danger rounded-pill ms-1">{{ $totalFoun }}</span>
                    @endif
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $statusFilter === 'arkivu' ? 'active' : '' }} py-1 px-3 fw-semibold small" href="{{ route('papan_informasaun.index', array_merge(request()->query(), ['status' => 'arkivu'])) }}">
                    <i class="bi bi-archive me-1"></i> Validade Remata (Arkivu)
                </a>
            </li>
            @if(auth()->user()->canManageNotices())
            <li class="nav-item">
                <a class="nav-link {{ $statusFilter === 'rascunhu' ? 'active' : '' }} py-1 px-3 fw-semibold small" href="{{ route('papan_informasaun.index', array_merge(request()->query(), ['status' => 'rascunhu'])) }}">
                    <i class="bi bi-pencil-square me-1"></i> Rascunhu (Draft)
                </a>
            </li>
            @endif
        </ul>

        <!-- Search & Filter Controls -->
        <form action="{{ route('papan_informasaun.index') }}" method="GET" class="row g-2 align-items-center">
            <input type="hidden" name="status" value="{{ $statusFilter }}">

            <!-- Search input -->
            <div class="col-12 col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control bg-light border-start-0" placeholder="Buka tuir títulu, konteúdu, autor...">
                </div>
            </div>

            <!-- Category Filter -->
            <div class="col-6 col-md-3">
                <select name="categoria" class="form-select bg-light" onchange="this.form.submit()">
                    <option value="">-- Kategoria Hotu --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('categoria') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }} ({{ $cat->active_count }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Importance Level Filter -->
            <div class="col-6 col-md-3">
                <select name="importance" class="form-select bg-light" onchange="this.form.submit()">
                    <option value="">-- Nivel Importánsia --</option>
                    <option value="NORMAL" {{ request('importance') === 'NORMAL' ? 'selected' : '' }}>🔵 Normal</option>
                    <option value="IMPORTANTE" {{ request('importance') === 'IMPORTANTE' ? 'selected' : '' }}>🟡 Importante</option>
                    <option value="URJENTE" {{ request('importance') === 'URJENTE' ? 'selected' : '' }}>🟠 Urjente</option>
                    <option value="KRÍTIKU" {{ request('importance') === 'KRÍTIKU' ? 'selected' : '' }}>🔴 Krítiku</option>
                </select>
            </div>

            <!-- Buttons -->
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1">
                    <i class="bi bi-filter"></i> Filtra
                </button>
                @if(request()->hasAny(['search', 'categoria', 'importance', 'departamentu']))
                    <a href="{{ route('papan_informasaun.index', ['status' => $statusFilter]) }}" class="btn btn-outline-secondary" title="Hamoos Filtru">
                        <i class="bi bi-x-circle"></i>
                    </a>
                @endif
            </div>
        </form>

        <!-- Categories Pill Bar -->
        <div class="d-flex flex-wrap gap-2 mt-3 pt-3 border-top">
            <a href="{{ route('papan_informasaun.index', ['status' => $statusFilter]) }}" 
               class="cat-pill {{ empty(request('categoria')) ? 'active' : '' }}">
                <i class="bi bi-grid-fill"></i> Hotu-hotu
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('papan_informasaun.index', ['status' => $statusFilter, 'categoria' => $cat->id]) }}" 
                   class="cat-pill {{ request('categoria') == $cat->id ? 'active' : '' }}">
                    <i class="{{ $cat->icon }}" style="color: {{ request('categoria') == $cat->id ? '#fff' : $cat->color }};"></i>
                    {{ $cat->name }}
                    <span class="badge bg-secondary rounded-pill ms-1" style="font-size: 0.65rem;">{{ $cat->active_count }}</span>
                </a>
            @endforeach
        </div>
    </div>

    <!-- Notices Grid -->
    <div class="row g-4 mb-4">
        @forelse($notices as $notice)
            @php
                $isNew = $notice->isNewFor(auth()->user());
                $isExpired = $notice->isExpired();
                $cat = $notice->category;
            @endphp
            <div class="col-12 col-md-6 col-xl-4">
                <div class="notice-card position-relative {{ $notice->importance_level === 'KRÍTIKU' ? 'border border-danger border-2' : '' }}">
                    
                    <!-- Pinned Indicator -->
                    @if($notice->is_pinned)
                        <div class="position-absolute top-0 end-0 m-2 z-2">
                            <span class="badge bg-warning text-dark shadow-sm">
                                <i class="bi bi-pin-angle-fill me-1"></i>Fixado
                            </span>
                        </div>
                    @endif

                    <!-- Banner / Image (if any) -->
                    @if($notice->featured_image && file_exists(public_path($notice->featured_image)))
                        <a href="{{ route('papan_informasaun.show', $notice->id) }}">
                            <img src="{{ asset($notice->featured_image) }}" alt="{{ $notice->titulo }}" class="notice-banner-img">
                        </a>
                    @endif

                    <div class="p-3 p-md-4 d-flex flex-column flex-grow-1">
                        <!-- Card Header Badges -->
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                            <!-- Category Badge -->
                            @if($cat)
                                <span class="badge rounded-pill" style="background-color: {{ $cat->color }}20; color: {{ $cat->color }}; border: 1px solid {{ $cat->color }}40;">
                                    <i class="{{ $cat->icon }} me-1"></i>{{ $cat->name }}
                                </span>
                            @endif

                            <!-- Importance Badge -->
                            <span class="badge rounded-pill {{ $notice->importance_badge_class }} {{ $notice->importance_level === 'KRÍTIKU' ? 'badge-kritiku-glow' : '' }}">
                                <i class="{{ $notice->importance_icon }} me-1"></i>{{ $notice->importance_level }}
                            </span>

                            <!-- FOUN (New) indicator badge -->
                            @if($isNew)
                                <span class="badge rounded-pill bg-danger text-white badge-foun-pulse fw-bold">
                                    <i class="bi bi-sparkles me-1"></i>FOUN
                                </span>
                            @endif

                            <!-- Expired Badge -->
                            @if($isExpired)
                                <span class="badge rounded-pill bg-secondary text-white">
                                    <i class="bi bi-clock-history me-1"></i>Remata ona
                                </span>
                            @endif
                        </div>

                        <!-- Notice Title -->
                        <h5 class="fw-bold mb-2">
                            <a href="{{ route('papan_informasaun.show', $notice->id) }}" class="text-decoration-none text-dark hover-primary line-clamp-2" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                {{ $notice->titulo }}
                            </a>
                        </h5>

                        <!-- Notice Summary Excerpt -->
                        <p class="text-muted small mb-3 flex-grow-1" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.5;">
                            {{ $notice->resumo ?: Str::limit(strip_tags($notice->konteudu), 140) }}
                        </p>

                        <!-- Meta Info (Author, Dept, Date) -->
                        <div class="pt-2 border-top small text-muted mb-3">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <span class="text-truncate" style="max-width: 170px;" title="{{ $notice->autor_naran }}">
                                    <i class="bi bi-person-fill text-secondary me-1"></i>{{ $notice->autor_naran }}
                                </span>
                                <span>
                                    <i class="bi bi-calendar3 text-secondary me-1"></i>{{ $notice->data_publikasaun ? $notice->data_publikasaun->format('d/m/Y') : $notice->created_at->format('d/m/Y') }}
                                </span>
                            </div>

                            @if($notice->departamentu)
                                <div class="text-truncate text-secondary mb-1" style="font-size: 0.75rem;" title="{{ $notice->departamentu }}">
                                    <i class="bi bi-building me-1"></i>{{ $notice->departamentu }}
                                </div>
                            @endif

                            @if($notice->data_remata_validade)
                                <div class="text-danger small" style="font-size: 0.75rem;">
                                    <i class="bi bi-hourglass-split me-1"></i>Válidu to'o: {{ $notice->data_remata_validade->format('d/m/Y') }}
                                </div>
                            @endif
                        </div>

                        <!-- Card Footer Buttons -->
                        <div class="d-flex align-items-center justify-content-between gap-2 mt-auto">
                            <a href="{{ route('papan_informasaun.show', $notice->id) }}" class="btn btn-outline-primary btn-sm rounded-3 fw-semibold flex-grow-1">
                                <i class="bi bi-book-half me-1"></i> LEE INFORMASAUN
                            </a>

                            @if($notice->attachments->isNotEmpty())
                                @php $firstAtt = $notice->attachments->first(); @endphp
                                <a href="{{ route('papan_informasaun.download', $firstAtt->id) }}" class="btn btn-light btn-sm border rounded-3" title="Download: {{ $firstAtt->file_name }} ({{ $notice->attachments->count() }} arkivu)">
                                    <i class="bi bi-download text-primary"></i>
                                    @if($notice->attachments->count() > 1)
                                        <span class="badge bg-secondary rounded-pill" style="font-size: 0.65rem;">{{ $notice->attachments->count() }}</span>
                                    @endif
                                </a>
                            @endif

                            @if(auth()->user()->isAdmin() || $notice->user_id === auth()->user()->id)
                                <div class="dropdown">
                                    <button class="btn btn-light btn-sm border rounded-3" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 small">
                                        <li>
                                            <a class="dropdown-item py-1" href="{{ route('papan_informasaun.edit', $notice->id) }}">
                                                <i class="bi bi-pencil-square text-primary me-2"></i>Edita Informasaun
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider my-1"></li>
                                        <li>
                                            <form action="{{ route('papan_informasaun.destroy', $notice->id) }}" method="POST" onsubmit="return confirm('Tebes atu hamoos anúnsiu ida-ne\'e?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item py-1 text-danger">
                                                    <i class="bi bi-trash3-fill me-2"></i>Hamoos
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            @endif
                        </div>

                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
                    <i class="bi bi-megaphone fs-1 text-secondary mb-3"></i>
                    <h5 class="fw-bold text-dark">La iha informasaun ne'ebé disponivel</h5>
                    <p class="text-muted small mb-3">
                        La hetan anúnsiu ka avizu ruma ne'ebé tuir kritériu peskiza ka filtru ne'ebé ita-boot hili.
                    </p>
                    <div>
                        <a href="{{ route('papan_informasaun.index') }}" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-arrow-clockwise me-1"></i> Reset Filtru Hotu
                        </a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center">
        {{ $notices->links() }}
    </div>
</div>
@endsection
