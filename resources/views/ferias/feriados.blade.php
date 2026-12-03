@extends('layouts.app')

@section('title', 'Kalendáriu Feriadu Nasionál')
@section('page_title', 'Definisaun Feriadu Nasionál & Espesiál (Mapa Férias)')

@section('content')
<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-header bg-dark text-white py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h6 class="fw-bold mb-0"><i class="bi bi-calendar-event-fill text-warning me-2"></i>Kalendáriu Feriadu Nasionál Timor-Leste (<code>ferias_feriados</code>)</h6>
            <small class="text-white-50">Feriadu ne'ebé monu iha Segunda–Sexta sei esklui automátiku husi kálkulu Total Loron Férias</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('ferias.index') }}" class="btn btn-outline-light btn-sm"><i class="bi bi-arrow-left me-1"></i>Mapa Férias</a>
            @if(auth()->user()->isAdmin())
                <button type="button" class="btn btn-warning btn-sm fw-bold text-dark" data-bs-toggle="modal" data-bs-target="#modalAddFeriado">
                    <i class="bi bi-plus-circle-fill me-1"></i>Aumenta Feriadu
                </button>
            @endif
        </div>
    </div>

    <div class="card-body p-3">
        <form action="{{ route('ferias.feriados.index') }}" method="GET" class="row g-2 align-items-end mb-3">
            <div class="col-12 col-md-3">
                <label class="form-label small fw-semibold mb-1">Filtru tuir Tinan</label>
                <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">-- Tinan Hotu --</option>
                    @foreach($years as $y)
                        <option value="{{ $y }}" {{ (string)$year === (string)$y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th style="width: 45px;" class="text-center">#</th>
                        <th>Data Feriadu</th>
                        <th>Loron</th>
                        <th>Naran Feriadu</th>
                        <th>Tipo Feriadu</th>
                        <th>Deskrisaun</th>
                        @if(auth()->user()->isAdmin())
                            <th style="width: 110px;" class="text-center">Asaun</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($feriados as $idx => $f)
                        <tr>
                            <td class="text-center">{{ $idx + 1 }}</td>
                            <td class="fw-bold font-monospace">{{ $f->data_feriado?->format('d/m/Y') }}</td>
                            <td>
                                {{ $f->data_feriado?->format('l') }}
                                @if($f->data_feriado && $f->data_feriado->isWeekend())
                                    <span class="badge bg-secondary ms-1">Fim de Semana</span>
                                @endif
                            </td>
                            <td class="fw-semibold text-dark">{{ $f->naran_feriado }}</td>
                            <td><span class="badge bg-danger">{{ $f->tipo_feriado }}</span></td>
                            <td>{{ $f->deskrisaun ?: '-' }}</td>
                            @if(auth()->user()->isAdmin())
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" data-bs-toggle="modal" data-bs-target="#modalEditFeriado{{ $f->id }}"><i class="bi bi-pencil-square"></i></button>
                                    @if(auth()->user()->isSuperAdmin())
                                        <form action="{{ route('ferias.feriados.destroy', $f->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hamoos feriadu ne\'e?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2"><i class="bi bi-trash"></i></button>
                                        </form>
                                    @endif
                                </td>
                            @endif
                        </tr>

                        @if(auth()->user()->isAdmin())
                            <div class="modal fade" id="modalEditFeriado{{ $f->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <form action="{{ route('ferias.feriados.update', $f->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-content">
                                            <div class="modal-header bg-primary text-white">
                                                <h6 class="modal-title fw-bold">Edita Feriadu</h6>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold">Naran Feriadu <span class="text-danger">*</span></label>
                                                    <input type="text" name="naran_feriado" class="form-control" value="{{ $f->naran_feriado }}" required>
                                                </div>
                                                <div class="row g-2 mb-3">
                                                    <div class="col-6">
                                                        <label class="form-label small fw-bold">Data Feriadu <span class="text-danger">*</span></label>
                                                        <input type="date" name="data_feriado" class="form-control" value="{{ optional($f->data_feriado)->format('Y-m-d') }}" required>
                                                    </div>
                                                    <div class="col-6">
                                                        <label class="form-label small fw-bold">Tipo Feriadu <span class="text-danger">*</span></label>
                                                        <select name="tipo_feriado" class="form-select" required>
                                                            @foreach(\App\Models\FeriasFeriado::TIPOS as $tp)
                                                                <option value="{{ $tp }}" {{ $f->tipo_feriado === $tp ? 'selected' : '' }}>{{ $tp }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="mb-0">
                                                    <label class="form-label small fw-bold">Deskrisaun</label>
                                                    <textarea name="deskrisaun" class="form-control" rows="2">{{ $f->deskrisaun }}</textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                                                <button type="submit" class="btn btn-primary btn-sm">Atualiza</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endif
                    @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted">Seidauk iha rejistu feriadu iha kalendáriu.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if(auth()->user()->isAdmin())
<div class="modal fade" id="modalAddFeriado" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('ferias.feriados.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <h6 class="modal-title fw-bold"><i class="bi bi-plus-circle text-warning me-2"></i>Aumenta Feriadu Foun</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Naran Feriadu <span class="text-danger">*</span></label>
                        <input type="text" name="naran_feriado" class="form-control" placeholder="Ex: Dia da Restauração da Independência" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Data Feriadu <span class="text-danger">*</span></label>
                            <input type="date" name="data_feriado" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Tipo Feriadu <span class="text-danger">*</span></label>
                            <select name="tipo_feriado" class="form-select" required>
                                @foreach(\App\Models\FeriasFeriado::TIPOS as $tp)
                                    <option value="{{ $tp }}">{{ $tp }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">Deskrisaun</label>
                        <textarea name="deskrisaun" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-primary btn-sm">Grava Feriadu</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
