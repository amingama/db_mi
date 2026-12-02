<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="fw-bold text-dark mb-0"><i class="bi bi-file-earmark-medical text-primary me-2"></i>13. Funsaun, Kontratu & Regime Jurídiku</h6>
    @if(auth()->user()->isAdmin())
    <button type="button" class="btn btn-sm btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalAddFuncao">
        <i class="bi bi-plus-circle me-1"></i>Aumenta Funsaun / Kontratu Foun
    </button>
    @endif
</div>

<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-light">
            <tr class="small text-uppercase">
                <th>Númeru</th>
                <th>Alterasaun</th>
                <th>Relasaun Jurídiku</th>
                <th>Grau & Eskalaun</th>
                <th>Índise</th>
                <th>Suplementu ($)</th>
                <th>Data Hahú</th>
                <th>Data Remata</th>
                @if(auth()->user()->isAdmin())
                <th style="width: 110px;" class="text-center">Asaun</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($funcionario->funcoes as $fn)
            <tr>
                <td class="font-monospace small">{{ $fn->numero ?? '-' }}</td>
                <td><span class="badge bg-primary">{{ $fn->alteracao ?? '-' }}</span></td>
                <td><strong>{{ $fn->relasaun_juridiko ?? '-' }}</strong></td>
                <td>Grau {{ $fn->grau ?? '-' }} ({{ $fn->eskalaun ?? '-' }})</td>
                <td>{{ $fn->indice ?? '-' }}</td>
                <td class="text-end fw-semibold">${{ number_format($fn->suplementu, 2) }}</td>
                <td>{{ $fn->data_hahu ? $fn->data_hahu->format('d/m/Y') : '-' }}</td>
                <td>{{ $fn->data_remata ? $fn->data_remata->format('d/m/Y') : 'Permanente' }}</td>
                @if(auth()->user()->isAdmin())
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" data-bs-toggle="modal" data-bs-target="#modalEditFn{{ $fn->id }}" title="Hadi'a">
                        <i class="bi bi-pencil-square"></i>
                    </button>
                    @if(auth()->user()->isSuperAdmin())
                    <form action="{{ route('subforms.destroy', [$funcionario->id, 'funcao', $fn->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Tebes atu hamoos funsaun ne\'e?');">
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
            <div class="modal fade" id="modalEditFn{{ $fn->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <form action="{{ route('subforms.update', [$funcionario->id, 'funcao', $fn->id]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Hadi'a Funsaun & Kontratu</h6>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Alterasaun <span class="text-danger">*</span></label>
                                        <input type="text" name="alteracao" class="form-control" value="{{ $fn->alteracao }}" required>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Relasaun Jurídiku</label>
                                        <select name="relasaun_juridiko" class="form-select">
                                            @foreach(['Permanente', 'Termo Certo', 'Nomeação Política', 'Comissão de Serviço', 'Prestação de Serviço'] as $rj)
                                                <option value="{{ $rj }}" {{ $fn->relasaun_juridiko == $rj ? 'selected' : '' }}>{{ $rj }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-4">
                                        <label class="form-label small fw-bold">Grau</label>
                                        <input type="text" name="grau" class="form-control" value="{{ $fn->grau }}">
                                    </div>
                                    <div class="col-4">
                                        <label class="form-label small fw-bold">Eskalaun</label>
                                        <input type="text" name="eskalaun" class="form-control" value="{{ $fn->eskalaun }}">
                                    </div>
                                    <div class="col-4">
                                        <label class="form-label small fw-bold">Índise</label>
                                        <input type="text" name="indice" class="form-control" value="{{ $fn->indice }}">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Suplementu ($)</label>
                                    <input type="number" step="0.01" min="0" name="suplementu" class="form-control" value="{{ $fn->suplementu }}">
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Data Hahú</label>
                                        <input type="date" name="data_hahu" class="form-control" value="{{ $fn->data_hahu ? $fn->data_hahu->format('Y-m-d') : '' }}">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Data Remata</label>
                                        <input type="date" name="data_remata" class="form-control" value="{{ $fn->data_remata ? $fn->data_remata->format('Y-m-d') : '' }}">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Observasaun</label>
                                    <textarea name="obs" class="form-control" rows="2">{{ $fn->obs }}</textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                                <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-save me-1"></i>Atualiza</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            @endif
            @empty
            <tr>
                <td colspan="9" class="text-center py-4 text-muted">La iha rejistu funsaun ba funsionáriu ne'e.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Add Modal -->
@if(auth()->user()->isAdmin())
<div class="modal fade" id="modalAddFuncao" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('subforms.store', [$funcionario->id, 'funcao']) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h6 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Aumenta Funsaun & Kontratu Foun</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Alterasaun <span class="text-danger">*</span></label>
                            <input type="text" name="alteracao" class="form-control" placeholder="Contratação, Promoção..." required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Relasaun Jurídiku</label>
                            <select name="relasaun_juridiko" class="form-select">
                                <option value="Permanente" selected>Permanente</option>
                                <option value="Termo Certo">Termo Certo</option>
                                <option value="Nomeação Política">Nomeação Política</option>
                                <option value="Comissão de Serviço">Comissão de Serviço</option>
                                <option value="Prestação de Serviço">Prestação de Serviço</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-4">
                            <label class="form-label small fw-bold">Grau</label>
                            <input type="text" name="grau" class="form-control" value="{{ $funcionario->grau ?? 'A' }}">
                        </div>
                        <div class="col-4">
                            <label class="form-label small fw-bold">Eskalaun</label>
                            <input type="text" name="eskalaun" class="form-control" value="{{ $funcionario->escalao ?? '1' }}">
                        </div>
                        <div class="col-4">
                            <label class="form-label small fw-bold">Índise</label>
                            <input type="text" name="indice" class="form-control" placeholder="100">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Suplementu ($)</label>
                        <input type="number" step="0.01" min="0" name="suplementu" class="form-control" value="0.00">
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Data Hahú</label>
                            <input type="date" name="data_hahu" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Data Remata</label>
                            <input type="date" name="data_remata" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Observasaun</label>
                        <textarea name="obs" class="form-control" rows="2" placeholder="Nota adisionál..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-save me-1"></i>Rai Dadus</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif
