<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="fw-bold text-dark mb-0"><i class="bi bi-box-arrow-right text-danger me-2"></i>8. Rejistu Rezignasaun & Sesasaun Servisu</h6>
    @if(auth()->user()->isAdmin())
    <button type="button" class="btn btn-sm btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalAddRezignasaun">
        <i class="bi bi-plus-circle me-1"></i>Aumenta Rezignasaun
    </button>
    @endif
</div>

<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-light">
            <tr class="small text-uppercase">
                <th>Tipu Rezignasaun</th>
                <th>Data Pedidu</th>
                <th>Data Efeitu</th>
                <th>Númeru Despatxu</th>
                <th>Status</th>
                <th>Motivasaun</th>
                <th>Observasaun</th>
                @if(auth()->user()->isAdmin())
                <th style="width: 110px;" class="text-center">Asaun</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($funcionario->rezignasoes as $rez)
            <tr>
                <td class="fw-bold text-dark">{{ $rez->tipo_rezignasaun }}</td>
                <td>{{ $rez->data_pedidu ? $rez->data_pedidu->format('d/m/Y') : '-' }}</td>
                <td class="text-danger fw-semibold">{{ $rez->data_efeito ? $rez->data_efeito->format('d/m/Y') : '-' }}</td>
                <td><code>{{ $rez->no_despacho ?? '-' }}</code></td>
                <td><span class="badge {{ $rez->status_rezignasaun == 'Aprovadu' ? 'bg-success' : 'bg-warning text-dark' }}">{{ $rez->status_rezignasaun }}</span></td>
                <td>{{ $rez->motivu ?? '-' }}</td>
                <td><small class="text-muted">{{ $rez->obs ?? '-' }}</small></td>
                @if(auth()->user()->isAdmin())
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" data-bs-toggle="modal" data-bs-target="#modalEditRez{{ $rez->id }}" title="Hadi'a">
                        <i class="bi bi-pencil-square"></i>
                    </button>
                    @if(auth()->user()->isSuperAdmin())
                    <form action="{{ route('subforms.destroy', [$funcionario->id, 'rezignasaun', $rez->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Tebes atu hamoos rejistu rezignasaun ne\'e?');">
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
            <div class="modal fade" id="modalEditRez{{ $rez->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <form action="{{ route('subforms.update', [$funcionario->id, 'rezignasaun', $rez->id]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-content">
                            <div class="modal-header bg-danger text-white">
                                <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Hadi'a Rezignasaun</h6>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Tipu Rezignasaun <span class="text-danger">*</span></label>
                                        <select name="tipo_rezignasaun" class="form-select" required>
                                            @foreach(['Pedidu Rasik', 'Reforma / Pensaun', 'Demisaun / Rescisão', 'Falecimentu', 'Fim de Mandato', 'Seluk'] as $tr)
                                                <option value="{{ $tr }}" {{ $rez->tipo_rezignasaun == $tr ? 'selected' : '' }}>{{ $tr }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Status</label>
                                        <select name="status_rezignasaun" class="form-select">
                                            <option value="Prosesu" {{ $rez->status_rezignasaun == 'Prosesu' ? 'selected' : '' }}>Prosesu</option>
                                            <option value="Aprovadu" {{ $rez->status_rezignasaun == 'Aprovadu' ? 'selected' : '' }}>Aprovadu</option>
                                            <option value="Rejeitadu" {{ $rez->status_rezignasaun == 'Rejeitadu' ? 'selected' : '' }}>Rejeitadu</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Data Pedidu</label>
                                        <input type="date" name="data_pedidu" class="form-control" value="{{ $rez->data_pedidu ? $rez->data_pedidu->format('Y-m-d') : '' }}">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Data Efeitu</label>
                                        <input type="date" name="data_efeito" class="form-control" value="{{ $rez->data_efeito ? $rez->data_efeito->format('Y-m-d') : '' }}">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Númeru Despatxu</label>
                                    <input type="text" name="no_despacho" class="form-control" value="{{ $rez->no_despacho }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Motivasaun</label>
                                    <textarea name="motivu" class="form-control" rows="2">{{ $rez->motivu }}</textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Observasaun</label>
                                    <textarea name="obs" class="form-control" rows="2">{{ $rez->obs }}</textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                                <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-save me-1"></i>Atualiza</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            @endif
            @empty
            <tr>
                <td colspan="8" class="text-center py-4 text-muted">La iha rejistu rezignasaun ba funsionáriu ne'e.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Add Modal -->
@if(auth()->user()->isAdmin())
<div class="modal fade" id="modalAddRezignasaun" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('subforms.store', [$funcionario->id, 'rezignasaun']) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h6 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Aumenta Rejistu Rezignasaun</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Tipu Rezignasaun <span class="text-danger">*</span></label>
                            <select name="tipo_rezignasaun" class="form-select" required>
                                <option value="Pedidu Rasik">Pedidu Rasik</option>
                                <option value="Reforma / Pensaun">Reforma / Pensaun</option>
                                <option value="Demisaun / Rescisão">Demisaun / Rescisão</option>
                                <option value="Falecimentu">Falecimentu</option>
                                <option value="Fim de Mandato">Fim de Mandato</option>
                                <option value="Seluk">Seluk</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Status</label>
                            <select name="status_rezignasaun" class="form-select">
                                <option value="Prosesu" selected>Prosesu</option>
                                <option value="Aprovadu">Aprovadu</option>
                                <option value="Rejeitadu">Rejeitadu</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Data Pedidu</label>
                            <input type="date" name="data_pedidu" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Data Efeitu</label>
                            <input type="date" name="data_efeito" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Númeru Despatxu</label>
                        <input type="text" name="no_despacho" class="form-control" placeholder="Ex: Despacho No. ...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Motivasaun</label>
                        <textarea name="motivu" class="form-control" rows="2" placeholder="Motivu rezignasaun..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Observasaun</label>
                        <textarea name="obs" class="form-control" rows="2" placeholder="Nota adisionál..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-save me-1"></i>Rai Dadus</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif
