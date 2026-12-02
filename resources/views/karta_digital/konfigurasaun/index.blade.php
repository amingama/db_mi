@extends('layouts.app')

@section('title', 'Konfigurasaun Karta Digital - Super Admin')
@section('page_title', 'Konfigurasaun Karta Digital')

@section('content')
<div class="container-fluid px-0">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Header Card -->
    <div class="card border-0 shadow-sm rounded-3 bg-white mb-3">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge bg-danger bg-opacity-10 text-danger px-2 py-1 fs-6 border border-danger">
                    <i class="bi bi-shield-lock-fill me-1"></i>SUPER ADMIN ONLY
                </span>
                <span class="badge bg-light text-secondary border">Ministério do Interior</span>
            </div>
            <h4 class="fw-bold text-dark mb-1">Konfigurasaun Karta Digital</h4>
            <p class="text-muted small mb-0">Jere permisaun utilizadór tuir unidade orgánika, lista ministériu/embaixada no istóriku audit trail.</p>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="card border-0 shadow-sm rounded-3 bg-white mb-3">
        <div class="card-body p-2 p-md-3">
            <ul class="nav nav-pills gap-2" id="configTabs">
                <li class="nav-item">
                    <a class="nav-link {{ $activeTab === 'permissions' ? 'active' : '' }} small fw-semibold" href="{{ route('karta_digital.konfigurasaun.index', ['tab' => 'permissions']) }}">
                        <i class="bi bi-person-check-fill me-1"></i>Permisaun Utilizadór (Role & Permissions)
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $activeTab === 'institutions' ? 'active' : '' }} small fw-semibold" href="{{ route('karta_digital.konfigurasaun.index', ['tab' => 'institutions']) }}">
                        <i class="bi bi-building me-1"></i>Instituisaun Externa (Ministériu & Embaixada)
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $activeTab === 'audit_logs' ? 'active' : '' }} small fw-semibold" href="{{ route('karta_digital.konfigurasaun.index', ['tab' => 'audit_logs']) }}">
                        <i class="bi bi-shield-shaded me-1"></i>Audit Trail & Seguransa
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- TAB 1: PERMISSIONS -->
    @if($activeTab === 'permissions')
        <div class="card border-0 shadow-sm rounded-3 bg-white mb-4">
            <div class="card-header bg-white p-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-people-fill text-primary me-2"></i>Permisaun Aksesu Karta Digital</h6>
                <button type="button" class="btn btn-sm btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalAddPermission">
                    <i class="bi bi-person-plus-fill me-1"></i>Atribui Permisaun Ba Utilizadór
                </button>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light text-secondary text-uppercase" style="font-size: 0.72rem;">
                        <tr>
                            <th class="ps-3">Utilizadór</th>
                            <th>Role Karta</th>
                            <th>Unidade Orgánika</th>
                            <th class="text-center">Karta Tama</th>
                            <th class="text-center">Karta Sai</th>
                            <th class="text-center">Aprova</th>
                            <th class="text-center">Haruka</th>
                            <th class="text-center">Konfidensiál</th>
                            <th class="pe-3 text-end">Asaun</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($permissions as $p)
                            <tr>
                                <td class="ps-3">
                                    <div class="fw-bold text-dark">{{ $p->user->name ?? 'Utilizadór' }}</div>
                                    <small class="text-muted">{{ $p->user->email ?? '' }}</small>
                                </td>
                                <td>
                                    @php
                                        $roleVal = $p->role_type ?? $p->correspondence_role ?? 'staff';
                                        $badgeClass = match($roleVal) {
                                            'superadmin' => 'bg-danger',
                                            'admin_dg' => 'bg-primary',
                                            'admin_dn' => 'bg-info text-dark',
                                            'admin_dep' => 'bg-success',
                                            'admin_sec' => 'bg-warning text-dark',
                                            default => 'bg-secondary'
                                        };
                                        $roleLabel = match($roleVal) {
                                            'superadmin' => 'Super Admin',
                                            'admin_dg' => 'Diretór Jerál',
                                            'admin_dn' => 'Diretór Nasionál',
                                            'admin_dep' => 'Xefe Departamentu',
                                            'admin_sec' => 'Xefe Seksaun',
                                            'staff' => 'Operadór / Staff',
                                            default => ucwords(str_replace('_', ' ', $roleVal))
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">{{ $roleLabel }}</span>
                                </td>
                                <td>
                                    <small class="text-dark fw-semibold d-block">{{ $p->diresaunGeral->naran ?? 'Hotu / Geral' }}</small>
                                    @if($p->diresaunNacional)
                                        <small class="text-muted d-block">&bull; {{ $p->diresaunNacional->naran }}</small>
                                    @endif
                                </td>
                                <td class="text-center">{!! $p->create_incoming ? '<i class="bi bi-check-circle-fill text-success fs-6"></i>' : '<i class="bi bi-dash text-muted"></i>' !!}</td>
                                <td class="text-center">{!! $p->create_outgoing ? '<i class="bi bi-check-circle-fill text-success fs-6"></i>' : '<i class="bi bi-dash text-muted"></i>' !!}</td>
                                <td class="text-center">{!! $p->approve_outgoing ? '<i class="bi bi-check-circle-fill text-success fs-6"></i>' : '<i class="bi bi-dash text-muted"></i>' !!}</td>
                                <td class="text-center">{!! $p->distribute_incoming ? '<i class="bi bi-check-circle-fill text-success fs-6"></i>' : '<i class="bi bi-dash text-muted"></i>' !!}</td>
                                <td class="text-center">{!! $p->archive_correspondence ? '<i class="bi bi-archive-fill text-info fs-6"></i>' : '<i class="bi bi-dash text-muted"></i>' !!}</td>
                                <td class="pe-3 text-end">
                                    <form action="{{ route('karta_digital.konfigurasaun.permissions.revoke', $p->id) }}" method="POST" onsubmit="return confirm('Tebes atu hasai permisaun ne\'e?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-xs btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="text-center py-4 text-muted fst-italic">Seidauk iha permisaun espesífiku. Super Admin iha aksesu totál.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($permissions->hasPages())
                <div class="card-footer bg-white p-3 border-top">{{ $permissions->links() }}</div>
            @endif
        </div>
    @endif

    <!-- TAB 2: INSTITUTIONS -->
    @if($activeTab === 'institutions')
        <div class="card border-0 shadow-sm rounded-3 bg-white mb-4">
            <div class="card-header bg-white p-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-building text-primary me-2"></i>Instituisaun Externa (Governu & Embaixada)</h6>
                <button type="button" class="btn btn-sm btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalAddInstitution">
                    <i class="bi bi-plus-circle me-1"></i>Aumenta Instituisaun Foun
                </button>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light text-secondary text-uppercase" style="font-size: 0.72rem;">
                        <tr>
                            <th class="ps-3">Tipu</th>
                            <th>Naran Instituisaun</th>
                            <th>Sigla / Kódigu</th>
                            <th>Email Ofisiál</th>
                            <th>Enderesu / Fatin</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($institutions as $inst)
                            <tr>
                                <td class="ps-3"><span class="badge {{ $inst->type === 'ministry' ? 'bg-primary' : 'bg-info text-dark' }} text-capitalize">{{ $inst->type }}</span></td>
                                <td class="fw-bold text-dark">{{ $inst->name }}</td>
                                <td class="font-monospace text-primary">{{ $inst->code ?: '-' }}</td>
                                <td>{{ $inst->email ?: '-' }}</td>
                                <td><small class="text-muted">{{ $inst->address ?: '-' }}</small></td>
                                <td><span class="badge bg-success">{{ $inst->status }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center py-4 text-muted fst-italic">La iha instituisaun.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($institutions->hasPages())
                <div class="card-footer bg-white p-3 border-top">{{ $institutions->links() }}</div>
            @endif
        </div>
    @endif

    <!-- TAB 3: AUDIT LOGS -->
    @if($activeTab === 'audit_logs')
        <div class="card border-0 shadow-sm rounded-3 bg-white mb-4">
            <div class="card-header bg-white p-3 border-bottom">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-shield-shaded text-danger me-2"></i>Audit Trail & Log Istóriku Seguransa</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light text-secondary text-uppercase" style="font-size: 0.72rem;">
                        <tr>
                            <th class="ps-3">Tempu & Data</th>
                            <th>Utilizadór</th>
                            <th>Asaun (Action)</th>
                            <th>Tipu Karta</th>
                            <th>Deskrisaun Detallu</th>
                            <th>IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($auditLogs as $log)
                            <tr>
                                <td class="ps-3 font-monospace text-muted">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                                <td class="fw-semibold text-dark">{{ $log->user->name ?? 'Sistema' }}</td>
                                <td><span class="badge bg-secondary font-monospace">{{ $log->action }}</span></td>
                                <td><span class="badge bg-light text-dark border">{{ $log->correspondence_type ?: '-' }}</span></td>
                                <td style="max-width: 400px;"><span class="text-dark">{{ $log->description }}</span></td>
                                <td class="font-monospace text-muted">{{ $log->ip_address ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center py-4 text-muted fst-italic">La iha dadus audit log.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($auditLogs->hasPages())
                <div class="card-footer bg-white p-3 border-top">{{ $auditLogs->links() }}</div>
            @endif
        </div>
    @endif

</div>

<!-- Modal Atribui Permisaun -->
<div class="modal fade" id="modalAddPermission" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('karta_digital.konfigurasaun.permissions.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h6 class="modal-title fw-bold"><i class="bi bi-person-plus-fill me-2"></i>Atribui Permisaun Karta Digital</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-3 p-md-4">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-bold">Hili Utilizadór <span class="text-danger">*</span></label>
                            <select name="user_id" class="form-select form-select-sm" required>
                                <option value="">-- Hili Utilizadór --</option>
                                @foreach($users as $u)
                                    <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-bold">Papél Karta (Role) <span class="text-danger">*</span></label>
                            <select name="role_type" id="role_type" class="form-select form-select-sm" required>
                                <option value="">-- Hili Papél / Role --</option>
                                <option value="superadmin">Super Administrador (Aksesu Totál)</option>
                                <option value="admin_dg">Diretór Jerál (DG)</option>
                                <option value="admin_dn">Diretór Nasionál (DN)</option>
                                <option value="admin_dep">Xefe Departamentu</option>
                                <option value="admin_sec">Xefe Seksaun</option>
                                <option value="staff" selected>Operadór / Tékniku (Staff)</option>
                            </select>
                        </div>

                        <div class="col-12"><hr class="my-1"></div>

                        <!-- Scope Unit -->
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-bold">Skopu Diresaun Jerál</label>
                            <select name="diresaun_geral_id" class="form-select form-select-sm">
                                <option value="">-- Diresaun Jerál Hotu --</option>
                                @foreach($diresoensGerais as $dg)
                                    <option value="{{ $dg->id }}">{{ $dg->naran }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-bold">Skopu Diresaun Nasionál</label>
                            <select name="diresaun_nacional_id" class="form-select form-select-sm">
                                <option value="">-- Diresaun Nasionál Hotu --</option>
                                @foreach($diresoensNacionais as $dn)
                                    <option value="{{ $dn->id }}">{{ $dn->naran }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12"><hr class="my-1"></div>

                        <!-- Granular Checkboxes -->
                        <div class="col-12">
                            <label class="form-label small fw-bold d-block mb-2">Permisaun Granulár:</label>
                            <div class="row g-2">
                                <div class="col-6 col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="can_view_incoming" value="1" id="perm_vi" checked>
                                        <label class="form-check-label small" for="perm_vi">Haree Karta Tama</label>
                                    </div>
                                </div>
                                <div class="col-6 col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="can_register_incoming" value="1" id="perm_ri" checked>
                                        <label class="form-check-label small" for="perm_ri">Rejistu Karta Tama</label>
                                    </div>
                                </div>
                                <div class="col-6 col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="can_distribute" value="1" id="perm_dis" checked>
                                        <label class="form-check-label small" for="perm_dis">Distribui Karta</label>
                                    </div>
                                </div>
                                <div class="col-6 col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="can_disposition" value="1" id="perm_dsp">
                                        <label class="form-check-label small" for="perm_dsp">Kria Despaxu</label>
                                    </div>
                                </div>
                                <div class="col-6 col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="can_create_outgoing" value="1" id="perm_co" checked>
                                        <label class="form-check-label small" for="perm_co">Kria Karta Sai</label>
                                    </div>
                                </div>
                                <div class="col-6 col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="can_approve" value="1" id="perm_app">
                                        <label class="form-check-label small" for="perm_app">Aprova Karta Sai</label>
                                    </div>
                                </div>
                                <div class="col-6 col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="can_send_external" value="1" id="perm_se">
                                        <label class="form-check-label small" for="perm_se">Haruka Karta ba Liur</label>
                                    </div>
                                </div>
                                <div class="col-6 col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="can_archive" value="1" id="perm_arc" checked>
                                        <label class="form-check-label small" for="perm_arc">Arkiva Karta</label>
                                    </div>
                                </div>
                                <div class="col-6 col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="can_view_confidential" value="1" id="perm_vc">
                                        <label class="form-check-label small text-danger fw-bold" for="perm_vc">Haree Konfidensiál</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light p-2 px-3">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-sm btn-primary">Rai Permisaun</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Aumenta Instituisaun -->
<div class="modal fade" id="modalAddInstitution" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('karta_digital.konfigurasaun.institutions.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h6 class="modal-title fw-bold"><i class="bi bi-building me-2"></i>Aumenta Instituisaun Externa Foun</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-3">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Tipu Entidade</label>
                        <select name="type" class="form-select form-select-sm" required>
                            <option value="ministry">Ministériu / Governu</option>
                            <option value="embassy">Embaixada / Misaun Diplomátika</option>
                            <option value="ngo">ONG / Ajénsia Internasionál</option>
                            <option value="private">Setór Privadu / Kompañia</option>
                            <option value="other">Seluk</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Naran Instituisaun <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control form-control-sm" placeholder="Ezemplu: Ministériu Justisa" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kódigu / Sigla</label>
                        <input type="text" name="code" class="form-control form-control-sm" placeholder="Ezemplu: MJ">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Email Ofisiál</label>
                        <input type="email" name="email" class="form-control form-control-sm" placeholder="info@mj.gov.tl">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Enderesu / Lokalizasaun</label>
                        <input type="text" name="address" class="form-control form-control-sm" placeholder="Díli, Timor-Leste">
                    </div>
                </div>
                <div class="modal-footer bg-light p-2 px-3">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-sm btn-primary">Rai Instituisaun</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
