<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="fw-bold text-dark mb-0"><i class="bi bi-shield-slash-fill text-danger me-2"></i>5. Pena Disiplinár & Istóriku Negativu</h6>
    @if(auth()->user()->isAdmin())
    <button type="button" class="btn btn-sm btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalAddPena">
        <i class="bi bi-plus-circle me-1"></i>Aumenta Rejistu Disiplinár
    </button>
    @endif
</div>

<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-light">
            <tr class="small text-uppercase">
                <th>Tipu Pena</th>
                <th>Infrasaun / Kazu</th>
                <th>Númeru Despatxu</th>
                <th>Data Despatxu</th>
                <th>Períodu</th>
                <th>Status</th>
                <th>Observasaun</th>
                @if(auth()->user()->isAdmin())
                <th style="width: 110px;" class="text-center">Asaun</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($funcionario->penasDisciplinares as $pn)
            <tr>
                <td><span class="badge bg-danger">{{ $pn->tipo_pena }}</span></td>
                <td class="fw-bold text-dark">{{ $pn->infrasaun ?? '-' }}</td>
                <td><code>{{ $pn->no_despacho ?? '-' }}</code></td>
                <td>{{ $pn->data_despacho ? $pn->data_despacho->format('d/m/Y') : '-' }}</td>
                <td>
                    @if($pn->periodu_hahu)
                        {{ $pn->periodu_hahu->format('d/m/Y') }} to'o {{ $pn->periodu_remata ? $pn->periodu_remata->format('d/m/Y') : 'Agora' }}
                    @else
                        -
                    @endif
                </td>
                <td><span class="badge {{ $pn->status_pena == 'Ativu' ? 'bg-warning text-dark' : 'bg-secondary' }}">{{ $pn->status_pena }}</span></td>
                <td><small class="text-muted">{{ $pn->obs ?? '-' }}</small></td>
                @if(auth()->user()->isAdmin())
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" data-bs-toggle="modal" data-bs-target="#modalEditPena{{ $pn->id }}" title="Hadi'a">
                        <i class="bi bi-pencil-square"></i>
                    </button>
                    @if(auth()->user()->isSuperAdmin())
                    <form action="{{ route('subforms.destroy', [$funcionario->id, 'pena_disiplinar', $pn->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Tebes atu hamoos rejistu disiplinár ne\'e?');">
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
            <div class="modal fade" id="modalEditPena{{ $pn->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <form action="{{ route('subforms.update', [$funcionario->id, 'pena_disiplinar', $pn->id]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-content">
                            <div class="modal-header bg-danger text-white">
                                <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Hadi'a Pena Disiplinár</h6>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Tipu Pena <span class="text-danger">*</span></label>
                                        <select name="tipo_pena" class="form-select" required>
                                            @foreach(['Advertência', 'Repreensão Escrita', 'Suspensão de Funções', 'Multa / Desconto', 'Despromoção', 'Demissão / Rescisão', 'Seluk'] as $tp)
                                                <option value="{{ $tp }}" {{ $pn->tipo_pena == $tp ? 'selected' : '' }}>{{ $tp }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Status Pena</label>
                                        <select name="status_pena" class="form-select">
                                            <option value="Ativu" {{ $pn->status_pena == 'Ativu' ? 'selected' : '' }}>Ativu</option>
                                            <option value="Cumprido" {{ $pn->status_pena == 'Cumprido' ? 'selected' : '' }}>Cumprido / Remata</option>
                                            <option value="Cancelado" {{ $pn->status_pena == 'Cancelado' ? 'selected' : '' }}>Cancelado</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Infrasaun / Motivasaun</label>
                                    <input type="text" name="infrasaun" class="form-control" value="{{ $pn->infrasaun }}" placeholder="Motivu penalizasaun...">
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Númeru Despatxu</label>
                                        <input type="text" name="no_despacho" class="form-control" value="{{ $pn->no_despacho }}">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Data Despatxu</label>
                                        <input type="date" name="data_despacho" class="form-control" value="{{ $pn->data_despacho ? $pn->data_despacho->format('Y-m-d') : '' }}">
                                    </div>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Períodu Hahú</label>
                                        <input type="date" name="periodu_hahu" class="form-control" value="{{ $pn->periodu_hahu ? $pn->periodu_hahu->format('Y-m-d') : '' }}">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Períodu Remata</label>
                                        <input type="date" name="periodu_remata" class="form-control" value="{{ $pn->periodu_remata ? $pn->periodu_remata->format('Y-m-d') : '' }}">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Observasaun</label>
                                    <textarea name="obs" class="form-control" rows="2">{{ $pn->obs }}</textarea>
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
                <td colspan="8" class="text-center py-4 text-muted">La iha rejistu pena disiplinár ba funsionáriu ne'e.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Add Modal -->
@if(auth()->user()->isAdmin())
<div class="modal fade" id="modalAddPena" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('subforms.store', [$funcionario->id, 'pena_disiplinar']) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h6 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Aumenta Rejistu Disiplinár Foun</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Tipu Pena <span class="text-danger">*</span></label>
                            <select name="tipo_pena" class="form-select" required>
                                <option value="Advertência">Advertência</option>
                                <option value="Repreensão Escrita">Repreensão Escrita</option>
                                <option value="Suspensão de Funções">Suspensão de Funções</option>
                                <option value="Multa / Desconto">Multa / Desconto</option>
                                <option value="Despromoção">Despromoção</option>
                                <option value="Demissão / Rescisão">Demissão / Rescisão</option>
                                <option value="Seluk">Seluk</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Status Pena</label>
                            <select name="status_pena" class="form-select">
                                <option value="Ativu" selected>Ativu</option>
                                <option value="Cumprido">Cumprido / Remata</option>
                                <option value="Cancelado">Cancelado</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Infrasaun / Motivasaun</label>
                        <input type="text" name="infrasaun" class="form-control" placeholder="Motivu ka kazu...">
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Númeru Despatxu</label>
                            <input type="text" name="no_despacho" class="form-control" placeholder="Ex: Despacho No. 05/MI/2023">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Data Despatxu</label>
                            <input type="date" name="data_despacho" class="form-control">
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Períodu Hahú</label>
                            <input type="date" name="periodu_hahu" class="form-control">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Períodu Remata</label>
                            <input type="date" name="periodu_remata" class="form-control">
                        </div>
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
