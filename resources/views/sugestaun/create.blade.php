@extends('layouts.app')

@section('title', 'Haruka Sugestaun ka Krítika Anónimu')

@section('content')
<div class="container-fluid py-3">

    <!-- Header Breadcrumb & Info -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="{{ route('sugestaun.dashboard') }}">Sugestões e Crítica</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Formuláriu Foun</li>
                </ol>
            </nav>
            <h3 class="fw-bold text-dark mb-0">
                <i class="bi bi-pencil-square text-warning me-2"></i>Haruka Sugestaun / Krítika
            </h3>
        </div>
        <div>
            <a href="{{ route('sugestaun.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i> Fila ba Painél
            </a>
        </div>
    </div>

    <!-- Strict Anonymity Banner -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 text-white position-relative overflow-hidden" 
         style="background: linear-gradient(135deg, #072542 0%, #0b3c68 100%);">
        <div class="card-body p-4">
            <div class="d-flex align-items-start gap-3">
                <div class="p-3 bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 54px; height: 54px;">
                    <i class="bi bi-incognito fs-3"></i>
                </div>
                <div>
                    <h5 class="fw-bold text-white mb-1">Proteksaun Anonimatu 100% Garantidu</h5>
                    <p class="text-white-50 small mb-2">
                        Ita-boot nia identidade (naran, ID funsionáriu, email, kontaktu, kargu, unidade orgánika no foto) 
                        <strong>labele no sei nunka mosu</strong> ba destinatáriu ka lideransa sira. 
                        Destinatáriu sei haree de'it autor nu'udar <code>ANÓNIMU</code>.
                    </p>
                    <div class="d-flex align-items-center gap-2 small text-warning fw-semibold">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <span>Avizu Importante: Favór keta tau naran, assinatura, ka númeru telefone iha laran testu mensajen ka file anexu atu mantein anonimatu.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
            <h6 class="fw-bold mb-1"><i class="bi bi-exclamation-octagon-fill me-2"></i>Favór korrije erru sira tuir mai:</h6>
            <ul class="mb-0 small ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Main Submission Form -->
    <form action="{{ route('sugestaun.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row g-4">
            <!-- Left Column: Content Form -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
                    <h5 class="fw-bold text-dark border-bottom pb-3 mb-4">
                        <i class="bi bi-card-text text-primary me-2"></i>Konteúdu Mensajen
                    </h5>

                    <!-- Título -->
                    <div class="mb-4">
                        <label for="title" class="form-label fw-bold text-dark">
                            Títulu Sugestaun / Krítika <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control form-control-lg @error('title') is-invalid @enderror" 
                               id="title" name="title" value="{{ old('title') }}" 
                               placeholder="Ezemplu: Proposta hadi'a sistema arquivamentu no atendimentu públiku" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Kategoria -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark d-block">
                            Kategoria <span class="text-danger">*</span>
                        </label>
                        <div class="row g-2">
                            @foreach($categories as $cat)
                                <div class="col-md-6 col-xl-4">
                                    <input type="radio" class="btn-check" name="category_id" id="cat_{{ $cat->id }}" 
                                           value="{{ $cat->id }}" {{ (old('category_id') == $cat->id || $loop->first && !old('category_id')) ? 'checked' : '' }} required>
                                    <label class="btn btn-outline-light text-dark border w-100 text-start p-2 d-flex align-items-center gap-2 rounded-3 h-100" 
                                           for="cat_{{ $cat->id }}" style="transition: all 0.2s;">
                                        <i class="bi {{ $cat->icon ?: 'bi-chat-left-text' }} text-primary fs-5"></i>
                                        <div>
                                            <div class="fw-semibold small">{{ $cat->name }}</div>
                                        </div>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        @error('category_id')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Deskrisaun / Mensajen -->
                    <div class="mb-4">
                        <label for="description" class="form-label fw-bold text-dark">
                            Deskrisaun / Konteúdu Mensajen <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="6" 
                                  placeholder="Esplika ho klaru situasaun, problema, preokupasaun ka krítika konstrutiva ne'ebé ita-boot hakarak hato'o..." required>{{ old('description') }}</textarea>
                        <div class="form-text small">Mínimu letra 15. Favór esplika ho loloos no konstrutivu.</div>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Proposta ba Solusaun -->
                    <div class="mb-4">
                        <label for="solution_proposal" class="form-label fw-bold text-dark">
                            Proposta ba Solusaun <span class="text-muted fw-normal">(Opsionál)</span>
                        </label>
                        <textarea class="form-control @error('solution_proposal') is-invalid @enderror" 
                                  id="solution_proposal" name="solution_proposal" rows="4" 
                                  placeholder="Ita-boot iha ideia ka proposta di'ak oinsá atu resolve problema ne'e? Hakerek iha ne'e...">{{ old('solution_proposal') }}</textarea>
                        <div class="form-text small">Proposta solusaun sei ajuda tebes lideransa sira foti desizaun di'ak.</div>
                    </div>

                    <!-- Anexu Dokumentu -->
                    <div class="mb-3">
                        <label for="attachments" class="form-label fw-bold text-dark">
                            Anexu Dokumentu / Evidénsia <span class="text-muted fw-normal">(Opsionál)</span>
                        </label>
                        <input class="form-control @error('attachments.*') is-invalid @enderror" 
                               type="file" id="attachments" name="attachments[]" multiple accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                        <div class="form-text small">Formatu aseita: PDF, DOC, DOCX, JPG, PNG (Máximu 10MB kada ficheiro). Rai iha Private Storage.</div>
                        @error('attachments.*')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Right Column: Recipient Hierarchy & Priority & Confirmation -->
            <div class="col-lg-4">
                <!-- Destinatáriu Card -->
                <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
                    <h5 class="fw-bold text-dark border-bottom pb-3 mb-3">
                        <i class="bi bi-diagram-3-fill text-warning me-2"></i>Destinatáriu tuir Hierarkia
                    </h5>

                    <!-- Nivel Destinatáriu -->
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark small text-uppercase">Hili Nivel Hierárkiku <span class="text-danger">*</span></label>
                        <select class="form-select @error('recipient_level') is-invalid @enderror" id="recipient_level" name="recipient_level" required onchange="handleRecipientLevelChange()">
                            <option value="">-- Hili Nivel --</option>
                            <option value="diretor_geral" {{ old('recipient_level') == 'diretor_geral' ? 'selected' : '' }}>Diretor Jerál / Gabinete</option>
                            <option value="diretor_nacional" {{ old('recipient_level') == 'diretor_nacional' ? 'selected' : '' }}>Diretor Nasionál</option>
                            <option value="chefe_departamento" {{ old('recipient_level') == 'chefe_departamento' ? 'selected' : '' }}>Chefe Departamentu</option>
                            <option value="chefe_seccao" {{ old('recipient_level') == 'chefe_seccao' ? 'selected' : '' }}>Chefe Seksaun</option>
                            <option value="superior" {{ old('recipient_level') == 'superior' ? 'selected' : '' }}>Lideransa / Autoridade Específica</option>
                        </select>
                        @error('recipient_level')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Cascading Dropdowns -->
                    <!-- 1. Diresaun Jerál -->
                    <div class="mb-3" id="group_dg" style="display: none;">
                        <label for="diresaun_geral_id" class="form-label fw-bold text-dark small">Diresaun Jerál / Gabinete</label>
                        <select class="form-select" id="diresaun_geral_id" name="diresaun_geral_id">
                            <option value="">-- Hili Diresaun Jerál --</option>
                            @foreach($diresaunGerals as $dg)
                                <option value="{{ $dg->id }}" {{ old('diresaun_geral_id') == $dg->id ? 'selected' : '' }}>{{ $dg->naran }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- 2. Diresaun Nasionál -->
                    <div class="mb-3" id="group_dn" style="display: none;">
                        <label for="diresaun_nacional_id" class="form-label fw-bold text-dark small">Diresaun Nasionál</label>
                        <select class="form-select" id="diresaun_nacional_id" name="diresaun_nacional_id">
                            <option value="">-- Hili Diresaun Nasionál --</option>
                            @foreach($diresaunNacionals as $dn)
                                <option value="{{ $dn->id }}" {{ old('diresaun_nacional_id') == $dn->id ? 'selected' : '' }}>{{ $dn->naran }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- 3. Departamentu -->
                    <div class="mb-3" id="group_dep" style="display: none;">
                        <label for="departamento_id" class="form-label fw-bold text-dark small">Departamentu</label>
                        <select class="form-select" id="departamento_id" name="departamento_id">
                            <option value="">-- Hili Departamentu --</option>
                            @foreach($departamentos as $dep)
                                <option value="{{ $dep->id }}" {{ old('departamento_id') == $dep->id ? 'selected' : '' }}>{{ $dep->naran }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- 4. Seksaun -->
                    <div class="mb-3" id="group_sec" style="display: none;">
                        <label for="seccao_id" class="form-label fw-bold text-dark small">Seksaun</label>
                        <select class="form-select" id="seccao_id" name="seccao_id">
                            <option value="">-- Hili Seksaun --</option>
                            @foreach($seccaos as $sec)
                                <option value="{{ $sec->id }}" {{ old('seccao_id') == $sec->id ? 'selected' : '' }}>{{ $sec->naran }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- 5. Superior Direto / Utilizador Específico -->
                    <div class="mb-3" id="group_user" style="display: none;">
                        <label for="recipient_user_id" class="form-label fw-bold text-dark small">Lideransa Responsável</label>
                        <select class="form-select" id="recipient_user_id" name="recipient_user_id">
                            <option value="">-- Hili Lideransa --</option>
                            @foreach($superiors as $sup)
                                <option value="{{ $sup->id }}" {{ old('recipient_user_id') == $sup->id ? 'selected' : '' }}>
                                    {{ $sup->name }} ({{ strtoupper($sup->role) }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Prioridade Card -->
                <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
                    <h5 class="fw-bold text-dark border-bottom pb-3 mb-3">
                        <i class="bi bi-flag-fill text-danger me-2"></i>Nivel Prioridade
                    </h5>
                    <div class="d-flex flex-column gap-2">
                        <div class="form-check p-3 border rounded-3 d-flex align-items-center">
                            <input class="form-check-input me-3" type="radio" name="priority" id="pri_normal" value="normal" {{ old('priority', 'normal') == 'normal' ? 'checked' : '' }}>
                            <label class="form-check-label w-100" for="pri_normal">
                                <span class="badge bg-info text-dark rounded-pill me-1">Normal</span>
                                <div class="small text-muted">Proposta ordinária, la presiza tratamentu urjente.</div>
                            </label>
                        </div>
                        <div class="form-check p-3 border rounded-3 d-flex align-items-center">
                            <input class="form-check-input me-3" type="radio" name="priority" id="pri_importante" value="importante" {{ old('priority') == 'importante' ? 'checked' : '' }}>
                            <label class="form-check-label w-100" for="pri_importante">
                                <span class="badge bg-warning text-dark rounded-pill me-1">Importante</span>
                                <div class="small text-muted">Impaktu médium iha servisu no jestaun.</div>
                            </label>
                        </div>
                        <div class="form-check p-3 border rounded-3 d-flex align-items-center">
                            <input class="form-check-input me-3" type="radio" name="priority" id="pri_urjente" value="urjente" {{ old('priority') == 'urjente' ? 'checked' : '' }}>
                            <label class="form-check-label w-100" for="pri_urjente">
                                <span class="badge bg-danger rounded-pill me-1">Urjente</span>
                                <div class="small text-muted">Presiza atensaun lalais husi lideransa.</div>
                            </label>
                        </div>
                    </div>
                    @error('priority')
                        <div class="text-danger small mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Konfirmasaun & Botão Submete -->
                <div class="card border-0 shadow-sm rounded-4 bg-white p-4">
                    <div class="form-check mb-3">
                        <input class="form-check-input @error('anonymity_confirm') is-invalid @enderror" type="checkbox" name="anonymity_confirm" id="anonymity_confirm" value="1" required {{ old('anonymity_confirm') ? 'checked' : '' }}>
                        <label class="form-check-label small text-muted" for="anonymity_confirm">
                            Ha'u komprende katak mensajen ne'e sei haruka ho <strong>100% ANÓNIMU</strong>, no ha'u konfirma katak ha'u la tau dadus pesoál iha laran atu mantein anonimatu.
                        </label>
                        @error('anonymity_confirm')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-warning btn-lg fw-bold text-dark rounded-pill w-100 shadow-sm">
                        <i class="bi bi-send-fill me-2"></i> Haruka Anónimu
                    </button>
                    <div class="text-center text-muted small mt-2">
                        <i class="bi bi-shield-check text-success"></i> Seguru & Kriptografadu
                    </div>
                </div>
            </div>
        </div>
    </form>

</div>

@push('scripts')
<script>
    function handleRecipientLevelChange() {
        const level = document.getElementById('recipient_level').value;
        const dg = document.getElementById('group_dg');
        const dn = document.getElementById('group_dn');
        const dep = document.getElementById('group_dep');
        const sec = document.getElementById('group_sec');
        const usr = document.getElementById('group_user');

        // Hide all initially
        dg.style.display = 'none';
        dn.style.display = 'none';
        dep.style.display = 'none';
        sec.style.display = 'none';
        usr.style.display = 'none';

        if (level === 'diretor_geral') {
            dg.style.display = 'block';
        } else if (level === 'diretor_nacional') {
            dg.style.display = 'block';
            dn.style.display = 'block';
        } else if (level === 'chefe_departamento') {
            dn.style.display = 'block';
            dep.style.display = 'block';
        } else if (level === 'chefe_seccao') {
            dep.style.display = 'block';
            sec.style.display = 'block';
        } else if (level === 'superior') {
            usr.style.display = 'block';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        handleRecipientLevelChange();
    });
</script>
@endpush
@endsection
