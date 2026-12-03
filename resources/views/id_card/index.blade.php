@extends('layouts.app')

@php
    $cardOrientation = ($orientation ?? 'portrait') === 'landscape' ? 'landscape' : 'portrait';
    $isLandscape = $cardOrientation === 'landscape';
    $orientLabel = $isLandscape ? 'Landscape' : 'Portrait';
    $dimLabel = $isLandscape ? '85.6 × 54 mm' : '54 × 85.6 mm';
    $pxLabel = $isLandscape ? '1011 × 638 px' : '638 × 1011 px';
    $ratioLabel = $isLandscape ? 'Horizontal (Ratio 1.585:1)' : 'Vertical (Ratio 0.631:1)';
    $drhName = is_array($diretorRh ?? null) ? ($diretorRh['name'] ?? null) : null;
    $drhSign = is_array($diretorRh ?? null) ? ($diretorRh['signature_path'] ?? null) : null;
    $hasDrhSign = !empty($drhSign) && file_exists(public_path($drhSign));
@endphp

@section('title', 'Sistema Jerasaun ID Card Funsionáriu')
@section('page_title', 'Sistema Jerasaun ID Card Funsionáriu (CR80 ' . $orientLabel . ')')

@push('styles')
@include('id_card.partials.card_styles')
<style>
    .id-preview-stage {
        display: flex;
        flex-wrap: wrap;
        gap: 1.75rem;
        justify-content: center;
        align-items: flex-start;
        padding: 1.5rem;
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        border-radius: 0.75rem;
        border: 1px solid #cbd5e1;
    }

    .id-preview-card-shell {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.65rem;
    }

    .id-preview-scaler {
        box-shadow: 0 12px 30px rgba(11, 60, 104, 0.22);
        border-radius: 3mm;
        overflow: hidden;
        border: 1px solid rgba(15, 23, 42, 0.12);
        background: #ffffff;
        transition: transform 0.2s ease;
        transform-origin: top center;
    }

    .id-preview-wrapper {
        display: flex;
        justify-content: center;
        overflow: visible;
    }

    .employee-list-scroll {
        max-height: 540px;
        overflow-y: auto;
    }

    .employee-pick-item {
        transition: background-color 0.15s ease;
    }

    .employee-pick-item.active-emp {
        background-color: #e0f2fe !important;
        border-left: 4px solid #0284c7 !important;
    }
</style>
@endpush

