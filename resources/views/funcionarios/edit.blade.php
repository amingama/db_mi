@extends('layouts.app')

@section('title', 'Hadi\'a Dadus - ' . $funcionario->naran_kompletu)
@section('page_title', 'Hadi\'a Dadus Funsionáriu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('funcionarios.show', $funcionario->id) }}" class="btn btn-outline-secondary btn-sm shadow-sm">
        <i class="bi bi-arrow-left me-1"></i>Fila ba Perfil
    </a>
</div>

<!-- Profile Completion Banner (Prominent Standalone Card Matching requested UI) -->
@php $comp = $funcionario->getProfileCompletion(); @endphp
<div class="card border-0 shadow-sm rounded-4 mb-4" id="completionCard" style="background-color: #ecfdf5; border: 1px solid #a7f3d0 !important;">
    <div class="card-body p-3 p-md-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 bg-white p-2 shadow-sm d-flex align-items-center justify-content-center border border-success border-opacity-25" style="width: 48px; height: 48px; min-width: 48px;">
                    <i class="bi bi-unlock-fill text-success fs-4"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-1 text-dark" style="font-size: 1.15rem;">Perfil administrativu — edit pessoal disponível.</h5>
                    <div class="text-secondary small">Admin no Super Admin la sujeitu ba konfigurasaun global edit perfil.</div>
                </div>
            </div>
            <div class="text-end ms-auto">
                <div class="display-6 fw-bold text-dark lh-1" id="completionPercentText" style="font-size: 2.3rem;">{{ $comp['percentage'] }}%</div>
                <small class="fw-semibold {{ $comp['is_complete'] ? 'text-success' : 'text-danger' }} d-block mt-1" id="completionStatusText">
                    {{ $comp['is_complete'] ? 'Kompletu 100%' : 'Seidauk Kompletu' }}
                </small>
            </div>
        </div>

        <!-- Progress Bar -->
        <div class="progress mt-3" style="height: 8px; border-radius: 4px; background-color: rgba(16, 185, 129, 0.2);">
            <div id="formProgressBar" class="progress-bar bg-success" role="progressbar" style="width: {{ $comp['percentage'] }}%; transition: width 0.4s ease;" aria-valuenow="{{ $comp['percentage'] }}" aria-valuemin="0" aria-valuemax="100"></div>
        </div>

        <!-- Summary & Missing Fields Trigger -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-2 pt-1">
            <div class="small text-muted" id="completionSummaryText">
                <i class="bi bi-check2-circle text-success me-1"></i>
                <strong id="filledFieldsCount" class="text-dark">{{ $comp['filled'] }}</strong> husi <strong id="totalFieldsCount" class="text-dark">{{ $comp['total'] }}</strong> kampu mak prenxe ona.
            </div>
            <div>
                <button type="button" class="btn btn-sm btn-outline-success py-0 px-2 shadow-none" id="toggleMissingBtn" data-bs-toggle="collapse" data-bs-target="#missingFieldsBox" aria-expanded="false" style="font-size: 0.78rem;">
                    <i class="bi bi-list-check me-1"></i>Haree Kampu Mamuk (<span id="missingFieldsCount">{{ count($comp['missing']) }}</span>)
                </button>
            </div>
        </div>

        <!-- Collapsible List of Missing Fields -->
        <div class="collapse mt-2" id="missingFieldsBox">
            <div class="card card-body bg-white border border-success border-opacity-25 p-3 rounded-3 shadow-none">
                <span class="small fw-bold text-secondary mb-2 d-block">
                    <i class="bi bi-info-circle me-1"></i>Klik iha naran kampu atu haksoit diretu ba fatin ne'ebá:
                </span>
                <div id="missingFieldsList" class="d-flex flex-wrap gap-1">
                    @foreach($comp['missing'] as $mKey => $mLabel)
                        <button type="button" class="btn btn-outline-danger btn-sm py-1 px-2 text-start rounded-pill shadow-none missing-field-jump-btn" data-field="{{ $mKey }}" style="font-size: 0.75rem;">
                            <i class="bi bi-exclamation-circle me-1"></i>{{ $mLabel }}
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-3 bg-white p-4">
    <form action="{{ route('funcionarios.update', $funcionario->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="border-bottom pb-2 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="fw-bold text-primary mb-1"><i class="bi bi-pencil-square me-2"></i>Formuláriu Atualiza Dadus Servidór Públiku</h5>
                <small class="text-muted">Númeru ID: <code>{{ $funcionario->numero_id }}</code> | Funsionáriu: <strong>{{ $funcionario->naran_kompletu }}</strong></small>
            </div>
            <div class="text-end small">
                <span class="badge bg-light text-secondary border px-2 py-1 me-1 shadow-sm">
                    <i class="bi bi-person-fill-add text-primary me-1"></i>Criador: <strong class="text-dark">{{ $funcionario->criador ?? ($funcionario->operador_mudanca ?? 'Sistema') }}</strong> ({{ $funcionario->created_at ? $funcionario->created_at->format('d/m/Y H:i') : '-' }})
                </span>
                <span class="badge bg-light text-secondary border px-2 py-1 shadow-sm">
                    <i class="bi bi-person-fill-gear text-warning me-1"></i>Altera Husi: <strong class="text-dark">{{ $funcionario->altera_husi ?? ($funcionario->operador_mudanca ?? 'Sistema') }}</strong> ({{ $funcionario->updated_at ? $funcionario->updated_at->format('d/m/Y H:i') : '-' }})
                </span>
            </div>
        </div>

        <!-- Photo & Digital Signature Upload Box -->
        <div class="row g-3 mb-4">
            <div class="col-12 col-md-6">
                <div class="card border-0 bg-light rounded-3 p-3 shadow-sm h-100">
                    <div class="row align-items-center">
                        <div class="col-auto text-center">
                            <div class="position-relative d-inline-block">
                                @if($funcionario->fotografia && file_exists(public_path($funcionario->fotografia)))
                                    <img id="fotografia_preview" src="{{ asset($funcionario->fotografia) }}" alt="Preview Foto" class="rounded-3 shadow-sm border border-2 border-white object-fit-cover" style="width: 105px; height: 125px;">
                                @else
                                    <img id="fotografia_preview" src="https://ui-avatars.com/api/?name={{ urlencode($funcionario->naran_kompletu) }}&size=128&background=0d6efd&color=fff" alt="Preview Foto" class="rounded-3 shadow-sm border border-2 border-white object-fit-cover" style="width: 105px; height: 125px;">
                                @endif
                            </div>
                        </div>
                        <div class="col">
                            <label class="form-label fw-bold small text-dark mb-1"><i class="bi bi-camera-fill text-primary me-1"></i>Fotografia Funsionáriu (Foto 3x4 / Face ID)</label>
                            <div class="d-flex gap-2 align-items-center mb-1">
                                <input type="file" name="fotografia" id="fotografia_input" class="form-control form-control-sm @error('fotografia') is-invalid @enderror" accept="image/jpeg,image/png,image/jpg,image/webp">
                                <button type="button" class="btn btn-primary btn-sm text-nowrap rounded-pill px-3 shadow-sm" onclick="openFormWebcamModal()">
                                    <i class="bi bi-camera-video me-1"></i>Foti husi Kamera
                                </button>
                            </div>
                            <input type="hidden" name="fotografia_base64" id="fotografia_base64" value="">
                            <small class="text-muted d-block mt-1">Formatu: <strong>JPG, PNG, WEBP</strong> (Máx: 3MB) ka foti direta ho webcam/HP. @if($funcionario->fotografia) <span class="text-success fw-semibold"><i class="bi bi-check-circle me-1"></i>Foto atual rejistadu ona.</span> @endif Foto ne'e uza ba <strong>Rekonhesimentu Wajah Absénsia</strong>.</small>
                            @error('fotografia')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6">
                <div class="card border-0 bg-light rounded-3 p-3 shadow-sm h-100">
                    <div class="row align-items-center">
                        <div class="col-auto text-center">
                            <div class="position-relative d-inline-block p-2 bg-white rounded-3 border" style="width: 130px; height: 95px; display: flex; align-items: center; justify-content: center;">
                                @if($funcionario->asinatura && file_exists(public_path($funcionario->asinatura)))
                                    <img id="asinatura_preview" src="{{ asset($funcionario->asinatura) }}" alt="Sign Digital" class="img-fluid object-fit-contain" style="max-height: 80px; max-width: 115px;">
                                @else
                                    <img id="asinatura_preview" src="https://placehold.co/150x60/f8f9fa/6c757d?text=Sign+Digital" alt="Sign Digital" class="img-fluid object-fit-contain" style="max-height: 80px; max-width: 115px;">
                                @endif
                            </div>
                            <small class="text-muted d-block mt-1" style="font-size: 0.7rem;">Sign Digital</small>
                        </div>
                        <div class="col">
                            <label class="form-label fw-bold small text-dark mb-1"><i class="bi bi-pen-fill text-success me-1"></i>Asinatura Dijitál (Import Sign Digital)</label>
                            <input type="file" name="asinatura" id="asinatura_input" class="form-control form-control-sm @error('asinatura') is-invalid @enderror" accept="image/png,image/jpeg,image/jpg,image/webp,image/svg+xml">
                            <small class="text-muted d-block mt-1">Import file Asinatura: <strong>PNG (Transparante), JPG, SVG</strong> (Máx: 2MB). @if($funcionario->asinatura) <span class="text-success fw-semibold"><i class="bi bi-check-circle me-1"></i>Asinatura atual iha ona.</span> @endif</small>
                            @error('asinatura')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 1: Dados Pessoais -->
        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-1-circle-fill text-primary me-2"></i>Dadus Pessoais & Sivíl</h6>
        <div class="row g-3 mb-4">
            <div class="col-12 col-md-2">
                <label class="form-label small fw-bold">Númeru ID Funsionáriu *</label>
                @if(auth()->user() && auth()->user()->isSuperAdmin())
                    <input type="text" name="numero_id" class="form-control @error('numero_id') is-invalid @enderror" value="{{ old('numero_id', $funcionario->numero_id) }}" required>
                    <small class="text-success d-block" style="font-size: 0.72rem;"><i class="bi bi-shield-check me-1"></i>Superadmin: Full Access</small>
                @else
                    <input type="text" class="form-control bg-light text-muted fw-bold" value="{{ $funcionario->numero_id }}" disabled readonly style="cursor: not-allowed;" title="Númeru ID labele troka (Kona ba Superadmin de'it)">
                    <input type="hidden" name="numero_id" value="{{ $funcionario->numero_id }}">
                    <small class="text-muted d-block" style="font-size: 0.72rem;"><i class="bi bi-lock-fill text-secondary me-1"></i>Read Only / Blokadu</small>
                @endif
                @error('numero_id')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-12 col-md-2">
                <label class="form-label small fw-bold">Títlu</label>
                <select name="titlu" class="form-select">
                    <option value="">-- Hili Títlu --</option>
                    @php $tList = $titluOptions ?? ['Sr.', 'Sra.', 'Lic.', 'Bach.', 'Dr.', 'Dra.', 'Eng.', 'Pe.', 'Me.', 'Prof.']; @endphp
                    @foreach($tList as $t)
                        <option value="{{ $t }}" {{ old('titlu', $funcionario->titlu) == $t ? 'selected' : '' }}>{{ $t }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold">Naran Kompletu *</label>
                <input type="text" name="naran_kompletu" class="form-control @error('naran_kompletu') is-invalid @enderror" value="{{ old('naran_kompletu', $funcionario->naran_kompletu) }}" required>
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold"><i class="bi bi-tag-fill text-primary me-1"></i>Apalido</label>
                <select name="apalido" class="form-select @error('apalido') is-invalid @enderror">
                    <option value="">-- Hili Apalido --</option>
                    @if(isset($apalidos))
                        @foreach($apalidos as $ap)
                            <option value="{{ $ap }}" {{ old('apalido', $funcionario->apalido) == $ap ? 'selected' : '' }}>{{ $ap }}</option>
                        @endforeach
                    @endif
                </select>
            </div>
            <div class="col-12 col-md-2">
                <label class="form-label small fw-bold">Jéneru *</label>
                <select name="sexo" class="form-select @error('sexo') is-invalid @enderror" required>
                    <option value="">-- Hili Jéneru --</option>
                    @php $jList = $jeneruItems ?? ($jeneruOptions ?? ['MANE', 'FETO']); @endphp
                    @foreach($jList as $j)
                        @php
                            $val = is_array($j) ? $j['valor'] : (is_object($j) ? $j->valor : $j);
                            $label = is_array($j) ? (!empty($j['descricao']) ? $j['descricao'] : $j['valor']) : (is_object($j) ? (!empty($j->descricao) ? $j->descricao : $j->valor) : ($j === 'MANE' ? 'Mane' : ($j === 'FETO' ? 'Feto' : $j)));
                        @endphp
                        <option value="{{ $val }}" {{ old('sexo', $funcionario->sexo) == $val ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-2">
                <label class="form-label small fw-bold"><i class="bi bi-arrows-vertical text-secondary me-1"></i>Alturas (cm)</label>
                <div class="input-group">
                    <input type="number" name="alturas" id="alturas" class="form-control" value="{{ old('alturas', $funcionario->alturas) }}" placeholder="Ex: 165" min="50" max="250">
                    <span class="input-group-text bg-light text-muted">cm</span>
                </div>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold"><i class="bi bi-calendar-event text-primary me-1"></i>Data Moris</label>
                <input type="date" name="data_moris" id="data_moris" class="form-control" value="{{ old('data_moris', $funcionario->data_moris ? $funcionario->data_moris->format('Y-m-d') : '') }}" onchange="if(window.calcAge)window.calcAge();if(window.calcIdadeIkus)window.calcIdadeIkus();" oninput="if(window.calcAge)window.calcAge();if(window.calcIdadeIkus)window.calcIdadeIkus();">
            </div>

            <div class="col-12 col-md-2 {{ old('status_servisu', $funcionario->status_servisu) === 'Falecidu' ? 'd-none' : '' }}" id="box_idade">
                <label class="form-label small fw-bold"><i class="bi bi-hourglass-split text-info me-1"></i>Idade (Umur) <span class="badge bg-secondary font-monospace">Auto</span></label>
                <div class="input-group">
                    <input type="number" name="idade" id="idade" class="form-control bg-light fw-bold text-primary" readonly value="{{ old('idade', $funcionario->idade) }}" placeholder="Auto">
                    <span class="input-group-text bg-light text-muted">Tinan</span>
                </div>
            </div>

            <div class="col-12 col-md-2 {{ old('status_servisu', $funcionario->status_servisu) === 'Falecidu' ? '' : 'd-none' }}" id="box_idade_ikus_sec1">
                <label class="form-label small fw-bold text-danger"><i class="bi bi-hourglass-bottom text-danger me-1"></i>Idade Ikus <span class="badge bg-danger">Falecidu</span></label>
                <div class="input-group">
                    <input type="number" id="idade_ikus_sec1_disp" class="form-control bg-danger-subtle fw-bold text-danger border-danger" readonly value="{{ old('idade_ikus', $funcionario->idade_ikus) }}" placeholder="Auto">
                    <span class="input-group-text bg-danger text-white border-danger">Tinan</span>
                </div>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold"><i class="bi bi-flag-fill text-danger me-1"></i>Nasionálidade</label>
                <select name="nacionalidade" id="nacionalidade" class="form-select @error('nacionalidade') is-invalid @enderror">
                    <option value="">-- Hili Nasionálidade --</option>
                    @php
                        $nasList = \App\Models\MasterReferencia::where('tipo', 'nacionalidade')
                            ->where('status', 'Ativu')
                            ->orderBy('ordem', 'asc')
                            ->orderBy('valor', 'asc')
                            ->pluck('valor')
                            ->toArray();

                        if (empty($nasList)) {
                            $nasList = $nacionalidadeOptions ?? ['Timorense', 'Estranjeiru', 'Indonézia', 'Portuguesa', 'Austrália', 'Filipinas', 'Seluk'];
                        }

                        if (!empty($funcionario->nacionalidade) && !in_array($funcionario->nacionalidade, $nasList)) {
                            array_unshift($nasList, $funcionario->nacionalidade);
                        }
                    @endphp
                    @foreach($nasList as $nas)
                        @php
                            $val = is_array($nas) ? $nas['valor'] : (is_object($nas) ? $nas->valor : $nas);
                        @endphp
                        <option value="{{ $val }}" {{ old('nacionalidade', $funcionario->nacionalidade) == $val ? 'selected' : '' }}>{{ $val }}</option>
                    @endforeach
                </select>
                @error('nacionalidade')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-2">
                <label class="form-label small fw-bold">Estadu Sivíl</label>
                <select name="estado_civil" class="form-select">
                    <option value="">-- Hili Estadu Sivíl --</option>
                    @php $ecList = $estadoCivilItems ?? ($estadoCivilOptions ?? ['Solteiru', 'Kazadu', 'Divorsiadu', 'Viúvu']); @endphp
                    @foreach($ecList as $ec)
                        @php
                            $val = is_array($ec) ? $ec['valor'] : (is_object($ec) ? $ec->valor : $ec);
                            $label = is_array($ec) ? (!empty($ec['descricao']) ? $ec['descricao'] : $ec['valor']) : (is_object($ec) ? (!empty($ec->descricao) ? $ec->descricao : $ec->valor) : $ec);
                        @endphp
                        <option value="{{ $val }}" {{ old('estado_civil', $funcionario->estado_civil) == $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold">Relijiaun</label>
                <select name="religiao" class="form-select">
                    <option value="">-- Hili Relijiaun --</option>
                    @php $relList = $religiaoOptions ?? ['Katolika', 'Protestante', 'Islam', 'Hindu', 'Budista', 'Seluk']; @endphp
                    @foreach($relList as $rel)
                        <option value="{{ $rel }}" {{ old('religiao', $funcionario->religiao) == $rel ? 'selected' : '' }}>{{ $rel }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-2">
                <label class="form-label small fw-bold"><i class="bi bi-droplet-fill text-danger me-1"></i>Grupu Sanguíneu</label>
                <select name="grupo_sanguineo" class="form-select">
                    <option value="">-- Hili Grupu Sanguíneu --</option>
                    @php $gsList = $grupoSanguineoOptions ?? ['O+', 'A+', 'B+', 'AB+', 'O-', 'A-', 'B-', 'AB-']; @endphp
                    @foreach($gsList as $gs)
                        <option value="{{ $gs }}" {{ old('grupo_sanguineo', $funcionario->grupo_sanguineo) == $gs ? 'selected' : '' }}>{{ $gs }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold"><i class="bi bi-card-checklist text-primary me-1"></i>No. Kartuan Eleitorál</label>
                <input type="text" name="no_cartao_eleitoral" class="form-control" value="{{ old('no_cartao_eleitoral', $funcionario->no_cartao_eleitoral) }}" placeholder="No. Kartuan Eleitorál">
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold"><i class="bi bi-shield-lock-fill text-success me-1"></i>No. NISS (Seg. Sosiál)</label>
                <input type="text" name="niss" class="form-control" value="{{ old('niss', $funcionario->niss) }}" placeholder="No. NISS Funsionáriu">
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold"><i class="bi bi-receipt text-secondary me-1"></i>No. Payroll / Vendor</label>
                <input type="text" name="no_payroll" class="form-control font-monospace" value="{{ old('no_payroll', $funcionario->no_payroll) }}" placeholder="Ex: V-889123 / Payroll No.">
            </div>

            <!-- Fatin Moris Cascade: Munisípiu -> Postu -> Suku -> Aldeia -->
            @php
                $curMorisMun = strtoupper(trim((string)old('municipio_moris', $funcionario->municipio_moris ?? '')));
                $curMorisPosto = strtoupper(trim((string)old('posto_moris', $funcionario->posto_moris ?? '')));
                $curMorisSuco = strtoupper(trim((string)old('suco_moris', $funcionario->suco_moris ?? '')));
                $curMorisAldeia = strtoupper(trim((string)old('aldeia_moris', $funcionario->aldeia_moris ?? '')));

                $mMatchedKey = null;
                foreach (array_keys($geoTree ?? []) as $k) {
                    if (strtoupper($k) === $curMorisMun) { $mMatchedKey = $k; break; }
                }
                $morisPostos = ($mMatchedKey && isset($geoTree[$mMatchedKey])) ? array_keys($geoTree[$mMatchedKey]) : [];
                sort($morisPostos);

                $pMatchedKey = null;
                foreach ($morisPostos as $pk) {
                    if (strtoupper($pk) === $curMorisPosto) { $pMatchedKey = $pk; break; }
                }
                $morisSucos = ($mMatchedKey && $pMatchedKey && isset($geoTree[$mMatchedKey][$pMatchedKey])) ? array_keys($geoTree[$mMatchedKey][$pMatchedKey]) : [];
                sort($morisSucos);

                $sMatchedKey = null;
                foreach ($morisSucos as $sk) {
                    if (strtoupper($sk) === $curMorisSuco) { $sMatchedKey = $sk; break; }
                }
                $morisAldeias = ($mMatchedKey && $pMatchedKey && $sMatchedKey && isset($geoTree[$mMatchedKey][$pMatchedKey][$sMatchedKey])) ? $geoTree[$mMatchedKey][$pMatchedKey][$sMatchedKey] : [];
                sort($morisAldeias);
            @endphp
            <div class="col-12">
                <div class="p-3 rounded-3 border bg-light">
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-geo-alt-fill text-danger me-2"></i>
                        <span class="fw-bold small text-dark text-uppercase">Fatin Moris (Cascade: Munisípiu &rarr; Postu &rarr; Suku &rarr; Aldeia)</span>
                    </div>
                    <div class="row g-2">
                        <div class="col-12 col-sm-6 col-md-3">
                            <label class="form-label small text-muted mb-1">Munisípiu Moris</label>
                            <select name="municipio_moris" id="moris_municipio" class="form-select form-select-sm">
                                <option value="">-- Hili Munisípiu --</option>
                                @foreach(array_keys($geoTree ?? []) as $mMun)
                                    <option value="{{ $mMun }}" {{ $curMorisMun === strtoupper($mMun) ? 'selected' : '' }}>{{ $mMun }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 col-md-3">
                            <label class="form-label small text-muted mb-1">Postu Administrativu</label>
                            <select name="posto_moris" id="moris_posto" class="form-select form-select-sm">
                                <option value="">-- Hili Postu --</option>
                                @foreach($morisPostos as $mPosto)
                                    <option value="{{ $mPosto }}" {{ $curMorisPosto === strtoupper($mPosto) ? 'selected' : '' }}>{{ $mPosto }}</option>
                                @endforeach
                                @if($curMorisPosto && !in_array($curMorisPosto, array_map('strtoupper', $morisPostos)))
                                    <option value="{{ old('posto_moris', $funcionario->posto_moris) }}" selected>{{ old('posto_moris', $funcionario->posto_moris) }}</option>
                                @endif
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 col-md-3">
                            <label class="form-label small text-muted mb-1">Suku Moris</label>
                            <select name="suco_moris" id="moris_suco" class="form-select form-select-sm">
                                <option value="">-- Hili Suku --</option>
                                @foreach($morisSucos as $mSuco)
                                    <option value="{{ $mSuco }}" {{ $curMorisSuco === strtoupper($mSuco) ? 'selected' : '' }}>{{ $mSuco }}</option>
                                @endforeach
                                @if($curMorisSuco && !in_array($curMorisSuco, array_map('strtoupper', $morisSucos)))
                                    <option value="{{ old('suco_moris', $funcionario->suco_moris) }}" selected>{{ old('suco_moris', $funcionario->suco_moris) }}</option>
                                @endif
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 col-md-3">
                            <label class="form-label small text-muted mb-1">Aldeia Moris</label>
                            <select name="aldeia_moris" id="moris_aldeia" class="form-select form-select-sm">
                                <option value="">-- Hili Aldeia --</option>
                                @foreach($morisAldeias as $mAldeia)
                                    <option value="{{ $mAldeia }}" {{ $curMorisAldeia === strtoupper($mAldeia) ? 'selected' : '' }}>{{ $mAldeia }}</option>
                                @endforeach
                                @if($curMorisAldeia && !in_array($curMorisAldeia, array_map('strtoupper', $morisAldeias)))
                                    <option value="{{ old('aldeia_moris', $funcionario->aldeia_moris) }}" selected>{{ old('aldeia_moris', $funcionario->aldeia_moris) }}</option>
                                @endif
                            </select>
                        </div>
                        <div class="col-12 mt-2">
                            <label class="form-label small text-muted mb-1">Fatin Moris Detallu (Ospitál / Sidade / Vila)</label>
                            <input type="text" name="fatin_moris" id="moris_fatin" class="form-control form-control-sm" value="{{ old('fatin_moris', $funcionario->fatin_moris) }}" placeholder="Ex: Hospital Nacional Guido Valadares, Díli">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2: Hela fatin & Kontaktu -->
        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-2-circle-fill text-primary me-2"></i>Hela Fatin & Kontaktu</h6>
        <div class="row g-3 mb-4">
            <!-- Hela Fatin Cascade: Munisípiu -> Postu -> Suku -> Aldeia -->
            @php
                $curHelaMun = strtoupper(trim((string)old('municipio_hela', $funcionario->municipio_hela ?? '')));
                $curHelaPosto = strtoupper(trim((string)old('posto_hela', $funcionario->posto_hela ?? '')));
                $curHelaSuco = strtoupper(trim((string)old('suco_hela', $funcionario->suco_hela ?? '')));
                $curHelaAldeia = strtoupper(trim((string)old('aldeia_hela', $funcionario->aldeia_hela ?? '')));

                $hmMatchedKey = null;
                foreach (array_keys($geoTree ?? []) as $k) {
                    if (strtoupper($k) === $curHelaMun) { $hmMatchedKey = $k; break; }
                }
                $helaPostos = ($hmMatchedKey && isset($geoTree[$hmMatchedKey])) ? array_keys($geoTree[$hmMatchedKey]) : [];
                sort($helaPostos);

                $hpMatchedKey = null;
                foreach ($helaPostos as $pk) {
                    if (strtoupper($pk) === $curHelaPosto) { $hpMatchedKey = $pk; break; }
                }
                $helaSucos = ($hmMatchedKey && $hpMatchedKey && isset($geoTree[$hmMatchedKey][$hpMatchedKey])) ? array_keys($geoTree[$hmMatchedKey][$hpMatchedKey]) : [];
                sort($helaSucos);

                $hsMatchedKey = null;
                foreach ($helaSucos as $sk) {
                    if (strtoupper($sk) === $curHelaSuco) { $hsMatchedKey = $sk; break; }
                }
                $helaAldeias = ($hmMatchedKey && $hpMatchedKey && $hsMatchedKey && isset($geoTree[$hmMatchedKey][$hpMatchedKey][$hsMatchedKey])) ? $geoTree[$hmMatchedKey][$hpMatchedKey][$hsMatchedKey] : [];
                sort($helaAldeias);
            @endphp
            <div class="col-12">
                <div class="p-3 rounded-3 border bg-light">
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-house-door-fill text-success me-2"></i>
                        <span class="fw-bold small text-dark text-uppercase">Hela Fatin Atual (Cascade: Munisípiu &rarr; Postu &rarr; Suku &rarr; Aldeia)</span>
                    </div>
                    <div class="row g-2">
                        <div class="col-12 col-sm-6 col-md-3">
                            <label class="form-label small text-muted mb-1">Munisípiu Hela</label>
                            <select name="municipio_hela" id="hela_municipio" class="form-select form-select-sm">
                                <option value="">-- Hili Munisípiu Hela --</option>
                                @foreach(array_keys($geoTree ?? []) as $hMun)
                                    <option value="{{ $hMun }}" {{ $curHelaMun === strtoupper($hMun) ? 'selected' : '' }}>{{ $hMun }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 col-md-3">
                            <label class="form-label small text-muted mb-1">Postu Administrativu</label>
                            <select name="posto_hela" id="hela_posto" class="form-select form-select-sm">
                                <option value="">-- Hili Postu --</option>
                                @foreach($helaPostos as $hPosto)
                                    <option value="{{ $hPosto }}" {{ $curHelaPosto === strtoupper($hPosto) ? 'selected' : '' }}>{{ $hPosto }}</option>
                                @endforeach
                                @if($curHelaPosto && !in_array($curHelaPosto, array_map('strtoupper', $helaPostos)))
                                    <option value="{{ old('posto_hela', $funcionario->posto_hela) }}" selected>{{ old('posto_hela', $funcionario->posto_hela) }}</option>
                                @endif
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 col-md-3">
                            <label class="form-label small text-muted mb-1">Suku Hela</label>
                            <select name="suco_hela" id="hela_suco" class="form-select form-select-sm">
                                <option value="">-- Hili Suku --</option>
                                @foreach($helaSucos as $hSuco)
                                    <option value="{{ $hSuco }}" {{ $curHelaSuco === strtoupper($hSuco) ? 'selected' : '' }}>{{ $hSuco }}</option>
                                @endforeach
                                @if($curHelaSuco && !in_array($curHelaSuco, array_map('strtoupper', $helaSucos)))
                                    <option value="{{ old('suco_hela', $funcionario->suco_hela) }}" selected>{{ old('suco_hela', $funcionario->suco_hela) }}</option>
                                @endif
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 col-md-3">
                            <label class="form-label small text-muted mb-1">Aldeia Hela</label>
                            <select name="aldeia_hela" id="hela_aldeia" class="form-select form-select-sm">
                                <option value="">-- Hili Aldeia --</option>
                                @foreach($helaAldeias as $hAldeia)
                                    <option value="{{ $hAldeia }}" {{ $curHelaAldeia === strtoupper($hAldeia) ? 'selected' : '' }}>{{ $hAldeia }}</option>
                                @endforeach
                                @if($curHelaAldeia && !in_array($curHelaAldeia, array_map('strtoupper', $helaAldeias)))
                                    <option value="{{ old('aldeia_hela', $funcionario->aldeia_hela) }}" selected>{{ old('aldeia_hela', $funcionario->aldeia_hela) }}</option>
                                @endif
                            </select>
                        </div>
                        <div class="col-12 mt-2">
                            <label class="form-label small text-muted mb-1">Enderesu Kompletu (Rua / Bairru / No. Uma)</label>
                            <input type="text" name="hela_fatin" id="hela_fatin" class="form-control form-control-sm" value="{{ old('hela_fatin', $funcionario->hela_fatin) }}" placeholder="Ex: Rua 30 de Agosto, Bairro Comoro No. 12">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold">Númeru Telemóvel</label>
                <input type="text" name="numero_mobile" class="form-control" value="{{ old('numero_mobile', $funcionario->numero_mobile) }}" placeholder="+670 77xxxxxx">
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold">Email Ofisiál</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $funcionario->email) }}" placeholder="funsionariu@mi.gov.tl">
            </div>
            <div class="col-12 col-md-2">
                <label class="form-label small fw-bold"><i class="bi bi-bank2 text-primary me-1"></i>Banku *</label>
                <select name="banco" class="form-select" required>
                    <option value="">-- Hili Banku --</option>
                    @php 
                        $currentBank = old('banco', $funcionario->banco); 
                        $bankList = $bancoOptions ?? ['BNU Timor', 'Mandiri Dili', 'BNCTL', 'BRI Timor-Leste', 'Telemor Mosan', 'Seluk'];
                        if (!empty($currentBank) && !in_array($currentBank, $bankList)) {
                            $bankList[] = $currentBank;
                        }
                    @endphp
                    @foreach($bankList as $bk)
                        <option value="{{ $bk }}" {{ $currentBank == $bk ? 'selected' : '' }}>{{ $bk }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-2">
                <label class="form-label small fw-bold"><i class="bi bi-credit-card-2-front text-secondary me-1"></i>Númeru Kontu Banku</label>
                <input type="text" name="numero_rekening_banco" class="form-control font-monospace" value="{{ old('numero_rekening_banco', $funcionario->numero_rekening_banco) }}" placeholder="Ex: 001-2345678-9">
            </div>
            <div class="col-12 col-md-2">
                <label class="form-label small fw-bold"><i class="bi bi-globe2 text-secondary me-1"></i>Númeru IBAN</label>
                <input type="text" name="iban" class="form-control font-monospace" value="{{ old('iban', $funcionario->iban) }}" placeholder="Ex: TP2100010001234567890">
            </div>

            <!-- Kontaktu Emerjénsia (Table 1EMERCENCIA1 & RELAÇÃO) -->
            <div class="col-12">
                <div class="p-3 rounded-3 border bg-light bg-opacity-75">
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-telephone-plus-fill text-danger me-2"></i>
                        <span class="fw-bold small text-dark text-uppercase">Kontaktu Emerjénsia (Pessoa de Contacto em Caso de Emergência)</span>
                    </div>
                    <div class="row g-2">
                        <div class="col-12 col-md-5">
                            <label class="form-label small text-muted mb-1"><i class="bi bi-person-fill text-primary me-1"></i>Naran Kontaktu</label>
                            <input type="text" name="naran_kontaktu_emergencia" class="form-control form-control-sm" value="{{ old('naran_kontaktu_emergencia', $funcionario->naran_kontaktu_emergencia) }}" placeholder="Ex: Maria Helena dos Santos">
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label small text-muted mb-1"><i class="bi bi-heart-half text-danger me-1"></i>Relasaun</label>
                            <select name="relasaun_emergencia" class="form-select form-select-sm">
                                <option value="">-- Hili Relasaun --</option>
                                @php 
                                    $currentRel = old('relasaun_emergencia', $funcionario->relasaun_emergencia); 
                                    $relDef = ['AMAN', 'INAN', 'LAEN', 'FEN', 'OAN MANE', 'OAN FETO', 'MAUN', 'BIN', 'ALIN', 'TIU', 'TIA', 'PRIMU', 'PRIMA', 'Seluk'];
                                    $relList = $relasaunOptions ?? $relDef;
                                    if (!empty($currentRel) && !in_array($currentRel, $relList)) {
                                        $relList[] = $currentRel;
                                    }
                                @endphp
                                @foreach($relList as $rel)
                                    <option value="{{ $rel }}" {{ (strcasecmp((string)$currentRel, (string)$rel) === 0) ? 'selected' : '' }}>{{ $rel }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label small text-muted mb-1"><i class="bi bi-telephone-fill text-success me-1"></i>Númeru Emerjénsia</label>
                            <input type="text" name="numero_emergencia" class="form-control form-control-sm" value="{{ old('numero_emergencia', $funcionario->numero_emergencia) }}" placeholder="+670 77xxxxxx">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 3: Profissional -->
        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-3-circle-fill text-primary me-2"></i>Kargu, Funsaun & Kategoria Salariál</h6>
        <div class="row g-3 mb-4">
            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold"><i class="bi bi-building-fill text-primary me-1"></i>Fatin Servisu *</label>
                <select name="fatin_servisu" id="fatin_servisu_select" class="form-select" required>
                    <option value="">-- Hili Fatin Servisu --</option>
                    @php 
                        $rawFatin = old('fatin_servisu', $funcionario->fatin_servisu ?? ''); 
                        $isNac = in_array(strtolower((string)$rawFatin), ['nasionál', 'nasional']);
                        $isMun = in_array(strtolower((string)$rawFatin), ['munisípiu', 'munisipiu', 'municipio']);
                    @endphp
                    <option value="Nasionál" {{ $isNac ? 'selected' : '' }}>Nasionál</option>
                    <option value="Munisípiu" {{ $isMun ? 'selected' : '' }}>Munisípiu</option>
                </select>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold"><i class="bi bi-geo-alt-fill text-danger me-1"></i>Munisípiu Servisu *</label>
                <select name="distrito_servisu" id="distrito_servisu_select" class="form-select" required>
                    <option value="">-- Hili Munisípiu Servisu --</option>
                    @php 
                        $currentMun = old('distrito_servisu', $funcionario->distrito_servisu ?? ''); 
                    @endphp
                    @foreach(['Díli', 'Aileu', 'Ainaro', 'Baucau', 'Bobonaro', 'Covalima', 'Ermera', 'Lautém', 'Liquiçá', 'Manatuto', 'Manufahi', 'Oé-Cusse (RAEOA)', 'Viqueque', 'Atauro'] as $mun)
                        <option value="{{ $mun }}" {{ (strcasecmp((string)$currentMun, (string)$mun) === 0 || ($currentMun == 'Dili' && $mun == 'Díli')) ? 'selected' : '' }}>{{ $mun }}</option>
                    @endforeach
                </select>
                <small class="text-muted" id="mun_servisu_help" style="font-size: 0.73rem;">Munisípiu fatin servisu funsionáriu.</small>
            </div>

            <div class="col-12 col-md-12">
                <label class="form-label small fw-bold"><i class="bi bi-geo-fill text-info me-1"></i>Lokalizasaun Edifísiu</label>
                <input type="text" name="lokalizasaun_edifisiu" class="form-control" value="{{ old('lokalizasaun_edifisiu', $funcionario->lokalizasaun_edifisiu) }}" placeholder="Ex: Edifísiu Sentrál MI - Vila Verde, Kaikoli, etc.">
            </div>

            <!-- Kargo Actual (Antes de Diresaun Jerál / Gabinete) -->
            <div class="col-12 col-md-12">
                <label class="form-label small fw-bold"><i class="bi bi-person-workspace text-primary me-1"></i>Kargo Actual</label>
                <select name="kargo_actual" id="kargo_actual" class="form-select @error('kargo_actual') is-invalid @enderror">
                    <option value="">-- Hili Kargo Actual --</option>
                    @php
                        $kargoDefaults = [
                            'Ministro (a)',
                            'Chefe Gabinete',
                            'Diretor (a) Geral',
                            'Inspector (a) Geral',
                            'Diretor Nacional (a)',
                            'Diretor (a) Nacional',
                            'Sub Inspector (a) Geral',
                            'Sub-Inspector (a) Geral',
                            'Diretor (a) Distrital',
                            'Chefe Departamento',
                            'Chefe Seccao',
                            'Assessor (a)',
                            'Técnico (a) Superior',
                            'Técnico (a)',
                            'Ofisiál',
                            'Assistente / Apoio',
                            'Guarda',
                            'Sem Cargo',
                            'Seluk'
                        ];
                        $kargoOptions = $kargoActualOptions ?? $kargoDefaults;
                        if (!in_array('Guarda', $kargoOptions)) {
                            array_splice($kargoOptions, count($kargoOptions) - 2, 0, ['Guarda']);
                        }
                        $currKargo = old('kargo_actual', $funcionario->kargo_actual ?? '');
                        if (!empty($currKargo) && !in_array($currKargo, $kargoOptions)) {
                            $kargoOptions[] = $currKargo;
                        }
                    @endphp
                    @foreach($kargoOptions as $ko)
                        <option value="{{ $ko }}" {{ (strcasecmp((string)$currKargo, (string)$ko) === 0) ? 'selected' : '' }}>
                            {{ $ko }}
                        </option>
                    @endforeach
                </select>
                @error('kargo_actual')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted" style="font-size: 0.73rem;">Kargu estuturál / xefia atual tuir tabela Cargo.</small>
            </div>

            <!-- Diresaun Jerál (Cascade Level 1) -->
            @php
                $curDg = old('diresaun_geral', $funcionario->diresaun_geral ?? '');
                $curDn = old('diresaun_nacional', $funcionario->diresaun_nacional ?? '');
                $curDep = old('departamento', $funcionario->departamento ?? ($funcionario->departamentu ?? ''));

                if (empty($curDg) && !empty($curDn)) {
                    if (isset($dnToDg[$curDn])) {
                        $curDg = $dnToDg[$curDn];
                    } else {
                        foreach ($dnToDg ?? [] as $dnK => $dgV) {
                            if (strcasecmp($dnK, $curDn) === 0 || stripos($dnK, $curDn) !== false || stripos($curDn, $dnK) !== false) {
                                $curDg = $dgV;
                                break;
                            }
                        }
                    }
                }

                $availDns = [];
                if (!empty($curDg) && isset($orgTree[$curDg])) {
                    $availDns = array_keys($orgTree[$curDg]);
                }

                $availDeps = [];
                if (!empty($curDn)) {
                    if (isset($dnToDeps[$curDn])) {
                        $availDeps = $dnToDeps[$curDn];
                    } else {
                        foreach ($dnToDeps ?? [] as $dnK => $deps) {
                            if (strcasecmp($dnK, $curDn) === 0 || stripos($dnK, $curDn) !== false || stripos($curDn, $dnK) !== false) {
                                $availDeps = $deps;
                                break;
                            }
                        }
                    }
                }
            @endphp
            <div class="col-12 col-md-4">
                <label class="form-label small fw-bold"><i class="bi bi-buildings-fill text-primary me-1"></i>Diresaun Jerál / Gabinete *</label>
                @if(!empty($scopedDg))
                    <select id="diresaun_geral" class="form-select bg-light text-muted fw-bold @error('diresaun_geral') is-invalid @enderror" disabled style="cursor: not-allowed;" title="Diresaun Jerál labele edita (tuir konta Admin DNRH)">
                        <option value="{{ $scopedDg }}" selected>{{ $scopedDg }}</option>
                    </select>
                    <input type="hidden" name="diresaun_geral" value="{{ $scopedDg }}">
                @else
                    <select name="diresaun_geral" id="diresaun_geral" class="form-select @error('diresaun_geral') is-invalid @enderror" required>
                        <option value="">-- Hili Diresaun Jerál / Gabinete --</option>
                        @if(isset($orgTree) && count($orgTree) > 0)
                            @foreach(array_keys($orgTree) as $dgName)
                                <option value="{{ $dgName }}" {{ (strcasecmp((string)$curDg, (string)$dgName) === 0 || stripos($dgName, (string)$curDg) !== false) ? 'selected' : '' }}>
                                    {{ $dgName }}
                                </option>
                            @endforeach
                        @elseif(isset($diresoensGerais))
                            @foreach($diresoensGerais as $dg)
                                <option value="{{ $dg->naran }}" {{ (strcasecmp((string)$curDg, (string)$dg->naran) === 0 || stripos($dg->naran, (string)$curDg) !== false) ? 'selected' : '' }}>
                                    {{ $dg->naran }}
                                </option>
                            @endforeach
                        @endif
                        <option value="Diretu ba Ministériu / Gabinete" {{ $curDg == 'Diretu ba Ministériu / Gabinete' ? 'selected' : '' }}>
                            Diretu ba Ministériu / Gabinete
                        </option>
                    </select>
                @endif
                @error('diresaun_geral')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted" style="font-size: 0.73rem;">
                    @if(!empty($scopedDg))
                        <i class="bi bi-lock-fill text-warning me-1"></i>Kampu ne'e xaveadu (la bele edita) tuir ita-nia Diresaun Jerál.
                    @else
                        Kampu obrigatóriu tuir estrutura ministériu.
                    @endif
                </small>
            </div>

            <!-- Diresaun Nasionál (Cascade Level 2) -->
            <div class="col-12 col-md-4">
                <label class="form-label small fw-bold"><i class="bi bi-diagram-3-fill text-primary me-1"></i>Diresaun Nasionál <span class="text-muted fw-normal" style="font-size: 0.75rem;">(Opcional)</span></label>
                @if(!empty($scopedDn))
                    <select id="diresaun_nacional" class="form-select bg-light text-muted fw-bold @error('diresaun_nacional') is-invalid @enderror" disabled style="cursor: not-allowed;" title="Diresaun Nasionál labele edita (tuir konta Admin DNRH)">
                        <option value="{{ $scopedDn }}" selected>{{ $scopedDn }}</option>
                    </select>
                    <input type="hidden" name="diresaun_nacional" value="{{ $scopedDn }}">
                @else
                    <select name="diresaun_nacional" id="diresaun_nacional" class="form-select @error('diresaun_nacional') is-invalid @enderror">
                        <option value="">-- Hili Diresaun Nasionál (Se Iha / Opcional) --</option>
                        @php $dnMatched = false; @endphp
                        @if(!empty($curDg) && !empty($availDns))
                            @foreach($availDns as $dnName)
                                @php
                                    $isSel = (strcasecmp((string)$curDn, (string)$dnName) === 0 || stripos($dnName, (string)$curDn) !== false || stripos((string)$curDn, $dnName) !== false);
                                    if ($isSel) $dnMatched = true;
                                @endphp
                                <option value="{{ $dnName }}" {{ $isSel ? 'selected' : '' }}>{{ $dnName }}</option>
                            @endforeach
                        @else
                            @foreach($orgTree ?? [] as $dgName => $dns)
                                <optgroup label="{{ $dgName }}">
                                    @foreach(array_keys($dns) as $dnName)
                                        @php
                                            $isSel = (strcasecmp((string)$curDn, (string)$dnName) === 0 || stripos($dnName, (string)$curDn) !== false || stripos((string)$curDn, $dnName) !== false);
                                            if ($isSel) $dnMatched = true;
                                        @endphp
                                        <option value="{{ $dnName }}" {{ $isSel ? 'selected' : '' }}>{{ $dnName }}</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        @endif
                        @if(!empty($curDn) && !$dnMatched)
                            <option value="{{ $curDn }}" selected>{{ $curDn }} (Dadus Atual)</option>
                        @endif
                    </select>
                @endif
                <small class="text-muted" style="font-size: 0.73rem;">
                    @if(!empty($scopedDn))
                        <i class="bi bi-lock-fill text-warning me-1"></i>Kampu ne'e xaveadu (la bele edita) tuir ita-nia Diresaun Nasionál.
                    @else
                        Opcional: Bele mamuk se funsionáriu subordina diretu ba Diresaun Jerál / Gabinete.
                    @endif
                </small>
            </div>

            <!-- Departamentu (Cascade Level 3) -->
            <div class="col-12 col-md-4">
                <label class="form-label small fw-bold"><i class="bi bi-diagram-2 text-primary me-1"></i>Departamentu <span class="text-muted fw-normal" style="font-size: 0.75rem;">(Opcional)</span></label>
                <select name="departamento" id="departamento" class="form-select @error('departamento') is-invalid @enderror">
                    <option value="">-- Hili Departamentu (Se Iha / Opcional) --</option>
                    @php $depMatched = false; @endphp
                    @foreach($availDeps as $depName)
                        @php
                            $isSel = (strcasecmp((string)$curDep, (string)$depName) === 0 || stripos($depName, (string)$curDep) !== false || stripos((string)$curDep, $depName) !== false);
                            if ($isSel) $depMatched = true;
                        @endphp
                        <option value="{{ $depName }}" {{ $isSel ? 'selected' : '' }}>{{ $depName }}</option>
                    @endforeach
                    @if(!empty($curDep) && !$depMatched && $curDep !== '-- Hili Departamentu --')
                        <option value="{{ $curDep }}" selected>{{ $curDep }} (Dadus Atual)</option>
                    @endif
                </select>
                <small class="text-muted" style="font-size: 0.73rem;">Opcional: Bele mamuk se la'ós nivel departamentu.</small>
            </div>

            <!-- Secção (Cascade Level 4 - after Departamentu) -->
            <div class="col-12 col-md-4">
                @php
                    $curSec = old('seccao', $funcionario->seccao ?? '');
                    $availSecs = [];
                    if (!empty($curDep) && isset($depToSeccaos) && isset($depToSeccaos[$curDep])) {
                        $availSecs = $depToSeccaos[$curDep];
                    }
                @endphp
                <label class="form-label small fw-bold"><i class="bi bi-folder2-open text-info me-1"></i>Secção <span class="text-muted fw-normal" style="font-size: 0.75rem;">(Opcional)</span></label>
                <select name="seccao" id="seccao" class="form-select @error('seccao') is-invalid @enderror" {{ empty($curDep) ? 'disabled' : '' }}>
                    @if(empty($curDep))
                        <option value="">-- Hili Departamentu uluk --</option>
                    @else
                        <option value="">-- Hili Secção (Se Iha / Opcional) --</option>
                        @php $secMatched = false; @endphp
                        @foreach($availSecs as $secName)
                            @php
                                $isSecSel = (strcasecmp((string)$curSec, (string)$secName) === 0);
                                if ($isSecSel) $secMatched = true;
                            @endphp
                            <option value="{{ $secName }}" {{ $isSecSel ? 'selected' : '' }}>{{ $secName }}</option>
                        @endforeach
                        @if(!empty($curSec) && !$secMatched)
                            <option value="{{ $curSec }}" selected>{{ $curSec }} (Dadus Atual)</option>
                        @endif
                    @endif
                </select>
                <small class="text-muted" style="font-size: 0.73rem;">Okaizionál: Sei ativu hafoin hili Departamentu.</small>
                @error('seccao')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Kolokasaun Guarda (Kampu Adisionál kuandu Kargo Actual = Guarda) -->
            <div class="col-12" id="container_colocacao_guarda" style="display: none;">
                <div class="p-3 rounded-3 border border-primary bg-primary bg-opacity-10 shadow-sm mb-2">
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-shield-shaded text-primary me-2 fs-5"></i>
                        <span class="fw-bold small text-primary text-uppercase">Informasaun Kolokasaun Guarda</span>
                    </div>
                    <div class="row g-2">
                        <!-- 1. Kategoria Kolokasaun -->
                        <div class="col-12 col-md-3">
                            <label class="form-label small fw-bold">Kategoria Kolokasaun *</label>
                            <select name="categoria_colocacao" id="categoria_colocacao" class="form-select form-select-sm">
                                <option value="">-- Hili Kategoria Kolokasaun --</option>
                                <option value="Nasionál" {{ old('categoria_colocacao', $funcionario->categoria_colocacao ?? '') == 'Nasionál' ? 'selected' : '' }}>Nasionál</option>
                                <option value="Munisípiu" {{ old('categoria_colocacao', $funcionario->categoria_colocacao ?? '') == 'Munisípiu' ? 'selected' : '' }}>Munisípiu</option>
                                <option value="Postu Administrativu" {{ old('categoria_colocacao', $funcionario->categoria_colocacao ?? '') == 'Postu Administrativu' ? 'selected' : '' }}>Postu Administrativu</option>
                            </select>
                            <small class="text-muted" style="font-size: 0.72rem;">Nivel kolokasaun ba Guarda.</small>
                        </div>

                        <!-- 2. Munisípiu Kolokasaun -->
                        <div class="col-12 col-md-3" id="box_municipio_colocacao" style="display: none;">
                            <label class="form-label small fw-bold"><i class="bi bi-geo-alt-fill text-danger me-1"></i>Munisípiu</label>
                            <select name="municipio_colocacao" id="municipio_colocacao" class="form-select form-select-sm">
                                <option value="">-- Hili Munisípiu --</option>
                                @php
                                    $savedMun = old('municipio_colocacao', $funcionario->municipio_colocacao ?? '');
                                @endphp
                                @foreach(array_keys($geoTree ?? []) as $m)
                                    @if($m !== 'EXTRAGEIRO')
                                        <option value="{{ $m }}" {{ (strtoupper((string)$savedMun) === strtoupper($m) || (stripos($m, (string)$savedMun) !== false && !empty($savedMun))) ? 'selected' : '' }}>{{ $m }}</option>
                                    @endif
                                @endforeach
                            </select>
                            <small class="text-muted" style="font-size: 0.72rem;">Munisípiu fatin kolokasaun (tuir tabela Munisípiu).</small>
                        </div>

                        <!-- 3. Postu Kolokasaun (Cascades from Munisípiu) -->
                        <div class="col-12 col-md-3" id="box_posto_colocacao" style="display: none;">
                            <label class="form-label small fw-bold"><i class="bi bi-pin-map-fill text-warning me-1"></i>Postu Administrativu</label>
                            <select name="posto_colocacao" id="posto_colocacao" class="form-select form-select-sm" data-initial="{{ old('posto_colocacao', $funcionario->posto_colocacao ?? '') }}">
                                <option value="">-- Hili Postu --</option>
                                @if(!empty(old('posto_colocacao', $funcionario->posto_colocacao ?? '')))
                                    <option value="{{ old('posto_colocacao', $funcionario->posto_colocacao ?? '') }}" selected>{{ old('posto_colocacao', $funcionario->posto_colocacao ?? '') }}</option>
                                @endif
                            </select>
                            <small class="text-muted" style="font-size: 0.72rem;">Postu administrativu (cascade husi Munisípiu).</small>
                        </div>

                        <!-- 4. Fatin Kolokasaun (Manual) -->
                        <div class="col-12 col-md-3" id="box_fatin_colocacao">
                            <label class="form-label small fw-bold"><i class="bi bi-geo-fill text-primary me-1"></i>Fatin Kolokasaun</label>
                            <input type="text" name="fatin_colocacao" id="fatin_colocacao" class="form-control form-control-sm" value="{{ old('fatin_colocacao', $funcionario->fatin_colocacao ?? '') }}" placeholder="Ex: Palásiu Governu, Batugade...">
                            <small class="text-muted" style="font-size: 0.72rem;">Prenxe fatin espesífiku (Manual).</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Klasifikasaun Servisu -->
            <div class="col-12 col-md-4">
                <label class="form-label small fw-bold"><i class="bi bi-tags-fill text-primary me-1"></i>Klasifikasaun Servisu</label>
                <select name="klasifikasaun_servisu" id="klasifikasaun_servisu" class="form-select">
                    <option value="">-- Hili Klasifikasaun Servisu --</option>
                    @php 
                        $currentKlas = old('klasifikasaun_servisu', $funcionario->klasifikasaun_servisu ?? ($funcionario->categoria ?? ''));
                        $ksDefaults = ['Funsionáriu Públiku', 'Lateral Entry', 'Apontamento Polítiku', 'Ajente Administrasaun Públika', 'Bens de Servisu', 'Assessor Nasional', 'Termu Sértu', 'Assesor Internasional', 'Seluk'];
                        $ksList = $klasifikasaunServisuOptions ?? $ksDefaults;
                        if (!empty($currentKlas) && !in_array($currentKlas, $ksList)) {
                            $ksList[] = $currentKlas;
                        }
                    @endphp
                    @foreach($ksList as $klas)
                        <option value="{{ $klas }}" {{ $currentKlas == $klas ? 'selected' : '' }}>{{ $klas }}</option>
                    @endforeach
                </select>
                <small class="text-muted" style="font-size: 0.72rem;">Kategoria servisu funsionáriu.</small>
                <div class="mt-2 pt-2 border-top">
                    <label for="data_valido" class="form-label small fw-bold mb-1"><i class="bi bi-calendar2-check text-primary me-1"></i>Data Valido</label>
                    <input type="date" name="data_valido" id="data_valido" class="form-control form-control-sm" value="{{ old('data_valido', $funcionario->data_valido ? $funcionario->data_valido->format('Y-m-d') : '') }}">
                    <small class="text-muted" style="font-size: 0.71rem;">Data válidu ba ID Card / Kontratu (DD/MM/YYYY).</small>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <label class="form-label small fw-bold">Relasaun Jurídiku *</label>
                <select name="relasaun_juridiku" class="form-select" required>
                    <option value="">-- Hili Relasaun Jurídiku * --</option>
                    @php 
                        $currentRj = old('relasaun_juridiku', $funcionario->relasaun_juridiku);
                        $rjDefaults = ['Permanente', 'Contrato de Trabalho', 'Nomeação Política', 'Comissão de Serviço', 'Requisitado', 'Regime Especial', 'Seluk'];
                        $rjList = $relasaunJuridikuOptions ?? $rjDefaults;
                        if (!empty($currentRj) && !in_array($currentRj, $rjList)) {
                            $rjList[] = $currentRj;
                        }
                    @endphp
                    @foreach($rjList as $rj)
                        <option value="{{ $rj }}" {{ $currentRj == $rj ? 'selected' : '' }}>{{ $rj }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-4 {{ old('status_servisu', $funcionario->status_servisu ?? '') === 'Falecidu' ? 'border border-danger p-2 rounded-3 bg-danger bg-opacity-10' : '' }}" id="box_status_servisu">
                <label class="form-label small fw-bold {{ old('status_servisu', $funcionario->status_servisu ?? '') === 'Falecidu' ? 'text-danger fw-bold' : '' }}" id="label_status_servisu">
                    <i class="bi bi-person-check-fill text-success me-1"></i>Status Servisu *
                    <span id="badge_falecidu_indicator" class="badge bg-danger ms-2 {{ old('status_servisu', $funcionario->status_servisu ?? '') === 'Falecidu' ? '' : 'd-none' }}"><i class="bi bi-flower1 me-1"></i>Falecidu</span>
                </label>
                <select name="status_servisu" id="status_servisu" class="form-select {{ old('status_servisu', $funcionario->status_servisu ?? '') === 'Falecidu' ? 'bg-danger text-white border-danger fw-bold' : '' }}" required onchange="window.handleStatusServisuChange ? window.handleStatusServisuChange(this) : null" style="{{ old('status_servisu', $funcionario->status_servisu ?? '') === 'Falecidu' ? 'background-color: #dc3545; color: #ffffff;' : '' }}">
                    <option value="">-- Hili Status Servisu * --</option>
                    @php 
                        $currentStat = old('status_servisu', $funcionario->status_servisu ?? '');
                        $statDefaults = [
                            ['valor' => 'Ativu', 'descricao' => 'Ativu (Em Funções)', 'codigo' => 'SS001'],
                            ['valor' => 'Lisensa', 'descricao' => 'Lisensa (Em Licença)', 'codigo' => 'SS002'],
                            ['valor' => 'Afastadu', 'descricao' => 'Afastadu', 'codigo' => 'SS003'],
                            ['valor' => 'Falecidu', 'descricao' => 'Falecidu', 'codigo' => 'SS004'],
                            ['valor' => 'Reformadu', 'descricao' => 'Reformadu (Aposentado)', 'codigo' => 'SS005'],
                            ['valor' => 'Suspensaun', 'descricao' => 'Suspensaun (Suspenso)', 'codigo' => 'SS006'],
                        ];
                        $statList = !empty($statusServisuItems) ? $statusServisuItems : $statDefaults;
                        $statValues = array_map(function($i) { return is_array($i) ? ($i['valor'] ?? '') : (is_object($i) ? $i->valor : (string)$i); }, $statList);
                        if (!empty($currentStat) && !in_array($currentStat, $statValues)) {
                            $statList[] = ['valor' => $currentStat, 'descricao' => $currentStat, 'codigo' => 'CUSTOM'];
                        }
                    @endphp
                    @foreach($statList as $sItem)
                        @php
                            $sVal = is_array($sItem) ? ($sItem['valor'] ?? '') : (is_object($sItem) ? $sItem->valor : (string)$sItem);
                            $sDesc = is_array($sItem) ? ($sItem['descricao'] ?? $sVal) : (is_object($sItem) ? ($sItem->descricao ?? $sVal) : (string)$sItem);
                            $sCod = is_array($sItem) ? ($sItem['codigo'] ?? '') : (is_object($sItem) ? ($sItem->codigo ?? '') : '');
                            $isSSel = (strcasecmp((string)$currentStat, (string)$sVal) === 0);
                        @endphp
                        <option value="{{ $sVal }}" data-codigo="{{ $sCod }}" {{ $isSSel ? 'selected' : '' }}>
                            {{ $sDesc ?: $sVal }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Field Data Falecidu (Aparece bainhira Falecidu) -->
            <div class="col-12 col-md-4 {{ old('status_servisu', $funcionario->status_servisu) === 'Falecidu' ? '' : 'd-none' }}" id="box_data_falecidu">
                <label class="form-label small fw-bold text-danger"><i class="bi bi-calendar-x-fill text-danger me-1"></i>Data Falecidu <span class="text-danger">*</span></label>
                <input type="date" name="data_falecidu" id="data_falecidu" class="form-control border-danger @error('data_falecidu') is-invalid @enderror" value="{{ old('data_falecidu', $funcionario->data_falecidu ? $funcionario->data_falecidu->format('Y-m-d') : '') }}" onchange="window.calcIdadeIkus ? window.calcIdadeIkus() : null" oninput="window.calcIdadeIkus ? window.calcIdadeIkus() : null">
                <small id="err_data_falecidu" class="text-danger fw-semibold d-none" style="font-size: 0.72rem;"></small>
                <small class="text-danger d-block" style="font-size: 0.72rem;"><i class="bi bi-info-circle me-1"></i>Data bainhira funsionáriu hakotu iis.</small>
                @error('data_falecidu')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <!-- Field Idade Ikus (Data Moris to'o Data Falecidu) -->
            <div class="col-12 col-md-4 {{ old('status_servisu', $funcionario->status_servisu) === 'Falecidu' ? '' : 'd-none' }}" id="box_idade_ikus">
                <label class="form-label small fw-bold text-danger"><i class="bi bi-hourglass-bottom text-danger me-1"></i>Idade Ikus <span class="badge bg-danger">Falecidu</span></label>
                <div class="input-group">
                    <input type="number" name="idade_ikus" id="idade_ikus" class="form-control bg-danger-subtle fw-bold text-danger border-danger" readonly value="{{ old('idade_ikus', $funcionario->idade_ikus) }}" placeholder="Kalkula Otomátiku">
                    <span class="input-group-text bg-danger text-white border-danger">Tinan</span>
                </div>
                <small class="text-danger" style="font-size: 0.72rem;"><i class="bi bi-info-circle me-1"></i>Kalkula husi Data Moris to'o Data Falecidu (Read Only).</small>
            </div>

            <!-- Dynamic Conditional Fields based on Status Servisu (PRD Implementation) -->
            @php
                $initialStat = old('status_servisu', $funcionario->status_servisu ?? 'Ativu');
                $isConditionalStat = in_array($initialStat, [
                    'Lisensa Ho Vensimentu', 'Lisensa La Ho Vensimentu', 'Transferensia',
                    'Reformadu', 'Suspensaun', 'Inatividade', 'Demisaun', 'Destakamentu', 'Permuta'
                ]);
            @endphp
            <div id="box_status_conditional_container" class="col-12 p-3 my-2 rounded-3 border bg-light shadow-sm {{ $isConditionalStat ? '' : 'd-none' }}">
                <div class="d-flex align-items-center mb-2 pb-2 border-bottom">
                    <i class="bi bi-info-circle-fill text-primary me-2 fs-5"></i>
                    <div>
                        <strong class="text-dark" id="status_conditional_title">Informasaun Detallu Status Servisu: <span class="text-primary" id="status_conditional_name">{{ $initialStat }}</span></strong>
                        <div class="small text-muted" id="status_conditional_subtitle">Formuláriu dinámiku tuir kondisaun status funsionáriu nian.</div>
                    </div>
                </div>
                <div class="row g-3">
                    <!-- Dynamic Date Picker -->
                    <div class="col-12 col-md-4" id="box_data_status">
                        <label class="form-label small fw-bold" id="label_data_status"><i class="bi bi-calendar-event text-primary me-1"></i><span id="text_label_data_status">Data {{ $initialStat }}</span> <span class="text-danger">*</span></label>
                        <input type="date" name="data_status" id="data_status" class="form-control @error('data_status') is-invalid @enderror" value="{{ old('data_status', $funcionario->data_status ? $funcionario->data_status->format('Y-m-d') : '') }}">
                        <small class="text-muted d-block mt-1" style="font-size: 0.73rem;" id="help_data_status">Data efektivu ba status {{ $initialStat }}.</small>
                        @error('data_status')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Dropdown Tipo Suspensaun (shown only for Suspensaun) -->
                    <div class="col-12 col-md-4 {{ $initialStat === 'Suspensaun' ? '' : 'd-none' }}" id="box_tipo_suspensaun">
                        <label class="form-label small fw-bold"><i class="bi bi-exclamation-octagon-fill text-warning me-1"></i>Tipo Suspensaun <span class="text-danger">*</span></label>
                        <select name="tipo_suspensaun" id="tipo_suspensaun" class="form-select @error('tipo_suspensaun') is-invalid @enderror">
                            <option value="">-- Hili Tipo Suspensaun --</option>
                            <option value="20-120" {{ old('tipo_suspensaun', $funcionario->tipo_suspensaun) === '20-120' ? 'selected' : '' }}>20-120</option>
                            <option value="121-240" {{ old('tipo_suspensaun', $funcionario->tipo_suspensaun) === '121-240' ? 'selected' : '' }}>121-240</option>
                        </select>
                        <small class="text-muted d-block mt-1" style="font-size: 0.73rem;">Periudu loron suspensaun disiplinár.</small>
                        @error('tipo_suspensaun')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Dropdown Tipo Inatividade (shown only for Inatividade) -->
                    <div class="col-12 col-md-4 {{ $initialStat === 'Inatividade' ? '' : 'd-none' }}" id="box_tipo_inatividade">
                        <label class="form-label small fw-bold"><i class="bi bi-pause-circle-fill text-secondary me-1"></i>Tipo Inatividade <span class="text-danger">*</span></label>
                        <select name="tipo_inatividade" id="tipo_inatividade" class="form-select @error('tipo_inatividade') is-invalid @enderror">
                            <option value="">-- Hili Tipo Inatividade --</option>
                            <option value="Periudu Tinan 1" {{ old('tipo_inatividade', $funcionario->tipo_inatividade) === 'Periudu Tinan 1' ? 'selected' : '' }}>Periudu Tinan 1</option>
                            <option value="Periudu Tinan 2" {{ old('tipo_inatividade', $funcionario->tipo_inatividade) === 'Periudu Tinan 2' ? 'selected' : '' }}>Periudu Tinan 2</option>
                        </select>
                        <small class="text-muted d-block mt-1" style="font-size: 0.73rem;">Periudu tinan funsionáriu iha inatividade.</small>
                        @error('tipo_inatividade')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Textarea Observasaun -->
                    <div class="col-12" id="box_observasaun_status">
                        <label class="form-label small fw-bold"><i class="bi bi-chat-left-text text-secondary me-1"></i>Observasaun</label>
                        <textarea name="observasaun_status" id="observasaun_status" rows="2" class="form-control @error('observasaun_status') is-invalid @enderror" placeholder="Komentáriu, motivu ka informasaun adisionál kona-ba status servisu...">{{ old('observasaun_status', $funcionario->observasaun_status) }}</textarea>
                        @error('observasaun_status')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-3">
                <label for="data_comesa_servisu" class="form-label small fw-bold"><i class="bi bi-calendar-check text-success me-1"></i>Data Komesa Servisu</label>
                <input type="date" name="data_comesa_servisu" id="data_comesa_servisu" class="form-control" value="{{ old('data_comesa_servisu', $funcionario->data_comesa_servisu ? $funcionario->data_comesa_servisu->format('Y-m-d') : '') }}">
                <small class="text-muted" style="font-size: 0.71rem;">Data hahú servisu (DD/MM/YYYY).</small>
            </div>

            <div class="col-12 col-md-3">
                <label for="data_remata_servisu" class="form-label small fw-bold"><i class="bi bi-calendar-x text-danger me-1"></i>Data Remata Servisu</label>
                <input type="date" name="data_remata_servisu" id="data_remata_servisu" class="form-control" value="{{ old('data_remata_servisu', $funcionario->data_remata_servisu ? $funcionario->data_remata_servisu->format('Y-m-d') : '') }}">
                <small class="text-muted" style="font-size: 0.71rem;">Data remata kontratu/servisu (DD/MM/YYYY).</small>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold"><i class="bi bi-clock-history text-secondary me-1"></i>Durasaun Servisu <span class="badge bg-secondary font-monospace">Auto</span></label>
                <div class="input-group">
                    <input type="number" name="tinan_servisu" id="tinan_servisu" class="form-control bg-light fw-bold text-success" readonly value="{{ old('tinan_servisu', $funcionario->tinan_servisu ?? ($funcionario->data_comesa_servisu ? \Carbon\Carbon::parse($funcionario->data_comesa_servisu)->diffInYears(now()) : '')) }}" placeholder="Auto">
                    <span class="input-group-text bg-light text-muted">Tinan</span>
                </div>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold">
                    <i class="bi bi-award-fill text-warning me-1"></i>Grau Salariál
                    <span id="grau_disabled_badge" class="badge bg-secondary ms-1 d-none"><i class="bi bi-slash-circle me-1"></i>Disable</span>
                </label>
                <select name="grau" id="salario_grau" class="form-select" onchange="if(window.handleGrauChange)window.handleGrauChange();">
                    <option value="" data-valor="0">-- Hili Grau --</option>
                    @php 
                        $curGrau = old('grau', $funcionario->grau ?? '');
                        $grauDefaults = [
                            ['valor' => 'A', 'descricao' => 'Grau A (Técnico Superior)', 'valor_dolar' => 571.00],
                            ['valor' => 'B', 'descricao' => 'Grau B (Técnico Superior)', 'valor_dolar' => 430.00],
                            ['valor' => 'C', 'descricao' => 'Grau C (Técnico Profesional)', 'valor_dolar' => 343.00],
                            ['valor' => 'D', 'descricao' => 'Grau D (Técnico Profesional)', 'valor_dolar' => 272.00],
                            ['valor' => 'E', 'descricao' => 'Grau E (Técnico Administrativu)', 'valor_dolar' => 204.00],
                            ['valor' => 'F', 'descricao' => 'Grau F (Assistente)', 'valor_dolar' => 171.00],
                            ['valor' => 'G', 'descricao' => 'Grau G (Assistente)', 'valor_dolar' => 115.00],
                        ];
                        $renderedGraus = !empty($grauItems) ? $grauItems : $grauDefaults;
                    @endphp
                    @foreach($renderedGraus as $gItem)
                        @php
                            $gVal = is_array($gItem) ? ($gItem['valor'] ?? '') : (is_object($gItem) ? $gItem->valor : (string)$gItem);
                            $gDolar = is_array($gItem) ? ($gItem['valor_dolar'] ?? ($grauTree[$gVal] ?? 0)) : ($grauTree[$gVal] ?? 0);
                            $gDesc = is_array($gItem) ? ($gItem['descricao'] ?? "Grau {$gVal}") : "Grau {$gVal}";
                        @endphp
                        <option value="{{ $gVal }}" data-valor="{{ $gDolar }}" {{ $curGrau === $gVal ? 'selected' : '' }}>
                            {{ $gDesc }} (${{ number_format((float)$gDolar, 2) }})
                        </option>
                    @endforeach
                </select>
                <small id="grau_help_text" class="text-muted d-block" style="font-size: 0.73rem;">Grau salariál funsionáriu permanente.</small>
            </div>

            <!-- Eskalaun Salariál (Cascade: populated from salary data based on Grau) -->
            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold">
                    <i class="bi bi-bar-chart-steps text-info me-1"></i>Eskalaun
                    <span id="escalao_disabled_badge" class="badge bg-secondary ms-1 d-none"><i class="bi bi-slash-circle me-1"></i>Disable</span>
                </label>
                <select name="escalao" id="salario_escalao" class="form-select" onchange="if(window.updateSalario)window.updateSalario();">
                    <option value="">-- Hili Eskalaun --</option>
                    @php
                        $curGrau = old('grau', $funcionario->grau ?? '');
                        $curEscalao = old('escalao', $funcionario->escalao ?? '');
                        $availEscaloes = ($curGrau && isset($salariosTree[$curGrau])) ? $salariosTree[$curGrau] : [];
                    @endphp
                    @foreach($availEscaloes as $esc => $escVal)
                        <option value="{{ $esc }}" data-valor="{{ $escVal }}" {{ $curEscalao == $esc ? 'selected' : '' }}>{{ $esc }} (${{ number_format((float)$escVal, 2) }})</option>
                    @endforeach
                    @if(!empty($curEscalao) && !isset($availEscaloes[$curEscalao]))
                        <option value="{{ $curEscalao }}" selected>{{ $curEscalao }}</option>
                    @endif
                </select>
                <small id="escalao_help_text" class="text-muted d-block" style="font-size: 0.73rem;"><i class="bi bi-info-circle me-1"></i>Eskalaun mosu tuir Grau ne'ebé hili.</small>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold">Saláriu Baze ($) <span class="badge bg-secondary font-monospace">Auto / Lock</span></label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-cash-stack text-success"></i></span>
                    <input type="text" id="vencimento_salario_display" class="form-control bg-light fw-bold text-success fs-6" disabled value="${{ number_format((float)(old('vencimento_salario', $funcionario->vencimento_salario) ?: 0), 2) }}">
                    <input type="hidden" name="vencimento_salario" id="vencimento_salario" value="{{ old('vencimento_salario', $funcionario->vencimento_salario) }}">
                </div>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold"><i class="bi bi-mortarboard-fill text-primary me-1"></i>Habilitasaun Literária</label>
                <select name="habilitacao_literaria" id="habilitacao_literaria" class="form-select">
                    <option value="">-- Hili Habilitasaun Literária --</option>
                    @php 
                        $habDefaults = ['Ensino Primário', 'Ensino Pré-Secundário', 'Ensino Secundário', 'Bacharelato', 'Licenciatura', 'Pós-Graduação', 'Mestrado', 'Doutoramento', '1˚ ANO', '1˚ KLASE', '2˚ ANOS', '2˚ KLASE', '3˚ ANOS', '3˚ KLASE', '4˚ ANOS', '4˚ KLASE', 'ANALFABETO', 'DIPLOMA I', 'DIPLOMA II', 'DIPLOMA III', 'DOTOR (S3)', 'LICENCIATURA (S1)', 'MAGISTER (S2)', 'SD', 'SMA', 'SMEA', 'SMK', 'SMKK', 'SMP', 'SPG', 'SPK', 'SPP', 'STM', 'Seluk'];
                        $habOptions = $habilitacaoOptions ?? $habDefaults;
                        $currHab = old('habilitacao_literaria', $funcionario->habilitacao_literaria);
                        if (!empty($currHab) && !in_array($currHab, $habOptions)) {
                            $habOptions[] = $currHab;
                        }
                    @endphp
                    @foreach($habOptions as $hab)
                        <option value="{{ $hab }}" {{ (strcasecmp((string)$currHab, (string)$hab) === 0 || stripos((string)$currHab, (string)$hab) !== false) ? 'selected' : '' }}>{{ $hab }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold"><i class="bi bi-journal-bookmark-fill text-info me-1"></i>Espesialidade</label>
                <select name="espesialidade" id="espesialidade" class="form-select">
                    <option value="">-- Hili Espesialidade --</option>
                    @php 
                        $espDefaults = ['Administração Pública', 'Gestão e Liderança', 'Direito e Ciências Jurídicas', 'Economia e Finanças Públicas', 'Engenharia Informática e TI', 'Recursos Humanos', 'Logística e Património', 'Segurança e Defesa', 'A1', 'A2', 'A3', 'ADMINISTRASI', 'AKUNTANSI', 'BAHASA', 'BANGUNAN', 'BISNIS', 'BUSANA', 'BUSINESS AND MANAGEMENT', 'CIÊNCIAS GOVERNANTE', 'EKONOMI', 'ELECTRONIK', 'ELEKTRO', 'GESTAO', 'GURU', 'HUKUM', 'HUKUM INTERNASIONAL', 'IPA', 'IPS', 'KEHUTANAN', 'KEUANGAN', 'KOMUNIKASI', 'LISTRIK', 'MANAJEMEN', 'MANEJEMEN KEUANGAN', 'MANEJEMEN KOPERASI', 'PEMERINTAHAN', 'PERAWAT', 'PERBANKAN', 'PERKANTORAN', 'PERTANIAN', 'REQUALIFICAÇÃO', 'SASTRA INGGRIS', 'SEKRETARIS', 'SOSIAL POLITIK', 'TATA NEGARA', 'TATA USAHA', 'TEKNIK', 'TEKNIK SIPIL', 'Seluk'];
                        $espOptions = $espesialidadeOptions ?? $espDefaults;
                        $currEsp = old('espesialidade', $funcionario->espesialidade);
                        if (!empty($currEsp) && !in_array($currEsp, $espOptions)) {
                            $espOptions[] = $currEsp;
                        }
                    @endphp
                    @foreach($espOptions as $esp)
                        <option value="{{ $esp }}" {{ (strcasecmp((string)$currEsp, (string)$esp) === 0 || stripos((string)$currEsp, (string)$esp) !== false) ? 'selected' : '' }}>{{ $esp }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Section 4: Vencimentu & Subsídiu -->
        <script>
            window.cargoTree = @json($cargoTree ?? []);
            window.transporteCategorias = @json($transporteCategorias ?? []);

            if (typeof window.calcTotal !== 'function') {
                window.calcTotal = function() {
                    try {
                        const getNum = (id) => {
                            const el = document.getElementById(id);
                            if (!el || el.disabled) return 0;
                            const v = parseFloat(el.value);
                            return isNaN(v) ? 0 : v;
                        };
                        const salario = getNum('vencimento_salario');
                        const cargo = getNum('vencimento_cargo');
                        const vencimentoManual = getNum('vencimento_manual');
                        const transporte = getNum('subsidio_transporte');
                        const alimentacao = getNum('subsidio_alimentacao');
                        const fenlae = getNum('subsidio_fenlae');
                        const oan = getNum('subsidio_oan');
                        const adicional = getNum('adicional');
                        const total = salario + cargo + vencimentoManual + transporte + alimentacao + fenlae + oan + adicional;

                        const totalDisp = document.getElementById('total_vencimento_display');
                        const totalInp = document.getElementById('total_vencimento');
                        if (totalDisp) totalDisp.value = '$' + total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                        if (totalInp) totalInp.value = total.toFixed(2);

                        const taca = total > 500 ? parseFloat(((total - 500) * 0.10).toFixed(2)) : 0;
                        const tacaDisp = document.getElementById('taca_display');
                        const tacaInp = document.getElementById('taca');
                        if (tacaDisp) tacaDisp.value = '$' + taca.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                        if (tacaInp) tacaInp.value = taca.toFixed(2);

                        const seguranca = parseFloat((total * 0.04).toFixed(2));
                        const segDisp = document.getElementById('seguranca_display');
                        const segInp = document.getElementById('seguranca_social');
                        if (segDisp) segDisp.value = '$' + seguranca.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                        if (segInp) segInp.value = seguranca.toFixed(2);

                        const netPay = parseFloat((total - taca - seguranca).toFixed(2));
                        const netPayDisp = document.getElementById('net_pay_display');
                        const netPayInp = document.getElementById('net_pay');
                        if (netPayDisp) netPayDisp.value = '$' + netPay.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                        if (netPayInp) netPayInp.value = netPay.toFixed(2);
                    } catch(e) { console.warn("calcTotal warning:", e); }
                };
            }

            window.updateCargo = function(source) {
                try {
                    let el = document.getElementById('cargo_select');
                    if (source instanceof HTMLElement) {
                        el = source.tagName === 'SELECT' ? source : (source.closest('select') || el);
                    } else if (source && source.target) {
                        el = source.target.tagName === 'SELECT' ? source.target : (source.target.closest('select') || el);
                    }
                    if (!el) return;

                    let val = 0;
                    const opt = el.selectedIndex >= 0 ? el.options[el.selectedIndex] : null;
                    if (opt && opt.value !== '') {
                        // 1. data-valor attribute
                        const dVal = (opt.dataset && opt.dataset.valor !== undefined) ? opt.dataset.valor : opt.getAttribute('data-valor');
                        if (dVal !== null && dVal !== '' && !isNaN(parseFloat(dVal)) && parseFloat(dVal) > 0) {
                            val = parseFloat(dVal);
                        }
                        // 2. Extract dollar from text e.g. "($755.00)" or "($1,261.00)"
                        if (val === 0 && (opt.text || opt.textContent || opt.value)) {
                            const txt = (opt.text || opt.textContent || '') + ' ' + (opt.value || '');
                            const m = txt.match(/\$\s*([0-9,]+(\.[0-9]+)?)/);
                            if (m && m[1]) {
                                val = parseFloat(m[1].replace(/,/g, '')) || 0;
                            }
                        }
                        // 3. Match from window.cargoTree
                        if (val === 0 && window.cargoTree) {
                            const raw = (opt.value || '').trim();
                            if (window.cargoTree[raw] !== undefined) {
                                val = parseFloat(window.cargoTree[raw]) || 0;
                            } else {
                                const clean = raw.replace(/\(.*\)/, '').trim().toUpperCase();
                                for (const [k, v] of Object.entries(window.cargoTree)) {
                                    const cleanK = k.replace(/\(.*\)/, '').trim().toUpperCase();
                                    if (cleanK === clean || cleanK.includes(clean) || clean.includes(cleanK)) {
                                        val = parseFloat(v) || 0;
                                        break;
                                    }
                                }
                            }
                        }
                    }

                    const display = document.getElementById('vencimento_cargo_display');
                    const hidden = document.getElementById('vencimento_cargo');
                    if (display) {
                        display.value = '$' + val.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                    }
                    if (hidden) {
                        hidden.value = val.toFixed(2);
                    }

                    // Sync to kargo_actual if matching
                    const kargoActualEl = document.getElementById('kargo_actual');
                    if (kargoActualEl && opt && opt.value) {
                        const optValUp = opt.value.toUpperCase();
                        for (let i = 0; i < kargoActualEl.options.length; i++) {
                            const koVal = (kargoActualEl.options[i].value || '').toUpperCase();
                            if (koVal && (koVal === optValUp || optValUp.includes(koVal) || koVal.includes(optValUp))) {
                                kargoActualEl.selectedIndex = i;
                                break;
                            }
                        }
                    }

                    if (typeof window.calcTotal === 'function') window.calcTotal();
                } catch(e) { console.error('updateCargo error:', e); }
            };
            window.updateCargoDirect = window.updateCargo;

            window.updateTransporteSubsidy = function(source) {
                try {
                    let el = document.getElementById('categoria_transporte');
                    if (source instanceof HTMLElement) {
                        el = source.tagName === 'SELECT' ? source : (source.closest('select') || el);
                    } else if (source && source.target) {
                        el = source.target.tagName === 'SELECT' ? source.target : (source.target.closest('select') || el);
                    }
                    if (!el) return;

                    let val = 0;
                    const opt = el.selectedIndex >= 0 ? el.options[el.selectedIndex] : null;
                    if (opt && opt.value !== '') {
                        // 1. data-valor attribute
                        const dVal = (opt.dataset && opt.dataset.valor !== undefined) ? opt.dataset.valor : opt.getAttribute('data-valor');
                        if (dVal !== null && dVal !== '' && !isNaN(parseFloat(dVal)) && parseFloat(dVal) > 0) {
                            val = parseFloat(dVal);
                        }
                        // 2. Extract dollar from text e.g. "($150.00)" or "($75)"
                        if (val === 0 && (opt.text || opt.textContent || opt.value)) {
                            const txt = (opt.text || opt.textContent || '') + ' ' + (opt.value || '');
                            const m = txt.match(/\$\s*([0-9,]+(\.[0-9]+)?)/);
                            if (m && m[1]) {
                                val = parseFloat(m[1].replace(/,/g, '')) || 0;
                            }
                        }
                        // 3. Match from window.transporteCategorias
                        if (val === 0 && window.transporteCategorias) {
                            const raw = (opt.value || '').trim();
                            if (window.transporteCategorias[raw] !== undefined) {
                                val = parseFloat(window.transporteCategorias[raw]) || 0;
                            } else {
                                const clean = raw.replace(/\s*\(\$[0-9,]+(\.[0-9]+)?\)/, '').trim().toUpperCase();
                                for (const [k, v] of Object.entries(window.transporteCategorias)) {
                                    const cleanK = k.replace(/\s*\(\$[0-9,]+(\.[0-9]+)?\)/, '').trim().toUpperCase();
                                    if (cleanK === clean || cleanK.includes(clean) || clean.includes(cleanK)) {
                                        val = parseFloat(v) || 0;
                                        break;
                                    }
                                }
                            }
                        }
                    }

                    const display = document.getElementById('subsidio_transporte_display');
                    const hidden = document.getElementById('subsidio_transporte');
                    if (display) {
                        display.value = '$' + val.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                    }
                    if (hidden) {
                        hidden.value = val.toFixed(2);
                    }
                    if (typeof window.calcTotal === 'function') window.calcTotal();
                } catch(e) { console.error('updateTransporteSubsidy error:', e); }
            };
            window.updateTransporteDirect = window.updateTransporteSubsidy;
        </script>
        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-4-circle-fill text-primary me-2"></i>Vencimentu, Subsídiu & Total Remunerasaun</h6>
        @php
            $initKsEdit = old('klasifikasaun_servisu', $funcionario->klasifikasaun_servisu ?? ($funcionario->categoria ?? ''));
            $isSpecialKsEdit = \App\Http\Controllers\FuncionarioController::isSpecialVensimentuKlasifikasaun($initKsEdit);
            $initVensManualEdit = old('vencimento_manual', $funcionario->vencimento_manual ?? 0);
        @endphp
        <div class="row g-3 mb-4">
            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold"><i class="bi bi-briefcase-fill text-primary me-1"></i>Kargu / Pozisaun * <span id="cargo_disabled_badge" class="badge bg-danger ms-1 {{ $isSpecialKsEdit ? '' : 'd-none' }}">Disable</span></label>
                <select name="cargo" id="cargo_select" class="form-select {{ $isSpecialKsEdit ? 'bg-light' : '' }}" onchange="window.updateCargo(this)" oninput="window.updateCargo(this)" {{ $isSpecialKsEdit ? 'disabled' : '' }}>
                    <option value="" data-valor="0">-- Hili Kargu --</option>
                    @php
                        $curCargo = old('cargo', $funcionario->cargo ?? '');
                        $cargoMatched = false;
                        $initCargoVal = 0;
                        if (!empty($curCargo)) {
                            foreach($cargoTree ?? [] as $cName => $cVal) {
                                if (strcasecmp((string)$curCargo, (string)$cName) === 0 || stripos((string)$cName, (string)$curCargo) !== false || stripos((string)$curCargo, (string)$cName) !== false) {
                                    $initCargoVal = (float)$cVal;
                                    break;
                                }
                            }
                        }
                    @endphp
                    @foreach($cargoTree ?? [] as $cName => $cVal)
                        @php
                            $isCSel = (strcasecmp((string)$curCargo, (string)$cName) === 0);
                            if ($isCSel) {
                                $cargoMatched = true;
                                $initCargoVal = (float)$cVal;
                            }
                        @endphp
                        <option value="{{ $cName }}" data-valor="{{ (float)$cVal }}" {{ $isCSel ? 'selected' : '' }}>{{ $cName }} (${{ number_format((float)$cVal, 2) }})</option>
                    @endforeach
                    @if(!empty($curCargo) && !$cargoMatched)
                        <option value="{{ $curCargo }}" data-valor="{{ (float)$initCargoVal }}" selected>{{ $curCargo }} (${{ number_format((float)$initCargoVal, 2) }})</option>
                    @endif
                </select>
                <small id="cargo_help_text" class="text-muted d-block" style="font-size: 0.73rem;">Hili kargu / pozisaun.</small>
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold">Vencimentu ba Cargo ($) <span class="badge bg-secondary font-monospace">Auto / Lock</span></label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-briefcase text-primary"></i></span>
                    @php
                        $currentCargoNominal = $isSpecialKsEdit ? 0 : old('vencimento_cargo', ($initCargoVal > 0 ? $initCargoVal : ($funcionario->vencimento_cargo ?: 0)));
                    @endphp
                    <input type="text" id="vencimento_cargo_display" class="form-control bg-light fw-bold text-primary" readonly style="cursor: default;" value="${{ number_format((float)$currentCargoNominal, 2) }}">
                    <input type="hidden" name="vencimento_cargo" id="vencimento_cargo" value="{{ $currentCargoNominal }}">
                </div>
                <small class="text-muted" style="font-size: 0.73rem;"><i class="bi bi-lock-fill text-secondary me-1"></i>Auto tuir Kargu ne'ebé hili.</small>
            </div>

            @include('funcionarios.partials.vensimentu_manual_field', [
                'isSpecialKs' => $isSpecialKsEdit,
                'initVensimentuManual' => $initVensManualEdit,
            ])

            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold"><i class="bi bi-bus-front text-info me-1"></i>Tabela ba Transporte *</label>
                <select name="categoria_transporte" id="categoria_transporte" class="form-select" onchange="window.updateTransporteSubsidy(this)" oninput="window.updateTransporteSubsidy(this)">
                    @php 
                        $currentCatTrans = old('categoria_transporte', $funcionario->categoria_transporte ?? '');
                        $transMatched = false;
                        $initTransVal = 0;
                        if (!empty($currentCatTrans)) {
                            foreach($transporteCategorias ?? [] as $tName => $tVal) {
                                if (strcasecmp((string)$currentCatTrans, (string)$tName) === 0 || stripos((string)$currentCatTrans, (string)$tName) !== false || stripos((string)$tName, (string)$currentCatTrans) !== false) {
                                    $initTransVal = (float)$tVal;
                                    break;
                                }
                            }
                        }
                    @endphp
                    <option value="" data-valor="0">-- Hili Kategoria Transporte --</option>
                    @foreach($transporteCategorias ?? [] as $tName => $tVal)
                        @php
                            $isSel = ($currentCatTrans == $tName || (strcasecmp((string)$currentCatTrans, (string)$tName) === 0) || (stripos((string)$currentCatTrans, (string)$tName) !== false));
                            if ($isSel) {
                                $transMatched = true;
                                $initTransVal = (float)$tVal;
                            }
                        @endphp
                        <option value="{{ $tName }}" data-valor="{{ (float)$tVal }}" {{ $isSel ? 'selected' : '' }}>{{ $tName }} (${{ number_format((float)$tVal, 2) }})</option>
                    @endforeach
                    @if(!empty($currentCatTrans) && !$transMatched)
                        <option value="{{ $currentCatTrans }}" data-valor="{{ (float)$initTransVal }}" selected>{{ $currentCatTrans }}</option>
                    @endif
                </select>
                <small class="text-muted" style="font-size: 0.73rem;">Hili nivel kargu ba subsídiu transporte.</small>
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold">Subsídiu ba Transporte ($) <span class="badge bg-secondary font-monospace">Auto / Lock</span></label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-bus-front text-info"></i></span>
                    @php
                        $currentTransNominal = old('subsidio_transporte', ($initTransVal > 0 ? $initTransVal : ($funcionario->subsidio_transporte ?: 0)));
                    @endphp
                    <input type="text" id="subsidio_transporte_display" class="form-control bg-light fw-bold text-info" readonly style="cursor: default;" value="${{ number_format((float)$currentTransNominal, 2) }}">
                    <input type="hidden" name="subsidio_transporte" id="subsidio_transporte" value="{{ $currentTransNominal }}">
                </div>
                <small class="text-muted" style="font-size: 0.73rem;"><i class="bi bi-lock-fill text-secondary me-1"></i>Auto tuir Tabela ba Transporte.</small>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold">Subsídiu Alimentasaun ($)</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-egg-fried text-success"></i></span>
                    <input type="number" step="0.01" name="subsidio_alimentacao" id="subsidio_alimentacao" class="form-control subsidio-manual" value="{{ old('subsidio_alimentacao', $funcionario->subsidio_alimentacao ?? 0) }}">
                </div>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold">Subsídiu Kônjuje (Fen/Laen) ($)</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-heart text-danger"></i></span>
                    <input type="number" step="0.01" name="subsidio_fenlae" id="subsidio_fenlae" class="form-control subsidio-manual" value="{{ old('subsidio_fenlae', $funcionario->subsidio_fenlae ?? 0) }}">
                </div>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold">Subsídiu Oan ($)</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-people text-primary"></i></span>
                    <input type="number" step="0.01" name="subsidio_oan" id="subsidio_oan" class="form-control subsidio-manual" value="{{ old('subsidio_oan', $funcionario->subsidio_oan ?? 0) }}">
                </div>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold">Adisionál Seluk ($)</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-plus-circle text-secondary"></i></span>
                    <input type="number" step="0.01" name="adicional" id="adicional" class="form-control subsidio-manual" value="{{ old('adicional', $funcionario->adicional ?? 0) }}">
                </div>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold text-success">Total Vencimentu por Mês ($) <span class="badge bg-success font-monospace">Auto</span></label>
                <div class="input-group">
                    <span class="input-group-text bg-success text-white"><i class="bi bi-calculator"></i></span>
                    <input type="text" id="total_vencimento_display" class="form-control bg-light fw-bold text-success fs-6 border-success" disabled value="${{ number_format((float)(old('total_vencimento', $funcionario->total_vencimento) ?: 0), 2) }}">
                    <input type="hidden" name="total_vencimento" id="total_vencimento" value="{{ old('total_vencimento', $funcionario->total_vencimento ?? 0) }}">
                </div>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold"><i class="bi bi-percent text-warning me-1"></i>Taca / Taxa Rendimentu ($) <span class="badge bg-warning text-dark font-monospace">Auto</span></label>
                <div class="input-group">
                    <span class="input-group-text bg-warning text-dark"><i class="bi bi-percent"></i></span>
                    <input type="text" id="taca_display" class="form-control bg-light fw-bold text-warning border-warning" disabled value="${{ number_format((float)(old('taca', $funcionario->taca) ?: 0), 2) }}">
                    <input type="hidden" name="taca" id="taca" value="{{ old('taca', $funcionario->taca ?? 0) }}">
                </div>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold"><i class="bi bi-shield-check text-info me-1"></i>Seguransa Sosiál ($) <span class="badge bg-info text-dark font-monospace">Auto</span></label>
                <div class="input-group">
                    <span class="input-group-text bg-info text-white"><i class="bi bi-shield-shaded"></i></span>
                    <input type="text" id="seguranca_display" class="form-control bg-light fw-bold text-info border-info" disabled value="${{ number_format((float)(old('seguranca_social', $funcionario->seguranca_social) ?: 0), 2) }}">
                    <input type="hidden" name="seguranca_social" id="seguranca_social" value="{{ old('seguranca_social', $funcionario->seguranca_social ?? 0) }}">
                </div>
            </div>

            <!-- 10. Net Pay (Auto-calculated, Disabled) -->
            @php
                $initialNetPay = (float)($funcionario->net_pay ?? (old('total_vencimento', $funcionario->total_vencimento ?? 0) - old('taca', $funcionario->taca ?? 0) - old('seguranca_social', $funcionario->seguranca_social ?? 0)));
            @endphp
            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold text-success"><i class="bi bi-wallet2 text-success me-1"></i>Net Pay ($) <span class="badge bg-success font-monospace">Auto / Lock</span></label>
                <div class="input-group">
                    <span class="input-group-text bg-success text-white"><i class="bi bi-cash"></i></span>
                    <input type="text" id="net_pay_display" class="form-control bg-light fw-bold text-success border-success" disabled value="${{ number_format($initialNetPay, 2) }}">
                    <input type="hidden" name="net_pay" id="net_pay" value="{{ old('net_pay', $initialNetPay) }}">
                </div>
                <small class="text-muted" style="font-size: 0.73rem;"><i class="bi bi-info-circle me-1"></i>Total Vencimentu − Taca − Seg. Sosiál</small>
            </div>
        </div>

        <!-- Section 5: Informasaun Rejistu & Audit Trail (Disabled / Lock) -->
        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-clock-history text-secondary me-2"></i>Informasaun Rejistu & Atualizasaun (Audit Trail / Lock)</h6>
        <div class="card border-0 bg-light rounded-3 p-3 mb-4 shadow-sm border-start border-4 border-info">
            <div class="d-flex align-items-center mb-3">
                <div class="rounded-circle bg-white p-2 shadow-sm d-flex align-items-center justify-content-center me-2" style="width: 36px; height: 36px;">
                    <i class="bi bi-shield-lock-fill text-info fs-5"></i>
                </div>
                <div>
                    <span class="fw-bold text-dark small text-uppercase d-block">Audit Trail - Seguransa & Istóriku Dadus</span>
                    <small class="text-muted" style="font-size: 0.75rem;">Kampu sira-ne'e protejidu (Disabled / Read-Only) hodi hatudu sé mak rejista foun no sé mak ikus liu halo alterasaun.</small>
                </div>
            </div>
            
            <div class="row g-3">
                <!-- 1. Fiel Criador -->
                <div class="col-12 col-sm-6 col-md-4">
                    <label class="form-label small fw-bold text-secondary mb-1">
                        <i class="bi bi-person-fill-add text-primary me-1"></i>Criador (Rejistadu Husi) *
                    </label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-person-badge"></i></span>
                        <input type="text" class="form-control bg-light text-dark fw-semibold" disabled readonly value="{{ $funcionario->criador ?? ($funcionario->operador_mudanca ?? 'Sistema') }}">
                    </div>
                    <small class="text-muted" style="font-size: 0.72rem;"><i class="bi bi-lock-fill me-1"></i>User ne'ebé dahuluk halo rejistu dadus foun.</small>
                </div>

                <!-- 2. Data Registu -->
                <div class="col-12 col-sm-6 col-md-4">
                    <label class="form-label small fw-bold text-secondary mb-1">
                        <i class="bi bi-calendar-check-fill text-success me-1"></i>Data Registu *
                    </label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-calendar-event"></i></span>
                        <input type="text" class="form-control bg-light text-dark font-monospace" disabled readonly value="{{ $funcionario->created_at ? $funcionario->created_at->format('d/m/Y') : '-' }}">
                    </div>
                    <small class="text-muted" style="font-size: 0.72rem;"><i class="bi bi-lock-fill me-1"></i>Data bainhira funsionáriu ne'e rejistadu.</small>
                </div>

                <!-- 3. Horas Registu -->
                <div class="col-12 col-sm-6 col-md-4">
                    <label class="form-label small fw-bold text-secondary mb-1">
                        <i class="bi bi-clock-fill text-success me-1"></i>Horas Registu *
                    </label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-clock"></i></span>
                        <input type="text" class="form-control bg-light text-dark font-monospace" disabled readonly value="{{ $funcionario->created_at ? $funcionario->created_at->format('H:i:s') . ' OTL' : '-' }}">
                    </div>
                    <small class="text-muted" style="font-size: 0.72rem;"><i class="bi bi-lock-fill me-1"></i>Oras loloos rejistu dahuluk nian.</small>
                </div>

                <!-- 4. Altera Husi -->
                <div class="col-12 col-sm-6 col-md-4">
                    <label class="form-label small fw-bold text-secondary mb-1">
                        <i class="bi bi-person-fill-gear text-warning me-1"></i>Altera Husi (Últimu Atualiza) *
                    </label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-person-check"></i></span>
                        <input type="text" class="form-control bg-light text-dark fw-semibold" disabled readonly value="{{ $funcionario->altera_husi ?? ($funcionario->operador_mudanca ?? 'Sistema') }}">
                    </div>
                    <small class="text-muted" style="font-size: 0.72rem;"><i class="bi bi-lock-fill me-1"></i>User ne'ebé ikus liu halo mudansa ba dadus.</small>
                </div>

                <!-- 5. Data Altera -->
                <div class="col-12 col-sm-6 col-md-4">
                    <label class="form-label small fw-bold text-secondary mb-1">
                        <i class="bi bi-calendar-date-fill text-warning me-1"></i>Data Altera *
                    </label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-calendar-range"></i></span>
                        <input type="text" class="form-control bg-light text-dark font-monospace" disabled readonly value="{{ $funcionario->updated_at ? $funcionario->updated_at->format('d/m/Y') : '-' }}">
                    </div>
                    <small class="text-muted" style="font-size: 0.72rem;"><i class="bi bi-lock-fill me-1"></i>Data bainhira dadus ikus liu hetan atualizasaun.</small>
                </div>

                <!-- 6. Horas Altera -->
                <div class="col-12 col-sm-6 col-md-4">
                    <label class="form-label small fw-bold text-secondary mb-1">
                        <i class="bi bi-stopwatch-fill text-warning me-1"></i>Horas Altera *
                    </label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-stopwatch"></i></span>
                        <input type="text" class="form-control bg-light text-dark font-monospace" disabled readonly value="{{ $funcionario->updated_at ? $funcionario->updated_at->format('H:i:s') . ' OTL' : '-' }}">
                    </div>
                    <small class="text-muted" style="font-size: 0.72rem;"><i class="bi bi-lock-fill me-1"></i>Oras loloos atualizasaun ikus nian.</small>
                </div>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label small fw-bold">Observasaun / Nota Adisionál</label>
            <textarea name="observacao" class="form-control" rows="3">{{ old('observacao', $funcionario->observacao) }}</textarea>
        </div>

        <div class="d-flex justify-content-end gap-2 border-top pt-3">
            <a href="{{ route('funcionarios.show', $funcionario->id) }}" class="btn btn-outline-secondary">Kansela</a>
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i>Atualiza Dadus Funsionáriu</button>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
// =========================================================================
// CRITICAL FORM AUTOMATIONS: CARGO, TRANSPORTE, SALARIO & STATUS SERVISU
// Declared in global scope so HTML inline onchange handlers & listeners NEVER fail
// =========================================================================
window.cargoTree = @json($cargoTree ?? []);
window.transporteCategorias = @json($transporteCategorias ?? []);
window.salariosTree = @json($salariosTree ?? []);
window.grauTree = @json($grauTree ?? []);

window.calcTotal = function() {
    try {
        const getNum = (id) => {
            const el = document.getElementById(id);
            if (!el) return 0;
            const v = parseFloat(el.value);
            return isNaN(v) ? 0 : v;
        };

        const salario = getNum('vencimento_salario');
        const cargo = getNum('vencimento_cargo');
        const transporte = getNum('subsidio_transporte');
        const alimentacao = getNum('subsidio_alimentacao');
        const fenlae = getNum('subsidio_fenlae');
        const oan = getNum('subsidio_oan');
        const adicional = getNum('adicional');

        const total = salario + cargo + transporte + alimentacao + fenlae + oan + adicional;
        
        const totalDisp = document.getElementById('total_vencimento_display');
        const totalInp = document.getElementById('total_vencimento');
        if (totalDisp) totalDisp.value = '$' + total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        if (totalInp) totalInp.value = total.toFixed(2);

        // Taca: 10% of (total - 500) if total > 500, else 0
        const taca = total > 500 ? parseFloat(((total - 500) * 0.10).toFixed(2)) : 0;
        const tacaDisp = document.getElementById('taca_display');
        const tacaInp = document.getElementById('taca');
        if (tacaDisp) tacaDisp.value = '$' + taca.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        if (tacaInp) tacaInp.value = taca.toFixed(2);

        // Segurança Social: 4% of total
        const seguranca = parseFloat((total * 0.04).toFixed(2));
        const segDisp = document.getElementById('seguranca_display');
        const segInp = document.getElementById('seguranca_social');
        if (segDisp) segDisp.value = '$' + seguranca.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        if (segInp) segInp.value = seguranca.toFixed(2);

        // Net Pay: Total Vencimentu - Taca - Seguransa Sosiál
        const netPay = parseFloat((total - taca - seguranca).toFixed(2));
        const netPayDisp = document.getElementById('net_pay_display');
        const netPayInp = document.getElementById('net_pay');
        if (netPayDisp) netPayDisp.value = '$' + netPay.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        if (netPayInp) netPayInp.value = netPay.toFixed(2);
    } catch (e) {
        console.warn("calcTotal warning:", e);
    }
};

function initEditScript() {
    // In-memory trees passed directly from controller (No broken AJAX fetch)
    const geoTree = @json($geoTree ?? []);
    const orgTree = @json($orgTree ?? []);
    const dnToDg = @json($dnToDg ?? []);
    const dnToDeps = @json($dnToDeps ?? []);
    const depToSeccaos = @json($depToSeccaos ?? []);
    const salariosTree = @json($salariosTree ?? []);
    const cargoTree = @json($cargoTree ?? []);
    const grauTree = @json($grauTree ?? []);
    const transporteCategorias = @json($transporteCategorias ?? []);

    // -------------------------------------------------------------
    // Form Completion Tracker (Declared early so all subroutines can call it safely)
    // -------------------------------------------------------------
    const trackedFields = [
        { name: 'numero_id', label: 'Númeru ID Funsionáriu', type: 'input' },
        { name: 'titlu', label: 'Títlu', type: 'select' },
        { name: 'naran_kompletu', label: 'Naran Kompletu', type: 'input' },
        { name: 'apalido', label: 'Apalido', type: 'select' },
        { name: 'sexo', label: 'Jéneru', type: 'select' },
        { name: 'alturas', id: 'alturas', label: 'Alturas', type: 'input' },
        { name: 'data_moris', id: 'data_moris', label: 'Data Moris', type: 'input' },
        { name: 'nacionalidade', label: 'Nasionálidade', type: 'select' },
        { name: 'estado_civil', label: 'Estadu Sivíl', type: 'select' },
        { name: 'religiao', label: 'Relijiaun', type: 'select' },
        { name: 'grupo_sanguineo', label: 'Grupu Sanguíneu', type: 'select' },
        { name: 'no_cartao_eleitoral', label: 'No. Kartuan Eleitorál', type: 'input' },
        { name: 'niss', label: 'No. NISS', type: 'input' },
        { name: 'no_payroll', label: 'No. Payroll / Vendor', type: 'input' },
        { name: 'municipio_moris', id: 'moris_municipio', label: 'Munisípiu Moris', type: 'select' },
        { name: 'posto_moris', id: 'moris_posto', label: 'Postu Moris', type: 'select' },
        { name: 'suco_moris', id: 'moris_suco', label: 'Suku Moris', type: 'select' },
        { name: 'aldeia_moris', id: 'moris_aldeia', label: 'Aldeia Moris', type: 'select' },
        { name: 'fatin_moris', id: 'moris_fatin', label: 'Fatin Moris Detallu', type: 'input' },
        { name: 'municipio_hela', id: 'hela_municipio', label: 'Munisípiu Hela', type: 'select' },
        { name: 'posto_hela', id: 'hela_posto', label: 'Postu Hela', type: 'select' },
        { name: 'suco_hela', id: 'hela_suco', label: 'Suku Hela', type: 'select' },
        { name: 'aldeia_hela', id: 'hela_aldeia', label: 'Aldeia Hela', type: 'select' },
        { name: 'hela_fatin', id: 'hela_fatin', label: 'Enderesu Hela Fatin', type: 'input' },
        { name: 'numero_mobile', label: 'Númeru Telemóvel', type: 'input' },
        { name: 'email', label: 'Email Ofisiál', type: 'input' },
        { name: 'banco', label: 'Banku', type: 'select' },
        { name: 'numero_rekening_banco', label: 'Númeru Kontu Banku', type: 'input' },
        { name: 'iban', label: 'Númeru IBAN', type: 'input' },
        { name: 'naran_kontaktu_emergencia', label: 'Naran Kontaktu Emerjénsia', type: 'input' },
        { name: 'relasaun_emergencia', label: 'Relasaun Emerjénsia', type: 'select' },
        { name: 'numero_emergencia', label: 'Númeru Emerjénsia', type: 'input' },
        { name: 'fatin_servisu', id: 'fatin_servisu_select', label: 'Fatin Servisu', type: 'select' },
        { name: 'distrito_servisu', id: 'distrito_servisu_select', label: 'Munisípiu Servisu', type: 'select' },
        { name: 'lokalizasaun_edifisiu', label: 'Lokalizasaun Edifísiu', type: 'input' },
        { name: 'kargo_actual', id: 'kargo_actual', label: 'Kargo Actual', type: 'select' },
        { name: 'diresaun_geral', id: 'diresaun_geral', label: 'Diresaun Jerál / Gabinete *', type: 'select' },
        { name: 'diresaun_nacional', id: 'diresaun_nacional', label: 'Diresaun Nasionál (Opcional)', type: 'select' },
        { name: 'departamento', id: 'departamento', label: 'Departamentu (Opcional)', type: 'select' },
        { name: 'klasifikasaun_servisu', label: 'Klasifikasaun Servisu', type: 'select' },
        { name: 'relasaun_juridiku', label: 'Relasaun Jurídiku', type: 'select' },
        { name: 'status_servisu', label: 'Status Servisu', type: 'select' },
        { name: 'data_comesa_servisu', id: 'data_comesa_servisu', label: 'Data Hahú Servisu', type: 'input' },
        { name: 'grau', id: 'salario_grau', label: 'Grau Salariál', type: 'select' },
        { name: 'escalao', id: 'salario_escalao', label: 'Eskalaun Salariál', type: 'select' },
        { name: 'habilitacao_literaria', id: 'habilitacao_literaria', label: 'Habilitasaun Literária', type: 'select' },
        { name: 'espesialidade', id: 'espesialidade', label: 'Espesialidade', type: 'select' },
        { name: 'cargo', id: 'cargo_select', label: 'Kargu / Pozisaun', type: 'select' },
        { name: 'categoria_transporte', id: 'categoria_transporte', label: 'Tabela ba Transporte', type: 'select' }
    ];

    function calculateFormCompletion() {
        if (typeof trackedFields === 'undefined' || !Array.isArray(trackedFields)) return;
        let filledCount = 0;
        const totalCount = trackedFields.length;
        const missingFields = [];

        trackedFields.forEach(field => {
            let el = null;
            if (field.id) {
                el = document.getElementById(field.id);
            }
            if (!el && field.name) {
                el = document.querySelector(`[name="${field.name}"]`);
            }

            let isFilled = false;
            if (el) {
                if (el.disabled) {
                    isFilled = true;
                } else {
                    const val = (el.value || '').trim();
                    if (val !== '') {
                        isFilled = true;
                    }
                }
            }

            if (isFilled) {
                filledCount++;
            } else {
                missingFields.push({ field: field, element: el });
            }
        });

        const percent = totalCount > 0 ? Math.round((filledCount / totalCount) * 100) : 0;

        const bar = document.getElementById('formProgressBar');
        const filledEl = document.getElementById('filledFieldsCount');
        const totalEl = document.getElementById('totalFieldsCount');
        const missingCountEl = document.getElementById('missingFieldsCount');
        const missingListEl = document.getElementById('missingFieldsList');

        const percentText = document.getElementById('completionPercentText');
        const statusText = document.getElementById('completionStatusText');

        if (percentText) {
            percentText.textContent = percent + '%';
        }

        if (statusText) {
            if (percent === 100) {
                statusText.className = 'fw-semibold text-success d-block mt-1';
                statusText.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Kompletu 100%';
            } else {
                statusText.className = 'fw-semibold text-danger d-block mt-1';
                statusText.textContent = 'Seidauk Kompletu';
            }
        }

        if (bar) {
            bar.style.width = percent + '%';
            bar.setAttribute('aria-valuenow', percent);
            if (percent === 100) {
                bar.className = 'progress-bar bg-success';
            } else if (percent >= 50) {
                bar.className = 'progress-bar bg-success';
            } else {
                bar.className = 'progress-bar bg-warning';
            }
        }

        if (filledEl) filledEl.textContent = filledCount;
        if (totalEl) totalEl.textContent = totalCount;
        if (missingCountEl) missingCountEl.textContent = missingFields.length;

        if (missingListEl) {
            missingListEl.innerHTML = '';
            if (missingFields.length === 0) {
                missingListEl.innerHTML = '<span class="text-success small fw-semibold"><i class="bi bi-check-circle-fill me-1"></i>Parabéns! Dadus hotu-hotu prenxe kompletu ona 100%.</span>';
            } else {
                missingFields.forEach(item => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'btn btn-outline-danger btn-sm py-1 px-2 text-start rounded-pill shadow-none';
                    btn.style.fontSize = '0.75rem';
                    btn.innerHTML = `<i class="bi bi-exclamation-circle me-1"></i>${item.field.label}`;
                    btn.addEventListener('click', function () {
                        if (item.element) {
                            item.element.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            item.element.focus();
                            item.element.classList.add('is-invalid');
                            setTimeout(() => {
                                item.element.classList.remove('is-invalid');
                            }, 2500);
                        }
                    });
                    missingListEl.appendChild(btn);
                });
            }
        }
    }

    // -------------------------------------------------------------
    // 1. Administrative Cascade: Munisípiu -> Postu -> Suku -> Aldeia
    // -------------------------------------------------------------
    function initCascade(prefix, tree, initial) {
        const munEl = document.getElementById(prefix + '_municipio');
        const postoEl = document.getElementById(prefix + '_posto');
        const sucoEl = document.getElementById(prefix + '_suco');
        const aldeiaEl = document.getElementById(prefix + '_aldeia');

        if (!munEl || !postoEl || !sucoEl || !aldeiaEl) return;

        // Populate Municipios if not already filled
        if (munEl.options.length <= 1) {
            munEl.innerHTML = '<option value="">-- Hili Munisípiu --</option>';
            Object.keys(tree).sort().forEach(m => {
                const opt = document.createElement('option');
                opt.value = m;
                opt.textContent = m;
                if (initial.municipio && initial.municipio.toUpperCase() === m.toUpperCase()) {
                    opt.selected = true;
                }
                munEl.appendChild(opt);
            });
        }

        function populatePostos(resetSelection = false) {
            const m = munEl.value;
            const currentSelected = resetSelection ? '' : (initial.posto || postoEl.value);
            postoEl.innerHTML = '<option value="">-- Hili Postu --</option>';
            sucoEl.innerHTML = '<option value="">-- Hili Suku --</option>';
            aldeiaEl.innerHTML = '<option value="">-- Hili Aldeia --</option>';

            const matchedM = Object.keys(tree).find(k => k.toUpperCase() === (m || '').toUpperCase());
            if (matchedM && tree[matchedM]) {
                Object.keys(tree[matchedM]).sort().forEach(p => {
                    const opt = document.createElement('option');
                    opt.value = p;
                    opt.textContent = p;
                    if (currentSelected && currentSelected.toUpperCase() === p.toUpperCase()) {
                        opt.selected = true;
                    }
                    postoEl.appendChild(opt);
                });
            }
            populateSucos(resetSelection);
        }

        function populateSucos(resetSelection = false) {
            const m = munEl.value;
            const p = postoEl.value;
            const currentSelected = resetSelection ? '' : (initial.suco || sucoEl.value);
            sucoEl.innerHTML = '<option value="">-- Hili Suku --</option>';
            aldeiaEl.innerHTML = '<option value="">-- Hili Aldeia --</option>';

            const matchedM = Object.keys(tree).find(k => k.toUpperCase() === (m || '').toUpperCase());
            if (matchedM && tree[matchedM]) {
                const matchedP = Object.keys(tree[matchedM]).find(k => k.toUpperCase() === (p || '').toUpperCase());
                if (matchedP && tree[matchedM][matchedP]) {
                    Object.keys(tree[matchedM][matchedP]).sort().forEach(s => {
                        const opt = document.createElement('option');
                        opt.value = s;
                        opt.textContent = s;
                        if (currentSelected && currentSelected.toUpperCase() === s.toUpperCase()) {
                            opt.selected = true;
                        }
                        sucoEl.appendChild(opt);
                    });
                }
            }
            populateAldeias(resetSelection);
        }

        function populateAldeias(resetSelection = false) {
            const m = munEl.value;
            const p = postoEl.value;
            const s = sucoEl.value;
            const currentSelected = resetSelection ? '' : (initial.aldeia || aldeiaEl.value);
            aldeiaEl.innerHTML = '<option value="">-- Hili Aldeia --</option>';

            const matchedM = Object.keys(tree).find(k => k.toUpperCase() === (m || '').toUpperCase());
            if (matchedM && tree[matchedM]) {
                const matchedP = Object.keys(tree[matchedM]).find(k => k.toUpperCase() === (p || '').toUpperCase());
                if (matchedP && tree[matchedM][matchedP]) {
                    const matchedS = Object.keys(tree[matchedM][matchedP]).find(k => k.toUpperCase() === (s || '').toUpperCase());
                    if (matchedS && tree[matchedM][matchedP][matchedS]) {
                        const aldeias = tree[matchedM][matchedP][matchedS];
                        aldeias.sort().forEach(a => {
                            const opt = document.createElement('option');
                            opt.value = a;
                            opt.textContent = a;
                            if (currentSelected && currentSelected.toUpperCase() === a.toUpperCase()) {
                                opt.selected = true;
                            }
                            aldeiaEl.appendChild(opt);
                        });
                    }
                }
            }
        }

        munEl.addEventListener('change', () => {
            initial.posto = '';
            initial.suco = '';
            initial.aldeia = '';
            populatePostos(true);
            if (prefix === 'hela' && typeof window._updateTransporte === 'function') {
                window._updateTransporte();
            }
        });

        postoEl.addEventListener('change', () => {
            initial.suco = '';
            initial.aldeia = '';
            populateSucos(true);
        });

        sucoEl.addEventListener('change', () => {
            initial.aldeia = '';
            populateAldeias(true);
        });

        if (postoEl.options.length <= 1 && munEl.value) {
            populatePostos(false);
        }
    }

    initCascade('moris', geoTree, {
        municipio: '{{ old("municipio_moris", $funcionario->municipio_moris) }}',
        posto: '{{ old("posto_moris", $funcionario->posto_moris) }}',
        suco: '{{ old("suco_moris", $funcionario->suco_moris) }}',
        aldeia: '{{ old("aldeia_moris", $funcionario->aldeia_moris) }}'
    });

    initCascade('hela', geoTree, {
        municipio: '{{ old("municipio_hela", $funcionario->municipio_hela) }}',
        posto: '{{ old("posto_hela", $funcionario->posto_hela) }}',
        suco: '{{ old("suco_hela", $funcionario->suco_hela) }}',
        aldeia: '{{ old("aldeia_hela", $funcionario->aldeia_hela) }}'
    });

    // -------------------------------------------------------------
    // 2. Organization 4-Level Cascade: Diresaun Jerál -> Diresaun Nasionál -> Departamentu -> Secção
    // -------------------------------------------------------------
    const dgSelect = document.getElementById('diresaun_geral');
    const dnSelect = document.getElementById('diresaun_nacional');
    const depSelect = document.getElementById('departamento');
    const secSelect = document.getElementById('seccao');

    let initialDg = @json(old('diresaun_geral', $scopedDg ?? $funcionario->diresaun_geral));
    const initialDn = @json(old('diresaun_nacional', $scopedDn ?? $funcionario->diresaun_nacional));
    const lockedDn = @json($scopedDn ?? '');
    const initialDep = '{{ old("departamento", $funcionario->departamento ?? $funcionario->departamentu) }}';
    const initialSec = '{{ old("seccao", $funcionario->seccao ?? "") }}';

    function initOrgCascade() {
        let resolvedDn = '';
        if (initialDn) {
            const allDns = Object.keys(dnToDg);
            resolvedDn = allDns.find(k => k.trim().toLowerCase() === initialDn.trim().toLowerCase()) || '';
            if (!resolvedDn) {
                resolvedDn = allDns.find(k => k.toLowerCase().includes(initialDn.toLowerCase()) || initialDn.toLowerCase().includes(k.toLowerCase())) || '';
            }
            if (resolvedDn && dnToDg[resolvedDn] && !initialDg) {
                initialDg = dnToDg[resolvedDn];
                dgSelect.value = initialDg;
            } else if (initialDg) {
                dgSelect.value = initialDg;
            }
        } else if (initialDg) {
            dgSelect.value = initialDg;
        }

        function populateDiresoens(preserveSelection = false) {
            const selectedDg = dgSelect.value;
            const targetDn = preserveSelection ? (dnSelect.value || resolvedDn || initialDn) : '';

            if (lockedDn) {
                dnSelect.innerHTML = '';
                const opt = document.createElement('option');
                opt.value = lockedDn;
                opt.textContent = lockedDn;
                opt.selected = true;
                dnSelect.appendChild(opt);
                populateDepartamentos(preserveSelection);
                return;
            }

            dnSelect.innerHTML = '<option value="">-- Hili Diresaun Nasionál (Se Iha / Opcional) --</option>';

            let foundSelected = false;

            if (selectedDg && orgTree[selectedDg]) {
                Object.keys(orgTree[selectedDg]).forEach(dn => {
                    const opt = document.createElement('option');
                    opt.value = dn;
                    opt.textContent = dn;
                    if (targetDn && (dn === targetDn || dn.toLowerCase() === targetDn.toLowerCase() || (resolvedDn && dn === resolvedDn))) {
                        opt.selected = true;
                        foundSelected = true;
                    }
                    dnSelect.appendChild(opt);
                });
            } else {
                Object.keys(orgTree).forEach(dgName => {
                    const dns = Object.keys(orgTree[dgName]);
                    if (dns.length > 0) {
                        const group = document.createElement('optgroup');
                        group.label = dgName;
                        dns.forEach(dn => {
                            const opt = document.createElement('option');
                            opt.value = dn;
                            opt.textContent = dn;
                            if (targetDn && (dn === targetDn || dn.toLowerCase() === targetDn.toLowerCase() || (resolvedDn && dn === resolvedDn))) {
                                opt.selected = true;
                                foundSelected = true;
                            }
                            group.appendChild(opt);
                        });
                        dnSelect.appendChild(group);
                    }
                });
            }

            if (targetDn && !foundSelected && targetDn !== '-- Hili Diresaun Nasionál --') {
                const opt = document.createElement('option');
                opt.value = targetDn;
                opt.textContent = targetDn + ' (Dadus Atual)';
                opt.selected = true;
                dnSelect.appendChild(opt);
            }

            populateDepartamentos(preserveSelection);
        }

        function populateDepartamentos(preserveSelection = false) {
            const selectedDn = dnSelect.value;
            const targetDep = preserveSelection ? (depSelect.value || initialDep) : '';

            depSelect.innerHTML = '<option value="">-- Hili Departamentu (Se Iha / Opcional) --</option>';

            let foundDep = false;
            let activeDeps = dnToDeps[selectedDn] || (resolvedDn && dnToDeps[resolvedDn]) || [];

            if (!activeDeps.length && selectedDn) {
                for (const k in dnToDeps) {
                    if (k.toLowerCase().includes(selectedDn.toLowerCase()) || selectedDn.toLowerCase().includes(k.toLowerCase())) {
                        activeDeps = dnToDeps[k];
                        break;
                    }
                }
            }

            if (activeDeps.length > 0) {
                activeDeps.forEach(dep => {
                    const opt = document.createElement('option');
                    opt.value = dep;
                    opt.textContent = dep;
                    if (targetDep && (dep === targetDep || dep.toLowerCase() === targetDep.toLowerCase())) {
                        opt.selected = true;
                        foundDep = true;
                    }
                    depSelect.appendChild(opt);
                });
            } else if (selectedDn) {
                const opt = document.createElement('option');
                opt.value = '';
                opt.textContent = '-- La iha departamentu rejistadu ba diresaun ne\'e --';
                opt.disabled = true;
                depSelect.appendChild(opt);
            }

            if (targetDep && !foundDep && targetDep !== '-- Hili Departamentu --') {
                const opt = document.createElement('option');
                opt.value = targetDep;
                opt.textContent = targetDep + ' (Dadus Atual)';
                opt.selected = true;
                depSelect.appendChild(opt);
            }

            populateSeccaos(preserveSelection);
        }

        function populateSeccaos(preserveSelection = false) {
            const selectedDep = depSelect.value;
            const targetSec = preserveSelection ? (secSelect.value || initialSec) : '';

            secSelect.innerHTML = '<option value="">-- Hili Secção (Se Iha / Opcional) --</option>';

            if (selectedDep && depToSeccaos[selectedDep] && depToSeccaos[selectedDep].length > 0) {
                secSelect.disabled = false;
                let foundSec = false;
                depToSeccaos[selectedDep].forEach(sec => {
                    const opt = document.createElement('option');
                    opt.value = sec;
                    opt.textContent = sec;
                    if (targetSec && (sec === targetSec || sec.toLowerCase() === targetSec.toLowerCase())) {
                        opt.selected = true;
                        foundSec = true;
                    }
                    secSelect.appendChild(opt);
                });
                if (targetSec && !foundSec) {
                    const opt = document.createElement('option');
                    opt.value = targetSec;
                    opt.textContent = targetSec + ' (Dadus Atual)';
                    opt.selected = true;
                    secSelect.appendChild(opt);
                }
            } else if (selectedDep) {
                secSelect.disabled = false;
                secSelect.innerHTML = '<option value="">-- La iha secção ba departamentu ne\'e --</option>';
                if (targetSec) {
                    const opt = document.createElement('option');
                    opt.value = targetSec;
                    opt.textContent = targetSec + ' (Dadus Atual)';
                    opt.selected = true;
                    secSelect.appendChild(opt);
                }
            } else {
                secSelect.disabled = true;
                secSelect.innerHTML = '<option value="">-- Hili Departamentu uluk --</option>';
            }
        }

        dgSelect.addEventListener('change', function () {
            populateDiresoens(false);
        });

        dnSelect.addEventListener('change', function () {
            const selectedDn = dnSelect.value;
            if (selectedDn && dnToDg[selectedDn] && !dgSelect.value) {
                dgSelect.value = dnToDg[selectedDn];
                populateDiresoens(true);
                return;
            }
            populateDepartamentos(false);
        });

        depSelect.addEventListener('change', function () {
            populateSeccaos(false);
        });

        if (dnSelect.options.length <= 1) {
            populateDiresoens(true);
        }
    }

    initOrgCascade();

    // -------------------------------------------------------------
    // 2b. Kolokasaun Guarda (Conditional: Kargo Actual = Guarda)
    // -------------------------------------------------------------
    function checkColocacaoGuarda() {
        const kargoEl = document.getElementById('kargo_actual');
        const container = document.getElementById('container_colocacao_guarda');
        if (!container) return;

        const kargoText = kargoEl ? (kargoEl.value || '').trim().toLowerCase() : '';

        // Trigger whenever Kargo Actual is Guarda (independent of DG, DN, or Departamentu)
        const isGuarda = kargoText.indexOf('guarda') !== -1;

        if (isGuarda) {
            container.style.display = 'block';
            handleCategoriaColocacao(true);
        } else {
            container.style.display = 'none';
        }
    }

    function handleCategoriaColocacao(preserve = false) {
        const catEl = document.getElementById('categoria_colocacao');
        const boxMun = document.getElementById('box_municipio_colocacao');
        const boxPosto = document.getElementById('box_posto_colocacao');
        const munEl = document.getElementById('municipio_colocacao');
        const postoEl = document.getElementById('posto_colocacao');

        if (!catEl || !boxMun || !boxPosto) return;

        const val = (catEl.value || '').trim().toLowerCase();

        // If Munisípiu or Postu selected: show Munisípiu and Postu cascade
        if (val.indexOf('mun') !== -1 || val.indexOf('post') !== -1) {
            boxMun.style.display = 'block';
            boxPosto.style.display = 'block';
            populateColocacaoPostos(preserve);
        } else {
            // Nasionál or empty: hide both Munisípiu and Postu
            boxMun.style.display = 'none';
            boxPosto.style.display = 'none';
            if (!preserve) {
                if (munEl) munEl.value = '';
                if (postoEl) {
                    postoEl.innerHTML = '<option value="">-- Hili Postu --</option>';
                    postoEl.value = '';
                }
            }
        }
    }

    function populateColocacaoPostos(preserve = false) {
        const munEl = document.getElementById('municipio_colocacao');
        const postoEl = document.getElementById('posto_colocacao');
        if (!munEl || !postoEl || typeof geoTree === 'undefined') return;

        const selectedMun = (munEl.value || '').trim();
        const currentPosto = postoEl.value || (postoEl.dataset.initial || '');

        postoEl.innerHTML = '<option value="">-- Hili Postu --</option>';
        if (!selectedMun) return;

        const matchedM = Object.keys(geoTree).find(k => k.toUpperCase() === selectedMun.toUpperCase());
        if (matchedM && geoTree[matchedM]) {
            Object.keys(geoTree[matchedM]).sort().forEach(p => {
                const opt = document.createElement('option');
                opt.value = p;
                opt.textContent = p;
                if (preserve && currentPosto && currentPosto.toUpperCase() === p.toUpperCase()) {
                    opt.selected = true;
                }
                postoEl.appendChild(opt);
            });
        }
    }

    const kargoElForGuarda = document.getElementById('kargo_actual');
    const catColocEl = document.getElementById('categoria_colocacao');
    const munColocEl = document.getElementById('municipio_colocacao');

    if (kargoElForGuarda) {
        kargoElForGuarda.addEventListener('change', checkColocacaoGuarda);
        kargoElForGuarda.addEventListener('input', checkColocacaoGuarda);
    }
    if (catColocEl) catColocEl.addEventListener('change', function () { handleCategoriaColocacao(false); });
    if (munColocEl) munColocEl.addEventListener('change', function () { populateColocacaoPostos(false); });

    checkColocacaoGuarda();

    // -------------------------------------------------------------
    // 3. Automated Salary Scale: Grau & Eskalaun -> Saláriu (Disabled)
    // -------------------------------------------------------------
    const klasifikasaunSelect = document.getElementById('klasifikasaun_servisu');
    const grauSelect = document.getElementById('salario_grau');
    const escalaoSelect = document.getElementById('salario_escalao');
    const salarioDisplay = document.getElementById('vencimento_salario_display');
    const salarioInput = document.getElementById('vencimento_salario');
    const initialEscalao = '{{ old("escalao", $funcionario->escalao) }}';
    const grauDisabledBadge = document.getElementById('grau_disabled_badge');
    const escalaoDisabledBadge = document.getElementById('escalao_disabled_badge');
    const grauHelpText = document.getElementById('grau_help_text');
    const escalaoHelpText = document.getElementById('escalao_help_text');

    function isSpecialVensimentuKlasifikasaun(rawVal) {
        if (!rawVal) return false;
        const v = rawVal.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/\s+/g, ' ').trim();
        if (v.includes('apontament') && (v.includes('polit') || v.includes('poit'))) return true;
        if (v.includes('termu sert') || v.includes('termo cert') || v.includes('termu cert')) return true;
        if ((v.includes('assesor') || v.includes('assessor')) && (v.includes('internas') || v.includes('internac'))) return true;
        if ((v.includes('assesor') || v.includes('assessor')) && (v.includes('nasion') || v.includes('nacion'))) return true;
        return false;
    }

    function isNonCareerKlasifikasaun(rawVal) {
        if (!rawVal) return false;
        const v = rawVal.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/\s+/g, ' ').trim();
        if (v.includes('lateral entry')) return true;
        return isSpecialVensimentuKlasifikasaun(rawVal);
    }

    function checkKlasifikasaunServisu(isInit = false) {
        if (!klasifikasaunSelect || !grauSelect || !escalaoSelect) return;
        const isNonCareer = isNonCareerKlasifikasaun(klasifikasaunSelect.value);
        const isSpecialVens = isSpecialVensimentuKlasifikasaun(klasifikasaunSelect.value);

        if (isNonCareer) {
            grauSelect.disabled = true;
            grauSelect.classList.add('bg-light');
            grauSelect.style.cursor = 'not-allowed';
            if (!isInit) {
                grauSelect.value = '';
            }
            if (grauDisabledBadge) grauDisabledBadge.classList.remove('d-none');
            if (grauHelpText) {
                grauHelpText.innerHTML = '<span class="text-danger fw-semibold"><i class="bi bi-x-circle me-1"></i>Disable ba ' + klasifikasaunSelect.value + '.</span>';
            }

            escalaoSelect.disabled = true;
            escalaoSelect.classList.add('bg-light');
            escalaoSelect.style.cursor = 'not-allowed';
            escalaoSelect.innerHTML = '<option value="">-- La Aplikável (Disabled) --</option>';
            escalaoSelect.value = '';
            if (escalaoDisabledBadge) escalaoDisabledBadge.classList.remove('d-none');
            if (escalaoHelpText) {
                escalaoHelpText.innerHTML = '<span class="text-danger fw-semibold"><i class="bi bi-x-circle me-1"></i>Eskalaun la funsiona ba kategoria ne\'e.</span>';
            }

            if (!isInit) {
                salarioDisplay.value = '$0.00';
                salarioInput.value = '0.00';
                calcTotal();
            }
        } else {
            grauSelect.disabled = false;
            grauSelect.classList.remove('bg-light');
            grauSelect.style.cursor = '';
            if (grauDisabledBadge) grauDisabledBadge.classList.add('d-none');
            if (grauHelpText) {
                grauHelpText.innerHTML = 'Grau salariál funsionáriu permanente.';
            }

            escalaoSelect.disabled = false;
            escalaoSelect.classList.remove('bg-light');
            escalaoSelect.style.cursor = '';
            if (escalaoDisabledBadge) escalaoDisabledBadge.classList.add('d-none');
            if (escalaoHelpText) {
                escalaoHelpText.innerHTML = '<i class="bi bi-info-circle me-1"></i>Eskalaun mosu tuir Grau ne\'ebé hili.';
            }

            if (!isInit) {
                populateEscaloes();
            }
        }

        // Handle Kargu / Pozisaun disable & manual Vensimentu ($) field for the 4 special classifications
        const cargoEl = document.getElementById('cargo_select');
        const cargoBadge = document.getElementById('cargo_disabled_badge');
        const cargoHelp = document.getElementById('cargo_help_text');
        const cargoDisp = document.getElementById('vencimento_cargo_display');
        const cargoHid = document.getElementById('vencimento_cargo');
        const vensWrap = document.getElementById('vensimentu_manual_wrapper');
        const vensInput = document.getElementById('vencimento_manual');

        if (cargoEl) {
            if (isSpecialVens) {
                cargoEl.disabled = true;
                cargoEl.classList.add('bg-light');
                cargoEl.style.cursor = 'not-allowed';
                cargoEl.value = '';
                if (cargoBadge) cargoBadge.classList.remove('d-none');
                if (cargoHelp) {
                    cargoHelp.innerHTML = '<span class="text-danger fw-semibold"><i class="bi bi-x-circle me-1"></i>Disable ba ' + klasifikasaunSelect.value + '.</span>';
                }
                if (cargoDisp) cargoDisp.value = '$0.00';
                if (cargoHid) cargoHid.value = '0.00';
                if (vensWrap) vensWrap.classList.remove('d-none');
                if (vensInput) vensInput.disabled = false;
            } else {
                cargoEl.disabled = false;
                cargoEl.classList.remove('bg-light');
                cargoEl.style.cursor = '';
                if (cargoBadge) cargoBadge.classList.add('d-none');
                if (cargoHelp) cargoHelp.textContent = 'Hili kargu / pozisaun.';
                if (vensWrap) vensWrap.classList.add('d-none');
                if (vensInput) {
                    vensInput.disabled = true;
                    if (!isInit) vensInput.value = '0.00';
                }
            }
        }

        if (typeof window.calcTotal === 'function') {
            window.calcTotal();
        }
        if (typeof calculateFormCompletion === 'function') {
            calculateFormCompletion();
        }
    }

    if (klasifikasaunSelect) {
        klasifikasaunSelect.addEventListener('change', function () {
            checkKlasifikasaunServisu(false);
        });
    }

    // -------------------------------------------------------------
    // 3. Automated Salary Scale: Grau & Eskalaun -> Saláriu Baze ($)
    // -------------------------------------------------------------
    window.handleGrauChange = function() {
        if (!grauSelect) return;
        window.populateEscaloes();
        if (typeof calcTotal === 'function') calcTotal();
    };

    window.populateEscaloes = function() {
        if (!grauSelect || !escalaoSelect) return;
        const g = (grauSelect.value || '').toUpperCase();
        const curEsc = escalaoSelect.value || initialEscalao;
        escalaoSelect.innerHTML = '<option value="" data-valor="0">-- Hili Eskalaun --</option>';

        if (g && typeof salariosTree !== 'undefined' && salariosTree[g]) {
            let firstEsc = null;
            Object.keys(salariosTree[g]).forEach(esc => {
                if (!firstEsc) firstEsc = esc;
                const val = parseFloat(salariosTree[g][esc]);
                const opt = document.createElement('option');
                opt.value = esc;
                opt.setAttribute('data-valor', val);
                opt.textContent = esc + ' ($' + val.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ')';
                if (curEsc === esc) {
                    opt.selected = true;
                }
                escalaoSelect.appendChild(opt);
            });

            // Auto-select first escalao if not already selected
            if (!escalaoSelect.value && firstEsc) {
                escalaoSelect.value = firstEsc;
            }
        }
        window.updateSalario();
    };

    window.updateSalario = function() {
        if (!salarioDisplay || !salarioInput) return;
        const g = grauSelect ? (grauSelect.value || '').toUpperCase() : '';
        const e = escalaoSelect ? escalaoSelect.value : '';

        let val = 0;
        if (escalaoSelect && escalaoSelect.selectedIndex >= 0) {
            const opt = escalaoSelect.options[escalaoSelect.selectedIndex];
            if (opt && opt.getAttribute('data-valor') !== null && opt.value !== '') {
                val = parseFloat(opt.getAttribute('data-valor')) || 0;
            } else if (opt && opt.text && opt.value !== '') {
                const m = opt.text.match(/\$([0-9]+(\.[0-9]+)?)/);
                if (m) val = parseFloat(m[1]) || 0;
            }
        }

        if (val === 0 && g && e && typeof salariosTree !== 'undefined' && salariosTree[g] && salariosTree[g][e]) {
            val = parseFloat(salariosTree[g][e]) || 0;
        }

        salarioDisplay.value = '$' + val.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        salarioInput.value = val.toFixed(2);
        if (typeof calcTotal === 'function') calcTotal();
    };

    if (grauSelect) grauSelect.addEventListener('change', window.handleGrauChange);
    if (escalaoSelect) escalaoSelect.addEventListener('change', window.updateSalario);

    checkKlasifikasaunServisu(true);
    if (!grauSelect.disabled && escalaoSelect.options.length <= 1 && grauSelect.value) {
        window.handleGrauChange();
    }

    const editFormSubmit = document.querySelector('form[action="{{ route('funcionarios.update', $funcionario->id) }}"]') || document.querySelector('form');
    if (editFormSubmit) {
        editFormSubmit.addEventListener('submit', function () {
            if (grauSelect && grauSelect.disabled) {
                grauSelect.disabled = false;
            }
            if (escalaoSelect && escalaoSelect.disabled) {
                escalaoSelect.disabled = false;
            }
        });
    }

    // -------------------------------------------------------------
    // 4. Kargu / Pozisaun -> Vencimentu ba Cargo ($) (Auto-Fill & Read Only)
    // -------------------------------------------------------------
    const cargoSelect = document.getElementById('cargo_select');
    const kargoActualEl = document.getElementById('kargo_actual');
    if (cargoSelect) {
        ['change', 'input'].forEach(evt => {
            cargoSelect.addEventListener(evt, function(e) {
                window.updateCargo(e || cargoSelect);
            });
        });
        if (!cargoSelect.disabled && cargoSelect.value) {
            window.updateCargo(cargoSelect);
        }
    }

    if (kargoActualEl) {
        kargoActualEl.addEventListener('change', function () {
            if (cargoSelect && !cargoSelect.disabled) {
                const kVal = (kargoActualEl.value || '').toUpperCase();
                for (let i = 0; i < cargoSelect.options.length; i++) {
                    const cOpt = cargoSelect.options[i];
                    const cVal = (cOpt.value || '').toUpperCase();
                    if (kVal && cVal && (cVal === kVal || cVal.includes(kVal) || kVal.includes(cVal))) {
                        cargoSelect.selectedIndex = i;
                        window.updateCargo(cargoSelect);
                        break;
                    }
                }
            }
        });
    }

    // -------------------------------------------------------------
    // 5. Tabela ba Transporte -> Subsídiu ba Transporte ($) (Auto-Fill & Read Only)
    // -------------------------------------------------------------
    const catTransEl = document.getElementById('categoria_transporte');
    if (catTransEl) {
        ['change', 'input'].forEach(evt => {
            catTransEl.addEventListener(evt, function(e) {
                window.updateTransporteSubsidy(e || catTransEl);
            });
        });
        if (catTransEl.value) {
            window.updateTransporteSubsidy(catTransEl);
        }
    }

    // -------------------------------------------------------------
    // 5b. Fatin Servisu (Nasionál / Munisípiu) Linked Munisípiu
    // -------------------------------------------------------------
    const fatinServisuEl = document.getElementById('fatin_servisu_select');
    const distritoServisuEl = document.getElementById('distrito_servisu_select');
    const munHelpEl = document.getElementById('mun_servisu_help');

    function handleFatinServisu() {
        if (!fatinServisuEl || !distritoServisuEl) return;
        const val = (fatinServisuEl.value || '').toLowerCase().trim();
        if (!val) {
            distritoServisuEl.style.backgroundColor = '#ffffff';
            distritoServisuEl.style.pointerEvents = 'auto';
            if (munHelpEl) munHelpEl.textContent = 'Munisípiu fatin servisu funsionáriu.';
            return;
        }
        const isNacional = val.indexOf('mun') === -1;
        if (isNacional) {
            for (let i = 0; i < distritoServisuEl.options.length; i++) {
                const optText = (distritoServisuEl.options[i].text || '').toLowerCase();
                if (optText.indexOf('dili') !== -1 || optText.indexOf('díli') !== -1) {
                    distritoServisuEl.selectedIndex = i;
                    break;
                }
            }
            distritoServisuEl.style.backgroundColor = '#e9ecef';
            distritoServisuEl.style.pointerEvents = 'none';
            if (munHelpEl) munHelpEl.textContent = 'Fatin servisu nível Nasionál (Díli Sentrál).';
        } else {
            distritoServisuEl.style.backgroundColor = '#ffffff';
            distritoServisuEl.style.pointerEvents = 'auto';
            if (munHelpEl) munHelpEl.textContent = 'Hili munisípiu fatin servisu funsionáriu nian.';
        }
    }

    if (fatinServisuEl) {
        fatinServisuEl.addEventListener('change', handleFatinServisu);
        handleFatinServisu();
    }

    const editFormEl = document.querySelector('form');
    if (editFormEl) {
        editFormEl.addEventListener('submit', function () {
            if (distritoServisuEl && (!distritoServisuEl.value || distritoServisuEl.selectedIndex < 0)) {
                distritoServisuEl.selectedIndex = 0;
            }
        });
    }

    // -------------------------------------------------------------
    // 6. Total Vencimentu por Mês (Auto-calculated)
    // -------------------------------------------------------------
    function calcTotal() {
        const salario = parseFloat(document.getElementById('vencimento_salario').value) || 0;
        const cargo = parseFloat(document.getElementById('vencimento_cargo').value) || 0;
        const vmEl = document.getElementById('vencimento_manual');
        const vencimentoManual = (vmEl && !vmEl.disabled) ? (parseFloat(vmEl.value) || 0) : 0;
        const transporte = parseFloat(document.getElementById('subsidio_transporte').value) || 0;
        const alimentacao = parseFloat(document.getElementById('subsidio_alimentacao').value) || 0;
        const fenlae = parseFloat(document.getElementById('subsidio_fenlae').value) || 0;
        const oan = parseFloat(document.getElementById('subsidio_oan').value) || 0;
        const adicional = parseFloat(document.getElementById('adicional').value) || 0;

        const total = salario + cargo + vencimentoManual + transporte + alimentacao + fenlae + oan + adicional;
        document.getElementById('total_vencimento_display').value = '$' + total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        document.getElementById('total_vencimento').value = total.toFixed(2);

        // Taca: 10% of (total - 500) if total > 500, else 0
        const taca = total > 500 ? parseFloat(((total - 500) * 0.10).toFixed(2)) : 0;
        document.getElementById('taca_display').value = '$' + taca.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        document.getElementById('taca').value = taca.toFixed(2);

        // Segurança Social: 4% of total
        const seguranca = parseFloat((total * 0.04).toFixed(2));
        document.getElementById('seguranca_display').value = '$' + seguranca.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        document.getElementById('seguranca_social').value = seguranca.toFixed(2);

        // Net Pay: Total Vencimentu - Taca - Seguransa Sosiál
        const netPay = parseFloat((total - taca - seguranca).toFixed(2));
        const netPayDisp = document.getElementById('net_pay_display');
        const netPayInput = document.getElementById('net_pay');
        if (netPayDisp) netPayDisp.value = '$' + netPay.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        if (netPayInput) netPayInput.value = netPay.toFixed(2);
    }
    window.calcTotal = calcTotal;

    document.querySelectorAll('.subsidio-manual').forEach(input => {
        input.addEventListener('input', calcTotal);
    });

    // -------------------------------------------------------------
    // 7. Fotografia & Asinatura Live Preview
    // -------------------------------------------------------------
    const fotoInput = document.getElementById('fotografia_input');
    const fotoPreview = document.getElementById('fotografia_preview');
    if (fotoInput && fotoPreview) {
        fotoInput.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (evt) {
                    fotoPreview.src = evt.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    }

    const signInput = document.getElementById('asinatura_input');
    const signPreview = document.getElementById('asinatura_preview');
    if (signInput && signPreview) {
        signInput.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (evt) {
                    signPreview.src = evt.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // -------------------------------------------------------------
    // 8. Auto Idade (Age) from Data Moris
    // -------------------------------------------------------------
    function calcAge() {
        const dataMoris = document.getElementById('data_moris');
        const idadeInput = document.getElementById('idade');
        if (!dataMoris || !idadeInput) return;

        const val = dataMoris.value;
        if (!val) {
            idadeInput.value = '';
            return;
        }

        const birthDate = new Date(val);
        if (isNaN(birthDate.getTime())) return;

        const today = new Date();
        let age = today.getFullYear() - birthDate.getFullYear();
        const m = today.getMonth() - birthDate.getMonth();
        if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
            age--;
        }
        idadeInput.value = age >= 0 ? age : 0;
        if (typeof calcIdadeIkus === 'function') {
            calcIdadeIkus();
        }
    }

    const dataMorisEl = document.getElementById('data_moris');
    if (dataMorisEl) {
        dataMorisEl.addEventListener('change', calcAge);
        dataMorisEl.addEventListener('input', calcAge);
        if (dataMorisEl.value && !document.getElementById('idade').value) calcAge();
    }

    // -------------------------------------------------------------
    // 9. Auto Durasaun Servisu (Years of Service) from Data Comesa Servisu
    // -------------------------------------------------------------
    function calcServiceYears() {
        const dataComesa = document.getElementById('data_comesa_servisu');
        const tinanInput = document.getElementById('tinan_servisu');
        if (!dataComesa || !tinanInput) return;

        const val = dataComesa.value;
        if (!val) {
            tinanInput.value = '';
            return;
        }

        const startDate = new Date(val);
        if (isNaN(startDate.getTime())) return;

        const today = new Date();
        let years = today.getFullYear() - startDate.getFullYear();
        const m = today.getMonth() - startDate.getMonth();
        if (m < 0 || (m === 0 && today.getDate() < startDate.getDate())) {
            years--;
        }
        tinanInput.value = years >= 0 ? years : 0;
    }

    const dataComesaEl = document.getElementById('data_comesa_servisu');
    if (dataComesaEl) {
        dataComesaEl.addEventListener('change', calcServiceYears);
        dataComesaEl.addEventListener('input', calcServiceYears);
        if (dataComesaEl.value && !document.getElementById('tinan_servisu').value) calcServiceYears();
    }

    // -------------------------------------------------------------
    // 9b. Status Servisu: Falecidu -> Data Falecidu & Idade Ikus
    // -------------------------------------------------------------
    window.calcIdadeIkus = function() {
        const dataMoris = document.getElementById('data_moris');
        const dataFalecidu = document.getElementById('data_falecidu');
        const idadeIkusInput = document.getElementById('idade_ikus');
        const idadeIkusSec1 = document.getElementById('idade_ikus_sec1_disp');
        const errFalecidu = document.getElementById('err_data_falecidu');

        if (!dataMoris || !dataFalecidu) return;

        // Set min attribute dynamically on data_falecidu
        if (dataMoris.value) {
            dataFalecidu.min = dataMoris.value;
        }

        if (!dataMoris.value || !dataFalecidu.value) {
            if (idadeIkusInput) idadeIkusInput.value = '';
            if (idadeIkusSec1) idadeIkusSec1.value = '';
            if (errFalecidu) errFalecidu.classList.add('d-none');
            dataFalecidu.classList.remove('is-invalid');
            return;
        }

        const birthDate = new Date(dataMoris.value);
        const deathDate = new Date(dataFalecidu.value);
        if (isNaN(birthDate.getTime()) || isNaN(deathDate.getTime())) {
            if (idadeIkusInput) idadeIkusInput.value = '';
            if (idadeIkusSec1) idadeIkusSec1.value = '';
            return;
        }

        // Validate: Data Falecidu cannot be earlier than Data Moris
        if (deathDate < birthDate) {
            if (idadeIkusInput) idadeIkusInput.value = '';
            if (idadeIkusSec1) idadeIkusSec1.value = '';
            dataFalecidu.classList.add('is-invalid');
            if (errFalecidu) {
                errFalecidu.textContent = 'Data Falecidu labele sedu liu fali Data Moris (' + dataMoris.value + ').';
                errFalecidu.classList.remove('d-none');
            }
            return;
        } else {
            dataFalecidu.classList.remove('is-invalid');
            if (errFalecidu) errFalecidu.classList.add('d-none');
        }

        let ageAtDeath = deathDate.getFullYear() - birthDate.getFullYear();
        const m = deathDate.getMonth() - birthDate.getMonth();
        if (m < 0 || (m === 0 && deathDate.getDate() < birthDate.getDate())) {
            ageAtDeath--;
        }
        const finalAge = ageAtDeath >= 0 ? ageAtDeath : 0;
        if (idadeIkusInput) idadeIkusInput.value = finalAge;
        if (idadeIkusSec1) idadeIkusSec1.value = finalAge;
    };

    window.handleStatusServisuChange = function(selectEl) {
        const statusSelect = selectEl || document.getElementById('status_servisu');
        if (!statusSelect) return;

        const val = (statusSelect.value || '').trim();
        const boxDataFalecidu = document.getElementById('box_data_falecidu');
        const boxIdadeIkus = document.getElementById('box_idade_ikus');
        const boxIdade = document.getElementById('box_idade');
        const boxIdadeIkusSec1 = document.getElementById('box_idade_ikus_sec1');
        const labelStatus = document.getElementById('label_status_servisu');
        const badgeFalecidu = document.getElementById('badge_falecidu_indicator');
        const containerStatus = document.getElementById('box_status_servisu');

        const condContainer = document.getElementById('box_status_conditional_container');
        const textLabelData = document.getElementById('text_label_data_status');
        const helpData = document.getElementById('help_data_status');
        const boxTipoSuspensaun = document.getElementById('box_tipo_suspensaun');
        const boxTipoInatividade = document.getElementById('box_tipo_inatividade');
        const boxObservasaun = document.getElementById('box_observasaun_status');

        if (val === 'Falecidu') {
            // Apply prominent red styling to Status Servisu select input
            statusSelect.classList.add('bg-danger', 'text-white', 'border-danger', 'fw-bold');
            statusSelect.style.setProperty('background-color', '#dc3545', 'important');
            statusSelect.style.setProperty('color', '#ffffff', 'important');
            statusSelect.style.setProperty('border-color', '#dc3545', 'important');

            if (labelStatus) {
                labelStatus.classList.remove('text-dark', 'text-success');
                labelStatus.classList.add('text-danger', 'fw-bold');
            }
            if (badgeFalecidu) badgeFalecidu.classList.remove('d-none');
            if (containerStatus) containerStatus.classList.add('border', 'border-danger', 'p-2', 'rounded-3', 'bg-danger', 'bg-opacity-10');

            // Show Data Falecidu and Idade Ikus
            if (boxDataFalecidu) {
                boxDataFalecidu.classList.remove('d-none');
                boxDataFalecidu.style.display = 'block';
            }
            if (boxIdadeIkus) {
                boxIdadeIkus.classList.remove('d-none');
                boxIdadeIkus.style.display = 'block';
            }
            if (boxIdadeIkusSec1) {
                boxIdadeIkusSec1.classList.remove('d-none');
                boxIdadeIkusSec1.style.display = 'block';
            }
            if (boxIdade) {
                boxIdade.classList.add('d-none');
                boxIdade.style.display = 'none';
            }

            // Hide dynamic conditional container
            if (condContainer) condContainer.classList.add('d-none');

            window.calcIdadeIkus();
            return;
        }

        // Revert red styling
        statusSelect.classList.remove('bg-danger', 'text-white', 'border-danger', 'fw-bold');
        statusSelect.style.backgroundColor = '';
        statusSelect.style.color = '';
        statusSelect.style.borderColor = '';

        if (labelStatus) {
            labelStatus.classList.remove('text-danger', 'fw-bold');
            labelStatus.classList.add('text-dark');
        }
        if (badgeFalecidu) badgeFalecidu.classList.add('d-none');
        if (containerStatus) containerStatus.classList.remove('border', 'border-danger', 'p-2', 'rounded-3', 'bg-danger', 'bg-opacity-10');

        // Hide Data Falecidu and Idade Ikus
        if (boxDataFalecidu) {
            boxDataFalecidu.classList.add('d-none');
            boxDataFalecidu.style.display = 'none';
        }
        if (boxIdadeIkus) {
            boxIdadeIkus.classList.add('d-none');
            boxIdadeIkus.style.display = 'none';
        }
        if (boxIdadeIkusSec1) {
            boxIdadeIkusSec1.classList.add('d-none');
            boxIdadeIkusSec1.style.display = 'none';
        }
        if (boxIdade) {
            boxIdade.classList.remove('d-none');
            boxIdade.style.display = 'block';
        }

        // Dynamic Conditional Statuses
        const conditionalStatuses = [
            'Lisensa Ho Vensimentu', 'Lisensa La Ho Vensimentu', 'Transferensia',
            'Reformadu', 'Suspensaun', 'Inatividade', 'Demisaun', 'Destakamentu', 'Permuta'
        ];

        if (conditionalStatuses.includes(val)) {
            if (condContainer) condContainer.classList.remove('d-none');

            // Dynamic Labels
            const statusNameSpan = document.getElementById('status_conditional_name');
            if (statusNameSpan) statusNameSpan.textContent = val;
            if (textLabelData) textLabelData.textContent = 'Data ' + val;
            if (helpData) helpData.textContent = 'Data efektivu ba ' + val + '.';

            // Suspensaun: show Tipo Suspensaun (20-120, 121-240)
            if (boxTipoSuspensaun) {
                if (val === 'Suspensaun') {
                    boxTipoSuspensaun.classList.remove('d-none');
                } else {
                    boxTipoSuspensaun.classList.add('d-none');
                }
            }

            // Inatividade: show Tipo Inatividade (Periudu Tinan 1, Periudu Tinan 2)
            if (boxTipoInatividade) {
                if (val === 'Inatividade') {
                    boxTipoInatividade.classList.remove('d-none');
                } else {
                    boxTipoInatividade.classList.add('d-none');
                }
            }

            // Observasaun
            if (boxObservasaun) boxObservasaun.classList.remove('d-none');
        } else {
            // Ativu or other
            if (condContainer) condContainer.classList.add('d-none');
        }
    };
    window.handleStatusServisuFalecidu = window.handleStatusServisuChange;

    const statusServisuEl = document.getElementById('status_servisu');
    if (statusServisuEl) {
        statusServisuEl.addEventListener('change', function() { window.handleStatusServisuChange(this); });
        statusServisuEl.addEventListener('input', function() { window.handleStatusServisuChange(this); });
    }

    const dataFaleciduEl = document.getElementById('data_falecidu');
    if (dataFaleciduEl) {
        dataFaleciduEl.addEventListener('change', window.calcIdadeIkus);
        dataFaleciduEl.addEventListener('input', window.calcIdadeIkus);
    }

    window.handleStatusServisuFalecidu();

    calcTotal();

    // -------------------------------------------------------------
    // 10. Live Form Completion Percentage Tracker Listeners
    // -------------------------------------------------------------
    const editForm = document.querySelector('form');
    if (editForm) {
        editForm.addEventListener('input', calculateFormCompletion);
        editForm.addEventListener('change', calculateFormCompletion);
    }

    setTimeout(calculateFormCompletion, 400);
    setTimeout(calculateFormCompletion, 1200);
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initEditScript);
} else {
    initEditScript();
}

// Webcam / Face ID Capture Modal Logic
let formWebcamStream = null;
let formFacingMode = 'user';
let tempCapturedFormPhoto = null;

function openFormWebcamModal() {
    tempCapturedFormPhoto = null;
    const preview = document.getElementById('formSnapshotPreview');
    if (preview) preview.classList.add('d-none');
    const btnRetake = document.getElementById('btnFormRetake');
    if (btnRetake) btnRetake.classList.add('d-none');
    const btnSnap = document.getElementById('btnFormSnap');
    if (btnSnap) btnSnap.classList.remove('d-none');
    const btnApply = document.getElementById('btnApplyFormPhoto');
    if (btnApply) btnApply.disabled = true;

    const modalEl = document.getElementById('formWebcamModal');
    const modal = new bootstrap.Modal(modalEl);
    modal.show();

    setTimeout(() => {
        startFormWebcam();
    }, 400);
}

async function startFormWebcam() {
    stopFormWebcam();
    const video = document.getElementById('formWebcamVideo');
    if (!video) return;

    try {
        const constraints = {
            video: {
                facingMode: formFacingMode,
                width: { ideal: 640 },
                height: { ideal: 480 }
            },
            audio: false
        };
        formWebcamStream = await navigator.mediaDevices.getUserMedia(constraints);
        video.srcObject = formWebcamStream;
        await video.play();
    } catch (err) {
        console.warn("Form webcam error:", err);
        try {
            formWebcamStream = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });
            video.srcObject = formWebcamStream;
            await video.play();
        } catch (e2) {
            console.error("Webcam completely unavailable:", e2);
        }
    }
}

function stopFormWebcam() {
    if (formWebcamStream) {
        formWebcamStream.getTracks().forEach(t => t.stop());
        formWebcamStream = null;
    }
    const video = document.getElementById('formWebcamVideo');
    if (video) video.srcObject = null;
}

function closeFormWebcamModal() {
    stopFormWebcam();
}

function switchFormWebcamFacing() {
    formFacingMode = (formFacingMode === 'user') ? 'environment' : 'user';
    startFormWebcam();
}

function triggerFormNativeCam() {
    const input = document.getElementById('formNativeCamInput');
    if (input) input.click();
}

document.addEventListener("DOMContentLoaded", function () {
    const nativeCam = document.getElementById('formNativeCamInput');
    if (nativeCam) {
        nativeCam.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function (evt) {
                tempCapturedFormPhoto = evt.target.result;
                const preview = document.getElementById('formSnapshotPreview');
                preview.src = tempCapturedFormPhoto;
                preview.classList.remove('d-none');
                document.getElementById('btnFormRetake').classList.remove('d-none');
                document.getElementById('btnFormSnap').classList.add('d-none');
                document.getElementById('btnApplyFormPhoto').disabled = false;
                stopFormWebcam();
            };
            reader.readAsDataURL(file);
        });
    }
});

function takeFormWebcamSnapshot() {
    const video = document.getElementById('formWebcamVideo');
    const canvas = document.getElementById('formWebcamCanvas');
    const preview = document.getElementById('formSnapshotPreview');
    if (!video || !canvas || !preview) return;

    const w = video.videoWidth || 640;
    const h = video.videoHeight || 480;

    canvas.width = w;
    canvas.height = h;
    const ctx = canvas.getContext('2d');

    ctx.translate(w, 0);
    ctx.scale(-1, 1);
    ctx.drawImage(video, 0, 0, w, h);

    tempCapturedFormPhoto = canvas.toDataURL('image/jpeg', 0.9);
    preview.src = tempCapturedFormPhoto;
    preview.classList.remove('d-none');

    document.getElementById('btnFormRetake').classList.remove('d-none');
    document.getElementById('btnFormSnap').classList.add('d-none');
    document.getElementById('btnApplyFormPhoto').disabled = false;
    stopFormWebcam();
}

function retakeFormWebcamSnapshot() {
    tempCapturedFormPhoto = null;
    document.getElementById('formSnapshotPreview').classList.add('d-none');
    document.getElementById('btnFormRetake').classList.add('d-none');
    document.getElementById('btnFormSnap').classList.remove('d-none');
    document.getElementById('btnApplyFormPhoto').disabled = true;
    startFormWebcam();
}

function applyFormWebcamPhoto() {
    if (!tempCapturedFormPhoto) return;

    // Set base64 input
    const base64Input = document.getElementById('fotografia_base64');
    if (base64Input) base64Input.value = tempCapturedFormPhoto;

    // Set preview image
    const fotoPreview = document.getElementById('fotografia_preview');
    if (fotoPreview) fotoPreview.src = tempCapturedFormPhoto;

    // Clear file input so base64 is prioritized
    const fileInput = document.getElementById('fotografia_input');
    if (fileInput) fileInput.value = '';

    const modalEl = document.getElementById('formWebcamModal');
    const modal = bootstrap.Modal.getInstance(modalEl);
    if (modal) modal.hide();
    stopFormWebcam();
}
</script>

<!-- Webcam / Face ID Capture Modal -->
<div class="modal fade" id="formWebcamModal" tabindex="-1" aria-labelledby="formWebcamModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header bg-primary text-white border-0 py-3 px-4">
                <h6 class="modal-title fw-bold mb-0" id="formWebcamModalLabel">
                    <i class="bi bi-camera-fill me-2"></i>Foti Foto Oin (Webcam / HP)
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" onclick="closeFormWebcamModal()"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <div class="position-relative mx-auto rounded-3 mb-3 bg-dark overflow-hidden" style="width: 100%; max-width: 320px; height: 260px;">
                    <!-- Face Guide Oval -->
                    <div class="position-absolute top-50 start-50 translate-middle rounded-circle border border-3 border-warning" style="width: 150px; height: 200px; z-index: 5; pointer-events: none; box-shadow: 0 0 0 9999px rgba(0,0,0,0.4);">
                        <div class="position-absolute top-0 start-50 translate-middle-x badge bg-warning text-dark font-monospace small px-2 py-1 mt-2">
                            Fatin Oin
                        </div>
                    </div>
                    <video id="formWebcamVideo" autoplay playsinline webkit-playsinline muted style="width: 100%; height: 100%; object-fit: cover; transform: scaleX(-1);"></video>
                    <canvas id="formWebcamCanvas" class="d-none"></canvas>
                    <img id="formSnapshotPreview" src="" class="w-100 h-100 position-absolute top-0 start-0 d-none" style="object-fit: cover; z-index: 8;" alt="Preview">
                </div>

                <input type="file" id="formNativeCamInput" accept="image/*" capture="user" class="d-none">

                <div class="d-flex justify-content-center gap-2 mb-3 flex-wrap">
                    <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold shadow-sm" id="btnFormSnap" onclick="takeFormWebcamSnapshot()">
                        <i class="bi bi-camera-fill me-1"></i>Foti Snapshot
                    </button>
                    <button type="button" class="btn btn-warning text-dark btn-sm rounded-pill px-3 fw-bold shadow-sm" onclick="triggerFormNativeCam()">
                        <i class="bi bi-phone-fill me-1"></i>Kamera HP
                    </button>
                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-2" onclick="switchFormWebcamFacing()" title="Muda Kamera">
                        <i class="bi bi-arrow-repeat"></i>
                    </button>
                    <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-3 d-none" id="btnFormRetake" onclick="retakeFormWebcamSnapshot()">
                        <i class="bi bi-trash me-1"></i>Foti Fali
                    </button>
                </div>

                <div class="p-2 rounded bg-light border small text-muted text-start" style="font-size: 0.75rem;">
                    <i class="bi bi-info-circle-fill text-primary me-1"></i>
                    Pozisiona oin iha oval klarak ho naroman ne'ebé di'ak. Foto ne'e sei sai baze ba Face Recognition Absénsia.
                </div>
            </div>
            <div class="modal-footer border-0 pt-0 px-4 pb-4">
                <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal" onclick="closeFormWebcamModal()">Kansela</button>
                <button type="button" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm" id="btnApplyFormPhoto" onclick="applyFormWebcamPhoto()" disabled>
                    <i class="bi bi-check-circle-fill me-1"></i>Uza Foto Ne'e
                </button>
            </div>
        </div>
    </div>
</div>
@endsection