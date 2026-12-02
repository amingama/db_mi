@extends('layouts.app')

@section('title', 'Jestaun Utilizador')
@section('page_title', 'Jestaun Utilizador & Papél (Roles)')

@push('styles')
<style>
    .user-form-modal .modal-dialog {
        max-width: min(820px, calc(100vw - 1.5rem));
        margin: 0.75rem auto;
    }
    .user-form-modal .modal-dialog-scrollable .modal-content {
        max-height: calc(100vh - 1.5rem);
    }
    @media (max-height: 720px) {
        .user-form-modal .modal-body {
            padding-top: 0.65rem !important;
            padding-bottom: 0.65rem !important;
        }
    }
</style>
@endpush

@section('content')
<!-- Roles Information Card -->
<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white border-start border-danger border-4">
            <div class="d-flex align-items-center mb-2">
                <span class="badge bg-danger p-2 me-2"><i class="bi bi-shield-fill-check fs-6"></i></span>
                <h6 class="fw-bold mb-0 text-dark">1. Super Admin</h6>
            </div>
            <p class="small text-muted mb-0">Direitu tomak ba sistema: Jere utilizador, kria/edita/apaga dadus funsionáriu, konfigurasaun baze de dadus no backup.</p>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white border-start border-primary border-4">
            <div class="d-flex align-items-center mb-2">
                <span class="badge bg-primary p-2 me-2"><i class="bi bi-person-badge-fill fs-6"></i></span>
                <h6 class="fw-bold mb-0 text-dark">2. Admin (DNRH)</h6>
            </div>
            <p class="small text-muted mb-0">Acessu operasionál: Rejistu no atualiza dadus funsionáriu, kolokasaun, kontratu, promosaun, arkivu no esporta relatóriu.</p>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white border-start border-success border-4">
            <div class="d-flex align-items-center mb-2">
                <span class="badge bg-success p-2 me-2"><i class="bi bi-person-check-fill fs-6"></i></span>
                <h6 class="fw-bold mb-0 text-dark">3. User (Konsulta)</h6>
            </div>
            <p class="small text-muted mb-0">Konsulta de'it (Read-only): Buka no haree dadus funsionáriu, estatístika dashboard, no esporta relatóriu ba PDF/Excel.</p>
        </div>
    </div>
</div>

<!-- Header & Add Button -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h6 class="fw-bold text-dark mb-0"><i class="bi bi-people-fill text-primary me-2"></i>Lista Konta Utilizador Sistema nian</h6>
        <small class="text-muted">Totál utilizador rejistadu: <strong>{{ $users->count() }}</strong></small>
    </div>
    <button type="button" class="btn btn-primary btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#newUserModal">
        <i class="bi bi-person-plus-fill me-1"></i>Kria Utilizador Foun
    </button>
</div>