@section('content')
<div class="row g-3">
    <!-- Left Column: Database Employees List & Multi-Select Batch Print -->
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-header bg-dark text-white py-3 px-3 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold mb-0"><i class="bi bi-people-fill text-warning me-2"></i>Lista Funsionáriu</h6>
                    <small class="text-white-50" style="font-size: 0.72rem;">Totál husi BD: <strong>{{ $funcionarios->count() }}</strong></small>
                </div>
                <span class="badge bg-primary">{{ $orientLabel }} {{ str_replace(' ', '', $dimLabel) }}</span>
            </div>

            <div class="card-body p-3">
                <form action="{{ route('id_card.index') }}" method="GET" class="mb-3">
                    @if($selected)
                        <input type="hidden" name="funcionario_id" value="{{ $selected->id }}">
                    @endif
                    <input type="hidden" name="orientation" value="{{ $cardOrientation }}">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                        <input type="text" name="buka" class="form-control" placeholder="Buka naran, ID, kargu..." value="{{ $search }}">
                        <button type="submit" class="btn btn-primary">Buka</button>
                        @if(!empty($search))
                            <a href="{{ route('id_card.index', ['orientation' => $cardOrientation]) }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-x-lg"></i></a>
                        @endif
                    </div>
                </form>

                <!-- Multi-Select Toolbar -->
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2 pb-2 border-bottom">
                    <div class="form-check small mb-0">
                        <input class="form-check-input" type="checkbox" id="selectAllIds">
                        <label class="form-check-label fw-semibold" for="selectAllIds">Hili Hotu (<span id="selectedCountBadge">0</span>)</label>
                    </div>
                    <form id="batchPrintForm" action="{{ route('id_card.print_multiple') }}" method="GET" target="_blank" class="d-flex align-items-center gap-1">
                        <input type="hidden" name="ids" id="batchIdsInput" value="">
                        <input type="hidden" name="orientation" value="{{ $cardOrientation }}">
                        <select name="mode" class="form-select form-select-sm" style="width: auto; font-size: 0.74rem;">
                            <option value="both" selected>Front + Back</option>
                            <option value="front">Front De'it</option>
                            <option value="back">Back De'it</option>
                        </select>
                        <button type="submit" id="batchPrintBtn" class="btn btn-warning btn-sm fw-bold text-dark" disabled style="font-size: 0.74rem;">
                            <i class="bi bi-printer-fill me-1"></i>Print Multiple ID Cards
                        </button>
                    </form>
                </div>

                <!-- Employee Records -->
                <div class="list-group list-group-flush employee-list-scroll">
                    @forelse($funcionarios as $emp)
                        @php $isSel = $selected && $selected->id === $emp->id; @endphp
                        <div class="list-group-item employee-pick-item px-2 py-2 d-flex align-items-center gap-2 {{ $isSel ? 'active-emp' : '' }}">
                            <input type="checkbox" class="form-check-input mt-0 emp-batch-checkbox flex-shrink-0" value="{{ $emp->id }}" aria-label="Hili {{ $emp->naran_kompletu }}">
                            <a href="{{ route('id_card.index', array_filter(['funcionario_id' => $emp->id, 'buka' => $search, 'orientation' => $cardOrientation])) }}" class="text-decoration-none d-flex align-items-center gap-2 flex-grow-1 min-w-0">
                                @if(!empty($emp->fotografia) && file_exists(public_path($emp->fotografia)))
                                    <img src="{{ asset($emp->fotografia) }}" alt="{{ $emp->naran_kompletu }}" class="rounded border flex-shrink-0" style="width: 34px; height: 44px; object-fit: cover; object-position: top;">
                                @else
                                    <div class="rounded border bg-primary bg-opacity-10 text-primary fw-bold d-flex align-items-center justify-content-center flex-shrink-0" style="width: 34px; height: 44px; font-size: 0.75rem;">
                                        {{ mb_strtoupper(mb_substr((string)$emp->naran_kompletu, 0, 2, 'UTF-8'), 'UTF-8') }}
                                    </div>
                                @endif
                                <div class="min-w-0 flex-grow-1">
                                    <div class="fw-bold text-dark text-truncate small">{{ $emp->naran_kompletu }}</div>
                                    <div class="text-muted text-truncate" style="font-size: 0.72rem;">
                                        <span class="font-monospace text-primary fw-semibold">{{ $emp->numero_id }}</span>
                                        &bull; {{ $emp->kargo_actual ?: ($emp->cargo ?: '-') }}
                                    </div>
                                </div>
                            </a>
                        </div>
                    @empty
                        <div class="text-center text-muted py-4 small">
                            <i class="bi bi-person-x fs-3 d-block mb-1"></i>La hetan dadus funsionáriu.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Live Portrait / Landscape Front + Back CR80 Preview & Print/Export Actions -->
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white py-3 px-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h6 class="fw-bold text-dark mb-0">
                        <i class="bi bi-person-vcard-fill text-primary me-2"></i>Previsualizasaun ID Card {{ $orientLabel }} (CR80: {{ $dimLabel }})
                    </h6>
                    <small class="text-muted">Orientasaun {{ $ratioLabel }} &bull; 300 DPI ({{ $pxLabel }}) &bull; Dadus Real husi MySQL</small>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <div class="d-flex align-items-center gap-1">
                        <label for="orientationSelect" class="small fw-semibold text-muted mb-0">Formatu:</label>
                        <select id="orientationSelect" class="form-select form-select-sm" style="width: auto;">
                            <option value="portrait" {{ !$isLandscape ? 'selected' : '' }}>Portrait (54 × 85.6 mm)</option>
                            <option value="landscape" {{ $isLandscape ? 'selected' : '' }}>Landscape (85.6 × 54 mm)</option>
                        </select>
                    </div>
                    <div class="d-flex align-items-center gap-1">
                        <label for="previewScaleSelect" class="small fw-semibold text-muted mb-0">Zoom Preview:</label>
                        <select id="previewScaleSelect" class="form-select form-select-sm" style="width: auto;">
                            <option value="1" selected>100% ({{ $dimLabel }} Fíziku)</option>
                            <option value="1.3">130% (Detallu Klaru)</option>
                            <option value="1.5">150% (Luan)</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="card-body p-3 p-md-4">
                @if($selected)
                    <!-- Action Toolbar -->
                    <div class="d-flex flex-wrap gap-2 mb-3 pb-3 border-bottom align-items-center">
                        <a href="{{ route('id_card.print', ['id' => $selected->id, 'mode' => 'front', 'orientation' => $cardOrientation]) }}" target="_blank" class="btn btn-primary btn-sm">
                            <i class="bi bi-printer me-1"></i>Print Front
                        </a>
                        <a href="{{ route('id_card.print', ['id' => $selected->id, 'mode' => 'back', 'orientation' => $cardOrientation]) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-printer me-1"></i>Print Back
                        </a>
                        <a href="{{ route('id_card.print', ['id' => $selected->id, 'mode' => 'both', 'orientation' => $cardOrientation]) }}" target="_blank" class="btn btn-dark btn-sm">
                            <i class="bi bi-back me-1"></i>Print Both Sides
                        </a>
                        <a href="{{ route('id_card.export_pdf', ['id' => $selected->id, 'mode' => 'both', 'orientation' => $cardOrientation]) }}" class="btn btn-danger btn-sm">
                            <i class="bi bi-file-earmark-pdf-fill me-1"></i>Download PDF ({{ str_replace(' ', '', $dimLabel) }})
                        </a>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('id_card.export_png', ['id' => $selected->id, 'side' => 'front', 'orientation' => $cardOrientation]) }}" class="btn btn-success">
                                <i class="bi bi-image-fill me-1"></i>Export PNG (300 DPI)
                            </a>
                            <button type="button" class="btn btn-success dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="visually-hidden">Opções PNG</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                <li><a class="dropdown-item small" href="{{ route('id_card.export_png', ['id' => $selected->id, 'side' => 'front', 'orientation' => $cardOrientation]) }}"><i class="bi bi-card-image me-2 text-primary"></i>Front Side PNG ({{ $pxLabel }}, 300 DPI)</a></li>
                                <li><a class="dropdown-item small" href="{{ route('id_card.export_png', ['id' => $selected->id, 'side' => 'back', 'orientation' => $cardOrientation]) }}"><i class="bi bi-card-text me-2 text-warning"></i>Back Side PNG ({{ $pxLabel }}, 300 DPI)</a></li>
                                <li><a class="dropdown-item small" href="{{ route('id_card.export_png', ['id' => $selected->id, 'side' => 'both', 'orientation' => $cardOrientation]) }}"><i class="bi bi-layout-split me-2 text-success"></i>Front + Back PNG (300 DPI)</a></li>
                            </ul>
                        </div>
                    </div>

                    <!-- Synchronized Front & Back Preview -->
                    <div class="id-preview-stage">
                        <div class="id-preview-card-shell">
                            <span class="badge bg-primary px-3 py-1">FRONT SIDE &bull; {{ $isLandscape ? 'Landscape' : 'MI_oin_2 (Portrait)' }} {{ $dimLabel }}</span>
                            <div class="id-preview-wrapper">
                                <div class="id-preview-scaler">
                                    @include('id_card.partials.card_face', ['side' => 'front', 'funcionario' => $selected, 'orientation' => $cardOrientation, 'diretorRh' => $diretorRh ?? null])
                                </div>
                            </div>
                        </div>

                        <div class="id-preview-card-shell">
                            <span class="badge bg-warning text-dark px-3 py-1">BACK SIDE &bull; {{ $isLandscape ? 'Landscape' : 'MI_kotuk (Portrait)' }} {{ $dimLabel }}</span>
                            <div class="id-preview-wrapper">
                                <div class="id-preview-scaler">
                                    @include('id_card.partials.card_face', ['side' => 'back', 'funcionario' => $selected, 'orientation' => $cardOrientation, 'diretorRh' => $diretorRh ?? null])
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Employee & Diretor RH Details Summary Strip -->
                    <div class="row g-2 mt-3 p-3 bg-light rounded-3 border small">
                        <div class="col-12 col-md-3">
                            <span class="text-muted d-block">1. Númeru ID</span>
                            <strong class="font-monospace text-primary">{{ $selected->numero_id }}</strong>
                        </div>
                        <div class="col-12 col-md-3">
                            <span class="text-muted d-block">3. Naran Kompletu</span>
                            <strong class="text-dark">{{ $selected->naran_kompletu }}</strong>
                        </div>
                        <div class="col-12 col-md-3">
                            <span class="text-muted d-block">4. Kargo Actual</span>
                            <strong class="text-dark">{{ $selected->kargo_actual ?: ($selected->cargo ?: '-') }}</strong>
                        </div>
                        <div class="col-12 col-md-3">
                            <span class="text-muted d-block">5. Klasifikasaun Servisu</span>
                            <strong class="text-dark d-block">{{ $selected->klasifikasaun_servisu ?: '-' }}</strong>
                            <span class="text-muted d-block mt-2 pt-1 border-top">Data Valido</span>
                            <strong class="text-primary">{{ $selected->data_valido ? $selected->data_valido->format('d/m/Y') : '-' }}</strong>
                        </div>
                        <div class="col-12 col-md-4 pt-2 border-top mt-2">
                            <span class="text-muted d-block">Data Emmisaun (Sinkronizadu BD)</span>
                            <strong class="text-dark">{{ $selected->data_emmisaun ? $selected->data_emmisaun->format('d/m/Y') : '-' }}</strong>
                        </div>
                        <div class="col-12 col-md-4 pt-2 border-top mt-2">
                            <span class="text-muted d-block">Diretor Recursos Humanos (Automátiku husi BD)</span>
                            <strong class="text-dark">{{ $drhName ?: 'Seidauk iha funsionáriu Diretor Nacional + Recursos Humanos' }}</strong>
                        </div>
                        <div class="col-12 col-md-4 pt-2 border-top mt-2">
                            <span class="text-muted d-block">Asinatura Dijitál PNG (Import Sign Digital)</span>
                            @if($hasDrhSign)
                                <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Disponível &amp; Aplika Automátiku</span>
                            @else
                                <span class="badge bg-secondary">Seidauk iha file PNG asinatura</span>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="alert alert-info mb-0">
                        <i class="bi bi-info-circle me-2"></i>Seidauk iha dadus funsionáriu atu jere ID Card.
                    </div>
                @endif
            </div>
        </div>

        @if($selected)
            @include('id_card.partials.subform_panel', [
                'funcionario'    => $selected,
                'subformContext' => 'id_card',
                'orientation'    => $cardOrientation,
                'search'         => $search,
            ])
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Live proportional zoom preview (default 100% = 54 x 85.6 mm / 85.6 x 54 mm)
    const scaleSelect = document.getElementById('previewScaleSelect');
    const scalers = document.querySelectorAll('.id-preview-scaler');
    function applyPreviewScale() {
        const s = parseFloat(scaleSelect?.value || '1') || 1;
        scalers.forEach(function (el) {
            el.style.transform = 'scale(' + s + ')';
            const card = el.querySelector('.id-card-cr80');
            if (card && el.parentElement) {
                const isLs = card.classList.contains('is-landscape');
                const h = card.offsetHeight || (isLs ? 204 : 324);
                const w = card.offsetWidth || (isLs ? 324 : 204);
                el.parentElement.style.height = Math.ceil(h * s) + 'px';
                el.parentElement.style.minWidth = Math.ceil(w * s) + 'px';
            }
        });
    }
    if (scaleSelect) {
        scaleSelect.addEventListener('change', applyPreviewScale);
        applyPreviewScale();
    }

    // 2. Orientation switcher (Portrait default / Landscape)
    const orientSelect = document.getElementById('orientationSelect');
    if (orientSelect) {
        orientSelect.addEventListener('change', function () {
            const url = new URL(window.location.href);
            url.searchParams.set('orientation', orientSelect.value);
            window.location.href = url.toString();
        });
    }

    // 3. Multi-select checkboxes for Print Multiple ID Cards
    const selectAll = document.getElementById('selectAllIds');
    const checkboxes = Array.from(document.querySelectorAll('.emp-batch-checkbox'));
    const countBadge = document.getElementById('selectedCountBadge');
    const batchIdsInput = document.getElementById('batchIdsInput');
    const batchPrintBtn = document.getElementById('batchPrintBtn');

    function syncBatchSelection() {
        const chosen = checkboxes.filter(cb => cb.checked).map(cb => cb.value);
        if (countBadge) countBadge.textContent = chosen.length;
        if (batchIdsInput) batchIdsInput.value = chosen.join(',');
        if (batchPrintBtn) batchPrintBtn.disabled = chosen.length === 0;
        if (selectAll) {
            selectAll.checked = checkboxes.length > 0 && chosen.length === checkboxes.length;
            selectAll.indeterminate = chosen.length > 0 && chosen.length < checkboxes.length;
        }
    }

    checkboxes.forEach(cb => cb.addEventListener('change', syncBatchSelection));
    if (selectAll) {
        selectAll.addEventListener('change', function () {
            checkboxes.forEach(cb => { cb.checked = selectAll.checked; });
            syncBatchSelection();
        });
    }
});
</script>
@endpush
