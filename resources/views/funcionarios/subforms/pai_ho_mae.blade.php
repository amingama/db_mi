<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="fw-bold text-dark mb-0"><i class="bi bi-heart-pulse-fill text-danger me-2"></i>16. Dadus Pai ho Inan (Pai ho MÃE)</h6>
    @if(auth()->user()->isAdmin())
    <button type="button" class="btn btn-sm btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalAddPai">
        <i class="bi bi-plus-circle me-1"></i>Aumenta / Atualiza Dadus Inan-Aman
    </button>
    @endif
</div>

<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-light">
            <tr class="small text-uppercase">
                <th>Naran Aman (Pai)</th>
                <th>Estadu Aman</th>
                <th>Hela Fatin Aman</th>
                <th>Naran Inan (Mãe)</th>
                <th>Estadu Inan</th>
                <th>Hela Fatin Inan</th>
                <th>Observasaun</th>
                @if(auth()->user()->isAdmin())
                <th style="width: 110px;" class="text-center">Asaun</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($funcionario->pais as $pai)
            <tr>
                <td class="fw-bold text-dark"><i class="bi bi-person-fill text-primary me-1"></i>{{ $pai->naran_aman ?? '-' }}</td>
                <td><span class="badge {{ $pai->estado_moris_aman == 'Moris' ? 'bg-success' : 'bg-secondary' }}">{{ $pai->estado_moris_aman }}</span></td>
                <td>{{ $pai->hela_fatin_aman ?? '-' }}</td>
                <td class="fw-bold text-dark"><i class="bi bi-person-heart text-danger me-1"></i>{{ $pai->naran_inan ?? '-' }}</td>
                <td><span class="badge {{ $pai->estado_moris_inan == 'Moris' ? 'bg-success' : 'bg-secondary' }}">{{ $pai->estado_moris_inan }}</span></td>
                <td>{{ $pai->hela_fatin_inan ?? '-' }}</td>
                <td><small class="text-muted">{{ $pai->obs ?? '-' }}</small></td>
                @if(auth()->user()->isAdmin())
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" data-bs-toggle="modal" data-bs-target="#modalEditPai{{ $pai->id }}" title="Hadi'a">
                        <i class="bi bi-pencil-square"></i>
                    </button>
                    @if(auth()->user()->isSuperAdmin())
                    <form action="{{ route('subforms.destroy', [$funcionario->id, 'pai_ho_mae', $pai->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Tebes atu hamoos dadus inan-aman ne\'e?');">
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
            <div class="modal fade" id="modalEditPai{{ $pai->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <form action="{{ route('subforms.update', [$funcionario->id, 'pai_ho_mae', $pai->id]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-content">
                            <div class="modal-header bg-danger text-white">
                                <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Hadi'a Dadus Pai ho Inan</h6>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="card p-3 mb-3 bg-light border">
                                    <h6 class="fw-bold text-primary mb-2"><i class="bi bi-person-fill me-1"></i>Dadus Aman (Pai)</h6>
                                    <div class="mb-2">
                                        <label class="form-label small fw-bold">Naran Kompletu Aman</label>
                                        <input type="text" name="naran_aman" class="form-control" value="{{ $pai->naran_aman }}">
                                    </div>
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <label class="form-label small fw-bold">Estadu</label>
                                            <select name="estado_moris_aman" class="form-select">
                                                <option value="Moris" {{ $pai->estado_moris_aman == 'Moris' ? 'selected' : '' }}>Moris</option>
                                                <option value="Mate" {{ $pai->estado_moris_aman == 'Mate' ? 'selected' : '' }}>Mate (Falecido)</option>
                                            </select>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label small fw-bold">Hela Fatin</label>
                                            <input type="text" name="hela_fatin_aman" class="form-control" value="{{ $pai->hela_fatin_aman }}" placeholder="Ex: Baucau">
                                        </div>
                                    </div>
                                </div>

                                <div class="card p-3 mb-3 bg-light border">
                                    <h6 class="fw-bold text-danger mb-2"><i class="bi bi-person-heart me-1"></i>Dadus Inan (Mãe)</h6>
                                    <div class="mb-2">
                                        <label class="form-label small fw-bold">Naran Kompletu Inan</label>
                                        <input type="text" name="naran_inan" class="form-control" value="{{ $pai->naran_inan }}">
                                    </div>
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <label class="form-label small fw-bold">Estadu</label>
                                            <select name="estado_moris_inan" class="form-select">
                                                <option value="Moris" {{ $pai->estado_moris_inan == 'Moris' ? 'selected' : '' }}>Moris</option>
                                                <option value="Mate" {{ $pai->estado_moris_inan == 'Mate' ? 'selected' : '' }}>Mate (Falecida)</option>
                                            </select>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label small fw-bold">Hela Fatin</label>
                                            <input type="text" name="hela_fatin_inan" class="form-control" value="{{ $pai->hela_fatin_inan }}" placeholder="Ex: Dili">
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Observasaun</label>
                                    <textarea name="obs" class="form-control" rows="2">{{ $pai->obs }}</textarea>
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
                <td colspan="8" class="text-center py-4 text-muted">La iha rejistu dadus inan-aman ba funsionáriu ne'e.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Add Modal -->
@if(auth()->user()->isAdmin())
<div class="modal fade" id="modalAddPai" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('subforms.store', [$funcionario->id, 'pai_ho_mae']) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h6 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Aumenta Dadus Pai ho Inan</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="card p-3 mb-3 bg-light border">
                        <h6 class="fw-bold text-primary mb-2"><i class="bi bi-person-fill me-1"></i>Dadus Aman (Pai)</h6>
                        <div class="mb-2">
                            <label class="form-label small fw-bold">Naran Kompletu Aman</label>
                            <input type="text" name="naran_aman" class="form-control" placeholder="Naran aman...">
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label small fw-bold">Estadu</label>
                                <select name="estado_moris_aman" class="form-select">
                                    <option value="Moris" selected>Moris</option>
                                    <option value="Mate">Mate (Falecido)</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold">Hela Fatin</label>
                                <input type="text" name="hela_fatin_aman" class="form-control" placeholder="Ex: Baucau">
                            </div>
                        </div>
                    </div>

                    <div class="card p-3 mb-3 bg-light border">
                        <h6 class="fw-bold text-danger mb-2"><i class="bi bi-person-heart me-1"></i>Dadus Inan (Mãe)</h6>
                        <div class="mb-2">
                            <label class="form-label small fw-bold">Naran Kompletu Inan</label>
                            <input type="text" name="naran_inan" class="form-control" placeholder="Naran inan...">
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label small fw-bold">Estadu</label>
                                <select name="estado_moris_inan" class="form-select">
                                    <option value="Moris" selected>Moris</option>
                                    <option value="Mate">Mate (Falecida)</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold">Hela Fatin</label>
                                <input type="text" name="hela_fatin_inan" class="form-control" placeholder="Ex: Dili">
                            </div>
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
