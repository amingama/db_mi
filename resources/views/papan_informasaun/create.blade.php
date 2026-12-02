@extends('layouts.app')

@section('page_title', 'Publika Informasaun Foun')

@section('content')
<div class="container-fluid px-0">
    <!-- Header -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">
                <i class="bi bi-pencil-square text-primary me-2"></i>PUBLIKA INFORMASAUN FOUN
            </h4>
            <p class="text-muted small mb-0">
                Formuláriu ofisiál atu hatama anúnsiu, avizu, komunikadu ka atividade foun iha Papan Informasaun Digital.
            </p>
        </div>
        <a href="{{ route('papan_informasaun.index') }}" class="btn btn-outline-secondary btn-sm shadow-sm">
            <i class="bi bi-arrow-left me-1"></i> Kansela & Fila
        </a>
    </div>

    @if(isset($errors) && $errors->any())
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
            <h6 class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i>Favor korrije erru sira tuirmai:</h6>
            <ul class="mb-0 small ps-3">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('papan_informasaun.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row g-4">
            <!-- Left Column: Main Form Fields -->
            <div class="col-12 col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
                    <h5 class="fw-bold text-dark border-bottom pb-2 mb-3">1. Informasaun Prinsipál</h5>

                    <!-- Títulu -->
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Títulu Informasaun <span class="text-danger">*</span></label>
                        <input type="text" name="titulo" value="{{ old('titulo') }}" class="form-control" placeholder="Ez: Avizu Reuniaun Jerál Funsionáriu Ministério do Interior" required>
                    </div>

                    <!-- Resumu / Excerpt -->
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Resumu badak (Opsionál - atu hatudu iha kartaun anúnsiu)</label>
                        <textarea name="resumo" class="form-control" rows="2" placeholder="Hakerek resumu badak ida kona-ba anúnsiu ne'e...">{{ old('resumo') }}</textarea>
                    </div>

                    <!-- Konteúdu Kompletu -->
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Konteúdu Kompletu Anúnsiu <span class="text-danger">*</span></label>
                        <textarea name="konteudu" class="form-control" rows="10" placeholder="Hakerek detalle kompletu husi anúnsiu, data, fatin, pontu importante, etc..." required>{{ old('konteudu') }}</textarea>
                    </div>

                    <!-- Fotografia ka Banner -->
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Fotografia / Banner Anúnsiu (Opsionál - JPG, PNG, WEBP máx 6MB)</label>
                        <input type="file" name="featured_image" class="form-control" accept="image/*">
                        <small class="text-muted" style="font-size: 0.75rem;">Imajen sei mosu iha leten kartaun informasaun nian.</small>
                    </div>

                    <!-- Arkivu Aneksu -->
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Anexa Dokumentu ka Arkivu (PDF, Word, Excel, PPT, ZIP máx 25MB kada arkivu)</label>
                        <input type="file" name="attachments[]" class="form-control" multiple accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png,.zip">
                        <small class="text-muted" style="font-size: 0.75rem;">Ita-boot bele hili arkivu liu ida (multi-select).</small>
                    </div>
                </div>
            </div>

            <!-- Right Column: Settings, Category, Importance & Dates -->
            <div class="col-12 col-lg-4">
                
                <!-- Status & Action Buttons Card -->
                <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">2. Publikasaun</h6>

                    <!-- Status Selection -->
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Status Publikasaun <span class="text-danger">*</span></label>
                        <select name="status" class="form-select" required>
                            <option value="Publika" {{ old('status', 'Publika') === 'Publika' ? 'selected' : '' }}>Publika Agora (Ativu)</option>
                            <option value="Rascunhu" {{ old('status') === 'Rascunhu' ? 'selected' : '' }}>Rai Rascunhu (Draft)</option>
                        </select>
                    </div>

                    <!-- Fixado no topo -->
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="is_pinned" value="1" id="chkPinned" {{ old('is_pinned') ? 'checked' : '' }}>
                        <label class="form-check-label small fw-semibold" for="chkPinned">
                            <i class="bi bi-pin-angle-fill text-warning me-1"></i> Fixa iha leten liu (Pinned)
                        </label>
                    </div>

                    <div class="d-grid gap-2 pt-2">
                        <button type="submit" class="btn btn-success fw-bold shadow-sm py-2">
                            <i class="bi bi-send-fill me-1"></i> Publika Informasaun
                        </button>
                        <a href="{{ route('papan_informasaun.index') }}" class="btn btn-light border py-2">
                            Kansela
                        </a>
                    </div>
                </div>

                <!-- Category & Importance Card -->
                <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">3. Kategoria & Nivel</h6>

                    <!-- Kategoria -->
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Kategoria Informasaun <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select" required>
                            <option value="">-- Hili Kategoria --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Nivel Importánsia -->
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Nivel Importánsia <span class="text-danger">*</span></label>
                        <div class="d-flex flex-column gap-2">
                            <div class="form-check p-2 border rounded">
                                <input class="form-check-input ms-1" type="radio" name="importance_level" id="impNormal" value="NORMAL" {{ old('importance_level', 'NORMAL') === 'NORMAL' ? 'checked' : '' }}>
                                <label class="form-check-label ms-2 small fw-semibold text-primary" for="impNormal">
                                    <i class="bi bi-info-circle-fill me-1"></i> NORMAL (Informasaun Jerál)
                                </label>
                            </div>
                            <div class="form-check p-2 border rounded">
                                <input class="form-check-input ms-1" type="radio" name="importance_level" id="impImportante" value="IMPORTANTE" {{ old('importance_level') === 'IMPORTANTE' ? 'checked' : '' }}>
                                <label class="form-check-label ms-2 small fw-semibold text-dark" for="impImportante">
                                    <i class="bi bi-exclamation-triangle-fill text-warning me-1"></i> IMPORTANTE (Presiza Atensaun)
                                </label>
                            </div>
                            <div class="form-check p-2 border rounded">
                                <input class="form-check-input ms-1" type="radio" name="importance_level" id="impUrgente" value="URJENTE" {{ old('importance_level') === 'URJENTE' ? 'checked' : '' }}>
                                <label class="form-check-label ms-2 small fw-semibold text-danger" for="impUrgente">
                                    <i class="bi bi-exclamation-octagon-fill text-danger me-1"></i> URJENTE (Atensaun Lalais)
                                </label>
                            </div>
                            <div class="form-check p-2 border rounded bg-danger bg-opacity-10 border-danger">
                                <input class="form-check-input ms-1" type="radio" name="importance_level" id="impKritiku" value="KRÍTIKU" {{ old('importance_level') === 'KRÍTIKU' ? 'checked' : '' }}>
                                <label class="form-check-label ms-2 small fw-bold text-danger" for="impKritiku">
                                    <i class="bi bi-radioactive me-1"></i> KRÍTIKU (Asaun Imediata)
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Validity Dates & Author Card -->
                <div class="card border-0 shadow-sm rounded-4 bg-white p-4">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">4. Data & Validade</h6>

                    <!-- Data Publikasaun -->
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Data Publikasaun</label>
                        <input type="date" name="data_publikasaun" value="{{ old('data_publikasaun', now('Asia/Dili')->toDateString()) }}" class="form-control">
                    </div>

                    <!-- Data Hahú Validade -->
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Data Hahú Validade (Opsionál)</label>
                        <input type="date" name="data_hahu_validade" value="{{ old('data_hahu_validade') }}" class="form-control">
                    </div>

                    <!-- Data Remata Validade -->
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Data Remata Validade (Opsionál)</label>
                        <input type="date" name="data_remata_validade" value="{{ old('data_remata_validade') }}" class="form-control">
                        <small class="text-muted" style="font-size: 0.72rem;">Bainhira data ne'e liu, informasaun sei tama ba arkivu automatikamente.</small>
                    </div>

                    <hr>

                    <!-- Naran Autor -->
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Naran Ema ne'ebé Publika</label>
                        <input type="text" name="autor_naran" value="{{ old('autor_naran', auth()->user()->name) }}" class="form-control" required>
                    </div>

                    <!-- Departamentu -->
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Departamentu / Diresaun</label>
                        <input type="text" name="departamentu" value="{{ old('departamentu', $defaultDept) }}" class="form-control" list="deptOptionsList" placeholder="Ez: Diresaun Nasionál Rekursus Umanus">
                        <datalist id="deptOptionsList">
                            @foreach($departmentsList as $d)
                                <option value="{{ $d }}">
                            @endforeach
                        </datalist>
                    </div>

                    <!-- Pozisaun -->
                    <div class="mb-2">
                        <label class="form-label fw-bold small">Pozisaun / Kargu</label>
                        <input type="text" name="pozisaun" value="{{ old('pozisaun', $defaultCargo) }}" class="form-control" placeholder="Ez: Diretor Nasionál, Xefe Departamentu...">
                    </div>
                </div>

            </div>
        </div>
    </form>
</div>
@endsection
