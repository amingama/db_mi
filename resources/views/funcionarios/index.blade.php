@extends('layouts.app')

@section('title', 'Dadus Funsionáriu')
@section('page_title', 'Dadus Funsionáriu (Servidór Públiku MI)')

@section('content')
@if(auth()->user()->isUser())
<div class="alert alert-info border-0 shadow-sm rounded-3 py-2 px-3 mb-3 d-flex align-items-center">
    <i class="bi bi-shield-lock-fill text-info fs-5 me-2"></i>
    <small class="mb-0">Ita-boot tama hanesan <strong>Utilizador Konsulta</strong>. Sistema hatudu de'it ita-nia dadus pessoál rasik.</small>
</div>
@elseif(auth()->user()->hasDiresaunScope())
<div class="alert alert-primary border-0 shadow-sm rounded-3 py-2 px-3 mb-3 d-flex align-items-center">
    <i class="bi bi-building-lock text-primary fs-5 me-2"></i>
    <small class="mb-0">
        Dadus funsionáriu filtradu automatikamente tuir ita-nia kobertura:
        @if(auth()->user()->getScopedDiresaunGeral())
            <strong>{{ auth()->user()->getScopedDiresaunGeral() }}</strong>
        @endif
        @if(auth()->user()->getScopedDiresaunGeral() && auth()->user()->getScopedDiresaunNacional())
            &bull;
        @endif
        @if(auth()->user()->getScopedDiresaunNacional())
            <strong>{{ auth()->user()->getScopedDiresaunNacional() }}</strong>
        @endif
    </small>
</div>
@endif

<!-- Filter Card -->
<div class="card border-0 shadow-sm rounded-3 mb-4 bg-white p-3">
    <form action="{{ route('funcionarios.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-12 col-md-3">
            <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                <input type="text" name="buka" class="form-control" placeholder="Buka naran, ID, kargu..." value="{{ request('buka') }}">
            </div>
        </div>

        <div class="col-6 col-md-2">
            <select name="municipio" class="form-select">
                <option value="">-- Munisípiu Hotu --</option>
                @foreach($municipiosList as $mun)
                    <option value="{{ $mun }}" {{ request('municipio') == $mun ? 'selected' : '' }}>{{ $mun }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-6 col-md-2">
            <select name="relasaun_juridiku" class="form-select">
                <option value="">-- Relasaun Jurídiku --</option>
                @foreach($regimesList as $reg)
                    <option value="{{ $reg }}" {{ request('relasaun_juridiku') == $reg ? 'selected' : '' }}>{{ $reg }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-6 col-md-2">
            <select name="grau" class="form-select">
                <option value="">-- Grau Salariál --</option>
                @foreach($grausList as $gr)
                    <option value="{{ $gr }}" {{ request('grau') == $gr ? 'selected' : '' }}>Grau {{ $gr }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-6 col-md-1">
            <select name="sexo" class="form-select">
                <option value="">-- Jéneru --</option>
                <option value="MANE" {{ request('sexo') == 'MANE' ? 'selected' : '' }}>Mane</option>
                <option value="FETO" {{ request('sexo') == 'FETO' ? 'selected' : '' }}>Feto</option>
            </select>
        </div>

        <div class="col-12 col-md-2 d-flex gap-1 justify-content-end">
            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel-fill me-1"></i>Filtru</button>
            <a href="{{ route('funcionarios.index') }}" class="btn btn-outline-secondary" title="Hamoos Filtru"><i class="bi bi-arrow-counterclockwise"></i></a>
        </div>
    </form>
</div>

<!-- Header and Actions -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <span class="text-muted small">Totál Rejistu: <strong>{{ $funcionarios->total() }}</strong> funsionáriu</span>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('relatorios.excel', request()->all()) }}" class="btn btn-outline-success btn-sm shadow-sm">
            <i class="bi bi-file-earmark-excel me-1"></i>Esporta ba Excel
        </a>
        <a href="{{ route('relatorios.pdf', request()->all()) }}" target="_blank" class="btn btn-outline-danger btn-sm shadow-sm">
            <i class="bi bi-printer me-1"></i>Imprime / PDF
        </a>
        @if(auth()->user()->isAdmin())
        <a href="{{ route('funcionarios.create') }}" class="btn btn-primary btn-sm shadow-sm">
            <i class="bi bi-person-plus-fill me-1"></i>Rejistu Funsionáriu Foun
        </a>
        @endif
    </div>
</div>

<!-- Table Card -->
<div class="card border-0 shadow-sm rounded-3 bg-white overflow-hidden mb-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr class="small text-uppercase">
                    <th style="width: 120px;">Númeru ID</th>
                    <th>Naran Kompletu</th>
                    <th>Jéneru</th>
                    <th>Munisípiu Hela</th>
                    <th>Relasaun Jurídiku</th>
                    <th>Kargu / Pozisaun</th>
                    <th>Grau & Eskalaun</th>
                    <th>Vensimentu</th>
                    <th>Status</th>
                    <th class="text-end" style="width: 140px;">Asaun</th>
                </tr>
            </thead>
            <tbody>
                @forelse($funcionarios as $f)
                <tr class="{{ $f->status_servisu === 'Falecidu' ? 'table-danger bg-danger bg-opacity-10' : '' }}">
                    <td>
                        <span class="badge bg-secondary font-monospace">{{ $f->numero_id }}</span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            @if($f->fotografia && file_exists(public_path($f->fotografia)))
                                <img src="{{ asset($f->fotografia) }}" alt="" class="rounded-circle object-fit-cover shadow-sm border {{ $f->status_servisu === 'Falecidu' ? 'border-danger border-2' : '' }}" style="width: 38px; height: 38px; min-width: 38px;">
                            @else
                                <div class="rounded-circle {{ $f->status_servisu === 'Falecidu' ? 'bg-danger bg-opacity-10 text-danger border border-danger' : 'bg-primary bg-opacity-10 text-primary' }} d-flex align-items-center justify-content-center shadow-sm" style="width: 38px; height: 38px; min-width: 38px; font-size: 1.1rem;">
                                    @if($f->status_servisu === 'Falecidu')
                                        <i class="bi bi-flower1"></i>
                                    @elseif($f->sexo === 'FETO')
                                        <i class="bi bi-person-heart"></i>
                                    @else
                                        <i class="bi bi-person"></i>
                                    @endif
                                </div>
                            @endif
                            <div>
                                <div class="fw-bold {{ $f->status_servisu === 'Falecidu' ? 'text-danger' : 'text-dark' }}">
                                    {{ $f->titlu ? $f->titlu . ' ' : '' }}{{ $f->naran_kompletu }}
                                    @if($f->status_servisu === 'Falecidu')
                                        <span class="badge bg-danger ms-1" style="font-size: 0.65rem;"><i class="bi bi-flower1 me-1"></i>Falecidu</span>
                                    @endif
                                </div>
                                <small class="text-muted"><i class="bi bi-envelope me-1"></i>{{ $f->email ?? 'La iha email' }}</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        @if($f->sexo === 'MANE')
                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary"><i class="bi bi-gender-male me-1"></i>Mane</span>
                        @else
                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger"><i class="bi bi-gender-female me-1"></i>Feto</span>
                        @endif
                    </td>
                    <td><small>{{ $f->municipio_hela ?? 'Díli' }}</small></td>
                    <td>
                        @if($f->relasaun_juridiku === 'Permanente')
                            <span class="badge bg-success bg-opacity-10 text-success border border-success">Permanente</span>
                        @elseif($f->relasaun_juridiku === 'Nomeação Política')
                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary">Nomeasaun Polítika</span>
                        @else
                            <span class="badge bg-warning bg-opacity-10 text-dark border border-warning">{{ $f->relasaun_juridiku ?? 'Kontratu' }}</span>
                        @endif
                    </td>
                    <td>
                        <small class="fw-semibold text-dark">{{ $f->cargo ?? '-' }}</small>
                        @if($f->kargo_actual)
                            <br><span class="badge bg-light text-primary border" style="font-size: 0.7rem;">{{ $f->kargo_actual }}</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border">
                            Grau {{ $f->grau ?? '-' }} ({{ $f->escalao ?? '-' }})
                        </span>
                    </td>
                    <td class="fw-bold text-primary">
                        ${{ number_format($f->vencimento_salario, 2) }}
                    </td>
                    <td>
                        @if($f->status_servisu === 'Ativu')
                            <span class="badge bg-success">{{ $f->status_servisu }}</span>
                        @elseif($f->status_servisu === 'Falecidu')
                            <span class="badge bg-danger shadow-sm"><i class="bi bi-flower1 me-1"></i>Falecidu</span>
                            @if($f->data_falecidu)
                                <br><small class="text-danger fw-semibold" style="font-size: 0.72rem;"><i class="bi bi-calendar-x me-1"></i>{{ $f->data_falecidu->format('d/m/Y') }} {{ $f->idade_ikus ? '(' . $f->idade_ikus . ' Tinan)' : '' }}</small>
                            @endif
                        @elseif($f->status_servisu === 'Suspensaun')
                            <span class="badge bg-danger">{{ $f->status_servisu }}</span>
                        @elseif($f->status_servisu === 'Reformadu')
                            <span class="badge bg-info text-dark">{{ $f->status_servisu }}</span>
                        @else
                            <span class="badge bg-warning text-dark">{{ $f->status_servisu }}</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('funcionarios.show', $f->id) }}" class="btn btn-outline-primary" title="Haree Detallu">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if(auth()->user()->isAdmin())
                            <a href="{{ route('funcionarios.edit', $f->id) }}" class="btn btn-outline-secondary" title="Hadi'a (Edita)">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            @endif
                            @if(auth()->user()->isSuperAdmin())
                            <button type="button" class="btn btn-outline-danger" title="Apaga" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $f->id }}">
                                <i class="bi bi-trash"></i>
                            </button>
                            @endif
                        </div>

                        @if(auth()->user()->isSuperAdmin())
                        <!-- Delete Confirmation Modal -->
                        <div class="modal fade" id="deleteModal{{ $f->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow">
                                    <div class="modal-header bg-danger text-white">
                                        <h6 class="modal-title fw-bold"><i class="bi bi-exclamation-triangle-fill me-2"></i>Konfirmasaun Apaga Funsionáriu</h6>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body text-start py-4">
                                        <p class="mb-2">Ita-boot iha serteza tebes atu apaga funsionáriu tuir mai ne'e husi baze de dadus?</p>
                                        <div class="p-3 bg-light rounded-2 border">
                                            <strong>{{ $f->naran_kompletu }}</strong><br>
                                            <span class="text-muted small">Númeru ID: {{ $f->numero_id }} | Kargu: {{ $f->cargo }}</span>
                                        </div>
                                        <small class="text-danger d-block mt-2"><i class="bi bi-info-circle me-1"></i>Asaun ne'e la bele kansela fali depois de apaga.</small>
                                    </div>
                                    <div class="modal-footer bg-light">
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                                        <form action="{{ route('funcionarios.destroy', $f->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Sin, Apaga Dadus</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                        La hetan dadus funsionáriu tuir filtru ne'ebé ita-boot hili.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($funcionarios->hasPages())
    <div class="card-footer bg-white border-top py-3 d-flex justify-content-center">
        {{ $funcionarios->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
