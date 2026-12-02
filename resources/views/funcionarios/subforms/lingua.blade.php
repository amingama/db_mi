<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="fw-bold text-dark mb-0"><i class="bi bi-translate text-primary me-2"></i>2. Koñesimentu Língua</h6>
    @if(auth()->user()->isAdmin())
    <button type="button" class="btn btn-sm btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalAddLingua">
        <i class="bi bi-plus-circle me-1"></i>Aumenta / Atualiza Língua
    </button>
    @endif
</div>

<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-light">
            <tr class="small text-uppercase">
                <th>Língua</th>
                <th>Lee (Reading)</th>
                <th>Hakerek (Writing)</th>
                <th>Ko'alia (Speaking)</th>
                <th>Observasaun</th>
                @if(auth()->user()->isAdmin())
                <th style="width: 110px;" class="text-center">Asaun</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($funcionario->linguas as $lng)
            <tr>
                <td class="fw-bold text-primary"><i class="bi bi-chat-dots-fill me-1"></i>Tetum</td>
                <td><span class="badge bg-success">{{ $lng->tetum_lee ?? 'DIAK' }}</span></td>
                <td><span class="badge bg-success">{{ $lng->tetum_hakerek ?? 'DIAK' }}</span></td>
                <td><span class="badge bg-success">{{ $lng->tetum_koalia ?? 'DIAK' }}</span></td>
                <td rowspan="4" class="align-middle"><small class="text-muted">{{ $lng->obs ?? '-' }}</small></td>
                @if(auth()->user()->isAdmin())
                <td rowspan="4" class="text-center align-middle">
                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" data-bs-toggle="modal" data-bs-target="#modalEditLingua{{ $lng->id }}" title="Hadi'a">
                        <i class="bi bi-pencil-square"></i>
                    </button>
                    @if(auth()->user()->isSuperAdmin())
                    <form action="{{ route('subforms.destroy', [$funcionario->id, 'lingua', $lng->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Tebes atu hamoos rejistu língua ne\'e?');">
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
            <tr>
                <td class="fw-bold text-dark"><i class="bi bi-chat-dots-fill me-1 text-danger"></i>Bahasa Indonesia</td>
                <td><span class="badge bg-info text-dark">{{ $lng->bahasa_lee ?? 'DIAK' }}</span></td>
                <td><span class="badge bg-info text-dark">{{ $lng->bahasa_hakerek ?? 'DIAK' }}</span></td>
                <td><span class="badge bg-info text-dark">{{ $lng->bahasa_koalia ?? 'DIAK' }}</span></td>
            </tr>
            <tr>
                <td class="fw-bold text-dark"><i class="bi bi-chat-dots-fill me-1 text-success"></i>Português</td>
                <td><span class="badge bg-warning text-dark">{{ $lng->portugues_lee ?? 'MÉDIA' }}</span></td>
                <td><span class="badge bg-warning text-dark">{{ $lng->portugues_hakerek ?? 'MÉDIA' }}</span></td>
                <td><span class="badge bg-warning text-dark">{{ $lng->portugues_koalia ?? 'MÉDIA' }}</span></td>
            </tr>
            <tr>
                <td class="fw-bold text-dark"><i class="bi bi-chat-dots-fill me-1 text-primary"></i>Inglês</td>
                <td><span class="badge bg-secondary">{{ $lng->ingles_lee ?? 'MÉDIA' }}</span></td>
                <td><span class="badge bg-secondary">{{ $lng->ingles_hakerek ?? 'MÉDIA' }}</span></td>
                <td><span class="badge bg-secondary">{{ $lng->ingles_koalia ?? 'MÉDIA' }}</span></td>
            </tr>

            <!-- Edit Modal -->
            @if(auth()->user()->isAdmin())
            <div class="modal fade" id="modalEditLingua{{ $lng->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <form action="{{ route('subforms.update', [$funcionario->id, 'lingua', $lng->id]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Hadi'a Nivel Koñesimentu Língua</h6>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                @php $levels = ['EXELENTE', 'DIAK', 'MÉDIA', 'BÁZIKU', 'LA HATENE']; @endphp
                                <div class="card p-3 mb-3 bg-light border">
                                    <h6 class="fw-bold text-primary mb-2">1. Lian Tetun</h6>
                                    <div class="row g-2">
                                        <div class="col-4">
                                            <label class="form-label small">Lee</label>
                                            <select name="tetum_lee" class="form-select">
                                                @foreach($levels as $lv)<option value="{{ $lv }}" {{ $lng->tetum_lee == $lv ? 'selected' : '' }}>{{ $lv }}</option>@endforeach
                                            </select>
                                        </div>
                                        <div class="col-4">
                                            <label class="form-label small">Hakerek</label>
                                            <select name="tetum_hakerek" class="form-select">
                                                @foreach($levels as $lv)<option value="{{ $lv }}" {{ $lng->tetum_hakerek == $lv ? 'selected' : '' }}>{{ $lv }}</option>@endforeach
                                            </select>
                                        </div>
                                        <div class="col-4">
                                            <label class="form-label small">Ko'alia</label>
                                            <select name="tetum_koalia" class="form-select">
                                                @foreach($levels as $lv)<option value="{{ $lv }}" {{ $lng->tetum_koalia == $lv ? 'selected' : '' }}>{{ $lv }}</option>@endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="card p-3 mb-3 bg-light border">
                                    <h6 class="fw-bold text-danger mb-2">2. Bahasa Indonesia</h6>
                                    <div class="row g-2">
                                        <div class="col-4">
                                            <label class="form-label small">Lee</label>
                                            <select name="bahasa_lee" class="form-select">
                                                @foreach($levels as $lv)<option value="{{ $lv }}" {{ $lng->bahasa_lee == $lv ? 'selected' : '' }}>{{ $lv }}</option>@endforeach
                                            </select>
                                        </div>
                                        <div class="col-4">
                                            <label class="form-label small">Hakerek</label>
                                            <select name="bahasa_hakerek" class="form-select">
                                                @foreach($levels as $lv)<option value="{{ $lv }}" {{ $lng->bahasa_hakerek == $lv ? 'selected' : '' }}>{{ $lv }}</option>@endforeach
                                            </select>
                                        </div>
                                        <div class="col-4">
                                            <label class="form-label small">Ko'alia</label>
                                            <select name="bahasa_koalia" class="form-select">
                                                @foreach($levels as $lv)<option value="{{ $lv }}" {{ $lng->bahasa_koalia == $lv ? 'selected' : '' }}>{{ $lv }}</option>@endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="card p-3 mb-3 bg-light border">
                                    <h6 class="fw-bold text-success mb-2">3. Lian Português</h6>
                                    <div class="row g-2">
                                        <div class="col-4">
                                            <label class="form-label small">Lee</label>
                                            <select name="portugues_lee" class="form-select">
                                                @foreach($levels as $lv)<option value="{{ $lv }}" {{ $lng->portugues_lee == $lv ? 'selected' : '' }}>{{ $lv }}</option>@endforeach
                                            </select>
                                        </div>
                                        <div class="col-4">
                                            <label class="form-label small">Hakerek</label>
                                            <select name="portugues_hakerek" class="form-select">
                                                @foreach($levels as $lv)<option value="{{ $lv }}" {{ $lng->portugues_hakerek == $lv ? 'selected' : '' }}>{{ $lv }}</option>@endforeach
                                            </select>
                                        </div>
                                        <div class="col-4">
                                            <label class="form-label small">Ko'alia</label>
                                            <select name="portugues_koalia" class="form-select">
                                                @foreach($levels as $lv)<option value="{{ $lv }}" {{ $lng->portugues_koalia == $lv ? 'selected' : '' }}>{{ $lv }}</option>@endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="card p-3 mb-3 bg-light border">
                                    <h6 class="fw-bold text-primary mb-2">4. Lian Inglês</h6>
                                    <div class="row g-2">
                                        <div class="col-4">
                                            <label class="form-label small">Lee</label>
                                            <select name="ingles_lee" class="form-select">
                                                @foreach($levels as $lv)<option value="{{ $lv }}" {{ $lng->ingles_lee == $lv ? 'selected' : '' }}>{{ $lv }}</option>@endforeach
                                            </select>
                                        </div>
                                        <div class="col-4">
                                            <label class="form-label small">Hakerek</label>
                                            <select name="ingles_hakerek" class="form-select">
                                                @foreach($levels as $lv)<option value="{{ $lv }}" {{ $lng->ingles_hakerek == $lv ? 'selected' : '' }}>{{ $lv }}</option>@endforeach
                                            </select>
                                        </div>
                                        <div class="col-4">
                                            <label class="form-label small">Ko'alia</label>
                                            <select name="ingles_koalia" class="form-select">
                                                @foreach($levels as $lv)<option value="{{ $lv }}" {{ $lng->ingles_koalia == $lv ? 'selected' : '' }}>{{ $lv }}</option>@endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Observasaun</label>
                                    <textarea name="obs" class="form-control" rows="2">{{ $lng->obs }}</textarea>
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
                <td colspan="6" class="text-center py-4 text-muted">La iha rejistu koñesimentu língua.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Add Modal -->
@if(auth()->user()->isAdmin())
<div class="modal fade" id="modalAddLingua" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('subforms.store', [$funcionario->id, 'lingua']) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h6 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Rejistu Koñesimentu Língua</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @php $levels = ['EXELENTE', 'DIAK', 'MÉDIA', 'BÁZIKU', 'LA HATENE']; @endphp
                    <div class="card p-3 mb-3 bg-light border">
                        <h6 class="fw-bold text-primary mb-2">1. Lian Tetun</h6>
                        <div class="row g-2">
                            <div class="col-4">
                                <label class="form-label small">Lee</label>
                                <select name="tetum_lee" class="form-select">@foreach($levels as $lv)<option value="{{ $lv }}" {{ $lv == 'EXELENTE' ? 'selected' : '' }}>{{ $lv }}</option>@endforeach</select>
                            </div>
                            <div class="col-4">
                                <label class="form-label small">Hakerek</label>
                                <select name="tetum_hakerek" class="form-select">@foreach($levels as $lv)<option value="{{ $lv }}" {{ $lv == 'EXELENTE' ? 'selected' : '' }}>{{ $lv }}</option>@endforeach</select>
                            </div>
                            <div class="col-4">
                                <label class="form-label small">Ko'alia</label>
                                <select name="tetum_koalia" class="form-select">@foreach($levels as $lv)<option value="{{ $lv }}" {{ $lv == 'EXELENTE' ? 'selected' : '' }}>{{ $lv }}</option>@endforeach</select>
                            </div>
                        </div>
                    </div>

                    <div class="card p-3 mb-3 bg-light border">
                        <h6 class="fw-bold text-danger mb-2">2. Bahasa Indonesia</h6>
                        <div class="row g-2">
                            <div class="col-4">
                                <label class="form-label small">Lee</label>
                                <select name="bahasa_lee" class="form-select">@foreach($levels as $lv)<option value="{{ $lv }}" {{ $lv == 'DIAK' ? 'selected' : '' }}>{{ $lv }}</option>@endforeach</select>
                            </div>
                            <div class="col-4">
                                <label class="form-label small">Hakerek</label>
                                <select name="bahasa_hakerek" class="form-select">@foreach($levels as $lv)<option value="{{ $lv }}" {{ $lv == 'DIAK' ? 'selected' : '' }}>{{ $lv }}</option>@endforeach</select>
                            </div>
                            <div class="col-4">
                                <label class="form-label small">Ko'alia</label>
                                <select name="bahasa_koalia" class="form-select">@foreach($levels as $lv)<option value="{{ $lv }}" {{ $lv == 'DIAK' ? 'selected' : '' }}>{{ $lv }}</option>@endforeach</select>
                            </div>
                        </div>
                    </div>

                    <div class="card p-3 mb-3 bg-light border">
                        <h6 class="fw-bold text-success mb-2">3. Lian Português</h6>
                        <div class="row g-2">
                            <div class="col-4">
                                <label class="form-label small">Lee</label>
                                <select name="portugues_lee" class="form-select">@foreach($levels as $lv)<option value="{{ $lv }}" {{ $lv == 'MÉDIA' ? 'selected' : '' }}>{{ $lv }}</option>@endforeach</select>
                            </div>
                            <div class="col-4">
                                <label class="form-label small">Hakerek</label>
                                <select name="portugues_hakerek" class="form-select">@foreach($levels as $lv)<option value="{{ $lv }}" {{ $lv == 'MÉDIA' ? 'selected' : '' }}>{{ $lv }}</option>@endforeach</select>
                            </div>
                            <div class="col-4">
                                <label class="form-label small">Ko'alia</label>
                                <select name="portugues_koalia" class="form-select">@foreach($levels as $lv)<option value="{{ $lv }}" {{ $lv == 'MÉDIA' ? 'selected' : '' }}>{{ $lv }}</option>@endforeach</select>
                            </div>
                        </div>
                    </div>

                    <div class="card p-3 mb-3 bg-light border">
                        <h6 class="fw-bold text-primary mb-2">4. Lian Inglês</h6>
                        <div class="row g-2">
                            <div class="col-4">
                                <label class="form-label small">Lee</label>
                                <select name="ingles_lee" class="form-select">@foreach($levels as $lv)<option value="{{ $lv }}" {{ $lv == 'MÉDIA' ? 'selected' : '' }}>{{ $lv }}</option>@endforeach</select>
                            </div>
                            <div class="col-4">
                                <label class="form-label small">Hakerek</label>
                                <select name="ingles_hakerek" class="form-select">@foreach($levels as $lv)<option value="{{ $lv }}" {{ $lv == 'MÉDIA' ? 'selected' : '' }}>{{ $lv }}</option>@endforeach</select>
                            </div>
                            <div class="col-4">
                                <label class="form-label small">Ko'alia</label>
                                <select name="ingles_koalia" class="form-select">@foreach($levels as $lv)<option value="{{ $lv }}" {{ $lv == 'MÉDIA' ? 'selected' : '' }}>{{ $lv }}</option>@endforeach</select>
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
                    <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-save me-1"></i>Rai Dadus</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif
