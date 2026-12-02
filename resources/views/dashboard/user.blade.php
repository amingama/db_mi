@extends('layouts.app')

@section('title', 'Painél Funsionáriu')
@section('page_title', 'Painél Funsionáriu (Portal Pessoál)')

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

{{-- PAPAN INFORMASAUN DIGITAL (Ba Funsionáriu Sira) --}}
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
        <div>
            <a href="{{ route('papan_informasaun.index') }}" class="btn btn-outline-primary btn-sm rounded-3">
                <i class="bi bi-grid-fill me-1"></i> Haree Anúnsiu Hotu
            </a>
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

@if(!$funcionario)
    <div class="alert alert-warning border-0 shadow-sm rounded-3 p-4">
        <div class="d-flex align-items-center">
            <i class="bi bi-exclamation-triangle-fill fs-2 text-warning me-3"></i>
            <div>
                <h5 class="fw-bold mb-1">Konta Seidauk Liga ho Dadus Funsionáriu</h5>
                <p class="mb-0 text-muted">
                    Ita-boot nia konta utilizador (<strong>{{ auth()->user()->username }}</strong>) seidauk iha ligasaun ho númeru funsionáriu ne'ebé válidu (Employee ID: <code>{{ auth()->user()->employee_id ?: 'Vazio' }}</code>).
                    Favor kontaktu Administrador DNRH atu halo atualizasaun ba ita-nia konta.
                </p>
            </div>
        </div>
    </div>
