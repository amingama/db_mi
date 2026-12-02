@extends('layouts.app')

@section('title', 'Ha\'u nia Submisaun')

@section('content')
<div class="container-fluid py-3">

    <!-- Header & Action -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="{{ route('sugestaun.dashboard') }}">Sugestões e Crítica</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Ha'u nia Submisaun</li>
                </ol>
            </nav>
            <h3 class="fw-bold text-dark mb-0">
                <i class="bi bi-person-fill-lock text-primary me-2"></i>Ha'u nia Submisaun
            </h3>
            <p class="text-muted small mb-0">
                Lista sugestaun no krítika ne'ebé ita-boot haruka ona. Ita-boot bele haree resposta husi lideransa iha ne'e.
            </p>
        </div>
        <div>
            <a href="{{ route('sugestaun.create') }}" class="btn btn-warning fw-bold text-dark rounded-pill px-3 shadow-sm">
                <i class="bi bi-plus-circle-fill me-1"></i> Haruka Submisaun Foun
            </a>
        </div>
    </div>

    <!-- Privacy & Anonymity Assurance -->
    <div class="alert alert-light border shadow-sm rounded-3 mb-4 d-flex align-items-center">
        <i class="bi bi-shield-lock-fill fs-4 text-success me-3"></i>
        <div class="small">
            <strong>Proteksaun Totál:</strong> Maski ita-boot bele haree ita-boot nia submisaun iha lista ne'e, lideransa sira 
            <strong>labele haree</strong> katak mensajen ne'e mai husi ita-boot. Ba sira, autor sempre mosu nu'udar <code>ANÓNIMU</code>.
        </div>
    </div>

    <!-- Table Card -->
    <div class="card border-0 shadow-sm rounded-4 bg-white">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="small text-uppercase text-muted">
                            <th class="ps-4">No. Protokolu</th>
                            <th>Kategoria</th>
                            <th>Títulu</th>
                            <th>Destinatáriu</th>
                            <th>Prioridade</th>
                            <th>Status</th>
                            <th>Resposta Lideransa</th>
                            <th>Data Submete</th>
                            <th class="text-end pe-4">Asaun</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($submissions as $sub)
                            <tr>
                                <td class="ps-4 fw-bold font-monospace text-primary">
                                    {{ $sub->protocol_number }}
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        {{ $sub->category_name }}
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark text-truncate" style="max-width: 250px;" title="{{ $sub->title }}">
                                        {{ $sub->title }}
                                    </div>
                                </td>
                                <td class="small text-muted">
                                    <i class="bi bi-person-badge me-1"></i>
                                    {{ $sub->recipient_title ?? ucwords(str_replace('_', ' ', $sub->recipient_level)) }}
                                </td>
                                <td>
                                    @if($sub->priority === 'urjente')
                                        <span class="badge bg-danger">Urjente</span>
                                    @elseif($sub->priority === 'importante')
                                        <span class="badge bg-warning text-dark">Importante</span>
                                    @else
                                        <span class="badge bg-info text-dark">Normal</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $statusBadges = [
                                            'submetidu' => ['bg' => 'secondary', 'label' => 'Submetidu'],
                                            'simu_ona' => ['bg' => 'info text-dark', 'label' => 'Simu Ona'],
                                            'em_analise' => ['bg' => 'primary', 'label' => 'Iha Análise'],
                                            'pendente_resposta' => ['bg' => 'warning text-dark', 'label' => 'Pendente Resposta'],
                                            'respondidu' => ['bg' => 'success', 'label' => 'Respondidu'],
                                            'rezolvidu' => ['bg' => 'success', 'label' => 'Rezolvidu'],
                                            'encaminhadu' => ['bg' => 'info text-dark', 'label' => 'Encaminhadu'],
                                            'arkivadu' => ['bg' => 'dark', 'label' => 'Arkivadu'],
                                        ];
                                        $st = $statusBadges[$sub->status] ?? ['bg' => 'secondary', 'label' => ucfirst($sub->status)];
                                    @endphp
                                    <span class="badge bg-{{ $st['bg'] }}">{{ $st['label'] }}</span>
                                </td>
                                <td>
                                    @php
                                        $authResponsesCount = $sub->responses->where('sender_type', 'authority')->count();
                                    @endphp
                                    @if($authResponsesCount > 0)
                                        <span class="badge bg-success rounded-pill px-2 py-1">
                                            <i class="bi bi-chat-dots-fill me-1"></i> {{ $authResponsesCount }} Resposta
                                        </span>
                                    @else
                                        <span class="text-muted small">Seidauk iha</span>
                                    @endif
                                </td>
                                <td class="small text-muted">
                                    {{ $sub->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('sugestaun.track', ['code' => $sub->tracking_token]) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                        <i class="bi bi-clock-history me-1"></i> Akompaña
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-2 opacity-50"></i>
                                    Ita-boot seidauk haruka sugestaun ka krítika ruma.
                                    <div class="mt-2">
                                        <a href="{{ route('sugestaun.create') }}" class="btn btn-sm btn-warning fw-bold text-dark rounded-pill px-3">
                                            <i class="bi bi-plus-circle me-1"></i> Haruka Agora
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($submissions->hasPages())
                <div class="p-3 border-top d-flex justify-content-end">
                    {{ $submissions->links() }}
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
