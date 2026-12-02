@extends('layouts.app')

@section('title', 'Input Relatóriu Atividade Diária')
@section('page_title', 'Input Relatóriu Atividade Diária')

@section('content')
<div class="container-fluid px-0">

    <!-- Page Header Card -->
    <div class="card border-0 shadow-sm rounded-3 mb-4 bg-white">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-primary bg-opacity-10 p-3 text-primary me-3">
                        <i class="bi bi-pencil-square fs-3"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1 text-dark">Input Relatóriu Atividade Diária</h5>
                        <p class="text-muted small mb-0">
                            Prenxe relatóriu atividade loroloron nian tuir loron servisu (Segunda to'o Sexta-feira).
                        </p>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('relatorio_atividade.dashboard') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-speedometer2 me-1"></i>Dashboard
                    </a>
                    <a href="{{ route('relatorio_atividade.index') }}" class="btn btn-outline-primary">
                        <i class="bi bi-file-earmark-text me-1"></i>Lista Relatóriu
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert / Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>Favor verifika erru iha formuláriu:
            <ul class="mb-0 mt-1 small">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- WORKDAY / HOLIDAY LOCK NOTICE -->
    @if(!$workdayStatus['allowed'])
        <div class="alert alert-warning border-2 border-warning shadow-sm rounded-3 p-3 mb-4 d-flex align-items-start gap-3">
            <div class="rounded-circle bg-warning text-dark p-2 fs-4">
                <i class="bi bi-lock-fill"></i>
            </div>
            <div>
                <h6 class="fw-bold text-dark mb-1">
                    <i class="bi bi-calendar-x me-1"></i>Formuláriu Taka ba Fim-de-Semana / Feriadu (DISABLE)
                </h6>
                <p class="mb-1 text-dark small">
                    {{ $workdayStatus['reason'] }}
                </p>
                <small class="text-muted">
                    <i class="bi bi-info-circle me-1"></i>Tuir regra instituisionál, relatóriu atividade bele submete de'it iha loron servisu ofisiál Segunda-feira to'o Sexta-feira.
                </small>
            </div>
        </div>
    @endif

    <div class="row g-4">
        <!-- Main Form Column -->
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm rounded-3 bg-white">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-journal-text text-primary me-2"></i>Formuláriu Atividade Diária
                    </h6>
                    <span class="badge bg-light text-dark border">
                        <i class="bi bi-calendar-day me-1"></i>{{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('l, d F Y') }}
                    </span>
                </div>
                <div class="card-body p-3 p-md-4">
                    <form action="{{ route('relatorio_atividade.store') }}" method="POST" enctype="multipart/form-data" id="formRelatorioAtividade">
                        @csrf

                        <!-- Admin can select employee -->
                        @if((auth()->user()->isAdmin() || auth()->user()->isSuperAdmin()) && count($allFuncionarios) > 0)
                        <div class="mb-3 p-3 rounded-3 bg-light border">
                            <label class="form-label small fw-bold text-primary">
                                <i class="bi bi-person-lines-fill me-1"></i>Hili Funsionáriu (Opsaun Administrador)
                            </label>
                            <select name="funcionario_id_select" class="form-select form-select-sm" onchange="window.location.href='{{ route('relatorio_atividade.create') }}?funcionario_id=' + this.value + '&data={{ $selectedDate }}'">
                                <option value="">-- Hili Funsionáriu --</option>
                                @foreach($allFuncionarios as $af)
                                    <option value="{{ $af->id }}" {{ ($activeFunc && $activeFunc->id == $af->id) ? 'selected' : '' }}>
                                        [{{ $af->numero_id ?? 'N/A' }}] {{ $af->naran_kompletu }} ({{ $af->kargo_actual ?? $af->cargo ?? 'Staff' }})
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted" style="font-size: 0.72rem;">Administrador bele hili funsionáriu atu ajuda hatama relatóriu se presiza.</small>
                        </div>
                        @endif

                        @if(!$activeFunc)
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle me-2"></i>La iha dadus funsionáriu liga ba konta utilizadór ne'e. Se Ita boot Staff, favor husu ba Administrador atu liga Ita-nia konta ho Númeru ID Funsionáriu.
                            </div>
                        @else
                            <input type="hidden" name="funcionario_id" value="{{ $activeFunc->id }}">

                            <!-- Section 1: Informasaun Funsionáriu (Auto/Lock) -->
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted text-uppercase" style="letter-spacing: 0.5px;">
                                    1. Identidade & Unidade Orgánika (Automátiku husi Baze de Dadus)
                                </label>
                                <div class="row g-2">
                                    <div class="col-12 col-md-6">
                                        <div class="p-2 rounded bg-light border">
                                            <small class="text-muted d-block" style="font-size: 0.72rem;">Naran Funsionáriu:</small>
                                            <span class="fw-bold text-dark">{{ $activeFunc->naran_kompletu }}</span>
                                            <span class="badge bg-secondary font-monospace ms-1">{{ $activeFunc->numero_id ?? '-' }}</span>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <div class="p-2 rounded bg-light border">
                                            <small class="text-muted d-block" style="font-size: 0.72rem;">Kargu / Pozisaun:</small>
                                            <span class="fw-semibold text-primary">{{ $activeFunc->kargo_actual ?: ($activeFunc->cargo ?: 'Funsionáriu') }}</span>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="p-2 rounded bg-light border small">
                                            <small class="text-muted d-block" style="font-size: 0.72rem;">Unidade Orgánika Instituisionál:</small>
                                            <div>
                                                <i class="bi bi-buildings text-secondary me-1"></i>{{ $activeFunc->diresaun_geral ?? 'Diretu ba Ministériu' }}
                                                @if($activeFunc->diresaun_nacional)
                                                    <span class="text-muted mx-1">&rarr;</span>
                                                    <i class="bi bi-diagram-3 text-secondary me-1"></i>{{ $activeFunc->diresaun_nacional }}
                                                @endif
                                                @if($activeFunc->departamento)
                                                    <span class="text-muted mx-1">&rarr;</span>
                                                    <i class="bi bi-diagram-2 text-secondary me-1"></i>{{ $activeFunc->departamento }}
                                                @endif
                                                @if($activeFunc->seccao)
                                                    <span class="text-muted mx-1">&rarr;</span>
                                                    <span class="badge bg-info bg-opacity-25 text-dark border border-info">{{ $activeFunc->seccao }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-3 text-muted">

                            <!-- Section 2: Data & Oras Servisu -->
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted text-uppercase" style="letter-spacing: 0.5px;">
                                    2. Data & Oras Servisu (Segunda to'o Sexta-feira)
                                </label>
                                <div class="row g-2">
                                    <div class="col-12 col-md-4">
                                        <label class="form-label small fw-bold"><i class="bi bi-calendar-event text-primary me-1"></i>Data Atividade *</label>
                                        <input type="date" name="data_atividade" id="data_atividade" class="form-control"
                                               value="{{ old('data_atividade', $selectedDate) }}"
                                               {{ !$workdayStatus['allowed'] && !(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin()) ? 'disabled' : '' }}
                                               onchange="window.location.href='{{ route('relatorio_atividade.create') }}?data=' + this.value + '&funcionario_id={{ $activeFunc->id }}'" required>
                                        <small class="text-muted" style="font-size: 0.72rem;">Tuir kalendáriu servisu.</small>
                                    </div>
                                    <div class="col-6 col-md-4">
                                        <label class="form-label small fw-bold"><i class="bi bi-clock text-success me-1"></i>Hora Entrada *</label>
                                        <input type="time" name="hora_entrada" class="form-control"
                                               value="{{ old('hora_entrada', '08:00') }}"
                                               {{ !$workdayStatus['allowed'] && !(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin()) ? 'disabled' : '' }} required>
                                        <small class="text-muted" style="font-size: 0.72rem;">Oras hahú servisu (Padraun: 08:00).</small>
                                    </div>
                                    <div class="col-6 col-md-4">
                                        <label class="form-label small fw-bold"><i class="bi bi-clock-history text-danger me-1"></i>Hora Sai *</label>
                                        <input type="time" name="hora_sai" class="form-control"
                                               value="{{ old('hora_sai', '17:00') }}"
                                               {{ !$workdayStatus['allowed'] && !(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin()) ? 'disabled' : '' }} required>
                                        <small class="text-muted" style="font-size: 0.72rem;">Oras remata servisu (Padraun: 17:00).</small>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-3 text-muted">

                            <!-- Section 3: Konteúdu Atividade -->
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted text-uppercase" style="letter-spacing: 0.5px;">
                                    3. Relatóriu Servisu Hala'o Loron Ne'e
                                </label>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold">
                                        <i class="bi bi-card-text text-primary me-1"></i>Deskrisaun Atividade Servisu *
                                    </label>
                                    <textarea name="deskrisaun_atividade" rows="5" class="form-control"
                                              placeholder="Hakerek detallu kona-ba servisu, knaar, no tarefa ne'ebé Ita boot hala'o iha loron ne'e..."
                                              {{ !$workdayStatus['allowed'] && !(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin()) ? 'disabled' : '' }} required>{{ old('deskrisaun_atividade') }}</textarea>
                                    <small class="text-muted" style="font-size: 0.72rem;">Kampu obrigatóriu: esplika atividade ho klaru.</small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold">
                                        <i class="bi bi-graph-up-arrow text-success me-1"></i>Rezultadu ka Progresu Atividade *
                                    </label>
                                    <textarea name="rezultadu_progresu" rows="4" class="form-control"
                                              placeholder="Rezultadu ne'ebé atinji (Output), dokumentu ne'ebé finaliza, progresu tarefa (%), ka impaktu husi servisu ne'e..."
                                              {{ !$workdayStatus['allowed'] && !(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin()) ? 'disabled' : '' }} required>{{ old('rezultadu_progresu') }}</textarea>
                                    <small class="text-muted" style="font-size: 0.72rem;">Rezultadu konkluzaun ka progresu servisu.</small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold">
                                        <i class="bi bi-chat-left-dots text-info me-1"></i>Observasaun / Nota Adisionál <span class="text-muted fw-normal">(Opcional)</span>
                                    </label>
                                    <textarea name="observasaun" rows="2" class="form-control"
                                              placeholder="Nota ruma, dezafiu/difikuldade ne'ebé hasoru, ka rekizitu suporta ba servisu aban..."
                                              {{ !$workdayStatus['allowed'] && !(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin()) ? 'disabled' : '' }}>{{ old('observasaun') }}</textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold">
                                        <i class="bi bi-paperclip text-secondary me-1"></i>Anexo / Evidénsia Servisu <span class="text-muted fw-normal">(Opcional)</span>
                                    </label>
                                    <input type="file" name="anexo" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xlsx"
                                           {{ !$workdayStatus['allowed'] && !(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin()) ? 'disabled' : '' }}>
                                    <small class="text-muted" style="font-size: 0.72rem;">Formatu aseitadu: PDF, Foto (JPG/PNG), Word (DOCX), Excel (XLSX). Máksimu 10MB.</small>
                                </div>
                            </div>

                            <!-- Submission buttons -->
                            <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                                <a href="{{ route('relatorio_atividade.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left me-1"></i>Kansela
                                </a>

                                @if(!$workdayStatus['allowed'] && !(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin()))
                                    <button type="button" class="btn btn-secondary" disabled>
                                        <i class="bi bi-lock-fill me-1"></i>Formuláriu Taka (DISABLE)
                                    </button>
                                @else
                                    <button type="submit" class="btn btn-primary px-4 shadow-sm">
                                        <i class="bi bi-send-fill me-1"></i>Submete Relatóriu
                                    </button>
                                @endif
                            </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar Info Column -->
        <div class="col-12 col-lg-4">
            <!-- Superior Hierárquico Card -->
            <div class="card border-0 shadow-sm rounded-3 bg-white mb-3">
                <div class="card-header bg-primary bg-opacity-10 py-3 border-0">
                    <h6 class="fw-bold mb-0 text-primary">
                        <i class="bi bi-diagram-3-fill me-2"></i>Hierarkia Aprovasaun
                    </h6>
                </div>
                <div class="card-body p-3">
                    <p class="small text-muted mb-3">
                        Tuir regra instituisionál MI, relatóriu ne'e sei identifika no haruka automaticamente ba superior tuir estrutura orgánika:
                    </p>

                    @if($resolvedSuperior)
                        <div class="p-3 rounded-3 border border-primary bg-light mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <div class="badge bg-primary me-2">Superior</div>
                                <span class="fw-bold text-dark">{{ $resolvedSuperior['superior_kargo'] }}</span>
                            </div>
                            <div class="small text-dark fw-semibold">
                                <i class="bi bi-person-check-fill text-success me-1"></i>{{ $resolvedSuperior['superior_naran'] }}
                            </div>
                            <small class="text-muted d-block mt-1" style="font-size: 0.72rem;">
                                Identifikadu automaticamente tuir tabela Estrutura Orgánika.
                            </small>
                        </div>
                    @else
                        <div class="p-3 rounded-3 bg-light text-muted small text-center">
                            Seidauk bele identifika superior.
                        </div>
                    @endif

                    <div class="small">
                        <span class="fw-bold text-dark d-block mb-1">Regra Fluxu Aprovasaun:</span>
                        <ul class="ps-3 mb-0 text-muted" style="font-size: 0.78rem;">
                            <li><strong>Funsionáriu (Staff):</strong> Aprova husi Chefe Seksaun.</li>
                            <li><strong>Iha okos Departamentu:</strong> Aprova husi Chefe Departamentu.</li>
                            <li><strong>Iha okos Diresaun Nasionál:</strong> Aprova husi Diretor Nasionál.</li>
                            <li><strong>Iha okos Diresaun Jerál:</strong> Aprova husi Diretor Jerál.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Workflow Status Card -->
            <div class="card border-0 shadow-sm rounded-3 bg-white mb-3">
                <div class="card-header bg-light py-3 border-bottom">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-info-circle text-info me-2"></i>Status Relatóriu
                    </h6>
                </div>
                <div class="card-body p-3">
                    <div class="d-flex align-items-center mb-2">
                        <span class="badge bg-secondary bg-opacity-25 text-dark border me-2">Pendente</span>
                        <small class="text-muted">Submete ona, hein avaliasaun superior.</small>
                    </div>
                    <div class="d-flex align-items-center mb-2">
                        <span class="badge bg-success bg-opacity-25 text-success border border-success me-2">Aprova</span>
                        <small class="text-muted">Aprovadu husi superior jerárkiku.</small>
                    </div>
                    <div class="d-flex align-items-center mb-2">
                        <span class="badge bg-warning bg-opacity-25 text-dark border border-warning me-2">Revisão</span>
                        <small class="text-muted">Presiza koreksaun no submete fali.</small>
                    </div>
                    <div class="d-flex align-items-center">
                        <span class="badge bg-danger bg-opacity-25 text-danger border border-danger me-2">Rejeita</span>
                        <small class="text-muted">Rejeitadu ho komentáriu/razaun.</small>
                    </div>
                </div>
            </div>

            <!-- Regra Feriadu & Loron Servisu -->
            <div class="card border-0 shadow-sm rounded-3 bg-white">
                <div class="card-header bg-light py-3 border-bottom">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-calendar-check text-success me-2"></i>Regra Loron Servisu
                    </h6>
                </div>
                <div class="card-body p-3 small text-muted">
                    <p class="mb-2">
                        <i class="bi bi-check2-circle text-success me-1"></i><strong>Segunda to'o Sexta:</strong> Loron servisu ativu bele prenxe relatóriu.
                    </p>
                    <p class="mb-2">
                        <i class="bi bi-x-circle text-danger me-1"></i><strong>Sábadu & Domingu:</strong> Taka automaticamente (DISABLE).
                    </p>
                    <p class="mb-0">
                        <i class="bi bi-shield-x text-warning me-1"></i><strong>Feriadu Públiku:</strong> Taka automaticamente tuir tabela feriadu ofisiál.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
