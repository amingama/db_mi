@extends('layouts.app')

@section('title', 'Relatóriu Karta Digital - Ministério do Interior')
@section('page_title', 'Relatóriu Karta Digital')

@section('content')
<div class="container-fluid px-0">

    <!-- Header Card -->
    <div class="card border-0 shadow-sm rounded-3 bg-white mb-3">
        <div class="card-body p-3 p-md-4">
            <div class="row align-items-center g-3">
                <div class="col-12 col-md-7">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="badge bg-primary bg-opacity-10 text-primary px-2 py-1 fs-6 border border-primary">
                            <i class="bi bi-file-earmark-bar-graph-fill me-1"></i>RELATÓRIU OFISIÁL
                        </span>
                        <span class="badge bg-light text-secondary border">Ministério do Interior</span>
                    </div>
                    <h4 class="fw-bold text-dark mb-1">Relatóriu & Estatístika Karta Digital</h4>
                    <p class="text-muted small mb-0">Filtra, analiza, esporta ba CSV ka imprime relatóriu ofisiál A4 Landscape.</p>
                </div>
                <div class="col-12 col-md-5 text-md-end d-flex justify-content-md-end gap-2">
                    <a href="{{ route('karta_digital.relatoriu.export_csv', request()->all()) }}" class="btn btn-sm btn-outline-success px-3">
                        <i class="bi bi-file-earmark-spreadsheet me-1"></i>Esporta ba CSV
                    </a>
                    <a href="{{ route('karta_digital.relatoriu.print', request()->all()) }}" target="_blank" class="btn btn-sm btn-primary px-3 shadow-sm">
                        <i class="bi bi-printer me-1"></i>Imprime / PDF (A4)
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card border-0 shadow-sm rounded-3 bg-white mb-3">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('karta_digital.relatoriu.index') }}" class="row g-2 align-items-center">
                <!-- Report Type -->
                <div class="col-6 col-md-2">
                    <label class="form-label small fw-bold mb-1">Tipu Relatóriu</label>
                    <select name="report_type" class="form-select form-select-sm">
                        <option value="incoming" {{ $reportType === 'incoming' ? 'selected' : '' }}>Karta Tama De'it</option>
                        <option value="outgoing" {{ $reportType === 'outgoing' ? 'selected' : '' }}>Karta Sai De'it</option>
                        <option value="all" {{ $reportType === 'all' ? 'selected' : '' }}>Karta Hotu (Tama & Sai)</option>
                    </select>
                </div>

                <!-- Time Presets -->
                <div class="col-6 col-md-2">
                    <label class="form-label small fw-bold mb-1">Períodu Tempu</label>
                    <select name="time_filter" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="ohin" {{ $timeFilter === 'ohin' ? 'selected' : '' }}>Ohin (Today)</option>
                        <option value="semana_ne" {{ $timeFilter === 'semana_ne' ? 'selected' : '' }}>Semana Ne'e</option>
                        <option value="fulan_ne" {{ $timeFilter === 'fulan_ne' ? 'selected' : '' }}>Fulan Ne'e</option>
                        <option value="tinan_ne" {{ $timeFilter === 'tinan_ne' ? 'selected' : '' }}>Tinan Ne'e ({{ date('Y') }})</option>
                        <option value="custom" {{ $timeFilter === 'custom' ? 'selected' : '' }}>Data Custom...</option>
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <label class="form-label small fw-bold mb-1">Data Husi</label>
                    <input type="date" name="date_from" class="form-control form-control-sm" value="{{ $dateFrom }}">
                </div>

                <div class="col-6 col-md-2">
                    <label class="form-label small fw-bold mb-1">Data To'o</label>
                    <input type="date" name="date_to" class="form-control form-control-sm" value="{{ $dateTo }}">
                </div>

                <div class="col-6 col-md-2">
                    <label class="form-label small fw-bold mb-1">Diresaun Jerál</label>
                    <select name="dg_id" class="form-select form-select-sm">
                        <option value="">-- Hotu --</option>
                        @foreach($diresoensGerais as $dg)
                            <option value="{{ $dg->id }}" {{ $dgId == $dg->id ? 'selected' : '' }}>{{ $dg->codigo ?: $dg->naran }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-2 d-flex align-items-end gap-1">
                    <button type="submit" class="btn btn-sm btn-primary w-100"><i class="bi bi-funnel-fill me-1"></i>Filtra</button>
                    <a href="{{ route('karta_digital.relatoriu.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Statistics Pills -->
    <div class="row g-2 mb-3">
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-3 bg-white border shadow-sm">
                <div class="small text-muted">Karta Tama Hetan</div>
                <div class="fs-4 fw-bold text-primary">{{ $incomingResults->count() }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-3 bg-white border shadow-sm">
                <div class="small text-muted">Karta Sai Hetan</div>
                <div class="fs-4 fw-bold text-info">{{ $outgoingResults->count() }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-3 bg-white border shadow-sm">
                <div class="small text-muted">Totál Dokumentu</div>
                <div class="fs-4 fw-bold text-dark">{{ $incomingResults->count() + $outgoingResults->count() }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-3 bg-white border shadow-sm">
                <div class="small text-muted">Períodu</div>
                <div class="small fw-semibold text-secondary text-truncate">{{ $dateFrom ?: '-' }} to'o {{ $dateTo ?: '-' }}</div>
            </div>
        </div>
    </div>

    <!-- Results Table: Incoming Letters -->
    @if($reportType === 'incoming' || $reportType === 'all')
        <div class="card border-0 shadow-sm rounded-3 bg-white mb-4">
            <div class="card-header bg-white p-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-inbox-fill text-primary me-2"></i>Karta Tama ({{ $incomingResults->count() }})</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>No. Referénsia</th>
                            <th>Data Simu</th>
                            <th>Remetente</th>
                            <th>Asuntu</th>
                            <th>Destinatáriu</th>
                            <th class="text-center">Prioridade</th>
                            <th class="text-center">Status</th>
                            <th class="text-end pe-3">Detallu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($incomingResults as $inc)
                            <tr>
                                <td class="fw-bold font-monospace text-primary">{{ $inc->reference_number }}</td>
                                <td>{{ $inc->received_date ? \Carbon\Carbon::parse($inc->received_date)->format('d/m/Y') : '-' }}</td>
                                <td>{{ $inc->sender_institution_name ?: ($inc->senderInstitution->name ?? '-') }}</td>
                                <td class="text-truncate" style="max-width: 280px;">{{ $inc->subject }}</td>
                                <td>{{ $inc->targetDg->naran ?? ($inc->targetDn->naran ?? 'Geral') }}</td>
                                <td class="text-center"><span class="badge {{ $inc->priority === 'urjente' ? 'bg-danger' : 'bg-info text-dark' }}">{{ strtoupper($inc->priority) }}</span></td>
                                <td class="text-center"><span class="badge bg-secondary">{{ strtoupper($inc->status) }}</span></td>
                                <td class="text-end pe-3">
                                    <a href="{{ route('karta_digital.karta_tama.show', $inc->id) }}" class="btn btn-xs btn-outline-primary"><i class="bi bi-eye"></i></a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center py-4 text-muted fst-italic">La iha dadus karta tama tuir filtru.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Results Table: Outgoing Letters -->
    @if($reportType === 'outgoing' || $reportType === 'all')
        <div class="card border-0 shadow-sm rounded-3 bg-white mb-4">
            <div class="card-header bg-white p-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-send-fill text-warning me-2"></i>Karta Sai ({{ $outgoingResults->count() }})</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>No. Referénsia</th>
                            <th>Data Karta</th>
                            <th>Destinatáriu</th>
                            <th>Asuntu</th>
                            <th>Unidade Remetente</th>
                            <th class="text-center">Status Aprovasaun</th>
                            <th class="text-center">Status Enviu</th>
                            <th class="text-end pe-3">Detallu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($outgoingResults as $out)
                            <tr>
                                <td class="fw-bold font-monospace text-primary">{{ $out->reference_number }}</td>
                                <td>{{ $out->document_date ? \Carbon\Carbon::parse($out->document_date)->format('d/m/Y') : '-' }}</td>
                                <td>{{ $out->recipient_institution_name ?: ($out->externalInstitution->name ?? '-') }}</td>
                                <td class="text-truncate" style="max-width: 280px;">{{ $out->subject }}</td>
                                <td>{{ $out->senderDg->naran ?? ($out->senderDn->naran ?? 'MI') }}</td>
                                <td class="text-center">
                                    <span class="badge {{ $out->status === 'aprovado' ? 'bg-success' : ($out->status === 'rejeitado' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                        {{ strtoupper($out->status) }}
                                    </span>
                                </td>
                                <td class="text-center"><span class="badge bg-secondary">{{ $out->status === 'enviado' ? 'ENVIADU' : '-' }}</span></td>
                                <td class="text-end pe-3">
                                    <a href="{{ route('karta_digital.karta_sai.show', $out->id) }}" class="btn btn-xs btn-outline-primary"><i class="bi bi-eye"></i></a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center py-4 text-muted fst-italic">La iha dadus karta sai tuir filtru.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

</div>
@endsection
