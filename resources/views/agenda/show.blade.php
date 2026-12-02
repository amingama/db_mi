@extends('layouts.app')

@section('title', 'Detallu Agenda: ' . $agenda->agenda_number)

@section('content')
<div class="container-fluid py-3">

    <!-- Header Breadcrumbs -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="{{ route('agenda.dashboard') }}">Agenda Ministru</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('agenda.index') }}">Lista</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $agenda->agenda_number }}</li>
                </ol>
            </nav>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <h3 class="fw-bold text-dark mb-0 font-monospace">{{ $agenda->agenda_number }}</h3>
                <span class="badge bg-light text-dark border">{{ $agenda->category_name }}</span>
                <span class="badge {{ $agenda->priority_badge['class'] }}">{{ $agenda->priority_badge['label'] }}</span>
                <span class="badge {{ $agenda->confidentiality_badge['class'] }}">{{ $agenda->confidentiality_badge['label'] }}</span>
                <span class="badge {{ $agenda->status_badge['class'] }} fs-6 px-3 py-1">{{ $agenda->status_badge['label'] }}</span>
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('agenda.index') }}" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i> Fila ba Lista
            </a>
            @if($canManage)
                <button type="button" class="btn btn-outline-primary rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#statusModal">
                    <i class="bi bi-arrow-repeat me-1"></i> Muda Status
                </button>
                <a href="{{ route('agenda.edit', $agenda->id) }}" class="btn btn-outline-secondary rounded-pill px-3">
                    <i class="bi bi-pencil me-1"></i> Edita
                </a>
                <form action="{{ route('agenda.destroy', $agenda->id) }}" method="POST" onsubmit="return confirm('Konfirma atu hamoos agenda ne\'e?')" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger rounded-pill px-3">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        <!-- Left: Full Information -->
        <div class="col-lg-8">
            <!-- Title & Overview Card -->
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
                <h4 class="fw-bold text-dark mb-3">{{ $agenda->title }}</h4>

                <!-- Key Info Grid -->
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 d-flex align-items-center gap-3">
                            <span class="p-2 bg-primary text-white rounded-3 fs-4"><i class="bi bi-calendar-event"></i></span>
                            <div>
                                <small class="text-muted d-block">Data Atividade</small>
                                <span class="fw-bold text-dark">{{ $agenda->activity_date->format('l, d F Y') }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 d-flex align-items-center gap-3">
                            <span class="p-2 bg-info text-white rounded-3 fs-4"><i class="bi bi-clock"></i></span>
                            <div>
                                <small class="text-muted d-block">Oras</small>
                                <span class="fw-bold text-dark">
                                    {{ substr($agenda->start_time, 0, 5) }} {{ $agenda->end_time ? 'to ' . substr($agenda->end_time, 0, 5) : '' }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="p-3 bg-light rounded-3 d-flex justify-content-between align-items-center gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <span class="p-2 bg-danger text-white rounded-3 fs-4"><i class="bi bi-geo-alt-fill"></i></span>
                                <div>
                                    <small class="text-muted d-block">Fatin / Lokalizasaun</small>
                                    <span class="fw-bold text-dark">{{ $agenda->location }}</span>
                                </div>
                            </div>
                            @if($agenda->location_maps_url)
                                <a href="{{ $agenda->location_maps_url }}" target="_blank" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                    <i class="bi bi-map me-1"></i> Google Maps
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Objetivu -->
                @if($agenda->objective)
                    <h6 class="fw-bold text-dark text-uppercase small mb-2">Objetivu Atividade:</h6>
                    <div class="p-3 bg-primary bg-opacity-10 text-dark rounded-3 border border-primary border-opacity-25 mb-4" style="line-height: 1.6;">
                        <i class="bi bi-bullseye text-primary me-1"></i> {{ $agenda->objective }}
                    </div>
                @endif

                <!-- Deskrisaun Kompletu -->
                <h6 class="fw-bold text-dark text-uppercase small mb-2">Deskrisaun / Konteúdu Atividade:</h6>
                <div class="p-3 bg-light rounded-3 text-dark mb-4" style="white-space: pre-line; line-height: 1.7;">
                    {{ $agenda->description ?: 'La iha deskrisaun adisionál.' }}
                </div>

                <!-- Entidade & Partisipante -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <h6 class="fw-bold text-dark text-uppercase small mb-2">Entidade ne'ebé Envolve:</h6>
                        <div class="p-3 bg-light rounded-3 text-dark small" style="min-height: 70px;">
                            {{ $agenda->entities_involved ?: 'Estrutura Ministériu do Interior' }}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6 class="fw-bold text-dark text-uppercase small mb-2">Partisipante Sira:</h6>
                        <div class="p-3 bg-light rounded-3 text-dark small" style="min-height: 70px;">
                            {{ $agenda->participants ?: '-' }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Attachments Card -->
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
                <h5 class="fw-bold text-dark border-bottom pb-3 mb-3">
                    <i class="bi bi-paperclip text-warning me-2"></i>Dokumentu ka Anexu Atividade ({{ $agenda->attachments->count() }})
                </h5>

                @forelse($agenda->attachments as $att)
                    <div class="d-flex justify-content-between align-items-center p-3 border rounded-3 mb-2 bg-light">
                        <div class="d-flex align-items-center gap-3">
                            <span class="fs-3 text-primary"><i class="bi bi-file-earmark-text"></i></span>
                            <div>
                                <div class="fw-bold text-dark">{{ $att->file_name }}</div>
                                <small class="text-muted">{{ number_format($att->file_size / 1024, 1) }} KB &bull; Upload iha {{ $att->created_at->format('d/m/Y H:i') }}</small>
                            </div>
                        </div>
                        <a href="{{ route('agenda.download_attachment', $att->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                            <i class="bi bi-download me-1"></i> Download
                        </a>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted small">
                        <i class="bi bi-folder2-open display-6 d-block mb-1 opacity-50"></i>
                        La iha dokumentu aneksu ba atividade ne'e.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Right: Status, Responsibility & Audit Trail -->
        <div class="col-lg-4">
            <!-- Responsibility Card -->
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
                <h5 class="fw-bold text-dark border-bottom pb-3 mb-3">
                    <i class="bi bi-person-badge-fill text-primary me-2"></i>Responsabilidade & Jestaun
                </h5>

                <ul class="list-group list-group-flush small">
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted">Responsável:</span>
                        <span class="fw-bold text-dark">{{ $agenda->responsible_person ?: 'Gabinete Ministru' }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted">Departamentu:</span>
                        <span class="fw-bold text-dark">{{ $agenda->department_name ?: 'Gabinete' }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted">Kriador Agenda:</span>
                        <span class="text-dark">{{ $agenda->creator->name ?? 'Admin' }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted">Data Publikasaun:</span>
                        <span class="text-dark">{{ $agenda->published_at ? $agenda->published_at->format('d/m/Y H:i') : 'Draft' }}</span>
                    </li>
                    @if($agenda->status_notes)
                        <li class="list-group-item px-0">
                            <span class="text-muted d-block mb-1">Nota Status:</span>
                            <div class="p-2 bg-light rounded text-dark fst-italic">{{ $agenda->status_notes }}</div>
                        </li>
                    @endif
                </ul>
            </div>

            <!-- Audit Trail -->
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                    <i class="bi bi-shield-shaded text-secondary me-1"></i>Audit Trail (Istóriku Modifikasaun)
                </h6>
                <div class="timeline small">
                    @forelse($agenda->auditLogs as $log)
                        <div class="border-start border-2 border-primary ps-3 pb-3 position-relative">
                            <span class="position-absolute top-0 start-0 translate-middle p-1 bg-primary rounded-circle" style="left: -1px;"></span>
                            <div class="fw-bold text-dark">{{ $log->description }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">
                                {{ $log->user ? $log->user->name : 'Sistema' }} &bull; {{ $log->created_at->format('d/m/Y H:i') }}
                            </div>
                        </div>
                    @empty
                        <div class="text-muted small">Seidauk iha rejistu atividade.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Modal Quick Status Update -->
<div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <form action="{{ route('agenda.update_status', $agenda->id) }}" method="POST">
                @csrf
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold" id="statusModalLabel">
                        <i class="bi bi-arrow-repeat text-primary me-2"></i>Muda Status Agenda
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="modal_status" class="form-label fw-bold text-dark small">Hili Status Foun <span class="text-danger">*</span></label>
                        <select name="status" id="modal_status" class="form-select" required>
                            <option value="confirmed" {{ $agenda->status == 'confirmed' ? 'selected' : '' }}>Konfirmadu (Confirmed)</option>
                            <option value="rescheduled" {{ $agenda->status == 'rescheduled' ? 'selected' : '' }}>Mudansa Oráriu / Data (Rescheduled)</option>
                            <option value="postponed" {{ $agenda->status == 'postponed' ? 'selected' : '' }}>Adia (Postponed)</option>
                            <option value="completed" {{ $agenda->status == 'completed' ? 'selected' : '' }}>Remata Ona (Completed)</option>
                            <option value="cancelled" {{ $agenda->status == 'cancelled' ? 'selected' : '' }}>Kanseladu (Cancelled)</option>
                            <option value="published" {{ $agenda->status == 'published' ? 'selected' : '' }}>Publika (Published)</option>
                            <option value="draft" {{ $agenda->status == 'draft' ? 'selected' : '' }}>Draft</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="modal_status_notes" class="form-label fw-bold text-dark small">Nota / Razaun ba Mudansa</label>
                        <textarea name="status_notes" id="modal_status_notes" class="form-control" rows="3" placeholder="Razaun adia, kansela, ka oráriu foun..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Konfirma Status</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
