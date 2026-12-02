<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="fw-bold text-dark mb-0"><i class="bi bi-people-fill text-primary me-2"></i>1. Benefisiárius & Dadus Família</h6>
    @if(auth()->user()->isAdmin())
    <button type="button" class="btn btn-sm btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalAddBeneficiario">
        <i class="bi bi-plus-circle me-1"></i>Aumenta Benefisiáriu Foun
    </button>
    @endif

</div>

<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-light">
            <tr class="small text-uppercase">
                <th>Naran Kompletu</th>
                <th>Relasaun</th>
                <th>Jéneru</th>
                <th>Data Moris / Idade</th>
                <th>Dokumentu Identidade</th>
                <th>Observasaun</th>
                @if(auth()->user()->isAdmin())
                <th style="width: 110px;" class="text-center">Asaun</th>
                @endif

            </tr>
        </thead>
        <tbody>
            @forelse($funcionario->dadosFamilias as $fam)
            <tr>
                <td class="fw-bold text-dark">{{ $fam->nome_familia }}</td>
                <td><span class="badge bg-secondary">{{ $fam->relasaun_familia }}</span></td>
                <td>{{ $fam->sexo }}</td>
                <td>{{ $fam->data_moris ? $fam->data_moris->format('d/m/Y') : '-' }} ({{ $fam->idade ?? ($fam->data_moris ? $fam->data_moris->age : '-') }} anos)</td>
                <td><small>{{ $fam->tipo_documentos ?? 'Sertidaun' }}: <code>{{ $fam->numero_identidade ?? '-' }}</code></small></td>
                <td><small class="text-muted">{{ $fam->obs ?? '-' }}</small></td>
                @if(auth()->user()->isAdmin())
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" data-bs-toggle="modal" data-bs-target="#modalEditBeneficiario{{ $fam->id }}" title="Hadi'a">
                        <i class="bi bi-pencil-square"></i>
                    </button>
                    @if(auth()->user()->isSuperAdmin())
                    <form action="{{ route('subforms.destroy', [$funcionario->id, 'beneficiarios', $fam->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Tebes atu hamoos membru família ne\'e?');">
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
            <div class="modal fade" id="modalEditBeneficiario{{ $fam->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <form action="{{ route('subforms.update', [$funcionario->id, 'beneficiarios', $fam->id]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Hadi'a Benefisiáriu / Membru Família</h6>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Naran Membru Família <span class="text-danger">*</span></label>
                                    <input type="text" name="nome_familia" class="form-control" value="{{ $fam->nome_familia }}" required>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Relasaun Família <span class="text-danger">*</span></label>
                                        <select name="relasaun_familia" class="form-select" required>
                                            @foreach(['FEN', 'LAEN', 'OAN MANE', 'OAN FETO', 'AMAN', 'INAN', 'MAUN', 'BIN', 'ALIN', 'TIU', 'TIA', 'PRIMU', 'PRIMA', 'AVÓ MANE', 'AVÓ FETO', 'Seluk'] as $rel)
                                                <option value="{{ $rel }}" {{ $fam->relasaun_familia == $rel ? 'selected' : '' }}>{{ $rel }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Jéneru</label>
                                        <select name="sexo" class="form-select">
                                            <option value="FETO" {{ $fam->sexo == 'FETO' ? 'selected' : '' }}>Feto</option>
                                            <option value="MANE" {{ $fam->sexo == 'MANE' ? 'selected' : '' }}>Mane</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Data Moris</label>
                                        <input type="date" name="data_moris" class="form-control" value="{{ $fam->data_moris ? $fam->data_moris->format('Y-m-d') : '' }}" onchange="calculateBeneficiaryAge(this)" oninput="calculateBeneficiaryAge(this)">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Idade (Tinan) <span class="badge bg-secondary font-monospace">Auto</span></label>
                                        <div class="input-group">
                                            <input type="number" name="idade" class="form-control bg-light fw-bold text-primary" value="{{ $fam->idade ?? ($fam->data_moris ? $fam->data_moris->age : '') }}" placeholder="Auto" readonly tabindex="-1" style="cursor: not-allowed;">
                                            <span class="input-group-text bg-light text-muted">Tinan</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Tipu Dokumentu</label>
                                        <input type="text" name="tipo_documentos" class="form-control" value="{{ $fam->tipo_documentos }}" placeholder="Sertidaun RDTL">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Númeru Identidade</label>
                                        <input type="text" name="numero_identidade" class="form-control" value="{{ $fam->numero_identidade }}">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Observasaun</label>
                                    <textarea name="obs" class="form-control" rows="2">{{ $fam->obs }}</textarea>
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
                <td colspan="7" class="text-center py-4 text-muted">La iha rejistu benefisiáriu / membru família.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Add Modal -->
@if(auth()->user()->isAdmin())
<div class="modal fade" id="modalAddBeneficiario" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('subforms.store', [$funcionario->id, 'beneficiarios']) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h6 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Aumenta Benefisiáriu / Membru Família</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Naran Membru Família <span class="text-danger">*</span></label>
                        <input type="text" name="nome_familia" class="form-control" placeholder="Prenxé naran kompletu..." required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Relasaun Família <span class="text-danger">*</span></label>
                            <select name="relasaun_familia" class="form-select" required>
                                @foreach(['FEN', 'LAEN', 'OAN MANE', 'OAN FETO', 'AMAN', 'INAN', 'MAUN', 'BIN', 'ALIN', 'TIU', 'TIA', 'PRIMU', 'PRIMA', 'AVÓ MANE', 'AVÓ FETO', 'Seluk'] as $rel)
                                    <option value="{{ $rel }}">{{ $rel }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Jéneru</label>
                            <select name="sexo" class="form-select">
                                <option value="FETO">Feto</option>
                                <option value="MANE">Mane</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Data Moris</label>
                            <input type="date" name="data_moris" class="form-control" onchange="calculateBeneficiaryAge(this)" oninput="calculateBeneficiaryAge(this)">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Idade (Tinan) <span class="badge bg-secondary font-monospace">Auto</span></label>
                            <div class="input-group">
                                <input type="number" name="idade" class="form-control bg-light fw-bold text-primary" placeholder="Auto" readonly tabindex="-1" style="cursor: not-allowed;">
                                <span class="input-group-text bg-light text-muted">Tinan</span>
                            </div>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Tipu Dokumentu</label>
                            <input type="text" name="tipo_documentos" class="form-control" placeholder="Sertidaun RDTL">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Númeru Identidade</label>
                            <input type="text" name="numero_identidade" class="form-control" placeholder="Ex: 21/2010/9">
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

<script>
function calculateBeneficiaryAge(input) {
    if (!input || !input.value) return;
    const dob = new Date(input.value);
    if (isNaN(dob.getTime())) return;
    
    const today = new Date();
    let age = today.getFullYear() - dob.getFullYear();
    const m = today.getMonth() - dob.getMonth();
    if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
        age--;
    }
    
    if (age >= 0) {
        const form = input.closest('form');
        if (form) {
            const idadeInput = form.querySelector('input[name="idade"]');
            if (idadeInput) {
                idadeInput.value = age;
            }
        }
    }
}
</script>

