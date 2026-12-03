@extends('layouts.app')

@section('title', 'Detallu Kontratu Funsionáriu')
@section('page_title', 'Detallu Kontratu & Istóriku Renovasaun')

@section('content')
@php
    $emp = $kontratu->funcionario;
    $statusBadge = match($kontratu->dynamic_status) {
        'Ativu'      => 'bg-success',
        'Atu Remata' => 'bg-warning text-dark',
        'Remata'     => 'bg-danger',
        default      => 'bg-secondary',
    };
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <a href="{{ route('kontratu.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Fila ba Lista Kontratu
    </a>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('kontratu.preview', $kontratu->id) }}" target="_blank" class="btn btn-info btn-sm text-white">
            <i class="bi bi-eye-fill me-1"></i>Preview PDF
        </a>
        <a href="{{ route('kontratu.print', $kontratu->id) }}" target="_blank" class="btn btn-primary btn-sm">
            <i class="bi bi-printer-fill me-1"></i>Print Kontratu
        </a>
        <a href="{{ route('kontratu.pdf', $kontratu->id) }}" class="btn btn-danger btn-sm">
            <i class="bi bi-file-earmark-pdf-fill me-1"></i>Download PDF
        </a>
        @if(auth()->user()->isAdmin())
            <button type="button" class="btn btn-warning btn-sm fw-bold text-dark" data-bs-toggle="modal" data-bs-target="#modalRenovaDetail">
                <i class="bi bi-arrow-repeat me-1"></i>Renova Kontratu
            </button>
        @endif
        @if(auth()->user()->isSuperAdmin())
            <form action="{{ route('kontratu.destroy', $kontratu->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tebes atu hamoos kontratu ne\'e?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-trash me-1"></i>Delete
                </button>
            </form>
        @endif
    </div>
</div>

<!-- Employee & Contract Metadata Card -->
<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-header bg-dark text-white py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h6 class="fw-bold mb-0"><i class="bi bi-file-earmark-person-fill text-warning me-2"></i>{{ $docData['naran_kompletu'] }} ({{ $emp?->numero_id ?? '-' }})</h6>
            <small class="text-white-50">Template Otomátiku: <strong class="text-warning">{{ $kontratu->template_label }}</strong></small>
        </div>
        <span class="badge {{ $statusBadge }} fs-6 px-3 py-2">{{ $kontratu->dynamic_status }}</span>
    </div>

    <div class="card-body p-4">
        <div class="row g-3 small">
            <div class="col-12 col-md-4">
                <span class="text-muted d-block">1. Naran Completu</span>
                <strong class="fs-6 text-dark">{{ $docData['naran_kompletu'] }}</strong>
            </div>
            <div class="col-12 col-md-4">
                <span class="text-muted d-block">2. Fatin Moris &amp; Data Moris</span>
                <strong>{{ $docData['fatin_moris'] }} &bull; {{ $docData['data_moris'] }}</strong>
            </div>
            <div class="col-12 col-md-4">
                <span class="text-muted d-block">3. Hela Fatin (Enderesu Kompletu)</span>
                <strong>{{ $docData['hela_fatin'] }}</strong>
            </div>

            <div class="col-12 col-md-3">
                <span class="text-muted d-block">4. Klasifikasaun Servisu</span>
                <strong class="text-primary">{{ $docData['klasifikasaun'] }}</strong>
                <span class="text-muted d-block mt-2 pt-1 border-top">Data Valido</span>
                <strong class="text-primary">{{ $docData['data_valido'] }}</strong>
            </div>
            <div class="col-12 col-md-3">
                <span class="text-muted d-block">5. Diresaun Jerál / Gabinete</span>
                <strong>{{ $docData['diresaun_geral'] }}</strong>
            </div>
            <div class="col-12 col-md-3">
                <span class="text-muted d-block">6. Knár Servisu / Cargo Actual</span>
                <strong>{{ $docData['kargo_actual'] }}</strong>
            </div>
            <div class="col-12 col-md-3">
                <span class="text-muted d-block">7. Hetan Supervisaun</span>
                <strong>{{ $docData['supervisaun'] }}</strong>
            </div>

            <div class="col-12 col-md-3 pt-2 border-top">
                <span class="text-muted d-block">Data Emmisaun</span>
                <strong>{{ $docData['data_emmisaun'] }}</strong>
            </div>
            <div class="col-12 col-md-3 pt-2 border-top">
                <span class="text-muted d-block">Data Komesa Servisu</span>
                <strong class="text-success">{{ $docData['data_komesa'] }}</strong>
            </div>
            <div class="col-12 col-md-3 pt-2 border-top">
                <span class="text-muted d-block">Data Remata Servisu</span>
                <strong class="text-danger">{{ $docData['data_remata'] }}</strong>
            </div>
            <div class="col-12 col-md-3 pt-2 border-top">
                <span class="text-muted d-block">Total Vencimentu por Mês ($)</span>
                <strong class="text-success fs-6">{{ $docData['salario_formatted'] }}</strong>
            </div>
        </div>

        <div class="mt-3 pt-2 border-top d-flex flex-wrap gap-3 text-muted" style="font-size: 0.78rem;">
            <span><i class="bi bi-person-plus me-1 text-primary"></i>Criador: <strong>{{ $kontratu->criador ?? 'Sistema' }}</strong></span>
            <span><i class="bi bi-pencil-square me-1 text-warning"></i>Altera Husi: <strong>{{ $kontratu->altera_husi ?? 'Sistema' }}</strong></span>
            <span><i class="bi bi-arrow-repeat me-1 text-info"></i>Razão Atual: <strong>{{ $kontratu->razao_renova_kontratu ?? 'Foun' }}</strong></span>
            <span><i class="bi bi-pen-fill me-1 text-success"></i>Assina ona: <strong>{{ $kontratu->assina_ona ?? 'Lae' }}</strong></span>
            @if($kontratu->data_renova)
                <span><i class="bi bi-calendar-event me-1 text-primary"></i>Data Renova Ikus: <strong>{{ $kontratu->data_renova->format('d/m/Y') }}</strong></span>
            @endif
        </div>
    </div>
