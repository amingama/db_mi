@extends('layouts.app')

@section('title', 'Detallu Mapa Férias')
@section('page_title', 'Detallu Kálkulu Mapa Férias')

@section('content')
@php
    $emp = $ferias->funcionario;
    $balStatus = $ferias->balance_status;
    $balBadge = match($balStatus) {
        'negativu', 'hotu' => 'bg-danger',
        'besik_hotu'       => 'bg-warning text-dark',
        default            => 'bg-success',
    };
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('ferias.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Fila ba Mapa Férias
    </a>
    <div class="d-flex gap-2">
        <a href="{{ route('ferias.print', $ferias->id) }}" target="_blank" class="btn btn-primary btn-sm">
            <i class="bi bi-printer-fill me-1"></i>Print
        </a>
        <a href="{{ route('ferias.pdf', $ferias->id) }}" class="btn btn-danger btn-sm">
            <i class="bi bi-file-earmark-pdf-fill me-1"></i>Download PDF
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-header bg-dark text-white py-3 px-4 d-flex justify-content-between align-items-center">
        <div>
            <h6 class="fw-bold mb-0"><i class="bi bi-person-badge-fill text-warning me-2"></i>{{ $emp?->naran_kompletu ?? '-' }} ({{ $emp?->numero_id ?? '-' }})</h6>
            <small class="text-white-50">{{ $emp?->diresaun_geral ?? '-' }} &bull; {{ $emp?->kargo_actual ?: ($emp?->cargo ?: '-') }}</small>
        </div>
        <span class="badge {{ $balBadge }} fs-6 px-3 py-2">Restu: {{ (int)$ferias->restu_loron_licenca }} loron</span>
    </div>

    <div class="card-body p-4">
        @if((int)$ferias->restu_loron_licenca < 0)
            <div class="alert alert-danger py-2 small mb-3">
                <i class="bi bi-exclamation-triangle-fill me-1"></i><strong>Atensaun Saldo Negativu:</strong> Total loron férias ({{ $ferias->total_loron }}) liu fali direitu licenca ({{ (int)$ferias->total_loron_licenca }}).
            </div>
        @endif

        <div class="row g-3 small mb-4">
            <div class="col-6 col-md-3">
                <span class="text-muted d-block">Loron Hahu</span>
                <strong class="fs-6">{{ $ferias->loron_hahu?->format('d/m/Y') ?? '-' }}</strong>
            </div>
            <div class="col-6 col-md-3">
                <span class="text-muted d-block">Data Remata</span>
                <strong class="fs-6">{{ $ferias->data_remata?->format('d/m/Y') ?? '-' }}</strong>
            </div>
            <div class="col-6 col-md-3">
                <span class="text-muted d-block">Data Hahu Servico</span>
                <strong class="fs-6 text-primary">{{ $ferias->data_hahu_servico?->format('d/m/Y') ?? '-' }}</strong>
            </div>
            <div class="col-6 col-md-3">
                <span class="text-muted d-block">Total Loron (Servisu)</span>
                <strong class="fs-5 text-primary">{{ $ferias->total_loron }} loron</strong>
            </div>
            <div class="col-6 col-md-3 pt-2 border-top">
                <span class="text-muted d-block">Total Loron Licenca</span>
                <strong>{{ (int)$ferias->total_loron_licenca }}</strong>
            </div>
            <div class="col-6 col-md-3 pt-2 border-top">
                <span class="text-muted d-block">Restu Loron Licenca</span>
                <strong class="{{ (int)$ferias->restu_loron_licenca < 0 ? 'text-danger' : 'text-success' }}">{{ (int)$ferias->restu_loron_licenca }}</strong>
            </div>
            <div class="col-12 col-md-6 pt-2 border-top">
                <span class="text-muted d-block">Observasaun</span>
                <strong>{{ $ferias->observasaun ?: '-' }}</strong>
            </div>
        </div>

        <div class="p-3 bg-light rounded-3 border small">
            <div class="fw-bold text-dark mb-2"><i class="bi bi-calculator me-1 text-primary"></i>Detallu Kálkulu Automátiku (Backend)</div>
            <div class="row g-2">
                <div class="col-6 col-md-3">Totál Loron Kalendáriu: <strong>{{ $breakdown['calendar_days'] }}</strong></div>
                <div class="col-6 col-md-3">Sábado &amp; Domingo: <strong class="text-danger">-{{ $breakdown['weekends_excluded'] }}</strong></div>
                <div class="col-6 col-md-3">Feriadu iha Loron Servisu: <strong class="text-warning">-{{ $breakdown['holidays_excluded'] }}</strong></div>
                <div class="col-6 col-md-3">Total Loron Férias: <strong class="text-primary">{{ $breakdown['total_loron'] }}</strong></div>
            </div>
            @if(!empty($breakdown['matched_holidays']))
                <div class="mt-2 pt-2 border-top">
                    <span class="text-muted">Feriadu ne'ebé esklui:</span>
                    @foreach($breakdown['matched_holidays'] as $mh)
                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger ms-1">{{ $mh['date'] }} &bull; {{ $mh['name'] }}</span>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
