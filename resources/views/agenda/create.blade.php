@extends('layouts.app')

@section('title', 'Kria Agenda Foun Ministru')

@section('content')
<div class="container-fluid py-3">

    <!-- Header Breadcrumbs -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="{{ route('agenda.dashboard') }}">Agenda Ministru</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('agenda.index') }}">Lista</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Kria Foun</li>
                </ol>
            </nav>
            <h3 class="fw-bold text-dark mb-0">
                <i class="bi bi-calendar-plus text-primary me-2"></i>Kria Agenda Foun Ministru
            </h3>
            <p class="text-muted small mb-0">Rejista oráriu no atividade institusionál foun Ministru do Interior nian.</p>
        </div>
        <div>
            <a href="{{ route('agenda.index') }}" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i> Fila ba Lista
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4" role="alert">
            <h6 class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i>Favór korrije erru sira tuir mai:</h6>
            <ul class="mb-0 small ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('agenda.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row g-4">
            <!-- Left Column: Primary Details -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
                    <h5 class="fw-bold text-dark border-bottom pb-3 mb-4">
                        <i class="bi bi-info-circle text-primary me-2"></i>Informasaun Prinsipál Atividade
                    </h5>

                    <!-- Título -->
                    <div class="mb-3">
                        <label for="title" class="form-label fw-bold text-dark">
                            Títulu Atividade <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control form-control-lg @error('title') is-invalid @enderror" 
                               id="title" name="title" value="{{ old('title') }}" 
                               placeholder="Ezemplu: Reuniaun Koordenasaun ho Komandu Jerál PNTL" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Kategoria & Prioridade -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="category_id" class="form-label fw-bold text-dark small">Kategoria Atividade <span class="text-danger">*</span></label>
                            <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="">-- Hili Kategoria --</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="priority" class="form-label fw-bold text-dark small">Nivel Prioridade <span class="text-danger">*</span></label>
                            <select name="priority" id="priority" class="form-select @error('priority') is-invalid @enderror" required>
                                <option value="normal" {{ old('priority', 'normal') == 'normal' ? 'selected' : '' }}>Normal</option>
                                <option value="alta" {{ old('priority') == 'alta' ? 'selected' : '' }}>Alta</option>
                                <option value="urgente" {{ old('priority') == 'urgente' ? 'selected' : '' }}>Urgente</option>
                            </select>
                            @error('priority')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Data, Oras Hahu & Oras Remata -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="activity_date" class="form-label fw-bold text-dark small">Data Atividade <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('activity_date') is-invalid @enderror" 
                                   id="activity_date" name="activity_date" value="{{ old('activity_date', date('Y-m-d')) }}" required>
                            @error('activity_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="start_time" class="form-label fw-bold text-dark small">Oras Hahú <span class="text-danger">*</span></label>
                            <input type="time" class="form-control @error('start_time') is-invalid @enderror" 
                                   id="start_time" name="start_time" value="{{ old('start_time', '09:00') }}" required>
                            @error('start_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="end_time" class="form-label fw-bold text-dark small">Oras Remata (Prevista)</label>
                            <input type="time" class="form-control @error('end_time') is-invalid @enderror" 
                                   id="end_time" name="end_time" value="{{ old('end_time', '11:00') }}">
                            @error('end_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Fatin / Lokalizasaun & Maps -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-7">
                            <label for="location" class="form-label fw-bold text-dark small">Fatin ka Lokalizasaun <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('location') is-invalid @enderror" 
                                   id="location" name="location" value="{{ old('location') }}" 
                                   placeholder="Ezemplu: Sala Reuniaun Gabinete Ministru, Dili" required>
                            @error('location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-5">
                            <label for="location_maps_url" class="form-label fw-bold text-dark small">Google Maps Link (Opsionál)</label>
                            <input type="url" class="form-control @error('location_maps_url') is-invalid @enderror" 
                                   id="location_maps_url" name="location_maps_url" value="{{ old('location_maps_url') }}" 
                                   placeholder="https://maps.google.com/...">
                        </div>
                    </div>

                    <!-- Objetivu Atividade -->
                    <div class="mb-3">
                        <label for="objective" class="form-label fw-bold text-dark small">Objetivu Atividade</label>
                        <textarea class="form-control @error('objective') is-invalid @enderror" 
                                  id="objective" name="objective" rows="2" 
                                  placeholder="Esplika badak objetivu no rezultadu ne'ebé espera husi atividade ne'e...">{{ old('objective') }}</textarea>
                    </div>

                    <!-- Deskrisaun Kompletu -->
                    <div class="mb-3">
                        <label for="description" class="form-label fw-bold text-dark small">Deskrisaun / Konteúdu Atividade</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="4" 
                                  placeholder="Detalhe kona-ba pontu diskusaun, tópiku ka programa atividade nian...">{{ old('description') }}</textarea>
                    </div>
                </div>

                <!-- Partisipasaun & Entidade Card -->
                <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
                    <h5 class="fw-bold text-dark border-bottom pb-3 mb-4">
                        <i class="bi bi-people-fill text-warning me-2"></i>Entidade & Partisipante sira
                    </h5>

                    <!-- Entidade Envolve -->
                    <div class="mb-3">
                        <label for="entities_involved" class="form-label fw-bold text-dark small">Entidade ka Instituisaun ne'ebé Envolve</label>
                        <input type="text" class="form-control" id="entities_involved" name="entities_involved" 
                               value="{{ old('entities_involved') }}" placeholder="Ezemplu: PNTL, Bombeirus, Embaixada Xina, Gabinete PM">
                    </div>

                    <!-- Partisipante sira -->
                    <div class="mb-3">
                        <label for="participants" class="form-label fw-bold text-dark small">Partisipante Sira</label>
                        <textarea class="form-control" id="participants" name="participants" rows="2" 
                                  placeholder="Naran delegasaun, komisáriu, diretór sira, konvidadu...">{{ old('participants') }}</textarea>
                    </div>

                    <!-- Responsável & Departamentu -->
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="responsible_person" class="form-label fw-bold text-dark small">Responsável Atividade</label>
                            <input type="text" class="form-control" id="responsible_person" name="responsible_person" 
                                   value="{{ old('responsible_person') }}" placeholder="Ezemplu: Chefe Gabinete, Protocolo">
                        </div>
                        <div class="col-md-6">
                            <label for="departamento_id" class="form-label fw-bold text-dark small">Departamentu Responsável</label>
                            <select name="departamento_id" id="departamento_id" class="form-select">
                                <option value="">-- Hili Departamentu --</option>
                                @foreach($departamentos as $dep)
                                    <option value="{{ $dep->id }}" {{ old('departamento_id') == $dep->id ? 'selected' : '' }}>
                                        {{ $dep->naran }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Settings, Attachments, Status -->
            <div class="col-lg-4">
                <!-- Status & Privacy Card -->
                <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
                    <h5 class="fw-bold text-dark border-bottom pb-3 mb-3">
                        <i class="bi bi-shield-check text-primary me-2"></i>Status & Konfidensialidade
                    </h5>

                    <!-- Status -->
                    <div class="mb-3">
                        <label for="status" class="form-label fw-bold text-dark small">Status Inicial <span class="text-danger">*</span></label>
                        <select name="status" id="status" class="form-select" required>
                            <option value="published" {{ old('status', 'published') == 'published' ? 'selected' : '' }}>Publika Imediatamente</option>
                            <option value="confirmed" {{ old('status') == 'confirmed' ? 'selected' : '' }}>Konfirmadu</option>
                            <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft (Seidauk Publika)</option>
                        </select>
                        <div class="form-text small">Draft sei bele haree de'it husi Gabinete no Admin.</div>
                    </div>

                    <!-- Konfidensialidade -->
                    <div class="mb-3">
                        <label for="confidentiality" class="form-label fw-bold text-dark small">Nivel Konfidensialidade <span class="text-danger">*</span></label>
                        <select name="confidentiality" id="confidentiality" class="form-select" required>
                            <option value="internal_mi" {{ old('confidentiality', 'internal_mi') == 'internal_mi' ? 'selected' : '' }}>Internu MI (Estrutura Hotu)</option>
                            <option value="public" {{ old('confidentiality') == 'public' ? 'selected' : '' }}>Públiku</option>
                            <option value="confidential_cabinet" {{ old('confidentiality') == 'confidential_cabinet' ? 'selected' : '' }}>Konfidensiál Gabinete</option>
                        </select>
                    </div>

                    <!-- Status Notes -->
                    <div class="mb-2">
                        <label for="status_notes" class="form-label fw-bold text-dark small">Nota Status / Observasaun</label>
                        <textarea name="status_notes" id="status_notes" class="form-control" rows="2" placeholder="Nota adisionál kona-ba status ka despaxu...">{{ old('status_notes') }}</textarea>
                    </div>
                </div>

                <!-- Anexu Dokumentu Card -->
                <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
                    <h5 class="fw-bold text-dark border-bottom pb-3 mb-3">
                        <i class="bi bi-paperclip text-warning me-2"></i>Anexu Dokumentu
                    </h5>

                    <div class="mb-3">
                        <label for="attachments" class="form-label fw-bold text-dark small">Upload Ficheiro (PDF, Word, Imaxen)</label>
                        <input type="file" name="attachments[]" id="attachments" class="form-control" multiple accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                        <div class="form-text small">Formatu: PDF, DOC, DOCX, JPG, PNG (Máx 10MB kada ficheiro).</div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="card border-0 shadow-sm rounded-4 bg-white p-4">
                    <button type="submit" class="btn btn-warning btn-lg fw-bold text-dark rounded-pill w-100 shadow-sm">
                        <i class="bi bi-check-circle-fill me-2"></i> Rai & Publika Agenda
                    </button>
                    <a href="{{ route('agenda.index') }}" class="btn btn-link text-muted w-100 text-center mt-2 small text-decoration-none">
                        Kansela
                    </a>
                </div>
            </div>
        </div>
    </form>

</div>
@endsection
