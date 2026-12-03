@php
    $ctx = $subformContext ?? 'id_card';
    $emp = $funcionario;
    $cardsList = $emp->idCards ?? collect();
    $storeRoute = $ctx === 'id_card'
        ? route('id_card.subform.store', $emp->id)
        : route('subforms.store', [$emp->id, 'id_card']);
    $curOrientation = $orientation ?? 'portrait';
    $curSearch = $search ?? '';
@endphp

<div class="card border-0 shadow-sm rounded-3 mt-3">
    <div class="card-header bg-white py-3 px-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h6 class="fw-bold text-dark mb-0">
                <i class="bi bi-card-heading text-primary me-2"></i>Sub-Formuláriu Rejistu &amp; Kontrole ID Card Funsionáriu
            </h6>
            <small class="text-muted">Sinkronizadu ho dadus funsionáriu: <strong>{{ $emp->numero_id }} &bull; {{ $emp->naran_kompletu }}</strong></small>
        </div>
        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary">
            Totál Rejistu: {{ $cardsList->count() }}
        </span>
    </div>

    <div class="card-body p-3 p-md-4">
        @if($errors->any())
            <div class="alert alert-danger py-2 small mb-3">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(auth()->user()->isAdmin())
            <!-- Inline Sub-Form Add Panel -->
            <form action="{{ $storeRoute }}" method="POST" class="p-3 bg-light rounded-3 border mb-3">
                @csrf
                @if($ctx === 'id_card')
                    <input type="hidden" name="orientation" value="{{ $curOrientation }}">
                    <input type="hidden" name="buka" value="{{ $curSearch }}">
                @endif

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-bold small text-primary"><i class="bi bi-plus-circle me-1"></i>Aumenta Rejistu Trata ID Card Foun</span>
                    <small class="text-muted" style="font-size: 0.72rem;">Data Emmisaun no Data Valido sei sinkroniza automátiku ba dadus funsionáriu.</small>
                </div>

                <div class="row g-2 align-items-end">
                    <div class="col-12 col-sm-6 col-md-4 col-lg-2">
                        <label for="add_data_mai_trata_{{ $ctx }}" class="form-label small fw-bold mb-1">Data Mai Trata</label>
                        <input type="date" id="add_data_mai_trata_{{ $ctx }}" name="data_mai_trata" class="form-control form-control-sm" value="{{ old('data_mai_trata', now('Asia/Dili')->format('Y-m-d')) }}">
                    </div>

                    <div class="col-12 col-sm-6 col-md-4 col-lg-2">
                        <label class="form-label small fw-bold mb-1 d-block">Foti ona <span class="text-danger">*</span></label>
                        <div class="d-flex align-items-center gap-3 bg-white border rounded px-2 py-1" style="min-height: 31px;">
                            <div class="form-check form-check-inline mb-0">
                                <input class="form-check-input" type="radio" name="foti_ona" id="add_foti_sim_{{ $ctx }}" value="Sim" {{ old('foti_ona') === 'Sim' ? 'checked' : '' }} required>
                                <label class="form-check-label small" for="add_foti_sim_{{ $ctx }}">Sim</label>
                            </div>
                            <div class="form-check form-check-inline mb-0">
                                <input class="form-check-input" type="radio" name="foti_ona" id="add_foti_lae_{{ $ctx }}" value="Lae" {{ old('foti_ona', 'Lae') === 'Lae' ? 'checked' : '' }} required>
                                <label class="form-check-label small" for="add_foti_lae_{{ $ctx }}">Lae</label>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-4 col-lg-2">
                        <label for="add_data_simu_{{ $ctx }}" class="form-label small fw-bold mb-1">Data Simu</label>
                        <input type="date" id="add_data_simu_{{ $ctx }}" name="data_simu" class="form-control form-control-sm" value="{{ old('data_simu') }}">
                    </div>

                    <div class="col-12 col-sm-6 col-md-4 col-lg-2">
                        <label for="add_razao_trata_id_{{ $ctx }}" class="form-label small fw-bold mb-1">Razão Trata Ida <span class="text-danger">*</span></label>
                        <select id="add_razao_trata_id_{{ $ctx }}" name="razao_trata_id" class="form-select form-select-sm" required>
                            @foreach(['Foun', 'Renova', 'Lakon'] as $rz)
                                <option value="{{ $rz }}" {{ old('razao_trata_id', 'Foun') === $rz ? 'selected' : '' }}>{{ $rz }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-sm-6 col-md-4 col-lg-2">
                        <label for="add_data_emmisaun_{{ $ctx }}" class="form-label small fw-bold mb-1">Data Emmisaun</label>
                        <input type="date" id="add_data_emmisaun_{{ $ctx }}" name="data_emmisaun" class="form-control form-control-sm" value="{{ old('data_emmisaun', optional($emp->data_emmisaun)->format('Y-m-d')) }}">
                    </div>

                    <div class="col-12 col-sm-6 col-md-4 col-lg-2">
                        <label for="add_data_valido_{{ $ctx }}" class="form-label small fw-bold mb-1">Data Valido</label>
                        <input type="date" id="add_data_valido_{{ $ctx }}" name="data_valido" class="form-control form-control-sm" value="{{ old('data_valido', optional($emp->data_valido)->format('Y-m-d')) }}">
                    </div>

                    <div class="col-12 d-flex justify-content-end mt-2">
                        <button type="submit" class="btn btn-primary btn-sm px-3 fw-semibold">
                            <i class="bi bi-save me-1"></i>Grava &amp; Sinkroniza ID Card
                        </button>
                    </div>
                </div>
            </form>
        @endif

        <!-- Sub-form Records Table -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr class="text-uppercase" style="font-size: 0.75rem;">
                        <th style="width: 45px;" class="text-center">#</th>
                        <th>Data Mai Trata</th>
                        <th class="text-center">Foti ona</th>
                        <th>Data Simu</th>
                        <th>Razão Trata Ida</th>
                        <th>Data Emmisaun</th>
                        <th>Data Valido</th>
                        <th class="text-center">Status</th>
                        @if(auth()->user()->isAdmin())
                            <th style="width: 105px;" class="text-center">Asaun</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($cardsList as $idx => $rec)
                        @php
                            $updateRoute = $ctx === 'id_card'
                                ? route('id_card.subform.update', [$emp->id, $rec->id])
                                : route('subforms.update', [$emp->id, 'id_card', $rec->id]);
                            $destroyRoute = $ctx === 'id_card'
                                ? route('id_card.subform.destroy', [$emp->id, $rec->id])
                                : route('subforms.destroy', [$emp->id, 'id_card', $rec->id]);
                        @endphp
                        <tr>
                            <td class="text-center text-muted fw-semibold">{{ $idx + 1 }}</td>
                            <td>{{ $rec->data_mai_trata ? $rec->data_mai_trata->format('d/m/Y') : '-' }}</td>
                            <td class="text-center">
                                @if($rec->foti_ona === 'Sim')
                                    <span class="badge bg-success">Sim</span>
                                @else
                                    <span class="badge bg-secondary">Lae</span>
                                @endif
                            </td>
                            <td>{{ $rec->data_simu ? $rec->data_simu->format('d/m/Y') : '-' }}</td>
                            <td>
                                @php
                                    $rzBadge = match($rec->razao_trata_id) {
                                        'Renova' => 'bg-info text-dark',
                                        'Lakon'  => 'bg-danger',
                                        default  => 'bg-primary',
                                    };
                                @endphp
                                <span class="badge {{ $rzBadge }}">{{ $rec->razao_trata_id ?? '-' }}</span>
                            </td>
                            <td>{{ $rec->data_emmisaun ? $rec->data_emmisaun->format('d/m/Y') : '-' }}</td>
                            <td class="fw-semibold text-primary">{{ $rec->data_valido ? $rec->data_valido->format('d/m/Y') : '-' }}</td>
                            <td class="text-center">
                                @if(!$rec->data_valido)
                                    <span class="badge bg-light text-muted border">-</span>
                                @elseif($rec->data_valido->isPast())
                                    <span class="badge bg-danger">Expirado</span>
                                @else
                                    <span class="badge bg-success">Válidu</span>
                                @endif
                            </td>
                            @if(auth()->user()->isAdmin())
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" data-bs-toggle="modal" data-bs-target="#modalEditIdCard_{{ $ctx }}_{{ $rec->id }}" title="Hadi'a">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    @if(auth()->user()->isSuperAdmin())
                                        <form action="{{ $destroyRoute }}" method="POST" class="d-inline" onsubmit="return confirm('Tebes atu hamoos rejistu ID Card ne\'e?');">
                                            @csrf
                                            @method('DELETE')
                                            @if($ctx === 'id_card')
                                                <input type="hidden" name="orientation" value="{{ $curOrientation }}">
                                                <input type="hidden" name="buka" value="{{ $curSearch }}">
                                            @endif
                                            <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2" title="Hamoos">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            @endif
                        </tr>

                        @if(auth()->user()->isAdmin())
                            <!-- Edit Modal -->
                            <div class="modal fade" id="modalEditIdCard_{{ $ctx }}_{{ $rec->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <form action="{{ $updateRoute }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        @if($ctx === 'id_card')
                                            <input type="hidden" name="orientation" value="{{ $curOrientation }}">
                                            <input type="hidden" name="buka" value="{{ $curSearch }}">
                                        @endif
                                        <div class="modal-content">
                                            <div class="modal-header bg-primary text-white">
                                                <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Hadi'a Rejistu ID Card Funsionáriu</h6>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row g-3">
                                                    <div class="col-12 col-md-6">
                                                        <label class="form-label small fw-bold">Data Mai Trata</label>
                                                        <input type="date" name="data_mai_trata" class="form-control" value="{{ $rec->data_mai_trata ? $rec->data_mai_trata->format('Y-m-d') : '' }}">
                                                    </div>
                                                    <div class="col-12 col-md-6">
                                                        <label class="form-label small fw-bold d-block">Foti ona <span class="text-danger">*</span></label>
                                                        <div class="d-flex align-items-center gap-4 border rounded px-3 py-2">
                                                            <div class="form-check mb-0">
                                                                <input class="form-check-input" type="radio" name="foti_ona" id="edit_foti_sim_{{ $ctx }}_{{ $rec->id }}" value="Sim" {{ $rec->foti_ona === 'Sim' ? 'checked' : '' }} required>
                                                                <label class="form-check-label" for="edit_foti_sim_{{ $ctx }}_{{ $rec->id }}">Sim</label>
                                                            </div>
                                                            <div class="form-check mb-0">
                                                                <input class="form-check-input" type="radio" name="foti_ona" id="edit_foti_lae_{{ $ctx }}_{{ $rec->id }}" value="Lae" {{ $rec->foti_ona !== 'Sim' ? 'checked' : '' }} required>
                                                                <label class="form-check-label" for="edit_foti_lae_{{ $ctx }}_{{ $rec->id }}">Lae</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-md-6">
                                                        <label class="form-label small fw-bold">Data Simu</label>
                                                        <input type="date" name="data_simu" class="form-control" value="{{ $rec->data_simu ? $rec->data_simu->format('Y-m-d') : '' }}">
                                                    </div>
                                                    <div class="col-12 col-md-6">
                                                        <label class="form-label small fw-bold">Razão Trata Ida <span class="text-danger">*</span></label>
                                                        <select name="razao_trata_id" class="form-select" required>
                                                            @foreach(['Foun', 'Renova', 'Lakon'] as $rz)
                                                                <option value="{{ $rz }}" {{ $rec->razao_trata_id === $rz ? 'selected' : '' }}>{{ $rz }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-12 col-md-6">
                                                        <label class="form-label small fw-bold">Data Emmisaun</label>
                                                        <input type="date" name="data_emmisaun" class="form-control" value="{{ $rec->data_emmisaun ? $rec->data_emmisaun->format('Y-m-d') : '' }}">
                                                    </div>
                                                    <div class="col-12 col-md-6">
                                                        <label class="form-label small fw-bold">Data Valido</label>
                                                        <input type="date" name="data_valido" class="form-control" value="{{ $rec->data_valido ? $rec->data_valido->format('Y-m-d') : '' }}">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                                                <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-save me-1"></i>Atualiza &amp; Sinkroniza</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endif
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->isAdmin() ? 9 : 8 }}" class="text-center py-4 text-muted">
                                Seidauk iha rejistu ID Card ba funsionáriu ne'e.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