<!-- Table Card -->
<div class="card border-0 shadow-sm rounded-3 bg-white overflow-hidden mb-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr class="small text-uppercase">
                    <th>Naran Utilizador</th>
                    <th>Email Ofisiál</th>
                    <th>Naran Kompletu</th>
                    <th>Papél / Role</th>
                    <th>Ligasaun Funsionáriu</th>
                    <th>Status</th>
                    <th>Login Ikus</th>
                    <th class="text-end">Asaun</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                <tr>
                    <td class="font-monospace fw-bold text-primary">{{ $u->username }}</td>
                    <td>{{ $u->email }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <img src="{{ $u->avatar_url }}" alt="{{ $u->name }}" class="rounded-circle border" style="width: 32px; height: 32px; object-fit: cover;" onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($u->name) }}&background=0d6efd&color=fff&size=64';">
                            <span class="fw-semibold text-dark">{{ $u->name }}</span>
                        </div>
                    </td>
                    <td>
                        @if($u->role === 'superadmin')
                            <span class="badge bg-danger"><i class="bi bi-shield-fill-check me-1"></i>Super Admin</span>
                        @elseif($u->role === 'admin')
                            <span class="badge bg-primary"><i class="bi bi-person-badge-fill me-1"></i>Admin</span>
                            @if($u->diresaun_geral || $u->diresaun_nacional)
                                <div class="text-muted mt-1" style="font-size: 0.72rem; line-height: 1.25;">
                                    @if($u->diresaun_geral)
                                        <div><i class="bi bi-buildings me-1"></i>{{ $u->diresaun_geral }}</div>
                                    @endif
                                    @if($u->diresaun_nacional)
                                        <div><i class="bi bi-diagram-3 me-1"></i>{{ $u->diresaun_nacional }}</div>
                                    @endif
                                </div>
                            @endif
                        @else
                            <span class="badge bg-success"><i class="bi bi-person-check-fill me-1"></i>User</span>
                        @endif
                    </td>
                    <td>
                        @if($u->employee_id)
                            <span class="badge bg-light text-dark border font-monospace">{{ $u->employee_id }}</span>
                        @else
                            <span class="text-muted small">-</span>
                        @endif
                    </td>
                    <td>
                        @if($u->status === 'Ativu')
                            <span class="badge bg-success bg-opacity-10 text-success border border-success">Ativu</span>
                        @else
                            <span class="badge bg-secondary">Inativu</span>
                        @endif
                    </td>
                    <td><small class="text-muted">{{ $u->last_login_at ? $u->last_login_at->format('d/m/Y H:i') : 'Seidauk login' }}</small></td>
                    <td class="text-end">
                        <div class="btn-group btn-group-sm">
                            <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editUserModal{{ $u->id }}" title="Edita Konta">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            @if($u->id !== auth()->id())
                            <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteUserModal{{ $u->id }}" title="Apaga">
                                <i class="bi bi-trash"></i>
                            </button>
                            @endif
                        </div>

                        <!-- Edit Modal -->
                        <div class="modal fade user-form-modal" id="editUserModal{{ $u->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                                <form action="{{ route('users.update', $u->id) }}" method="POST" enctype="multipart/form-data" class="modal-content border-0 shadow text-start">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header bg-primary text-white py-2 px-3">
                                        <h6 class="modal-title fw-bold mb-0"><i class="bi bi-pencil-square me-2"></i>Edita Konta: {{ $u->name }}</h6>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body py-3 px-3">
                                        <div class="row g-2 g-md-3">
                                            <div class="col-12">
                                                <div class="d-flex flex-wrap align-items-center gap-3 p-2 rounded-3 border bg-light">
                                                    <img src="{{ $u->avatar_url }}" alt="{{ $u->name }}" class="rounded-circle border flex-shrink-0" style="width: 46px; height: 46px; object-fit: cover;">
                                                    <div class="flex-grow-1" style="min-width: 200px;">
                                                        <label class="form-label small fw-bold mb-1">Foto Perfil / Avatar</label>
                                                        <input type="file" name="avatar" class="form-control form-control-sm" accept="image/*">
                                                        <small class="text-muted d-block mt-1" style="font-size: 0.71rem;">Upload foto foun se hakarak troka.</small>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <label class="form-label small fw-bold mb-1">Naran Kompletu *</label>
                                                <input type="text" name="name" class="form-control form-control-sm" value="{{ $u->name }}" required>
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <label class="form-label small fw-bold mb-1">Naran Utilizador (Username) *</label>
                                                <input type="text" name="username" class="form-control form-control-sm" value="{{ $u->username }}" required>
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <label class="form-label small fw-bold mb-1">Email *</label>
                                                <input type="email" name="email" class="form-control form-control-sm" value="{{ $u->email }}" required>
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <label class="form-label small fw-bold mb-1">Password Foun (Husik mamuk se la troka)</label>
                                                <input type="password" name="password" class="form-control form-control-sm" placeholder="••••••••">
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <label class="form-label small fw-bold mb-1">Papél / Nível Acessu *</label>
                                                <select name="role" class="form-select form-select-sm" data-role-select required>
                                                    <option value="superadmin" {{ $u->role === 'superadmin' ? 'selected' : '' }}>Super Admin (Acessu Totál)</option>
                                                    <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>Admin (Administrador DNRH)</option>
                                                    <option value="user" {{ $u->role === 'user' ? 'selected' : '' }}>User (Utilizador Konsulta)</option>
                                                </select>
                                            </div>
                                            <div class="col-12 col-md-5">
                                                <label class="form-label small fw-bold mb-1">Ligasaun Númeru ID Funsionáriu</label>
                                                <select name="employee_id" class="form-select form-select-sm">
                                                    <option value="">-- La iha ligasaun --</option>
                                                    @foreach($funcionarios as $fn)
                                                        <option value="{{ $fn->numero_id }}" {{ $u->employee_id === $fn->numero_id ? 'selected' : '' }}>
                                                            {{ $fn->numero_id }} - {{ $fn->naran_kompletu }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-12 col-md-3">
                                                <label class="form-label small fw-bold mb-1">Status Konta *</label>
                                                <select name="status" class="form-select form-select-sm" required>
                                                    <option value="Ativu" {{ $u->status === 'Ativu' ? 'selected' : '' }}>Ativu</option>
                                                    <option value="Inativu" {{ $u->status === 'Inativu' ? 'selected' : '' }}>Inativu (La bele login)</option>
                                                </select>
                                            </div>
                                            @include('users.partials.admin_diresaun_fields', [
                                                'selectedRole' => $u->role,
                                                'selectedDg' => $u->diresaun_geral,
                                                'selectedDn' => $u->diresaun_nacional,
                                                'diresoensGerais' => $diresoensGerais,
                                            ])
                                        </div>
                                    </div>
                                    <div class="modal-footer bg-light py-2 px-3">
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                                        <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-save me-1"></i>Atualiza Konta</button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Delete Modal -->
                        @if($u->id !== auth()->id())
                        <div class="modal fade" id="deleteUserModal{{ $u->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow text-start">
                                    <div class="modal-header bg-danger text-white">
                                        <h6 class="modal-title fw-bold"><i class="bi bi-exclamation-triangle-fill me-2"></i>Konfirmasaun Apaga Konta</h6>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body py-4">
                                        <p>Ita-boot iha serteza atu apaga konta utilizador <strong>{{ $u->name }}</strong> (<code>{{ $u->username }}</code>)?</p>
                                    </div>
                                    <div class="modal-footer bg-light">
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                                        <form action="{{ route('users.destroy', $u->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Sin, Apaga Konta</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Superadmin Menu Authorization Control Panel (Karta Digital, GPS Tracking, Agenda Ministru) -->
<div id="menu-autorizasaun" class="card border-0 shadow-sm rounded-3 bg-white mb-4">
    <div class="card-header bg-white py-3 px-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h6 class="fw-bold text-dark mb-0">
                <i class="bi bi-shield-lock-fill text-danger me-2"></i>Kontrolu Autorizasaun Asesu ba Menu (Superadmin)
            </h6>
            <small class="text-muted">Hili asaun husi dropdown (Approve, Reject, ka Dezativa/Ativa) ba Menu Karta Digital, GPS Tracking, no Agenda Ministru.</small>
        </div>
        <div class="d-flex flex-wrap gap-2 small">
            <span class="badge bg-warning text-dark">Pending</span>
            <span class="badge bg-success">Aprovadu & Ativu</span>
            <span class="badge bg-secondary">Desativadu</span>
            <span class="badge bg-danger">Rejeitadu</span>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-dark">
                <tr class="text-uppercase" style="font-size: 0.74rem;">
                    <th class="ps-3">Utilizadór</th>
                    <th>Papél / Role</th>
                    @foreach($managedMenus as $mKey => $mMeta)
                        <th class="text-center"><i class="bi {{ $mMeta['icon'] }} me-1 text-warning"></i>{{ $mMeta['label'] }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse($users->where('role', '!=', 'superadmin') as $u)
                    <tr>
                        <td class="ps-3">
                            <div class="fw-bold text-dark">{{ $u->name }}</div>
                            <small class="text-muted font-monospace">{{ $u->username }} &bull; {{ $u->email }}</small>
                        </td>
                        <td>
                            @if($u->role === 'admin')
                                <span class="badge bg-primary">Admin</span>
                            @else
                                <span class="badge bg-success">User</span>
                            @endif
                        </td>
                        @foreach($managedMenus as $mKey => $mMeta)
                            @php
                                $authRec = $menuAuthorizations->get($u->id)?->get($mKey);
                                $status = $authRec ? $authRec->status : 'pending';
                                $isActive = $authRec ? (bool) $authRec->is_active : false;

                                if ($status === 'approved' && $isActive) {
                                    $btnClass = 'btn-success';
                                    $btnIcon = 'bi-check-circle-fill';
                                    $btnText = 'Aprovadu & Ativu';
                                } elseif ($status === 'approved' && !$isActive) {
                                    $btnClass = 'btn-secondary';
                                    $btnIcon = 'bi-pause-circle-fill';
                                    $btnText = 'Desativadu';
                                } elseif ($status === 'rejected') {
                                    $btnClass = 'btn-danger';
                                    $btnIcon = 'bi-x-circle-fill';
                                    $btnText = 'Rejeitadu';
                                } else {
                                    $btnClass = 'btn-warning text-dark';
                                    $btnIcon = 'bi-hourglass-split';
                                    $btnText = 'Pending';
                                }
                            @endphp
                            <td class="text-center" style="min-width: 195px;">
                                <div class="dropdown d-inline-block">
                                    <button class="btn btn-sm {{ $btnClass }} dropdown-toggle rounded-pill px-3 fw-semibold shadow-sm" type="button" data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" style="font-size: 0.76rem;">
                                        <i class="bi {{ $btnIcon }} me-1"></i>{{ $btnText }}
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-1" style="min-width: 175px; z-index: 1060;">
                                        <li class="px-2 py-1 text-muted fw-bold text-uppercase" style="font-size: 0.65rem;">{{ $mMeta['label'] }}</li>
                                        <li><hr class="dropdown-divider my-1"></li>
                                        <li>
                                            <form action="{{ route('menu_auth.approve') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="user_id" value="{{ $u->id }}">
                                                <input type="hidden" name="menu_key" value="{{ $mKey }}">
                                                <button type="submit" class="dropdown-item rounded small py-1 d-flex align-items-center {{ ($status === 'approved' && $isActive) ? 'disabled text-muted' : 'text-success fw-semibold' }}">
                                                    <i class="bi bi-check-circle-fill me-2"></i>Approve
                                                </button>
                                            </form>
                                        </li>
                                        <li>
                                            <form action="{{ route('menu_auth.reject') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="user_id" value="{{ $u->id }}">
                                                <input type="hidden" name="menu_key" value="{{ $mKey }}">
                                                <button type="submit" class="dropdown-item rounded small py-1 d-flex align-items-center {{ $status === 'rejected' ? 'disabled text-muted' : 'text-danger fw-semibold' }}">
                                                    <i class="bi bi-x-circle-fill me-2"></i>Reject
                                                </button>
                                            </form>
                                        </li>
                                        <li>
                                            <form action="{{ route('menu_auth.toggle') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="user_id" value="{{ $u->id }}">
                                                <input type="hidden" name="menu_key" value="{{ $mKey }}">
                                                <button type="submit" class="dropdown-item rounded small py-1 d-flex align-items-center {{ $isActive ? 'text-warning fw-semibold' : 'text-primary fw-semibold' }}">
                                                    <i class="bi {{ $isActive ? 'bi-toggle-on' : 'bi-toggle-off' }} me-2"></i>{{ $isActive ? 'Dezativa' : 'Ativa' }}
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-3 text-muted">Seidauk iha utilizadór Admin ka User.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Create New User -->
<div class="modal fade user-form-modal" id="newUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data" class="modal-content border-0 shadow text-start">
            @csrf
            <div class="modal-header bg-primary text-white py-2 px-3">
                <h6 class="modal-title fw-bold mb-0"><i class="bi bi-person-plus-fill me-2"></i>Kria Utilizador Foun</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body py-3 px-3">
                <div class="row g-2 g-md-3">
                    <div class="col-12">
                        <label class="form-label small fw-bold mb-1">Foto Perfil / Avatar (Opsiunál)</label>
                        <input type="file" name="avatar" class="form-control form-control-sm" accept="image/*">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-bold mb-1">Naran Kompletu *</label>
                        <input type="text" name="name" class="form-control form-control-sm" placeholder="Ex: Benjamin Gama" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-bold mb-1">Naran Utilizador (Username) *</label>
                        <input type="text" name="username" class="form-control form-control-sm" placeholder="Ex: benjamini" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-bold mb-1">Email *</label>
                        <input type="email" name="email" class="form-control form-control-sm" placeholder="Ex: benjamin@mi.gov.tl" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-bold mb-1">Password Inicial *</label>
                        <input type="password" name="password" class="form-control form-control-sm" placeholder="Pelomenus karáter 12" required>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-bold mb-1">Papél / Nível Acessu *</label>
                        <select name="role" class="form-select form-select-sm" data-role-select required>
                            <option value="user" selected>User (Utilizador Konsulta - Read-Only)</option>
                            <option value="admin">Admin (Administrador DNRH - Kria & Edita)</option>
                            <option value="superadmin">Super Admin (Acessu Totál & Konfigurasaun)</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-5">
                        <label class="form-label small fw-bold mb-1">Ligasaun Númeru ID Funsionáriu</label>
                        <select name="employee_id" class="form-select form-select-sm">
                            <option value="">-- La iha ligasaun --</option>
                            @foreach($funcionarios as $fn)
                                <option value="{{ $fn->numero_id }}">
                                    {{ $fn->numero_id }} - {{ $fn->naran_kompletu }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label small fw-bold mb-1">Status Konta *</label>
                        <select name="status" class="form-select form-select-sm" required>
                            <option value="Ativu" selected>Ativu</option>
                            <option value="Inativu">Inativu</option>
                        </select>
                    </div>
                    @include('users.partials.admin_diresaun_fields', [
                        'selectedRole' => 'user',
                        'selectedDg' => '',
                        'selectedDn' => '',
                        'diresoensGerais' => $diresoensGerais,
                    ])
                </div>
            </div>
            <div class="modal-footer bg-light py-2 px-3">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-save me-1"></i>Kria Konta</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ALL_DG = 'Todas Diresaun Jerál';
    const ALL_DN = 'Todas Diresaun Nasionál';
    const orgTree = @json($orgTree ?? []);
    const dnToDg = @json($dnToDg ?? []);

    function populateDnOptions(dgSelect, dnSelect, targetDn) {
        const selectedDg = dgSelect.value;
        dnSelect.innerHTML = '';

        const allOpt = document.createElement('option');
        allOpt.value = ALL_DN;
        allOpt.textContent = '-- Hotu-hotu (Todas Diresaun Nasionál) --';
        dnSelect.appendChild(allOpt);

        let matched = false;

        if (selectedDg && selectedDg !== ALL_DG && Object.prototype.hasOwnProperty.call(orgTree, selectedDg)) {
            const dns = orgTree[selectedDg] || [];
            if (dns.length === 0) {
                const emptyOpt = document.createElement('option');
                emptyOpt.value = '';
                emptyOpt.disabled = true;
                emptyOpt.textContent = '-- La iha Diresaun Nasionál iha Diresaun Jerál ne\'e --';
                dnSelect.appendChild(emptyOpt);
            } else {
                dns.forEach(function (dn) {
                    const opt = document.createElement('option');
                    opt.value = dn;
                    opt.textContent = dn;
                    if (targetDn && dn === targetDn) {
                        opt.selected = true;
                        matched = true;
                    }
                    dnSelect.appendChild(opt);
                });
            }
        } else {
            Object.keys(orgTree).forEach(function (dgName) {
                const dns = orgTree[dgName] || [];
                if (dns.length > 0) {
                    const group = document.createElement('optgroup');
                    group.label = dgName;
                    dns.forEach(function (dn) {
                        const opt = document.createElement('option');
                        opt.value = dn;
                        opt.textContent = dn;
                        if (targetDn && dn === targetDn) {
                            opt.selected = true;
                            matched = true;
                        }
                        group.appendChild(opt);
                    });
                    dnSelect.appendChild(group);
                }
            });
        }

        if (!matched) {
            allOpt.selected = true;
        }
    }

    function initAdminDiresaunScope(formEl) {
        const roleSelect = formEl.querySelector('[data-role-select]');
        const group = formEl.querySelector('[data-admin-diresaun-group]');
        const dgSelect = formEl.querySelector('[data-dg-select]');
        const dnSelect = formEl.querySelector('[data-dn-select]');

        if (!roleSelect || !group || !dgSelect || !dnSelect) {
            return;
        }

        function syncVisibilityAndCascade(useInitial) {
            const isAdmin = roleSelect.value === 'admin';
            group.classList.toggle('d-none', !isAdmin);
            dgSelect.disabled = !isAdmin;
            dnSelect.disabled = !isAdmin;

            if (isAdmin) {
                const desiredDn = useInitial
                    ? (dnSelect.dataset.initialDn || dnSelect.value || ALL_DN)
                    : (dnSelect.value || ALL_DN);
                populateDnOptions(dgSelect, dnSelect, desiredDn);
                if (useInitial) {
                    dnSelect.dataset.initialDn = '';
                }
            }
        }

        roleSelect.addEventListener('change', function () {
            syncVisibilityAndCascade(false);
        });

        dgSelect.addEventListener('change', function () {
            populateDnOptions(dgSelect, dnSelect, dnSelect.value);
        });

        dnSelect.addEventListener('change', function () {
            const chosenDn = dnSelect.value;
            if (chosenDn && chosenDn !== ALL_DN && dnToDg[chosenDn]) {
                if (!dgSelect.value || dgSelect.value === ALL_DG) {
                    dgSelect.value = dnToDg[chosenDn];
                    populateDnOptions(dgSelect, dnSelect, chosenDn);
                }
            }
        });

        syncVisibilityAndCascade(true);
    }

    document.querySelectorAll('form').forEach(initAdminDiresaunScope);
});
</script>
@endpush
