@extends('layouts.app')

@section('title', 'Relatóriu & Esportasaun')
@section('page_title', 'Sentru Relatóriu & Esportasaun')

@section('content')
<!-- Header Card -->
<div class="card border-0 shadow-sm rounded-3 bg-white p-4 mb-4">
    <div class="row align-items-center">
        <div class="col-12 col-md-8">
            <h5 class="fw-bold text-primary mb-1"><i class="bi bi-file-earmark-bar-graph-fill me-2"></i>Jera Relatóriu Ofisiál Funsionáriu MI</h5>
            <p class="text-muted small mb-0">Hili filtru tuir nesesidade hodi esporta dadus kompletu ba formatu <strong>Microsoft Excel (.csv / .xls)</strong> ka <strong>Dokumentu PDF</strong> ho timbre ofisiál.</p>
        </div>
        <div class="col-12 col-md-4 text-md-end mt-3 mt-md-0 d-flex gap-2 justify-content-md-end">
            <a href="{{ route('relatorios.excel', request()->all()) }}" class="btn btn-success shadow-sm">
                <i class="bi bi-file-earmark-excel-fill me-1"></i>Esporta ba Excel
            </a>
            <a href="{{ route('relatorios.pdf', request()->all()) }}" target="_blank" class="btn btn-danger shadow-sm">
                <i class="bi bi-file-earmark-pdf-fill me-1"></i>Imprime / PDF
            </a>
        </div>
    </div>
</div>

<!-- Filter Box -->
<div class="card border-0 shadow-sm rounded-3 bg-white p-3 mb-4">
    <h6 class="fw-bold text-dark mb-3"><i class="bi bi-funnel-fill text-primary me-2"></i>Filtru Relatóriu</h6>
    <form action="{{ route('relatorios.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-12 col-md-3">
            <input type="text" name="buka" class="form-control" placeholder="Buka naran, ID, kargu..." value="{{ request('buka') }}">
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
            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-1"></i>Aplika</button>
            <a href="{{ route('relatorios.index') }}" class="btn btn-outline-secondary" title="Hamoos"><i class="bi bi-arrow-counterclockwise"></i></a>
        </div>
    </form>
</div>

<!-- Preview Table -->
<div class="card border-0 shadow-sm rounded-3 bg-white mb-4">
    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
        <div>
            <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-table text-primary me-2"></i>Pré-vizualizasaun Dadus ba Relatóriu</h6>
            <small class="text-muted">Total funsionáriu ne'ebé filtra ona: <strong>{{ $funcionarios->count() }}</strong></small>
        </div>
        <span class="badge bg-light text-dark border">
            Totál Vensimentu Salariál: <strong>${{ number_format($funcionarios->sum('vencimento_salario'), 2) }}</strong>
        </span>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr class="small text-uppercase">
                    <th>No.</th>
                    <th>Númeru ID</th>
                    <th>Naran Kompletu</th>
                    <th>Jéneru</th>
                    <th>Munisípiu</th>
                    <th>Relasaun Jurídiku</th>
                    <th>Kargu / Pozisaun</th>
                    <th>Grau & Eskalaun</th>
                    <th>Vensimentu</th>
                    <th>Telemóvel</th>
                    <th class="text-end">Ficha PDF</th>
                </tr>
            </thead>
            <tbody>
                @forelse($funcionarios as $idx => $f)
                <tr>
                    <td class="text-muted small">{{ $idx + 1 }}</td>
                    <td><span class="badge bg-secondary font-monospace">{{ $f->numero_id }}</span></td>
                    <td>
                        <strong class="text-dark">{{ $f->titlu ? $f->titlu . ' ' : '' }}{{ $f->naran_kompletu }}</strong>
                    </td>
                    <td>{{ $f->sexo }}</td>
                    <td><small>{{ $f->municipio_hela ?? 'Díli' }}</small></td>
                    <td>
                        <span class="badge {{ $f->relasaun_juridiku === 'Permanente' ? 'bg-success' : 'bg-warning text-dark' }}">
                            {{ $f->relasaun_juridiku }}
                        </span>
                    </td>
                    <td><small>{{ $f->cargo ?? '-' }}</small></td>
                    <td>Grau {{ $f->grau ?? '-' }} ({{ $f->escalao ?? '-' }})</td>
                    <td class="fw-bold text-primary">${{ number_format($f->vencimento_salario, 2) }}</td>
                    <td><small>{{ $f->numero_mobile ?? '-' }}</small></td>
                    <td class="text-end">
                        <a href="{{ route('relatorios.ficha', $f->id) }}" target="_blank" class="btn btn-sm btn-outline-danger" title="Haree / Imprime Ficha Individuál">
                            <i class="bi bi-file-earmark-person"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="11" class="text-center py-5 text-muted">
                        La iha dadus atu hatudu tuir filtru ne'e.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
