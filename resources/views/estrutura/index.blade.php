@extends('layouts.app')

@section('title', 'Estrutura Organizasaun - Dynamic Org Chart')
@section('page_title', 'Estrutura Organizasaun')

@section('content')
<div class="container-fluid px-0">

    <!-- Header & Summary Statistics -->
    <div class="card border-0 shadow-sm rounded-3 bg-white mb-3">
        <div class="card-body p-3 p-md-4">
            <div class="row align-items-center g-3">
                <div class="col-12 col-lg-7">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="badge bg-primary bg-opacity-10 text-primary px-2 py-1 fs-6 border border-primary">
                            <i class="bi bi-diagram-3-fill me-1"></i>Organizational Chart Dinámiku
                        </span>
                        <span class="badge bg-light text-secondary border">
                            <i class="bi bi-clock-history me-1"></i>Atualiza: {{ $treeData['updated_at'] }}
                        </span>
                    </div>
                    <h4 class="fw-bold text-dark mb-1">Estrutura Jerárkika Ministériu do Interior</h4>
                    <p class="text-muted small mb-0">
                        Bagan estruturál hierarki organizasaun foti diretamente husi baze de dadus (6 Nivel: Diretor Geral &rarr; Diretor Nacional &rarr; Departamentu &rarr; Xefe Dept. &rarr; Xefe Seksão &rarr; Staf).
                    </p>
                </div>
                <div class="col-12 col-lg-5">
                    <div class="row g-2 text-center">
                        <div class="col">
                            <div class="p-2 rounded bg-light border">
                                <div class="fs-6 fw-bold text-primary">{{ $totalGerais }}</div>
                                <div class="text-muted" style="font-size: 0.68rem;">Dir. Jerál</div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="p-2 rounded bg-light border">
                                <div class="fs-6 fw-bold text-info">{{ $totalNacionais }}</div>
                                <div class="text-muted" style="font-size: 0.68rem;">Dir. Nasionál</div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="p-2 rounded bg-light border">
                                <div class="fs-6 fw-bold text-success">{{ $totalDepartamentus }}</div>
                                <div class="text-muted" style="font-size: 0.68rem;">Dept.</div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="p-2 rounded bg-light border">
                                <div class="fs-6 fw-bold text-purple" style="color: #7c3aed;">{{ $totalSeccaos ?? 0 }}</div>
                                <div class="text-muted" style="font-size: 0.68rem;">Secção</div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="p-2 rounded bg-light border">
                                <div class="fs-6 fw-bold text-danger">{{ $totalFuncionarios }}</div>
                                <div class="text-muted" style="font-size: 0.68rem;">Funsionáriu</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Controls & Toolbar -->
    <div class="card border-0 shadow-sm rounded-3 bg-white mb-4 sticky-top shadow-sm" style="top: 70px; z-index: 1020;">
        <div class="card-body p-3">
            <div class="row g-2 align-items-center justify-content-between">
                
                <!-- Live Search Box -->
                <div class="col-12 col-md-4 col-lg-3">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" id="chartSearchInput" class="form-control border-start-0" placeholder="Buka funsionáriu, kargu, ID..." onkeyup="handleLiveSearch(this.value)">
                        <button class="btn btn-outline-secondary" type="button" onclick="clearSearch()" title="Hamoos buka">
                            <i class="bi bi-x"></i>
                        </button>
                    </div>
                </div>

                <!-- Unit Filters -->
                <div class="col-12 col-md-8 col-lg-5">
                    <div class="row g-1">
                        <div class="col-6">
                            <select id="filterDgSelect" class="form-select form-select-sm" onchange="applyFilters()">
                                <option value="">-- Diresaun Jerál Hotu --</option>
                                @foreach($diresoensGerais as $dg)
                                    <option value="{{ $dg->id }}">{{ $dg->codigo ? '['.$dg->codigo.'] ' : '' }}{{ $dg->naran }}</option>
                                @endforeach
                                <option value="unattached_ministry">Gabinete & Órgaun Autónomu</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <select id="filterDnSelect" class="form-select form-select-sm" onchange="applyFilters()">
                                <option value="">-- Diresaun Nasionál Hotu --</option>
                                @foreach($diresoensNacionais as $dn)
                                    <option value="{{ $dn->id }}" data-dg="{{ $dn->diresaun_geral_id }}">{{ $dn->codigo ? '['.$dn->codigo.'] ' : '' }}{{ $dn->naran }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Interactive Toolbar Buttons -->
                <div class="col-12 col-lg-4 text-lg-end d-flex flex-wrap gap-1 justify-content-start justify-content-lg-end">
                    <div class="btn-group btn-group-sm">
                        <button type="button" class="btn btn-outline-primary active" id="btnViewTree" onclick="switchView('tree')" title="Visualizasaun Bagan Pohon">
                            <i class="bi bi-diagram-3 me-1"></i>Bagan
                        </button>
                        <button type="button" class="btn btn-outline-primary" id="btnViewList" onclick="switchView('list')" title="Visualizasaun Lista Diretóriu">
                            <i class="bi bi-list-ul me-1"></i>Lista
                        </button>
                    </div>

                    <div class="btn-group btn-group-sm">
                        <button type="button" class="btn btn-light border text-dark" onclick="expandAll()" title="Loke Hotu">
                            <i class="bi bi-arrows-expand text-primary"></i>
                        </button>
                        <button type="button" class="btn btn-light border text-dark" onclick="collapseAll()" title="Taka Hotu">
                            <i class="bi bi-arrows-collapse text-secondary"></i>
                        </button>
                    </div>

                    <div class="btn-group btn-group-sm" id="zoomGroup">
                        <button type="button" class="btn btn-light border" onclick="zoomIn()" title="Zoom In (+)"><i class="bi bi-zoom-in"></i></button>
                        <button type="button" class="btn btn-light border" onclick="zoomReset()" title="Reset Zoom">100%</button>
                        <button type="button" class="btn btn-light border" onclick="zoomOut()" title="Zoom Out (-)"><i class="bi bi-zoom-out"></i></button>
                    </div>

                    <button type="button" class="btn btn-sm btn-light border" onclick="toggleFullscreen()" title="Full Screen">
                        <i class="bi bi-fullscreen" id="fsIcon"></i>
                    </button>

                    <div class="dropdown d-inline-block">
                        <button class="btn btn-sm btn-primary dropdown-toggle shadow-sm" type="button" data-bs-toggle="dropdown">
                            <i class="bi bi-download me-1"></i>Esporta
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                            <li>
                                <a class="dropdown-item" href="{{ route('estrutura.print') }}" target="_blank">
                                    <i class="bi bi-printer-fill text-danger me-2"></i>Imprime / PDF (A4 Landscape)
                                </a>
                            </li>
                            <li>
                                <button class="dropdown-item" onclick="exportToImage()">
                                    <i class="bi bi-file-earmark-image-fill text-success me-2"></i>Esporta ba Imaxen (PNG)
                                </button>
                            </li>
                        </ul>
                    </div>
                </div>

            </div>

            <!-- Search Status Pill -->
            <div id="searchStatusAlert" class="alert alert-info py-1 px-3 mt-2 mb-0 small d-none d-flex justify-content-between align-items-center">
                <span id="searchResultText">Buka...</span>
                <button type="button" class="btn btn-sm btn-link text-info p-0 text-decoration-none" onclick="clearSearch()">Hamoos</button>
            </div>
        </div>
    </div>

    <!-- Main Chart Viewport -->
    <div id="chartContainerCard" class="card border-0 shadow-sm rounded-3 bg-white mb-4 overflow-hidden position-relative" style="min-height: 650px;">
        
        <!-- Legend Indicator Bar -->
        <div class="p-2 px-3 bg-light border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2" style="font-size: 0.78rem;">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="fw-bold text-dark me-1"><i class="bi bi-info-circle me-1"></i>Legenda Nivel:</span>
                <span class="badge bg-primary px-2 py-1"><i class="bi bi-circle-fill me-1" style="font-size: 6px; color: #fed100;"></i>Level 1: Diretór Jerál / Gabinete</span>
                <span class="badge bg-info text-dark px-2 py-1"><i class="bi bi-circle-fill me-1" style="font-size: 6px;"></i>Level 2: Diretór Nasionál</span>
                <span class="badge bg-secondary px-2 py-1"><i class="bi bi-circle-fill me-1" style="font-size: 6px;"></i>Level 3: Departamentu</span>
                <span class="badge text-white px-2 py-1" style="background-color: #7c3aed;"><i class="bi bi-circle-fill me-1" style="font-size: 6px;"></i>Level 4: Secção</span>
                <span class="badge bg-warning text-dark px-2 py-1"><i class="bi bi-circle-fill me-1" style="font-size: 6px;"></i>Xefe Dept.</span>
                <span class="badge text-white px-2 py-1" style="background-color: #6366f1;"><i class="bi bi-circle-fill me-1" style="font-size: 6px;"></i>Xefe Seksão</span>
                <span class="badge bg-light text-secondary border px-2 py-1"><i class="bi bi-circle-fill me-1" style="font-size: 6px; color: #059669;"></i>Staf / Funcionáriu</span>
            </div>
            <div class="text-muted d-none d-md-block">
                <i class="bi bi-arrows-move me-1"></i>Uza mouse atu hakat (drag/pan) ka zoom (+/-)
            </div>
        </div>

        <!-- 1. TREE VIEW CONTAINER -->
        <div id="treeViewport" class="tree-viewport position-relative p-4" style="overflow: auto; cursor: grab; user-select: none;">
            <div id="treeCanvas" class="tree-canvas" style="transform-origin: top center; transition: transform 0.2s ease-out; min-width: 100%;">
                
                <!-- Root Ministry Badge -->
                <div class="text-center mb-4">
                    <div class="d-inline-flex flex-column align-items-center p-3 rounded-4 shadow-sm text-white" 
                         style="background: linear-gradient(135deg, #072542 0%, #0b3c68 100%); border: 2px solid #fed100; min-width: 320px;">
                        <img src="{{ asset('images/logo_rdtl.png') }}" alt="RDTL" style="width: 50px; height: 50px; object-fit: contain; background: white; border-radius: 50%; padding: 3px;" class="mb-2 shadow-sm">
                        <div class="text-uppercase fw-bold tracking-wider" style="font-size: 0.95rem; letter-spacing: 0.5px;">MINISTÉRIO DO INTERIOR</div>
                        <small class="text-warning fw-semibold" style="font-size: 0.78rem;">República Democrática de Timor-Leste</small>
                        <span class="badge bg-warning text-dark mt-2 px-3 py-1 font-monospace">Totál Funsionáriu: {{ $totalFuncionarios }}</span>
                    </div>
                    <div class="ministry-trunk-line"></div>
                </div>

                <!-- Forest of Diresaun Jerál / Gabinete (Level 1) -->
                <div class="d-flex flex-nowrap justify-content-center gap-4 align-items-start px-3" id="treeForest">
                    @foreach($treeData['nodes'] as $dg)
                        @include('estrutura.partials.dg_tree_node', ['dg' => $dg])
                    @endforeach
                </div>

            </div>
        </div>

        <!-- 2. DIRECTORY LIST VIEW CONTAINER (Hidden by default, switched via toolbar) -->
        <div id="listViewContainer" class="p-4 d-none" style="max-height: 800px; overflow-y: auto;">
            <div class="row g-4">
                @foreach($treeData['nodes'] as $dg)
                    <div class="col-12 dg-list-item" data-dg-id="{{ $dg['id'] }}">
                        <div class="card border-0 shadow-sm rounded-3">
                            <div class="card-header text-white p-3 d-flex justify-content-between align-items-center" 
                                 style="background: linear-gradient(135deg, #072542 0%, #0b3c68 100%); border-bottom: 3px solid #fed100;">
                                <div>
                                    <span class="badge bg-warning text-dark me-2 font-monospace">{{ $dg['codigo'] }}</span>
                                    <h5 class="fw-bold mb-0 d-inline">{{ $dg['naran'] }}</h5>
                                </div>
                                <span class="badge bg-light text-dark">{{ $dg['total_funcionarios'] }} Funsionáriu</span>
                            </div>
                            <div class="card-body p-3 bg-light">
                                @if($dg['leader'])
                                    <div class="alert bg-white border d-flex align-items-center gap-3 p-3 mb-3 shadow-sm rounded-3">
                                        <div class="flex-shrink-0">
                                            @if($dg['leader']['fotografia'])
                                                <img src="{{ $dg['leader']['fotografia'] }}" class="rounded-circle object-fit-cover border border-warning border-2" style="width: 52px; height: 52px;">
                                            @else
                                                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold" style="width: 52px; height: 52px;">
                                                    {{ $dg['leader']['initials'] }}
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <span class="badge bg-warning text-dark mb-1">NIVEL 1: {{ $dg['leader']['role_label'] }}</span>
                                            <h6 class="fw-bold mb-0 text-dark">{{ $dg['leader']['naran_formatadu'] }}</h6>
                                            <small class="text-muted font-monospace">ID: {{ $dg['leader']['numero_id'] }} | {{ $dg['leader']['cargo'] }}</small>
                                        </div>
                                        <a href="{{ $dg['leader']['profile_url'] }}" class="btn btn-sm btn-outline-primary ms-auto" target="_blank">
                                            <i class="bi bi-person-fill"></i> Perfil
                                        </a>
                                    </div>
                                @endif

                                <!-- Sub Directorates -->
                                <div class="row g-3">
                                    @foreach($dg['diresoens_nacionais'] as $dn)
                                        <div class="col-12 col-xl-6 dn-list-item" data-dn-id="{{ $dn['id'] }}">
                                            <div class="card border-0 shadow-sm rounded-3 h-100 bg-white">
                                                <div class="card-header bg-primary text-white p-2 px-3 d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <span class="badge bg-white text-primary me-1">{{ $dn['codigo'] }}</span>
                                                        <strong style="font-size: 0.9rem;">{{ $dn['naran'] }}</strong>
                                                    </div>
                                                    <span class="badge bg-white bg-opacity-25">{{ $dn['total_funcionarios'] }} Ema</span>
                                                </div>
                                                <div class="card-body p-3">
                                                    @if($dn['leader'])
                                                        <div class="d-flex align-items-center gap-2 p-2 rounded bg-light border mb-2">
                                                            <div class="rounded-circle bg-info text-white d-flex align-items-center justify-content-center fw-bold" style="width: 38px; height: 38px; font-size: 0.8rem;">
                                                                {{ $dn['leader']['initials'] }}
                                                            </div>
                                                            <div class="flex-grow-1 text-truncate">
                                                                <small class="text-primary fw-bold d-block">Diretór Nasionál</small>
                                                                <span class="fw-semibold text-dark text-truncate d-block" style="font-size: 0.85rem;">{{ $dn['leader']['naran_formatadu'] }}</span>
                                                            </div>
                                                            <a href="{{ $dn['leader']['profile_url'] }}" class="btn btn-xs btn-outline-secondary" target="_blank"><i class="bi bi-box-arrow-up-right"></i></a>
                                                        </div>
                                                    @endif

                                                    <!-- Departments Accordion in List View -->
                                                    <div class="accordion accordion-flush mt-2" id="accDn_{{ $dn['id'] }}">
                                                        @foreach($dn['departamentus'] as $dep)
                                                            <div class="accordion-item border rounded mb-1">
                                                                <h2 class="accordion-header">
                                                                    <button class="accordion-button collapsed py-2 px-3 small" type="button" data-bs-toggle="collapse" data-bs-target="#accDepCollapse_{{ $dep['id'] }}">
                                                                        <i class="bi bi-diagram-2 text-teal me-2"></i>
                                                                        <span class="fw-semibold me-auto">{{ $dep['naran'] }}</span>
                                                                        <span class="badge bg-light text-secondary border me-2">{{ $dep['total_funcionarios'] }}</span>
                                                                    </button>
                                                                </h2>
                                                                <div id="accDepCollapse_{{ $dep['id'] }}" class="accordion-collapse collapse" data-bs-parent="#accDn_{{ $dn['id'] }}">
                                                                    <div class="accordion-body p-2 bg-light">
                                                                        <!-- Xefes Dept -->
                                                                        @foreach($dep['xefes_departamentu'] as $xd)
                                                                            <div class="p-1 px-2 mb-1 rounded bg-warning bg-opacity-10 border border-warning d-flex align-items-center justify-content-between small">
                                                                                <div>
                                                                                    <span class="badge bg-warning text-dark me-1">Xefe Dept</span>
                                                                                    <strong>{{ $xd['naran_formatadu'] }}</strong> ({{ $xd['cargo'] }})
                                                                                </div>
                                                                                <a href="{{ $xd['profile_url'] }}" target="_blank"><i class="bi bi-person-fill"></i></a>
                                                                            </div>
                                                                        @endforeach

                                                                        <!-- Xefes Seksaun -->
                                                                        @foreach($dep['xefes_seksaun'] as $xs)
                                                                            <div class="p-1 px-2 mb-1 rounded bg-purple bg-opacity-10 border border-purple d-flex align-items-center justify-content-between small" style="border-color: #c4b5fd !important;">
                                                                                <div>
                                                                                    <span class="badge text-white me-1" style="background:#7c3aed;">Xefe Seksão</span>
                                                                                    <strong>{{ $xs['naran_formatadu'] }}</strong> ({{ $xs['cargo'] }})
                                                                                </div>
                                                                                <a href="{{ $xs['profile_url'] }}" target="_blank"><i class="bi bi-person-fill"></i></a>
                                                                            </div>
                                                                        @endforeach

                                                                        <!-- Staf -->
                                                                        @foreach($dep['staf'] as $st)
                                                                            <div class="p-1 px-2 mb-1 rounded bg-white border d-flex align-items-center justify-content-between small">
                                                                                <div>
                                                                                    <i class="bi bi-person text-muted me-1"></i>
                                                                                    {{ $st['naran_formatadu'] }}
                                                                                    <small class="text-muted ms-1">({{ $st['cargo'] }})</small>
                                                                                </div>
                                                                                <a href="{{ $st['profile_url'] }}" target="_blank"><i class="bi bi-arrow-right"></i></a>
                                                                            </div>
                                                                        @endforeach

                                                                        <!-- Secção Sub-items in Directory List -->
                                                                        @if(!empty($dep['seccaos']))
                                                                            <div class="mt-2 pt-2 border-top">
                                                                                <small class="text-purple fw-bold d-block mb-1" style="color: #7c3aed;">
                                                                                    <i class="bi bi-folder2-open me-1"></i>Secção sira ({{ count($dep['seccaos']) }}):
                                                                                </small>
                                                                                @foreach($dep['seccaos'] as $secItem)
                                                                                    <div class="p-2 mb-1 rounded border bg-white" style="border-left: 3px solid #7c3aed !important;">
                                                                                        <div class="d-flex align-items-center justify-content-between">
                                                                                            <span class="fw-semibold small text-dark">
                                                                                                <span class="badge text-white me-1 font-monospace" style="background:#7c3aed; font-size:0.65rem;">{{ $secItem['codigo'] }}</span>
                                                                                                {{ $secItem['naran'] }}
                                                                                            </span>
                                                                                            <span class="badge bg-light text-secondary border" style="font-size:0.65rem;">{{ $secItem['total_funcionarios'] }} Ema</span>
                                                                                        </div>
                                                                                        @if(!empty($secItem['xefes_seksaun']))
                                                                                            <div class="mt-1 ps-2">
                                                                                                @foreach($secItem['xefes_seksaun'] as $xsec)
                                                                                                    <small class="d-block text-muted">
                                                                                                        <span class="badge text-white me-1" style="background:#7c3aed; font-size:0.58rem;">Xefe Secção</span>
                                                                                                        <strong>{{ $xsec['naran_formatadu'] }}</strong>
                                                                                                    </small>
                                                                                                @endforeach
                                                                                            </div>
                                                                                        @endif
                                                                                        @if(!empty($secItem['staf']))
                                                                                            <div class="mt-1 ps-2">
                                                                                                @foreach($secItem['staf'] as $stsec)
                                                                                                    <small class="d-block text-muted" style="font-size:0.7rem;">
                                                                                                        <i class="bi bi-person me-1"></i>{{ $stsec['naran_kompletu'] }} ({{ $stsec['cargo'] }})
                                                                                                    </small>
                                                                                                @endforeach
                                                                                            </div>
                                                                                        @endif
                                                                                    </div>
                                                                                @endforeach
                                                                            </div>
                                                                        @endif

                                                                        @if($dep['total_funcionarios'] === 0)
                                                                            <div class="text-center py-2 text-muted small fst-italic">
                                                                                La iha funsionáriu ne'ebé rejistadu iha departamentu ne'e.
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>

</div>

<!-- Unit Members Modal (Design Matching Image 2) -->
<div class="modal fade" id="unitMembersModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            
            <!-- Modal Header: Blue Gradient with Title, Category, and Close Button -->
            <div class="modal-header text-white p-3 px-4 position-relative" style="background: linear-gradient(135deg, #0b3c68 0%, #1e40af 100%);">
                <div>
                    <h5 class="modal-title fw-bold text-white mb-0" id="unitModalTitle">Unidade Orgánika</h5>
                    <small class="text-white text-opacity-75 fw-semibold d-block mt-1" id="unitModalCategory">Departamentu</small>
                </div>
                <button type="button" class="btn btn-sm text-white rounded-circle p-0" data-bs-dismiss="modal" 
                        style="background: rgba(255,255,255,0.2); width: 34px; height: 34px; display: flex; align-items: center; justify-content: center; position: absolute; right: 18px; top: 18px;" 
                        title="Taka">
                    <i class="bi bi-x-lg fs-6"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-4" style="background-color: #f8fafc;">
                
                <!-- Subheader Bar inside Body: Unit Name on Left, "X user" on Right -->
                <div class="bg-white p-3 px-4 rounded-3 border d-flex flex-wrap justify-content-between align-items-center mb-3 shadow-sm gap-2">
                    <div class="fw-bold text-dark fs-6" id="unitModalBarTitle">
                        Unidade Orgánika
                    </div>
                    <div class="fw-bold text-primary fs-6" id="unitModalUserCount">
                        0 user
                    </div>
                </div>

                <!-- Instant Search Input inside Unit Modal -->
                <div class="mb-3">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" id="unitModalSearchInput" class="form-control border-start-0" placeholder="Buka naran, kargu, ka ID funsionáriu iha lista ne'e..." onkeyup="filterUnitModalMembers(this.value)">
                    </div>
                </div>

                <!-- Members Card Grid (Image 2 style: circular avatar photo, bold full name, role) -->
                <div class="row g-3" id="unitModalGrid">
                    <!-- Populated dynamically via renderUnitModalMembers() -->
                </div>

            </div>

            <div class="modal-footer bg-light p-2 px-4 d-flex justify-content-between">
                <small class="text-muted"><i class="bi bi-info-circle me-1"></i>Hili funsionáriu ida atu haree perfil detalladu.</small>
                <button type="button" class="btn btn-sm btn-secondary px-3" data-bs-dismiss="modal">Taka</button>
            </div>

        </div>
    </div>
</div>

<!-- Employee Detail Modal -->
<div class="modal fade" id="modalEmployeeDetails" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white p-3">
                <h6 class="modal-title fw-bold" id="empModalTitle"><i class="bi bi-person-badge me-2"></i>Detallu Funsionáriu</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <div id="empModalPhotoContainer" class="mb-3 d-flex justify-content-center"></div>
                <h5 class="fw-bold text-dark mb-1" id="empModalName">Naran</h5>
                <p class="text-primary fw-semibold mb-2" id="empModalCargo">Kargu</p>
                <span class="badge bg-light text-dark border px-3 py-1 font-monospace mb-3" id="empModalId">ID: --</span>

                <table class="table table-sm table-bordered text-start small mt-3">
                    <tr>
                        <td class="text-muted fw-bold" style="width: 140px;">Nivel Hierarkia:</td>
                        <td id="empModalLevel"><span class="badge bg-secondary">Level</span></td>
                    </tr>
                    <tr>
                        <td class="text-muted fw-bold">Email:</td>
                        <td id="empModalEmail">-</td>
                    </tr>
                    <tr>
                        <td class="text-muted fw-bold">Telemóvel:</td>
                        <td id="empModalPhone">-</td>
                    </tr>
                    <tr>
                        <td class="text-muted fw-bold">Grau & Eskalaun:</td>
                        <td id="empModalGrau">-</td>
                    </tr>
                </table>
            </div>
            <div class="modal-footer bg-light p-2 px-3 d-flex justify-content-between">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Taka</button>
                <a href="#" id="empModalProfileLink" class="btn btn-sm btn-primary" target="_blank">
                    <i class="bi bi-box-arrow-up-right me-1"></i>Haree Perfil Kompletu
                </a>
            </div>
        </div>
    </div>
</div>

<!-- html2canvas for high quality PNG export -->
<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>

<style>
/* ==========================================================================
   ORGANIZATIONAL CHART CSS STYLES & CONNECTING TREE
   ========================================================================== */
.tree-viewport {
    background-color: #f8fafc;
    background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
    background-size: 20px 20px;
}

.tree-canvas {
    display: inline-block;
    padding-bottom: 50px;
}

/* Connecting trunks */
.ministry-trunk-line {
    width: 2px;
    height: 30px;
    background-color: #0b3c68;
    margin: 0 auto;
}

/* Base Card Styling (Legacy fallback) */
.org-card {
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    transition: all 0.25s ease;
    position: relative;
    user-select: text;
}
.org-card:hover {
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
    transform: translateY(-2px);
}

/* ==========================================================================
   NEW MODERN ORG CHART NODES (Image 1 Style)
   ========================================================================== */
.org-tree-card-wrapper {
    display: inline-flex;
    flex-direction: column;
    align-items: center;
    position: relative;
    user-select: text;
    margin: 0 10px 15px 10px;
}

/* 1. Header Box */
.org-node-header-box {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0, 0, 0, 0.05);
    padding: 10px 16px;
    width: 270px;
    min-height: 56px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    position: relative;
    transition: all 0.2s ease;
    z-index: 2;
}
.org-node-header-box::after {
    content: '';
    position: absolute;
    bottom: -16px;
    left: 50%;
    transform: translateX(-50%);
    width: 2px;
    height: 16px;
    background-color: #b0c4de;
    z-index: 1;
}
.org-node-header-box:hover {
    border-color: #cbd5e1;
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
}
.org-node-category {
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    margin-bottom: 2px;
}
.org-node-title {
    font-size: 12px;
    font-weight: 700;
    color: #0f172a;
    line-height: 1.3;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* 2. Main Leader Card with Overlapping Avatar */
.org-node-main-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    box-shadow: 0 6px 20px rgba(15, 23, 42, 0.07);
    width: 270px;
    padding: 0 16px 16px 16px;
    position: relative;
    margin-top: 16px;
    transition: all 0.25s ease;
}
.org-node-main-card:hover {
    box-shadow: 0 10px 28px rgba(15, 23, 42, 0.12);
    transform: translateY(-2px);
    border-color: #cbd5e1;
}

/* Avatar Circle */
.org-node-avatar-wrapper {
    width: 68px;
    height: 68px;
    border-radius: 50%;
    background: #ffffff;
    padding: 3px;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.12);
    border: 2px solid #ffffff;
    margin: -34px auto 10px auto;
    position: relative;
    z-index: 3;
    transition: transform 0.2s ease;
}
.org-node-avatar-wrapper:hover {
    transform: scale(1.06);
}
.org-node-avatar-img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
    display: block;
}
.org-node-avatar-placeholder {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    background: #e2e8f0;
    color: #94a3b8;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
}

/* Leader Info */
.org-node-body {
    text-align: center;
}
.org-node-name {
    font-size: 12.5px;
    font-weight: 800;
    color: #0f172a;
    letter-spacing: 0.3px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    margin-bottom: 2px;
}
.org-node-role {
    font-size: 11px;
    color: #64748b;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.org-node-subtitle-cat {
    font-size: 10px;
    font-weight: 700;
    color: #1e3a8a;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    margin-top: 1px;
}

/* Pill Button: 👥 X user */
.btn-node-users-pill {
    background: #eff6ff;
    color: #2563eb;
    border: 1px solid #bfdbfe;
    border-radius: 50rem;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 14px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
    box-shadow: 0 1px 3px rgba(37, 99, 235, 0.08);
}
.btn-node-users-pill:hover {
    background: #dbeafe;
    color: #1d4ed8;
    border-color: #93c5fd;
    transform: scale(1.05);
}

/* Unit Members Modal (Image 2 Style) */
.unit-member-card {
    transition: all 0.2s ease;
    border-color: #e2e8f0;
}
.unit-member-card:hover {
    border-color: #93c5fd !important;
    background-color: #f8fafc !important;
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08) !important;
}

/* Level 1: Diresaun Jerál / Gabinete */
.card-level-1 {
    width: 340px;
    background: #ffffff;
    border: 2px solid #0b3c68;
    border-top: 6px solid #072542;
}
.card-level-1-header {
    background: linear-gradient(135deg, #072542 0%, #0b3c68 100%);
    color: #ffffff;
    border-top-left-radius: 6px;
    border-top-right-radius: 6px;
}

/* Level 2: Diresaun Nasionál */
.card-level-2 {
    width: 310px;
    background: #ffffff;
    border: 2px solid #0284c7;
    border-top: 5px solid #0369a1;
}
.card-level-2-header {
    background: linear-gradient(135deg, #0369a1 0%, #0284c7 100%);
    color: #ffffff;
    border-top-left-radius: 6px;
    border-top-right-radius: 6px;
}

/* Level 3: Departamentu */
.card-level-3 {
    width: 280px;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    border-top: 4px solid #0d9488;
}

/* Level 4: Secção */
.card-level-4 {
    width: 250px;
    background: #ffffff;
    border: 1px solid #ddd6fe;
    border-top: 4px solid #7c3aed;
}

/* Staff Mini Cards */
.person-mini-card {
    border-radius: 8px;
    transition: all 0.2s ease;
    cursor: pointer;
}
.person-mini-card:hover {
    background-color: #f1f5f9 !important;
}

.person-card-level-4 {
    background-color: #fffbeb;
    border: 1.5px solid #f59e0b;
}

.person-card-level-5 {
    background-color: #f5f3ff;
    border: 1.5px solid #8b5cf6;
}

.person-card-level-6 {
    background-color: #ffffff;
    border: 1px solid #e2e8f0;
}

/* Connector Lines */
.tree-branch {
    position: relative;
    padding-top: 25px;
}
.tree-branch::before {
    content: '';
    position: absolute;
    top: 0;
    left: 50%;
    width: 2px;
    height: 25px;
    background-color: #94a3b8;
}

.tree-children-container {
    position: relative;
    padding-top: 20px;
}
.tree-children-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 50%;
    width: 2px;
    height: 20px;
    background-color: #94a3b8;
}

.tree-children-row {
    display: flex;
    justify-content: center;
    position: relative;
    padding-top: 20px;
}
.tree-children-row::before {
    content: '';
    position: absolute;
    top: 0;
    left: 20px;
    right: 20px;
    height: 2px;
    background-color: #94a3b8;
}

/* Individual node connection up to horizontal line */
.tree-children-row > div {
    position: relative;
}
.tree-children-row > div::before {
    content: '';
    position: absolute;
    top: -20px;
    left: 50%;
    width: 2px;
    height: 20px;
    background-color: #94a3b8;
}

/* Toggle Pill (+ / -) */
.btn-toggle-branch {
    position: absolute;
    bottom: -13px;
    left: 50%;
    transform: translateX(-50%);
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background-color: #ffffff;
    border: 2px solid #0284c7;
    color: #0284c7;
    font-size: 14px;
    font-weight: bold;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 10;
    transition: all 0.2s;
    box-shadow: 0 2px 6px rgba(0,0,0,0.15);
}
.btn-toggle-branch:hover {
    background-color: #0284c7;
    color: #ffffff;
    transform: translateX(-50%) scale(1.15);
}

/* Search Highlight Animation */
.search-highlight {
    animation: pulseHighlight 1.5s infinite;
    border: 3px solid #ef4444 !important;
}
@keyframes pulseHighlight {
    0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
    70% { box-shadow: 0 0 0 10px rgba(239, 68, 68, 0); }
    100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
}

/* Hidden branch */
.branch-collapsed {
    display: none !important;
}

/* Custom Scrollbars */
.tree-viewport::-webkit-scrollbar {
    width: 10px;
    height: 10px;
}
.tree-viewport::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 6px;
}
.tree-viewport::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}
</style>

<script>
// ==========================================================================
// INTERACTIVE CHART JAVASCRIPT: PAN, ZOOM, EXPAND/COLLAPSE, SEARCH & FILTER
// ==========================================================================
let currentZoom = 1.0;
let isPanning = false;
let startX, startY, scrollLeft, scrollTop;

const treeViewport = document.getElementById('treeViewport');
const treeCanvas = document.getElementById('treeCanvas');

// 1. Pan / Drag Navigation
treeViewport.addEventListener('mousedown', (e) => {
    // Only drag on viewport background
    if (e.target.closest('.org-card') || e.target.closest('button') || e.target.closest('input')) return;
    isPanning = true;
    treeViewport.style.cursor = 'grabbing';
    startX = e.pageX - treeViewport.offsetLeft;
    startY = e.pageY - treeViewport.offsetTop;
    scrollLeft = treeViewport.scrollLeft;
    scrollTop = treeViewport.scrollTop;
});

treeViewport.addEventListener('mouseleave', () => {
    isPanning = false;
    treeViewport.style.cursor = 'grab';
});

treeViewport.addEventListener('mouseup', () => {
    isPanning = false;
    treeViewport.style.cursor = 'grab';
});

treeViewport.addEventListener('mousemove', (e) => {
    if (!isPanning) return;
    e.preventDefault();
    const x = e.pageX - treeViewport.offsetLeft;
    const y = e.pageY - treeViewport.offsetTop;
    const walkX = (x - startX) * 1.5;
    const walkY = (y - startY) * 1.5;
    treeViewport.scrollLeft = scrollLeft - walkX;
    treeViewport.scrollTop = scrollTop - walkY;
});

// 2. Zoom Controls
function zoomIn() {
    if (currentZoom < 1.8) {
        currentZoom += 0.15;
        applyZoom();
    }
}

function zoomOut() {
    if (currentZoom > 0.4) {
        currentZoom -= 0.15;
        applyZoom();
    }
}

function zoomReset() {
    currentZoom = 1.0;
    applyZoom();
}

function applyZoom() {
    treeCanvas.style.transform = `scale(${currentZoom})`;
}

// 3. Expand / Collapse Branch Functionality
function toggleBranch(elementId, btn) {
    const target = document.getElementById(elementId);
    if (!target) return;

    if (target.classList.contains('branch-collapsed')) {
        target.classList.remove('branch-collapsed');
        btn.innerHTML = '<i class="bi bi-dash"></i>';
        btn.title = 'Taka Sukursál';
    } else {
        target.classList.add('branch-collapsed');
        btn.innerHTML = '<i class="bi bi-plus"></i>';
        btn.title = 'Loke Sukursál';
    }
}

function expandAll() {
    document.querySelectorAll('.tree-collapsible').forEach(el => {
        el.classList.remove('branch-collapsed');
    });
    document.querySelectorAll('.btn-toggle-branch').forEach(btn => {
        btn.innerHTML = '<i class="bi bi-dash"></i>';
    });
}

function collapseAll() {
    document.querySelectorAll('.tree-collapsible').forEach(el => {
        el.classList.add('branch-collapsed');
    });
    document.querySelectorAll('.btn-toggle-branch').forEach(btn => {
        btn.innerHTML = '<i class="bi bi-plus"></i>';
    });
}

// 4. View Mode Switch (Tree vs List Directory)
function switchView(mode) {
    const treeView = document.getElementById('treeViewport');
    const listView = document.getElementById('listViewContainer');
    const btnTree = document.getElementById('btnViewTree');
    const btnList = document.getElementById('btnViewList');
    const zoomGroup = document.getElementById('zoomGroup');

    if (mode === 'tree') {
        treeView.classList.remove('d-none');
        listView.classList.add('d-none');
        btnTree.classList.add('active');
        btnList.classList.remove('active');
        zoomGroup.classList.remove('d-none');
    } else {
        treeView.classList.add('d-none');
        listView.classList.remove('d-none');
        btnTree.classList.remove('active');
        btnList.classList.add('active');
        zoomGroup.classList.add('d-none');
    }
}

// 5. Fullscreen Toggle
function toggleFullscreen() {
    const card = document.getElementById('chartContainerCard');
    const icon = document.getElementById('fsIcon');

    if (!document.fullscreenElement) {
        if (card.requestFullscreen) {
            card.requestFullscreen();
        } else if (card.webkitRequestFullscreen) {
            card.webkitRequestFullscreen();
        }
        icon.className = 'bi bi-fullscreen-exit';
    } else {
        if (document.exitFullscreen) {
            document.exitFullscreen();
        }
        icon.className = 'bi bi-fullscreen';
    }
}

// 6. Live Search by Name, Cargo, ID with Auto-Expand and Scroll
function handleLiveSearch(term) {
    term = term.trim().toLowerCase();
    const alertBox = document.getElementById('searchStatusAlert');
    const alertText = document.getElementById('searchResultText');

    // Remove previous highlights
    document.querySelectorAll('.search-highlight').forEach(el => {
        el.classList.remove('search-highlight');
    });

    if (!term) {
        alertBox.classList.add('d-none');
        return;
    }

    let matchCount = 0;
    let firstMatch = null;

    // Search in person cards & tree nodes
    document.querySelectorAll('.org-tree-card-wrapper, .person-mini-card, .org-card').forEach(card => {
        const text = card.textContent.toLowerCase();
        if (text.includes(term)) {
            matchCount++;
            card.classList.add('search-highlight');

            // Auto-expand all parent collapsibles
            let parentCollapsible = card.closest('.tree-collapsible');
            while (parentCollapsible) {
                parentCollapsible.classList.remove('branch-collapsed');
                const btn = parentCollapsible.parentElement.querySelector('.btn-toggle-branch');
                if (btn) btn.innerHTML = '<i class="bi bi-dash"></i>';
                parentCollapsible = parentCollapsible.parentElement.closest('.tree-collapsible');
            }

            if (!firstMatch) {
                firstMatch = card;
            }
        }
    });

    alertBox.classList.remove('d-none');
    if (matchCount > 0) {
        alertText.innerHTML = `Hetan <strong>${matchCount}</strong> rezultadu ba termu "<em>${term}</em>".`;
        if (firstMatch) {
            firstMatch.scrollIntoView({ behavior: 'smooth', block: 'center', inline: 'center' });
        }
    } else {
        alertText.innerHTML = `La hetan rezultadu ba "<em>${term}</em>".`;
    }
}

function clearSearch() {
    const input = document.getElementById('chartSearchInput');
    input.value = '';
    handleLiveSearch('');
}

// 7. Unit Filters (Diresaun Jerál & Diresaun Nasionál)
function applyFilters() {
    const dgId = document.getElementById('filterDgSelect').value;
    const dnId = document.getElementById('filterDnSelect').value;

    // Filter in Tree View
    document.querySelectorAll('.dg-tree-column').forEach(col => {
        const thisDgId = col.dataset.dgId;
        let showDg = true;

        if (dgId && thisDgId !== dgId) {
            showDg = false;
        }

        if (showDg && dnId) {
            // Check if this DG contains the selected DN
            const hasDn = col.querySelector(`.dn-tree-node[data-dn-id="${dnId}"]`);
            if (!hasDn) {
                showDg = false;
            }
        }

        col.style.display = showDg ? 'block' : 'none';
    });

    // If specific DN is selected, highlight and scroll to it
    if (dnId) {
        expandAll();
        const dnNode = document.querySelector(`.dn-tree-node[data-dn-id="${dnId}"]`);
        if (dnNode) {
            dnNode.classList.add('search-highlight');
            setTimeout(() => dnNode.classList.remove('search-highlight'), 3000);
            dnNode.scrollIntoView({ behavior: 'smooth', block: 'center', inline: 'center' });
        }
    }

    // Filter in List View
    document.querySelectorAll('.dg-list-item').forEach(item => {
        const thisDgId = item.dataset.dgId;
        let showDg = true;
        if (dgId && thisDgId !== dgId) showDg = false;
        item.style.display = showDg ? 'block' : 'none';
    });

    document.querySelectorAll('.dn-list-item').forEach(item => {
        const thisDnId = item.dataset.dnId;
        let showDn = true;
        if (dnId && thisDnId !== dnId) showDn = false;
        item.style.display = showDn ? 'block' : 'none';
    });
}

// 8. Open Unit Members Modal (Image 2 Style)
let currentUnitModalMembers = [];

function openUnitMembersModal(unitName, unitType, members) {
    currentUnitModalMembers = members || [];
    document.getElementById('unitModalTitle').textContent = unitName;
    document.getElementById('unitModalCategory').textContent = unitType || 'Unidade Orgánika';
    document.getElementById('unitModalBarTitle').textContent = unitName;
    document.getElementById('unitModalUserCount').textContent = currentUnitModalMembers.length + ' user';

    // Clear search input
    const searchInput = document.getElementById('unitModalSearchInput');
    if (searchInput) searchInput.value = '';

    renderUnitModalMembers(currentUnitModalMembers);
    new bootstrap.Modal(document.getElementById('unitMembersModal')).show();
}

