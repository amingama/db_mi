@extends('layouts.app')

@section('title', 'Konfigurasaun Aldeia')
@section('page_title', 'Konfigurasaun Aldeia')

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
                        <a class="nav-link text-dark fw-semibold" href="{{ route('config.suco.index') }}">
                            <i class="bi bi-signpost-split-fill me-1"></i>6. Suku
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active fw-semibold" href="{{ route('config.aldeia.index') }}">
                            <i class="bi bi-houses-fill me-1"></i>7. Aldeia
                        </a>
                    </li>
                </ul>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddAldeia">
                    <i class="bi bi-plus-circle me-1"></i>Aumenta Aldeia Foun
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
                        <i class="bi bi-houses-fill text-primary me-2"></i>Lista Aldeia (Cascade ho Suku)
                    </h6>
                    <small class="text-muted">Totál: {{ $aldeias->total() }} Aldeia rejistadu</small>
                </div>

                <!-- Filters -->
                <div class="col-12 col-md-9">
                    <form action="{{ route('config.aldeia.index') }}" method="GET" class="row g-2 justify-content-md-end">
                        <div class="col-12 col-sm-3 col-md-3">
                            <select name="municipio_id" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="">-- Munisípiu --</option>
                                @foreach($allMunicipios as $am)
                                    <option value="{{ $am->id }}" {{ $municipioId == $am->id ? 'selected' : '' }}>
                                        {{ $am->naran }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-sm-3 col-md-3">
                            <select name="posto_id" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="">-- Postu --</option>
                                @foreach($filterPostos as $fp)
                                    <option value="{{ $fp->id }}" {{ $postoId == $fp->id ? 'selected' : '' }}>
                                        {{ $fp->naran }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-sm-3 col-md-3">
                            <select name="suco_id" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="">-- Suku --</option>
                                @foreach($filterSucos as $fs)
                                    <option value="{{ $fs->id }}" {{ $sucoId == $fs->id ? 'selected' : '' }}>
                                        {{ $fs->naran }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-sm-3 col-md-3">
                            <div class="input-group input-group-sm">
                                <input type="text" name="search" class="form-control" placeholder="Buka aldeia..." value="{{ $search }}">
                                @if($search || $municipioId || $postoId || $sucoId)
                                    <a href="{{ route('config.aldeia.index') }}" class="btn btn-outline-secondary" title="Hamoos filtra">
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
                        <th>Suku (Parent)</th>
                        <th>Naran Aldeia</th>
                        <th>Kódigu</th>
                        <th class="text-end" style="width: 130px;">Asaun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($aldeias as $index => $ald)
                    <tr>
                        <td class="text-muted small">{{ $aldeias->firstItem() + $index }}</td>
                        <td>
                            @if($ald->suco && $ald->suco->posto && $ald->suco->posto->municipio)
                                <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary">
                                    {{ $ald->suco->posto->municipio->naran }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($ald->suco && $ald->suco->posto)
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary">
                                    <i class="bi bi-pin-map me-1"></i>{{ $ald->suco->posto->naran }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($ald->suco)
                                <span class="badge bg-success bg-opacity-10 text-success border border-success">
                                    <i class="bi bi-signpost-split me-1"></i>{{ $ald->suco->naran }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $ald->naran }}</div>
                        </td>
                        <td>
                            @if($ald->codigo)
                                <span class="badge bg-secondary font-monospace">{{ $ald->codigo }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <button type="button" class="btn btn-sm btn-light border me-1 text-primary" 
                                    onclick="editAldeia({{ $ald->id }}, {{ json_encode($ald) }})" title="Edita">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <form action="{{ route('config.aldeia.destroy', $ald->id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Ita boot hakarak hamoos Aldeia ne\'e?')">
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
                            La iha dadus Aldeia.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($aldeias->hasPages())
        <div class="card-footer bg-white py-3 border-top">
            {{ $aldeias->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</div>

<!-- Modal Add Aldeia -->
<div class="modal fade" id="modalAddAldeia" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h6 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Aumenta Aldeia Foun</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('config.aldeia.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Munisípiu *</label>
                        <select id="modal_ald_mun" class="form-select" onchange="cascadeAddPostos(this.value)">
                            <option value="">-- Hili Munisípiu uluk --</option>
                            @foreach($allMunicipios as $am)
                                <option value="{{ $am->id }}">{{ $am->naran }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Postu Administrativu *</label>
                        <select id="modal_ald_posto" class="form-select" onchange="cascadeAddSucos(this.value)">
                            <option value="">-- Hili Postu --</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Suku (Relasaun Cascade) *</label>
                        <select name="suco_id" id="modal_ald_suco" class="form-select" required>
                            <option value="">-- Hili Suku --</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Naran Aldeia *</label>
                        <input type="text" name="naran" class="form-control text-uppercase" placeholder="Ex: RIANI, RAEMEA, COLMERA" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kódigu</label>
                        <input type="text" name="codigo" class="form-control" placeholder="Ex: ALD-01">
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

<!-- Modal Edit Aldeia -->
<div class="modal fade" id="modalEditAldeia" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-warning text-dark">
                <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edita Aldeia</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditAldeia" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Munisípiu</label>
                        <select id="modal_edit_ald_mun" class="form-select" onchange="cascadeEditPostos(this.value)">
                            @foreach($allMunicipios as $am)
                                <option value="{{ $am->id }}">{{ $am->naran }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Postu Administrativu</label>
                        <select id="modal_edit_ald_posto" class="form-select" onchange="cascadeEditSucos(this.value)">
                            <option value="">-- Hili Postu --</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Suku (Relasaun Cascade) *</label>
                        <select name="suco_id" id="edit_ald_suco_id" class="form-select" required>
                            <option value="">-- Hili Suku --</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Naran Aldeia *</label>
                        <input type="text" name="naran" id="edit_ald_naran" class="form-control text-uppercase" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kódigu</label>
                        <input type="text" name="codigo" id="edit_ald_codigo" class="form-control">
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
const allSucosData = @json($allSucos ?? []);
const apiPostosUrl = "{{ url('api/config/postos-by-municipio') }}";
const apiSucosUrl = "{{ url('api/config/sucos-by-posto') }}";
const baseAldeiaUrl = "{{ url('configurasaun/aldeia') }}";

function cascadeAddPostos(municipioId, selectedPostoId = null) {
    const postoSelect = document.getElementById('modal_ald_posto');
    const sucoSelect = document.getElementById('modal_ald_suco');
    postoSelect.innerHTML = '<option value="">-- Hili Postu --</option>';
    sucoSelect.innerHTML = '<option value="">-- Hili Suku --</option>';

    if (!municipioId) {
        postoSelect.disabled = true;
        sucoSelect.disabled = true;
        return;
    }

    postoSelect.disabled = false;
    sucoSelect.disabled = true;

    // 1. Direct synchronous filter from loaded database data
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

        if (selectedPostoId) {
            cascadeAddSucos(selectedPostoId);
        }
        return;
    }

    // 2. Fallback fetch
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
                if (selectedPostoId) {
                    cascadeAddSucos(selectedPostoId);
                }
            } else {
                postoSelect.innerHTML = '<option value="">-- La iha postu ba munisípiu ne\'e --</option>';
            }
        })
        .catch(err => {
            console.error('Error fetching postos:', err);
            postoSelect.innerHTML = '<option value="">-- Erru karrega postu --</option>';
        });
}

function cascadeAddSucos(postoId, selectedSucoId = null) {
    const sucoSelect = document.getElementById('modal_ald_suco');
    sucoSelect.innerHTML = '<option value="">-- Hili Suku --</option>';
    if (!postoId) {
        sucoSelect.disabled = true;
        return;
    }

    sucoSelect.disabled = false;

    // 1. Direct synchronous filter
    const filtered = allSucosData.filter(s => String(s.posto_id) === String(postoId));
    if (filtered.length > 0) {
        filtered.forEach(s => {
            const opt = document.createElement('option');
            opt.value = s.id;
            opt.textContent = s.naran;
            if (selectedSucoId && String(selectedSucoId) === String(s.id)) {
                opt.selected = true;
            }
            sucoSelect.appendChild(opt);
        });
        return;
    }

    // 2. Fallback fetch
    sucoSelect.innerHTML = '<option value="">-- Karrega dadus suku... --</option>';
    fetch(`${apiSucosUrl}/${postoId}`)
        .then(res => res.json())
        .then(data => {
            sucoSelect.innerHTML = '<option value="">-- Hili Suku --</option>';
            if (Array.isArray(data) && data.length > 0) {
                data.forEach(s => {
                    const opt = document.createElement('option');
                    opt.value = s.id;
                    opt.textContent = s.naran;
                    if (selectedSucoId && String(selectedSucoId) === String(s.id)) {
                        opt.selected = true;
                    }
                    sucoSelect.appendChild(opt);
                });
            } else {
                sucoSelect.innerHTML = '<option value="">-- La iha suku ba postu ne\'e --</option>';
            }
        })
        .catch(err => {
            console.error('Error fetching sucos:', err);
            sucoSelect.innerHTML = '<option value="">-- Erru karrega suku --</option>';
        });
}

function cascadeEditPostos(municipioId, selectedPostoId = null, selectedSucoId = null) {
    const postoSelect = document.getElementById('modal_edit_ald_posto');
    const sucoSelect = document.getElementById('edit_ald_suco_id');
    postoSelect.innerHTML = '<option value="">-- Hili Postu --</option>';
    sucoSelect.innerHTML = '<option value="">-- Hili Suku --</option>';

    if (!municipioId) {
        postoSelect.disabled = true;
        sucoSelect.disabled = true;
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
        if (selectedPostoId) {
            cascadeEditSucos(selectedPostoId, selectedSucoId);
        }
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
                if (selectedPostoId) {
                    cascadeEditSucos(selectedPostoId, selectedSucoId);
                }
            }
        })
        .catch(err => {
            console.error('Error fetching postos for edit:', err);
            postoSelect.innerHTML = '<option value="">-- Erru karrega postu --</option>';
        });
}

function cascadeEditSucos(postoId, selectedSucoId = null) {
    const sucoSelect = document.getElementById('edit_ald_suco_id');
    sucoSelect.innerHTML = '<option value="">-- Hili Suku --</option>';
    if (!postoId) {
        sucoSelect.disabled = true;
        return;
    }

    sucoSelect.disabled = false;

    const filtered = allSucosData.filter(s => String(s.posto_id) === String(postoId));
    if (filtered.length > 0) {
        filtered.forEach(s => {
            const opt = document.createElement('option');
            opt.value = s.id;
            opt.textContent = s.naran;
            if (selectedSucoId && String(selectedSucoId) === String(s.id)) {
                opt.selected = true;
            }
            sucoSelect.appendChild(opt);
        });
        return;
    }

    sucoSelect.innerHTML = '<option value="">-- Karrega dadus suku... --</option>';
    fetch(`${apiSucosUrl}/${postoId}`)
        .then(res => res.json())
        .then(data => {
            sucoSelect.innerHTML = '<option value="">-- Hili Suku --</option>';
            if (Array.isArray(data) && data.length > 0) {
                data.forEach(s => {
                    const opt = document.createElement('option');
                    opt.value = s.id;
                    opt.textContent = s.naran;
                    if (selectedSucoId && String(selectedSucoId) === String(s.id)) {
                        opt.selected = true;
                    }
                    sucoSelect.appendChild(opt);
                });
            }
        })
        .catch(err => {
            console.error('Error fetching sucos for edit:', err);
            sucoSelect.innerHTML = '<option value="">-- Erru karrega suku --</option>';
        });
}

function editAldeia(id, data) {
    const form = document.getElementById('formEditAldeia');
    form.action = `${baseAldeiaUrl}/${id}`;
    document.getElementById('edit_ald_naran').value = data.naran || '';
    document.getElementById('edit_ald_codigo').value = data.codigo || '';

    if (data.suco && data.suco.posto) {
        const munSelect = document.getElementById('modal_edit_ald_mun');
        if (munSelect) {
            munSelect.value = data.suco.posto.municipio_id;
        }
        cascadeEditPostos(data.suco.posto.municipio_id, data.suco.posto_id, data.suco_id);
    }

    new bootstrap.Modal(document.getElementById('modalEditAldeia')).show();
}

// Event Listeners
document.addEventListener('DOMContentLoaded', function () {
    const addMunSelect = document.getElementById('modal_ald_mun');
    if (addMunSelect) {
        addMunSelect.addEventListener('change', function () {
            cascadeAddPostos(this.value);
        });
    }

    const addPostoSelect = document.getElementById('modal_ald_posto');
    if (addPostoSelect) {
        addPostoSelect.addEventListener('change', function () {
            cascadeAddSucos(this.value);
        });
    }

    const editMunSelect = document.getElementById('modal_edit_ald_mun');
    if (editMunSelect) {
        editMunSelect.addEventListener('change', function () {
            cascadeEditPostos(this.value);
        });
    }

    const editPostoSelect = document.getElementById('modal_edit_ald_posto');
    if (editPostoSelect) {
        editPostoSelect.addEventListener('change', function () {
            cascadeEditSucos(this.value);
        });
    }

    const modalAddEl = document.getElementById('modalAddAldeia');
    if (modalAddEl) {
        modalAddEl.addEventListener('show.bs.modal', function () {
            const munSelect = document.getElementById('modal_ald_mun');
            const activeMunFilter = "{{ $municipioId ?? '' }}";
            const activePostoFilter = "{{ $postoId ?? '' }}";
            const activeSucoFilter = "{{ $sucoId ?? '' }}";

            if (activeMunFilter && munSelect && !munSelect.value) {
                munSelect.value = activeMunFilter;
            }

            if (munSelect && munSelect.value) {
                cascadeAddPostos(munSelect.value, activePostoFilter);
                if (activePostoFilter) {
                    cascadeAddSucos(activePostoFilter, activeSucoFilter);
                }
            }
        });
    }
});
</script>
@endsection
