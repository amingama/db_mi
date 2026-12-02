@extends('layouts.app')

@section('title', 'Konfigurasaun Agenda Ministru')

@section('content')
<div class="container-fluid py-3">

    <!-- Header Breadcrumbs -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="{{ route('agenda.dashboard') }}">Agenda Ministru</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Konfigurasaun</li>
                </ol>
            </nav>
            <h3 class="fw-bold text-dark mb-0">
                <i class="bi bi-gear-fill text-danger me-2"></i>Konfigurasaun & Permisaun Agenda
            </h3>
            <p class="text-muted small mb-0">Jestaun kategoria atividade, kontrolu permisaun utilizadór no audit log.</p>
        </div>
        <div>
            <button type="button" class="btn btn-primary rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#newCategoryModal">
                <i class="bi bi-plus-circle-fill me-1"></i> Aumenta Kategoria Foun
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Tabs Nav -->
    <ul class="nav nav-pills mb-4 gap-2 bg-white p-2 rounded-4 shadow-sm" id="configTabs" role="tablist">
        <li class="nav-item">
            <button class="nav-link rounded-pill active" id="categories-tab" data-bs-toggle="pill" data-bs-target="#categories-pane" type="button" role="tab">
                <i class="bi bi-tags-fill me-1"></i> Kategoria Atividade ({{ $categories->count() }})
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link rounded-pill" id="permissions-tab" data-bs-toggle="pill" data-bs-target="#permissions-pane" type="button" role="tab">
                <i class="bi bi-shield-lock-fill me-1"></i> Kontrolu Permisaun Utilizadór
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link rounded-pill" id="audit-tab" data-bs-toggle="pill" data-bs-target="#audit-pane" type="button" role="tab">
                <i class="bi bi-clock-history me-1"></i> Audit Trail (Istóriku Sistema)
            </button>
        </li>
    </ul>

    <div class="tab-content" id="configTabsContent">
        <!-- 1. Categories Pane -->
        <div class="tab-pane fade show active" id="categories-pane" role="tabpanel">
            <div class="card border-0 shadow-sm rounded-4 bg-white">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr class="small text-uppercase text-muted">
                                    <th class="ps-4">No.</th>
                                    <th>Naran Kategoria</th>
                                    <th>Slug</th>
                                    <th>Icon</th>
                                    <th>Kór</th>
                                    <th>Deskrisaun</th>
                                    <th>Status</th>
                                    <th class="text-end pe-4">Asaun</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($categories as $idx => $cat)
                                    <tr>
                                        <td class="ps-4 text-muted">{{ $idx + 1 }}</td>
                                        <td class="fw-bold text-dark">
                                            <i class="bi {{ $cat->icon }} text-primary me-2"></i>{{ $cat->name }}
                                        </td>
                                        <td class="font-monospace small text-muted">{{ $cat->slug }}</td>
                                        <td><code>{{ $cat->icon }}</code></td>
                                        <td><span class="badge bg-{{ $cat->color }}">{{ $cat->color }}</span></td>
                                        <td class="small text-muted" style="max-width: 250px;">{{ $cat->description ?: '-' }}</td>
                                        <td>
                                            @if($cat->is_active)
                                                <span class="badge bg-success rounded-pill">Ativu</span>
                                            @else
                                                <span class="badge bg-secondary rounded-pill">Inativu</span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-4">
                                            <form action="{{ route('agenda.config.category.toggle', $cat->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm {{ $cat->is_active ? 'btn-outline-danger' : 'btn-outline-success' }} rounded-pill px-3">
                                                    {{ $cat->is_active ? 'Desativa' : 'Ativa' }}
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Permissions Pane -->
        <div class="tab-pane fade" id="permissions-pane" role="tabpanel">
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm rounded-4 bg-white p-4">
                        <h5 class="fw-bold text-dark border-bottom pb-3 mb-3">
                            <i class="bi bi-person-plus-fill text-primary me-2"></i>Fó Autorizasaun ba Utilizadór
                        </h5>
                        <form action="{{ route('agenda.config.permissions.update') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-bold text-dark small">Hili Utilizadór <span class="text-danger">*</span></label>
                                <select name="user_id" class="form-select" required>
                                    <option value="">-- Hili Utilizadór --</option>
                                    @foreach($users as $u)
                                        <option value="{{ $u->id }}">{{ $u->name }} ({{ strtoupper($u->role) }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="can_manage" id="perm_manage" value="1">
                                <label class="form-check-label small fw-bold text-dark" for="perm_manage">
                                    Admin Agenda (Bele kria, edita, publika no jere agenda Ministru)
                                </label>
                            </div>
                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" name="can_view_confidential" id="perm_confidential" value="1">
                                <label class="form-check-label small fw-bold text-dark" for="perm_confidential">
                                    Asesu Konfidensiál (Gabinete Ministru de'it)
                                </label>
                            </div>
                            <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold w-100">
                                <i class="bi bi-save me-1"></i> Rai Autorizasaun
                            </button>
                        </form>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="card border-0 shadow-sm rounded-4 bg-white">
                        <div class="card-header bg-transparent border-0 pt-4 px-4 pb-2">
                            <h5 class="fw-bold text-dark mb-0">Lista Utilizadór ho Permisaun Espesiál</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr class="small text-uppercase text-muted">
                                            <th class="ps-4">Utilizadór</th>
                                            <th>Role Baze</th>
                                            <th>Jestaun (Manage)</th>
                                            <th>Konfidensiál</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($permissions as $perm)
                                            <tr>
                                                <td class="ps-4 fw-bold text-dark">{{ $perm->user->name ?? 'N/A' }}</td>
                                                <td><span class="badge bg-light text-dark border">{{ strtoupper($perm->user->role ?? 'USER') }}</span></td>
                                                <td>
                                                    @if($perm->can_manage)
                                                        <span class="badge bg-success">SIM</span>
                                                    @else
                                                        <span class="badge bg-secondary">LAE</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($perm->can_view_confidential)
                                                        <span class="badge bg-danger">SIM</span>
                                                    @else
                                                        <span class="badge bg-secondary">LAE</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center py-4 text-muted">Seidauk iha permisaun espesiál konfiguradu. Superadmin no Admin iha asesu tomak.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Audit Log Pane -->
        <div class="tab-pane fade" id="audit-pane" role="tabpanel">
            <div class="card border-0 shadow-sm rounded-4 bg-white">
                <div class="card-header bg-transparent border-0 pt-4 px-4 pb-2">
                    <h5 class="fw-bold text-dark mb-0">Audit Trail (Atividade 50 Ikus)</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr class="text-uppercase text-muted">
                                    <th class="ps-4">Data & Oras</th>
                                    <th>Utilizadór</th>
                                    <th>Asaun</th>
                                    <th>Agenda</th>
                                    <th>Deskrisaun</th>
                                    <th class="pe-4">IP Address</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($auditLogs as $log)
                                    <tr>
                                        <td class="ps-4 text-muted">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                                        <td class="fw-bold text-dark">{{ $log->user->name ?? 'Sistema' }}</td>
                                        <td><span class="badge bg-light text-dark border">{{ strtoupper($log->action) }}</span></td>
                                        <td class="font-monospace text-primary">
                                            @if($log->agenda)
                                                <a href="{{ route('agenda.show', $log->agenda_id) }}" class="text-decoration-none">
                                                    {{ $log->agenda->agenda_number }}
                                                </a>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $log->description }}</td>
                                        <td class="pe-4 text-muted">{{ $log->ip_address ?: '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">Seidauk iha rejistu audit log.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Modal Kria Kategoria Foun -->
<div class="modal fade" id="newCategoryModal" tabindex="-1" aria-labelledby="newCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <form action="{{ route('agenda.config.category.store') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold" id="newCategoryModalLabel">
                        <i class="bi bi-tag-fill text-primary me-2"></i>Kria Kategoria Foun
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark small">Naran Kategoria <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Ezemplu: Enkontru Bilaterál" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark small">Icon Bootstrap</label>
                        <input type="text" name="icon" class="form-control" placeholder="Ezemplu: bi-globe" value="bi-calendar-event">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark small">Kór Badge</label>
                        <select name="color" class="form-select">
                            <option value="primary" selected>Azul (Primary)</option>
                            <option value="success">Matak (Success)</option>
                            <option value="warning">Kinur (Warning)</option>
                            <option value="danger">Mean (Danger)</option>
                            <option value="info">Azul Naroman (Info)</option>
                            <option value="purple">Roxo (Purple)</option>
                            <option value="teal">Teal (Verde Azul)</option>
                            <option value="dark">Metan (Dark)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark small">Deskrisaun</label>
                        <textarea name="description" class="form-control" rows="2" placeholder="Esplikasaun badak kona-ba kategoria ne'e..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Rai Kategoria</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
