@extends('layouts.app')

@section('title', 'Inbox Sugestões e Crítica')

@section('content')
<div class="container-fluid py-3">

    <!-- Header & Breadcrumbs -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="{{ route('sugestaun.dashboard') }}">Sugestões e Crítica</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Inbox Lideransa</li>
                </ol>
            </nav>
            <h3 class="fw-bold text-dark mb-0">
                <i class="bi bi-inbox-fill text-primary me-2"></i>Inbox Sugestões e Crítica Digital
            </h3>
            <p class="text-muted small mb-0">
                Jestaun, análise no resposta ba sujestaun no krítika anónimu sira ne'ebé hato'o ba ita-boot ka unidade orgánika.
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('sugestaun.relatoriu') }}" class="btn btn-outline-primary rounded-pill px-3">
                <i class="bi bi-file-earmark-bar-graph me-1"></i> Relatóriu
            </a>
            <a href="{{ route('sugestaun.create') }}" class="btn btn-warning fw-bold text-dark rounded-pill px-3 shadow-sm">
                <i class="bi bi-plus-circle-fill me-1"></i> Haruka Foun
            </a>
        </div>
    </div>

    <!-- Status Tabs Nav -->
    <ul class="nav nav-pills mb-4 gap-2 bg-white p-2 rounded-4 shadow-sm">
        <li class="nav-item">
            <a class="nav-link rounded-pill {{ ($statusTab === 'all') ? 'active bg-primary' : 'text-dark' }}" 
               href="{{ route('sugestaun.inbox', ['status' => 'all']) }}">
                <i class="bi bi-collection me-1"></i> Hotu-hotu
                <span class="badge bg-light text-dark ms-1">{{ $counts['all'] ?? 0 }}</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link rounded-pill {{ ($statusTab === 'pendente_resposta') ? 'active bg-warning text-dark' : 'text-dark' }}" 
               href="{{ route('sugestaun.inbox', ['status' => 'pendente_resposta']) }}">
                <i class="bi bi-hourglass-split me-1"></i> Pendente Resposta
                <span class="badge bg-danger text-white ms-1">{{ $counts['pendente'] ?? 0 }}</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link rounded-pill {{ ($statusTab === 'em_analise') ? 'active bg-info text-dark' : 'text-dark' }}" 
               href="{{ route('sugestaun.inbox', ['status' => 'em_analise']) }}">
                <i class="bi bi-search me-1"></i> Iha Análise
                <span class="badge bg-light text-dark ms-1">{{ $counts['em_analise'] ?? 0 }}</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link rounded-pill {{ ($statusTab === 'respondidu') ? 'active bg-success' : 'text-dark' }}" 
               href="{{ route('sugestaun.inbox', ['status' => 'respondidu']) }}">
                <i class="bi bi-chat-check-fill me-1"></i> Respondidu
                <span class="badge bg-light text-dark ms-1">{{ $counts['respondidu'] ?? 0 }}</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link rounded-pill {{ ($statusTab === 'rezolvidu') ? 'active bg-success' : 'text-dark' }}" 
               href="{{ route('sugestaun.inbox', ['status' => 'rezolvidu']) }}">
                <i class="bi bi-check-circle-fill me-1"></i> Rezolvidu
                <span class="badge bg-light text-dark ms-1">{{ $counts['rezolvidu'] ?? 0 }}</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link rounded-pill {{ ($statusTab === 'arkivadu') ? 'active bg-secondary' : 'text-dark' }}" 
               href="{{ route('sugestaun.inbox', ['status' => 'arkivadu']) }}">
                <i class="bi bi-archive-fill me-1"></i> Arkivadu
                <span class="badge bg-light text-dark ms-1">{{ $counts['arkivadu'] ?? 0 }}</span>
            </a>
        </li>
    </ul>

    <!-- Filter & Search Card -->
    <div class="card border-0 shadow-sm rounded-4 bg-white p-3 mb-4">
        <form action="{{ route('sugestaun.inbox') }}" method="GET">
            <input type="hidden" name="status" value="{{ $statusTab }}">
            <div class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" 
                               placeholder="Buka tuir títulu, protokolu, ka liafuan..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="category" class="form-select">
                        <option value="">-- Kategoria Hotu --</option>
                        @foreach($categories as $c)
                            <option value="{{ $c->name }}" {{ request('category') == $c->name ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="priority" class="form-select">
                        <option value="">-- Prioridade Hotu --</option>
                        <option value="urjente" {{ request('priority') == 'urjente' ? 'selected' : '' }}>Urjente</option>
                        <option value="importante" {{ request('priority') == 'importante' ? 'selected' : '' }}>Importante</option>
                        <option value="normal" {{ request('priority') == 'normal' ? 'selected' : '' }}>Normal</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-primary rounded-3 flex-fill">
                        <i class="bi bi-funnel-fill me-1"></i> Filtru
                    </button>
                    <a href="{{ route('sugestaun.inbox', ['status' => $statusTab]) }}" class="btn btn-outline-secondary rounded-3" title="Reset">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Inbox Submissions List -->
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
                            <th>Autor</th>
                            <th>Prioridade</th>
                            <th>Status</th>
                            <th>Data Simu</th>
                            <th class="text-end pe-4">Asaun</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($suggestions as $sub)
                            <tr class="{{ !$sub->read_at ? 'table-warning bg-opacity-10 fw-semibold' : '' }}">
                                <td class="ps-4 font-monospace fw-bold text-primary">
                                    {{ $sub->protocol_number }}
                                    @if(!$sub->read_at)
                                        <span class="badge bg-danger rounded-pill ms-1" style="font-size: 0.65rem;">FOUN</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        {{ $sub->category_name }}
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark text-truncate" style="max-width: 260px;" title="{{ $sub->title }}">
                                        {{ $sub->title }}
                                    </div>
                                </td>
                                <td class="small text-muted">
                                    <i class="bi bi-person-badge me-1"></i>
                                    {{ $sub->recipient_title ?? ucwords(str_replace('_', ' ', $sub->recipient_level)) }}
                                </td>
                                <td>
                                    <span class="badge bg-dark rounded-pill">
                                        <i class="bi bi-incognito me-1"></i> ANÓNIMU
                                    </span>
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
                                <td class="small text-muted">
                                    {{ $sub->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('sugestaun.show', $sub->id) }}" class="btn btn-sm btn-primary rounded-pill px-3 shadow-sm">
                                        <i class="bi bi-chat-left-text-fill me-1"></i> Analiza & Responde
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-2 opacity-50"></i>
                                    Seidauk iha submisaun tuir filtru ne'e.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($suggestions->hasPages())
                <div class="p-3 border-top d-flex justify-content-end">
                    {{ $suggestions->links() }}
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
