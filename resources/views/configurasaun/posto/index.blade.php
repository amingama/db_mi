@extends('layouts.app')

@section('title', 'Konfigurasaun Postu Administrativu')
@section('page_title', 'Konfigurasaun Postu Administrativu')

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
                        <a class="nav-link active fw-semibold" href="{{ route('config.posto.index') }}">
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
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddPosto">
                    <i class="bi bi-plus-circle me-1"></i>Aumenta Postu Foun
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
                        <i class="bi bi-pin-map-fill text-primary me-2"></i>Lista Postu Administrativu (Relasaun ho Munisípiu)
                    </h6>
                    <small class="text-muted">Totál: {{ $postos->total() }} Postu rejistadu</small>
                </div>

                <!-- Filters -->
                <div class="col-12 col-md-8">
                    <form action="{{ route('config.posto.index') }}" method="GET" class="row g-2 justify-content-md-end">
                        <div class="col-12 col-sm-6 col-md-5">
                            <select name="municipio_id" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="">-- Filtra tuir Munisípiu --</option>
                                @foreach($allMunicipios as $am)
                                    <option value="{{ $am->id }}" {{ $municipioId == $am->id ? 'selected' : '' }}>
                                        {{ $am->naran }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 col-md-5">
                            <div class="input-group input-group-sm">
                                <input type="text" name="search" class="form-control" placeholder="Buka postu..." value="{{ $search }}">
                                @if($search || $municipioId)
                                    <a href="{{ route('config.posto.index') }}" class="btn btn-outline-secondary" title="Hamoos filtra">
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
                        <th>Munisípiu (Parent)</th>
                        <th>Naran Postu Administrativu</th>
                        <th>Kódigu</th>
                        <th>Suku</th>
                        <th class="text-end" style="width: 130px;">Asaun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($postos as $index => $pos)
                    <tr>
                        <td class="text-muted small">{{ $postos->firstItem() + $index }}</td>
                        <td>
                            @if($pos->municipio)
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary">
                                    <i class="bi bi-geo-alt me-1"></i>{{ $pos->municipio->naran }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $pos->naran }}</div>
                        </td>
                        <td>
                            @if($pos->codigo)
                                <span class="badge bg-secondary font-monospace">{{ $pos->codigo }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('config.suco.index', ['posto_id' => $pos->id]) }}" class="badge bg-success bg-opacity-10 text-success border border-success text-decoration-none">
                                <i class="bi bi-signpost-split me-1"></i>{{ $pos->sucos_count }} Suku
                            </a>
                        </td>
                        <td class="text-end">
                            <button type="button" class="btn btn-sm btn-light border me-1 text-primary" 
                                    onclick="editPosto({{ $pos->id }}, {{ json_encode($pos) }})" title="Edita">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <form action="{{ route('config.posto.destroy', $pos->id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Ita boot hakarak hamoos Postu ne\'e? Suku no aldeia sira mós sei lakon.')">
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
                        <td colspan="6" class="text-center py-4 text-muted">
                            <i class="bi bi-inbox fs-3 d-block mb-1"></i>
                            La iha dadus Postu Administrativu.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($postos->hasPages())
        <div class="card-footer bg-white py-3 border-top">
            {{ $postos->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</div>

<!-- Modal Add Postu -->
<div class="modal fade" id="modalAddPosto" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h6 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Aumenta Postu Administrativu Foun</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('config.posto.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Munisípiu (Relasaun Cascade) *</label>
                        <select name="municipio_id" class="form-select" required>
                            <option value="">-- Hili Munisípiu --</option>
                            @foreach($allMunicipios as $am)
                                <option value="{{ $am->id }}" {{ $municipioId == $am->id ? 'selected' : '' }}>
                                    {{ $am->naran }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Naran Postu Administrativu *</label>
                        <input type="text" name="naran" class="form-control text-uppercase" placeholder="Ex: VERA CRUZ, NAIN FETO, CRISTO REI" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kódigu</label>
                        <input type="text" name="codigo" class="form-control" placeholder="Ex: VC, NF, CR">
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

<!-- Modal Edit Postu -->
<div class="modal fade" id="modalEditPosto" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-warning text-dark">
                <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edita Postu Administrativu</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditPosto" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Munisípiu (Relasaun Cascade) *</label>
                        <select name="municipio_id" id="edit_pos_mun_id" class="form-select" required>
                            <option value="">-- Hili Munisípiu --</option>
                            @foreach($allMunicipios as $am)
                                <option value="{{ $am->id }}">{{ $am->naran }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Naran Postu Administrativu *</label>
                        <input type="text" name="naran" id="edit_pos_naran" class="form-control text-uppercase" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kódigu</label>
                        <input type="text" name="codigo" id="edit_pos_codigo" class="form-control">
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
const basePostoUrl = "{{ url('configurasaun/posto') }}";
function editPosto(id, data) {
    const form = document.getElementById('formEditPosto');
    form.action = `${basePostoUrl}/${id}`;
    document.getElementById('edit_pos_mun_id').value = data.municipio_id || '';
    document.getElementById('edit_pos_naran').value = data.naran || '';
    document.getElementById('edit_pos_codigo').value = data.codigo || '';

    new bootstrap.Modal(document.getElementById('modalEditPosto')).show();
}
</script>
@endsection
