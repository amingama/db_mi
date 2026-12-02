@extends('layouts.app')

@section('title', 'Relatóriu Sugestões e Crítica Digital')

@section('content')
<div class="container-fluid py-3">

    <!-- Header & Actions -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="{{ route('sugestaun.dashboard') }}">Sugestões e Crítica</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Relatóriu & Analítika</li>
                </ol>
            </nav>
            <h3 class="fw-bold text-dark mb-0">
                <i class="bi bi-file-earmark-bar-graph-fill text-primary me-2"></i>Relatóriu & Estatístika Anónimu
            </h3>
            <p class="text-muted small mb-0">
                Analítika agregada ho garantia rigorosa ba anonimatu funsionáriu hotu-hotu.
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('sugestaun.export_csv', request()->query()) }}" class="btn btn-outline-success rounded-pill px-3">
                <i class="bi bi-file-earmark-excel-fill me-1"></i> Esporta ba CSV / Excel
            </a>
            <a href="{{ route('sugestaun.print_pdf', request()->query()) }}" target="_blank" class="btn btn-outline-danger rounded-pill px-3">
                <i class="bi bi-printer-fill me-1"></i> Imprime / PDF
            </a>
            <a href="{{ route('sugestaun.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="bi bi-speedometer2 me-1"></i> Painél
            </a>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
        <h6 class="fw-bold text-dark mb-3">
            <i class="bi bi-funnel-fill text-warning me-1"></i>Filtru Dadus Relatóriu
        </h6>
        <form action="{{ route('sugestaun.relatoriu') }}" method="GET">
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
                    <select name="category" class="form-select">
                        <option value="">-- Kategoria Hotu --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->name }}" {{ request('category') == $cat->name ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">Status</label>
                    <select name="status" class="form-select">
                        <option value="">-- Status Hotu --</option>
                        <option value="submetidu" {{ request('status') == 'submetidu' ? 'selected' : '' }}>Submetidu</option>
                        <option value="em_analise" {{ request('status') == 'em_analise' ? 'selected' : '' }}>Iha Análise</option>
                        <option value="pendente_resposta" {{ request('status') == 'pendente_resposta' ? 'selected' : '' }}>Pendente Resposta</option>
                        <option value="respondidu" {{ request('status') == 'respondidu' ? 'selected' : '' }}>Respondidu</option>
                        <option value="rezolvidu" {{ request('status') == 'rezolvidu' ? 'selected' : '' }}>Rezolvidu</option>
                        <option value="arkivadu" {{ request('status') == 'arkivadu' ? 'selected' : '' }}>Arkivadu</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">Prioridade</label>
                    <select name="priority" class="form-select">
                        <option value="">-- Prioridade Hotu --</option>
                        <option value="urjente" {{ request('priority') == 'urjente' ? 'selected' : '' }}>Urjente</option>
                        <option value="importante" {{ request('priority') == 'importante' ? 'selected' : '' }}>Importante</option>
                        <option value="normal" {{ request('priority') == 'normal' ? 'selected' : '' }}>Normal</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">Nivel Destinatáriu</label>
                    <select name="recipient_level" class="form-select">
                        <option value="">-- Nivel Hotu --</option>
                        <option value="diretor_geral" {{ request('recipient_level') == 'diretor_geral' ? 'selected' : '' }}>Diretor Jerál</option>
                        <option value="diretor_nacional" {{ request('recipient_level') == 'diretor_nacional' ? 'selected' : '' }}>Diretor Nasionál</option>
                        <option value="chefe_departamento" {{ request('recipient_level') == 'chefe_departamento' ? 'selected' : '' }}>Chefe Departamentu</option>
                        <option value="chefe_seccao" {{ request('recipient_level') == 'chefe_seccao' ? 'selected' : '' }}>Chefe Seksaun</option>
                    </select>
                </div>
                <div class="col-md-6 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary rounded-pill px-4 flex-fill">
                        <i class="bi bi-funnel-fill me-1"></i> Aplika Filtru
                    </button>
                    <a href="{{ route('sugestaun.relatoriu') }}" class="btn btn-outline-secondary rounded-pill px-3">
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
                <span class="text-muted small">Total Submisaun Filtradu</span>
                <h3 class="fw-bold text-primary mb-0 mt-1">{{ number_format($totalCount) }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-3 p-3 bg-white text-center">
                <span class="text-muted small">Respondidu</span>
                <h3 class="fw-bold text-success mb-0 mt-1">{{ number_format($byStatus['respondidu'] ?? 0) }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-3 p-3 bg-white text-center">
                <span class="text-muted small">Rezolvidu</span>
                <h3 class="fw-bold text-success mb-0 mt-1">{{ number_format($byStatus['rezolvidu'] ?? 0) }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-3 p-3 bg-white text-center">
                <span class="text-muted small">Iha Análise / Pendente</span>
                <h3 class="fw-bold text-warning mb-0 mt-1">{{ number_format(($byStatus['em_analise'] ?? 0) + ($byStatus['submetidu'] ?? 0) + ($byStatus['pendente_resposta'] ?? 0)) }}</h3>
            </div>
        </div>
    </div>

    <!-- Report Table -->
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
                            <th>Data</th>
                            <th class="text-end pe-4">Asaun</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($submissions as $sub)
                            <tr>
                                <td class="ps-4 font-monospace fw-bold text-primary">
                                    {{ $sub->protocol_number }}
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $sub->category_name }}</span>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark text-truncate" style="max-width: 280px;" title="{{ $sub->title }}">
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
                                    {{ $sub->created_at->format('d/m/Y') }}
                                </td>
                                <td class="text-end pe-4">
                                    @if(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
                                        <a href="{{ route('sugestaun.show', $sub->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                            Detallu
                                        </a>
                                    @else
                                        <a href="{{ route('sugestaun.track', ['code' => $sub->protocol_number]) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-2">
                                            <i class="bi bi-search"></i>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-2 opacity-50"></i>
                                    La hetan dadus tuir filtru ne'ebé hili.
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
