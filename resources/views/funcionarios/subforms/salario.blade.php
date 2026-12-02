<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="fw-bold text-dark mb-0"><i class="bi bi-cash-stack text-success me-2"></i>6. Istóriku Saláriu & Vencimentu</h6>
    @if(auth()->user()->isAdmin())
    <button type="button" class="btn btn-sm btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalAddSalario">
        <i class="bi bi-plus-circle me-1"></i>Aumenta Istóriku Saláriu
    </button>
    @endif
</div>

<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-light">
            <tr class="small text-uppercase">
                <th>Tipu Saláriu</th>
                <th>Saláriu Baze ($)</th>
                <th>Venc. Cargo ($)</th>
                <th>Totál Saláriu ($)</th>
                <th>Data Efeitu</th>
                <th>Status</th>
                <th>Observasaun</th>
                @if(auth()->user()->isAdmin())
                <th style="width: 110px;" class="text-center">Asaun</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($funcionario->salarios as $sal)
            <tr>
                <td class="fw-bold text-dark">{{ $sal->tipo_salario }}</td>
                <td class="text-primary fw-semibold">${{ number_format($sal->salario_baze, 2) }}</td>
                <td>${{ number_format($sal->vencimento_cargo, 2) }}</td>
                <td class="text-success fw-bold">${{ number_format($sal->total_salario, 2) }}</td>
                <td>{{ $sal->data_efeito ? $sal->data_efeito->format('d/m/Y') : '-' }}</td>
                <td><span class="badge {{ $sal->status_salario == 'Ativu' ? 'bg-success' : 'bg-secondary' }}">{{ $sal->status_salario }}</span></td>
                <td><small class="text-muted">{{ $sal->obs ?? '-' }}</small></td>
                @if(auth()->user()->isAdmin())
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" data-bs-toggle="modal" data-bs-target="#modalEditSalario{{ $sal->id }}" title="Hadi'a">
                        <i class="bi bi-pencil-square"></i>
                    </button>
                    @if(auth()->user()->isSuperAdmin())
                    <form action="{{ route('subforms.destroy', [$funcionario->id, 'salario', $sal->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Tebes atu hamoos rejistu saláriu ne\'e?');">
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
            <div class="modal fade" id="modalEditSalario{{ $sal->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <form action="{{ route('subforms.update', [$funcionario->id, 'salario', $sal->id]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-content">
                            <div class="modal-header bg-success text-white">
                                <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Hadi'a Istóriku Saláriu</h6>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Tipu Saláriu <span class="text-danger">*</span></label>
                                        <select name="tipo_salario" class="form-select" required>
                                            @foreach(['Vencimento Mensal', 'Salário Base FP', 'Vencimento de Cargo', 'Subsídio Extra', 'Seluk'] as $ts)
                                                <option value="{{ $ts }}" {{ $sal->tipo_salario == $ts ? 'selected' : '' }}>{{ $ts }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Status</label>
                                        <select name="status_salario" class="form-select">
                                            <option value="Ativu" {{ $sal->status_salario == 'Ativu' ? 'selected' : '' }}>Ativu</option>
                                            <option value="Histórico" {{ $sal->status_salario == 'Histórico' ? 'selected' : '' }}>Histórico / Tuan</option>
                                            <option value="Pendente" {{ $sal->status_salario == 'Pendente' ? 'selected' : '' }}>Pendente</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Saláriu Baze ($) <span class="text-danger">*</span></label>
                                        <input type="number" step="0.01" min="0" name="salario_baze" class="form-control" value="{{ $sal->salario_baze }}" required>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Vencimentu Cargo ($)</label>
                                        <input type="number" step="0.01" min="0" name="vencimento_cargo" class="form-control" value="{{ $sal->vencimento_cargo }}">
                                    </div>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Totál Saláriu ($)</label>
                                        <input type="number" step="0.01" min="0" name="total_salario" class="form-control" value="{{ $sal->total_salario }}">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Data Efeitu</label>
                                        <input type="date" name="data_efeito" class="form-control" value="{{ $sal->data_efeito ? $sal->data_efeito->format('Y-m-d') : '' }}">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Observasaun</label>
                                    <textarea name="obs" class="form-control" rows="2">{{ $sal->obs }}</textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                                <button type="submit" class="btn btn-success btn-sm"><i class="bi bi-save me-1"></i>Atualiza</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            @endif
            @empty
            <tr>
                <td colspan="8" class="text-center py-4 text-muted">La iha rejistu istóriku saláriu ba funsionáriu ne'e.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Add Modal -->
@if(auth()->user()->isAdmin())
<div class="modal fade" id="modalAddSalario" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('subforms.store', [$funcionario->id, 'salario']) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h6 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Aumenta Istóriku Saláriu Foun</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Tipu Saláriu <span class="text-danger">*</span></label>
                            <select name="tipo_salario" class="form-select" required>
                                <option value="Vencimento Mensal">Vencimento Mensal</option>
                                <option value="Salário Base FP">Salário Base FP</option>
                                <option value="Vencimento de Cargo">Vencimento de Cargo</option>
                                <option value="Subsídio Extra">Subsídio Extra</option>
                                <option value="Seluk">Seluk</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Status</label>
                            <select name="status_salario" class="form-select">
                                <option value="Ativu" selected>Ativu</option>
                                <option value="Histórico">Histórico / Tuan</option>
                                <option value="Pendente">Pendente</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Saláriu Baze ($) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" name="salario_baze" class="form-control" value="{{ $funcionario->vencimento_salario ?? 0 }}" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Vencimentu Cargo ($)</label>
                            <input type="number" step="0.01" min="0" name="vencimento_cargo" class="form-control" value="{{ $funcionario->vencimento_cargo ?? 0 }}">
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Totál Saláriu ($)</label>
                            <input type="number" step="0.01" min="0" name="total_salario" class="form-control" value="{{ $funcionario->total_vencimento ?? 0 }}">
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
                    <button type="submit" class="btn btn-success btn-sm"><i class="bi bi-save me-1"></i>Rai Dadus</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif
