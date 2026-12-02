<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="fw-bold text-dark mb-0"><i class="bi bi-clock-history text-info me-2"></i>15. Rejistu Lisensa (Leave / Ausência)</h6>
    @if(auth()->user()->isAdmin())
    <button type="button" class="btn btn-sm btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalAddLicenca">
        <i class="bi bi-plus-circle me-1"></i>Aumenta Lisensa Foun
    </button>
    @endif
</div>

<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-light">
            <tr class="small text-uppercase">
                <th>Tipu Lisensa</th>
                <th>Data Hahú</th>
                <th>Data Remata</th>
                <th>Durasaun</th>
                <th>Númeru Despatxu</th>
                <th>Status</th>
                <th>Observasaun</th>
                @if(auth()->user()->isAdmin())
                <th style="width: 110px;" class="text-center">Asaun</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($funcionario->licencas as $lic)
            <tr>
                <td class="fw-bold text-dark">{{ $lic->tipo_licenca }}</td>
                <td>{{ $lic->data_hahu ? $lic->data_hahu->format('d/m/Y') : '-' }}</td>
                <td>{{ $lic->data_remata ? $lic->data_remata->format('d/m/Y') : '-' }}</td>
                <td class="fw-bold text-center">{{ $lic->durasaun_dias }} dia(s)</td>
                <td><code>{{ $lic->no_despacho ?? '-' }}</code></td>
                <td><span class="badge {{ $lic->status_licenca == 'Aprovada' ? 'bg-success' : ($lic->status_licenca == 'Pendente' ? 'bg-warning text-dark' : 'bg-secondary') }}">{{ $lic->status_licenca }}</span></td>
                <td><small class="text-muted">{{ $lic->obs ?? '-' }}</small></td>
                @if(auth()->user()->isAdmin())
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" data-bs-toggle="modal" data-bs-target="#modalEditLic{{ $lic->id }}" title="Hadi'a">
                        <i class="bi bi-pencil-square"></i>
                    </button>
                    @if(auth()->user()->isSuperAdmin())
                    <form action="{{ route('subforms.destroy', [$funcionario->id, 'licenca', $lic->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Tebes atu hamoos rejistu lisensa ne\'e?');">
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
            <div class="modal fade" id="modalEditLic{{ $lic->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <form action="{{ route('subforms.update', [$funcionario->id, 'licenca', $lic->id]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-content">
                            <div class="modal-header bg-info text-white">
                                <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Hadi'a Lisensa</h6>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Tipu Lisensa <span class="text-danger">*</span></label>
                                        <select name="tipo_licenca" class="form-select" required>
                                            @foreach(['Licença Anual (Férias)', 'Licença Maternidade', 'Licença Paternidade', 'Licença por Doença', 'Licença de Casamento', 'Licença por Falecimento', 'Licença de Estudo', 'Licença Sem Vencimento', 'Seluk'] as $tl)
                                                <option value="{{ $tl }}" {{ $lic->tipo_licenca == $tl ? 'selected' : '' }}>{{ $tl }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Status Lisensa</label>
                                        <select name="status_licenca" class="form-select">
                                            <option value="Aprovada" {{ $lic->status_licenca == 'Aprovada' ? 'selected' : '' }}>Aprovada</option>
                                            <option value="Pendente" {{ $lic->status_licenca == 'Pendente' ? 'selected' : '' }}>Pendente</option>
                                            <option value="Gozada" {{ $lic->status_licenca == 'Gozada' ? 'selected' : '' }}>Gozada / Remata</option>
                                            <option value="Cancelada" {{ $lic->status_licenca == 'Cancelada' ? 'selected' : '' }}>Cancelada</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Data Hahú <span class="text-danger">*</span></label>
                                        <input type="date" name="data_hahu" class="form-control" value="{{ $lic->data_hahu ? $lic->data_hahu->format('Y-m-d') : '' }}" required>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Data Remata</label>
                                        <input type="date" name="data_remata" class="form-control" value="{{ $lic->data_remata ? $lic->data_remata->format('Y-m-d') : '' }}">
                                    </div>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Durasaun (Dias)</label>
                                        <input type="number" min="1" name="durasaun_dias" class="form-control" value="{{ $lic->durasaun_dias }}">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Númeru Despatxu</label>
                                        <input type="text" name="no_despacho" class="form-control" value="{{ $lic->no_despacho }}">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Observasaun</label>
                                    <textarea name="obs" class="form-control" rows="2">{{ $lic->obs }}</textarea>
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
                <td colspan="8" class="text-center py-4 text-muted">La iha rejistu lisensa ba funsionáriu ne'e.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Add Modal -->
@if(auth()->user()->isAdmin())
<div class="modal fade" id="modalAddLicenca" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('subforms.store', [$funcionario->id, 'licenca']) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h6 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Aumenta Lisensa Foun</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Tipu Lisensa <span class="text-danger">*</span></label>
                            <select name="tipo_licenca" class="form-select" required>
                                <option value="Licença Anual (Férias)" selected>Licença Anual (Férias)</option>
                                <option value="Licença Maternidade">Licença Maternidade</option>
                                <option value="Licença Paternidade">Licença Paternidade</option>
                                <option value="Licença por Doença">Licença por Doença</option>
                                <option value="Licença de Casamento">Licença de Casamento</option>
                                <option value="Licença por Falecimento">Licença por Falecimento</option>
                                <option value="Licença de Estudo">Licença de Estudo</option>
                                <option value="Licença Sem Vencimento">Licença Sem Vencimento</option>
                                <option value="Seluk">Seluk</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Status Lisensa</label>
                            <select name="status_licenca" class="form-select">
                                <option value="Aprovada" selected>Aprovada</option>
                                <option value="Pendente">Pendente</option>
                                <option value="Gozada">Gozada</option>
                                <option value="Cancelada">Cancelada</option>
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
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Durasaun (Dias)</label>
                            <input type="number" min="1" name="durasaun_dias" class="form-control" value="1">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Númeru Despatxu</label>
                            <input type="text" name="no_despacho" class="form-control" placeholder="Despacho No. ...">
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