</div>

<!-- Immutable Renewal History Timeline -->
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
        <div>
            <h6 class="fw-bold text-dark mb-0"><i class="bi bi-clock-history text-primary me-2"></i>Istóriku / Renovasaun Kontratu (Kontratu La Hamoos)</h6>
            <small class="text-muted">Rejistu istóriku hotu protejidu no liga ba funsionáriu <strong>{{ $docData['naran_kompletu'] }}</strong></small>
        </div>
        <span class="badge bg-primary">Totál Istóriku: {{ $kontratu->historias->count() }}</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" style="width: 45px;">#</th>
                        <th>Data Renova</th>
                        <th>Data Komesa Servisu</th>
                        <th>Data Remata Servisu</th>
                        <th>Razão Renova Kontratu</th>
                        <th>Data Emmisaun</th>
                        <th>Data Valido</th>
                        <th>Observasaun</th>
                        <th>Criador</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kontratu->historias as $idx => $h)
                        <tr>
                            <td class="text-center text-muted fw-semibold">{{ $kontratu->historias->count() - $idx }}</td>
                            <td>{{ $h->data_renova ? $h->data_renova->format('d/m/Y') : '-' }}</td>
                            <td>{{ $h->data_komesa_servisu ? $h->data_komesa_servisu->format('d/m/Y') : '-' }}</td>
                            <td>{{ $h->data_remata_servisu ? $h->data_remata_servisu->format('d/m/Y') : '-' }}</td>
                            <td>
                                @php
                                    $rCls = match($h->razao_renova_kontratu) {
                                        'Renova' => 'bg-info text-dark',
                                        'Lakon'  => 'bg-danger',
                                        default  => 'bg-primary',
                                    };
                                @endphp
                                <span class="badge {{ $rCls }}">{{ $h->razao_renova_kontratu }}</span>
                            </td>
                            <td>{{ $h->data_emmisaun ? $h->data_emmisaun->format('d/m/Y') : '-' }}</td>
                            <td class="fw-semibold text-primary">{{ $h->data_valido ? $h->data_valido->format('d/m/Y') : '-' }}</td>
                            <td>{{ $h->observasaun ?? '-' }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $h->criador ?? '-' }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">Seidauk iha istóriku renovasaun.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if(auth()->user()->isAdmin())
<!-- Renova Kontratu Modal -->
<div class="modal fade" id="modalRenovaDetail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('kontratu.renova', $kontratu->id) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h6 class="modal-title fw-bold"><i class="bi bi-arrow-repeat me-2"></i>Renova Kontratu Funsionáriu</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info py-2 small mb-3">
                        <i class="bi bi-shield-check me-1"></i>Kontratu tuan la hamoos; renovasaun foun sei sai istóriku foun ba <strong>{{ $docData['naran_kompletu'] }}</strong>.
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
                            <input type="date" name="data_komesa_servisu" class="form-control" value="{{ optional($kontratu->data_remata_servisu)->format('Y-m-d') }}" required>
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
@endsection
