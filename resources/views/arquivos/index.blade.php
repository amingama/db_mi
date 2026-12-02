@extends('layouts.app')

@section('title', 'Arkivu & Dokumentus Legais')
@section('page_title', 'Arkivu & Dokumentus Legais')

@section('content')
<div class="row g-4 mb-4">
    <!-- Legal Decrees & Regulations -->
    <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-journal-bookmark-fill text-danger me-2"></i>Lejislasaun & Dekretu-Lei ({{ $informacoes->count() }})</h6>
                @if(auth()->user()->isAdmin())
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#newLegalModal">
                    <i class="bi bi-plus-circle me-1"></i>Aumenta Lei Foun
                </button>
                @endif
            </div>

            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @foreach($informacoes as $inf)
                    <div class="list-group-item p-3">
                        <div class="d-flex w-100 justify-content-between align-items-start mb-1">
                            <h6 class="mb-1 text-dark fw-bold" style="font-size: 0.95rem;">{{ $inf->caption }}</h6>
                            <span class="badge bg-secondary font-monospace">{{ $inf->no_registo ?? 'LEI' }}</span>
                        </div>
                        <div class="d-flex flex-wrap gap-2 text-muted small mt-2">
                            <span><i class="bi bi-calendar3 me-1"></i>Data Registo: <strong>{{ $inf->data_registo ? $inf->data_registo->format('d/m/Y') : 'Ofisiál' }}</strong></span>
                            @if($inf->arquivo_pdf)
                            <span><i class="bi bi-file-earmark-pdf-fill text-danger me-1"></i><code>{{ basename(str_replace('#', '', $inf->arquivo_pdf)) }}</code></span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Electronic Attachments Table -->
    <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-paperclip text-primary me-2"></i>{{ auth()->user()->isUser() ? "Ha'u-nia Arkivu Eletróniku" : 'Arkivu Eletróniku Anexu' }} ({{ $arquivos->total() }})</h6>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="small text-uppercase">
                            <th>Funsionáriu</th>
                            <th>Grupu / Sub-Grupu</th>
                            <th>No. Identifikasaun</th>
                            <th>Validade</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($arquivos as $arq)
                        <tr>
                            <td>
                                <strong class="text-dark">{{ $arq->funcionario->naran_kompletu ?? 'ID: ' . $arq->funcionario_id }}</strong><br>
                                <small class="text-muted font-monospace">{{ $arq->funcionario_id }}</small>
                            </td>
                            <td>
                                <span class="badge bg-primary bg-opacity-10 text-primary">{{ $arq->grupo }}</span><br>
                                <small class="text-muted">{{ $arq->sub_grupo }}</small>
                            </td>
                            <td><code>{{ $arq->no_identificacao ?? '-' }}</code></td>
                            <td><small>{{ $arq->validade ? $arq->validade->format('d/m/Y') : '-' }}</small></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">La iha arkivu anexu.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($arquivos->hasPages())
            <div class="card-footer bg-white py-2 d-flex justify-content-center border-top">
                {{ $arquivos->links('pagination::bootstrap-5') }}
            </div>
            @endif
        </div>
    </div>
</div>

@if(auth()->user()->isAdmin())
<!-- Modal for new Legal Document -->
<div class="modal fade" id="newLegalModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h6 class="modal-title fw-bold"><i class="bi bi-journal-plus me-2"></i>Rejistu Dokumentu Legál Foun</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('arquivos.legal.store') }}" method="POST">
                @csrf
                <div class="modal-body py-3">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Títlu / Caption Lei *</label>
                        <textarea name="caption" class="form-control" rows="3" placeholder="Ex: DECRETO-LEI No. ... de ... ORGANICA DO MINISTERIO DO INTERIOR" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Númeru Registo / No. Lei</label>
                        <input type="text" name="no_registo" class="form-control" placeholder="Ex: DL-45/2022">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Naran Ficheiru PDF</label>
                        <input type="text" name="arquivo_pdf" class="form-control" placeholder="Ex: DECRETO_LEI_ORGANICA.pdf">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Data Registo</label>
                        <input type="date" name="data_registo" class="form-control" value="{{ date('Y-m-d') }}">
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-save me-1"></i>Rai Dokumentu</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
