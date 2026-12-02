@extends('layouts.app')

@section('title', 'Painél Prinsipál')
@section('page_title', 'Painél Prinsipál (Dashboard)')

@section('content')
{{-- Birthday Alert Banner (Loron Moris Ohin) --}}
@if(isset($aniversariosOhin) && $aniversariosOhin->count() > 0)
<div class="card border-0 shadow-sm rounded-4 mb-4 text-white overflow-hidden position-relative" style="background: linear-gradient(135deg, #ec4899 0%, #8b5cf6 50%, #3b82f6 100%);">
    <div class="position-absolute top-0 end-0 p-3 opacity-25 d-none d-md-block" style="font-size: 5rem; line-height: 1; pointer-events: none;">
        🎂🎈🎉
    </div>
    <div class="card-body p-3 p-md-4 position-relative">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle bg-white text-danger shadow-sm d-flex align-items-center justify-content-center" style="width: 54px; height: 54px; min-width: 54px; font-size: 1.8rem;">
                    🎂
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-warning text-dark font-monospace fw-bold px-2 py-1"><i class="bi bi-stars me-1"></i>ANIVERSÁRIU OHIN</span>
                        <span class="badge bg-white text-dark font-monospace fw-bold px-2 py-1">{{ $aniversariosOhin->count() }} Funsionáriu</span>
                    </div>
                    <h5 class="fw-bold mb-1 mt-1 text-white">🎂 PARABÉNS BA LORON MORIS! Ohin ita-nia kolega funsionáriu selebra tinan foun ida tan.</h5>
                    <div class="text-white text-opacity-90 small">
                        Kolega sira ne'ebé selebra aniversáriu ohin:
                        @foreach($aniversariosOhin as $idx => $bUser)
                            <strong>{{ $bUser->naran_kompletu }}</strong> ({{ $bUser->idade_atual }} tinan){{ $idx < $aniversariosOhin->count() - 1 ? ', ' : '.' }}
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="ms-auto text-end">
                <a href="{{ route('loron_moris.index') }}" class="btn btn-light text-primary fw-bold px-3 py-2 shadow-sm rounded-3">
                    <i class="bi bi-gift-fill text-danger me-1"></i>Haree & Hato'o Parabéns
                </a>
            </div>
        </div>
    </div>
</div>
@endif

@include('dashboard.partials.estatistiku')

{{-- PAPAN INFORMASAUN DIGITAL (Section Section 4 Requirement) --}}
<div class="card border-0 shadow-sm rounded-4 mb-4 bg-white overflow-hidden">
    <div class="card-header bg-white border-bottom py-3 px-3 px-md-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="d-flex align-items-center gap-2">
            <div class="rounded-circle bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                <i class="bi bi-megaphone-fill fs-5"></i>
            </div>
            <div>
                <h6 class="fw-bold mb-0 text-dark">PAPAN INFORMASAUN DIGITAL</h6>
                <small class="text-muted">Anúnsiu, avizu no komunikadu ofisiál husi Ministériu do Interior</small>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('papan_informasaun.index') }}" class="btn btn-outline-primary btn-sm rounded-3">
                <i class="bi bi-grid-fill me-1"></i> Haree Anúnsiu Hotu
            </a>
            @if(auth()->user()->canManageNotices())
                <a href="{{ route('papan_informasaun.create') }}" class="btn btn-primary btn-sm rounded-3">
                    <i class="bi bi-plus-circle-fill me-1"></i> Publika Foun
                </a>
            @endif
        </div>
    </div>
    <div class="card-body p-3 p-md-4 bg-light bg-opacity-50">
        @if(isset($papanNotices) && $papanNotices->isNotEmpty())
            <div class="row g-3">
                @foreach($papanNotices as $n)
                    @php
                        $cat = $n->category;
                        $isNew = $n->isNewFor(auth()->user());
                    @endphp
                    <div class="col-12 col-md-6 col-xl-3">
                        <div class="card h-100 border-0 shadow-sm rounded-3 p-3 bg-white position-relative {{ $n->importance_level === 'KRÍTIKU' ? 'border-start border-danger border-4' : '' }}">
                            <div class="d-flex align-items-center justify-content-between gap-1 mb-2">
                                @if($cat)
                                    <span class="badge rounded-pill text-truncate" style="background-color: {{ $cat->color }}15; color: {{ $cat->color }}; font-size: 0.7rem; border: 1px solid {{ $cat->color }}30; max-width: 130px;">
                                        <i class="{{ $cat->icon }} me-1"></i>{{ $cat->name }}
                                    </span>
                                @endif
                                <span class="badge rounded-pill {{ $n->importance_badge_class }}" style="font-size: 0.68rem;">
                                    {{ $n->importance_level }}
                                </span>
                            </div>

                            @if($isNew)
                                <span class="badge bg-danger rounded-pill position-absolute top-0 end-0 m-2" style="font-size: 0.65rem;">FOUN</span>
                            @endif

                            <h6 class="fw-bold mb-1 text-truncate" title="{{ $n->titulo }}">
                                <a href="{{ route('papan_informasaun.show', $n->id) }}" class="text-dark text-decoration-none hover-primary">
                                    {{ $n->titulo }}
                                </a>
                            </h6>

                            <p class="text-muted small mb-2 flex-grow-1" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; font-size: 0.8rem;">
                                {{ $n->resumo ?: Str::limit(strip_tags($n->konteudu), 80) }}
                            </p>

                            <div class="d-flex align-items-center justify-content-between pt-2 border-top text-muted" style="font-size: 0.72rem;">
                                <span><i class="bi bi-calendar3 me-1"></i>{{ $n->data_publikasaun ? $n->data_publikasaun->format('d/m') : $n->created_at->format('d/m') }}</span>
                                <div class="d-flex gap-1">
                                    @if($n->attachments->isNotEmpty())
                                        <a href="{{ route('papan_informasaun.download', $n->attachments->first()->id) }}" class="btn btn-sm btn-light border py-0 px-1 text-primary" title="Download Aneksu">
                                            <i class="bi bi-download"></i>
                                        </a>
                                    @endif
                                    <a href="{{ route('papan_informasaun.show', $n->id) }}" class="btn btn-sm btn-outline-primary py-0 px-2 fw-semibold" style="font-size: 0.72rem;">
                                        Lee
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-4 text-muted small">
                <i class="bi bi-megaphone fs-3 d-block text-secondary mb-2"></i>
                Seidauk iha anúnsiu ka avizu foun iha Papan Informasaun.
            </div>
        @endif
    </div>
