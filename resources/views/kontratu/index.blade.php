@extends('layouts.app')

@section('title', 'Kontratu Funsionáriu')
@section('page_title', 'Módulu Kontratu Funsionáriu (Ministério do Interior)')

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

<!-- 1. Dashboard Statistik Kontratu (6 Statistic Cards + Charts) -->
<div class="row g-3 mb-3">
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card border-0 shadow-sm rounded-3 h-100 border-start border-4 border-primary">
            <div class="card-body py-3 px-3">
                <div class="text-muted small fw-semibold">Total Kontratu</div>
                <div class="fs-3 fw-bold text-primary">{{ $stats['total'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card border-0 shadow-sm rounded-3 h-100 border-start border-4 border-success">
            <div class="card-body py-3 px-3">
                <div class="text-muted small fw-semibold">Kontratu Ativu</div>
                <div class="fs-3 fw-bold text-success">{{ $stats['ativu'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card border-0 shadow-sm rounded-3 h-100 border-start border-4 border-danger">
            <div class="card-body py-3 px-3">
                <div class="text-muted small fw-semibold">Kontratu Remata</div>
                <div class="fs-3 fw-bold text-danger">{{ $stats['remata'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card border-0 shadow-sm rounded-3 h-100 border-start border-4 border-warning">
            <div class="card-body py-3 px-3">
                <div class="text-muted small fw-semibold">Atu Remata</div>
                <div class="fs-3 fw-bold text-warning">{{ $stats['atu_remata'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card border-0 shadow-sm rounded-3 h-100 border-start border-4 border-info">
            <div class="card-body py-3 px-3">
                <div class="text-muted small fw-semibold">Kontratu Foun</div>
                <div class="fs-3 fw-bold text-info">{{ $stats['foun'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card border-0 shadow-sm rounded-3 h-100 border-start border-4 border-dark">
            <div class="card-body py-3 px-3">
                <div class="text-muted small fw-semibold">Kontratu Renova</div>
                <div class="fs-3 fw-bold text-dark">{{ $stats['renova'] }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Interactive Charts Row -->
<div class="row g-3 mb-4">
    <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-header bg-white py-2 px-3 border-bottom">
                <h6 class="fw-bold mb-0 small text-dark"><i class="bi bi-pie-chart-fill text-primary me-2"></i>Distribuisaun Status Kontratu</h6>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center" style="height: 220px;">
                <canvas id="kontratuStatusChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-header bg-white py-2 px-3 border-bottom">
                <h6 class="fw-bold mb-0 small text-dark"><i class="bi bi-bar-chart-fill text-warning me-2"></i>Kontratu Foun vs Renova vs Lakon</h6>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center" style="height: 220px;">
                <canvas id="kontratuRazaoChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- 2. Search, Filter, Report & Export Toolbar -->
<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-header bg-dark text-white py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h6 class="fw-bold mb-0"><i class="bi bi-funnel-fill text-warning me-2"></i>Buka, Filtru &amp; Relatóriu Kontratu</h6>
            <small class="text-white-50" style="font-size: 0.74rem;">Sinkronizadu ho tabela <code>funcionarios</code> &amp; istóriku renovasaun</small>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @if(auth()->user()->isAdmin())
                <button type="button" class="btn btn-warning btn-sm fw-bold text-dark" data-bs-toggle="modal" data-bs-target="#modalAddKontratu">
                    <i class="bi bi-plus-circle-fill me-1"></i>Aumenta Kontratu
                </button>
            @endif
            <a href="{{ route('kontratu.excel', request()->query()) }}" class="btn btn-success btn-sm">
                <i class="bi bi-file-earmark-excel-fill me-1"></i>Export Excel
            </a>
            <a href="{{ route('kontratu.report_pdf', request()->query()) }}" class="btn btn-danger btn-sm">
                <i class="bi bi-file-earmark-pdf-fill me-1"></i>Export PDF
            </a>
        </div>
    </div>

    <div class="card-body p-3">
        <form action="{{ route('kontratu.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-md-3">
                <label class="form-label small fw-semibold mb-1">Naran Completu / ID</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Buka naran funsionáriu..." value="{{ request('search') }}">
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label small fw-semibold mb-1">Klasifikasaun Servisu</label>
                <select name="klasifikasaun_servisu" class="form-select form-select-sm">
                    <option value="">-- Hotu --</option>
                    @foreach($klasifikasaunOptions as $ks)
                        <option value="{{ $ks }}" {{ request('klasifikasaun_servisu') === $ks ? 'selected' : '' }}>{{ $ks }}</option>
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
            <div class="col-12 col-md-3">
                <label class="form-label small fw-semibold mb-1">Status Kontratu</label>
                <select name="status_kontratu" class="form-select form-select-sm">
                    <option value="">-- Hotu --</option>
                    @foreach(\App\Models\KontratuFunsionariu::STATUSES as $st)
                        <option value="{{ $st }}" {{ request('status_kontratu') === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label small fw-semibold mb-1">Data Komesa Servisu (&ge;)</label>
                <input type="date" name="data_komesa_servisu" class="form-control form-control-sm" value="{{ request('data_komesa_servisu') }}">
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label small fw-semibold mb-1">Data Remata Servisu (&le;)</label>
                <input type="date" name="data_remata_servisu" class="form-control form-control-sm" value="{{ request('data_remata_servisu') }}">
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label small fw-semibold mb-1">Razão Renova Kontratu</label>
                <select name="razao_renova_kontratu" class="form-select form-select-sm">
                    <option value="">-- Hotu --</option>
                    @foreach(\App\Models\KontratuFunsionariu::RAZAOS as $rz)
                        <option value="{{ $rz }}" {{ request('razao_renova_kontratu') === $rz ? 'selected' : '' }}>{{ $rz }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1"><i class="bi bi-search me-1"></i>Filtru</button>
                <a href="{{ route('kontratu.index') }}" class="btn btn-outline-secondary btn-sm" title="Reset"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>

        <!-- Official Reports Toolbar -->
        <div class="mt-3 pt-2 border-top d-flex flex-wrap align-items-center gap-2">
            <span class="small fw-bold text-muted me-1"><i class="bi bi-printer me-1"></i>Relatóriu Ofisiál:</span>
            <a href="{{ route('kontratu.report', array_merge(request()->query(), ['report_type' => 'all'])) }}" target="_blank" class="btn btn-outline-dark btn-sm py-0 px-2" style="font-size: 0.78rem;">Report Kontratu</a>
            <a href="{{ route('kontratu.report', array_merge(request()->query(), ['report_type' => 'ativu'])) }}" target="_blank" class="btn btn-outline-success btn-sm py-0 px-2" style="font-size: 0.78rem;">Report Kontratu Ativu</a>
            <a href="{{ route('kontratu.report', array_merge(request()->query(), ['report_type' => 'remata'])) }}" target="_blank" class="btn btn-outline-danger btn-sm py-0 px-2" style="font-size: 0.78rem;">Report Kontratu Remata</a>
            <a href="{{ route('kontratu.report', array_merge(request()->query(), ['report_type' => 'atu_remata'])) }}" target="_blank" class="btn btn-outline-warning btn-sm py-0 px-2 text-dark" style="font-size: 0.78rem;">Report Kontratu Atu Remata</a>
            <a href="{{ route('kontratu.report', array_merge(request()->query(), ['report_type' => 'historia'])) }}" target="_blank" class="btn btn-outline-primary btn-sm py-0 px-2" style="font-size: 0.78rem;">Report Histori Renova Kontratu</a>
        </div>
    </div>
</div>

<!-- 3. Main Kontratu Funsionáriu Table -->
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
        <h6 class="fw-bold text-dark mb-0"><i class="bi bi-table text-primary me-2"></i>Lista Kontratu Funsionáriu</h6>
        <span class="badge bg-primary">Totál: {{ $kontratus->count() }}</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr class="text-uppercase" style="font-size: 0.73rem;">
                        <th>Naran Completu</th>
                        <th>Klasifikasaun Servisu</th>
                        <th>Data Emmisaun</th>
                        <th>Data Valido</th>
                        <th>Data Komesa Servisu</th>
                        <th>Data Remata Servisu</th>
                        <th>Data Renova</th>
                        <th>Razão Renova</th>
                        <th class="text-center">Assina ona</th>
                        <th class="text-end">Total Vencimentu ($)</th>
                        <th class="text-center">Status Kontratu</th>
                        <th class="text-center" style="min-width: 245px;">Asaun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kontratus as $k)
                        @php
                            $emp = $k->funcionario;
                            $st = $k->dynamic_status;
                            $stBadge = match($st) {
                                'Ativu'      => 'bg-success',
                                'Atu Remata' => 'bg-warning text-dark',
                                'Remata'     => 'bg-danger',
                                default      => 'bg-secondary',
                            };
                            $tplBadge = $k->template_type === 'ajente'
                                ? '<span class="badge bg-info text-dark">Ajente (2 Páginas)</span>'
                                : '<span class="badge bg-primary bg-opacity-10 text-primary border border-primary">Termu Certu</span>';
                        @endphp
                        <tr>
                            <td>
                                <div class="fw-bold text-dark">{{ $emp?->naran_kompletu ?? '-' }}</div>
                                <div class="text-muted" style="font-size: 0.72rem;">
                                    <span class="font-monospace text-primary">{{ $emp?->numero_id ?? '-' }}</span>
                                    &bull; {{ $emp?->diresaun_geral ?? '-' }}
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $k->klasifikasaun_servisu ?: '-' }}</div>
                                <div class="mt-1">{!! $tplBadge !!}</div>
                            </td>
                            <td>{{ $k->data_emmisaun ? $k->data_emmisaun->format('d/m/Y') : '-' }}</td>
                            <td class="fw-semibold text-primary">{{ $k->data_valido ? $k->data_valido->format('d/m/Y') : '-' }}</td>
                            <td>{{ $k->data_komesa_servisu ? $k->data_komesa_servisu->format('d/m/Y') : '-' }}</td>
                            <td>{{ $k->data_remata_servisu ? $k->data_remata_servisu->format('d/m/Y') : '-' }}</td>
                            <td>{{ $k->data_renova ? $k->data_renova->format('d/m/Y') : '-' }}</td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ $k->razao_renova_kontratu ?? 'Foun' }}</span>
                                @if($k->historias->count() > 0)
                                    <div class="text-muted" style="font-size: 0.68rem;">Históriku: {{ $k->historias->count() }}</div>
                                @endif
                            </td>
                            <td class="text-center">
                                @if(($k->assina_ona ?? 'Lae') === 'Sim')
                                    <span class="badge bg-success"><i class="bi bi-pen-fill me-1"></i>Sim</span>
                                @else
                                    <span class="badge bg-secondary">Lae</span>
                                @endif
                            </td>
                            <td class="text-end font-monospace fw-bold text-success">${{ number_format((float)$k->total_vencimentu_por_mes, 2) }}</td>
                            <td class="text-center"><span class="badge {{ $stBadge }}">{{ $st }}</span></td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('kontratu.show', $k->id) }}" class="btn btn-outline-primary" title="Haree Detallu"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('kontratu.preview', $k->id) }}" target="_blank" class="btn btn-outline-info" title="Preview PDF"><i class="bi bi-file-text"></i></a>
                                    <a href="{{ route('kontratu.print', $k->id) }}" target="_blank" class="btn btn-outline-dark" title="Print Kontratu"><i class="bi bi-printer"></i></a>
                                    <a href="{{ route('kontratu.pdf', $k->id) }}" class="btn btn-outline-danger" title="Download PDF"><i class="bi bi-file-earmark-pdf"></i></a>
                                    @if(auth()->user()->isAdmin())
                                        <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalEditKontratu{{ $k->id }}" title="Edita"><i class="bi bi-pencil-square"></i></button>
                                        <button type="button" class="btn btn-outline-warning text-dark" data-bs-toggle="modal" data-bs-target="#modalRenovaKontratu{{ $k->id }}" title="Renova Kontratu"><i class="bi bi-arrow-repeat"></i></button>
                                    @endif
                                    @if(auth()->user()->isSuperAdmin())
                                        <form action="{{ route('kontratu.destroy', $k->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tebes atu hamoos kontratu ne\'e?');">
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
                            <div class="modal fade" id="modalEditKontratu{{ $k->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <form action="{{ route('kontratu.update', $k->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-content">
                                            <div class="modal-header bg-primary text-white">
                                                <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edita Kontratu &bull; {{ $emp?->naran_kompletu }}</h6>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row g-3">
                                                    <div class="col-12 col-md-6">
                                                        <label class="form-label small fw-bold">Klasifikasaun Servisu</label>
                                                        <select name="klasifikasaun_servisu" class="form-select">
                                                            @foreach($klasifikasaunOptions as $ks)
                                                                <option value="{{ $ks }}" {{ $k->klasifikasaun_servisu === $ks ? 'selected' : '' }}>{{ $ks }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-12 col-md-6">
                                                        <label class="form-label small fw-bold">Razão Renova Kontratu <span class="text-danger">*</span></label>
                                                        <select name="razao_renova_kontratu" class="form-select" required>
                                                            @foreach(\App\Models\KontratuFunsionariu::RAZAOS as $rz)
                                                                <option value="{{ $rz }}" {{ $k->razao_renova_kontratu === $rz ? 'selected' : '' }}>{{ $rz }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-12 col-md-4">
                                                        <label class="form-label small fw-bold">Data Emmisaun</label>
                                                        <input type="date" name="data_emmisaun" class="form-control" value="{{ optional($k->data_emmisaun)->format('Y-m-d') }}">
                                                    </div>
                                                    <div class="col-12 col-md-4">
                                                        <label class="form-label small fw-bold">Data Valido</label>
                                                        <input type="date" name="data_valido" class="form-control" value="{{ optional($k->data_valido)->format('Y-m-d') }}">
                                                    </div>
                                                    <div class="col-12 col-md-4">
                                                        <label class="form-label small fw-bold">Data Renova</label>
                                                        <input type="date" name="data_renova" class="form-control" value="{{ optional($k->data_renova)->format('Y-m-d') }}">
                                                    </div>
                                                    <div class="col-12 col-md-4">
                                                        <label class="form-label small fw-bold">Data Komesa Servisu</label>
                                                        <input type="date" name="data_komesa_servisu" class="form-control" value="{{ optional($k->data_komesa_servisu)->format('Y-m-d') }}">
                                                    </div>
                                                    <div class="col-12 col-md-4">
                                                        <label class="form-label small fw-bold">Data Remata Servisu</label>
                                                        <input type="date" name="data_remata_servisu" class="form-control" value="{{ optional($k->data_remata_servisu)->format('Y-m-d') }}">
                                                    </div>
                                                    <div class="col-12 col-md-4">
                                                        <label class="form-label small fw-bold">Hetan Supervisaun</label>
                                                        <input type="text" name="supervisaun" class="form-control" value="{{ $k->supervisaun }}" placeholder="Naran / Pozisaun Supervizór">
                                                    </div>
                                                    <div class="col-12 col-md-4">
                                                        <label class="form-label small fw-bold d-block">Assina ona <span class="text-danger">*</span></label>
                                                        <div class="d-flex align-items-center gap-4 border rounded px-3 py-2">
                                                            <div class="form-check mb-0">
                                                                <input class="form-check-input" type="radio" name="assina_ona" id="edit_assina_sim_{{ $k->id }}" value="Sim" {{ ($k->assina_ona ?? 'Lae') === 'Sim' ? 'checked' : '' }} required>
                                                                <label class="form-check-label" for="edit_assina_sim_{{ $k->id }}">Sim</label>
                                                            </div>
                                                            <div class="form-check mb-0">
                                                                <input class="form-check-input" type="radio" name="assina_ona" id="edit_assina_lae_{{ $k->id }}" value="Lae" {{ ($k->assina_ona ?? 'Lae') !== 'Sim' ? 'checked' : '' }} required>
                                                                <label class="form-check-label" for="edit_assina_lae_{{ $k->id }}">Lae</label>
                                                            </div>
                                                        </div>
                                                        <small class="text-muted" style="font-size: 0.7rem;">Bainhira hili <strong>Sim</strong>, asinatura dijitál empregadu no DGAF sei mosu iha kontratu.</small>
                                                    </div>
                                                    <div class="col-12 col-md-8">
                                                        <label class="form-label small fw-bold">Observasaun</label>
                                                        <textarea name="observasaun" class="form-control" rows="2">{{ $k->observasaun }}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                                                <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-save me-1"></i>Atualiza &amp; Sinkroniza</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <!-- Renova Modal -->
                            <div class="modal fade" id="modalRenovaKontratu{{ $k->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <form action="{{ route('kontratu.renova', $k->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-content">
                                            <div class="modal-header bg-warning text-dark">
                                                <h6 class="modal-title fw-bold"><i class="bi bi-arrow-repeat me-2"></i>Renova Kontratu &bull; {{ $emp?->naran_kompletu }}</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="alert alert-info py-2 small mb-3">
                                                    <i class="bi bi-shield-lock me-1"></i>Kontratu tuan sei mantén; rejistu renovasaun foun sei aumenta ba istóriku.
                                                </div>
                                                <div class="row g-3">
                                                    <div class="col-12 col-md-6">
                                                        <label class="form-label small fw-bold">Data Renova <span class="text-danger">*</span></label>
                                                        <input type="date" name="data_renova" class="form-control" value="{{ now('Asia/Dili')->format('Y-m-d') }}" required>
                                                    </div>
                                                    <div class="col-12 col-md-6">
                                                        <label class="form-label small fw-bold">Razão Renova Kontratu <span class="text-danger">*</span></label>
                                                        <select name="razao_renova_kontratu" class="form-select" required>
                                                            <option value="Renova" selected>Renova</option>
                                                            <option value="Foun">Foun</option>
                                                            <option value="Lakon">Lakon</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-12 col-md-6">
                                                        <label class="form-label small fw-bold">Data Komesa Servisu (Foun) <span class="text-danger">*</span></label>
                                                        <input type="date" name="data_komesa_servisu" class="form-control" value="{{ optional($k->data_remata_servisu)->format('Y-m-d') }}" required>
                                                    </div>
                                                    <div class="col-12 col-md-6">
                                                        <label class="form-label small fw-bold">Data Remata Servisu (Foun) <span class="text-danger">*</span></label>
                                                        <input type="date" name="data_remata_servisu" class="form-control" required>
                                                    </div>
                                                    <div class="col-12 col-md-6">
                                                        <label class="form-label small fw-bold">Data Emmisaun</label>
                                                        <input type="date" name="data_emmisaun" class="form-control" value="{{ now('Asia/Dili')->format('Y-m-d') }}">
                                                    </div>
                                                    <div class="col-12 col-md-6">
                                                        <label class="form-label small fw-bold">Data Valido</label>
                                                        <input type="date" name="data_valido" class="form-control">
                                                    </div>
                                                    <div class="col-12">
                                                        <label class="form-label small fw-bold">Observasaun</label>
                                                        <textarea name="observasaun" class="form-control" rows="2" placeholder="Detallu renovasaun kontratu..."></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                                                <button type="submit" class="btn btn-warning btn-sm fw-bold text-dark"><i class="bi bi-save me-1"></i>Grava Renovasaun</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endif
                    @empty
                        <tr>
                            <td colspan="12" class="text-center py-5 text-muted">
                                <i class="bi bi-file-earmark-x fs-2 d-block mb-2"></i>Seidauk iha dadus kontratu funsionáriu.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if(auth()->user()->isAdmin())
<!-- Aumenta Kontratu Modal (Auto-reads BD & Auto-selects Template) -->
<div class="modal fade" id="modalAddKontratu" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <form action="{{ route('kontratu.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <h6 class="modal-title fw-bold"><i class="bi bi-plus-circle-fill text-warning me-2"></i>Aumenta Kontratu Funsionáriu (Sinkronizadu ho BD)</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="addKontratuEmployee" class="form-label small fw-bold">Hili Funsionáriu (Database Funsionáriu) <span class="text-danger">*</span></label>
                            <select name="funsionariu_id" id="addKontratuEmployee" class="form-select" required>
                                <option value="">-- Hili Naran Funsionáriu --</option>
                                @foreach($employees as $emp)
                                    <option value="{{ $emp->id }}">{{ $emp->numero_id }} - {{ $emp->naran_kompletu }} ({{ $emp->klasifikasaun_servisu ?: '-' }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-bold">Template Kontratu Otomátiku</label>
                            <input type="text" id="autoTemplatePreview" class="form-control bg-light fw-bold text-primary" readonly placeholder="Sei hili automátiku tuir Klasifikasaun Servisu...">
                        </div>

                        <!-- Auto-Mapped Database Readout -->
                        <div class="col-12">
                            <div class="p-3 bg-light rounded-3 border small">
                                <div class="fw-bold text-primary mb-2"><i class="bi bi-database-check me-1"></i>Dadus Funsionáriu (Automátiku husi Database)</div>
                                <div class="row g-2">
                                    <div class="col-12 col-md-4"><span class="text-muted">Naran Completu:</span> <strong id="mapNaran">-</strong></div>
                                    <div class="col-12 col-md-4"><span class="text-muted">Fatin &amp; Data Moris:</span> <strong id="mapMoris">-</strong></div>
                                    <div class="col-12 col-md-4"><span class="text-muted">Hela Fatin:</span> <strong id="mapHelaFatin">-</strong></div>
                                    <div class="col-12 col-md-4"><span class="text-muted">Diresaun Jerál / Gabinete:</span> <strong id="mapDiresaun">-</strong></div>
                                    <div class="col-12 col-md-4"><span class="text-muted">Knár Servisu / Cargo Actual:</span> <strong id="mapCargo">-</strong></div>
                                    <div class="col-12 col-md-4"><span class="text-muted">Total Vencimentu por Mês ($):</span> <strong class="text-success" id="mapSalario">$0.00</strong></div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-bold">Klasifikasaun Servisu</label>
                            <select name="klasifikasaun_servisu" id="addKontratuKlas" class="form-select">
                                @foreach($klasifikasaunOptions as $ks)
                                    <option value="{{ $ks }}">{{ $ks }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-bold">Razão Renova Kontratu <span class="text-danger">*</span></label>
                            <select name="razao_renova_kontratu" class="form-select" required>
                                @foreach(\App\Models\KontratuFunsionariu::RAZAOS as $rz)
                                    <option value="{{ $rz }}" {{ $rz === 'Foun' ? 'selected' : '' }}>{{ $rz }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-bold">Hetan Supervisaun</label>
                            <input type="text" name="supervisaun" id="addKontratuSupervisaun" class="form-control" placeholder="Naran / Pozisaun Supervizór (Karik presiza)">
                        </div>

                        <div class="col-12 col-md-3">
                            <label class="form-label small fw-bold">Data Komesa Servisu</label>
                            <input type="date" name="data_komesa_servisu" id="addKontratuKomesa" class="form-control">
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label small fw-bold">Data Remata Servisu</label>
                            <input type="date" name="data_remata_servisu" id="addKontratuRemata" class="form-control">
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label small fw-bold">Data Emmisaun</label>
                            <input type="date" name="data_emmisaun" id="addKontratuEmmisaun" class="form-control" value="{{ now('Asia/Dili')->format('Y-m-d') }}">
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label small fw-bold">Data Valido</label>
                            <input type="date" name="data_valido" id="addKontratuValido" class="form-control">
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-bold d-block">Assina ona <span class="text-danger">*</span></label>
                            <div class="d-flex align-items-center gap-4 border rounded px-3 py-2">
                                <div class="form-check mb-0">
                                    <input class="form-check-input" type="radio" name="assina_ona" id="add_assina_sim" value="Sim" required>
                                    <label class="form-check-label" for="add_assina_sim">Sim</label>
                                </div>
                                <div class="form-check mb-0">
                                    <input class="form-check-input" type="radio" name="assina_ona" id="add_assina_lae" value="Lae" checked required>
                                    <label class="form-check-label" for="add_assina_lae">Lae</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-8">
                            <label class="form-label small fw-bold">Observasaun</label>
                            <textarea name="observasaun" class="form-control" rows="2" placeholder="Observasaun adisionál kona-ba kontratu..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-primary btn-sm fw-bold"><i class="bi bi-save me-1"></i>Grava Kontratu &amp; Sinkroniza</button>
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
    // 1. Dashboard Statistics Charts
    if (typeof Chart !== 'undefined') {
        const statusCtx = document.getElementById('kontratuStatusChart');
        if (statusCtx) {
            new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Ativu', 'Atu Remata', 'Remata', 'Pendente'],
                    datasets: [{
                        data: [{{ $stats['ativu'] }}, {{ $stats['atu_remata'] }}, {{ $stats['remata'] }}, {{ $stats['pendente'] }}],
                        backgroundColor: ['#198754', '#ffc107', '#dc3545', '#6c757d']
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'right' } } }
            });
        }

        const razaoCtx = document.getElementById('kontratuRazaoChart');
        if (razaoCtx) {
            new Chart(razaoCtx, {
                type: 'bar',
                data: {
                    labels: ['Foun', 'Renova', 'Lakon'],
                    datasets: [{
                        label: 'Totál Kontratu',
                        data: [{{ $stats['foun'] }}, {{ $stats['renova'] }}, {{ $stats['lakon'] }}],
                        backgroundColor: ['#0dcaf0', '#0b3c68', '#dc3545']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
                    plugins: { legend: { display: false } }
                }
            });
        }
    }

    // 2. Auto-fetch Employee Data & Detect Contract Template
    const empSelect = document.getElementById('addKontratuEmployee');
    const klasSelect = document.getElementById('addKontratuKlas');
    const tplPreview = document.getElementById('autoTemplatePreview');

    function updateTemplateLabelFromKlas(klasVal) {
        if (!tplPreview) return;
        const norm = (klasVal || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
        if (norm.includes('ajente administrasaun')) {
            tplPreview.value = 'KONTRATU BA SERBISU (Ajente Administrasaun Públiku - 2 Páginas)';
        } else {
            tplPreview.value = 'ACORDO KONA-BA SERBISU PERIODO BADAK OU TEMPORÁRIO (Termu Certu)';
        }
    }

    if (klasSelect) {
        klasSelect.addEventListener('change', function () {
            updateTemplateLabelFromKlas(klasSelect.value);
        });
    }

    if (empSelect) {
        empSelect.addEventListener('change', function () {
            const empId = empSelect.value;
            if (!empId) return;
            fetch("{{ url('/kontratu/api/employee') }}/" + empId, { headers: { 'Accept': 'application/json' } })
                .then(r => r.json())
                .then(data => {
                    document.getElementById('mapNaran').textContent = data.naran_kompletu || '-';
                    document.getElementById('mapMoris').textContent = (data.fatin_moris || '-') + ' • ' + (data.data_moris || '-');
                    document.getElementById('mapHelaFatin').textContent = data.hela_fatin || '-';
                    document.getElementById('mapDiresaun').textContent = data.diresaun_geral || '-';
                    document.getElementById('mapCargo').textContent = data.kargo_actual || '-';
                    document.getElementById('mapSalario').textContent = '$' + (data.total_vencimentu_por_mes || '0.00');

                    if (tplPreview) tplPreview.value = data.template_label || '';
                    if (klasSelect && data.klasifikasaun_servisu) {
                        let matched = Array.from(klasSelect.options).some(opt => {
                            if (opt.value === data.klasifikasaun_servisu) {
                                opt.selected = true;
                                return true;
                            }
                            return false;
                        });
                        if (!matched) {
                            const opt = new Option(data.klasifikasaun_servisu, data.klasifikasaun_servisu, true, true);
                            klasSelect.add(opt);
                        }
                    }

                    const supEl = document.getElementById('addKontratuSupervisaun');
                    if (supEl && data.supervisaun) supEl.value = data.supervisaun;

                    const komesaEl = document.getElementById('addKontratuKomesa');
                    if (komesaEl && data.data_komesa_servisu) komesaEl.value = data.data_komesa_servisu;

                    const remataEl = document.getElementById('addKontratuRemata');
                    if (remataEl && data.data_remata_servisu) remataEl.value = data.data_remata_servisu;

                    const emmEl = document.getElementById('addKontratuEmmisaun');
                    if (emmEl && data.data_emmisaun) emmEl.value = data.data_emmisaun;

                    const valEl = document.getElementById('addKontratuValido');
                    if (valEl && data.data_valido) valEl.value = data.data_valido;
                })
                .catch(err => console.error('Failed loading employee contract mapping:', err));
        });
    }
});
</script>
@endpush
