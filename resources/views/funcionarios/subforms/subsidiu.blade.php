<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="fw-bold text-dark mb-0"><i class="bi bi-gift-fill text-info me-2"></i>7. Istóriku Subsídiu</h6>
    @if(auth()->user()->isAdmin())
    <button type="button" class="btn btn-sm btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalAddSubsidiu">
        <i class="bi bi-plus-circle me-1"></i>Aumenta Subsídiu Foun
    </button>
    @endif
</div>

<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-light">
            <tr class="small text-uppercase">
                <th>Tipu Subsídiu</th>
                <th>Montante ($)</th>
                <th>Data Efeitu</th>
                <th>Status</th>
                <th>Observasaun</th>
                @if(auth()->user()->isAdmin())
                <th style="width: 110px;" class="text-center">Asaun</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($funcionario->subsidios as $sub)
            <tr>
                <td class="fw-bold text-dark">{{ $sub->tipo_subsidio }}</td>
                <td class="text-success fw-bold">${{ number_format($sub->montante, 2) }}</td>
                <td>{{ $sub->data_efeito ? $sub->data_efeito->format('d/m/Y') : '-' }}</td>
                <td><span class="badge {{ $sub->status_subsidio == 'Ativu' ? 'bg-success' : 'bg-secondary' }}">{{ $sub->status_subsidio }}</span></td>
                <td><small class="text-muted">{{ $sub->obs ?? '-' }}</small></td>
                @if(auth()->user()->isAdmin())
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" data-bs-toggle="modal" data-bs-target="#modalEditSub{{ $sub->id }}" title="Hadi'a">
                        <i class="bi bi-pencil-square"></i>
                    </button>
                    @if(auth()->user()->isSuperAdmin())
                    <form action="{{ route('subforms.destroy', [$funcionario->id, 'subsidiu', $sub->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Tebes atu hamoos subsídiu ne\'e?');">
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
            <div class="modal fade" id="modalEditSub{{ $sub->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <form action="{{ route('subforms.update', [$funcionario->id, 'subsidiu', $sub->id]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-content">
                            <div class="modal-header bg-info text-white">
                                <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Hadi'a Subsídiu</h6>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Tipu Subsídiu <span class="text-danger">*</span></label>
                                        <select name="tipo_subsidio" class="form-select" required>
                                            @foreach(['Subsídiu Transporte', 'Subsídiu Alimentasaun', 'Subsídiu Fen/Laen', 'Subsídiu ba Oan', 'Subsídiu Chefia', 'Subsídiu Risco', 'Subsídiu Área Remota', 'Seluk'] as $tsb)
                                                <option value="{{ $tsb }}" {{ $sub->tipo_subsidio == $tsb ? 'selected' : '' }}>{{ $tsb }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Montante ($) <span class="text-danger">*</span></label>
                                        <input type="number" step="0.01" min="0" name="montante" class="form-control" value="{{ $sub->montante }}" required>
                                    </div>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Status Subsídiu</label>
                                        <select name="status_subsidio" class="form-select">
                                            <option value="Ativu" {{ $sub->status_subsidio == 'Ativu' ? 'selected' : '' }}>Ativu</option>
                                            <option value="Remata" {{ $sub->status_subsidio == 'Remata' ? 'selected' : '' }}>Remata</option>
                                            <option value="Suspensaun" {{ $sub->status_subsidio == 'Suspensaun' ? 'selected' : '' }}>Suspensaun</option>
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Data Efeitu</label>
                                        <input type="date" name="data_efeito" class="form-control" value="{{ $sub->data_efeito ? $sub->data_efeito->format('Y-m-d') : '' }}">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Observasaun</label>
                                    <textarea name="obs" class="form-control" rows="2">{{ $sub->obs }}</textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                                <button type="submit" class="btn btn-info text-white btn-sm"><i class="bi bi-save me-1"></i>Atualiza</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            @endif
            @empty
            <tr>
                <td colspan="6" class="text-center py-4 text-muted">La iha rejistu subsídiu ba funsionáriu ne'e.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Add Modal -->
@if(auth()->user()->isAdmin())
<div class="modal fade" id="modalAddSubsidiu" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('subforms.store', [$funcionario->id, 'subsidiu']) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h6 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Aumenta Subsídiu Foun</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Tipu Subsídiu <span class="text-danger">*</span></label>
                            <select name="tipo_subsidio" class="form-select" required>
                                <option value="Subsídiu Transporte">Subsídiu Transporte</option>
                                <option value="Subsídiu Alimentasaun">Subsídiu Alimentasaun</option>
                                <option value="Subsídiu Fen/Laen">Subsídiu Fen/Laen</option>
                                <option value="Subsídiu ba Oan">Subsídiu ba Oan</option>
                                <option value="Subsídiu Chefia">Subsídiu Chefia</option>
                                <option value="Subsídiu Risco">Subsídiu Risco</option>
                                <option value="Subsídiu Área Remota">Subsídiu Área Remota</option>
                                <option value="Seluk">Seluk</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Montante ($) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" name="montante" class="form-control" placeholder="0.00" required>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Status Subsídiu</label>
                            <select name="status_subsidio" class="form-select">
                                <option value="Ativu" selected>Ativu</option>
                                <option value="Remata">Remata</option>
                                <option value="Suspensaun">Suspensaun</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Data Efeitu</label>
                            <input type="date" name="data_efeito" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Observasaun</label>
                        <textarea name="obs" class="form-control" rows="2" placeholder="Nota adisionál..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-info text-white btn-sm"><i class="bi bi-save me-1"></i>Rai Dadus</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif
