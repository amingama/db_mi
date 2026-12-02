@extends('layouts.app')

@section('title', 'Konfigurasaun Diresaun Jerál / Gabinete')
@section('page_title', 'Konfigurasaun Diresaun Jerál / Gabinete')

@section('content')
<div class="container-fluid px-0">
    <!-- Top Configuration Navigation Bar -->
    <div class="card border-0 shadow-sm rounded-3 mb-4 bg-white">
        <div class="card-body p-2 p-md-3">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                <ul class="nav nav-pills flex-wrap gap-1">
                    <li class="nav-item">
                        <a class="nav-link active fw-semibold" href="{{ route('config.diresaun_geral.index') }}">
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
                        <a class="nav-link text-dark fw-semibold" href="{{ route('config.aldeia.index') }}">
                            <i class="bi bi-houses-fill me-1"></i>7. Aldeia
                        </a>
                    </li>
                </ul>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddDiresaunGeral">
                    <i class="bi bi-plus-circle me-1"></i>Aumenta Diresaun Jerál Foun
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
        <div class="card-header bg-white py-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h6 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-buildings-fill text-primary me-2"></i>Lista Diresaun Jerál / Gabinete (Ministério do Interior)
                </h6>
                <small class="text-muted">Totál: {{ $diresoensGerais->total() }} Diresaun Jerál rejistadu iha sistema</small>
            </div>

            <!-- Search -->
            <form action="{{ route('config.diresaun_geral.index') }}" method="GET" class="d-flex align-items-center gap-2">
                <div class="input-group input-group-sm" style="width: 280px;">
                    <input type="text" name="search" class="form-control" placeholder="Buka naran / kódigu..." value="{{ $search }}">
                    @if($search)
                        <a href="{{ route('config.diresaun_geral.index') }}" class="btn btn-outline-secondary" title="Hamoos buka">
                            <i class="bi bi-x"></i>
                        </a>
                    @endif
                    <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-uppercase small text-muted">
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th style="width: 120px;">Kódigu</th>
                        <th>Naran Diresaun Jerál</th>
                        <th>Diresaun Nasionál (Sub-Estrutura)</th>
                        <th>Deskrisaun</th>
                        <th style="width: 100px;">Status</th>
                        <th class="text-end" style="width: 130px;">Asaun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($diresoensGerais as $index => $dg)
                    <tr>
                        <td class="text-muted small">{{ $diresoensGerais->firstItem() + $index }}</td>
                        <td>
                            @if($dg->codigo)
                                <span class="badge bg-secondary font-monospace">{{ $dg->codigo }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $dg->naran }}</div>
                        </td>
                        <td>
                            <a href="{{ route('config.diresaun.index', ['diresaun_geral_id' => $dg->id]) }}" class="badge bg-primary bg-opacity-10 text-primary border border-primary text-decoration-none">
                                <i class="bi bi-diagram-3 me-1"></i>{{ $dg->diresoes_nacionais_count }} Diresaun Nasionál
                            </a>
                        </td>
                        <td>
                            <small class="text-muted">{{ Str::limit($dg->descricao, 45) ?? '-' }}</small>
                        </td>
                        <td>
                            @if($dg->status === 'Ativu')
                                <span class="badge bg-success bg-opacity-10 text-success border border-success">Ativu</span>
                            @else
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger">Inativu</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <button type="button" class="btn btn-sm btn-light border me-1 text-primary" 
                                    onclick="editDiresaunGeral({{ $dg->id }}, {{ json_encode($dg) }})" title="Edita">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <form action="{{ route('config.diresaun_geral.destroy', $dg->id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Ita boot hakarak hamoos Diresaun Jerál ne\'e? Diresaun nasionál sira sei lakon relasaun jerál.')">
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
                            La iha dadus Diresaun Jerál.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($diresoensGerais->hasPages())
        <div class="card-footer bg-white py-3 border-top">
            {{ $diresoensGerais->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</div>

<!-- Modal Add Diresaun Jerál -->
<div class="modal fade" id="modalAddDiresaunGeral" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h6 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Aumenta Diresaun Jerál Foun</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('config.diresaun_geral.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Naran Diresaun Jerál *</label>
                        <input type="text" name="naran" class="form-control" placeholder="Ex: Direcção-Geral de Serviços Corporativos (DGSC)" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kódigu / Akrónimu</label>
                        <input type="text" name="codigo" class="form-control" placeholder="Ex: DGSC, DGSP, DGMCF, DGPCB">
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
                        <textarea name="descricao" class="form-control" rows="3" placeholder="Informasaun kona-ba kompeténsia diresaun jerál..."></textarea>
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

<!-- Modal Edit Diresaun Jerál -->
<div class="modal fade" id="modalEditDiresaunGeral" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-warning text-dark">
                <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edita Diresaun Jerál</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditDiresaunGeral" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Naran Diresaun Jerál *</label>
                        <input type="text" name="naran" id="edit_dg_naran" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kódigu / Akrónimu</label>
                        <input type="text" name="codigo" id="edit_dg_codigo" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Status *</label>
                        <select name="status" id="edit_dg_status" class="form-select" required>
                            <option value="Ativu">Ativu</option>
                            <option value="Inativu">Inativu</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Deskrisaun / Observasaun</label>
                        <textarea name="descricao" id="edit_dg_descricao" class="form-control" rows="3"></textarea>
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
const baseDiresaunGeralUrl = "{{ url('configurasaun/diresaun-geral') }}";
function editDiresaunGeral(id, data) {
    const form = document.getElementById('formEditDiresaunGeral');
    form.action = `${baseDiresaunGeralUrl}/${id}`;
    document.getElementById('edit_dg_naran').value = data.naran || '';
    document.getElementById('edit_dg_codigo').value = data.codigo || '';
    document.getElementById('edit_dg_status').value = data.status || 'Ativu';
    document.getElementById('edit_dg_descricao').value = data.descricao || '';

    new bootstrap.Modal(document.getElementById('modalEditDiresaunGeral')).show();
}
</script>
@endsection