@else
    <!-- Profile Completion Banner (Matching requested UI) -->
    @php $comp = $funcionario->getProfileCompletion(); @endphp
    <div class="card border-0 shadow-sm rounded-4 mb-4" style="background-color: #ecfdf5; border: 1px solid #a7f3d0 !important;">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-white p-2 shadow-sm d-flex align-items-center justify-content-center border border-success border-opacity-25" style="width: 48px; height: 48px; min-width: 48px;">
                        <i class="bi bi-unlock-fill text-success fs-4"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1 text-dark" style="font-size: 1.1rem;">Perfil administrativu — edit pessoal disponível.</h5>
                        <div class="text-secondary small">Admin no Super Admin la sujeitu ba konfigurasaun global edit perfil.</div>
                    </div>
                </div>
                <div class="text-end ms-auto">
                    <div class="display-6 fw-bold text-dark lh-1" style="font-size: 2.3rem;">{{ $comp['percentage'] }}%</div>
                    <small class="fw-semibold {{ $comp['is_complete'] ? 'text-success' : 'text-danger' }} d-block mt-1">
                        {{ $comp['is_complete'] ? 'Kompletu 100%' : 'Seidauk Kompletu' }}
                    </small>
                </div>
            </div>

            <!-- Progress Bar -->
            <div class="progress mt-3" style="height: 8px; border-radius: 4px; background-color: rgba(16, 185, 129, 0.2);">
                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $comp['percentage'] }}%;" aria-valuenow="{{ $comp['percentage'] }}" aria-valuemin="0" aria-valuemax="100"></div>
            </div>

            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-2 pt-1">
                <div class="small text-muted">
                    <i class="bi bi-check2-circle text-success me-1"></i>
                    <strong class="text-dark">{{ $comp['filled'] }}</strong> husi <strong class="text-dark">{{ $comp['total'] }}</strong> kampu mak prenxe ona.
                </div>
                @if(!$comp['is_complete'])
                    <button type="button" class="btn btn-sm btn-outline-success py-0 px-2 shadow-none" data-bs-toggle="collapse" data-bs-target="#userMissingFieldsBox" style="font-size: 0.78rem;">
                        <i class="bi bi-list-check me-1"></i>Haree Kampu Mamuk ({{ count($comp['missing']) }})
                    </button>
                @endif
            </div>

            @if(!$comp['is_complete'])
            <div class="collapse mt-2" id="userMissingFieldsBox">
                <div class="card card-body bg-white border border-success border-opacity-25 p-3 rounded-3 shadow-none">
                    <span class="small fw-bold text-secondary mb-2 d-block">
                        <i class="bi bi-info-circle me-1"></i>Kampu sira ne'ebé seidauk prenxe:
                    </span>
                    <div class="d-flex flex-wrap gap-1">
                        @foreach($comp['missing'] as $mKey => $mLabel)
                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 py-1 px-2" style="font-size: 0.75rem;">
                                <i class="bi bi-exclamation-circle me-1"></i>{{ $mLabel }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Employee Welcome Header Card -->
    <div class="card border-0 shadow-sm rounded-3 mb-4 bg-white p-4">
        <div class="row align-items-center">
            <div class="col-12 col-md-auto text-center mb-3 mb-md-0">
                <div class="position-relative d-inline-block">
                    @if($funcionario->fotografia && file_exists(public_path($funcionario->fotografia)))
                        <img src="{{ asset($funcionario->fotografia) }}" alt="{{ $funcionario->naran_kompletu }}" class="rounded-circle object-fit-cover shadow-sm border border-2 border-white" style="width: 100px; height: 100px;">
                    @else
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 100px; height: 100px; font-size: 3rem;">
                            <i class="bi {{ $funcionario->sexo === 'MANE' ? 'bi-person-fill' : 'bi-person-heart' }}"></i>
                        </div>
                    @endif
                    <span class="position-absolute bottom-0 end-0 badge rounded-pill {{ $funcionario->status_servisu === 'Ativu' ? 'bg-success' : 'bg-warning text-dark' }} p-2 border border-2 border-white">
                        <i class="bi {{ $funcionario->status_servisu === 'Ativu' ? 'bi-check-circle-fill' : 'bi-exclamation-circle-fill' }}"></i>
                    </span>
                </div>
            </div>

            <div class="col-12 col-md">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                    <h4 class="fw-bold mb-0 text-dark">{{ $funcionario->titlu ? $funcionario->titlu . ' ' : '' }}{{ $funcionario->naran_kompletu }}</h4>
                    <span class="badge bg-secondary font-monospace fs-6">{{ $funcionario->numero_id }}</span>
                    <span class="badge {{ $funcionario->status_servisu === 'Ativu' ? 'bg-success' : 'bg-warning text-dark' }}">{{ $funcionario->status_servisu }}</span>
                    <span class="badge bg-light text-primary border border-primary">{{ $funcionario->klasifikasaun_servisu ?? ($funcionario->categoria ?? 'Carreira Geral') }}</span>
                </div>

                <div class="text-primary fw-semibold mb-2" style="font-size: 1.05rem;">
                    <i class="bi bi-briefcase-fill me-1"></i>{{ $funcionario->cargo ?? 'Funsionáriu Públiku' }}
                    <span class="text-muted fw-normal">| {{ $funcionario->diresaun_nacional ?? 'Ministério do Interior' }}</span>
                    @if($funcionario->departamento)
                        <br><small class="text-secondary fw-normal"><i class="bi bi-diagram-2 me-1"></i>{{ $funcionario->departamento }}</small>
                    @endif
                </div>

                <div class="d-flex flex-wrap gap-3 text-muted small">
                    <span><i class="bi bi-building me-1 text-secondary"></i>Fatin Servisu: <strong>{{ $funcionario->fatin_servisu ?? 'Nasionál' }} ({{ $funcionario->distrito_servisu ?? 'Díli' }})</strong></span>
                    @if($funcionario->lokalizasaun_edifisiu)
                        <span><i class="bi bi-geo-alt-fill me-1 text-info"></i>Edifísiu: <strong>{{ $funcionario->lokalizasaun_edifisiu }}</strong></span>
                    @endif
                    <span><i class="bi bi-award me-1 text-secondary"></i>Relasaun Jurídiku: <strong>{{ $funcionario->relasaun_juridiku ?? '-' }}</strong></span>
                    <span><i class="bi bi-clock-history me-1 text-secondary"></i>Durasaun: <strong>{{ $funcionario->tinan_servisu ?? ($funcionario->data_comesa_servisu ? \Carbon\Carbon::parse($funcionario->data_comesa_servisu)->diffInYears(now()) : '-') }} Tinan</strong></span>
                </div>
            </div>

            <div class="col-12 col-lg-auto text-center text-lg-end mt-3 mt-lg-0">
                <div class="d-flex flex-column gap-2">
                    <a href="{{ route('funcionarios.show', $funcionario->id) }}" class="btn btn-primary btn-sm shadow-sm">
                        <i class="bi bi-person-vcard me-1"></i>Haree Perfil Kompletu
                    </a>
                    <a href="{{ route('estrutura.index') }}" class="btn btn-outline-warning text-dark btn-sm shadow-sm">
                        <i class="bi bi-diagram-3-fill me-1 text-warning"></i>Estrutura Organizasaun
                    </a>
                    <a href="{{ route('relatorios.ficha', $funcionario->id) }}" target="_blank" class="btn btn-outline-danger btn-sm shadow-sm">
                        <i class="bi bi-file-earmark-pdf-fill me-1"></i>Ficha Biográfica (PDF)
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- 4 Core Metric Cards (Employee's Own Data) -->
    <div class="row g-3 mb-4">
        <!-- Metric 1: Total Vencimentu por Mês -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card card-stat p-3 bg-white h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">Total Vencimentu / Mês</span>
                        <h3 class="fw-bold mb-0 text-success mt-1">${{ number_format((float)($funcionario->total_vencimento ?? 0), 2) }}</h3>
                        <small class="text-muted">Saláriu Baze: <strong>${{ number_format((float)($funcionario->vencimento_salario ?? 0), 2) }}</strong></small>
                    </div>
                    <div class="icon-box bg-success bg-opacity-10 text-success">
                        <i class="bi bi-cash-coin"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Metric 2: Taca (Taxa Rendimentu) -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card card-stat p-3 bg-white h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">Taca / Taxa</span>
                        <h3 class="fw-bold mb-0 text-warning mt-1">${{ number_format((float)($funcionario->taca ?? 0), 2) }}</h3>
                        <small class="text-muted">10% se Total &gt; $500</small>
                    </div>
                    <div class="icon-box bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-percent"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Metric 3: Seguransa Sosiál -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card card-stat p-3 bg-white h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">Seguransa Sosiál</span>
                        <h3 class="fw-bold mb-0 text-info mt-1">${{ number_format((float)($funcionario->seguranca_social ?? 0), 2) }}</h3>
                        <small class="text-muted">4% × Total Vencimentu</small>
                    </div>
                    <div class="icon-box bg-info bg-opacity-10 text-info">
                        <i class="bi bi-shield-check"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Metric 4: Karreira & Grau -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card card-stat p-3 bg-white h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">Grau & Eskalaun</span>
                        <h3 class="fw-bold mb-0 text-primary mt-1">Grau {{ $funcionario->grau ?? '-' }}</h3>
                        <small class="text-muted">Eskalaun: <strong>{{ $funcionario->escalao ?? '-' }}</strong></small>
                    </div>
                    <div class="icon-box bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-star-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Details Row -->
    <div class="row g-4 mb-4">
        <!-- Left Column: Personal Data & Contacts -->
        <div class="col-12 col-lg-6">
            <!-- Card 1: Dadus Pessoais -->
            <div class="card border-0 shadow-sm rounded-3 bg-white p-4 mb-4">
                <h6 class="fw-bold text-primary border-bottom pb-2 mb-3">
                    <i class="bi bi-person-fill me-1"></i>Dadus Pessoais & Sivíl
                </h6>
                <table class="table table-sm table-borderless">
                    <tr>
                        <td class="text-muted" style="width: 170px;">Naran Kompletu:</td>
                        <td class="fw-semibold text-dark">{{ $funcionario->naran_kompletu }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Jéneru & Alturas:</td>
                        <td>{{ $funcionario->sexo === 'MANE' ? 'Mane (Masculino)' : 'Feto (Feminino)' }} | Alturas: <strong>{{ $funcionario->alturas ? $funcionario->alturas . ' cm' : '-' }}</strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Data & Fatin Moris:</td>
                        <td>{{ $funcionario->data_moris ? $funcionario->data_moris->format('d/m/Y') : '-' }} ({{ $funcionario->idade ?? ($funcionario->data_moris ? \Carbon\Carbon::parse($funcionario->data_moris)->age : '-') }} Tinan), {{ $funcionario->fatin_moris }} (Munisípiu {{ $funcionario->municipio_moris ?? '-' }})</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Estadu Sivíl & Relijiaun:</td>
                        <td>{{ $funcionario->estado_civil ?? '-' }} | Relijiaun: {{ $funcionario->religiao ?? 'Katólika' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Grupu Sanguíneo:</td>
                        <td><span class="badge bg-danger">{{ $funcionario->grupo_sanguineo ?? 'O+' }}</span></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Kartuan Eleitorál:</td>
                        <td><span class="fw-semibold text-dark">{{ $funcionario->no_cartao_eleitoral ?? '-' }}</span></td>
                    </tr>
                    <tr>
                        <td class="text-muted">No. NISS (Seg. Sosiál):</td>
                        <td><span class="badge bg-light text-dark border">{{ $funcionario->niss ?? '-' }}</span></td>
                    </tr>
                    <tr>
                        <td class="text-muted">No. Payroll / Vendor:</td>
                        <td><span class="font-monospace text-dark">{{ $funcionario->no_payroll ?? '-' }}</span></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Habilitasaun Literária:</td>
                        <td><strong>{{ $funcionario->habilitacao_literaria ?? '-' }}</strong> (Espesialidade: <strong>{{ $funcionario->espesialidade ?? '-' }}</strong>)</td>
                    </tr>
                </table>
            </div>

            <!-- Card 2: Hela Fatin & Kontaktu -->
            <div class="card border-0 shadow-sm rounded-3 bg-white p-4">
                <h6 class="fw-bold text-primary border-bottom pb-2 mb-3">
                    <i class="bi bi-geo-alt-fill me-1"></i>Hela Fatin, Kontaktu & Banku
                </h6>
                <table class="table table-sm table-borderless">
                    <tr>
                        <td class="text-muted" style="width: 170px;">Hela Fatin Atual:</td>
                        <td>{{ $funcionario->hela_fatin ?? '-' }}, Munisípiu {{ $funcionario->municipio_hela ?? 'Díli' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Postu / Suku:</td>
                        <td>{{ $funcionario->posto_hela ?? '-' }} / {{ $funcionario->suco_hela ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Telemóvel & Email:</td>
                        <td><strong class="text-primary">{{ $funcionario->numero_mobile ?? '-' }}</strong> | {{ $funcionario->email ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Banku & Kontu:</td>
                        <td><strong>{{ $funcionario->banco ?? 'BNU Timor' }}</strong> — <span class="font-monospace fw-bold text-dark">{{ $funcionario->numero_rekening_banco ?? '-' }}</span></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Númeru IBAN:</td>
                        <td><span class="font-monospace text-secondary">{{ $funcionario->iban ?? '-' }}</span></td>
                    </tr>
                    @if($funcionario->naran_kontaktu_emergencia || $funcionario->numero_emergencia)
                    <tr>
                        <td class="text-muted"><i class="bi bi-telephone-plus-fill text-danger me-1"></i>Kontaktu Emerjénsia:</td>
                        <td>
                            <strong class="text-dark">{{ $funcionario->naran_kontaktu_emergencia ?? '-' }}</strong>
                            @if($funcionario->relasaun_emergencia)
                                <span class="badge bg-secondary ms-1">{{ $funcionario->relasaun_emergencia }}</span>
                            @endif
                            @if($funcionario->numero_emergencia)
                                <br><span class="text-danger fw-semibold"><i class="bi bi-telephone-fill me-1"></i>{{ $funcionario->numero_emergencia }}</span>
                            @endif
                        </td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>

        <!-- Right Column: Remuneration Breakdown & Work History -->
        <div class="col-12 col-lg-6">
            <!-- Card 3: Detallu Vencimentu & Subsídius -->
            <div class="card border-0 shadow-sm rounded-3 bg-white p-4 mb-4">
                <h6 class="fw-bold text-primary border-bottom pb-2 mb-3">
                    <i class="bi bi-cash-stack me-1"></i>Detallu Vencimentu & Subsídius por Mês
                </h6>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <div class="p-2 bg-light rounded border">
                            <small class="text-muted d-block" style="font-size: 0.75rem;">Saláriu Baze</small>
                            <span class="fw-bold text-primary">${{ number_format((float)($funcionario->vencimento_salario ?? 0), 2) }}</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 bg-light rounded border">
                            <small class="text-muted d-block" style="font-size: 0.75rem;">Venc. Cargo</small>
                            <span class="fw-bold text-dark">${{ number_format((float)($funcionario->vencimento_cargo ?? 0), 2) }}</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 bg-light rounded border">
                            <small class="text-muted d-block" style="font-size: 0.75rem;">Subsídiu Transporte</small>
                            <span class="fw-bold text-info">${{ number_format((float)($funcionario->subsidio_transporte ?? 0), 2) }}</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 bg-light rounded border">
                            <small class="text-muted d-block" style="font-size: 0.75rem;">Subsídiu Alimentasaun</small>
                            <span class="fw-bold text-warning">${{ number_format((float)($funcionario->subsidio_alimentacao ?? 0), 2) }}</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 bg-light rounded border">
                            <small class="text-muted d-block" style="font-size: 0.75rem;">Subsídiu Fen / Laen</small>
                            <span class="fw-bold text-danger">${{ number_format((float)($funcionario->subsidio_fenlae ?? 0), 2) }}</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 bg-light rounded border">
                            <small class="text-muted d-block" style="font-size: 0.75rem;">Subsídiu ba Oan</small>
                            <span class="fw-bold text-success">${{ number_format((float)($funcionario->subsidio_oan ?? 0), 2) }}</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 bg-light rounded border">
                            <small class="text-muted d-block" style="font-size: 0.75rem;">Adisionál</small>
                            <span class="fw-bold text-secondary">${{ number_format((float)($funcionario->adicional ?? 0), 2) }}</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 bg-success bg-opacity-10 rounded border border-success">
                            <small class="text-success fw-bold d-block text-uppercase" style="font-size: 0.75rem;">Total Vencimentu</small>
                            <span class="fw-bold text-success fs-6">${{ number_format((float)($funcionario->total_vencimento ?? 0), 2) }}</span>
                        </div>
                    </div>
                </div>

                <div class="row g-2">
                    <div class="col-6">
                        <div class="p-2 bg-warning bg-opacity-10 rounded border border-warning">
                            <small class="text-warning fw-bold d-block" style="font-size: 0.72rem;">Taca / Taxa Rendimentu</small>
                            <span class="fw-bold text-warning">${{ number_format((float)($funcionario->taca ?? 0), 2) }}</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 bg-info bg-opacity-10 rounded border border-info">
                            <small class="text-info fw-bold d-block" style="font-size: 0.72rem;">Seguransa Sosiál (4%)</small>
                            <span class="fw-bold text-info">${{ number_format((float)($funcionario->seguranca_social ?? 0), 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 4: Istóriku Kolokasaun Recente -->
            <div class="card border-0 shadow-sm rounded-3 bg-white p-4 mb-4">
                <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-3">
                    <h6 class="fw-bold text-primary mb-0">
                        <i class="bi bi-pin-map-fill me-1"></i>Istóriku Kolokasaun Servisu
                    </h6>
                    <span class="badge bg-light text-muted border">{{ $funcionario->colocacoes->count() }} Rejistu</span>
                </div>
                @if($funcionario->colocacoes->isEmpty())
                    <p class="text-muted small mb-0 fst-italic">La iha dadus kolokasaun servisu.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0" style="font-size: 0.85rem;">
                            <thead class="table-light">
                                <tr>
                                    <th>Diresaun / Departamentu</th>
                                    <th>Munisípiu</th>
                                    <th>Data Iniciu</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($funcionario->colocacoes->take(4) as $col)
                                <tr>
                                    <td>
                                        <strong>{{ $col->direcao_nacional ?? $col->direcao_geral ?? 'DNRH' }}</strong>
                                        @if($col->departamento)
                                            <br><small class="text-muted">{{ $col->departamento }}</small>
                                        @endif
                                    </td>
                                    <td>{{ $col->municipio_servico ?? 'Díli' }}</td>
                                    <td>{{ $col->data_inicio ? $col->data_inicio->format('d/m/Y') : '-' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <!-- Card 5: Formasaun & Kursus -->
            <div class="card border-0 shadow-sm rounded-3 bg-white p-4">
                <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-3">
                    <h6 class="fw-bold text-primary mb-0">
                        <i class="bi bi-mortarboard-fill me-1"></i>Formasaun & Kursus
                    </h6>
                    <span class="badge bg-light text-muted border">{{ $funcionario->cursosFormacoes->count() }} Rejistu</span>
                </div>
                @if($funcionario->cursosFormacoes->isEmpty())
                    <p class="text-muted small mb-0 fst-italic">La iha dadus formasaun ka kursus.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0" style="font-size: 0.85rem;">
                            <thead class="table-light">
                                <tr>
                                    <th>Naran Formasaun</th>
                                    <th>Instituisaun</th>
                                    <th>Tinan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($funcionario->cursosFormacoes->take(4) as $cur)
                                <tr>
                                    <td><strong>{{ $cur->nome_curso ?? $cur->tipo_formacao ?? '-' }}</strong></td>
                                    <td>{{ $cur->instituicao ?? '-' }}</td>
                                    <td>{{ $cur->ano ?? ($cur->data_inicio ? $cur->data_inicio->format('Y') : '-') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endif
@endsection
