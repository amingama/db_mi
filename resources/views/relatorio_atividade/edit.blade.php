@extends('layouts.app')

@section('title', 'Edita Relatóriu Atividade Diária')
@section('page_title', 'Edita Relatóriu Atividade Diária')

@section('content')
<div class="container-fluid px-0">

    <!-- Top Card -->
    <div class="card border-0 shadow-sm rounded-3 mb-4 bg-white">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-warning bg-opacity-10 p-3 text-warning me-3">
                        <i class="bi bi-pencil-square fs-3 text-warning"></i>
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <h5 class="fw-bold mb-0 text-dark">Edita Relatóriu Atividade Diária</h5>
                            {!! $report->getStatusBadgeHtml() !!}
                        </div>
                        <p class="text-muted small mb-0">
                            Funsionáriu: <strong>{{ $report->naran_kompletu }}</strong> | Data: <strong>{{ $report->data_atividade->format('d/m/Y') }}</strong>
                        </p>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('relatorio_atividade.show', $report->id) }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Kansela
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Supervisor guidance notice if status was Revisão -->
    @if($report->status === 'Revisão' && $report->komentariu_superior)
        <div class="alert alert-warning border-2 border-warning shadow-sm rounded-3 p-3 mb-4 d-flex align-items-start gap-3">
            <div class="rounded-circle bg-warning text-dark p-2 fs-4">
                <i class="bi bi-exclamation-triangle-fill"></i>
            </div>
            <div>
                <h6 class="fw-bold text-dark mb-1">
                    <i class="bi bi-chat-left-text me-1"></i>Orientasaun ba Koreksaun husi Superior:
                </h6>
                <p class="mb-1 text-dark small fw-semibold">
                    "{{ $report->komentariu_superior }}"
                </p>
                <small class="text-muted">
                    Favor halo koreksaun tuir orientasaun iha kraik, hafoin submete fali atu hetan re-avaliasaun.
                </small>
            </div>
        </div>
    @endif

    <div class="row g-4 justify-content-center">
        <div class="col-12 col-lg-9">
            <div class="card border-0 shadow-sm rounded-3 bg-white">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-pencil-square text-primary me-2"></i>Formuláriu Atualiza Dadus Relatóriu
                    </h6>
                    <span class="badge bg-light text-dark border">
                        Data: {{ $report->data_atividade->format('d/m/Y') }}
                    </span>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('relatorio_atividade.update', $report->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Readonly Info -->
                        <div class="p-3 rounded bg-light border mb-4">
                            <div class="row g-2 small">
                                <div class="col-12 col-md-6">
                                    <span class="text-muted d-block">Funsionáriu:</span>
                                    <span class="fw-bold text-dark">{{ $report->naran_kompletu }} ({{ $report->numero_id ?? '-' }})</span>
                                </div>
                                <div class="col-12 col-md-6">
                                    <span class="text-muted d-block">Kargu & Unidade:</span>
                                    <span class="text-dark">{{ $report->kargo }} - {{ $report->departamento ?? $report->diresaun_geral }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Oras Servisu -->
                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label class="form-label small fw-bold"><i class="bi bi-clock text-success me-1"></i>Hora Entrada *</label>
                                <input type="time" name="hora_entrada" class="form-control" value="{{ old('hora_entrada', $report->hora_entrada) }}" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold"><i class="bi bi-clock-history text-danger me-1"></i>Hora Sai *</label>
                                <input type="time" name="hora_sai" class="form-control" value="{{ old('hora_sai', $report->hora_sai) }}" required>
                            </div>
                        </div>

                        <!-- Deskrisaun Atividade -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold">
                                <i class="bi bi-card-text text-primary me-1"></i>Deskrisaun Atividade Servisu *
                            </label>
                            <textarea name="deskrisaun_atividade" rows="5" class="form-control" required>{{ old('deskrisaun_atividade', $report->deskrisaun_atividade) }}</textarea>
                        </div>

                        <!-- Rezultadu / Progresu -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold">
                                <i class="bi bi-graph-up-arrow text-success me-1"></i>Rezultadu ka Progresu Atividade (Output) *
                            </label>
                            <textarea name="rezultadu_progresu" rows="4" class="form-control" required>{{ old('rezultadu_progresu', $report->rezultadu_progresu) }}</textarea>
                        </div>

                        <!-- Observasaun -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold">
                                <i class="bi bi-chat-left-dots text-info me-1"></i>Observasaun / Nota Adisionál
                            </label>
                            <textarea name="observasaun" rows="2" class="form-control">{{ old('observasaun', $report->observasaun) }}</textarea>
                        </div>

                        <!-- Anexo -->
                        <div class="mb-4">
                            <label class="form-label small fw-bold">
                                <i class="bi bi-paperclip text-secondary me-1"></i>Anexo / Evidénsia Foun <span class="text-muted fw-normal">(Opcional)</span>
                            </label>
                            @if($report->anexo)
                                <div class="mb-2">
                                    <small class="text-muted">Arkivu atual: </small>
                                    <a href="{{ asset('storage/' . $report->anexo) }}" target="_blank" class="badge bg-light text-primary border">
                                        {{ basename($report->anexo) }}
                                    </a>
                                </div>
                            @endif
                            <input type="file" name="anexo" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xlsx">
                            <small class="text-muted" style="font-size: 0.72rem;">Husik mamuk se la hakarak troka arkivu.</small>
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                            <a href="{{ route('relatorio_atividade.show', $report->id) }}" class="btn btn-secondary">
                                Kansela
                            </a>
                            <button type="submit" class="btn btn-warning px-4 shadow-sm">
                                <i class="bi bi-save me-1"></i>Atualiza & Submete Fali
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
