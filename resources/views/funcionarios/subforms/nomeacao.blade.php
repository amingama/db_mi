<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="fw-bold text-dark mb-0"><i class="bi bi-award-fill text-warning me-2"></i>12. Rejistu Nomeasaun ba Kargu Chefia</h6>
    @if(auth()->user()->isAdmin())
    <button type="button" class="btn btn-sm btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalAddNomeacao">
        <i class="bi bi-plus-circle me-1"></i>Aumenta Nomeasaun Foun
    </button>
    @endif
</div>

<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-light">
            <tr class="small text-uppercase">
                <th>Kargu Chefia</th>
                <th>Númeru Despatxu</th>
                <th>Data Simu Kargu</th>
                <th>Status</th>
                <th>Observasaun</th>
                @if(auth()->user()->isAdmin())
                <th style="width: 110px;" class="text-center">Asaun</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($funcionario->nomeacoes as $nom)
            <tr>
                <td class="fw-bold text-dark">{{ $nom->cargo }}</td>
                <td><code>{{ $nom->no_despacho ?? '-' }}</code></td>
                <td>{{ $nom->data_simu_cargo ? $nom->data_simu_cargo->format('d/m/Y') : '-' }}</td>
                <td><span class="badge {{ $nom->status_nomeacao == 'Ativu' ? 'bg-success' : 'bg-secondary' }}">{{ $nom->status_nomeacao }}</span></td>
                <td><small class="text-muted">{{ $nom->obs ?? '-' }}</small></td>
                @if(auth()->user()->isAdmin())
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" data-bs-toggle="modal" data-bs-target="#modalEditNom{{ $nom->id }}" title="Hadi'a">
                        <i class="bi bi-pencil-square"></i>
                    </button>
                    @if(auth()->user()->isSuperAdmin())
                    <form action="{{ route('subforms.destroy', [$funcionario->id, 'nomeacao', $nom->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Tebes atu hamoos rejistu nomeasaun ne\'e?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2" title="Apaga">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                    @endif
                </td>
                @endif
            </tr>

            <!-- Edit Modal -->
            @if(auth()->user()->isAdmin())
            <div class="modal fade" id="modalEditNom{{ $nom->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <form action="{{ route('subforms.update', [$funcionario->id, 'nomeacao', $nom->id]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-content">
                            <div class="modal-header bg-warning text-dark">
                                <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Hadi'a Nomeasaun</h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Kargu Chefia <span class="text-danger">*</span></label>
                                    <input type="text" name="cargo" class="form-control" value="{{ $nom->cargo }}" required>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Númeru Despatxu</label>
                                        <input type="text" name="no_despacho" class="form-control" value="{{ $nom->no_despacho }}">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Data Simu Kargu</label>
                                        <input type="date" name="data_simu_cargo" class="form-control" value="{{ $nom->data_simu_cargo ? $nom->data_simu_cargo->format('Y-m-d') : '' }}">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Status Nomeasaun</label>
                                    <select name="status_nomeacao" class="form-select">
                                        <option value="Ativu" {{ $nom->status_nomeacao == 'Ativu' ? 'selected' : '' }}>Ativu</option>
                                        <option value="Fim de Funções" {{ $nom->status_nomeacao == 'Fim de Funções' ? 'selected' : '' }}>Fim de Funções / Remata</option>
                                        <option value="Substituição" {{ $nom->status_nomeacao == 'Substituição' ? 'selected' : '' }}>Substituição</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Observasaun</label>
                                    <textarea name="obs" class="form-control" rows="2">{{ $nom->obs }}</textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                                <button type="submit" class="btn btn-warning text-dark btn-sm"><i class="bi bi-save me-1"></i>Atualiza</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            @endif
            @empty
            <tr>
                <td colspan="6" class="text-center py-4 text-muted">La iha rejistu nomeasaun ba funsionáriu ne'e.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Add Modal -->
@if(auth()->user()->isAdmin())
<div class="modal fade" id="modalAddNomeacao" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('subforms.store', [$funcionario->id, 'nomeacao']) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h6 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Aumenta Nomeasaun Foun</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kargu Chefia <span class="text-danger">*</span></label>
                        <input type="text" name="cargo" class="form-control" placeholder="Ex: Chefe de Departamento..." required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Númeru Despatxu</label>
                            <input type="text" name="no_despacho" class="form-control" placeholder="Despacho No. ...">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Data Simu Kargu</label>
                            <input type="date" name="data_simu_cargo" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Status Nomeasaun</label>
                        <select name="status_nomeacao" class="form-select">
                            <option value="Ativu" selected>Ativu</option>
                            <option value="Fim de Funções">Fim de Funções</option>
                            <option value="Substituição">Substituição</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Observasaun</label>
                        <textarea name="obs" class="form-control" rows="2" placeholder="Nota adisionál..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-warning text-dark btn-sm"><i class="bi bi-save me-1"></i>Rai Dadus</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif
