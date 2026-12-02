@php
    $cargosMaster = \App\Models\MasterReferencia::where('tipo', 'kargo_pozisaun')
        ->where('status', 'Ativu')
        ->orderBy('ordem', 'asc')
        ->orderBy('valor', 'asc')
        ->get();

    $grausMaster = \App\Models\MasterReferencia::where('tipo', 'grau_salarial')
        ->where('status', 'Ativu')
        ->orderBy('ordem', 'asc')
        ->orderBy('valor', 'asc')
        ->get();

    $escaloesMaster = \App\Models\MasterReferencia::where('tipo', 'escalao')
        ->where('status', 'Ativu')
        ->orderBy('ordem', 'asc')
        ->orderBy('valor', 'asc')
        ->get();

    $anoOptions = range(2009, 2035);
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h6 class="fw-bold text-dark mb-0"><i class="bi bi-graph-up-arrow text-primary me-2"></i>10. Avaliasaun Dezempeñu & Progresaun Eskalaun</h6>
        <small class="text-muted">Jestaun avaliasaun dezempeñu anuál, kalkulasaun kualidade no planu progresaun karreira.</small>
    </div>
    @if(auth()->user()->isAdmin())
    <button type="button" class="btn btn-sm btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalAddAvaliasaun">
        <i class="bi bi-plus-circle me-1"></i>Aumenta Avaliasaun Foun
    </button>
    @endif
</div>

<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-light">
            <tr class="small text-uppercase">
                <th>Númeru</th>
                <th>Periudu Avaliasaun</th>
                <th>Ano</th>
                <th>Kargo Actual</th>
                <th>Grau / Eskalaun</th>
                <th>Pontus</th>
                <th>Kualidade</th>
                <th>Status</th>
                <th>Plano Tinan Oin</th>
                @if(auth()->user()->isAdmin())
                <th style="width: 100px;" class="text-center">Asaun</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($funcionario->escaloesAvaliacoes as $esc)
            @php
                $escVal = $esc->escalao_actual ?? $esc->scalao_actual;
                $anoVal = $esc->ano_actual ?? $esc->ano_avaliasaun;
                $pontosVal = $esc->pontos;
                $kualidadeVal = $esc->kualidade ?: \App\Models\EscalaoAvaliacao::calculateKualidade($pontosVal);
            @endphp
            <tr>
                <td class="font-monospace small">{{ $esc->numero ?? '-' }}</td>
                <td class="small">
                    @if($esc->periodu_hahu || $esc->periodu_remata)
                        <span class="text-nowrap">{{ $esc->periodu_hahu ? $esc->periodu_hahu->format('d/m/Y') : '?' }}</span>
                        <i class="bi bi-arrow-right mx-1 text-muted"></i>
                        <span class="text-nowrap">{{ $esc->periodu_remata ? $esc->periodu_remata->format('d/m/Y') : '?' }}</span>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td class="fw-bold text-dark">{{ $anoVal ?? '-' }}</td>
                <td class="small fw-semibold">{{ $esc->cargo_actual ?? '-' }}</td>
                <td class="small">
                    <span class="badge bg-secondary">{{ $esc->grau_actual ? 'Grau ' . $esc->grau_actual : '-' }}</span>
                    <span class="badge bg-light text-dark border">{{ $escVal ?? '-' }}</span>
                </td>
                <td>
                    <span class="badge bg-primary fs-6">{{ $pontosVal !== null ? number_format((float)$pontosVal, 0) : '-' }}</span>
                </td>
                <td>
                    @php
                        $badgeColor = match($kualidadeVal) {
                            'Muito Bom' => 'bg-success',
                            'Bom' => 'bg-primary',
                            'Sufisiente', 'Suficiente' => 'bg-warning text-dark',
                            'Insufisiente', 'Insuficiente' => 'bg-danger',
                            default => 'bg-secondary'
                        };
                    @endphp
                    <span class="badge {{ $badgeColor }}">{{ $kualidadeVal ?? '-' }}</span>
                </td>
                <td>
                    @if($esc->status_actual === 'Sae')
                        <span class="badge bg-success"><i class="bi bi-graph-up me-1"></i>Sae</span>
                    @elseif($esc->status_actual === 'Nafatin')
                        <span class="badge bg-secondary"><i class="bi bi-dash me-1"></i>Nafatin</span>
                    @else
                        <span class="badge bg-info text-dark">{{ $esc->status_actual ?? '-' }}</span>
                    @endif
                </td>
                <td class="small">
                    @if($esc->plano_tinan_oin === 'Sae')
                        <span class="badge bg-success"><i class="bi bi-graph-up me-1"></i>Sae</span>
                    @elseif($esc->plano_tinan_oin === 'Nafatin')
                        <span class="badge bg-secondary"><i class="bi bi-dash me-1"></i>Nafatin</span>
                    @elseif($esc->plano_tinan_oin)
                        <span class="fw-semibold text-primary">{{ $esc->plano_tinan_oin }}</span>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                    @if($esc->ano_tinan_oin)
                        <span class="text-muted ms-1">({{ $esc->ano_tinan_oin }})</span>
                    @endif
                </td>
                @if(auth()->user()->isAdmin())
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" data-bs-toggle="modal" data-bs-target="#modalEditEsc{{ $esc->id }}" title="Hadi'a">
                        <i class="bi bi-pencil-square"></i>
                    </button>
                    @if(auth()->user()->isSuperAdmin())
                    <form action="{{ route('subforms.destroy', [$funcionario->id, 'avaliasaun', $esc->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Tebes atu hamoos dadus avaliasaun ne\'e?');">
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
            <div class="modal fade" id="modalEditEsc{{ $esc->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-xl modal-dialog-centered">
                    <form action="{{ route('subforms.update', [$funcionario->id, 'avaliasaun', $esc->id]) }}" method="POST" onsubmit="return validateAvaliasaunDates(this);">
                        @csrf
                        @method('PUT')
                        <div class="modal-content shadow">
                            <div class="modal-header bg-primary text-white">
                                <h6 class="modal-title fw-bold">
                                    <i class="bi bi-pencil-square me-2"></i>Hadi'a Avaliasaun Dezempeñu & Progresaun Eskalaun
                                </h6>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body p-4">
                                <!-- Linha 1: Tipu & Periudo -->
                                <div class="row g-3 mb-3">
                                    <div class="col-12 col-md-4">
                                        <label class="form-label small fw-bold">Tipu Avaliasaun <span class="text-danger">*</span></label>
                                        <select name="tipo_avaliasaun" class="form-select">
                                            @foreach(['Ordinária', 'Extraordinária', 'Estágio Probatorio'] as $tpa)
                                                <option value="{{ $tpa }}" {{ strcasecmp((string)($esc->tipo_avaliasaun ?? ''), $tpa) === 0 ? 'selected' : '' }}>{{ $tpa }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <label class="form-label small fw-bold"><i class="bi bi-calendar-event me-1 text-primary"></i>Periudo Hahu <span class="text-danger">*</span></label>
                                        <input type="date" name="periodu_hahu" class="form-control field-periodu-hahu" value="{{ $esc->periodu_hahu ? $esc->periodu_hahu->format('Y-m-d') : '' }}" required onchange="checkDateRange(this);">
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <label class="form-label small fw-bold"><i class="bi bi-calendar-check me-1 text-primary"></i>Periudu Remata <span class="text-danger">*</span></label>
                                        <input type="date" name="periodu_remata" class="form-control field-periodu-remata" value="{{ $esc->periodu_remata ? $esc->periodu_remata->format('Y-m-d') : '' }}" required onchange="checkDateRange(this);">
                                        <div class="invalid-feedback d-none date-error-msg">Periudu Remata labele sedu liu fali Periudo Hahu.</div>
                                    </div>
                                </div>

                                <!-- Linha 2: Homologasaun, Categoria, Ministerio -->
                                <div class="row g-3 mb-3">
                                    <div class="col-12 col-md-4">
                                        <label class="form-label small fw-bold"><i class="bi bi-calendar2-check text-success me-1"></i>Data Homologasaun</label>
                                        <input type="date" name="homologacao" class="form-control" value="{{ $esc->homologacao ? $esc->homologacao->format('Y-m-d') : '' }}">
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <label class="form-label small fw-bold">Categoria</label>
                                        <input type="text" name="categoria" class="form-control" value="{{ $esc->categoria }}" placeholder="Ex: Tékniku Superior, Diretor...">
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <label class="form-label small fw-bold">Ministério</label>
                                        <input type="text" name="ministerio" class="form-control" value="{{ $esc->ministerio ?? 'Ministério do Interior' }}">
                                    </div>
                                </div>

                                <!-- Linha 3: Cargo Actual, Grau Actual, Eskalaun Actual -->
                                <div class="p-3 mb-3 rounded-3 border bg-light">
                                    <div class="fw-bold small text-primary text-uppercase mb-2">
                                        <i class="bi bi-award-fill me-1"></i>Puzisaun & Grau Salariál Atual
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-12 col-md-4">
                                            <label class="form-label small fw-bold">Cargo Actual</label>
                                            <select name="cargo_actual" class="form-select">
                                                <option value="">-- Hili Cargo Actual --</option>
                                                @php $matchedCargo = false; @endphp
                                                @foreach($cargosMaster as $cm)
                                                    @php
                                                        $isCSel = strcasecmp((string)($esc->cargo_actual ?? ''), (string)$cm->valor) === 0;
                                                        if ($isCSel) $matchedCargo = true;
                                                    @endphp
                                                    <option value="{{ $cm->valor }}" {{ $isCSel ? 'selected' : '' }}>{{ $cm->valor }}</option>
                                                @endforeach
                                                @if(!empty($esc->cargo_actual) && !$matchedCargo)
                                                    <option value="{{ $esc->cargo_actual }}" selected>{{ $esc->cargo_actual }}</option>
                                                @endif
                                            </select>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <label class="form-label small fw-bold">Grau Actual</label>
                                            <select name="grau_actual" class="form-select">
                                                <option value="">-- Hili Grau Actual --</option>
                                                @php $matchedGrau = false; @endphp
                                                @foreach($grausMaster as $gm)
                                                    @php
                                                        $isGSel = strcasecmp((string)($esc->grau_actual ?? ''), (string)$gm->valor) === 0;
                                                        if ($isGSel) $matchedGrau = true;
                                                    @endphp
                                                    <option value="{{ $gm->valor }}" {{ $isGSel ? 'selected' : '' }}>
                                                        Grau {{ $gm->valor }} {{ $gm->descricao ? '('.$gm->descricao.')' : '' }}
                                                    </option>
                                                @endforeach
                                                @if(!empty($esc->grau_actual) && !$matchedGrau)
                                                    <option value="{{ $esc->grau_actual }}" selected>{{ $esc->grau_actual }}</option>
                                                @endif
                                            </select>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <label class="form-label small fw-bold">Eskalaun Actual</label>
                                            <select name="escalao_actual" class="form-select">
                                                <option value="">-- Hili Eskalaun Actual --</option>
                                                @php 
                                                    $curEscActual = $esc->escalao_actual ?? $esc->scalao_actual;
                                                    $matchedEsc = false; 
                                                @endphp
                                                @foreach($escaloesMaster as $em)
                                                    @php
                                                        $isESel = ($curEscActual == $em->valor || $curEscActual == $em->codigo || strcasecmp((string)$curEscActual, (string)$em->valor) === 0);
                                                        if ($isESel) $matchedEsc = true;
                                                    @endphp
                                                    <option value="{{ $em->valor }}" {{ $isESel ? 'selected' : '' }}>{{ $em->valor }}</option>
                                                @endforeach
                                                @if(!empty($curEscActual) && !$matchedEsc)
                                                    <option value="{{ $curEscActual }}" selected>{{ $curEscActual }}</option>
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Linha 4: Pontus, Kualidade, Ano Actual, Status Actual -->
                                <div class="row g-3 mb-3">
                                    <div class="col-12 col-md-3">
                                        <label class="form-label small fw-bold">Pontus (0–100) <span class="text-danger">*</span></label>
                                        <input type="number" step="0.01" min="0" max="100" name="pontos" class="form-control input-pontos" value="{{ $esc->pontos !== null ? (float)$esc->pontos : '' }}" required oninput="calcKualidadeInline(this);" onchange="calcKualidadeInline(this);" placeholder="0 - 36">
                                        <small class="text-muted d-block" style="font-size: 0.72rem;">Skala padraun avaliasaun: 0 - 36.</small>
                                        <div class="text-warning small d-none pontos-warning-msg" style="font-size: 0.72rem;"><i class="bi bi-exclamation-triangle me-1"></i>Valór liu 36 seidauk iha kategoria padraun.</div>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <label class="form-label small fw-bold">Kualidade / Misaun <span class="badge bg-secondary font-monospace">Auto</span></label>
                                        <input type="text" class="form-control bg-light fw-bold input-kualidade-display" readonly value="{{ $kualidadeVal ?? '-' }}" style="cursor: not-allowed;">
                                        <input type="hidden" name="kualidade" class="input-kualidade-hidden" value="{{ $kualidadeVal }}">
                                        <small class="text-muted" style="font-size: 0.72rem;">Auto-kalkula tuir Pontus.</small>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <label class="form-label small fw-bold">Ano Actual <span class="text-danger">*</span></label>
                                        <select name="ano_actual" class="form-select" required>
                                            <option value="">-- Hili Ano --</option>
                                            @php $curAno = $esc->ano_actual ?? $esc->ano_avaliasaun; @endphp
                                            @foreach($anoOptions as $yr)
                                                <option value="{{ $yr }}" {{ $curAno == $yr ? 'selected' : '' }}>{{ $yr }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <label class="form-label small fw-bold">Status Actual <span class="text-danger">*</span></label>
                                        <select name="status_actual" class="form-select" required>
                                            <option value="">-- Hili Status --</option>
                                            <option value="Nafatin" {{ $esc->status_actual === 'Nafatin' ? 'selected' : '' }}>Nafatin (Pozisaun/Eskalaun hanesan)</option>
                                            <option value="Sae" {{ $esc->status_actual === 'Sae' ? 'selected' : '' }}>Sae (Kona Progresaun)</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Linha 5: Plano Tinan Oin, Ano Tinan Oin, Eskalaun Tinan Oin -->
                                <div class="p-3 mb-3 rounded-3 border bg-light">
                                    <div class="fw-bold small text-success text-uppercase mb-2">
                                        <i class="bi bi-calendar-plus-fill me-1"></i>Planeamentu Tinan Oin
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-12 col-md-4">
                                            <label class="form-label small fw-bold">Plano Tinan Oin <span class="text-danger">*</span></label>
                                            <select name="plano_tinan_oin" class="form-select" required>
                                                <option value="">-- Hili Plano Tinan Oin --</option>
                                                <option value="Nafatin" {{ $esc->plano_tinan_oin === 'Nafatin' ? 'selected' : '' }}>Nafatin</option>
                                                <option value="Sae" {{ $esc->plano_tinan_oin === 'Sae' ? 'selected' : '' }}>Sae</option>
                                            </select>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <label class="form-label small fw-bold">Ano Tinan Oin</label>
                                            <select name="ano_tinan_oin" class="form-select">
                                                <option value="">-- Hili Ano Tinan Oin --</option>
                                                @foreach($anoOptions as $yr)
                                                    <option value="{{ $yr }}" {{ $esc->ano_tinan_oin == $yr ? 'selected' : '' }}>{{ $yr }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <label class="form-label small fw-bold">Eskalaun Tinan Oin</label>
                                            <select name="escalao_tinan_oin" class="form-select">
                                                <option value="">-- Hili Eskalaun Tinan Oin --</option>
                                                @php $matchedEscOin = false; @endphp
                                                @foreach($escaloesMaster as $em)
                                                    @php
                                                        $isESelOin = ($esc->escalao_tinan_oin == $em->valor || $esc->escalao_tinan_oin == $em->codigo || strcasecmp((string)$esc->escalao_tinan_oin, (string)$em->valor) === 0);
                                                        if ($isESelOin) $matchedEscOin = true;
                                                    @endphp
                                                    <option value="{{ $em->valor }}" {{ $isESelOin ? 'selected' : '' }}>{{ $em->valor }}</option>
                                                @endforeach
                                                @if(!empty($esc->escalao_tinan_oin) && !$matchedEscOin)
                                                    <option value="{{ $esc->escalao_tinan_oin }}" selected>{{ $esc->escalao_tinan_oin }}</option>
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Linha 6: Observasaun -->
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Observasaun</label>
                                    <textarea name="obs" class="form-control" rows="2" placeholder="Komentáriu, nota ka informasaun adisionál...">{{ $esc->obs }}</textarea>
                                </div>

                                <!-- Dadus Alteradu Audit Trail Display -->
                                <div class="p-2 px-3 rounded-2 bg-secondary bg-opacity-10 border small text-muted d-flex flex-wrap justify-content-between align-items-center">
                                    <div><strong>Dadus Alteradu:</strong></div>
                                    <div>Altera Husi: <span class="fw-semibold text-dark">{{ $esc->operador_mudanca ?? 'N/A' }}</span></div>
                                    <div>Data Altera: <span class="fw-semibold text-dark">{{ $esc->updated_at ? $esc->updated_at->format('d/m/Y') : ($esc->created_at ? $esc->created_at->format('d/m/Y') : '-') }}</span></div>
                                    <div>Horas Altera: <span class="fw-semibold text-dark">{{ $esc->updated_at ? $esc->updated_at->format('H:i:s') : ($esc->created_at ? $esc->created_at->format('H:i:s') : '-') }}</span></div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                                <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-save me-1"></i>Atualiza Avaliasaun</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            @endif
            @empty
            <tr>
                <td colspan="10" class="text-center py-4 text-muted">
                    <i class="bi bi-folder-x fs-3 d-block text-secondary mb-1"></i>
                    La iha rejistu avaliasaun dezempeñu ba funsionáriu ne'e.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Add Modal -->
@if(auth()->user()->isAdmin())
<div class="modal fade" id="modalAddAvaliasaun" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <form action="{{ route('subforms.store', [$funcionario->id, 'avaliasaun']) }}" method="POST" onsubmit="return validateAvaliasaunDates(this);">
            @csrf
            <div class="modal-content shadow">
                <div class="modal-header bg-primary text-white">
                    <h6 class="modal-title fw-bold">
                        <i class="bi bi-plus-circle me-2"></i>Aumenta Avaliasaun Dezempeñu & Progresaun Eskalaun Foun
                    </h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <!-- Linha 1: Tipu & Periudo -->
                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-bold">Tipu Avaliasaun <span class="text-danger">*</span></label>
                            <select name="tipo_avaliasaun" class="form-select" required>
                                <option value="Ordinária" selected>Ordinária</option>
                                <option value="Extraordinária">Extraordinária</option>
                                <option value="Estágio Probatorio">Estágio Probatorio</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-bold"><i class="bi bi-calendar-event me-1 text-primary"></i>Periudo Hahu <span class="text-danger">*</span></label>
                            <input type="date" name="periodu_hahu" class="form-control field-periodu-hahu" value="{{ date('Y-01-01') }}" required onchange="checkDateRange(this);">
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-bold"><i class="bi bi-calendar-check me-1 text-primary"></i>Periudu Remata <span class="text-danger">*</span></label>
                            <input type="date" name="periodu_remata" class="form-control field-periodu-remata" value="{{ date('Y-12-31') }}" required onchange="checkDateRange(this);">
                            <div class="invalid-feedback d-none date-error-msg">Periudu Remata labele sedu liu fali Periudo Hahu.</div>
                        </div>
                    </div>

                    <!-- Linha 2: Homologasaun, Categoria, Ministerio -->
                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-bold"><i class="bi bi-calendar2-check text-success me-1"></i>Data Homologasaun</label>
                            <input type="date" name="homologacao" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-bold">Categoria</label>
                            <input type="text" name="categoria" class="form-control" value="{{ $funcionario->klasifikasaun_servisu ?? '' }}" placeholder="Ex: Tékniku Superior, Diretor...">
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-bold">Ministério</label>
                            <input type="text" name="ministerio" class="form-control" value="Ministério do Interior">
                        </div>
                    </div>

                    <!-- Linha 3: Cargo Actual, Grau Actual, Eskalaun Actual -->
                    <div class="p-3 mb-3 rounded-3 border bg-light">
                        <div class="fw-bold small text-primary text-uppercase mb-2">
                            <i class="bi bi-award-fill me-1"></i>Puzisaun & Grau Salariál Atual
                        </div>
                        <div class="row g-3">
                            <div class="col-12 col-md-4">
                                <label class="form-label small fw-bold">Cargo Actual</label>
                                <select name="cargo_actual" class="form-select">
                                    <option value="">-- Hili Cargo Actual --</option>
                                    @php $curCargo = $funcionario->cargo ?? $funcionario->kargo_actual; @endphp
                                    @foreach($cargosMaster as $cm)
                                        <option value="{{ $cm->valor }}" {{ (strcasecmp((string)$curCargo, (string)$cm->valor) === 0) ? 'selected' : '' }}>{{ $cm->valor }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-4">
                                <label class="form-label small fw-bold">Grau Actual</label>
                                <select name="grau_actual" class="form-select">
                                    <option value="">-- Hili Grau Actual --</option>
                                    @php $curGrau = $funcionario->grau; @endphp
                                    @foreach($grausMaster as $gm)
                                        <option value="{{ $gm->valor }}" {{ (strcasecmp((string)$curGrau, (string)$gm->valor) === 0) ? 'selected' : '' }}>
                                            Grau {{ $gm->valor }} {{ $gm->descricao ? '('.$gm->descricao.')' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-4">
                                <label class="form-label small fw-bold">Eskalaun Actual</label>
                                <select name="escalao_actual" class="form-select">
                                    <option value="">-- Hili Eskalaun Actual --</option>
                                    @php $curEsc = $funcionario->escalao; @endphp
                                    @foreach($escaloesMaster as $em)
                                        <option value="{{ $em->valor }}" {{ ($curEsc == $em->valor || $curEsc == $em->codigo || strcasecmp((string)$curEsc, (string)$em->valor) === 0) ? 'selected' : '' }}>
                                            {{ $em->valor }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Linha 4: Pontus, Kualidade, Ano Actual, Status Actual -->
                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-3">
                            <label class="form-label small fw-bold">Pontus (0–100) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" max="100" name="pontos" class="form-control input-pontos" placeholder="0 - 36" required oninput="calcKualidadeInline(this);" onchange="calcKualidadeInline(this);">
                            <small class="text-muted d-block" style="font-size: 0.72rem;">Skala padraun avaliasaun: 0 - 36.</small>
                            <div class="text-warning small d-none pontos-warning-msg" style="font-size: 0.72rem;"><i class="bi bi-exclamation-triangle me-1"></i>Valór liu 36 seidauk iha kategoria padraun.</div>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label small fw-bold">Kualidade / Misaun <span class="badge bg-secondary font-monospace">Auto</span></label>
                            <input type="text" class="form-control bg-light fw-bold input-kualidade-display" readonly placeholder="Auto-kalkula" style="cursor: not-allowed;">
                            <input type="hidden" name="kualidade" class="input-kualidade-hidden">
                            <small class="text-muted" style="font-size: 0.72rem;">Auto-kalkula tuir Pontus.</small>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label small fw-bold">Ano Actual <span class="text-danger">*</span></label>
                            <select name="ano_actual" class="form-select" required>
                                <option value="">-- Hili Ano --</option>
                                @php $thisYear = (int)date('Y'); @endphp
                                @foreach($anoOptions as $yr)
                                    <option value="{{ $yr }}" {{ $yr === $thisYear ? 'selected' : '' }}>{{ $yr }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label small fw-bold">Status Actual <span class="text-danger">*</span></label>
                            <select name="status_actual" class="form-select" required>
                                <option value="">-- Hili Status --</option>
                                <option value="Nafatin">Nafatin (Pozisaun/Eskalaun hanesan)</option>
                                <option value="Sae" selected>Sae (Kona Progresaun)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Linha 5: Plano Tinan Oin, Ano Tinan Oin, Eskalaun Tinan Oin -->
                    <div class="p-3 mb-3 rounded-3 border bg-light">
                        <div class="fw-bold small text-success text-uppercase mb-2">
                            <i class="bi bi-calendar-plus-fill me-1"></i>Planeamentu Tinan Oin
                        </div>
                        <div class="row g-3">
                            <div class="col-12 col-md-4">
                                <label class="form-label small fw-bold">Plano Tinan Oin <span class="text-danger">*</span></label>
                                <select name="plano_tinan_oin" class="form-select" required>
                                    <option value="">-- Hili Plano Tinan Oin --</option>
                                    <option value="Nafatin">Nafatin</option>
                                    <option value="Sae" selected>Sae</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-4">
                                <label class="form-label small fw-bold">Ano Tinan Oin</label>
                                <select name="ano_tinan_oin" class="form-select">
                                    <option value="">-- Hili Ano Tinan Oin --</option>
                                    @php $nextYear = (int)date('Y') + 1; @endphp
                                    @foreach($anoOptions as $yr)
                                        <option value="{{ $yr }}" {{ $yr === $nextYear ? 'selected' : '' }}>{{ $yr }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-4">
                                <label class="form-label small fw-bold">Eskalaun Tinan Oin</label>
                                <select name="escalao_tinan_oin" class="form-select">
                                    <option value="">-- Hili Eskalaun Tinan Oin --</option>
                                    @foreach($escaloesMaster as $em)
                                        <option value="{{ $em->valor }}">{{ $em->valor }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Linha 6: Observasaun -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Observasaun</label>
                        <textarea name="obs" class="form-control" rows="2" placeholder="Komentáriu, nota ka informasaun adisionál..."></textarea>
                    </div>

                    <!-- Dadus Alteradu Preview (Audit Trail) -->
                    <div class="p-2 px-3 rounded-2 bg-secondary bg-opacity-10 border small text-muted d-flex flex-wrap justify-content-between align-items-center">
                        <div><strong>Dadus Alteradu:</strong></div>
                        <div>Altera Husi: <span class="fw-semibold text-dark">{{ auth()->user()->name ?? 'Super Admin' }}</span></div>
                        <div>Data Altera: <span class="fw-semibold text-dark">{{ date('d/m/Y') }}</span></div>
                        <div>Horas Altera: <span class="fw-semibold text-dark">{{ date('H:i:s') }}</span></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-save me-1"></i>Rai Dadus Avaliasaun</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif

<script>
function calcKualidadeInline(inputEl) {
    if (!inputEl) return;
    const form = inputEl.closest('form');
    if (!form) return;

    const displayEl = form.querySelector('.input-kualidade-display');
    const hiddenEl = form.querySelector('.input-kualidade-hidden');
    const warningEl = form.querySelector('.pontos-warning-msg');

    const val = inputEl.value.trim();
    if (val === '' || isNaN(parseFloat(val))) {
        if (displayEl) { displayEl.value = ''; displayEl.className = 'form-control bg-light fw-bold input-kualidade-display'; }
        if (hiddenEl) hiddenEl.value = '';
        if (warningEl) warningEl.classList.add('d-none');
        return;
    }

    const p = parseFloat(val);
    let kualidade = '';
    let badgeClass = 'form-control fw-bold input-kualidade-display ';

    if (p >= 0 && p <= 14) {
        kualidade = 'Insufisiente';
        badgeClass += 'bg-danger text-white';
    } else if (p >= 15 && p <= 23) {
        kualidade = 'Sufisiente';
        badgeClass += 'bg-warning text-dark';
    } else if (p >= 24 && p <= 32) {
        kualidade = 'Bom';
        badgeClass += 'bg-primary text-white';
    } else if (p >= 33 && p <= 36) {
        kualidade = 'Muito Bom';
        badgeClass += 'bg-success text-white';
    } else {
        kualidade = 'Muito Bom';
        badgeClass += 'bg-success text-white';
        if (warningEl) warningEl.classList.remove('d-none');
    }

    if (p <= 36 && warningEl) {
        warningEl.classList.add('d-none');
    }

    if (displayEl) {
        displayEl.value = kualidade;
        displayEl.className = badgeClass;
    }
    if (hiddenEl) {
        hiddenEl.value = kualidade;
    }
}

function checkDateRange(el) {
    const form = el.closest('form');
    if (!form) return;
    const hahu = form.querySelector('.field-periodu-hahu');
    const remata = form.querySelector('.field-periodu-remata');
    const err = form.querySelector('.date-error-msg');

    if (hahu && remata && hahu.value && remata.value) {
        if (new Date(remata.value) < new Date(hahu.value)) {
            remata.classList.add('is-invalid');
            if (err) err.classList.remove('d-none');
            return false;
        } else {
            remata.classList.remove('is-invalid');
            if (err) err.classList.add('d-none');
            return true;
        }
    }
    return true;
}

function validateAvaliasaunDates(form) {
    const hahu = form.querySelector('.field-periodu-hahu');
    const remata = form.querySelector('.field-periodu-remata');
    if (hahu && remata && hahu.value && remata.value) {
        if (new Date(remata.value) < new Date(hahu.value)) {
            alert('Periudu Remata labele sedu liu fali Periudo Hahu.');
            remata.focus();
            return false;
        }
    }
    return true;
}

// Initial calculation on modals open
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.input-pontos').forEach(function(inp) {
        if (inp.value) {
            calcKualidadeInline(inp);
        }
    });
});
</script>
