@extends('layouts.app')

@section('title', 'Konfigurasaun Departamentu')
@section('page_title', 'Konfigurasaun Departamentu')

@section('content')
<div class="container-fluid px-0">
    <!-- Top Configuration Navigation Bar -->
    <div class="card border-0 shadow-sm rounded-3 mb-4 bg-white">
        <div class="card-body p-2 p-md-3">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                <ul class="nav nav-pills flex-wrap gap-1">
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-semibold" href="{{ route('config.diresaun_geral.index') }}">
                            <i class="bi bi-buildings-fill me-1"></i>1. Diresaun Jerál / Gabinete
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-semibold" href="{{ route('config.diresaun.index') }}">
                            <i class="bi bi-diagram-3-fill me-1"></i>2. Diresaun Nasionál
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active fw-semibold" href="{{ route('config.departamentu.index') }}">
                            <i class="bi bi-diagram-2-fill me-1"></i>3. Departamentu
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-semibold" href="{{ route('config.municipio.index') }}">
                            <i class="bi bi-geo-alt-fill me-1"></i>4. Munisípiu
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-semibold" href="{{ route('config.posto.index') }}">
                            <i class="bi bi-pin-map-fill me-1"></i>5. Postu Administrativu
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-semibold" href="{{ route('config.suco.index') }}">
                            <i class="bi bi-signpost-split-fill me-1"></i>6. Suku
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-semibold" href="{{ route('config.aldeia.index') }}">
                            <i class="bi bi-houses-fill me-1"></i>7. Aldeia
                        </a>
                    </li>
                </ul>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddDepartamentu">
                    <i class="bi bi-plus-circle me-1"></i>Aumenta Departamentu Foun
                </button>
            </div>
        </div>
    </div>

    <!-- Alerts -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(isset($errors) && $errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>Favor verifika erru iha formuláriu.
            <ul class="mb-0 mt-1 small">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Main Content Card -->
    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-header bg-white py-3 border-bottom">
            <div class="row g-2 align-items-center justify-content-between">
                <div class="col-12 col-md-4">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-diagram-2-fill text-primary me-2"></i>Lista Departamentu (Cascade ho Diresaun)
                    </h6>
                    <small class="text-muted">Totál: {{ $departamentos->total() }} Departamentu rejistadu</small>
                </div>

                <!-- Filters -->
                <div class="col-12 col-md-8">
                    <form action="{{ route('config.departamentu.index') }}" method="GET" class="row g-2 justify-content-md-end">
                        <div class="col-12 col-sm-6 col-md-5">
                            <select name="diresaun_id" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="">-- Filtra tuir Diresaun Nasionál --</option>
                                @foreach($allDiresoens as $ad)
                                    <option value="{{ $ad->id }}" {{ $diresaunId == $ad->id ? 'selected' : '' }}>
                                        @if($ad->diresaunGeral)[{{ $ad->diresaunGeral->codigo ?? 'DG' }}] @endif{{ $ad->naran }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 col-md-5">
                            <div class="input-group input-group-sm">
                                <input type="text" name="search" class="form-control" placeholder="Buka departamentu..." value="{{ $search }}">
                                @if($search || $diresaunId)
                                    <a href="{{ route('config.departamentu.index') }}" class="btn btn-outline-secondary" title="Hamoos filtra">
                                        <i class="bi bi-x"></i>
                                    </a>
                                @endif
                                <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-uppercase small text-muted">
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Diresaun Nasionál (Parent)</th>
                        <th>Naran Departamentu</th>
                        <th>Kódigu</th>
                        <th>Deskrisaun</th>
                        <th style="width: 100px;">Status</th>
                        <th class="text-end" style="width: 130px;">Asaun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($departamentos as $index => $dep)
                    <tr>
                        <td class="text-muted small">{{ $departamentos->firstItem() + $index }}</td>
                        <td>
                            @if($dep->diresaunNacional)
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary">
                                    <i class="bi bi-diagram-3 me-1"></i>{{ $dep->diresaunNacional->naran }}
                                </span>
                                @if($dep->diresaunNacional->diresaunGeral)
                                    <br><small class="text-muted"><i class="bi bi-buildings me-1"></i>{{ $dep->diresaunNacional->diresaunGeral->codigo ?? Str::limit($dep->diresaunNacional->diresaunGeral->naran, 25) }}</small>
                                @endif
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $dep->naran }}</div>
                        </td>
                        <td>
                            @if($dep->codigo)
                                <span class="badge bg-secondary font-monospace">{{ $dep->codigo }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <small class="text-muted">{{ Str::limit($dep->descricao, 40) ?? '-' }}</small>
                        </td>
                        <td>
                            @if($dep->status === 'Ativu')
                                <span class="badge bg-success bg-opacity-10 text-success border border-success">Ativu</span>
                            @else
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger">Inativu</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <button type="button" class="btn btn-sm btn-light border me-1 text-primary" 
                                    onclick="editDepartamentu({{ $dep->id }}, {{ json_encode($dep) }})" title="Edita">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <form action="{{ route('config.departamentu.destroy', $dep->id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Ita boot hakarak hamoos Departamentu ne\'e?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-light border text-danger" title="Hamoos">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            <i class="bi bi-inbox fs-3 d-block mb-1"></i>
                            La iha dadus Departamentu.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($departamentos->hasPages())
        <div class="card-footer bg-white py-3 border-top">
            {{ $departamentos->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</div>

<!-- Modal Add Departamentu -->
<div class="modal fade" id="modalAddDepartamentu" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h6 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Aumenta Departamentu Foun</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('config.departamentu.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Diresaun Jerál (Opcional ba Filtra)</label>
                        <select id="modal_add_dep_geral" class="form-select" onchange="loadDiresoensForAdd(this.value)">
                            <option value="">-- Hili Diresaun Jerál uluk --</option>
                            @foreach($allDiresoensGerais as $adg)
                                <option value="{{ $adg->id }}">{{ $adg->naran }} ({{ $adg->codigo ?? 'DG' }})</option>
                            @endforeach
                        </select>
                        <small class="text-muted" style="font-size: 0.72rem;">Hili Diresaun Jerál atu halo filtra ba Diresaun Nasionál</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Diresaun Nasionál (Relasaun Cascade) *</label>
                        <select name="diresaun_nacional_id" id="modal_add_dep_dn_id" class="form-select" required>
                            <option value="">-- Hili Diresaun Nasionál --</option>
                            @foreach($allDiresoens as $ad)
                                <option value="{{ $ad->id }}" data-geral="{{ $ad->diresaun_geral_id }}" {{ $diresaunId == $ad->id ? 'selected' : '' }}>
                                    @if($ad->diresaunGeral)[{{ $ad->diresaunGeral->codigo ?? 'DG' }}] @endif{{ $ad->naran }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Naran Departamentu *</label>
                        <input type="text" name="naran" class="form-control" placeholder="Ex: Departamento de Recursos Humanos" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kódigu</label>
                        <input type="text" name="codigo" class="form-control" placeholder="Ex: DRH, DFO, etc.">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Status *</label>
                        <select name="status" class="form-select" required>
                            <option value="Ativu" selected>Ativu</option>
                            <option value="Inativu">Inativu</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Deskrisaun / Observasaun</label>
                        <textarea name="descricao" class="form-control" rows="3" placeholder="Informasaun kona-ba departamentu..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Rai Dadus</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Departamentu -->
<div class="modal fade" id="modalEditDepartamentu" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-warning text-dark">
                <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edita Departamentu</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditDepartamentu" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Diresaun Jerál</label>
                        <select id="modal_edit_dep_geral" class="form-select" onchange="loadDiresoensForEdit(this.value)">
                            <option value="">-- Hotu-hotu / Opcional --</option>
                            @foreach($allDiresoensGerais as $adg)
                                <option value="{{ $adg->id }}">{{ $adg->naran }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Diresaun Nasionál (Relasaun Cascade) *</label>
                        <select name="diresaun_nacional_id" id="edit_dep_dn_id" class="form-select" required>
                            <option value="">-- Hili Diresaun Nasionál --</option>
                            @foreach($allDiresoens as $ad)
                                <option value="{{ $ad->id }}" data-geral="{{ $ad->diresaun_geral_id }}">{{ $ad->naran }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Naran Departamentu *</label>
                        <input type="text" name="naran" id="edit_dep_naran" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kódigu</label>
                        <input type="text" name="codigo" id="edit_dep_codigo" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Status *</label>
                        <select name="status" id="edit_dep_status" class="form-select" required>
                            <option value="Ativu">Ativu</option>
                            <option value="Inativu">Inativu</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Deskrisaun / Observasaun</label>
                        <textarea name="descricao" id="edit_dep_descricao" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-warning"><i class="bi bi-save me-1"></i>Atualiza Dadus</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
const apiDiresoensUrl = "{{ url('api/config/diresoens-by-geral') }}";
const baseDepartamentuUrl = "{{ url('configurasaun/departamentu') }}";
const allDnsData = @json($allDiresoens);

function loadDiresoensForAdd(geralId) {
    const dnSelect = document.getElementById('modal_add_dep_dn_id');
    dnSelect.innerHTML = '<option value="">-- Karrega Diresaun Nasionál... --</option>';
    if (!geralId) {
        dnSelect.innerHTML = '<option value="">-- Hili Diresaun Nasionál --</option>';
        allDnsData.forEach(d => {
            const opt = document.createElement('option');
            opt.value = d.id;
            opt.textContent = (d.diresaun_geral ? '[' + (d.diresaun_geral.codigo || 'DG') + '] ' : '') + d.naran;
            dnSelect.appendChild(opt);
        });
        return;
    }

    fetch(`${apiDiresoensUrl}/${geralId}`)
        .then(res => res.json())
        .then(data => {
            dnSelect.innerHTML = '<option value="">-- Hili Diresaun Nasionál --</option>';
            data.forEach(d => {
                const opt = document.createElement('option');
                opt.value = d.id;
                opt.textContent = d.naran;
                dnSelect.appendChild(opt);
            });
        })
        .catch(err => {
            console.error('Error fetching diresoens:', err);
            dnSelect.innerHTML = '<option value="">-- Erru karrega diresaun --</option>';
        });
}

function loadDiresoensForEdit(geralId, selectedDnId = null) {
    const dnSelect = document.getElementById('edit_dep_dn_id');
    dnSelect.innerHTML = '<option value="">-- Karrega Diresaun Nasionál... --</option>';
    if (!geralId) {
        dnSelect.innerHTML = '<option value="">-- Hili Diresaun Nasionál --</option>';
        allDnsData.forEach(d => {
            const opt = document.createElement('option');
            opt.value = d.id;
            opt.textContent = d.naran;
            if (selectedDnId && selectedDnId == d.id) opt.selected = true;
            dnSelect.appendChild(opt);
        });
        return;
    }

    fetch(`${apiDiresoensUrl}/${geralId}`)
        .then(res => res.json())
        .then(data => {
            dnSelect.innerHTML = '<option value="">-- Hili Diresaun Nasionál --</option>';
            data.forEach(d => {
                const opt = document.createElement('option');
                opt.value = d.id;
                opt.textContent = d.naran;
                if (selectedDnId && selectedDnId == d.id) {
                    opt.selected = true;
                }
                dnSelect.appendChild(opt);
            });
        })
        .catch(err => {
            console.error('Error fetching diresoens for edit:', err);
            dnSelect.innerHTML = '<option value="">-- Erru karrega diresaun --</option>';
        });
}

function editDepartamentu(id, data) {
    const form = document.getElementById('formEditDepartamentu');
    form.action = `${baseDepartamentuUrl}/${id}`;
    document.getElementById('edit_dep_naran').value = data.naran || '';
    document.getElementById('edit_dep_codigo').value = data.codigo || '';
    document.getElementById('edit_dep_status').value = data.status || 'Ativu';
    document.getElementById('edit_dep_descricao').value = data.descricao || '';

    if (data.diresaun_nacional && data.diresaun_nacional.diresaun_geral_id) {
        document.getElementById('modal_edit_dep_geral').value = data.diresaun_nacional.diresaun_geral_id;
        loadDiresoensForEdit(data.diresaun_nacional.diresaun_geral_id, data.diresaun_nacional_id);
    } else {
        document.getElementById('modal_edit_dep_geral').value = '';
        loadDiresoensForEdit('', data.diresaun_nacional_id);
    }

    new bootstrap.Modal(document.getElementById('modalEditDepartamentu')).show();
}
</script>
@endsection
