@extends('layouts.app')

@section('title', 'Relatóriu Agenda Ministru do Interior')

@section('content')
<div class="container-fluid py-3">

    <!-- Header Breadcrumbs -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="{{ route('agenda.dashboard') }}">Agenda Ministru</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Relatóriu</li>
                </ol>
            </nav>
            <h3 class="fw-bold text-dark mb-0">
                <i class="bi bi-file-earmark-bar-graph-fill text-primary me-2"></i>Relatóriu Atividade Institusionál
            </h3>
            <p class="text-muted small mb-0">Relatóriu diáriu, semanal, mensal, anual no estatístika atividade Ministru nian.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('agenda.export_csv', request()->query()) }}" class="btn btn-outline-success rounded-pill px-3">
                <i class="bi bi-file-earmark-excel me-1"></i> Esporta CSV / Excel
            </a>
            <a href="{{ route('agenda.export_pdf', request()->query()) }}" target="_blank" class="btn btn-outline-danger rounded-pill px-3">
                <i class="bi bi-printer-fill me-1"></i> Imprime / PDF
            </a>
            <a href="{{ route('agenda.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="bi bi-speedometer2 me-1"></i> Painél
            </a>
        </div>
    </div>

    <!-- Period Presets Card -->
    <div class="card border-0 shadow-sm rounded-4 bg-white p-3 mb-4">
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <span class="fw-bold small text-muted me-2">Periodu Pre-definidu:</span>
            <a href="{{ route('agenda.relatorio', ['period' => 'today']) }}" class="btn btn-sm rounded-pill {{ $period === 'today' ? 'btn-primary' : 'btn-outline-secondary' }}">
                Ohin Loron
            </a>
            <a href="{{ route('agenda.relatorio', ['period' => 'week']) }}" class="btn btn-sm rounded-pill {{ $period === 'week' ? 'btn-primary' : 'btn-outline-secondary' }}">
                Semana Ne'e
            </a>
            <a href="{{ route('agenda.relatorio', ['period' => 'month']) }}" class="btn btn-sm rounded-pill {{ $period === 'month' ? 'btn-primary' : 'btn-outline-secondary' }}">
                Fulan Ne'e
            </a>
            <a href="{{ route('agenda.relatorio', ['period' => 'year']) }}" class="btn btn-sm rounded-pill {{ $period === 'year' ? 'btn-primary' : 'btn-outline-secondary' }}">
                Tinan Ne'e
            </a>
            <a href="{{ route('agenda.relatorio', ['period' => 'all']) }}" class="btn btn-sm rounded-pill {{ $period === 'all' && !request('start_date') ? 'btn-primary' : 'btn-outline-secondary' }}">
                Hotu-hotu
            </a>
        </div>
    </div>

    <!-- Custom Filters Card -->
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
        <form action="{{ route('agenda.relatorio') }}" method="GET">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small text-muted">Data Hahú</label>
                    <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">Data Remata</label>
                    <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">Kategoria</label>
                    <select name="category_id" class="form-select">
                        <option value="">-- Kategoria Hotu --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">Status</label>
                    <select name="status" class="form-select">
                        <option value="">-- Status Hotu --</option>
                        <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Publika</option>
                        <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Konfirmadu</option>
                        <option value="rescheduled" {{ request('status') == 'rescheduled' ? 'selected' : '' }}>Mudansa Oráriu</option>
                        <option value="postponed" {{ request('status') == 'postponed' ? 'selected' : '' }}>Adia</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Remata Ona</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Kanseladu</option>
                    </select>
                </div>
                <div class="col-12 d-flex justify-content-end gap-2">
                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                        <i class="bi bi-funnel-fill me-1"></i> Aplika Filtru
                    </button>
                    <a href="{{ route('agenda.relatorio') }}" class="btn btn-outline-secondary rounded-pill px-3">
                        Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Summary KPI Row -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-3 p-3 bg-white text-center">
                <span class="text-muted small">Total Atividade</span>
                <h3 class="fw-bold text-primary mb-0 mt-1">{{ number_format($totalCount) }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-3 p-3 bg-white text-center">
                <span class="text-muted small">Remata Ona</span>
                <h3 class="fw-bold text-success mb-0 mt-1">{{ number_format($statusCounts['completed'] ?? 0) }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-3 p-3 bg-white text-center">
                <span class="text-muted small">Konfirmadu / Publika</span>
                <h3 class="fw-bold text-info mb-0 mt-1">{{ number_format(($statusCounts['confirmed'] ?? 0) + ($statusCounts['published'] ?? 0)) }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-3 p-3 bg-white text-center">
                <span class="text-muted small">Adia / Kanseladu</span>
                <h3 class="fw-bold text-danger mb-0 mt-1">{{ number_format(($statusCounts['postponed'] ?? 0) + ($statusCounts['cancelled'] ?? 0)) }}</h3>
            </div>
        </div>
    </div>

    <!-- Table of Report Records -->
    <div class="card border-0 shadow-sm rounded-4 bg-white">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="small text-uppercase text-muted">
                            <th class="ps-4">No. Agenda</th>
                            <th>Data & Oras</th>
                            <th>Kategoria</th>
                            <th>Títulu Atividade</th>
                            <th>Fatin</th>
                            <th>Responsável</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Asaun</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($agendas as $ag)
                            <tr>
                                <td class="ps-4 font-monospace fw-bold text-primary">
                                    {{ $ag->agenda_number }}
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $ag->activity_date->format('d/m/Y') }}</div>
                                    <small class="text-muted">{{ substr($ag->start_time, 0, 5) }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $ag->category_name }}</span>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark text-truncate" style="max-width: 280px;" title="{{ $ag->title }}">
                                        {{ $ag->title }}
                                    </div>
                                </td>
                                <td class="small text-muted">{{ $ag->location }}</td>
                                <td class="small text-muted">{{ $ag->responsible_person ?: 'Gabinete' }}</td>
                                <td>
                                    <span class="badge {{ $ag->status_badge['class'] }}">{{ $ag->status_badge['label'] }}</span>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('agenda.show', $ag->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                        Detallu
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-calendar-x fs-2 d-block mb-2 opacity-50"></i>
                                    La hetan dadus ba periodu ne'e.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($agendas->hasPages())
                <div class="p-3 border-top d-flex justify-content-end">
                    {{ $agendas->links() }}
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
