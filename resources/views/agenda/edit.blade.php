@extends('layouts.app')

@section('title', 'Edita Agenda Ministru: ' . $agenda->agenda_number)

@section('content')
<div class="container-fluid py-3">

    <!-- Header Breadcrumbs -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="{{ route('agenda.dashboard') }}">Agenda Ministru</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('agenda.show', $agenda->id) }}">{{ $agenda->agenda_number }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edita</li>
                </ol>
            </nav>
            <h3 class="fw-bold text-dark mb-0 font-monospace">
                <i class="bi bi-pencil-square text-primary me-2"></i>Edita Agenda: {{ $agenda->agenda_number }}
            </h3>
        </div>
        <div>
            <a href="{{ route('agenda.show', $agenda->id) }}" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i> Fila ba Detallu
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

    <form action="{{ route('agenda.update', $agenda->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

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
                               id="title" name="title" value="{{ old('title', $agenda->title) }}" required>
                    </div>

                    <!-- Kategoria & Prioridade -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="category_id" class="form-label fw-bold text-dark small">Kategoria Atividade <span class="text-danger">*</span></label>
                            <select name="category_id" id="category_id" class="form-select" required>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id', $agenda->category_id) == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="priority" class="form-label fw-bold text-dark small">Nivel Prioridade <span class="text-danger">*</span></label>
                            <select name="priority" id="priority" class="form-select" required>
                                <option value="normal" {{ old('priority', $agenda->priority) == 'normal' ? 'selected' : '' }}>Normal</option>
                                <option value="alta" {{ old('priority', $agenda->priority) == 'alta' ? 'selected' : '' }}>Alta</option>
                                <option value="urgente" {{ old('priority', $agenda->priority) == 'urgente' ? 'selected' : '' }}>Urgente</option>
                            </select>
                        </div>
                    </div>

                    <!-- Data, Oras Hahu & Oras Remata -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="activity_date" class="form-label fw-bold text-dark small">Data Atividade <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="activity_date" name="activity_date" 
                                   value="{{ old('activity_date', $agenda->activity_date->format('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label for="start_time" class="form-label fw-bold text-dark small">Oras Hahú <span class="text-danger">*</span></label>
                            <input type="time" class="form-control" id="start_time" name="start_time" 
                                   value="{{ old('start_time', substr($agenda->start_time, 0, 5)) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label for="end_time" class="form-label fw-bold text-dark small">Oras Remata (Prevista)</label>
                            <input type="time" class="form-control" id="end_time" name="end_time" 
                                   value="{{ old('end_time', $agenda->end_time ? substr($agenda->end_time, 0, 5) : '') }}">
                        </div>
                    </div>

                    <!-- Fatin / Lokalizasaun & Maps -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-7">
                            <label for="location" class="form-label fw-bold text-dark small">Fatin ka Lokalizasaun <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="location" name="location" 
                                   value="{{ old('location', $agenda->location) }}" required>
                        </div>
                        <div class="col-md-5">
                            <label for="location_maps_url" class="form-label fw-bold text-dark small">Google Maps Link</label>
                            <input type="url" class="form-control" id="location_maps_url" name="location_maps_url" 
                                   value="{{ old('location_maps_url', $agenda->location_maps_url) }}">
                        </div>
                    </div>

                    <!-- Objetivu Atividade -->
                    <div class="mb-3">
                        <label for="objective" class="form-label fw-bold text-dark small">Objetivu Atividade</label>
                        <textarea class="form-control" id="objective" name="objective" rows="2">{{ old('objective', $agenda->objective) }}</textarea>
                    </div>

                    <!-- Deskrisaun Kompletu -->
                    <div class="mb-3">
                        <label for="description" class="form-label fw-bold text-dark small">Deskrisaun / Konteúdu Atividade</label>
                        <textarea class="form-control" id="description" name="description" rows="4">{{ old('description', $agenda->description) }}</textarea>
                    </div>
                </div>

                <!-- Partisipasaun & Entidade Card -->
                <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
                    <h5 class="fw-bold text-dark border-bottom pb-3 mb-4">
                        <i class="bi bi-people-fill text-warning me-2"></i>Entidade & Partisipante sira
                    </h5>

                    <div class="mb-3">
                        <label for="entities_involved" class="form-label fw-bold text-dark small">Entidade ka Instituisaun ne'ebé Envolve</label>
                        <input type="text" class="form-control" id="entities_involved" name="entities_involved" 
                               value="{{ old('entities_involved', $agenda->entities_involved) }}">
                    </div>

                    <div class="mb-3">
                        <label for="participants" class="form-label fw-bold text-dark small">Partisipante Sira</label>
                        <textarea class="form-control" id="participants" name="participants" rows="2">{{ old('participants', $agenda->participants) }}</textarea>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="responsible_person" class="form-label fw-bold text-dark small">Responsável Atividade</label>
                            <input type="text" class="form-control" id="responsible_person" name="responsible_person" 
                                   value="{{ old('responsible_person', $agenda->responsible_person) }}">
                        </div>
                        <div class="col-md-6">
                            <label for="departamento_id" class="form-label fw-bold text-dark small">Departamentu Responsável</label>
                            <select name="departamento_id" id="departamento_id" class="form-select">
                                <option value="">-- Hili Departamentu --</option>
                                @foreach($departamentos as $dep)
                                    <option value="{{ $dep->id }}" {{ old('departamento_id', $agenda->departamento_id) == $dep->id ? 'selected' : '' }}>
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
                        <label for="status" class="form-label fw-bold text-dark small">Status Atividade <span class="text-danger">*</span></label>
                        <select name="status" id="status" class="form-select" required>
                            <option value="published" {{ old('status', $agenda->status) == 'published' ? 'selected' : '' }}>Publika (Published)</option>
                            <option value="confirmed" {{ old('status', $agenda->status) == 'confirmed' ? 'selected' : '' }}>Konfirmadu (Confirmed)</option>
                            <option value="rescheduled" {{ old('status', $agenda->status) == 'rescheduled' ? 'selected' : '' }}>Mudansa Oráriu (Rescheduled)</option>
                            <option value="postponed" {{ old('status', $agenda->status) == 'postponed' ? 'selected' : '' }}>Adia (Postponed)</option>
                            <option value="cancelled" {{ old('status', $agenda->status) == 'cancelled' ? 'selected' : '' }}>Kanseladu (Cancelled)</option>
                            <option value="completed" {{ old('status', $agenda->status) == 'completed' ? 'selected' : '' }}>Remata Ona (Completed)</option>
                            <option value="draft" {{ old('status', $agenda->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                        </select>
                    </div>

                    <!-- Konfidensialidade -->
                    <div class="mb-3">
                        <label for="confidentiality" class="form-label fw-bold text-dark small">Nivel Konfidensialidade <span class="text-danger">*</span></label>
                        <select name="confidentiality" id="confidentiality" class="form-select" required>
                            <option value="internal_mi" {{ old('confidentiality', $agenda->confidentiality) == 'internal_mi' ? 'selected' : '' }}>Internu MI (Estrutura Hotu)</option>
                            <option value="public" {{ old('confidentiality', $agenda->confidentiality) == 'public' ? 'selected' : '' }}>Públiku</option>
                            <option value="confidential_cabinet" {{ old('confidentiality', $agenda->confidentiality) == 'confidential_cabinet' ? 'selected' : '' }}>Konfidensiál Gabinete</option>
                        </select>
                    </div>

                    <!-- Status Notes -->
                    <div class="mb-2">
                        <label for="status_notes" class="form-label fw-bold text-dark small">Nota Status / Razaun Mudansa</label>
                        <textarea name="status_notes" id="status_notes" class="form-control" rows="2">{{ old('status_notes', $agenda->status_notes) }}</textarea>
                    </div>
                </div>

                <!-- Anexu Dokumentu Card -->
                <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
                    <h5 class="fw-bold text-dark border-bottom pb-3 mb-3">
                        <i class="bi bi-paperclip text-warning me-2"></i>Aumenta Dokumentu Foun
                    </h5>

                    <div class="mb-3">
                        <label for="attachments" class="form-label fw-bold text-dark small">Upload Ficheiro</label>
                        <input type="file" name="attachments[]" id="attachments" class="form-control" multiple accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                    </div>

                    @if($agenda->attachments->count() > 0)
                        <h6 class="fw-bold text-dark small mt-3 mb-2">Ficheiro ne'ebé eziste ona:</h6>
                        <ul class="list-group list-group-flush small">
                            @foreach($agenda->attachments as $att)
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-1">
                                    <span class="text-truncate" style="max-width: 220px;">{{ $att->file_name }}</span>
                                    <a href="{{ route('agenda.download_attachment', $att->id) }}" class="btn btn-sm btn-outline-primary py-0 px-2">
                                        <i class="bi bi-download"></i>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <!-- Submit Button -->
                <div class="card border-0 shadow-sm rounded-4 bg-white p-4">
                    <button type="submit" class="btn btn-primary btn-lg fw-bold rounded-pill w-100 shadow-sm">
                        <i class="bi bi-save-fill me-2"></i> Atualiza Agenda
                    </button>
                    <a href="{{ route('agenda.show', $agenda->id) }}" class="btn btn-link text-muted w-100 text-center mt-2 small text-decoration-none">
                        Kansela
                    </a>
                </div>
            </div>
        </div>
    </form>

</div>
@endsection
