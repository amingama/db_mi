@extends('layouts.app')

@section('title', 'Master Referénsia - ' . $meta['label'])
@section('page_title', 'Master Referénsia Funsionáriu')

@section('content')
<div class="container-fluid px-0">

    <!-- Top Navigation Tabs (15 Field Reference Types) -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white overflow-hidden">
        <div class="card-header bg-white py-3 border-bottom">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div>
                    <h5 class="fw-bold mb-1 text-dark d-flex align-items-center gap-2">
                        <i class="bi bi-sliders text-primary"></i>
                        <span>Tabela Referénsia Funsionáriu</span>
                    </h5>
                    <p class="text-muted small mb-0">
                        Jere valor opsaun sira (dropdown) ne'ebé uza iha formuláriu rejistu no dadus funsionáriu.
                    </p>
                </div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <button type="button" class="btn btn-outline-success px-3 rounded-pill fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalGenerateDefaults">
                        <i class="bi bi-magic me-1"></i>Jera Dadus Padraun
                    </button>
                    <button type="button" class="btn btn-primary px-3 rounded-pill fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalAddItem">
                        <i class="bi bi-plus-circle me-1"></i>Aumenta {{ $meta['label'] }} Foun
                    </button>
                </div>
            </div>
        </div>

        <div class="card-body p-2 p-md-3 bg-light bg-opacity-50">
            <!-- Scrollable / Responsive Pills for 15 Types -->
            <div class="d-flex flex-wrap gap-2 align-items-center">
                @php
                    $num = 1;
                @endphp
                @foreach($tiposMeta as $tKey => $tData)
                    @php
                        $isActive = ($activeTipo === $tKey);
                        $itemCount = $counts[$tKey] ?? 0;
                    @endphp
                    <a href="{{ route('config.referensia.tipo', $tKey) }}" 
                       class="btn btn-sm rounded-pill px-3 py-2 d-inline-flex align-items-center gap-2 text-decoration-none transition-all {{ $isActive ? 'btn-primary text-white shadow-sm fw-bold' : 'btn-white bg-white text-dark border' }}"
                       style="font-size: 0.82rem;">
                        <i class="bi {{ $tData['icon'] }} {{ $isActive ? 'text-warning' : 'text-primary' }}"></i>
                        <span>{{ $num++ }}. {{ $tData['label'] }}</span>
                        <span class="badge rounded-pill {{ $isActive ? 'bg-white text-primary' : 'bg-secondary bg-opacity-10 text-secondary' }} border" style="font-size: 0.7rem;">
                            {{ $itemCount }}
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Flash Alerts -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm rounded-3 py-2 px-3 mb-3 border-0" role="alert">
            <i class="bi bi-check-circle-fill me-2 text-success"></i>{{ session('success') }}
            <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm rounded-3 py-2 px-3 mb-3 border-0" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2 text-danger"></i>{{ session('error') }}
            <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm rounded-3 py-2 px-3 mb-3 border-0" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2 text-danger"></i>Favor verifika erru iha formuláriu:
            <ul class="mb-0 mt-1 small">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Main Table Card for Active Type -->
    <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
        
        <!-- Active Type Header with Search & Filter -->
        <div class="card-header bg-white py-3 border-bottom">
            <div class="row g-2 align-items-center justify-content-between">
                
                <div class="col-12 col-lg-5">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                            <i class="bi {{ $meta['icon'] }} fs-4"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0 text-dark">{{ $meta['label'] }}</h5>
                            <small class="text-muted">{{ $meta['sub'] }} &bull; Totál: <strong>{{ $records->total() }}</strong> rejistu</small>
                        </div>
                    </div>
                </div>

                <!-- Search and Status Filter Form -->
                <div class="col-12 col-lg-7">
                    <form action="{{ route('config.referensia.tipo', $activeTipo) }}" method="GET" class="row g-2 justify-content-lg-end">
                        <div class="col-12 col-sm-4 col-md-3">
                            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="">-- Status Hotu --</option>
                                <option value="Ativu" {{ $statusFilter === 'Ativu' ? 'selected' : '' }}>Ativu</option>
                                <option value="Inativu" {{ $statusFilter === 'Inativu' ? 'selected' : '' }}>Inativu</option>
                            </select>
                        </div>
                        <div class="col-12 col-sm-8 col-md-6">
                            <div class="input-group input-group-sm">
                                <input type="text" name="search" class="form-control" placeholder="Buka valor, kódigu..." value="{{ $search }}">
                                @if(!empty($search) || !empty($statusFilter))
                                    <a href="{{ route('config.referensia.tipo', $activeTipo) }}" class="btn btn-outline-secondary" title="Hamoos Filtru">
                                        <i class="bi bi-x"></i>
                                    </a>
                                @endif
                                <button class="btn btn-primary" type="submit">
                                    <i class="bi bi-search"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>

        <!-- Table Content -->
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-uppercase small text-muted">
                    <tr>
                        <th style="width: 60px;" class="text-center">#</th>
                        @if($activeTipo === 'tabela_salario')
                            <th style="width: 140px;">Grau</th>
                            <th style="width: 130px;">Eskalaun</th>
                            <th style="width: 170px;">Saláriu Baze ($)</th>
                        @else
                            <th>Valor / Naran Referénsia</th>
                            @if(!empty($meta['has_dolar']))
                                <th style="width: 170px;">{{ $activeTipo === 'tabela_transporte' ? 'Subsídiu Transporte ($)' : 'Valor Vencimentu ($)' }}</th>
                            @else
                                <th style="width: 140px;">Kódigu</th>
                            @endif
                        @endif
                        <th>Deskrisaun / Detallu</th>
                        <th style="width: 90px;" class="text-center">Ordem</th>
                        <th style="width: 110px;" class="text-center">Status</th>
                        <th style="width: 140px;" class="text-end pe-3">Asaun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $index => $row)
                        <tr>
                            <td class="text-center text-muted small">
                                {{ $records->firstItem() + $index }}
                            </td>
                            @if($activeTipo === 'tabela_salario')
                                <td>
                                    <span class="badge bg-warning text-dark px-2 py-1 fw-bold fs-6">
                                        Grau {{ $row->grau ?: (is_array(explode('-', $row->codigo)) ? explode('-', $row->codigo)[0] : 'A') }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-info text-dark font-monospace px-2 py-1 fs-6">
                                        {{ $row->escalao ?: '-' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle fs-6 font-monospace px-2 py-1">
                                        <i class="bi bi-currency-dollar"></i>{{ number_format((float)($row->valor_dolar ?? 0), 2) }}
                                    </span>
                                </td>
                            @else
                                <td>
                                    <strong class="text-dark fs-6">{{ $row->valor }}</strong>
                                    <div class="text-muted small" style="font-size: 0.72rem;">
                                        Kampu formuláriu: <code>{{ $meta['field_name'] }}</code>
                                    </div>
                                </td>
                                @if(!empty($meta['has_dolar']))
                                    <td>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle fs-6 font-monospace px-2 py-1">
                                            <i class="bi bi-currency-dollar"></i>{{ number_format((float)($row->valor_dolar ?? ($row->codigo ?? 0)), 2) }}
                                        </span>
                                    </td>
                                @else
                                    <td>
                                        @if(!empty($row->codigo))
                                            <span class="badge bg-light text-primary border font-monospace">
                                                {{ $row->codigo }}
                                            </span>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>
                                @endif
                            @endif
                            <td>
                                <span class="text-secondary small">
                                    {{ $row->descricao ?: '-' }}
                                </span>
                            </td>
                            <td class="text-center small text-muted">
                                {{ $row->ordem }}
                            </td>
                            <td class="text-center">
                                <form action="{{ route('config.referensia.toggle', $row->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm border-0 p-0" title="Klik atu troka status">
                                        @if($row->status === 'Ativu')
                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                                <i class="bi bi-check-circle-fill me-1"></i>Ativu
                                            </span>
                                        @else
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">
                                                <i class="bi bi-x-circle-fill me-1"></i>Inativu
                                            </span>
                                        @endif
                                    </button>
                                </form>
                            </td>
                            <td class="text-end pe-3">
                                <div class="btn-group btn-group-sm">
                                    <!-- Edit Button -->
                                    <button type="button" 
                                            class="btn btn-outline-primary" 
                                            title="Edita" 
                                            onclick='openEditModal(@json($row))'>
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <!-- Delete Button -->
                                    <button type="button" 
                                            class="btn btn-outline-danger" 
                                            title="Hamoos" 
                                            onclick='openDeleteModal({{ $row->id }}, @json($row->valor))'>
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="bi {{ $meta['icon'] }} fs-1 text-secondary opacity-50 d-block mb-2"></i>
                                    <p class="mb-1 fw-bold">Seidauk iha dadus ba {{ $meta['label'] }}.</p>
                                    <small>Klik botãun "Aumenta {{ $meta['label'] }} Foun" iha leten atu hatama dadus foun.</small>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Footer -->
        @if($records->hasPages())
            <div class="card-footer bg-white py-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                <small class="text-muted">
                    Hatudu {{ $records->firstItem() }} to'o {{ $records->lastItem() }} husi {{ $records->total() }} rejistu
                </small>
                <div>
                    {{ $records->links() }}
                </div>
            </div>
        @endif

    </div>

</div>

<!-- ============================================================ -->
<!-- MODAL AUMENTA ITEM FOUN                                       -->
<!-- ============================================================ -->
<div class="modal fade" id="modalAddItem" tabindex="-1" aria-labelledby="modalAddItemLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-primary text-white">
                <h6 class="modal-title fw-bold" id="modalAddItemLabel">
                    <i class="bi {{ $meta['icon'] }} me-2"></i>Aumenta {{ $meta['label'] }} Foun
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('config.referensia.store') }}" method="POST">
                @csrf
                <input type="hidden" name="tipo" value="{{ $activeTipo }}">

                <div class="modal-body p-4">
                    @if($activeTipo === 'tabela_salario')
                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark">Grau Salariál <span class="text-danger">*</span></label>
                                <select name="grau" class="form-select" required>
                                    <option value="">-- Hili Grau --</option>
                                    <option value="A">Grau A (Técnico Superior)</option>
                                    <option value="B">Grau B (Técnico Superior)</option>
                                    <option value="C">Grau C (Técnico Profesional)</option>
                                    <option value="D">Grau D (Técnico Profesional)</option>
                                    <option value="E">Grau E (Técnico Administrativu)</option>
                                    <option value="F">Grau F (Assistente)</option>
                                    <option value="G">Grau G (Assistente)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark">Eskalaun <span class="text-danger">*</span></label>
                                <input type="text" name="escalao" class="form-control" placeholder="Ez: 1°, 2°, 3°..." required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-success">
                                <i class="bi bi-currency-dollar me-1"></i>Saláriu Baze ($) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-success text-white fw-bold">$</span>
                                <input type="number" step="0.01" min="0" name="valor_dolar" class="form-control" placeholder="Ez: 571.00" required>
                            </div>
                            <div class="form-text small">Valor saláriu baze mensual ne'ebé sei kalkula ba <code>Total Vencimentu por Mês ($)</code>.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-dark">Valor / Naran Identifikadór (Opsionál)</label>
                            <input type="text" name="valor" class="form-control" placeholder="Ez: Grau A - Eskalaun 1° (Se mamuk, jera auto)">
                        </div>
                    @else
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-dark">
                                Valor / Naran Referénsia <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="valor" class="form-control" placeholder="{{ $activeTipo === 'tabela_transporte' ? 'Ez: Diretor Geral, Diretor Nasional...' : 'Ez: ' . $meta['label'] . ' foun' }}" required autofocus>
                            <div class="form-text small">Naran ne'ebé sei mosu iha lista dropdown formuláriu.</div>
                        </div>

                        @if(!empty($meta['has_dolar']))
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-success">
                                    <i class="bi bi-currency-dollar me-1"></i>{{ $activeTipo === 'tabela_transporte' ? 'Valor Subsídiu Transporte ($)' : 'Valor Vencimentu ba Kargu ($)' }} <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-success text-white fw-bold">$</span>
                                    <input type="number" step="0.01" min="0" name="valor_dolar" class="form-control" placeholder="{{ $activeTipo === 'tabela_transporte' ? 'Ez: 150.00' : 'Ez: 1261.00' }}" required>
                                </div>
                                <div class="form-text small">Valor osan ne'ebé sei aumenta ba <code>Total Vencimentu por Mês ($)</code>.</div>
                            </div>
                        @endif
                    @endif

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark">Kódigu (Opsionál)</label>
                            <input type="text" name="codigo" class="form-control" placeholder="{{ !empty($meta['has_dolar']) ? 'Ez: 1261' : 'Ez: COD-01' }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark">Ordem / Pozisaun</label>
                            <input type="number" name="ordem" class="form-control" value="0" min="0">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Deskrisaun / Observasaun</label>
                        <textarea name="descricao" class="form-control" rows="2" placeholder="Deskrisaun badak kona-ba referénsia ne'e"></textarea>
                    </div>

                    <div class="mb-0">
                        <label class="form-label small fw-bold text-dark">Status</label>
                        <select name="status" class="form-select">
                            <option value="Ativu" selected>Ativu (Mosu iha Dropdown)</option>
                            <option value="Inativu">Inativu (Subar husi Dropdown)</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer bg-light border-top py-2 px-4">
                    <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">
                        <i class="bi bi-save me-1"></i>Rai Dadus
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- MODAL EDITA ITEM                                             -->
<!-- ============================================================ -->
<div class="modal fade" id="modalEditItem" tabindex="-1" aria-labelledby="modalEditItemLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-warning text-dark">
                <h6 class="modal-title fw-bold" id="modalEditItemLabel">
                    <i class="bi bi-pencil-square me-2"></i>Edita Referénsia - {{ $meta['label'] }}
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditItem" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-body p-4">
                    @if($activeTipo === 'tabela_salario')
                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark">Grau Salariál <span class="text-danger">*</span></label>
                                <select name="grau" id="edit_grau" class="form-select" required>
                                    <option value="">-- Hili Grau --</option>
                                    <option value="A">Grau A (Técnico Superior)</option>
                                    <option value="B">Grau B (Técnico Superior)</option>
                                    <option value="C">Grau C (Técnico Profesional)</option>
                                    <option value="D">Grau D (Técnico Profesional)</option>
                                    <option value="E">Grau E (Técnico Administrativu)</option>
                                    <option value="F">Grau F (Assistente)</option>
                                    <option value="G">Grau G (Assistente)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark">Eskalaun <span class="text-danger">*</span></label>
                                <input type="text" name="escalao" id="edit_escalao" class="form-control" placeholder="Ez: 1°, 2°, 3°..." required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-success">
                                <i class="bi bi-currency-dollar me-1"></i>Saláriu Baze ($) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-success text-white fw-bold">$</span>
                                <input type="number" step="0.01" min="0" name="valor_dolar" id="edit_valor_dolar" class="form-control" placeholder="Ez: 571.00" required>
                            </div>
                            <div class="form-text small">Valor saláriu baze mensual ne'ebé sei kalkula ba <code>Total Vencimentu por Mês ($)</code>.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-dark">Valor / Naran Identifikadór</label>
                            <input type="text" name="valor" id="edit_valor" class="form-control">
                        </div>
                    @else
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-dark">
                                Valor / Naran Referénsia <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="valor" id="edit_valor" class="form-control" required autofocus>
                        </div>

                        @if(!empty($meta['has_dolar']))
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-success">
                                    <i class="bi bi-currency-dollar me-1"></i>{{ $activeTipo === 'tabela_transporte' ? 'Valor Subsídiu Transporte ($)' : 'Valor Vencimentu ba Kargu ($)' }} <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-success text-white fw-bold">$</span>
                                    <input type="number" step="0.01" min="0" name="valor_dolar" id="edit_valor_dolar" class="form-control" placeholder="{{ $activeTipo === 'tabela_transporte' ? 'Ez: 150.00' : 'Ez: 1261.00' }}">
                                </div>
                                <div class="form-text small">Valor osan ne'ebé sei aumenta ba <code>Total Vencimentu por Mês ($)</code>.</div>
                            </div>
                        @endif
                    @endif

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark">Kódigu (Opsionál)</label>
                            <input type="text" name="codigo" id="edit_codigo" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark">Ordem / Pozisaun</label>
                            <input type="number" name="ordem" id="edit_ordem" class="form-control" min="0">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Deskrisaun / Observasaun</label>
                        <textarea name="descricao" id="edit_descricao" class="form-control" rows="2"></textarea>
                    </div>

                    <div class="mb-0">
                        <label class="form-label small fw-bold text-dark">Status</label>
                        <select name="status" id="edit_status" class="form-select">
                            <option value="Ativu">Ativu (Mosu iha Dropdown)</option>
                            <option value="Inativu">Inativu (Subar husi Dropdown)</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer bg-light border-top py-2 px-4">
                    <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-warning rounded-pill px-4 fw-semibold text-dark">
                        <i class="bi bi-check-circle me-1"></i>Atualiza Dadus
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- MODAL DELETE ITEM                                            -->
<!-- ============================================================ -->
<div class="modal fade" id="modalDeleteItem" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-body p-4 text-center">
                <div class="text-danger mb-3">
                    <i class="bi bi-exclamation-triangle-fill" style="font-size: 3rem;"></i>
                </div>
                <h6 class="fw-bold text-dark mb-2">Konfirma Hamoos?</h6>
                <p class="text-muted small mb-3">
                    Ita certu hakarak hamoos item: <br>
                    <strong class="text-danger" id="delete_item_name"></strong>?
                </p>
                <form id="formDeleteItem" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-sm btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Kansela</button>
                        <button type="submit" class="btn btn-sm btn-danger rounded-pill px-4 fw-bold">Hamoos</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- MODAL JERA DADUS PADRAUN (GENERATION FORM)                   -->
<!-- ============================================================ -->
<div class="modal fade" id="modalGenerateDefaults" tabindex="-1" aria-labelledby="modalGenerateLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-success text-white">
                <h6 class="modal-title fw-bold" id="modalGenerateLabel">
                    <i class="bi bi-magic me-2"></i>Jera / Sinkroniza Dadus Padraun Formuláriu
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('config.referensia.generate', $activeTipo) }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="d-flex align-items-center gap-3 mb-3 p-3 bg-light rounded-3 border">
                        <div class="bg-success bg-opacity-10 text-success rounded-3 p-2 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="bi {{ $meta['icon'] }} fs-3"></i>
                        </div>
                        <div>
                            <strong class="d-block text-dark">{{ $meta['label'] }}</strong>
                            <small class="text-muted">Kampu formuláriu prinsipál: <code>{{ $meta['field_name'] }}</code></small>
                        </div>
                    </div>

                    <p class="small text-secondary mb-3">
                        Asaun ne'e sei jera no sinkroniza automatikamente dadus referénsia padraun tuir opsaun ne'ebé uza iha formuláriu prinsipál funsionáriu (inklui kódigu no deskrisaun kompletu).
                    </p>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark mb-2">Hili Alvu Sinkronizasaun (Target Generation):</label>
                        <div class="list-group">
                            <label class="list-group-item d-flex gap-2 align-items-center rounded-3 mb-2 border p-2">
                                <input class="form-check-input flex-shrink-0 mt-0" type="radio" name="target_tipo" value="{{ $activeTipo }}" checked>
                                <span>
                                    <strong class="d-block text-dark" style="font-size: 0.88rem;">Jera de'it ba {{ $meta['label'] }}</strong>
                                    <small class="text-muted" style="font-size: 0.76rem;">Sinkroniza opsaun padraun ba kategoria ativa ne'e de'it.</small>
                                </span>
                            </label>
                            
                            <label class="list-group-item d-flex gap-2 align-items-center rounded-3 mb-2 border p-2">
                                <input class="form-check-input flex-shrink-0 mt-0" type="radio" name="target_tipo" value="key_three">
                                <span>
                                    <strong class="d-block text-dark" style="font-size: 0.88rem;">Jera ba Kampu Prinsipál 3 (Jéneru, Nasionálidade, Estadu Sivíl)</strong>
                                    <small class="text-muted" style="font-size: 0.76rem;">Sinkroniza hotu fiel 3 xave ne'ebé uza beibeik iha formuláriu.</small>
                                </span>
                            </label>

                            <label class="list-group-item d-flex gap-2 align-items-center rounded-3 border p-2">
                                <input class="form-check-input flex-shrink-0 mt-0" type="radio" name="target_tipo" value="all">
                                <span>
                                    <strong class="d-block text-dark" style="font-size: 0.88rem;">Jera ba Tipu Hotu ({{ count($tiposMeta) }})</strong>
                                    <small class="text-muted" style="font-size: 0.76rem;">Sinkroniza kategoria referénsia {{ count($tiposMeta) }} hotu ba padraun ofisiál.</small>
                                </span>
                            </label>
                        </div>
                    </div>

                    <div class="alert alert-info py-2 px-3 small border-0 rounded-3 mb-0">
                        <i class="bi bi-info-circle-fill me-1"></i>
                        Dadus ne'ebé eziste ona sei la lakon, maibé sei kompleta kódigu no deskrisaun tuir padraun.
                    </div>
                </div>

                <div class="modal-footer bg-light px-4 py-2">
                    <button type="button" class="btn btn-outline-secondary px-3" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-success px-4 fw-semibold shadow-sm">
                        <i class="bi bi-lightning-charge-fill me-1"></i>Jera Agora
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openEditModal(item) {
        document.getElementById('edit_valor').value = item.valor || '';
        document.getElementById('edit_codigo').value = item.codigo || '';
        document.getElementById('edit_ordem').value = item.ordem ?? 0;
        document.getElementById('edit_descricao').value = item.descricao || '';
        document.getElementById('edit_status').value = item.status || 'Ativu';

        const grauInput = document.getElementById('edit_grau');
        if (grauInput) {
            grauInput.value = item.grau || '';
        }

        const escalaoInput = document.getElementById('edit_escalao');
        if (escalaoInput) {
            escalaoInput.value = item.escalao || '';
        }

        const dolarInput = document.getElementById('edit_valor_dolar');
        if (dolarInput) {
            dolarInput.value = item.valor_dolar != null ? item.valor_dolar : (item.codigo || 0);
        }

        const form = document.getElementById('formEditItem');
        form.action = "{{ url('configurasaun/referensia') }}/" + item.id;

        const modal = new bootstrap.Modal(document.getElementById('modalEditItem'));
        modal.show();
    }

    function openDeleteModal(id, valor) {
        document.getElementById('delete_item_name').innerText = valor;
        const form = document.getElementById('formDeleteItem');
        form.action = "{{ url('configurasaun/referensia') }}/" + id;

        const modal = new bootstrap.Modal(document.getElementById('modalDeleteItem'));
        modal.show();
    }
</script>
@endsection
