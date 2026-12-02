@extends('layouts.app')

@section('title', 'Konfigurasaun Diresaun Nasionál')
@section('page_title', 'Konfigurasaun Diresaun Nasionál')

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
                        <a class="nav-link active fw-semibold" href="{{ route('config.diresaun.index') }}">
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
                        <a class="nav-link text-dark fw-semibold" href="{{ route('config.aldeia.index') }}">
                            <i class="bi bi-houses-fill me-1"></i>7. Aldeia
                        </a>
                    </li>
                </ul>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddDiresaun">
                    <i class="bi bi-plus-circle me-1"></i>Aumenta Diresaun Nasionál Foun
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
                        <i class="bi bi-diagram-3-fill text-primary me-2"></i>Lista Diresaun Nasionál (Cascade ho Diresaun Jerál)
                    </h6>
                    <small class="text-muted">Totál: {{ $diresoens->total() }} Diresaun Nasionál rejistadu</small>
                </div>

                <!-- Filters -->
                <div class="col-12 col-md-8">
                    <form action="{{ route('config.diresaun.index') }}" method="GET" class="row g-2 justify-content-md-end">
                        <div class="col-12 col-sm-6 col-md-5">
                            <select name="diresaun_geral_id" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="">-- Filtra tuir Diresaun Jerál --</option>
                                @foreach($allDiresoensGerais as $adg)
                                    <option value="{{ $adg->id }}" {{ $geralId == $adg->id ? 'selected' : '' }}>
                                        {{ $adg->naran }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 col-md-5">
                            <div class="input-group input-group-sm">
                                <input type="text" name="search" class="form-control" placeholder="Buka diresaun nasionál..." value="{{ $search }}">
                                @if($search || $geralId)
                                    <a href="{{ route('config.diresaun.index') }}" class="btn btn-outline-secondary" title="Hamoos filtra">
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
                        <th>Diresaun Jerál (Parent)</th>
                        <th style="width: 120px;">Kódigu</th>
                        <th>Naran Diresaun Nasionál</th>
                        <th>Departamentu</th>
                        <th>Deskrisaun</th>
                        <th style="width: 100px;">Status</th>
                        <th class="text-end" style="width: 130px;">Asaun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($diresoens as $index => $dn)
                    <tr>
                        <td class="text-muted small">{{ $diresoens->firstItem() + $index }}</td>
                        <td>
                            @if($dn->diresaunGeral)
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary">
                                    <i class="bi bi-buildings me-1"></i>{{ $dn->diresaunGeral->codigo ?? Str::limit($dn->diresaunGeral->naran, 25) }}
                                </span>
                            @else
                                <span class="badge bg-secondary bg-opacity-10 text-secondary border">Diretu ba Ministériu</span>
                            @endif
                        </td>
                        <td>
                            @if($dn->codigo)
                                <span class="badge bg-secondary font-monospace">{{ $dn->codigo }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $dn->naran }}</div>
                        </td>
                        <td>
                            <a href="{{ route('config.departamentu.index', ['diresaun_id' => $dn->id]) }}" class="badge bg-success bg-opacity-10 text-success border border-success text-decoration-none">
                                <i class="bi bi-diagram-2 me-1"></i>{{ $dn->departamentos_count }} Departamentu
                            </a>
                        </td>
                        <td>
                            <small class="text-muted">{{ Str::limit($dn->descricao, 40) ?? '-' }}</small>
                        </td>
                        <td>
                            @if($dn->status === 'Ativu')
                                <span class="badge bg-success bg-opacity-10 text-success border border-success">Ativu</span>
                            @else
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger">Inativu</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <button type="button" class="btn btn-sm btn-light border me-1 text-primary" 
                                    onclick="editDiresaun({{ $dn->id }}, {{ json_encode($dn) }})" title="Edita">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <form action="{{ route('config.diresaun.destroy', $dn->id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Ita boot hakarak hamoos Diresaun Nasionál ne\'e? Departamentu sira mós sei lakon.')">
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
                        <td colspan="8" class="text-center py-4 text-muted">
                            <i class="bi bi-inbox fs-3 d-block mb-1"></i>
                            La iha dadus Diresaun Nasionál.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($diresoens->hasPages())
        <div class="card-footer bg-white py-3 border-top">
            {{ $diresoens->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</div>

<!-- Modal Add Diresaun Nasionál -->
<div class="modal fade" id="modalAddDiresaun" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h6 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Aumenta Diresaun Nasionál Foun</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('config.diresaun.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Diresaun Jerál (Relasaun Cascade) *</label>
                        <select name="diresaun_geral_id" class="form-select">
                            <option value="">-- Hili Diresaun Jerál (Opcional) --</option>
                            @foreach($allDiresoensGerais as $adg)
                                <option value="{{ $adg->id }}" {{ $geralId == $adg->id ? 'selected' : '' }}>
                                    {{ $adg->naran }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted" style="font-size: 0.75rem;">Hili Diresaun Jerál ne'ebé sai na'in ba Diresaun Nasionál ne'e.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Naran Diresaun Nasionál *</label>
                        <input type="text" name="naran" class="form-control" placeholder="Ex: Direcção Nacional de Recursos Humanos (DNRH)" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kódigu / Akrónimu</label>
                        <input type="text" name="codigo" class="form-control" placeholder="Ex: DNRH, DNAF, DNSP">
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
                        <textarea name="descricao" class="form-control" rows="3" placeholder="Informasaun kona-ba diresaun..."></textarea>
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

<!-- Modal Edit Diresaun Nasionál -->
<div class="modal fade" id="modalEditDiresaun" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-warning text-dark">
                <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edita Diresaun Nasionál</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditDiresaun" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Diresaun Jerál (Relasaun Cascade)</label>
                        <select name="diresaun_geral_id" id="edit_dn_geral_id" class="form-select">
                            <option value="">-- Hili Diresaun Jerál (Opcional) --</option>
                            @foreach($allDiresoensGerais as $adg)
                                <option value="{{ $adg->id }}">{{ $adg->naran }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Naran Diresaun Nasionál *</label>
                        <input type="text" name="naran" id="edit_dn_naran" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kódigu / Akrónimu</label>
                        <input type="text" name="codigo" id="edit_dn_codigo" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Status *</label>
                        <select name="status" id="edit_dn_status" class="form-select" required>
                            <option value="Ativu">Ativu</option>
                            <option value="Inativu">Inativu</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Deskrisaun / Observasaun</label>
                        <textarea name="descricao" id="edit_dn_descricao" class="form-control" rows="3"></textarea>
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
const baseDiresaunUrl = "{{ url('configurasaun/diresaun') }}";
function editDiresaun(id, data) {
    const form = document.getElementById('formEditDiresaun');
    form.action = `${baseDiresaunUrl}/${id}`;
    document.getElementById('edit_dn_geral_id').value = data.diresaun_geral_id || '';
    document.getElementById('edit_dn_naran').value = data.naran || '';
    document.getElementById('edit_dn_codigo').value = data.codigo || '';
    document.getElementById('edit_dn_status').value = data.status || 'Ativu';
    document.getElementById('edit_dn_descricao').value = data.descricao || '';

    new bootstrap.Modal(document.getElementById('modalEditDiresaun')).show();
}
</script>
@endsection
