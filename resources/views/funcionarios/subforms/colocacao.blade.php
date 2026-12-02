<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="fw-bold text-dark mb-0"><i class="bi bi-pin-map-fill text-primary me-2"></i>11. Istóriku Kolokasaun Servisu</h6>
    @if(auth()->user()->isAdmin())
    <button type="button" class="btn btn-sm btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalAddColocacao">
        <i class="bi bi-plus-circle me-1"></i>Aumenta Kolokasaun Foun
    </button>
    @endif
</div>

<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-light">
            <tr class="small text-uppercase">
                <th>Númeru</th>
                <th>Diresaun Jerál</th>
                <th>Diresaun Nasionál</th>
                <th>Departamentu</th>
                <th>Munisípiu Servisu</th>
                <th>Data Iniciu</th>
                <th>Observasaun</th>
                @if(auth()->user()->isAdmin())
                <th style="width: 110px;" class="text-center">Asaun</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($funcionario->colocacoes as $c)
            <tr>
                <td class="font-monospace small">{{ $c->numero ?? '-' }}</td>
                <td class="fw-bold text-dark">{{ $c->diresaun_geral ?? 'DNRH' }}</td>
                <td>{{ $c->diresaun_nacional ?? '-' }}</td>
                <td>{{ $c->departamento ?? '-' }}</td>
                <td><span class="badge bg-secondary">{{ $c->municipio_servisu ?? 'Díli' }}</span></td>
                <td>{{ $c->data_ministerio ? $c->data_ministerio->format('d/m/Y') : ($c->data_inicio ? \Carbon\Carbon::parse($c->data_inicio)->format('d/m/Y') : '-') }}</td>
                <td><small class="text-muted">{{ $c->obs ?? '-' }}</small></td>
                @if(auth()->user()->isAdmin())
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" data-bs-toggle="modal" data-bs-target="#modalEditCol{{ $c->id }}" title="Hadi'a">
                        <i class="bi bi-pencil-square"></i>
                    </button>
                    @if(auth()->user()->isSuperAdmin())
                    <form action="{{ route('subforms.destroy', [$funcionario->id, 'colocacao', $c->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Tebes atu hamoos kolokasaun ne\'e?');">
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
            <div class="modal fade" id="modalEditCol{{ $c->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <form action="{{ route('subforms.update', [$funcionario->id, 'colocacao', $c->id]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Hadi'a Kolokasaun</h6>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Diresaun Jerál</label>
                                    <input type="text" name="diresaun_geral" class="form-control" value="{{ $c->diresaun_geral }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Diresaun Nasionál</label>
                                    <input type="text" name="diresaun_nacional" class="form-control" value="{{ $c->diresaun_nacional }}">
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Departamentu</label>
                                        <input type="text" name="departamento" class="form-control" value="{{ $c->departamento }}">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Munisípiu Servisu</label>
                                        <input type="text" name="municipio_servisu" class="form-control" value="{{ $c->municipio_servisu }}">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Data Iniciu</label>
                                    <input type="date" name="data_ministerio" class="form-control" value="{{ $c->data_ministerio ? $c->data_ministerio->format('Y-m-d') : '' }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Observasaun</label>
                                    <textarea name="obs" class="form-control" rows="2">{{ $c->obs }}</textarea>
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
                <td colspan="8" class="text-center py-4 text-muted">La iha rejistu kolokasaun ba funsionáriu ne'e.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Add Modal -->
@if(auth()->user()->isAdmin())
<div class="modal fade" id="modalAddColocacao" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('subforms.store', [$funcionario->id, 'colocacao']) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h6 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Aumenta Kolokasaun Foun</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Diresaun Jerál</label>
                        <input type="text" name="diresaun_geral" class="form-control" placeholder="Ex: Direcção Geral de Administração e Finanças">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Diresaun Nasionál</label>
                        <input type="text" name="diresaun_nacional" class="form-control" placeholder="Ex: Direcção Nacional de Recursos Humanos">
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Departamentu</label>
                            <input type="text" name="departamento" class="form-control" placeholder="Ex: Dept. Pessoal">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Munisípiu Servisu</label>
                            <input type="text" name="municipio_servisu" class="form-control" value="Díli">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Data Iniciu</label>
                        <input type="date" name="data_ministerio" class="form-control" value="{{ date('Y-m-d') }}">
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
