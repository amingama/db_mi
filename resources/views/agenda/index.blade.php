@extends('layouts.app')

@section('title', 'Lista Agenda Ministru do Interior')

@section('content')
<div class="container-fluid py-3">

    <!-- Header & Action -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="{{ route('agenda.dashboard') }}">Agenda Ministru</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Lista Atividade</li>
                </ol>
            </nav>
            <h3 class="fw-bold text-dark mb-0">
                <i class="bi bi-list-check text-primary me-2"></i>Lista Atividade Institusionál Ministru
            </h3>
            <p class="text-muted small mb-0">
                Informasaun kompletu kona-ba oráriu, reuniaun, vizita servisu no eventu ofisiál Ministru nian.
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('agenda.calendar') }}" class="btn btn-outline-primary rounded-pill px-3">
                <i class="bi bi-calendar3 me-1"></i> Kalendáriu
            </a>
            @if($canManage)
                <a href="{{ route('agenda.create') }}" class="btn btn-warning fw-bold text-dark rounded-pill px-3 shadow-sm">
                    <i class="bi bi-plus-circle-fill me-1"></i> Kria Agenda Foun
                </a>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Filter Card -->
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
        <form action="{{ route('agenda.index') }}" method="GET">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small text-muted">Buka liafuan / fatin / partisipante</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" 
                               placeholder="Títulu, kódigu, fatin..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">Kategoria</label>
                    <select name="category_id" class="form-select">
                        <option value="">-- Kategoria Hotu --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">Status</label>
                    <select name="status" class="form-select">
                        <option value="">-- Status Hotu --</option>
                        <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Publika</option>
                        <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Konfirmadu</option>
                        <option value="rescheduled" {{ request('status') == 'rescheduled' ? 'selected' : '' }}>Mudansa Oráriu</option>
                        <option value="postponed" {{ request('status') == 'postponed' ? 'selected' : '' }}>Adia</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Kanseladu</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Remata Ona</option>
                        @if($canManage)
                            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                        @endif
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">Data Hahú</label>
                    <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">Data Remata</label>
                    <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                </div>
                <div class="col-12 d-flex justify-content-end gap-2">
                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                        <i class="bi bi-funnel-fill me-1"></i> Filtru
                    </button>
                    <a href="{{ route('agenda.index') }}" class="btn btn-outline-secondary rounded-pill px-3">
                        Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Agendas Table Card -->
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
                            <th>Fatin / Lokalizasaun</th>
                            <th>Partisipante</th>
                            <th>Prioridade</th>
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
                                    <small class="text-muted">{{ substr($ag->start_time, 0, 5) }} {{ $ag->end_time ? '- ' . substr($ag->end_time, 0, 5) : '' }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        {{ $ag->category_name }}
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark text-truncate" style="max-width: 260px;" title="{{ $ag->title }}">
                                        <a href="{{ route('agenda.show', $ag->id) }}" class="text-dark text-decoration-none">
                                            {{ $ag->title }}
                                        </a>
                                    </div>
                                    @if($ag->confidentiality !== 'public')
                                        <span class="badge {{ $ag->confidentiality_badge['class'] }}" style="font-size: 0.65rem;">
                                            {{ $ag->confidentiality_badge['label'] }}
                                        </span>
                                    @endif
                                </td>
                                <td class="small text-muted">
                                    <i class="bi bi-geo-alt-fill text-danger me-1"></i> {{ $ag->location }}
                                </td>
                                <td class="small text-muted text-truncate" style="max-width: 180px;">
                                    {{ $ag->participants ?: '-' }}
                                </td>
                                <td>
                                    <span class="badge {{ $ag->priority_badge['class'] }}">{{ $ag->priority_badge['label'] }}</span>
                                </td>
                                <td>
                                    <span class="badge {{ $ag->status_badge['class'] }}">{{ $ag->status_badge['label'] }}</span>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('agenda.show', $ag->id) }}" class="btn btn-outline-primary rounded-pill px-3" title="Detallu">
                                            <i class="bi bi-eye"></i> Detallu
                                        </a>
                                        @if($canManage)
                                            <a href="{{ route('agenda.edit', $ag->id) }}" class="btn btn-outline-secondary ms-1 rounded-pill px-2" title="Edita">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="bi bi-calendar-x fs-2 d-block mb-2 opacity-50"></i>
                                    La hetan dadus agenda tuir filtru ne'ebé hili.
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
