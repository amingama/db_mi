@extends('layouts.app')

@section('page_title', 'Edita Informasaun')

@section('content')
<div class="container-fluid px-0">
    <!-- Header -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">
                <i class="bi bi-pencil-square text-primary me-2"></i>EDITA INFORMASAUN
            </h4>
            <p class="text-muted small mb-0">
                Altera dadus anúnsiu, kategoria, nivel importánsia ka arkivu aneksu.
            </p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('papan_informasaun.show', $notice->id) }}" class="btn btn-outline-secondary btn-sm shadow-sm">
                <i class="bi bi-eye me-1"></i> Haree Anúnsiu
            </a>
            <a href="{{ route('papan_informasaun.index') }}" class="btn btn-light btn-sm border shadow-sm">
                <i class="bi bi-arrow-left me-1"></i> Fila ba Lista
            </a>
        </div>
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

    <form action="{{ route('papan_informasaun.update', $notice->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-4">
            <!-- Left Column: Main Form Fields -->
            <div class="col-12 col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
                    <h5 class="fw-bold text-dark border-bottom pb-2 mb-3">1. Informasaun Prinsipál</h5>

                    <!-- Títulu -->
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Títulu Informasaun <span class="text-danger">*</span></label>
                        <input type="text" name="titulo" value="{{ old('titulo', $notice->titulo) }}" class="form-control" required>
                    </div>

                    <!-- Resumu / Excerpt -->
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Resumu badak</label>
                        <textarea name="resumo" class="form-control" rows="2">{{ old('resumo', $notice->resumo) }}</textarea>
                    </div>

                    <!-- Konteúdu Kompletu -->
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Konteúdu Kompletu Anúnsiu <span class="text-danger">*</span></label>
                        <textarea name="konteudu" class="form-control" rows="10" required>{{ old('konteudu', $notice->konteudu) }}</textarea>
                    </div>

                    <!-- Fotografia ka Banner -->
                    <div class="mb-4">
                        <label class="form-label fw-bold small">Fotografia / Banner Anúnsiu</label>
                        @if($notice->featured_image && file_exists(public_path($notice->featured_image)))
                            <div class="mb-2">
                                <img src="{{ asset($notice->featured_image) }}" alt="Banner atual" class="img-thumbnail rounded-3" style="max-height: 140px;">
                                <div class="text-muted small mt-1">Banner atual. Troka foun hodi hili arkivu iha kraik:</div>
                            </div>
                        @endif
                        <input type="file" name="featured_image" class="form-control" accept="image/*">
                    </div>

                    <!-- Arkivu Aneksu Ezistente -->
                    @if($notice->attachments->isNotEmpty())
                        <div class="mb-4 pt-3 border-top">
                            <label class="form-label fw-bold small">Arkivu Aneksu Ezistente</label>
                            <div class="list-group">
                                @foreach($notice->attachments as $att)
                                    <div class="list-group-item d-flex align-items-center justify-content-between p-2" id="att-row-{{ $att->id }}">
                                        <div class="d-flex align-items-center gap-2 overflow-hidden">
                                            <i class="{{ $att->icon_class }} fs-4"></i>
                                            <div class="overflow-hidden">
                                                <div class="fw-semibold small text-truncate">{{ $att->file_name }}</div>
                                                <div class="text-muted" style="font-size: 0.7rem;">{{ $att->human_file_size }}</div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center gap-1">
                                            <a href="{{ route('papan_informasaun.download', $att->id) }}" class="btn btn-sm btn-light border" title="Download">
                                                <i class="bi bi-download"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteAttachment({{ $att->id }})" title="Hamoos arkivu">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Aumenta Arkivu Aneksu Foun -->
                    <div class="mb-3 pt-2">
                        <label class="form-label fw-bold small">Aumenta Arkivu Aneksu Foun (PDF, Word, Excel, PPT, ZIP máx 25MB kada arkivu)</label>
                        <input type="file" name="attachments[]" class="form-control" multiple accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png,.zip">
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
                            <option value="Publika" {{ old('status', $notice->status) === 'Publika' ? 'selected' : '' }}>Publika Agora (Ativu)</option>
                            <option value="Rascunhu" {{ old('status', $notice->status) === 'Rascunhu' ? 'selected' : '' }}>Rai Rascunhu (Draft)</option>
                            <option value="Arkivadu" {{ old('status', $notice->status) === 'Arkivadu' ? 'selected' : '' }}>Arkivadu (Remata)</option>
                        </select>
                    </div>

                    <!-- Fixado no topo -->
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="is_pinned" value="1" id="chkPinned" {{ old('is_pinned', $notice->is_pinned) ? 'checked' : '' }}>
                        <label class="form-check-label small fw-semibold" for="chkPinned">
                            <i class="bi bi-pin-angle-fill text-warning me-1"></i> Fixa iha leten liu (Pinned)
                        </label>
                    </div>

                    <div class="d-grid gap-2 pt-2">
                        <button type="submit" class="btn btn-primary fw-bold shadow-sm py-2">
                            <i class="bi bi-check-circle-fill me-1"></i> Salva Atualizasaun
                        </button>
                        <a href="{{ route('papan_informasaun.show', $notice->id) }}" class="btn btn-light border py-2">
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
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $notice->category_id) == $cat->id ? 'selected' : '' }}>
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
                                <input class="form-check-input ms-1" type="radio" name="importance_level" id="impNormal" value="NORMAL" {{ old('importance_level', $notice->importance_level) === 'NORMAL' ? 'checked' : '' }}>
                                <label class="form-check-label ms-2 small fw-semibold text-primary" for="impNormal">
                                    <i class="bi bi-info-circle-fill me-1"></i> NORMAL (Informasaun Jerál)
                                </label>
                            </div>
                            <div class="form-check p-2 border rounded">
                                <input class="form-check-input ms-1" type="radio" name="importance_level" id="impImportante" value="IMPORTANTE" {{ old('importance_level', $notice->importance_level) === 'IMPORTANTE' ? 'checked' : '' }}>
                                <label class="form-check-label ms-2 small fw-semibold text-dark" for="impImportante">
                                    <i class="bi bi-exclamation-triangle-fill text-warning me-1"></i> IMPORTANTE (Presiza Atensaun)
                                </label>
                            </div>
                            <div class="form-check p-2 border rounded">
                                <input class="form-check-input ms-1" type="radio" name="importance_level" id="impUrgente" value="URJENTE" {{ old('importance_level', $notice->importance_level) === 'URJENTE' ? 'checked' : '' }}>
                                <label class="form-check-label ms-2 small fw-semibold text-danger" for="impUrgente">
                                    <i class="bi bi-exclamation-octagon-fill text-danger me-1"></i> URJENTE (Atensaun Lalais)
                                </label>
                            </div>
                            <div class="form-check p-2 border rounded bg-danger bg-opacity-10 border-danger">
                                <input class="form-check-input ms-1" type="radio" name="importance_level" id="impKritiku" value="KRÍTIKU" {{ old('importance_level', $notice->importance_level) === 'KRÍTIKU' ? 'checked' : '' }}>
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
                        <input type="date" name="data_publikasaun" value="{{ old('data_publikasaun', $notice->data_publikasaun ? $notice->data_publikasaun->format('Y-m-d') : '') }}" class="form-control">
                    </div>

                    <!-- Data Hahú Validade -->
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Data Hahú Validade (Opsionál)</label>
                        <input type="date" name="data_hahu_validade" value="{{ old('data_hahu_validade', $notice->data_hahu_validade ? $notice->data_hahu_validade->format('Y-m-d') : '') }}" class="form-control">
                    </div>

                    <!-- Data Remata Validade -->
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Data Remata Validade (Opsionál)</label>
                        <input type="date" name="data_remata_validade" value="{{ old('data_remata_validade', $notice->data_remata_validade ? $notice->data_remata_validade->format('Y-m-d') : '') }}" class="form-control">
                    </div>

                    <hr>

                    <!-- Naran Autor -->
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Naran Ema ne'ebé Publika</label>
                        <input type="text" name="autor_naran" value="{{ old('autor_naran', $notice->autor_naran) }}" class="form-control" required>
                    </div>

                    <!-- Departamentu -->
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Departamentu / Diresaun</label>
                        <input type="text" name="departamentu" value="{{ old('departamentu', $notice->departamentu) }}" class="form-control" list="deptOptionsList">
                        <datalist id="deptOptionsList">
                            @foreach($departmentsList as $d)
                                <option value="{{ $d }}">
                            @endforeach
                        </datalist>
                    </div>

                    <!-- Pozisaun -->
                    <div class="mb-2">
                        <label class="form-label fw-bold small">Pozisaun / Kargu</label>
                        <input type="text" name="pozisaun" value="{{ old('pozisaun', $notice->pozisaun) }}" class="form-control">
                    </div>
                </div>

            </div>
        </div>
    </form>
</div>

<script>
    function deleteAttachment(id) {
        if (!confirm('Tebes atu hamoos arkivu ida-ne\'e?')) return;

        fetch(`/papan-informasaun/attachment/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                const el = document.getElementById(`att-row-${id}`);
                if (el) el.remove();
            } else {
                alert(data.message || 'Falla atu hamoos.');
            }
        });
    }
</script>
@endsection
