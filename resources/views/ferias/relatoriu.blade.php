@extends('layouts.app')

@section('title', 'Relatoriu Férias')
@section('page_title', 'Submenu Relatoriu Férias')

@section('content')
<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-header bg-dark text-white py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h6 class="fw-bold mb-0"><i class="bi bi-file-earmark-bar-graph-fill text-warning me-2"></i>Relatoriu Férias Funsionáriu</h6>
            <small class="text-white-50">Filtru tuir funsionáriu, diresaun, tinan, fulan no saldo licenca</small>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('ferias.relatoriu.print', request()->query()) }}" target="_blank" class="btn btn-warning btn-sm fw-bold text-dark">
                <i class="bi bi-printer-fill me-1"></i>Print
            </a>
            <a href="{{ route('ferias.relatoriu.pdf', request()->query()) }}" class="btn btn-danger btn-sm">
                <i class="bi bi-file-earmark-pdf-fill me-1"></i>Download PDF (A4 Portrait)
            </a>
            <a href="{{ route('ferias.excel', request()->query()) }}" class="btn btn-success btn-sm">
                <i class="bi bi-file-earmark-excel-fill me-1"></i>Export Excel
            </a>
        </div>
    </div>

    <div class="card-body p-3">
        <form action="{{ route('ferias.relatoriu') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-md-3">
                <label class="form-label small fw-semibold mb-1">Naran Funsionáriu</label>
                <select name="funsionariu_id" class="form-select form-select-sm">
                    <option value="">-- Funsionáriu Hotu --</option>
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}" {{ (string) request('funsionariu_id') === (string) $emp->id ? 'selected' : '' }}>{{ $emp->naran_kompletu }} ({{ $emp->numero_id }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label small fw-semibold mb-1">Diresaun Jerál / Gabinete</label>
                <select name="diresaun_geral" class="form-select form-select-sm">
                    <option value="">-- Hotu --</option>
                    @foreach($diresaunOptions as $dg)
                        <option value="{{ $dg }}" {{ request('diresaun_geral') === $dg ? 'selected' : '' }}>{{ $dg }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-1">
                <label class="form-label small fw-semibold mb-1">Tinan</label>
                <select name="year" class="form-select form-select-sm">
                    <option value="">Hotu</option>
                    @foreach($yearOptions as $y)
                        <option value="{{ $y }}" {{ (string) request('year') === (string) $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-semibold mb-1">Fulan</label>
                <select name="month" class="form-select form-select-sm">
                    <option value="">-- Hotu --</option>
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ (string) request('month') === (string) $m ? 'selected' : '' }}>{{ \Carbon\Carbon::create(null, $m, 1)->format('F') }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-12 col-md-2">
                <label class="form-label small fw-semibold mb-1">Status Saldo Licenca</label>
                <select name="status_saldo" class="form-select form-select-sm">
                    <option value="">-- Hotu --</option>
                    <option value="disponivel" {{ request('status_saldo') === 'disponivel' ? 'selected' : '' }}>Disponível (&gt; 5)</option>
                    <option value="hampir_habis" {{ request('status_saldo') === 'hampir_habis' ? 'selected' : '' }}>Besik Hotu (0–5)</option>
                    <option value="habis" {{ request('status_saldo') === 'habis' ? 'selected' : '' }}>Hotu / Negativu (&le; 0)</option>
                </select>
            </div>
            <div class="col-12 col-md-1 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1"><i class="bi bi-funnel"></i></button>
                <a href="{{ route('ferias.relatoriu') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Totals Summary Strip -->
<div class="row g-3 mb-3">
    <div class="col-6 col-md-3">
        <div class="p-3 bg-white rounded-3 shadow-sm border-start border-4 border-primary">
            <div class="small text-muted">Totál Rejistu</div>
            <div class="fs-4 fw-bold text-primary">{{ $totals['count'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="p-3 bg-white rounded-3 shadow-sm border-start border-4 border-warning">
            <div class="small text-muted">Total Loron Férias</div>
            <div class="fs-4 fw-bold text-warning">{{ $totals['loron'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="p-3 bg-white rounded-3 shadow-sm border-start border-4 border-info">
            <div class="small text-muted">Total Loron Licenca</div>
            <div class="fs-4 fw-bold text-info">{{ (int) $totals['licenca'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="p-3 bg-white rounded-3 shadow-sm border-start border-4 border-success">
            <div class="small text-muted">Total Restu Loron Licenca</div>
            <div class="fs-4 fw-bold text-success">{{ (int) $totals['restu'] }}</div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0 small">
                <thead class="table-dark">
                    <tr>
                        <th class="text-center">#</th>
                        <th>Naran Kompletu</th>
                        <th>Diresaun Jerál</th>
                        <th>Loron Hahu</th>
                        <th>Data Remata</th>
                        <th class="text-center">Total Loron</th>
                        <th>Data Hahu Servico</th>
                        <th class="text-end">Total Loron Licenca</th>
                        <th class="text-end">Restu Loron Licenca</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $idx => $rec)
                        <tr>
                            <td class="text-center">{{ $idx + 1 }}</td>
                            <td class="fw-bold">{{ $rec->funcionario?->naran_kompletu ?? '-' }}</td>
                            <td>{{ $rec->funcionario?->diresaun_geral ?? '-' }}</td>
                            <td>{{ $rec->loron_hahu?->format('d/m/Y') ?? '-' }}</td>
                            <td>{{ $rec->data_remata?->format('d/m/Y') ?? '-' }}</td>
                            <td class="text-center fw-bold">{{ $rec->total_loron }}</td>
                            <td>{{ $rec->data_hahu_servico?->format('d/m/Y') ?? '-' }}</td>
                            <td class="text-end font-monospace">{{ (int) $rec->total_loron_licenca }}</td>
                            <td class="text-end font-monospace fw-bold {{ (int)$rec->restu_loron_licenca < 0 ? 'text-danger' : 'text-success' }}">{{ (int) $rec->restu_loron_licenca }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center py-4 text-muted">La iha dadus relatóriu tuir filtru.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
