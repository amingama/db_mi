@extends('layouts.app')

@section('title', 'Konfigurasaun Suku')
@section('page_title', 'Konfigurasaun Suku')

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
                        <a class="nav-link active fw-semibold" href="{{ route('config.suco.index') }}">
                            <i class="bi bi-signpost-split-fill me-1"></i>6. Suku
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-semibold" href="{{ route('config.aldeia.index') }}">
                            <i class="bi bi-houses-fill me-1"></i>7. Aldeia
                        </a>
                    </li>
                </ul>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddSuco">
                    <i class="bi bi-plus-circle me-1"></i>Aumenta Suku Foun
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
                <div class="col-12 col-md-3">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-signpost-split-fill text-primary me-2"></i>Lista Suku (Cascade ho Postu)
                    </h6>
                    <small class="text-muted">Totál: {{ $sucos->total() }} Suku rejistadu</small>
                </div>

                <!-- Filters -->
                <div class="col-12 col-md-9">
                    <form action="{{ route('config.suco.index') }}" method="GET" class="row g-2 justify-content-md-end">
                        <div class="col-12 col-sm-4 col-md-3">
                            <select name="municipio_id" id="filter_mun_id" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="">-- Hili Munisípiu --</option>
                                @foreach($allMunicipios as $am)
                                    <option value="{{ $am->id }}" {{ $municipioId == $am->id ? 'selected' : '' }}>
                                        {{ $am->naran }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-sm-4 col-md-3">
                            <select name="posto_id" id="filter_pos_id" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="">-- Hili Postu --</option>
                                @foreach($filterPostos as $fp)
                                    <option value="{{ $fp->id }}" {{ $postoId == $fp->id ? 'selected' : '' }}>
                                        {{ $fp->naran }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-sm-4 col-md-4">
                            <div class="input-group input-group-sm">
                                <input type="text" name="search" class="form-control" placeholder="Buka suku..." value="{{ $search }}">
                                @if($search || $municipioId || $postoId)
                                    <a href="{{ route('config.suco.index') }}" class="btn btn-outline-secondary" title="Hamoos filtra">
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
                        <th>Munisípiu</th>
                        <th>Postu Administrativu</th>
                        <th>Naran Suku</th>
                        <th>Kódigu</th>
                        <th>Aldeia</th>
                        <th class="text-end" style="width: 130px;">Asaun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sucos as $index => $suc)
                    <tr>
                        <td class="text-muted small">{{ $sucos->firstItem() + $index }}</td>
                        <td>
                            @if($suc->posto && $suc->posto->municipio)
                                <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary">
                                    {{ $suc->posto->municipio->naran }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($suc->posto)
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary">
                                    <i class="bi bi-pin-map me-1"></i>{{ $suc->posto->naran }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $suc->naran }}</div>
                        </td>
                        <td>
                            @if($suc->codigo)
                                <span class="badge bg-secondary font-monospace">{{ $suc->codigo }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('config.aldeia.index', ['suco_id' => $suc->id]) }}" class="badge bg-info bg-opacity-10 text-dark border border-info text-decoration-none">
                                <i class="bi bi-houses me-1"></i>{{ $suc->aldeias_count }} Aldeia
                            </a>
                        </td>
                        <td class="text-end">
                            <button type="button" class="btn btn-sm btn-light border me-1 text-primary" 
                                    onclick="editSuco({{ $suc->id }}, {{ json_encode($suc) }})" title="Edita">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <form action="{{ route('config.suco.destroy', $suc->id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Ita boot hakarak hamoos Suku ne\'e? Aldeia sira mós sei lakon.')">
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
                            La iha dadus Suku.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($sucos->hasPages())
        <div class="card-footer bg-white py-3 border-top">
            {{ $sucos->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</div>

<!-- Modal Add Suku -->
<div class="modal fade" id="modalAddSuco" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h6 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Aumenta Suku Foun</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('config.suco.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Munisípiu *</label>
                        <select id="modal_add_mun" class="form-select" onchange="loadPostosForAdd(this.value)">
                            <option value="">-- Hili Munisípiu uluk --</option>
                            @foreach($allMunicipios as $am)
                                <option value="{{ $am->id }}">{{ $am->naran }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Postu Administrativu (Relasaun Cascade) *</label>
                        <select name="posto_id" id="modal_add_posto" class="form-select" required>
                            <option value="">-- Hili Postu --</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Naran Suku *</label>
                        <input type="text" name="naran" class="form-control text-uppercase" placeholder="Ex: BEBOS, COMODO, HERA" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kódigu</label>
                        <input type="text" name="codigo" class="form-control" placeholder="Ex: SC-01">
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

<!-- Modal Edit Suku -->
<div class="modal fade" id="modalEditSuco" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-warning text-dark">
                <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edita Suku</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditSuco" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Munisípiu</label>
                        <select id="modal_edit_mun" class="form-select" onchange="loadPostosForEdit(this.value)">
                            @foreach($allMunicipios as $am)
                                <option value="{{ $am->id }}">{{ $am->naran }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Postu Administrativu (Relasaun Cascade) *</label>
                        <select name="posto_id" id="edit_suc_posto_id" class="form-select" required>
                            <option value="">-- Hili Postu --</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Naran Suku *</label>
                        <input type="text" name="naran" id="edit_suc_naran" class="form-control text-uppercase" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kódigu</label>
                        <input type="text" name="codigo" id="edit_suc_codigo" class="form-control">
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
const allPostosData = @json($allPostos ?? []);
const apiPostosUrl = "{{ url('api/config/postos-by-municipio') }}";
const baseSucoUrl = "{{ url('configurasaun/suco') }}";

function loadPostosForAdd(municipioId) {
    const postoSelect = document.getElementById('modal_add_posto');
    postoSelect.innerHTML = '<option value="">-- Hili Postu --</option>';
    if (!municipioId) {
        postoSelect.disabled = true;
        return;
    }

    postoSelect.disabled = false;
    // 1. Direct synchronous filter from loaded database data (Instant & 100% reliable)
    const filtered = allPostosData.filter(p => String(p.municipio_id) === String(municipioId));
    if (filtered.length > 0) {
        filtered.forEach(p => {
            const opt = document.createElement('option');
            opt.value = p.id;
            opt.textContent = p.naran;
            postoSelect.appendChild(opt);
        });
        return;
    }

    // 2. Fallback fetch in case data was added dynamically
    postoSelect.innerHTML = '<option value="">-- Karrega dadus postu... --</option>';
    fetch(`${apiPostosUrl}/${municipioId}`)
        .then(res => res.json())
        .then(data => {
            postoSelect.innerHTML = '<option value="">-- Hili Postu --</option>';
            if (Array.isArray(data) && data.length > 0) {
                data.forEach(p => {
                    const opt = document.createElement('option');
                    opt.value = p.id;
                    opt.textContent = p.naran;
                    postoSelect.appendChild(opt);
                });
            } else {
                postoSelect.innerHTML = '<option value="">-- La iha postu ba munisípiu ne\'e --</option>';
            }
        })
        .catch(err => {
            console.error('Error fetching postos:', err);
            postoSelect.innerHTML = '<option value="">-- Erru karrega postu --</option>';
        });
}

function loadPostosForEdit(municipioId, selectedPostoId = null) {
    const postoSelect = document.getElementById('edit_suc_posto_id');
    postoSelect.innerHTML = '<option value="">-- Hili Postu --</option>';
    if (!municipioId) {
        postoSelect.disabled = true;
        return;
    }

    postoSelect.disabled = false;
    const filtered = allPostosData.filter(p => String(p.municipio_id) === String(municipioId));
    if (filtered.length > 0) {
        filtered.forEach(p => {
            const opt = document.createElement('option');
            opt.value = p.id;
            opt.textContent = p.naran;
            if (selectedPostoId && String(selectedPostoId) === String(p.id)) {
                opt.selected = true;
            }
            postoSelect.appendChild(opt);
        });
        return;
    }

    postoSelect.innerHTML = '<option value="">-- Karrega dadus postu... --</option>';
    fetch(`${apiPostosUrl}/${municipioId}`)
        .then(res => res.json())
        .then(data => {
            postoSelect.innerHTML = '<option value="">-- Hili Postu --</option>';
            if (Array.isArray(data) && data.length > 0) {
                data.forEach(p => {
                    const opt = document.createElement('option');
                    opt.value = p.id;
                    opt.textContent = p.naran;
                    if (selectedPostoId && String(selectedPostoId) === String(p.id)) {
                        opt.selected = true;
                    }
                    postoSelect.appendChild(opt);
                });
            }
        })
        .catch(err => {
            console.error('Error fetching postos for edit:', err);
            postoSelect.innerHTML = '<option value="">-- Erru karrega postu --</option>';
        });
}

function editSuco(id, data) {
    const form = document.getElementById('formEditSuco');
    form.action = `${baseSucoUrl}/${id}`;
    document.getElementById('edit_suc_naran').value = data.naran || '';
    document.getElementById('edit_suc_codigo').value = data.codigo || '';

    if (data.posto) {
        const munSelect = document.getElementById('modal_edit_mun');
        if (munSelect) {
            munSelect.value = data.posto.municipio_id;
        }
        loadPostosForEdit(data.posto.municipio_id, data.posto_id);
    }

    new bootstrap.Modal(document.getElementById('modalEditSuco')).show();
}

// Event Listeners
document.addEventListener('DOMContentLoaded', function () {
    const addMunSelect = document.getElementById('modal_add_mun');
    if (addMunSelect) {
        addMunSelect.addEventListener('change', function () {
            loadPostosForAdd(this.value);
        });
    }

    const editMunSelect = document.getElementById('modal_edit_mun');
    if (editMunSelect) {
        editMunSelect.addEventListener('change', function () {
            loadPostosForEdit(this.value);
        });
    }

    const modalAddEl = document.getElementById('modalAddSuco');
    if (modalAddEl) {
        modalAddEl.addEventListener('show.bs.modal', function () {
            const munSelect = document.getElementById('modal_add_mun');
            // If current page is filtered by a municipio, pre-select it
            const activeMunFilter = "{{ $municipioId ?? '' }}";
            if (activeMunFilter && munSelect && !munSelect.value) {
                munSelect.value = activeMunFilter;
            }
            if (munSelect && munSelect.value) {
                loadPostosForAdd(munSelect.value);
            }
        });
    }
});
</script>
@endsection
