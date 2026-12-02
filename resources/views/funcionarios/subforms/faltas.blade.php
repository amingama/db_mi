<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="fw-bold text-dark mb-0"><i class="bi bi-calendar-x-fill text-danger me-2"></i>14. Rejistu Faltas</h6>
    @if(auth()->user()->isAdmin())
    <button type="button" class="btn btn-sm btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalAddFalta">
        <i class="bi bi-plus-circle me-1"></i>Aumenta Rejistu Falta
    </button>
    @endif
</div>

<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-light">
            <tr class="small text-uppercase">
                <th>Tipu Falta</th>
                <th>Data Hahú</th>
                <th>Data Remata</th>
                <th>Totál Dias</th>
                <th>Status Justifikasaun</th>
                <th>Motivu</th>
                <th>Observasaun</th>
                @if(auth()->user()->isAdmin())
                <th style="width: 110px;" class="text-center">Asaun</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($funcionario->faltas as $flt)
            <tr>
                <td><span class="badge {{ $flt->tipo_falta == 'Justificada' ? 'bg-success' : 'bg-danger' }}">{{ $flt->tipo_falta }}</span></td>
                <td>{{ $flt->data_hahu ? $flt->data_hahu->format('d/m/Y') : '-' }}</td>
                <td>{{ $flt->data_remata ? $flt->data_remata->format('d/m/Y') : '-' }}</td>
                <td class="fw-bold text-center">{{ $flt->total_dias }} dia(s)</td>
                <td><span class="badge {{ $flt->status_justifikasaun == 'Justifikadu' ? 'bg-success' : ($flt->status_justifikasaun == 'Pendente' ? 'bg-warning text-dark' : 'bg-danger') }}">{{ $flt->status_justifikasaun }}</span></td>
                <td>{{ $flt->motivu ?? '-' }}</td>
                <td><small class="text-muted">{{ $flt->obs ?? '-' }}</small></td>
                @if(auth()->user()->isAdmin())
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" data-bs-toggle="modal" data-bs-target="#modalEditFlt{{ $flt->id }}" title="Hadi'a">
                        <i class="bi bi-pencil-square"></i>
                    </button>
                    @if(auth()->user()->isSuperAdmin())
                    <form action="{{ route('subforms.destroy', [$funcionario->id, 'faltas', $flt->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Tebes atu hamoos rejistu falta ne\'e?');">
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
            <div class="modal fade" id="modalEditFlt{{ $flt->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <form action="{{ route('subforms.update', [$funcionario->id, 'faltas', $flt->id]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-content">
                            <div class="modal-header bg-danger text-white">
                                <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Hadi'a Rejistu Falta</h6>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Tipu Falta <span class="text-danger">*</span></label>
                                        <select name="tipo_falta" class="form-select" required>
                                            <option value="Justificada" {{ $flt->tipo_falta == 'Justificada' ? 'selected' : '' }}>Justificada</option>
                                            <option value="Injustificada" {{ $flt->tipo_falta == 'Injustificada' ? 'selected' : '' }}>Injustificada</option>
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Status Justifikasaun</label>
                                        <select name="status_justifikasaun" class="form-select">
                                            <option value="Justifikadu" {{ $flt->status_justifikasaun == 'Justifikadu' ? 'selected' : '' }}>Justifikadu</option>
                                            <option value="La Justifikadu" {{ $flt->status_justifikasaun == 'La Justifikadu' ? 'selected' : '' }}>La Justifikadu</option>
                                            <option value="Pendente" {{ $flt->status_justifikasaun == 'Pendente' ? 'selected' : '' }}>Pendente</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Data Hahú <span class="text-danger">*</span></label>
                                        <input type="date" name="data_hahu" class="form-control" value="{{ $flt->data_hahu ? $flt->data_hahu->format('Y-m-d') : '' }}" required>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Data Remata</label>
                                        <input type="date" name="data_remata" class="form-control" value="{{ $flt->data_remata ? $flt->data_remata->format('Y-m-d') : '' }}">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Totál Dias</label>
                                    <input type="number" min="1" name="total_dias" class="form-control" value="{{ $flt->total_dias }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Motivasaun</label>
                                    <textarea name="motivu" class="form-control" rows="2">{{ $flt->motivu }}</textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Observasaun</label>
                                    <textarea name="obs" class="form-control" rows="2">{{ $flt->obs }}</textarea>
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
                <td colspan="8" class="text-center py-4 text-muted">La iha rejistu falta ba funsionáriu ne'e.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Add Modal -->
@if(auth()->user()->isAdmin())
<div class="modal fade" id="modalAddFalta" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('subforms.store', [$funcionario->id, 'faltas']) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h6 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Aumenta Rejistu Falta</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Tipu Falta <span class="text-danger">*</span></label>
                            <select name="tipo_falta" class="form-select" required>
                                <option value="Injustificada" selected>Injustificada</option>
                                <option value="Justificada">Justificada</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Status Justifikasaun</label>
                            <select name="status_justifikasaun" class="form-select">
                                <option value="Pendente" selected>Pendente</option>
                                <option value="Justifikadu">Justifikadu</option>
                                <option value="La Justifikadu">La Justifikadu</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Data Hahú <span class="text-danger">*</span></label>
                            <input type="date" name="data_hahu" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Data Remata</label>
                            <input type="date" name="data_remata" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Totál Dias</label>
                        <input type="number" min="1" name="total_dias" class="form-control" value="1">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Motivasaun</label>
                        <textarea name="motivu" class="form-control" rows="2" placeholder="Motivu falta..."></textarea>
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