function renderUnitModalMembers(list) {
    const grid = document.getElementById('unitModalGrid');
    if (!list || list.length === 0) {
        grid.innerHTML = `
            <div class="col-12 py-5 text-center text-muted">
                <i class="bi bi-people fs-1 d-block mb-2 text-secondary"></i>
                <h6 class="fw-semibold">La iha dadus funsionáriu</h6>
                <p class="small text-muted mb-0">Seidauk iha funsionáriu ne'ebé rejistadu iha unidade ida ne'e.</p>
            </div>
        `;
        return;
    }

    let html = '';
    list.forEach(emp => {
        const empJson = JSON.stringify(emp).replace(/'/g, "&apos;");
        const photoHtml = emp.fotografia 
            ? `<img src="${emp.fotografia}" alt="${emp.naran_kompletu}" class="rounded-circle object-fit-cover shadow-sm border border-2 border-white" style="width: 48px; height: 48px; min-width: 48px;" onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\\'rounded-circle d-flex align-items-center justify-content-center shadow-sm\\' style=\\'width: 48px; height: 48px; min-width: 48px; background: #2563eb; color: #ffffff;\\'><i class=\\'bi bi-person-fill fs-4\\'></i></div>';">`
            : `<div class="rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 48px; height: 48px; min-width: 48px; background: #2563eb; color: #ffffff;">
                 <i class="bi bi-person-fill fs-4"></i>
               </div>`;

        const displayRole = (emp.level <= 5 && emp.role_label && emp.role_label !== 'User' && emp.role_label !== 'Departamentu' && emp.role_label !== 'Diresaun Nasional' && emp.role_label !== 'Diresaun Geral' && emp.role_label !== 'Secção')
            ? emp.role_label 
            : (emp.level <= 5 ? (emp.cargo_display || emp.role_label) : 'User');

        html += `
            <div class="col-12 col-md-6 col-lg-4 unit-member-item" data-search="${(emp.naran_kompletu + ' ' + displayRole + ' ' + (emp.numero_id || '')).toLowerCase()}">
                <div class="unit-member-card p-3 rounded-3 bg-white border d-flex align-items-center gap-3 shadow-sm h-100"
                     onclick='openEmployeeDetails(${empJson})' style="cursor: pointer;">
                    <div class="flex-shrink-0">
                        ${photoHtml}
                    </div>
                    <div class="flex-grow-1 overflow-hidden">
                        <div class="fw-bold text-dark text-truncate unit-member-name" style="font-size: 0.92rem;">
                            ${emp.naran_kompletu}
                        </div>
                        <div class="text-muted text-truncate unit-member-role" style="font-size: 0.8rem;">
                            ${displayRole}
                        </div>
                    </div>
                </div>
            </div>
        `;
    });

    grid.innerHTML = html;
}

function filterUnitModalMembers(query) {
    query = (query || '').trim().toLowerCase();
    const items = document.querySelectorAll('#unitModalGrid .unit-member-item');
    let visibleCount = 0;
    items.forEach(item => {
        const text = item.getAttribute('data-search') || '';
        if (!query || text.includes(query)) {
            item.style.display = 'block';
            visibleCount++;
        } else {
            item.style.display = 'none';
        }
    });
    document.getElementById('unitModalUserCount').textContent = visibleCount + ' user';
}

// 9. Open Employee Details Modal
function openEmployeeDetails(empData) {
    if (!empData) return;
    document.getElementById('empModalName').textContent = empData.naran_formatadu || empData.naran_kompletu;
    document.getElementById('empModalCargo').textContent = empData.cargo || '-';
    document.getElementById('empModalId').textContent = 'ID: ' + (empData.numero_id || '-');
    document.getElementById('empModalEmail').textContent = empData.email || '-';
    document.getElementById('empModalPhone').textContent = empData.numero_mobile || '-';
    document.getElementById('empModalGrau').textContent = (empData.grau ? 'Grau ' + empData.grau : '-') + (empData.escalao ? ' / Eskalaun ' + empData.escalao : '');
    document.getElementById('empModalProfileLink').href = empData.profile_url || '#';

    // Role badge
    const lvlEl = document.getElementById('empModalLevel');
    lvlEl.innerHTML = `<span class="badge bg-primary">Level ${empData.level}: ${empData.role_label}</span>`;

    // Photo or initials
    const photoContainer = document.getElementById('empModalPhotoContainer');
    if (empData.fotografia) {
        photoContainer.innerHTML = `<img src="${empData.fotografia}" class="rounded-circle object-fit-cover shadow-sm border border-3 border-primary" style="width: 85px; height: 85px;">`;
    } else {
        photoContainer.innerHTML = `<div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center shadow-sm fw-bold fs-4" style="width: 85px; height: 85px;">${empData.initials || 'F'}</div>`;
    }

    new bootstrap.Modal(document.getElementById('modalEmployeeDetails')).show();
}

// 9. Export to PNG Image via html2canvas
function exportToImage() {
    const element = document.getElementById('treeCanvas');
    const originalTransform = element.style.transform;
    element.style.transform = 'scale(1)'; // Reset zoom for high quality capture

    expandAll();

    const toast = document.createElement('div');
    toast.className = 'position-fixed bottom-0 end-0 p-3';
    toast.style.zIndex = '9999';
    toast.innerHTML = `
        <div class="toast show align-items-center text-white bg-primary border-0 shadow" role="alert">
            <div class="d-flex">
                <div class="toast-body"><i class="bi bi-hourglass-split me-2"></i>Halo procesamentu ba imaxen PNG... Favor hein uituan.</div>
            </div>
        </div>
    `;
    document.body.appendChild(toast);

    setTimeout(() => {
        html2canvas(element, {
            scale: 2,
            useCORS: true,
            backgroundColor: '#ffffff'
        }).then(canvas => {
            element.style.transform = originalTransform;
            toast.remove();

            const link = document.createElement('a');
            link.download = `Estrutura_Organizasaun_MI_${new Date().toISOString().slice(0,10)}.png`;
            link.href = canvas.toDataURL('image/png');
            link.click();
        }).catch(err => {
            console.error('Error generating image:', err);
            element.style.transform = originalTransform;
            toast.remove();
            alert('Erru durante exportasaun imaxen. Favor koko uza opsaun Imprime / PDF.');
        });
    }, 400);
}
</script>
@endsection
