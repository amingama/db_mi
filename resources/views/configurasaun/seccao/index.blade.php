@extends('layouts.app')

@section('title', 'Konfigurasaun Secção')
@section('page_title', 'Konfigurasaun Secção')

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
                        <a class="nav-link text-dark fw-semibold" href="{{ route('config.departamentu.index') }}">
                            <i class="bi bi-diagram-2-fill me-1"></i>3. Departamentu
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active fw-semibold" href="{{ route('config.seccao.index') }}">
                            <i class="bi bi-folder2-open me-1"></i>4. Secção
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-semibold" href="{{ route('config.municipio.index') }}">
                            <i class="bi bi-geo-alt-fill me-1"></i>5. Munisípiu
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-semibold" href="{{ route('config.posto.index') }}">
                            <i class="bi bi-pin-map-fill me-1"></i>6. Postu Admin.
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-semibold" href="{{ route('config.suco.index') }}">
                            <i class="bi bi-signpost-split-fill me-1"></i>7. Suku
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-semibold" href="{{ route('config.aldeia.index') }}">
                            <i class="bi bi-houses-fill me-1"></i>8. Aldeia
                        </a>
                    </li>
                </ul>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddSeccao">
                    <i class="bi bi-plus-circle me-1"></i>Aumenta Secção Foun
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
                        <i class="bi bi-folder2-open text-primary me-2"></i>Lista Secção (Cascade ho Departamentu)
                    </h6>
                    <small class="text-muted">Totál: {{ $seccaos->total() }} Secção rejistadu</small>
                </div>

                <!-- Filters -->
                <div class="col-12 col-md-8">
                    <form action="{{ route('config.seccao.index') }}" method="GET" class="row g-2 justify-content-md-end">
                        <div class="col-12 col-sm-4 col-md-3">
                            <select name="geral_id" class="form-select form-select-sm" id="filterGeralId" onchange="filterByGeral(this.value)">
                                <option value="">-- Diresaun Jerál --</option>
                                @foreach($allDiresoensGerais as $adg)
                                    <option value="{{ $adg->id }}" {{ $geralId == $adg->id ? 'selected' : '' }}>{{ $adg->codigo ?? Str::limit($adg->naran, 20) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-sm-4 col-md-3">
                            <select name="diresaun_id" class="form-select form-select-sm" id="filterDiresaunId" onchange="this.form.submit()">
                                <option value="">-- Diresaun Nasionál --</option>
                                @foreach($allDiresoens as $ad)
                                    <option value="{{ $ad->id }}" data-geral="{{ $ad->diresaun_geral_id }}" {{ $diresaunId == $ad->id ? 'selected' : '' }}>{{ $ad->naran }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-sm-4 col-md-3">
                            <select name="departamento_id" class="form-select form-select-sm" id="filterDepartamentoId" onchange="this.form.submit()">
                                <option value="">-- Departamentu --</option>
                                @foreach($allDepartamentos as $adep)
                                    <option value="{{ $adep->id }}" {{ $departamentoId == $adep->id ? 'selected' : '' }}>{{ $adep->naran }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 col-md-4">
                            <div class="input-group input-group-sm">
                                <input type="text" name="search" class="form-control" placeholder="Buka secção..." value="{{ $search }}">
                                @if($search || $departamentoId || $diresaunId || $geralId)
                                    <a href="{{ route('config.seccao.index') }}" class="btn btn-outline-secondary" title="Hamoos filtra">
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
                        <th>Hierarkia Organizasaun</th>
                        <th>Naran Secção</th>
                        <th>Kódigu</th>
                        <th>Deskrisaun</th>
                        <th style="width: 100px;">Status</th>
                        <th class="text-end" style="width: 130px;">Asaun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($seccaos as $index => $sec)
                    <tr>
                        <td class="text-muted small">{{ $seccaos->firstItem() + $index }}</td>
                        <td>
                            @if($sec->departamento)
                                <span class="badge bg-info bg-opacity-10 text-info border border-info">
                                    <i class="bi bi-diagram-2 me-1"></i>{{ $sec->departamento->naran }}
                                </span>
                                @if($sec->departamento->diresaunNacional)
                                    <br><small class="text-muted">
                                        <i class="bi bi-diagram-3 me-1"></i>{{ Str::limit($sec->departamento->diresaunNacional->naran, 30) }}
                                    </small>
                                @endif
                                @if($sec->departamento->diresaunNacional && $sec->departamento->diresaunNacional->diresaunGeral)
                                    <br><small class="text-muted">
                                        <i class="bi bi-buildings me-1"></i>{{ $sec->departamento->diresaunNacional->diresaunGeral->codigo ?? Str::limit($sec->departamento->diresaunNacional->diresaunGeral->naran, 20) }}
                                    </small>
                                @endif
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $sec->naran }}</div>
                        </td>
                        <td>
                            @if($sec->codigo)
                                <span class="badge bg-secondary font-monospace">{{ $sec->codigo }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <small class="text-muted">{{ Str::limit($sec->descricao, 40) ?? '-' }}</small>
                        </td>
                        <td>
                            @if($sec->status === 'Ativu')
                                <span class="badge bg-success bg-opacity-10 text-success border border-success">Ativu</span>
                            @else
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger">Inativu</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <button type="button" class="btn btn-sm btn-light border me-1 text-primary btn-edit-sec"
                                    data-id="{{ $sec->id }}"
                                    data-dep-id="{{ $sec->departamento_id }}"
                                    data-sec="{{ json_encode($sec) }}"
                                    onclick="editSeccaoFromBtn(this)" title="Edita">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <form action="{{ route('config.seccao.destroy', $sec->id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Ita boot hakarak hamoos Secção ne\'e?')">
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
                            La iha dadus Secção.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($seccaos->hasPages())
        <div class="card-footer bg-white py-3 border-top">
            {{ $seccaos->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</div>

<!-- Modal Add Seccao -->
<div class="modal fade" id="modalAddSeccao" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h6 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Aumenta Secção Foun</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('config.seccao.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <!-- Cascade Level 1: Diresaun Jerál -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Diresaun Jerál (Filtra)</label>
                        <select id="add_sec_geral" class="form-select" onchange="loadDiresoensForAddSec(this.value)">
                            <option value="">-- Hili Diresaun Jerál uluk --</option>
                            @foreach($allDiresoensGerais as $adg)
                                <option value="{{ $adg->id }}">{{ $adg->naran }} ({{ $adg->codigo ?? 'DG' }})</option>
                            @endforeach
                        </select>
                        <small class="text-muted" style="font-size: 0.72rem;">Hili atu filtra Diresaun Nasionál</small>
                    </div>
                    <!-- Cascade Level 2: Diresaun Nasional -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Diresaun Nasionál (Filtra)</label>
                        <select id="add_sec_dn" class="form-select" onchange="loadDepartamentosForAddSec(this.value)">
                            <option value="">-- Hili Diresaun Nasionál uluk --</option>
                            @foreach($allDiresoens as $ad)
                                <option value="{{ $ad->id }}" data-geral="{{ $ad->diresaun_geral_id }}">
                                    @if($ad->diresaunGeral)[{{ $ad->diresaunGeral->codigo ?? 'DG' }}] @endif{{ $ad->naran }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted" style="font-size: 0.72rem;">Hili atu filtra Departamentu</small>
                    </div>
                    <!-- Cascade Level 3: Departamento (required) -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Departamentu (Relasaun Cascade) *</label>
                        <select name="departamento_id" id="add_sec_dep" class="form-select" required>
                            <option value="">-- Hili Departamentu --</option>
                            @foreach($allDepartamentos as $adep)
                                <option value="{{ $adep->id }}" data-dn="{{ $adep->diresaun_nacional_id }}"
                                    {{ $departamentoId == $adep->id ? 'selected' : '' }}>
                                    {{ $adep->naran }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Naran Secção *</label>
                        <input type="text" name="naran" class="form-control" placeholder="Ex: Secção de Recrutamento" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kódigu</label>
                        <input type="text" name="codigo" class="form-control" placeholder="Ex: SEC-RH, SEC-FIN, etc.">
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
                        <textarea name="descricao" class="form-control" rows="3" placeholder="Informasaun kona-ba secção..."></textarea>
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

<!-- Modal Edit Seccao -->
<div class="modal fade" id="modalEditSeccao" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-warning text-dark">
                <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edita Secção</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditSeccao" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <!-- Cascade Level 1: Diresaun Jerál -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Diresaun Jerál</label>
                        <select id="edit_sec_geral" class="form-select" onchange="loadDiresoensForEditSec(this.value)">
                            <option value="">-- Hotu-hotu / Opcional --</option>
                            @foreach($allDiresoensGerais as $adg)
                                <option value="{{ $adg->id }}">{{ $adg->naran }}</option>
                            @endforeach
                        </select>
                    </div>
                    <!-- Cascade Level 2: Diresaun Nasional -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Diresaun Nasionál</label>
                        <select id="edit_sec_dn" class="form-select" onchange="loadDepartamentosForEditSec(this.value)">
                            <option value="">-- Hili Diresaun Nasionál --</option>
                            @foreach($allDiresoens as $ad)
                                <option value="{{ $ad->id }}" data-geral="{{ $ad->diresaun_geral_id }}">{{ $ad->naran }}</option>
                            @endforeach
                        </select>
                    </div>
                    <!-- Cascade Level 3: Departamento (required) -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Departamentu (Relasaun Cascade) *</label>
                        <select name="departamento_id" id="edit_sec_dep" class="form-select" required>
                            <option value="">-- Hili Departamentu --</option>
                            @foreach($allDepartamentos as $adep)
                                <option value="{{ $adep->id }}" data-dn="{{ $adep->diresaun_nacional_id }}">{{ $adep->naran }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Naran Secção *</label>
                        <input type="text" name="naran" id="edit_sec_naran" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kódigu</label>
                        <input type="text" name="codigo" id="edit_sec_codigo" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Status *</label>
                        <select name="status" id="edit_sec_status" class="form-select" required>
                            <option value="Ativu">Ativu</option>
                            <option value="Inativu">Inativu</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Deskrisaun / Observasaun</label>
                        <textarea name="descricao" id="edit_sec_descricao" class="form-control" rows="3"></textarea>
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
const apiDiresoensUrl   = "{{ url('api/config/diresoens-by-geral') }}";
const apiDepsUrl        = "{{ url('api/config/departamentos-by-diresaun') }}";
const apiSeccaosUrl     = "{{ url('api/config/seccaos-by-departamento') }}";
const baseSeccaoUrl     = "{{ url('configurasaun/seccao') }}";
const allDnsData        = @json($allDiresoens);
const allDepsData       = @json($allDepartamentos);

// ---- FILTER BAR: filter by Diresaun Jerál ----
function filterByGeral(geralId) {
    document.getElementById('filterDiresaunId').value = '';
    document.getElementById('filterDepartamentoId').value = '';
    document.querySelector('form[action="{{ route('config.seccao.index') }}"]').submit();
}

// ---- ADD MODAL: Cascade Diresaun Jerál -> Diresaun Nasional ----
function loadDiresoensForAddSec(geralId) {
    const dnSelect  = document.getElementById('add_sec_dn');
    const depSelect = document.getElementById('add_sec_dep');
    dnSelect.innerHTML  = '<option value="">-- Hili Diresaun Nasionál --</option>';
    depSelect.innerHTML = '<option value="">-- Hili Departamentu --</option>';

    if (!geralId) {
        allDnsData.forEach(d => {
            const opt = document.createElement('option');
            opt.value = d.id;
            opt.dataset.geral = d.diresaun_geral_id;
            opt.textContent = d.naran;
            dnSelect.appendChild(opt);
        });
        allDepsData.forEach(d => {
            const opt = document.createElement('option');
            opt.value = d.id;
            opt.dataset.dn = d.diresaun_nacional_id;
            opt.textContent = d.naran;
            depSelect.appendChild(opt);
        });
        return;
    }

    fetch(`${apiDiresoensUrl}/${geralId}`)
        .then(r => r.json())
        .then(data => {
            data.forEach(d => {
                const opt = document.createElement('option');
                opt.value = d.id;
                opt.dataset.geral = d.diresaun_geral_id;
                opt.textContent = d.naran;
                dnSelect.appendChild(opt);
            });
        });
}

// ---- ADD MODAL: Cascade Diresaun Nasional -> Departamentos ----
function loadDepartamentosForAddSec(dnId) {
    const depSelect = document.getElementById('add_sec_dep');
    depSelect.innerHTML = '<option value="">-- Karrega Departamentu... --</option>';

    if (!dnId) {
        depSelect.innerHTML = '<option value="">-- Hili Departamentu --</option>';
        allDepsData.forEach(d => {
            const opt = document.createElement('option');
            opt.value = d.id;
            opt.dataset.dn = d.diresaun_nacional_id;
            opt.textContent = d.naran;
            depSelect.appendChild(opt);
        });
        return;
    }

    fetch(`${apiDepsUrl}/${dnId}`)
        .then(r => r.json())
        .then(data => {
            depSelect.innerHTML = '<option value="">-- Hili Departamentu --</option>';
            data.forEach(d => {
                const opt = document.createElement('option');
                opt.value = d.id;
                opt.dataset.dn = d.diresaun_nacional_id;
                opt.textContent = d.naran;
                depSelect.appendChild(opt);
            });
        })
        .catch(() => {
            depSelect.innerHTML = '<option value="">-- Erru karrega departamentu --</option>';
        });
}

// ---- EDIT MODAL: Cascade ----
function loadDiresoensForEditSec(geralId, selectedDnId = null) {
    const dnSelect  = document.getElementById('edit_sec_dn');
    const depSelect = document.getElementById('edit_sec_dep');
    dnSelect.innerHTML  = '<option value="">-- Hili Diresaun Nasionál --</option>';
    depSelect.innerHTML = '<option value="">-- Hili Departamentu --</option>';

    if (!geralId) {
        allDnsData.forEach(d => {
            const opt = document.createElement('option');
            opt.value = d.id;
            opt.dataset.geral = d.diresaun_geral_id;
            if (selectedDnId && selectedDnId == d.id) opt.selected = true;
            opt.textContent = d.naran;
            dnSelect.appendChild(opt);
        });
        allDepsData.forEach(d => {
            const opt = document.createElement('option');
            opt.value = d.id;
            opt.dataset.dn = d.diresaun_nacional_id;
            opt.textContent = d.naran;
            depSelect.appendChild(opt);
        });
        return;
    }

    allDnsData.forEach(d => {
        if (d.diresaun_geral_id == geralId) {
            const opt = document.createElement('option');
            opt.value = d.id;
            opt.dataset.geral = d.diresaun_geral_id;
            if (selectedDnId && selectedDnId == d.id) opt.selected = true;
            opt.textContent = d.naran;
            dnSelect.appendChild(opt);
        }
    });

    if (selectedDnId) {
        loadDepartamentosForEditSec(selectedDnId);
    } else {
        const matchingDnIds = allDnsData.filter(d => d.diresaun_geral_id == geralId).map(d => d.id);
        allDepsData.forEach(d => {
            if (matchingDnIds.includes(d.diresaun_nacional_id)) {
                const opt = document.createElement('option');
                opt.value = d.id;
                opt.dataset.dn = d.diresaun_nacional_id;
                opt.textContent = d.naran;
                depSelect.appendChild(opt);
            }
        });
    }
}

function loadDepartamentosForEditSec(dnId, selectedDepId = null) {
    const depSelect = document.getElementById('edit_sec_dep');
    depSelect.innerHTML = '<option value="">-- Hili Departamentu --</option>';

    if (!dnId) {
        allDepsData.forEach(d => {
            const opt = document.createElement('option');
            opt.value = d.id;
            opt.dataset.dn = d.diresaun_nacional_id;
            if (selectedDepId && selectedDepId == d.id) opt.selected = true;
            opt.textContent = d.naran;
            depSelect.appendChild(opt);
        });
        if (selectedDepId) depSelect.value = String(selectedDepId);
        return;
    }

    let count = 0;
    allDepsData.forEach(d => {
        if (d.diresaun_nacional_id == dnId) {
            const opt = document.createElement('option');
            opt.value = d.id;
            opt.dataset.dn = d.diresaun_nacional_id;
            if (selectedDepId && selectedDepId == d.id) opt.selected = true;
            opt.textContent = d.naran;
            depSelect.appendChild(opt);
            count++;
        }
    });

    // If selectedDepId is specified, ensure it is present in the select options
    if (selectedDepId) {
        if (!Array.from(depSelect.options).some(o => o.value == selectedDepId)) {
            const dep = allDepsData.find(d => d.id == selectedDepId);
            const opt = document.createElement('option');
            opt.value = selectedDepId;
            opt.textContent = dep ? dep.naran : ('Departamentu #' + selectedDepId);
            opt.selected = true;
            depSelect.appendChild(opt);
        }
        depSelect.value = String(selectedDepId);
    }
}

// ---- Open Edit Modal Safe Handler ----
function editSeccaoFromBtn(btn) {
    const id = btn.getAttribute('data-id');
    const raw = btn.getAttribute('data-sec');
    let data = {};
    try {
        data = JSON.parse(raw);
    } catch (e) {
        console.error('Error parsing sec data:', e);
    }
    const directDepId = btn.getAttribute('data-dep-id');
    if (directDepId && !data.departamento_id) {
        data.departamento_id = directDepId;
    }
    editSeccao(id, data);
}

function editSeccao(id, data) {
    const form = document.getElementById('formEditSeccao');
    form.action = `${baseSeccaoUrl}/${id}`;

    document.getElementById('edit_sec_naran').value     = data.naran     || '';
    document.getElementById('edit_sec_codigo').value    = data.codigo    || '';
    document.getElementById('edit_sec_status').value    = data.status    || 'Ativu';
    document.getElementById('edit_sec_descricao').value = data.descricao || '';

    const targetDepId = data.departamento_id;
    let dep = allDepsData.find(d => d.id == targetDepId) || data.departamento;

    let targetDnId = '';
    let targetGeralId = '';

    if (dep) {
        targetDnId = dep.diresaun_nacional_id || (dep.diresaun_nacional ? dep.diresaun_nacional.id : '');
        const dn = allDnsData.find(n => n.id == targetDnId) || dep.diresaun_nacional;
        targetGeralId = dn ? (dn.diresaun_geral_id || (dn.diresaun_geral ? dn.diresaun_geral.id : '')) : '';
    }

    // 1. Set Diresaun Jerál
    document.getElementById('edit_sec_geral').value = targetGeralId || '';

    // 2. Populate Diresaun Nasionál
    const dnSelect = document.getElementById('edit_sec_dn');
    dnSelect.innerHTML = '<option value="">-- Hili Diresaun Nasionál --</option>';
    allDnsData.forEach(d => {
        if (!targetGeralId || d.diresaun_geral_id == targetGeralId) {
            const opt = document.createElement('option');
            opt.value = d.id;
            opt.dataset.geral = d.diresaun_geral_id;
            opt.textContent = d.naran;
            if (targetDnId && d.id == targetDnId) opt.selected = true;
            dnSelect.appendChild(opt);
        }
    });
    if (targetDnId) dnSelect.value = String(targetDnId);

    // 3. Populate Departamentu and guarantee selection
    loadDepartamentosForEditSec(targetDnId, targetDepId);
    if (targetDepId) {
        const depSelect = document.getElementById('edit_sec_dep');
        depSelect.value = String(targetDepId);
    }

    const modalEl = document.getElementById('modalEditSeccao');
    const modalInstance = (typeof bootstrap !== 'undefined' && bootstrap.Modal && bootstrap.Modal.getOrCreateInstance)
        ? bootstrap.Modal.getOrCreateInstance(modalEl)
        : new bootstrap.Modal(modalEl);
    modalInstance.show();
}
</script>
@endsection