</div>

<!-- Quick Actions & Legal Info -->
<div class="row g-3">
    <!-- Quick Actions Card -->
    <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm rounded-3 mb-3 bg-white p-3 h-100">
            <h6 class="fw-bold mb-3 text-dark"><i class="bi bi-lightning-charge-fill text-warning me-2"></i>Asaun Lais (Akses Cepat)</h6>
            <div class="d-grid gap-2">
                @if(auth()->user()->isAdmin())
                <a href="{{ route('funcionarios.create') }}" class="btn btn-outline-primary text-start">
                    <i class="bi bi-person-plus-fill me-2"></i>Rejistu Funsionáriu Foun
                </a>
                @endif
                <a href="{{ route('estrutura.index') }}" class="btn btn-outline-warning text-dark text-start">
                    <i class="bi bi-diagram-3-fill me-2 text-warning"></i>Bagan Estrutura Organizasaun
                </a>
                <a href="{{ route('relatorios.index') }}" class="btn btn-outline-success text-start">
                    <i class="bi bi-file-earmark-spreadsheet-fill me-2"></i>Esporta Relatóriu (PDF & Excel)
                </a>
                <a href="{{ route('arquivos.index') }}" class="btn btn-outline-secondary text-start">
                    <i class="bi bi-file-earmark-pdf-fill me-2"></i>Haree Dekretu-Lei & Arkivu
                </a>
                @if(auth()->user()->isSuperAdmin())
                <a href="{{ route('users.index') }}" class="btn btn-outline-danger text-start">
                    <i class="bi bi-person-gear me-2"></i>Konfigura Konta Utilizador
                </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Legal Documents Card -->
    <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm rounded-3 bg-white p-3 h-100">
            <h6 class="fw-bold mb-3 text-dark"><i class="bi bi-journal-bookmark-fill text-danger me-2"></i>Baze Legál & Regulamentu</h6>
            <div class="list-group list-group-flush small">
                @foreach($recentLegais as $leg)
                <div class="list-group-item px-0 py-2">
                    <div class="fw-semibold text-dark" style="font-size: 0.85rem;">{{ $leg->caption }}</div>
                    <small class="text-muted"><i class="bi bi-calendar3 me-1"></i>Registo: {{ $leg->data_registo ? $leg->data_registo->format('d/m/Y') : 'Ofisiál' }}</small>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
@include('dashboard.partials.estatistiku_scripts')
@endsection
