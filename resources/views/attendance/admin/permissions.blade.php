@extends('layouts.app')

@section('page_title', 'Autorizasaun Asesu Menu Absénsia')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-1"><i class="bi bi-shield-lock-fill text-danger me-2"></i>Autorizasaun Asesu Menu Absénsia (Superadmin)</h3>
            <p class="text-muted small mb-0">Superadmin bele fó autorizasaun ba User ida-idak ka grupu Departamentu atu asesu menu no halo absénsia</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-primary rounded-pill px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#createPermissionModal">
                <i class="bi bi-person-plus-fill me-1"></i>Fó Autorizasaun Foun
            </button>
        </div>
    </div>

    <div class="card border-0 rounded-4 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase">
                        <tr>
                            <th>Alvu Autorizasaun</th>
                            <th>Tipu Alvu</th>
                            <th>Asesu Menu</th>
                            <th>Halo Clock In/Out</th>
                            <th>Status</th>
                            <th>Autorizadu Husi</th>
                            <th>Data</th>
                            <th class="text-end">Asaun</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($permissions as $p)
                            <tr>
                                <td>
                                    @if($p->user)
                                        <div class="fw-bold text-dark">{{ $p->user->name }}</div>
                                        <small class="text-muted">{{ $p->user->email }} (ID: {{ $p->user->employee_id ?? '-' }})</small>
                                    @elseif($p->departamento_name)
                                        <div class="fw-bold text-primary"><i class="bi bi-diagram-2 me-1"></i>{{ $p->departamento_name }}</div>
                                        <small class="text-muted">Membru hotu iha departamentu ne'e</small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $p->user_id ? 'bg-info bg-opacity-10 text-dark' : 'bg-primary bg-opacity-10 text-primary' }}">
                                        {{ $p->user_id ? 'Utilizador Individuál' : 'Grupu Departamentu' }}
                                    </span>
                                </td>
                                <td>
                                    <i class="bi bi-check-circle-fill text-success fs-5"></i>
                                </td>
                                <td>
                                    <i class="bi bi-check-circle-fill text-success fs-5"></i>
                                </td>
                                <td>
                                    <span class="badge {{ $p->is_active ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $p->is_active ? 'Ativu (Autorizadu)' : 'Dezativu (Bloqueado)' }}
                                    </span>
                                </td>
                                <td class="small">{{ $p->authorizer?->name ?? 'Superadmin' }}</td>
                                <td class="small text-muted">{{ $p->created_at->format('d/m/Y H:i') }}</td>
                                <td class="text-end">
                                    <form action="{{ route('attendance.permissions.toggle', $p->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm {{ $p->is_active ? 'btn-outline-warning' : 'btn-outline-success' }} rounded-pill px-3 me-1" title="Muda Status">
                                            {{ $p->is_active ? 'Dezativa' : 'Ativa' }}
                                        </button>
                                    </form>
                                    <form action="{{ route('attendance.permissions.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Tebes atu hasai autorizasaun ida ne\'e?');" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-circle p-2" title="Hasai">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-shield-x fs-2 d-block mb-1"></i>
                                    Seidauk iha autorizasaun espesiál. (Superadmin & Admin iha asesu automátiku).
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Grant Permission -->
<div class="modal fade" id="createPermissionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <form action="{{ route('attendance.permissions.store') }}" method="POST">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Fó Autorizasaun Menu Absénsia</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Hili Tipu Alvu:</label>
                        <select name="target_type" id="selTargetType" class="form-select rounded-3" onchange="toggleTargetType(this.value)" required>
                            <option value="user">1. Utilizador Individuál (Per User)</option>
                            <option value="department">2. Grupu Departamentu (Per Department)</option>
                        </select>
                    </div>

                    <!-- User Select -->
                    <div class="mb-3" id="boxUserSelect">
                        <label class="form-label small fw-semibold">Hili Utilizador:</label>
                        <select name="user_id" class="form-select rounded-3">
                            <option value="">-- Hili Utilizador --</option>
                            @foreach($users as $u)
                                <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }} - {{ $u->role }})</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Department Select -->
                    <div class="mb-3 d-none" id="boxDeptSelect">
                        <label class="form-label small fw-semibold">Hili Departamentu:</label>
                        <select name="departamento_name" class="form-select rounded-3">
                            <option value="">-- Hili Departamentu --</option>
                            @foreach($departamentos as $d)
                                <option value="{{ $d }}">{{ $d }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Observasaun / Razaun:</label>
                        <textarea name="remarks" class="form-control rounded-3" rows="2" placeholder="Nota autorizasaun nian..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Salva Autorizasaun</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function toggleTargetType(val) {
        if (val === 'user') {
            document.getElementById('boxUserSelect').classList.remove('d-none');
            document.getElementById('boxDeptSelect').classList.add('d-none');
        } else {
            document.getElementById('boxUserSelect').classList.add('d-none');
            document.getElementById('boxDeptSelect').classList.remove('d-none');
        }
    }
</script>
@endsection
