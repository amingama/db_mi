<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="fw-bold text-dark mb-0"><i class="bi bi-card-checklist text-primary me-2"></i>4. Karta Kondusaun (Driving License)</h6>
    @if(auth()->user()->isAdmin())
    <button type="button" class="btn btn-sm btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalAddCartaConducao">
        <i class="bi bi-plus-circle me-1"></i>Aumenta Karta Kondusaun
    </button>
    @endif
</div>

<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-light">
            <tr class="small text-uppercase">
                <th>Númeru Karta Kondusaun</th>
                <th>Klase de Kondusaun</th>
                <th>Data Validade</th>
                <th>Status</th>
                <th>Observasaun</th>
                @if(auth()->user()->isAdmin())
                <th style="width: 110px;" class="text-center">Asaun</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($funcionario->cartasConducao as $cc)
            <tr>
                <td class="font-monospace fw-bold text-primary">{{ $cc->numero_conducao }}</td>
                <td><span class="badge bg-secondary fs-6">{{ $cc->clase_conducao }}</span></td>
                <td>{{ $cc->data_validade ? $cc->data_validade->format('d/m/Y') : '-' }}</td>
                <td>
                    @if($cc->data_validade && $cc->data_validade->isPast())
                        <span class="badge bg-danger">Expirado / Liu Ona</span>
                    @else
                        <span class="badge bg-success">Válidu</span>
                    @endif
                </td>
                <td><small class="text-muted">{{ $cc->obs ?? '-' }}</small></td>
                @if(auth()->user()->isAdmin())
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" data-bs-toggle="modal" data-bs-target="#modalEditCarta{{ $cc->id }}" title="Hadi'a">
                        <i class="bi bi-pencil-square"></i>
                    </button>
                    @if(auth()->user()->isSuperAdmin())
                    <form action="{{ route('subforms.destroy', [$funcionario->id, 'carta_conducao', $cc->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Tebes atu hamoos karta kondusaun ne\'e?');">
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
            <div class="modal fade" id="modalEditCarta{{ $cc->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <form action="{{ route('subforms.update', [$funcionario->id, 'carta_conducao', $cc->id]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Hadi'a Karta Kondusaun</h6>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Númeru Karta Kondusaun <span class="text-danger">*</span></label>
                                    <input type="text" name="numero_conducao" class="form-control" value="{{ $cc->numero_conducao }}" required>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Klase Kondusaun <span class="text-danger">*</span></label>
                                        <select name="clase_conducao" class="form-select" required>
                                            @foreach(['A1', 'A2', 'B', 'C', 'D', 'Seluk'] as $kl)
                                                <option value="{{ $kl }}" {{ $cc->clase_conducao == $kl ? 'selected' : '' }}>Klase {{ $kl }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Data Validade</label>
                                        <input type="date" name="data_validade" class="form-control" value="{{ $cc->data_validade ? $cc->data_validade->format('Y-m-d') : '' }}">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Observasaun</label>
                                    <textarea name="obs" class="form-control" rows="2">{{ $cc->obs }}</textarea>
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
                <td colspan="6" class="text-center py-4 text-muted">La iha rejistu karta kondusaun ba funsionáriu ne'e.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Add Modal -->
@if(auth()->user()->isAdmin())
<div class="modal fade" id="modalAddCartaConducao" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('subforms.store', [$funcionario->id, 'carta_conducao']) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h6 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Aumenta Karta Kondusaun Foun</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Númeru Karta Kondusaun <span class="text-danger">*</span></label>
                        <input type="text" name="numero_conducao" class="form-control" placeholder="Ex: 12902/DNTT" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Klase Kondusaun <span class="text-danger">*</span></label>
                            <select name="clase_conducao" class="form-select" required>
                                <option value="A1">Klase A1</option>
                                <option value="A2" selected>Klase A2</option>
                                <option value="B">Klase B</option>
                                <option value="C">Klase C</option>
                                <option value="D">Klase D</option>
                                <option value="Seluk">Seluk</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Data Validade</label>
                            <input type="date" name="data_validade" class="form-control">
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
