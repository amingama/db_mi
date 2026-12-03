@extends('layouts.app')

@section('title', 'Mapa Férias Funsionáriu')
@section('page_title', 'Mapa Férias Funsionáriu (Ministério do Interior)')

@section('content')
@if($errors->any())
    <div class="alert alert-danger py-2 small mb-3">
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- 1. 5 Statistic Cards -->
<div class="row g-3 mb-3">
    <div class="col-6 col-md-4 col-xl">
        <div class="card border-0 shadow-sm rounded-3 h-100 border-start border-4 border-primary">
            <div class="card-body py-3 px-3">
                <div class="text-muted small fw-semibold">Total Pegawai</div>
                <div class="fs-3 fw-bold text-primary">{{ $stats['total_employees'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl">
        <div class="card border-0 shadow-sm rounded-3 h-100 border-start border-4 border-info">
            <div class="card-body py-3 px-3">
                <div class="text-muted small fw-semibold">Foti Férias</div>
                <div class="fs-3 fw-bold text-info">{{ $stats['employees_on_ferias'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl">
        <div class="card border-0 shadow-sm rounded-3 h-100 border-start border-4 border-warning">
            <div class="card-body py-3 px-3">
                <div class="text-muted small fw-semibold">Total Loron Férias</div>
                <div class="fs-3 fw-bold text-warning">{{ $stats['total_loron'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-6 col-xl">
        <div class="card border-0 shadow-sm rounded-3 h-100 border-start border-4 border-success">
            <div class="card-body py-3 px-3">
                <div class="text-muted small fw-semibold">Total Saldo Licenca</div>
                <div class="fs-3 fw-bold text-success">{{ (int) $stats['total_restu_saldo'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl">
        <div class="card border-0 shadow-sm rounded-3 h-100 border-start border-4 border-danger">
            <div class="card-body py-3 px-3">
                <div class="text-muted small fw-semibold">Saldo Hotu / Negativu</div>
                <div class="fs-3 fw-bold text-danger">{{ $stats['employees_saldo_habis'] }}</div>
            </div>
        </div>
    </div>
</div>

<!-- 2. 3 Charts (Month, Diresaun Jerál, Year) -->
<div class="row g-3 mb-4">
    <div class="col-12 col-lg-5">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-header bg-white py-2 px-3 border-bottom">
                <h6 class="fw-bold mb-0 small text-dark"><i class="bi bi-bar-chart-fill text-primary me-2"></i>Férias tuir Fulan ({{ $chartYear }})</h6>
            </div>
            <div class="card-body" style="height: 220px;">
                <canvas id="feriasMonthChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-header bg-white py-2 px-3 border-bottom">
                <h6 class="fw-bold mb-0 small text-dark"><i class="bi bi-pie-chart-fill text-warning me-2"></i>Férias tuir Diresaun Jerál</h6>
            </div>
            <div class="card-body" style="height: 220px;">
                <canvas id="feriasDiresaunChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-3">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-header bg-white py-2 px-3 border-bottom">
                <h6 class="fw-bold mb-0 small text-dark"><i class="bi bi-graph-up text-success me-2"></i>Férias tuir Tinan</h6>
            </div>
            <div class="card-body" style="height: 220px;">
                <canvas id="feriasYearChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- 3. Filter, Actions & Export Card -->
<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-header bg-dark text-white py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h6 class="fw-bold mb-0"><i class="bi bi-calendar-check-fill text-warning me-2"></i>Jestaun &amp; Kontrole Mapa Férias</h6>
            <small class="text-white-50" style="font-size: 0.74rem;">Totál dadus filtradu: <strong>{{ $feriasList->total() }}</strong> &bull; Sábado, Domingo &amp; Feriadu Públiku esklui automátiku</small>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @if(auth()->user()->isAdmin())
                <button type="button" class="btn btn-warning btn-sm fw-bold text-dark" data-bs-toggle="modal" data-bs-target="#modalAddFerias">
                    <i class="bi bi-plus-circle-fill me-1"></i>Aumenta Férias
                </button>
            @endif
            @if(auth()->user()->isAdmin() && \App\Models\AttendancePermission::isUserAuthorized(auth()->user()))
                <a href="{{ route('attendance.holidays.index') }}" class="btn btn-outline-light btn-sm" title="Haree ka jestaun Feriadu Públiku iha Absensia Digital">
                    <i class="bi bi-calendar-event me-1"></i>Feriadu Públiku
                </a>
            @endif
            <a href="{{ route('ferias.relatoriu.print', request()->query()) }}" target="_blank" class="btn btn-primary btn-sm">
                <i class="bi bi-printer-fill me-1"></i>Print
            </a>
            <a href="{{ route('ferias.relatoriu.pdf', request()->query()) }}" class="btn btn-danger btn-sm">
                <i class="bi bi-file-earmark-pdf-fill me-1"></i>Download PDF
            </a>
            <a href="{{ route('ferias.excel', request()->query()) }}" class="btn btn-success btn-sm">
                <i class="bi bi-file-earmark-excel-fill me-1"></i>Export Excel
            </a>
        </div>
    </div>

    <div class="card-body p-3">
        <form action="{{ route('ferias.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-md-3">
                <label class="form-label small fw-semibold mb-1">Naran Kompletu / ID</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Buka funsionáriu..." value="{{ request('search') }}">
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
                <label class="form-label small fw-semibold mb-1">Ordena tuir</label>
                <select name="sort_by" class="form-select form-select-sm">
                    <option value="loron_hahu" {{ request('sort_by', 'loron_hahu') === 'loron_hahu' ? 'selected' : '' }}>Loron Hahu</option>
                    <option value="data_remata" {{ request('sort_by') === 'data_remata' ? 'selected' : '' }}>Data Remata</option>
                    <option value="data_hahu_servico" {{ request('sort_by') === 'data_hahu_servico' ? 'selected' : '' }}>Data Hahu Servico</option>
                    <option value="total_loron" {{ request('sort_by') === 'total_loron' ? 'selected' : '' }}>Total Loron</option>
                    <option value="restu_loron_licenca" {{ request('sort_by') === 'restu_loron_licenca' ? 'selected' : '' }}>Restu Licenca</option>
                </select>
            </div>
            <div class="col-12 col-md-1 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1" title="Filtru"><i class="bi bi-search"></i></button>
                <a href="{{ route('ferias.index') }}" class="btn btn-outline-secondary btn-sm" title="Reset"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- 4. Main Mapa Férias Table -->
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr class="text-uppercase" style="font-size: 0.74rem;">
                        <th class="text-center" style="width: 48px;">No.</th>
                        <th>Naran Kompletu</th>
                        <th>Loron Hahu</th>
                        <th>Data Remata</th>
                        <th class="text-center">Total Loron</th>
                        <th>Data Hahu Servico</th>
                        <th class="text-end">Total Licenca</th>
                        <th class="text-end">Restu Licenca</th>
                        <th class="text-center" style="min-width: 215px;">Aksaun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($feriasList as $idx => $rec)
                        @php
                            $emp = $rec->funcionario;
                            $balStatus = $rec->balance_status;
                            $balClass = match($balStatus) {
                                'negativu', 'hotu' => 'bg-danger text-white',
                                'besik_hotu'       => 'bg-warning text-dark',
                                default            => 'bg-success text-white',
                            };
                            $balLabel = match($balStatus) {
                                'negativu'   => 'Saldo Negativu',
                                'hotu'       => 'Saldo Hotu',
                                'besik_hotu' => 'Hampir Habis',
                                default      => 'Disponível',
                            };
                        @endphp
                        <tr>
                            <td class="text-center text-muted fw-semibold">{{ $feriasList->firstItem() + $idx }}</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $emp?->naran_kompletu ?? '-' }}</div>
                                <div class="text-muted" style="font-size: 0.72rem;">
                                    <span class="font-monospace text-primary">{{ $emp?->numero_id ?? '-' }}</span>
                                    &bull; {{ $emp?->diresaun_geral ?? '-' }}
                                </div>
                            </td>
                            <td>{{ $rec->loron_hahu ? $rec->loron_hahu->format('d/m/Y') : '-' }}</td>
                            <td>{{ $rec->data_remata ? $rec->data_remata->format('d/m/Y') : '-' }}</td>
                            <td class="text-center"><span class="badge bg-primary fs-6">{{ $rec->total_loron }}</span></td>
                            <td>{{ $rec->data_hahu_servico ? $rec->data_hahu_servico->format('d/m/Y') : '-' }}</td>
                            <td class="text-end font-monospace fw-semibold">{{ (int) $rec->total_loron_licenca }}</td>
                            <td class="text-end">
                                <span class="badge {{ $balClass }} font-monospace fs-6">{{ (int) $rec->restu_loron_licenca }}</span>
                                <div style="font-size: 0.68rem;" class="mt-1 fw-bold {{ $balStatus === 'negativu' || $balStatus === 'hotu' ? 'text-danger' : ($balStatus === 'besik_hotu' ? 'text-warning' : 'text-success') }}">
                                    {{ $balLabel }}
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('ferias.show', $rec->id) }}" class="btn btn-outline-primary" title="Haree Detallu"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('ferias.print', $rec->id) }}" target="_blank" class="btn btn-outline-dark" title="Print"><i class="bi bi-printer"></i></a>
                                    <a href="{{ route('ferias.pdf', $rec->id) }}" class="btn btn-outline-danger" title="Download PDF"><i class="bi bi-file-earmark-pdf"></i></a>
                                    @if(auth()->user()->isAdmin())
                                        <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalEditFerias{{ $rec->id }}" title="Edita"><i class="bi bi-pencil-square"></i></button>
                                    @endif
                                    @if(auth()->user()->isSuperAdmin())
                                        <form action="{{ route('ferias.destroy', $rec->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tebes atu hamoos rejistu férias ne\'e?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm" title="Delete"><i class="bi bi-trash"></i></button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>

                        @if(auth()->user()->isAdmin())
                            <!-- Edita Modal -->
                            <div class="modal fade" id="modalEditFerias{{ $rec->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <form action="{{ route('ferias.update', $rec->id) }}" method="POST" class="ferias-calc-form" data-emp-id="{{ $rec->funsionariu_id }}" data-record-id="{{ $rec->id }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-content">
                                            <div class="modal-header bg-primary text-white">
                                                <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edita Férias &bull; {{ $emp?->naran_kompletu }}</h6>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row g-3">
                                                    <div class="col-12 col-md-4">
                                                        <label class="form-label small fw-bold">Loron Hahu <span class="text-danger">*</span></label>
                                                        <input type="date" name="loron_hahu" class="form-control js-loron-hahu" value="{{ optional($rec->loron_hahu)->format('Y-m-d') }}" required>
                                                    </div>
                                                    <div class="col-12 col-md-4">
                                                        <label class="form-label small fw-bold">Data Remata <span class="text-danger">*</span></label>
                                                        <input type="date" name="data_remata" class="form-control js-data-remata" value="{{ optional($rec->data_remata)->format('Y-m-d') }}" required>
                                                    </div>
                                                    <div class="col-12 col-md-4">
                                                        <label class="form-label small fw-bold">Total Loron <span class="badge bg-secondary">Auto</span></label>
                                                        <input type="number" step="1" min="0" name="total_loron" class="form-control bg-light fw-bold text-primary js-total-loron" value="{{ (int)$rec->total_loron }}" readonly>
                                                    </div>
                                                    <div class="col-12 col-md-4">
                                                        <label class="form-label small fw-bold">Data Hahu Servico</label>
                                                        <input type="date" name="data_hahu_servico" class="form-control js-hahu-servico" value="{{ optional($rec->data_hahu_servico)->format('Y-m-d') }}">
                                                    </div>
                                                    <div class="col-12 col-md-4">
                                                        <label class="form-label small fw-bold">Total Loron Licenca <span class="badge bg-secondary">Auto</span></label>
                                                        <input type="number" step="1" min="0" inputmode="numeric" name="total_loron_licenca" class="form-control bg-light fw-bold js-total-licenca" value="{{ (int) $rec->total_loron_licenca }}" readonly required>
                                                        <small class="text-muted js-licenca-note" style="font-size: 0.7rem;">Automátiku tuir Klasifikasaun Servisu &amp; saldu tinan ne'e.</small>
                                                    </div>
                                                    <div class="col-12 col-md-4">
                                                        <label class="form-label small fw-bold">Restu Loron Licenca <span class="badge bg-secondary">Auto</span></label>
                                                        <input type="number" step="1" name="restu_loron_licenca" class="form-control bg-light fw-bold js-restu-licenca {{ (int)$rec->restu_loron_licenca < 0 ? 'text-danger' : 'text-success' }}" value="{{ (int) $rec->restu_loron_licenca }}" readonly>
                                                    </div>
                                                    <div class="col-12 d-none js-quota-exhausted-alert">
                                                        <div class="alert alert-danger py-2 small mb-0"><i class="bi bi-x-octagon-fill me-1"></i><strong>Saldo Férias Hotu Ona (0)!</strong> Funsionáriu ne'e labele foti férias tan iha tinan ne'e.</div>
                                                    </div>
                                                    <div class="col-12 d-none js-negative-alert">
                                                        <div class="alert alert-danger py-2 small mb-0"><i class="bi bi-exclamation-triangle-fill me-1"></i><strong>Saldo Negativu!</strong> Restu Loron Licenca menus liu zero (negativu) — dadus labele grava.</div>
                                                    </div>
                                                    <div class="col-12">
                                                        <label class="form-label small fw-bold">Observasaun</label>
                                                        <textarea name="observasaun" class="form-control" rows="2">{{ $rec->observasaun }}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                                                <button type="submit" class="btn btn-primary btn-sm js-submit-ferias"><i class="bi bi-save me-1"></i>Atualiza Férias</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endif
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <i class="bi bi-calendar-x fs-2 d-block mb-2"></i>Seidauk iha rejistu Mapa Férias.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($feriasList->hasPages())
        <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center py-2 px-3">
            <small class="text-muted">Hatudu {{ $feriasList->firstItem() }}–{{ $feriasList->lastItem() }} husi totál <strong>{{ $feriasList->total() }}</strong> rejistu</small>
            {{ $feriasList->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>

@if(auth()->user()->isAdmin())
<!-- Aumenta Férias Modal -->
<div class="modal fade" id="modalAddFerias" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('ferias.store') }}" method="POST" class="ferias-calc-form">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <h6 class="modal-title fw-bold"><i class="bi bi-plus-circle-fill text-warning me-2"></i>Aumenta Férias Funsionáriu</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="addFeriasEmployee" class="form-label small fw-bold">Hili Funsionáriu (Database Funsionáriu) <span class="text-danger">*</span></label>
                            <select name="funsionariu_id" id="addFeriasEmployee" class="form-select" required>
                                <option value="">-- Hili Naran Funsionáriu --</option>
                                @foreach($employees as $emp)
                                    <option value="{{ $emp->id }}">{{ $emp->numero_id }} - {{ $emp->naran_kompletu }} ({{ $emp->diresaun_geral ?: '-' }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12">
                            <div class="p-3 bg-light rounded-3 border small">
                                <div class="fw-bold text-primary mb-2"><i class="bi bi-person-badge me-1"></i>Identidade Funsionáriu (Automátiku husi Database)</div>
                                <div class="row g-2">
                                    <div class="col-12 col-md-4"><span class="text-muted">Naran Kompletu:</span> <strong id="feriasMapNaran">-</strong></div>
                                    <div class="col-12 col-md-4"><span class="text-muted">Númeru ID:</span> <strong id="feriasMapId">-</strong></div>
                                    <div class="col-12 col-md-4"><span class="text-muted">Diresaun Jerál:</span> <strong id="feriasMapDg">-</strong></div>
                                    <div class="col-12 col-md-6"><span class="text-muted">Cargo Actual:</span> <strong id="feriasMapCargo">-</strong></div>
                                    <div class="col-12 col-md-6"><span class="text-muted">Klasifikasaun Servisu:</span> <strong id="feriasMapKlas">-</strong></div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-bold">Loron Hahu <span class="text-danger">*</span></label>
                            <input type="date" name="loron_hahu" class="form-control js-loron-hahu" required>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-bold">Data Remata <span class="text-danger">*</span></label>
                            <input type="date" name="data_remata" class="form-control js-data-remata" required>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-bold">Total Loron <span class="badge bg-secondary">Auto Backend</span></label>
                            <input type="number" step="1" min="0" name="total_loron" class="form-control bg-light fw-bold text-primary js-total-loron" readonly placeholder="0">
                            <small class="text-muted js-calc-note" style="font-size: 0.7rem;">Seg–Sex (la inklui Sábado, Domingo, Feriadu).</small>
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-bold">Total Loron Licenca <span class="badge bg-secondary">Auto</span></label>
                            <input type="number" step="1" min="0" inputmode="numeric" name="total_loron_licenca" class="form-control bg-light fw-bold js-total-licenca" value="0" readonly required placeholder="0">
                            <small class="text-muted js-licenca-note" style="font-size: 0.7rem;">Automátiku tuir Klasifikasaun Servisu (20 / 10) &amp; saldu tinan ne'e.</small>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-bold">Restu Loron Licenca <span class="badge bg-secondary">Auto</span></label>
                            <input type="number" step="1" name="restu_loron_licenca" class="form-control bg-light fw-bold text-success js-restu-licenca" readonly placeholder="0">
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-bold">Data Hahu Servico</label>
                            <input type="date" name="data_hahu_servico" class="form-control js-hahu-servico">
                        </div>

                        <div class="col-12 d-none js-quota-exhausted-alert">
                            <div class="alert alert-danger py-2 small mb-0"><i class="bi bi-x-octagon-fill me-1"></i><strong>Saldo Férias Hotu Ona (0)!</strong> Funsionáriu ne'e labele foti férias tan iha tinan ne'e.</div>
                        </div>

                        <div class="col-12 d-none js-negative-alert">
                            <div class="alert alert-danger py-2 small mb-0"><i class="bi bi-exclamation-triangle-fill me-1"></i><strong>Saldo Negativu!</strong> Restu Loron Licenca menus liu zero (negativu) — dadus labele grava.</div>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-bold">Observasaun</label>
                            <textarea name="observasaun" class="form-control" rows="2" placeholder="Observasaun kona-ba férias..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-primary btn-sm fw-bold js-submit-ferias"><i class="bi bi-save me-1"></i>Grava Mapa Férias</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Chart.js Visualizations
    if (typeof Chart !== 'undefined') {
        const mCtx = document.getElementById('feriasMonthChart');
        if (mCtx) {
            new Chart(mCtx, {
                type: 'bar',
                data: {
                    labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'],
                    datasets: [{
                        label: 'Loron Férias',
                        data: @json(array_values($monthlyCounts)),
                        backgroundColor: '#0d6efd'
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }, plugins: { legend: { display: false } } }
            });
        }

        const dgCtx = document.getElementById('feriasDiresaunChart');
        if (dgCtx) {
            new Chart(dgCtx, {
                type: 'doughnut',
                data: {
                    labels: @json($diresaunRows->pluck('dg')->values()),
                    datasets: [{
                        data: @json($diresaunRows->pluck('days')->map(fn($v) => (int)$v)->values()),
                        backgroundColor: ['#0b3c68', '#ee8418', '#198754', '#0dcaf0', '#dc3545', '#6f42c1']
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 10 } } } } }
            });
        }

        const yCtx = document.getElementById('feriasYearChart');
        if (yCtx) {
            new Chart(yCtx, {
                type: 'bar',
                data: {
                    labels: @json($yearlyRows->pluck('y')->values()),
                    datasets: [{
                        label: 'Loron Férias',
                        data: @json($yearlyRows->pluck('days')->map(fn($v) => (int)$v)->values()),
                        backgroundColor: '#198754'
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }, plugins: { legend: { display: false } } }
            });
        }
    }

    // Helper to apply quota / availability / negative-balance state on a modal form
    function updateSubmitLock(form, quotaExhausted, isNegative) {
        if (!form) return;
        const submitBtn = form.querySelector('.js-submit-ferias');
        if (submitBtn) {
            submitBtn.disabled = Boolean(quotaExhausted || isNegative);
        }
    }

    function applyQuotaUI(form, data) {
        if (!form || !data) return;
        const licEl      = form.querySelector('.js-total-licenca');
        const licNoteEl  = form.querySelector('.js-licenca-note');
        const exhaustEl  = form.querySelector('.js-quota-exhausted-alert');

        if (licEl && data.available_licenca !== undefined) {
            licEl.value = data.available_licenca;
        }
        if (licNoteEl && data.available_licenca !== undefined) {
            if (data.is_carry_over) {
                licNoteEl.textContent = 'Saldu restu hosi férias anteriór iha tinan ' + (data.year || '') + ' (Kouta tinan: ' + data.annual_quota + ' loron).';
            } else {
                licNoteEl.textContent = 'Kouta automátiku ba tinan ' + (data.year || '') + ': ' + data.annual_quota + ' loron tuir Klasifikasaun Servisu.';
            }
        }
        const blocked = (data.can_take_leave === false);
        const isNegative = Boolean(data.is_negative);
        if (exhaustEl) exhaustEl.classList.toggle('d-none', !blocked);
        form.dataset.quotaBlocked = blocked ? '1' : '0';
        if (data.is_negative !== undefined) {
            form.dataset.negativeBlocked = isNegative ? '1' : '0';
        }
        updateSubmitLock(form, blocked, form.dataset.negativeBlocked === '1');
    }

    // 2. Employee Auto-Fill + Automatic Quota Lookup from DB
    const empSel = document.getElementById('addFeriasEmployee');
    const addForm = empSel ? empSel.closest('form') : null;
    function fetchAddEmployeeQuota() {
        const id = empSel ? empSel.value : '';
        if (!id) {
            if (addForm) {
                const licEl = addForm.querySelector('.js-total-licenca');
                const restuEl = addForm.querySelector('.js-restu-licenca');
                const exhaustEl = addForm.querySelector('.js-quota-exhausted-alert');
                const alertEl = addForm.querySelector('.js-negative-alert');
                if (licEl) licEl.value = 0;
                if (restuEl) restuEl.value = '';
                if (exhaustEl) exhaustEl.classList.add('d-none');
                if (alertEl) alertEl.classList.add('d-none');
                addForm.dataset.quotaBlocked = '0';
                addForm.dataset.negativeBlocked = '0';
                updateSubmitLock(addForm, false, false);
            }
            return;
        }
        const url = new URL("{{ url('/mapa-ferias/api/employee') }}/" + id, window.location.origin);
        const startEl = addForm ? addForm.querySelector('.js-loron-hahu') : null;
        if (startEl && startEl.value) {
            url.searchParams.set('loron_hahu', startEl.value);
        }
        fetch(url.toString(), { headers: { 'Accept': 'application/json' } })
            .then(r => r.json())
            .then(d => {
                document.getElementById('feriasMapNaran').textContent = d.naran_kompletu || '-';
                document.getElementById('feriasMapId').textContent = d.numero_id || '-';
                document.getElementById('feriasMapDg').textContent = d.diresaun_geral || '-';
                document.getElementById('feriasMapCargo').textContent = d.kargo_actual || '-';
                document.getElementById('feriasMapKlas').textContent = d.klasifikasaun_servisu || '-';
                applyQuotaUI(addForm, d);
                if (addForm && typeof addForm._recalcFerias === 'function') {
                    addForm._recalcFerias();
                }
            })
            .catch(e => console.error(e));
    }
    if (empSel) {
        empSel.addEventListener('change', fetchAddEmployeeQuota);
    }

    // 3. Backend Working-Day, Auto Quota & Restu Calculation
    document.querySelectorAll('.ferias-calc-form').forEach(function (form) {
        const startEl = form.querySelector('.js-loron-hahu');
        const endEl   = form.querySelector('.js-data-remata');
        const licEl   = form.querySelector('.js-total-licenca');
        const totEl   = form.querySelector('.js-total-loron');
        const restuEl = form.querySelector('.js-restu-licenca');
        const retEl   = form.querySelector('.js-hahu-servico');
        const alertEl = form.querySelector('.js-negative-alert');
        const noteEl  = form.querySelector('.js-calc-note');
        const empIdSelect = form.querySelector('select[name="funsionariu_id"]');

        function recalc(preserveReturnDate = false) {
            const s = startEl?.value;
            const e = endEl?.value;
            const empId = form.dataset.empId || (empIdSelect ? empIdSelect.value : '');
            const recId = form.dataset.recordId || '';

            if (!s || !e) {
                // Even if Data Remata isn't filled yet, refresh quota if Loron Hahu & Employee exist
                if (s && empId) {
                    const empUrl = new URL("{{ url('/mapa-ferias/api/employee') }}/" + empId, window.location.origin);
                    empUrl.searchParams.set('loron_hahu', s);
                    if (recId) empUrl.searchParams.set('exclude_id', recId);
                    fetch(empUrl.toString(), { headers: { 'Accept': 'application/json' } })
                        .then(r => r.ok ? r.json() : Promise.reject(r))
                        .then(d => applyQuotaUI(form, d))
                        .catch(() => {});
                }
                return;
            }

            const url = new URL("{{ route('ferias.api.calculate') }}", window.location.origin);
            url.searchParams.set('loron_hahu', s);
            url.searchParams.set('data_remata', e);
            if (empId) url.searchParams.set('funsionariu_id', empId);
            if (recId) url.searchParams.set('exclude_id', recId);
            url.searchParams.set('total_loron_licenca', licEl?.value || '0');

            fetch(url.toString(), { headers: { 'Accept': 'application/json' } })
                .then(r => r.ok ? r.json() : Promise.reject(r))
                .then(data => {
                    applyQuotaUI(form, data);
                    if (totEl) totEl.value = data.total_loron;
                    if (restuEl) {
                        restuEl.value = data.restu_loron_licenca;
                        restuEl.classList.toggle('text-danger', !!data.is_negative);
                        restuEl.classList.toggle('text-success', !data.is_negative);
                    }
                    if (alertEl) alertEl.classList.toggle('d-none', !data.is_negative);
                    if (!preserveReturnDate && retEl && !retEl.dataset.userEdited && data.suggested_return_date) {
                        retEl.value = data.suggested_return_date;
                    }
                    if (noteEl) {
                        noteEl.textContent = 'Kalendáriu: ' + data.calendar_days + ' loron | Sáb/Dom: -' + data.weekends_excluded + ' | Feriadu: -' + data.holidays_excluded;
                    }
                })
                .catch(() => {});
        }

        form._recalcFerias = recalc;
        if (retEl) retEl.addEventListener('input', () => { retEl.dataset.userEdited = '1'; });
        [startEl, endEl].forEach(el => {
            if (el) el.addEventListener('change', () => recalc(false));
        });

        const modalEl = form.closest('.modal');
        if (modalEl && form.dataset.recordId) {
            modalEl.addEventListener('show.bs.modal', () => recalc(true));
        }

        form.addEventListener('submit', function (ev) {
            const restuVal = restuEl && restuEl.value !== '' ? parseInt(restuEl.value, 10) : 0;
            if (form.dataset.quotaBlocked === '1' || form.dataset.negativeBlocked === '1' || restuVal < 0) {
                ev.preventDefault();
                if (alertEl && restuVal < 0) {
                    alertEl.classList.remove('d-none');
                }
                updateSubmitLock(form, form.dataset.quotaBlocked === '1', restuVal < 0 || form.dataset.negativeBlocked === '1');
            }
        });
    });
});
</script>
@endpush
