@extends('layouts.app')

@section('title', 'Perfil - ' . $funcionario->naran_kompletu)
@section('page_title', 'Perfil Funsionáriu')

@section('content')
<!-- Back button & Action buttons -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <a href="{{ route('funcionarios.index') }}" class="btn btn-outline-secondary btn-sm shadow-sm">
        <i class="bi bi-arrow-left me-1"></i>Fila ba Lista Funsionáriu
    </a>
    <div class="d-flex gap-2">
        <a href="{{ route('estrutura.index') }}" class="btn btn-outline-warning text-dark btn-sm shadow-sm" title="Haree iha Bagan Estrutura Organizasaun">
            <i class="bi bi-diagram-3-fill text-warning me-1"></i>Estrutura Organizasaun
        </a>
        <a href="{{ route('relatorios.ficha', $funcionario->id) }}" target="_blank" class="btn btn-outline-danger btn-sm shadow-sm">
            <i class="bi bi-printer-fill me-1"></i>Imprime Ficha Biográfica (PDF)
        </a>
        @if(auth()->user()->isAdmin())
        <a href="{{ route('funcionarios.edit', $funcionario->id) }}" class="btn btn-primary btn-sm shadow-sm">
            <i class="bi bi-pencil-square me-1"></i>Hadi'a Dadus
        </a>
        @endif
    </div>
</div>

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
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-outline-success py-0 px-2 shadow-none" data-bs-toggle="collapse" data-bs-target="#showMissingFieldsBox" style="font-size: 0.78rem;">
                        <i class="bi bi-list-check me-1"></i>Haree Kampu Mamuk ({{ count($comp['missing']) }})
                    </button>
                    @if(auth()->user()->isAdmin())
                    <a href="{{ route('funcionarios.edit', $funcionario->id) }}" class="btn btn-sm btn-success py-0 px-2" style="font-size: 0.78rem;">
                        <i class="bi bi-pencil-square me-1"></i>Prenxe Agora
                    </a>
                    @endif
                </div>
            @endif
        </div>

        @if(!$comp['is_complete'])
        <div class="collapse mt-2" id="showMissingFieldsBox">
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

<!-- Employee Header Card -->
<div class="card border-0 shadow-sm rounded-3 mb-4 bg-white p-4">
    <div class="row align-items-center">
        <div class="col-12 col-md-auto text-center mb-3 mb-md-0">
            <div class="position-relative d-inline-block">
                @if($funcionario->fotografia && file_exists(public_path($funcionario->fotografia)))
                    <img src="{{ asset($funcionario->fotografia) }}" alt="{{ $funcionario->naran_kompletu }}" class="rounded-circle object-fit-cover shadow-sm border border-2 border-white" style="width: 100px; height: 100px;">
                @else
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 100px; height: 100px; font-size: 3rem;">
                        @if($funcionario->sexo === 'MANE')
                            <i class="bi bi-person-fill"></i>
                        @else
                            <i class="bi bi-person-heart"></i>
                        @endif
                    </div>
                @endif
                <span class="position-absolute bottom-0 end-0 badge rounded-pill {{ $funcionario->status_servisu === 'Ativu' ? 'bg-success' : ($funcionario->status_servisu === 'Falecidu' ? 'bg-danger' : 'bg-warning text-dark') }} p-2 border border-2 border-white">
                    <i class="bi {{ $funcionario->status_servisu === 'Ativu' ? 'bi-check-circle-fill' : ($funcionario->status_servisu === 'Falecidu' ? 'bi-heart-pulse-fill' : 'bi-exclamation-circle-fill') }}"></i>
                </span>
            </div>
        </div>

        <div class="col-12 col-md">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                <h4 class="fw-bold mb-0 text-dark">{{ $funcionario->titlu ? $funcionario->titlu . ' ' : '' }}{{ $funcionario->naran_kompletu }}{{ $funcionario->apalido ? ' (' . $funcionario->apalido . ')' : '' }}</h4>
                <span class="badge bg-secondary font-monospace fs-6">{{ $funcionario->numero_id }}</span>
                @if($funcionario->status_servisu === 'Ativu')
                    <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Ativu</span>
                @elseif($funcionario->status_servisu === 'Lisensa Ho Vensimentu' || $funcionario->status_servisu === 'Lisensa')
                    <span class="badge bg-warning text-dark"><i class="bi bi-pause-circle me-1"></i>Lisensa Ho Vensimentu</span>
                @elseif($funcionario->status_servisu === 'Lisensa La Ho Vensimentu')
                    <span class="badge bg-warning text-dark"><i class="bi bi-pause-circle me-1"></i>Lisensa La Ho Vensimentu</span>
                @elseif($funcionario->status_servisu === 'Suspensaun')
                    <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Suspensaun</span>
                @elseif($funcionario->status_servisu === 'Inatividade')
                    <span class="badge bg-secondary"><i class="bi bi-pause-fill me-1"></i>Inatividade</span>
                @elseif($funcionario->status_servisu === 'Reformadu')
                    <span class="badge bg-info text-dark"><i class="bi bi-person-fill-check me-1"></i>Reformadu</span>
                @elseif($funcionario->status_servisu === 'Transferensia')
                    <span class="badge bg-primary"><i class="bi bi-arrow-left-right me-1"></i>Transferensia</span>
                @elseif($funcionario->status_servisu === 'Destakamentu')
                    <span class="badge bg-info text-dark"><i class="bi bi-box-arrow-up-right me-1"></i>Destakamentu</span>
                @elseif($funcionario->status_servisu === 'Permuta')
                    <span class="badge bg-primary"><i class="bi bi-arrow-repeat me-1"></i>Permuta</span>
                @elseif($funcionario->status_servisu === 'Demisaun')
                    <span class="badge bg-dark"><i class="bi bi-slash-circle me-1"></i>Demisaun</span>
                @elseif($funcionario->status_servisu === 'Falecidu')
                    <span class="badge bg-danger"><i class="bi bi-flower1 me-1"></i>Falecidu</span>
                @else
                    <span class="badge bg-secondary">{{ $funcionario->status_servisu }}</span>
                @endif
                <span class="badge bg-light text-primary border border-primary"><i class="bi bi-tag-fill me-1"></i>{{ $funcionario->klasifikasaun_servisu ?? ($funcionario->categoria ?? 'Carreira Geral') }}</span>
            </div>

            <div class="text-primary fw-semibold mb-2" style="font-size: 1.05rem;">
                <i class="bi bi-briefcase-fill me-1"></i>{{ $funcionario->cargo ?? 'Funsionáriu Públiku' }}
                @if($funcionario->kargo_actual)
                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary ms-1"><i class="bi bi-person-workspace me-1"></i>{{ $funcionario->kargo_actual }}</span>
                @endif
                @if($funcionario->diresaun_geral)
                    <span class="text-muted fw-normal">| <i class="bi bi-buildings me-1"></i>{{ $funcionario->diresaun_geral }}</span>
                @endif
                <span class="text-muted fw-normal">| {{ $funcionario->diresaun_nacional ?? 'Ministério do Interior' }}</span>
                @if($funcionario->departamento)
                    <br><small class="text-secondary fw-normal"><i class="bi bi-diagram-2 me-1"></i>{{ $funcionario->departamento }}</small>
                @endif
            </div>

            <div class="d-flex flex-wrap gap-3 text-muted small">
                <span><i class="bi bi-building me-1 text-secondary"></i>Fatin Servisu: <strong>{{ $funcionario->fatin_servisu ?? 'Díli' }}</strong></span>
                <span><i class="bi bi-award me-1 text-secondary"></i>Relasaun Jurídiku: <strong>{{ $funcionario->relasaun_juridiku }}</strong></span>
                <span><i class="bi bi-star me-1 text-secondary"></i>Grau & Eskalaun: <strong>Grau {{ $funcionario->grau ?? '-' }} ({{ $funcionario->escalao ?? '-' }})</strong></span>
                <span><i class="bi bi-cash-stack me-1 text-secondary"></i>Saláriu Baze: <strong class="text-primary">${{ number_format((float)($funcionario->vencimento_salario ?? 0), 2) }}</strong></span>
                <span><i class="bi bi-calculator-fill me-1 text-secondary"></i>Total por Mês: <strong class="text-primary">${{ number_format((float)($funcionario->total_vencimento ?? 0), 2) }}</strong></span>
                <span><i class="bi bi-wallet2 me-1 text-secondary"></i>Net Pay: <strong class="text-success">${{ number_format((float)($funcionario->net_pay ?? ($funcionario->total_vencimento - $funcionario->taca - $funcionario->seguranca_social)), 2) }}</strong></span>
            </div>

            <div class="mt-2 pt-2 border-top d-flex flex-wrap gap-2 text-muted" style="font-size: 0.78rem;">
                <span class="badge bg-light text-secondary border px-2 py-1 shadow-none">
                    <i class="bi bi-person-fill-add text-primary me-1"></i>Criador: <strong class="text-dark">{{ $funcionario->criador ?? ($funcionario->operador_mudanca ?? 'Sistema') }}</strong> ({{ $funcionario->created_at ? $funcionario->created_at->format('d/m/Y H:i') : '-' }})
                </span>
                <span class="badge bg-light text-secondary border px-2 py-1 shadow-none">
                    <i class="bi bi-person-fill-gear text-warning me-1"></i>Altera Husi: <strong class="text-dark">{{ $funcionario->altera_husi ?? ($funcionario->operador_mudanca ?? 'Sistema') }}</strong> ({{ $funcionario->updated_at ? $funcionario->updated_at->format('d/m/Y H:i') : '-' }})
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Navigation Tabs -->
<div class="card border-0 shadow-sm rounded-3 bg-white mb-4">
    <div class="card-header bg-white border-bottom p-3">
        <ul class="nav nav-pills flex-wrap py-1" id="empTab" role="tablist" style="gap: 8px;">
            <li class="nav-item">
                <button class="nav-link active py-2 px-3 fw-semibold text-nowrap" id="pessoal-tab" data-bs-toggle="tab" data-bs-target="#pessoal" type="button" role="tab">
                    <i class="bi bi-person-vcard me-1"></i>Pessoál
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link py-2 px-3 fw-semibold text-nowrap" id="beneficiarios-tab" data-bs-toggle="tab" data-bs-target="#beneficiarios" type="button" role="tab">
                    <i class="bi bi-people-fill me-1"></i>1. Benefisiárius ({{ $funcionario->dadosFamilias->count() }})
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link py-2 px-3 fw-semibold text-nowrap" id="lingua-tab" data-bs-toggle="tab" data-bs-target="#lingua" type="button" role="tab">
                    <i class="bi bi-translate me-1"></i>2. Língua ({{ $funcionario->linguas->count() }})
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link py-2 px-3 fw-semibold text-nowrap" id="habilitacao-tab" data-bs-toggle="tab" data-bs-target="#habilitacao" type="button" role="tab">
                    <i class="bi bi-mortarboard me-1"></i>3. Habilitasaun ({{ $funcionario->habilitacoes->count() }})
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link py-2 px-3 fw-semibold text-nowrap" id="carta_conducao-tab" data-bs-toggle="tab" data-bs-target="#carta_conducao" type="button" role="tab">
                    <i class="bi bi-card-checklist me-1"></i>4. Karta Kondusaun ({{ $funcionario->cartasConducao->count() }})
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link py-2 px-3 fw-semibold text-nowrap" id="pena_disiplinar-tab" data-bs-toggle="tab" data-bs-target="#pena_disiplinar" type="button" role="tab">
                    <i class="bi bi-shield-slash-fill me-1"></i>5. Pena Disiplinár ({{ $funcionario->penasDisciplinares->count() }})
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link py-2 px-3 fw-semibold text-nowrap" id="salario-tab" data-bs-toggle="tab" data-bs-target="#salario" type="button" role="tab">
                    <i class="bi bi-cash-stack me-1"></i>6. Saláriu ({{ $funcionario->salarios->count() }})
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link py-2 px-3 fw-semibold text-nowrap" id="subsidiu-tab" data-bs-toggle="tab" data-bs-target="#subsidiu" type="button" role="tab">
                    <i class="bi bi-gift-fill me-1"></i>7. Subsídiu ({{ $funcionario->subsidios->count() }})
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link py-2 px-3 fw-semibold text-nowrap" id="rezignasaun-tab" data-bs-toggle="tab" data-bs-target="#rezignasaun" type="button" role="tab">
                    <i class="bi bi-box-arrow-right me-1"></i>8. Rezignasaun ({{ $funcionario->rezignasoes->count() }})
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link py-2 px-3 fw-semibold text-nowrap" id="diskontu-tab" data-bs-toggle="tab" data-bs-target="#diskontu" type="button" role="tab">
                    <i class="bi bi-dash-circle-fill me-1"></i>9. Diskontu ({{ $funcionario->diskontus->count() }})
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link py-2 px-3 fw-semibold text-nowrap" id="avaliasaun-tab" data-bs-toggle="tab" data-bs-target="#avaliasaun" type="button" role="tab">
                    <i class="bi bi-graph-up-arrow me-1"></i>10. Avaliasaun ({{ $funcionario->escaloesAvaliacoes->count() }})
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link py-2 px-3 fw-semibold text-nowrap" id="colocacao-tab" data-bs-toggle="tab" data-bs-target="#colocacao" type="button" role="tab">
                    <i class="bi bi-pin-map-fill me-1"></i>11. Kolokasaun ({{ $funcionario->colocacoes->count() }})
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link py-2 px-3 fw-semibold text-nowrap" id="nomeacao-tab" data-bs-toggle="tab" data-bs-target="#nomeacao" type="button" role="tab">
                    <i class="bi bi-award-fill me-1"></i>12. Nomeasaun ({{ $funcionario->nomeacoes->count() }})
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link py-2 px-3 fw-semibold text-nowrap" id="funcao-tab" data-bs-toggle="tab" data-bs-target="#funcao" type="button" role="tab">
                    <i class="bi bi-file-earmark-medical me-1"></i>13. Funsaun ({{ $funcionario->funcoes->count() }})
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link py-2 px-3 fw-semibold text-nowrap" id="faltas-tab" data-bs-toggle="tab" data-bs-target="#faltas" type="button" role="tab">
                    <i class="bi bi-calendar-x-fill me-1"></i>14. Faltas ({{ $funcionario->faltas->count() }})
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link py-2 px-3 fw-semibold text-nowrap" id="licenca-tab" data-bs-toggle="tab" data-bs-target="#licenca" type="button" role="tab">
                    <i class="bi bi-clock-history me-1"></i>15. Lisensa ({{ $funcionario->licencas->count() }})
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link py-2 px-3 fw-semibold text-nowrap" id="pai_ho_mae-tab" data-bs-toggle="tab" data-bs-target="#pai_ho_mae" type="button" role="tab">
                    <i class="bi bi-heart-pulse-fill me-1"></i>16. Pai ho Inan ({{ $funcionario->pais->count() }})
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link py-2 px-3 fw-semibold text-nowrap" id="id_card-tab" data-bs-toggle="tab" data-bs-target="#id_card" type="button" role="tab">
                    <i class="bi bi-person-vcard-fill me-1"></i>17. ID Card ({{ $funcionario->idCards->count() }})
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link py-2 px-3 fw-semibold text-nowrap" id="formacao-tab" data-bs-toggle="tab" data-bs-target="#formacao" type="button" role="tab">
                    <i class="bi bi-mortarboard-fill me-1"></i>Formasaun ({{ $funcionario->cursosFormacoes->count() }})
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link py-2 px-3 fw-semibold text-nowrap" id="arquivo-tab" data-bs-toggle="tab" data-bs-target="#arquivo" type="button" role="tab">
                    <i class="bi bi-paperclip me-1"></i>Arkivu ({{ $funcionario->arquivosEletronicos->count() }})
                </button>
            </li>
        </ul>
    </div>

    <div class="card-body p-4">
        <div class="tab-content" id="empTabContent">
            <!-- Tab 1: Pessoal -->
            <div class="tab-pane fade show active" id="pessoal" role="tabpanel">
                <div class="row g-4">
                    <div class="col-12 col-md-6">
                        <h6 class="fw-bold text-primary border-bottom pb-2 mb-3"><i class="bi bi-person-fill me-1"></i>Informasaun Pessoál & Sivíl</h6>
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td class="text-muted" style="width: 170px;">Naran Kompletu:</td>
                                <td class="fw-semibold text-dark">{{ $funcionario->naran_kompletu }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Apalido:</td>
                                <td><span class="badge bg-primary bg-opacity-10 text-primary border border-primary fw-semibold">{{ $funcionario->apalido ?? '-' }}</span></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Jéneru:</td>
                                <td>{{ $funcionario->sexo === 'MANE' ? 'Mane (Masculino)' : 'Feto (Feminino)' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Alturas:</td>
                                <td><strong>{{ $funcionario->alturas ? $funcionario->alturas . ' cm' : '-' }}</strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Data Moris:</td>
                                <td>
                                    {{ $funcionario->data_moris ? $funcionario->data_moris->format('d/m/Y') : '-' }}
                                    @if($funcionario->status_servisu === 'Falecidu')
                                        <span class="badge bg-danger ms-1"><i class="bi bi-hourglass-bottom me-1"></i>Idade Ikus: {{ $funcionario->idade_ikus ?? ($funcionario->data_falecidu && $funcionario->data_moris ? \Carbon\Carbon::parse($funcionario->data_moris)->diffInYears(\Carbon\Carbon::parse($funcionario->data_falecidu)) : '-') }} Tinan</span>
                                    @else
                                        <span class="badge bg-light text-dark border ms-1">{{ $funcionario->idade ?? ($funcionario->data_moris ? \Carbon\Carbon::parse($funcionario->data_moris)->age : '-') }} Tinan / Anos</span>
                                    @endif
                                </td>
                            </tr>
                            @if($funcionario->status_servisu === 'Falecidu')
                            <tr class="table-danger">
                                <td class="text-danger fw-bold"><i class="bi bi-calendar-x me-1"></i>Data Falecidu:</td>
                                <td>
                                    <span class="fw-bold text-danger">{{ $funcionario->data_falecidu ? $funcionario->data_falecidu->format('d/m/Y') : '-' }}</span>
                                    <span class="badge bg-danger ms-2"><i class="bi bi-flower1 me-1"></i>Falecidu</span>
                                </td>
                            </tr>
                            <tr class="table-danger">
                                <td class="text-danger fw-bold"><i class="bi bi-hourglass-bottom me-1"></i>Idade Ikus:</td>
                                <td>
                                    <span class="fw-bold text-danger">{{ $funcionario->idade_ikus ?? '-' }} Tinan</span>
                                    <small class="text-muted ms-2">(Kalkula husi Data Moris to'o Data Falecidu)</small>
                                </td>
                            </tr>
                            @endif
                            <tr>
                                <td class="text-muted">Fatin Moris:</td>
                                <td>
                                    <strong>{{ $funcionario->municipio_moris ?? '-' }}</strong>
                                    @if($funcionario->posto_moris || $funcionario->suco_moris)
                                        <br><small class="text-muted">Postu: {{ $funcionario->posto_moris ?? '-' }} | Suku: {{ $funcionario->suco_moris ?? '-' }}</small>
                                    @endif
                                    @if($funcionario->aldeia_moris)
                                        <br><small class="text-secondary">Aldeia: {{ $funcionario->aldeia_moris }}</small>
                                    @endif
                                    @if($funcionario->fatin_moris)
                                        <br><small class="text-muted fst-italic">{{ $funcionario->fatin_moris }}</small>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted">Estadu Sivíl:</td>
                                <td>{{ $funcionario->estado_civil ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Relijiaun:</td>
                                <td>{{ $funcionario->religiao ?? 'Katólika' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Grupu Sanguíneo:</td>
                                <td><span class="badge bg-danger">{{ $funcionario->grupo_sanguineo ?? 'O' }}</span></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Nasionálidade:</td>
                                <td><span class="fw-semibold text-dark">{{ $funcionario->nacionalidade ?? 'Timorense' }}</span></td>
                            </tr>
                            <tr>
                                <td class="text-muted">No. Kartuan Eleitorál:</td>
                                <td>{{ $funcionario->no_cartao_eleitoral ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">No. NISS (Seg. Sosiál):</td>
                                <td><span class="badge bg-light text-dark border">{{ $funcionario->niss ?? '-' }}</span></td>
                            </tr>
                            <tr>
                                <td class="text-muted">No. Payroll / Vendor:</td>
                                <td><span class="font-monospace text-dark">{{ $funcionario->no_payroll ?? '-' }}</span></td>
                            </tr>
                        </table>
                    </div>

                    <div class="col-12 col-md-6">
                        <h6 class="fw-bold text-primary border-bottom pb-2 mb-3"><i class="bi bi-geo-alt-fill me-1"></i>Hela Fatin & Kontaktu</h6>
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td class="text-muted">Munisípiu Hela:</td>
                                <td class="fw-semibold text-dark">{{ $funcionario->municipio_hela ?? 'Díli' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Postu / Suku:</td>
                                <td>{{ $funcionario->posto_hela ?? '-' }} / {{ $funcionario->suco_hela ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Aldeia:</td>
                                <td>{{ $funcionario->aldeia_hela ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted" style="width: 170px;">Enderesu Hela:</td>
                                <td class="text-muted">{{ $funcionario->hela_fatin ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Telemóvel:</td>
                                <td class="fw-semibold text-primary"><i class="bi bi-telephone-fill me-1"></i>{{ $funcionario->numero_mobile ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Email Ofisiál:</td>
                                <td><i class="bi bi-envelope-fill me-1 text-secondary"></i>{{ $funcionario->email ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Naran Banku:</td>
                                <td><strong class="text-dark"><i class="bi bi-bank2 me-1 text-primary"></i>{{ $funcionario->banco ?? 'BNU Timor' }}</strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Númeru Kontu Banku:</td>
                                <td class="font-monospace text-dark fw-bold">{{ $funcionario->numero_rekening_banco ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Númeru IBAN:</td>
                                <td class="font-monospace text-secondary">{{ $funcionario->iban ?? '-' }}</td>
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

                    <div class="col-12">
                        <h6 class="fw-bold text-primary border-bottom pb-2 mb-3"><i class="bi bi-briefcase-fill me-1"></i>Informasaun Karreira & Durasaun Servisu</h6>
                        <div class="row g-3">
                            <div class="col-12 col-sm-6 col-md-3">
                                <span class="text-muted small d-block">Klasifikasaun Servisu:</span>
                                <strong class="text-primary d-block"><i class="bi bi-tag me-1"></i>{{ $funcionario->klasifikasaun_servisu ?? ($funcionario->categoria ?? 'Carreira Geral') }}</strong>
                                <span class="text-muted small d-block mt-1">Data Valido (ID Card):</span>
                                <strong class="text-dark"><i class="bi bi-calendar2-check text-primary me-1"></i>{{ $funcionario->data_valido ? $funcionario->data_valido->format('d/m/Y') : '-' }}</strong>
                                <span class="text-muted small d-block mt-1">Data Emmisaun (ID Card):</span>
                                <strong class="text-dark"><i class="bi bi-calendar-plus text-success me-1"></i>{{ $funcionario->data_emmisaun ? $funcionario->data_emmisaun->format('d/m/Y') : '-' }}</strong>
                            </div>
                            <div class="col-12 col-sm-6 col-md-3">
                                <span class="text-muted small d-block">Kargo Actual:</span>
                                <strong class="text-dark"><i class="bi bi-person-workspace text-primary me-1"></i>{{ $funcionario->kargo_actual ?? '-' }}</strong>
                            </div>
                            <div class="col-12 col-sm-6 col-md-3">
                                <span class="text-muted small d-block">Status Servisu:</span>
                                <strong>{{ $funcionario->status_servisu ?? 'Ativu' }}</strong>
                                @if($funcionario->data_status)
                                    <br><small class="text-primary fw-semibold"><i class="bi bi-calendar-event me-1"></i>Data: {{ $funcionario->data_status->format('d/m/Y') }}</small>
                                @endif
                                @if($funcionario->tipo_suspensaun)
                                    <br><span class="badge bg-warning text-dark"><i class="bi bi-exclamation-octagon me-1"></i>Tipo: {{ $funcionario->tipo_suspensaun }}</span>
                                @endif
                                @if($funcionario->tipo_inatividade)
                                    <br><span class="badge bg-secondary"><i class="bi bi-pause-circle me-1"></i>Tipo: {{ $funcionario->tipo_inatividade }}</span>
                                @endif
                                @if($funcionario->observasaun_status)
                                    <br><small class="text-muted fst-italic">"{{ $funcionario->observasaun_status }}"</small>
                                @endif
                            </div>
                            <div class="col-12 col-sm-6 col-md-3">
                                <span class="text-muted small d-block">Fatin Servisu:</span>
                                <strong><i class="bi bi-building me-1 text-secondary"></i>{{ $funcionario->fatin_servisu ?? 'Nasionál' }} ({{ $funcionario->distrito_servisu ?? 'Díli' }})</strong>
                                @if($funcionario->lokalizasaun_edifisiu)
                                    <br><small class="text-muted"><i class="bi bi-geo-fill text-info me-1"></i>{{ $funcionario->lokalizasaun_edifisiu }}</small>
                                @endif
                            </div>
                            <div class="col-12 col-sm-6 col-md-3">
                                <span class="text-muted small d-block">Data Komesa Servisu:</span>
                                <strong><i class="bi bi-calendar-check text-success me-1"></i>{{ $funcionario->data_comesa_servisu ? $funcionario->data_comesa_servisu->format('d/m/Y') : '-' }}</strong>
                            </div>
                            <div class="col-12 col-sm-6 col-md-3">
                                <span class="text-muted small d-block">Data Remata Servisu:</span>
                                <strong><i class="bi bi-calendar-x text-danger me-1"></i>{{ $funcionario->data_remata_servisu ? $funcionario->data_remata_servisu->format('d/m/Y') : '-' }}</strong>
                            </div>
                            <div class="col-12 col-sm-6 col-md-3">
                                <span class="text-muted small d-block">Durasaun / Tinan Servisu:</span>
                                <span class="badge bg-success bg-opacity-10 text-success border border-success fs-6"><i class="bi bi-clock-history me-1"></i>{{ $funcionario->tinan_servisu ?? ($funcionario->data_comesa_servisu ? \Carbon\Carbon::parse($funcionario->data_comesa_servisu)->diffInYears(now()) : '-') }} Tinan (Anos)</span>
                            </div>
                            @if($funcionario->categoria_colocacao || $funcionario->fatin_colocacao)
                            <div class="col-12 col-sm-6 col-md-3">
                                <span class="text-muted small d-block">Kolokasaun Guarda:</span>
                                <strong class="text-primary"><i class="bi bi-shield-shaded me-1"></i>{{ $funcionario->categoria_colocacao ?? '-' }}</strong>
                                @if($funcionario->municipio_colocacao)
                                    <br><small class="text-muted">Mun: {{ $funcionario->municipio_colocacao }} @if($funcionario->posto_colocacao)| Postu: {{ $funcionario->posto_colocacao }}@endif</small>
                                @endif
                                @if($funcionario->fatin_colocacao)
                                    <br><small class="text-secondary"><i class="bi bi-geo-alt me-1"></i>{{ $funcionario->fatin_colocacao }}</small>
                                @endif
                            </div>
                            @endif
                        </div>
                    </div>

                    <div class="col-12">
                        <h6 class="fw-bold text-primary border-bottom pb-2 mb-3"><i class="bi bi-mortarboard me-1"></i>Kualifikasaun Akadémika & Profisionál</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <span class="text-muted small d-block">Habilitasaun Literária:</span>
                                <strong>{{ $funcionario->habilitacao_literaria ?? 'Ensino Secundário' }}</strong>
                            </div>
                            <div class="col-md-6">
                                <span class="text-muted small d-block">Espesialidade:</span>
                                <strong>{{ $funcionario->espesialidade ?? 'Administração' }}</strong>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <h6 class="fw-bold text-primary border-bottom pb-2 mb-3"><i class="bi bi-cash-coin me-1"></i>Vencimentu, Subsídius & Total Remunerasaun por Mês</h6>
                        <div class="row g-3">
                            <div class="col-6 col-md-3">
                                <div class="p-3 bg-light rounded-3 border">
                                    <small class="text-muted d-block">Saláriu Baze</small>
                                    <span class="fs-6 fw-bold text-primary">${{ number_format((float)($funcionario->vencimento_salario ?? 0), 2) }}</span>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="p-3 bg-light rounded-3 border">
                                    <small class="text-muted d-block">Vencimentu ba Cargo</small>
                                    <span class="fs-6 fw-bold text-dark">${{ number_format((float)($funcionario->vencimento_cargo ?? 0), 2) }}</span>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="p-3 bg-light rounded-3 border">
                                    <small class="text-muted d-block">Subsídiu Transporte</small>
                                    <span class="fs-6 fw-bold text-info">${{ number_format((float)($funcionario->subsidio_transporte ?? 0), 2) }}</span>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="p-3 bg-light rounded-3 border">
                                    <small class="text-muted d-block">Subsídiu Alimentasaun</small>
                                    <span class="fs-6 fw-bold text-warning">${{ number_format((float)($funcionario->subsidio_alimentacao ?? 0), 2) }}</span>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="p-3 bg-light rounded-3 border">
                                    <small class="text-muted d-block">Subsídiu Fen/Lae</small>
                                    <span class="fs-6 fw-bold text-danger">${{ number_format((float)($funcionario->subsidio_fenlae ?? 0), 2) }}</span>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="p-3 bg-light rounded-3 border">
                                    <small class="text-muted d-block">Subsídiu ba Oan</small>
                                    <span class="fs-6 fw-bold text-success">${{ number_format((float)($funcionario->subsidio_oan ?? 0), 2) }}</span>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="p-3 bg-light rounded-3 border">
                                    <small class="text-muted d-block">Adisionál</small>
                                    <span class="fs-6 fw-bold text-secondary">${{ number_format((float)($funcionario->adicional ?? 0), 2) }}</span>
                                </div>
                            </div>
                            <div class="col-12 col-md-3">
                                <div class="p-3 bg-success bg-opacity-10 rounded-3 border border-success">                                    <small class="text-success fw-bold d-block text-uppercase">Total por Mês</small>
                                    <span class="fs-5 fw-bold text-success">${{ number_format((float)($funcionario->total_vencimento ?? 0), 2) }}</span>
                                </div>
                            </div>

                            {{-- Taca / Taxa --}}
                            <div class="col-6 col-md-3">
                                <div class="p-3 bg-warning bg-opacity-10 rounded-3 border border-warning">
                                    <small class="text-warning fw-bold d-block text-uppercase"><i class="bi bi-percent me-1"></i>Taca / Taxa Rendimentu</small>
                                    <span class="fs-6 fw-bold text-warning">${{ number_format((float)($funcionario->taca ?? 0), 2) }}</span>
                                    <small class="text-muted d-block" style="font-size:0.68rem;">10% × (Total − $500) se Total &gt; $500</small>
                                </div>
                            </div>

                            {{-- Segurança Social --}}
                            <div class="col-6 col-md-3">
                                <div class="p-3 bg-info bg-opacity-10 rounded-3 border border-info">
                                    <small class="text-info fw-bold d-block text-uppercase"><i class="bi bi-shield-shaded me-1"></i>Seguransa Sosiál</small>
                                    <span class="fs-6 fw-bold text-info">${{ number_format((float)($funcionario->seguranca_social ?? 0), 2) }}</span>
                                    <small class="text-muted d-block" style="font-size:0.68rem;">4% × Total Vencimentu</small>
                                </div>
                            </div>

                            {{-- Net Pay --}}
                            <div class="col-6 col-md-3">
                                <div class="p-3 bg-success bg-opacity-10 rounded-3 border border-success">
                                    <small class="text-success fw-bold d-block text-uppercase"><i class="bi bi-wallet2 me-1"></i>Net Pay</small>
                                    <span class="fs-6 fw-bold text-success">${{ number_format((float)($funcionario->net_pay ?? ($funcionario->total_vencimento - $funcionario->taca - $funcionario->seguranca_social)), 2) }}</span>
                                    <small class="text-muted d-block" style="font-size:0.68rem;">Total − Taca − Seg. Sosiál</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab 2: Beneficiarios -->
            <div class="tab-pane fade" id="beneficiarios" role="tabpanel">
                @include('funcionarios.subforms.beneficiarios')
            </div>

            <!-- Tab 3: Lingua -->
            <div class="tab-pane fade" id="lingua" role="tabpanel">
                @include('funcionarios.subforms.lingua')
            </div>

            <!-- Tab 4: Habilitacao -->
            <div class="tab-pane fade" id="habilitacao" role="tabpanel">
                @include('funcionarios.subforms.habilitacao')
            </div>

            <!-- Tab 5: Carta Conducao -->
            <div class="tab-pane fade" id="carta_conducao" role="tabpanel">
                @include('funcionarios.subforms.carta_conducao')
            </div>

            <!-- Tab 6: Pena Disiplinar -->
            <div class="tab-pane fade" id="pena_disiplinar" role="tabpanel">
                @include('funcionarios.subforms.pena_disiplinar')
            </div>

            <!-- Tab 7: Salario -->
            <div class="tab-pane fade" id="salario" role="tabpanel">
                @include('funcionarios.subforms.salario')
            </div>

            <!-- Tab 8: Subsidiu -->
            <div class="tab-pane fade" id="subsidiu" role="tabpanel">
                @include('funcionarios.subforms.subsidiu')
            </div>

            <!-- Tab 9: Rezignasaun -->
            <div class="tab-pane fade" id="rezignasaun" role="tabpanel">
                @include('funcionarios.subforms.rezignasaun')
            </div>

            <!-- Tab 10: Diskontu -->
            <div class="tab-pane fade" id="diskontu" role="tabpanel">
                @include('funcionarios.subforms.diskontu')
            </div>

            <!-- Tab 11: Avaliasaun -->
            <div class="tab-pane fade" id="avaliasaun" role="tabpanel">
                @include('funcionarios.subforms.avaliasaun')
            </div>

            <!-- Tab 12: Colocacao -->
            <div class="tab-pane fade" id="colocacao" role="tabpanel">
                @include('funcionarios.subforms.colocacao')
            </div>

            <!-- Tab 13: Nomeacao -->
            <div class="tab-pane fade" id="nomeacao" role="tabpanel">
                @include('funcionarios.subforms.nomeacao')
            </div>

            <!-- Tab 14: Funcao -->
            <div class="tab-pane fade" id="funcao" role="tabpanel">
                @include('funcionarios.subforms.funcao')
            </div>

            <!-- Tab 15: Faltas -->
            <div class="tab-pane fade" id="faltas" role="tabpanel">
                @include('funcionarios.subforms.faltas')
            </div>

            <!-- Tab 16: Licenca -->
            <div class="tab-pane fade" id="licenca" role="tabpanel">
                @include('funcionarios.subforms.licenca')
            </div>

            <!-- Tab 17: Pai ho Mae -->
            <div class="tab-pane fade" id="pai_ho_mae" role="tabpanel">
                @include('funcionarios.subforms.pai_ho_mae')
            </div>

            <!-- Tab 18: ID Card Subform (Sincronizado ho Sistema Jerasaun ID Card) -->
            <div class="tab-pane fade" id="id_card" role="tabpanel">
                @include('id_card.partials.subform_panel', ['funcionario' => $funcionario, 'subformContext' => 'funcionario_show'])
            </div>

            <!-- Formasaun -->
            <div class="tab-pane fade" id="formacao" role="tabpanel">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold text-dark mb-0"><i class="bi bi-mortarboard-fill text-primary me-2"></i>Formasaun &amp; Kursus ne'ebé Tuir Ona</h6>
                    @if(auth()->user()->isAdmin())
                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addFormacaoModal">
                        <i class="bi bi-plus-lg me-1"></i>Hatama Formasaun Foun
                    </button>
                    @endif
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr class="small text-uppercase">
                                <th>Tipu Treinamentu / Kursu</th>
                                <th>Fatin Treinu</th>
                                <th>Durasaun</th>
                                <th>Data Hahú</th>
                                <th>Data Ikus</th>
                                <th>Sertifikadu</th>
                                <th>Observasaun</th>
                                @if(auth()->user()->isAdmin())<th class="text-center">Asaun</th>@endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($funcionario->cursosFormacoes as $cur)
                            <tr>
                                <td class="fw-bold text-dark">{{ $cur->tipo_treino }}</td>
                                <td>{{ $cur->fatin_treino ?? '-' }}</td>
                                <td>{{ $cur->durante ?? '-' }}</td>
                                <td>{{ $cur->data_hahu ? $cur->data_hahu->format('d/m/Y') : '-' }}</td>
                                <td>{{ $cur->data_ikus ? $cur->data_ikus->format('d/m/Y') : '-' }}</td>
                                <td>
                                    @if($cur->sertifikadu)
                                        <span class="badge bg-success"><i class="bi bi-patch-check-fill me-1"></i>Iha</span>
                                    @else
                                        <span class="badge bg-secondary">La Iha</span>
                                    @endif
                                </td>
                                <td><small class="text-muted">{{ $cur->obs ?? '-' }}</small></td>
                                @if(auth()->user()->isAdmin())
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-warning" onclick="editFormacao({{ $cur->id }}, {{ json_encode($cur) }})">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    @if(auth()->user()->isSuperAdmin())
                                    <form method="POST" action="{{ route('subforms.destroy', [$funcionario->id, 'formacao', $cur->id]) }}" class="d-inline" onsubmit="return confirm('Hamoos rejistu ne\'e?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                    @endif
                                </td>
                                @endif
                            </tr>
                            @empty
                            <tr>
                                <td colspan="{{ auth()->user()->isAdmin() ? 8 : 7 }}" class="text-center py-4 text-muted">La iha rejistu formasaun ba funsionáriu ne'e.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Arquivo -->
            <div class="tab-pane fade" id="arquivo" role="tabpanel">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold text-dark mb-0"><i class="bi bi-folder-check text-primary me-2"></i>Arkivu Eletróniku &amp; Dokumentus Anexu</h6>
                    @if(auth()->user()->isAdmin())
                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addArquivoModal">
                        <i class="bi bi-plus-lg me-1"></i>Aumenta Arkivu Foun
                    </button>
                    @endif
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr class="small text-uppercase">
                                <th>Númeru</th>
                                <th>Grupu</th>
                                <th>Sub-Grupu</th>
                                <th>Númeru Identifikasaun</th>
                                <th>Data Emisaun</th>
                                <th>Validade</th>
                                <th>Ficheiru</th>
                                @if(auth()->user()->isAdmin())<th class="text-center">Asaun</th>@endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($funcionario->arquivosEletronicos as $arq)
                            <tr>
                                <td class="font-monospace small">{{ $arq->numero ?? '-' }}</td>
                                <td><span class="badge bg-primary">{{ $arq->grupo ?? 'Jerál' }}</span></td>
                                <td>{{ $arq->sub_grupo ?? '-' }}</td>
                                <td><code>{{ $arq->no_identificacao ?? '-' }}</code></td>
                                <td>{{ $arq->emissao ? $arq->emissao->format('d/m/Y') : '-' }}</td>
                                <td>{{ $arq->validade ? $arq->validade->format('d/m/Y') : '-' }}</td>
                                <td>
                                    @if($arq->arquivo_path && file_exists(public_path($arq->arquivo_path)))
                                        <a href="{{ asset($arq->arquivo_path) }}" target="_blank" class="badge bg-light text-primary border text-decoration-none">
                                            <i class="bi bi-file-earmark-pdf-fill text-danger me-1"></i>{{ basename($arq->arquivo_path) }}
                                        </a>
                                    @else
                                        <span class="badge bg-light text-dark border">
                                            <i class="bi bi-file-earmark-text text-secondary me-1"></i>{{ basename($arq->arquivo_path ?? 'Dokumentu') }}
                                        </span>
                                    @endif
                                </td>
                                @if(auth()->user()->isAdmin())
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-warning" onclick="editArquivo({{ $arq->id }}, {{ json_encode($arq) }})">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    @if(auth()->user()->isSuperAdmin())
                                    <form method="POST" action="{{ route('subforms.destroy', [$funcionario->id, 'arquivo', $arq->id]) }}" class="d-inline" onsubmit="return confirm('Hamoos arkivu ne\'e?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                    @endif
                                </td>
                                @endif
                            </tr>
                            @empty
                            <tr>
                                <td colspan="{{ auth()->user()->isAdmin() ? 8 : 7 }}" class="text-center py-4 text-muted">La iha arkivu eletróniku anexu ba funsionáriu ne'e.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- Modal Tambah & Hadi'a Formasaun --}}
@if(auth()->user()->isAdmin())
<div class="modal fade" id="addFormacaoModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Hatama Formasaun Foun</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('subforms.store', [$funcionario->id, 'formacao']) }}">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tipu Treinamentu / Kursu <span class="text-danger">*</span></label>
                            <input type="text" name="tipo_treino" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Fatin Treinu</label>
                            <input type="text" name="fatin_treino" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Data Hahú</label>
                            <input type="date" name="data_hahu" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Data Ikus</label>
                            <input type="date" name="data_ikus" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Durasaun</label>
                            <input type="text" name="durante" class="form-control" placeholder="ex: 3 Semana">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Sertifikadu</label>
                            <select name="sertifikadu" class="form-select">
                                <option value="0">La Iha Sertifikadu</option>
                                <option value="1">Iha Sertifikadu</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Observasaun</label>
                            <input type="text" name="obs" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Salva</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editFormacaoModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title"><i class="bi bi-pencil-square me-2"></i>Hadi'a Formasaun</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="editFormacaoForm">
                @csrf @method('PUT')
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tipu Treinamentu / Kursu <span class="text-danger">*</span></label>
                            <input type="text" name="tipo_treino" id="ef_tipo_treino" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Fatin Treinu</label>
                            <input type="text" name="fatin_treino" id="ef_fatin_treinu" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Data Hahú</label>
                            <input type="date" name="data_hahu" id="ef_data_hahu" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Data Ikus</label>
                            <input type="date" name="data_ikus" id="ef_data_ikus" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Durasaun</label>
                            <input type="text" name="durante" id="ef_durante" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Sertifikadu</label>
                            <select name="sertifikadu" id="ef_sertifikadu" class="form-select">
                                <option value="0">La Iha Sertifikadu</option>
                                <option value="1">Iha Sertifikadu</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Observasaun</label>
                            <input type="text" name="obs" id="ef_obs" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-warning"><i class="bi bi-save me-1"></i>Atualiza</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
function editFormacao(id, data) {
    document.getElementById('editFormacaoForm').action = '/funcionarios/{{ $funcionario->id }}/subforms/formacao/' + id;
    document.getElementById('ef_tipo_treino').value = data.tipo_treino || '';
    document.getElementById('ef_fatin_treinu').value = data.fatin_treino || '';
    document.getElementById('ef_data_hahu').value = data.data_hahu ? data.data_hahu.substring(0,10) : '';
    document.getElementById('ef_data_ikus').value = data.data_ikus ? data.data_ikus.substring(0,10) : '';
    document.getElementById('ef_durante').value = data.durante || '';
    document.getElementById('ef_sertifikadu').value = data.sertifikadu ? '1' : '0';
    document.getElementById('ef_obs').value = data.obs || '';
    new bootstrap.Modal(document.getElementById('editFormacaoModal')).show();
}
</script>

{{-- Modal Aumenta & Hadi'a Arkivu Eletróniku --}}
<div class="modal fade" id="addArquivoModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Aumenta Arkivu Eletróniku Foun</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('subforms.store', [$funcionario->id, 'arquivo']) }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Númeru</label>
                            <input type="text" name="numero" class="form-control" placeholder="ex: 1">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Grupu <span class="text-danger">*</span></label>
                            <input type="text" name="grupo" class="form-control" list="lista_grupu_arquivo" placeholder="Hili ka Ketik Grupu..." required>
                            <datalist id="lista_grupu_arquivo">
                                <option value="Identidade & Sivíl">
                                <option value="Kontratu & Nomeasaun">
                                <option value="Habilitasaun Akadémika">
                                <option value="Sertifikadu Formasaun">
                                <option value="Saláriu & Vencimentu">
                                <option value="Avaliasaun & Karreira">
                                <option value="Dokumentu Legál">
                                <option value="Outru">
                            </datalist>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Sub-Grupu</label>
                            <input type="text" name="sub_grupo" class="form-control" placeholder="ex: BI, Pasaporte, Sertidaun">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Númeru Identifikasaun / No. Dok</label>
                            <input type="text" name="no_identificacao" class="form-control" placeholder="No. Dok / Referénsia">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Data Emisaun</label>
                            <input type="date" name="emissao" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Data Validade</label>
                            <input type="date" name="validade" class="form-control">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Upload Ficheiru Dokumentu (PDF, JPG, PNG)</label>
                            <input type="file" name="arquivo_file" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx">
                            <small class="text-muted">Formatos aceites: PDF, JPG, PNG, DOC (Máx: 10MB)</small>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Observasaun</label>
                            <input type="text" name="obs" class="form-control" placeholder="Komentáriu ka nota adisionál...">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Salva Arkivu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editArquivoModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title"><i class="bi bi-pencil-square me-2"></i>Hadi'a Arkivu Eletróniku</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="editArquivoForm" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Númeru</label>
                            <input type="text" name="numero" id="ea_numero" class="form-control">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Grupu <span class="text-danger">*</span></label>
                            <input type="text" name="grupo" id="ea_grupo" class="form-control" list="lista_grupu_arquivo" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Sub-Grupu</label>
                            <input type="text" name="sub_grupo" id="ea_sub_grupo" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Númeru Identifikasaun / No. Dok</label>
                            <input type="text" name="no_identificacao" id="ea_no_identificacao" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Data Emisaun</label>
                            <input type="date" name="emissao" id="ea_emissao" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Data Validade</label>
                            <input type="date" name="validade" id="ea_validade" class="form-control">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Troka Ficheiru (Deixa mamuk se lakohi troka)</label>
                            <input type="file" name="arquivo_file" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx">
                            <small class="text-muted d-block mt-1" id="ea_current_file"></small>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Observasaun</label>
                            <input type="text" name="obs" id="ea_obs" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-warning"><i class="bi bi-save me-1"></i>Atualiza Arkivu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editArquivo(id, data) {
    document.getElementById('editArquivoForm').action = '/funcionarios/{{ $funcionario->id }}/subforms/arquivo/' + id;
    document.getElementById('ea_numero').value = data.numero || '';
    document.getElementById('ea_grupo').value = data.grupo || '';
    document.getElementById('ea_sub_grupo').value = data.sub_grupo || '';
    document.getElementById('ea_no_identificacao').value = data.no_identificacao || '';
    document.getElementById('ea_emissao').value = data.emissao ? data.emissao.substring(0,10) : '';
    document.getElementById('ea_validade').value = data.validade ? data.validade.substring(0,10) : '';
    document.getElementById('ea_obs').value = data.obs || '';
    
    const curFileSpan = document.getElementById('ea_current_file');
    if (data.arquivo_path) {
        curFileSpan.innerHTML = 'Ficheiru atual: <code>' + data.arquivo_path.split('/').pop() + '</code>';
    } else {
        curFileSpan.innerHTML = '';
    }

    new bootstrap.Modal(document.getElementById('editArquivoModal')).show();
}
</script>
@endif

<script>
document.addEventListener('DOMContentLoaded', function () {
    const urlParams = new URLSearchParams(window.location.search);
    const activeTab = urlParams.get('tab');
    if (activeTab) {
        const tabBtn = document.querySelector('#' + activeTab + '-tab');
        if (tabBtn) {
            new bootstrap.Tab(tabBtn).show();
        }
    }
});
</script>

@endsection