<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="fw-bold text-dark mb-0"><i class="bi bi-mortarboard me-2 text-primary"></i>3. Habilitasaun Literária Detallu</h6>
    @if(auth()->user()->isAdmin())
    <button type="button" class="btn btn-sm btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalAddHabilitacao">
        <i class="bi bi-plus-circle me-1"></i>Aumenta Nivel Estudu Foun
    </button>
    @endif
</div>

<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-light">
            <tr class="small text-uppercase">
                <th>Nivel Estudu</th>
                <th>Naran Eskola / Universidade</th>
                <th>Fatin Eskola</th>
                <th>Espesialidade</th>
                <th>Períodu (Hahú - Remata)</th>
                <th>Grau / Títlu</th>
                <th>Observasaun</th>
                @if(auth()->user()->isAdmin())
                <th style="width: 110px;" class="text-center">Asaun</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($funcionario->habilitacoes as $hab)
            <tr>
                <td><span class="badge bg-primary">{{ $hab->nivel_estudu }}</span></td>
                <td class="fw-bold text-dark">{{ $hab->naran_escola }}</td>
                <td>{{ $hab->fatin_escola ?? '-' }}</td>
                <td>{{ $hab->spesialidade ?? '-' }}</td>
                <td>{{ $hab->ano_hahu ?? '-' }} - {{ $hab->ano_remata ?? '-' }}</td>
                <td><span class="badge bg-light text-dark border">{{ $hab->grau_akademiku ?? '-' }}</span></td>
                <td><small class="text-muted">{{ $hab->obs ?? '-' }}</small></td>
                @if(auth()->user()->isAdmin())
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" data-bs-toggle="modal" data-bs-target="#modalEditHab{{ $hab->id }}" title="Hadi'a">
                        <i class="bi bi-pencil-square"></i>
                    </button>
                    @if(auth()->user()->isSuperAdmin())
                    <form action="{{ route('subforms.destroy', [$funcionario->id, 'habilitacao', $hab->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Tebes atu hamoos rejistu estudu ne\'e?');">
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
            <div class="modal fade" id="modalEditHab{{ $hab->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <form action="{{ route('subforms.update', [$funcionario->id, 'habilitacao', $hab->id]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Hadi'a Habilitasaun Literária</h6>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Nivel Estudu <span class="text-danger">*</span></label>
                                    <select name="nivel_estudu" class="form-select" required>
                                        @foreach(['Ensino Primário', 'Ensino Pré-Secundário', 'Ensino Secundário', 'Diploma / Certificado', 'Ensino Superior / Licenciatura', 'Mestrado (S2)', 'Doutoramento (S3)', 'Seluk'] as $nv)
                                            <option value="{{ $nv }}" {{ $hab->nivel_estudu == $nv ? 'selected' : '' }}>{{ $nv }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Naran Eskola / Universidade <span class="text-danger">*</span></label>
                                    <input type="text" name="naran_escola" class="form-control" value="{{ $hab->naran_escola }}" required>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Fatin / Sidade</label>
                                        <input type="text" name="fatin_escola" class="form-control" value="{{ $hab->fatin_escola }}">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Espesialidade / Área</label>
                                        <input type="text" name="spesialidade" class="form-control" value="{{ $hab->spesialidade }}">
                                    </div>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Tinan Hahú</label>
                                        <input type="text" name="ano_hahu" class="form-control" value="{{ $hab->ano_hahu }}" placeholder="Ex: 2012">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Tinan Remata</label>
                                        <input type="text" name="ano_remata" class="form-control" value="{{ $hab->ano_remata }}" placeholder="Ex: 2016">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Grau / Títlu Rejistadu</label>
                                    <input type="text" name="grau_akademiku" class="form-control" value="{{ $hab->grau_akademiku }}" placeholder="Ex: Licenciatura, Diploma III">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Observasaun</label>
                                    <textarea name="obs" class="form-control" rows="2">{{ $hab->obs }}</textarea>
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
                <td colspan="8" class="text-center py-4 text-muted">La iha rejistu habilitasaun literária detallu.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Add Modal -->
@if(auth()->user()->isAdmin())
<div class="modal fade" id="modalAddHabilitacao" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('subforms.store', [$funcionario->id, 'habilitacao']) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h6 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Aumenta Nivel Estudu Foun</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nivel Estudu <span class="text-danger">*</span></label>
                        <select name="nivel_estudu" class="form-select" required>
                            @foreach(['Ensino Primário', 'Ensino Pré-Secundário', 'Ensino Secundário', 'Diploma / Certificado', 'Ensino Superior / Licenciatura', 'Mestrado (S2)', 'Doutoramento (S3)', 'Seluk'] as $nv)
                                <option value="{{ $nv }}">{{ $nv }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Naran Eskola / Universidade <span class="text-danger">*</span></label>
                        <input type="text" name="naran_escola" class="form-control" placeholder="Ex: UNPAZ, SMAN 02 Dili..." required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Fatin / Sidade</label>
                            <input type="text" name="fatin_escola" class="form-control" placeholder="Ex: Dili, Baucau">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Espesialidade / Área</label>
                            <input type="text" name="spesialidade" class="form-control" placeholder="Ex: Administrasaun, Ekonomi">
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Tinan Hahú</label>
                            <input type="text" name="ano_hahu" class="form-control" placeholder="Ex: 2012">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Tinan Remata</label>
                            <input type="text" name="ano_remata" class="form-control" placeholder="Ex: 2016">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Grau / Títlu Rejistadu</label>
                        <input type="text" name="grau_akademiku" class="form-control" placeholder="Ex: Licenciatura (S1), Diploma">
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
