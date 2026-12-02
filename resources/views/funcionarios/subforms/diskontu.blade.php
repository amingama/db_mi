<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="fw-bold text-dark mb-0"><i class="bi bi-dash-circle-fill text-warning me-2"></i>9. Istóriku Diskontu</h6>
    @if(auth()->user()->isAdmin())
    <button type="button" class="btn btn-sm btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalAddDiskontu">
        <i class="bi bi-plus-circle me-1"></i>Aumenta Diskontu Foun
    </button>
    @endif
</div>

<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-light">
            <tr class="small text-uppercase">
                <th>Tipu Diskontu</th>
                <th>Montante ($)</th>
                <th>Períodu Hahú</th>
                <th>Períodu Remata</th>
                <th>Status</th>
                <th>Observasaun</th>
                @if(auth()->user()->isAdmin())
                <th style="width: 110px;" class="text-center">Asaun</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($funcionario->diskontus as $dsk)
            <tr>
                <td class="fw-bold text-dark">{{ $dsk->tipo_diskontu }}</td>
                <td class="text-danger fw-bold">-${{ number_format($dsk->montante, 2) }}</td>
                <td>{{ $dsk->data_hahu ? $dsk->data_hahu->format('d/m/Y') : '-' }}</td>
                <td>{{ $dsk->data_remata ? $dsk->data_remata->format('d/m/Y') : '-' }}</td>
                <td><span class="badge {{ $dsk->status_diskontu == 'Ativu' ? 'bg-danger' : 'bg-secondary' }}">{{ $dsk->status_diskontu }}</span></td>
                <td><small class="text-muted">{{ $dsk->obs ?? '-' }}</small></td>
                @if(auth()->user()->isAdmin())
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" data-bs-toggle="modal" data-bs-target="#modalEditDsk{{ $dsk->id }}" title="Hadi'a">
                        <i class="bi bi-pencil-square"></i>
                    </button>
                    @if(auth()->user()->isSuperAdmin())
                    <form action="{{ route('subforms.destroy', [$funcionario->id, 'diskontu', $dsk->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Tebes atu hamoos diskontu ne\'e?');">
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
            <div class="modal fade" id="modalEditDsk{{ $dsk->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <form action="{{ route('subforms.update', [$funcionario->id, 'diskontu', $dsk->id]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-content">
                            <div class="modal-header bg-warning text-dark">
                                <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Hadi'a Diskontu</h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Tipu Diskontu <span class="text-danger">*</span></label>
                                        <select name="tipo_diskontu" class="form-select" required>
                                            @foreach(['Seguransa Sosiál (4%)', 'Taca Rendimentu (10%)', 'Empréstimo Banku', 'Adiantamento Saláriu', 'Faltas Injustifikadas', 'Pena Multa', 'Seluk'] as $td)
                                                <option value="{{ $td }}" {{ $dsk->tipo_diskontu == $td ? 'selected' : '' }}>{{ $td }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Montante ($) <span class="text-danger">*</span></label>
                                        <input type="number" step="0.01" min="0" name="montante" class="form-control" value="{{ $dsk->montante }}" required>
                                    </div>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Períodu Hahú</label>
                                        <input type="date" name="data_hahu" class="form-control" value="{{ $dsk->data_hahu ? $dsk->data_hahu->format('Y-m-d') : '' }}">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Períodu Remata</label>
                                        <input type="date" name="data_remata" class="form-control" value="{{ $dsk->data_remata ? $dsk->data_remata->format('Y-m-d') : '' }}">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Status Diskontu</label>
                                    <select name="status_diskontu" class="form-select">
                                        <option value="Ativu" {{ $dsk->status_diskontu == 'Ativu' ? 'selected' : '' }}>Ativu</option>
                                        <option value="Remata" {{ $dsk->status_diskontu == 'Remata' ? 'selected' : '' }}>Remata</option>
                                        <option value="Prosesu" {{ $dsk->status_diskontu == 'Prosesu' ? 'selected' : '' }}>Prosesu</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Observasaun</label>
                                    <textarea name="obs" class="form-control" rows="2">{{ $dsk->obs }}</textarea>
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
                <td colspan="7" class="text-center py-4 text-muted">La iha rejistu diskontu ba funsionáriu ne'e.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Add Modal -->
@if(auth()->user()->isAdmin())
<div class="modal fade" id="modalAddDiskontu" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('subforms.store', [$funcionario->id, 'diskontu']) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h6 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Aumenta Diskontu Foun</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Tipu Diskontu <span class="text-danger">*</span></label>
                            <select name="tipo_diskontu" class="form-select" required>
                                <option value="Seguransa Sosiál (4%)">Seguransa Sosiál (4%)</option>
                                <option value="Taca Rendimentu (10%)">Taca Rendimentu (10%)</option>
                                <option value="Empréstimo Banku">Empréstimo Banku</option>
                                <option value="Adiantamento Saláriu">Adiantamento Saláriu</option>
                                <option value="Faltas Injustifikadas">Faltas Injustifikadas</option>
                                <option value="Pena Multa">Pena Multa</option>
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
                            <label class="form-label small fw-bold">Períodu Hahú</label>
                            <input type="date" name="data_hahu" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Períodu Remata</label>
                            <input type="date" name="data_remata" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Status Diskontu</label>
                        <select name="status_diskontu" class="form-select">
                            <option value="Ativu" selected>Ativu</option>
                            <option value="Remata">Remata</option>
                            <option value="Prosesu">Prosesu</option>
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
