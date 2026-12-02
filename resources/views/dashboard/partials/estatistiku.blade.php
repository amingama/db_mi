{{-- =====================================================================
     DASHBOARD ESTATÍSTIKU FUNSIONARIUS (Dynamic MySQL Analytics)
     ===================================================================== --}}
<style>
    .est-header {
        background: linear-gradient(135deg, #072542 0%, #0b3c68 65%, #125694 100%);
        border-radius: 16px;
        color: #ffffff;
        box-shadow: 0 8px 24px rgba(11, 60, 104, 0.18);
    }
    .est-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .est-kpi-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-top: 4px solid #0b3c68;
        border-radius: 14px;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        height: 100%;
    }
    .est-kpi-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 22px rgba(11, 60, 104, 0.1);
    }
    .est-kpi-card.accent-blue { border-top-color: #0d6efd; }
    .est-kpi-card.accent-sky { border-top-color: #0ea5e9; }
    .est-kpi-card.accent-navy { border-top-color: #072542; }
    .est-kpi-card.accent-indigo { border-top-color: #4f46e5; }
    .est-kpi-card.accent-teal { border-top-color: #0d9488; }
    .est-kpi-card.accent-slate { border-top-color: #334155; }
    .est-kpi-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        flex-shrink: 0;
    }
    .est-filter-label {
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: #475569;
        margin-bottom: 4px;
    }
    .est-chart-wrap {
        position: relative;
        height: 310px;
        width: 100%;
    }
    .est-3d-wrap {
        position: relative;
        height: 400px;
        width: 100%;
        border-radius: 12px;
        background: linear-gradient(180deg, #072542 0%, #0b3c68 100%);
        overflow: hidden;
        cursor: grab;
    }
    .est-3d-wrap:active {
        cursor: grabbing;
    }
    .est-3d-tooltip {
        position: absolute;
        pointer-events: none;
        background: rgba(15, 23, 42, 0.92);
        color: #fff;
        padding: 6px 10px;
        border-radius: 8px;
        font-size: 0.78rem;
        border: 1px solid rgba(56, 189, 248, 0.5);
        display: none;
        z-index: 20;
        white-space: nowrap;
    }
    .est-sortable {
        cursor: pointer;
        user-select: none;
        white-space: nowrap;
    }
    .est-sortable:hover {
        background-color: #0d477a !important;
    }
    .est-tab-btn.active {
        background-color: #0b3c68 !important;
        color: #ffffff !important;
        border-color: #0b3c68 !important;
    }
</style>

<section id="dashboard-estatistiku-wrapper" class="mb-4">
    <!-- 1. HEADER DASHBOARD -->
    <div class="est-header p-3 p-md-4 mb-4">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="badge bg-info text-dark fw-bold px-2 py-1">ANALÍTIKA DINÁMIKU</span>
                    <span class="badge bg-white bg-opacity-10 text-white border border-white border-opacity-25 fw-normal" id="est-source-badge">
                        <i class="bi bi-database-check me-1"></i>Fonte: ...
                    </span>
                </div>
                <h4 class="fw-bold mb-1 tracking-wide text-white">
                    <i class="bi bi-bar-chart-line-fill text-info me-2"></i>DASHBOARD ESTATÍSTIKU FUNSIONARIUS
                </h4>
                <p class="mb-0 text-white text-opacity-75 small">
                    Análize komprensiva dadus rekursus umanus Ministériu do Interior integradu diretamente ho baze de dadus MySQL.
                </p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="small text-white text-opacity-75 me-2" id="est-last-updated">
                    <i class="bi bi-clock me-1"></i>Atualiza: --
                </span>
                <button type="button" class="btn btn-light text-primary fw-semibold btn-sm px-3 rounded-3 shadow-sm" id="est-btn-refresh">
                    <i class="bi bi-arrow-clockwise me-1" id="est-refresh-icon"></i>REFRESH DATA
                </button>
                <div class="btn-group">
                    <button type="button" class="btn btn-info text-dark fw-semibold btn-sm px-3 rounded-3 dropdown-toggle shadow-sm" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-download me-1"></i>EXPORT DATA
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                        <li>
                            <a class="dropdown-item py-2" href="#" id="est-export-excel-top">
                                <i class="bi bi-file-earmark-excel-fill text-success me-2"></i>Export Excel (.csv)
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item py-2" href="#" id="est-export-pdf-top">
                                <i class="bi bi-file-earmark-pdf-fill text-danger me-2"></i>Export PDF (Imprime)
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. GLOBAL FILTER BAR -->
    <div class="est-card p-3 p-md-4 mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-2 border-bottom">
            <h6 class="fw-bold mb-0 text-dark">
                <i class="bi bi-funnel-fill text-primary me-2"></i>Filtru Globál (Atualiza KPI, Gráfiku & Tabela)
            </h6>
            <span class="badge bg-light text-secondary border" id="est-active-filter-count">Filtru hotu (0 ativu)</span>
        </div>

        <form id="est-global-filter-form" class="row g-2 g-md-3">
            <div class="col-12 col-sm-6 col-md-4 col-xl-3">
                <label class="est-filter-label" for="flt-diresaun-geral">Diresaun Jerál (Direção)</label>
                <select id="flt-diresaun-geral" class="form-select form-select-sm est-filter-input">
                    <option value="">-- Hotu --</option>
                </select>
            </div>
            <div class="col-12 col-sm-6 col-md-4 col-xl-3">
                <label class="est-filter-label" for="flt-diresaun-nacional">Diresaun Nasionál (Direção)</label>
                <select id="flt-diresaun-nacional" class="form-select form-select-sm est-filter-input">
                    <option value="">-- Hotu --</option>
                </select>
            </div>
            <div class="col-12 col-sm-6 col-md-4 col-xl-3">
                <label class="est-filter-label" for="flt-departamento">Divizaun / Departamentu</label>
                <select id="flt-departamento" class="form-select form-select-sm est-filter-input">
                    <option value="">-- Hotu --</option>
                </select>
            </div>
            <div class="col-12 col-sm-6 col-md-4 col-xl-3">
                <label class="est-filter-label" for="flt-municipio">Município</label>
                <select id="flt-municipio" class="form-select form-select-sm est-filter-input">
                    <option value="">-- Hotu --</option>
                </select>
            </div>
            <div class="col-12 col-sm-6 col-md-4 col-xl-2">
                <label class="est-filter-label" for="flt-posto">Posto Administrativo</label>
                <select id="flt-posto" class="form-select form-select-sm est-filter-input">
                    <option value="">-- Hotu --</option>
                </select>
            </div>
            <div class="col-12 col-sm-6 col-md-4 col-xl-2">
                <label class="est-filter-label" for="flt-suco">Suco</label>
                <select id="flt-suco" class="form-select form-select-sm est-filter-input">
                    <option value="">-- Hotu --</option>
                </select>
            </div>
            <div class="col-12 col-sm-6 col-md-4 col-xl-2">
                <label class="est-filter-label" for="flt-aldeia">Aldeia</label>
                <select id="flt-aldeia" class="form-select form-select-sm est-filter-input">
                    <option value="">-- Hotu --</option>
                </select>
            </div>
            <div class="col-6 col-md-4 col-xl-2">
                <label class="est-filter-label" for="flt-sexo">Gender (Jéneru)</label>
                <select id="flt-sexo" class="form-select form-select-sm est-filter-input">
                    <option value="">-- Hotu --</option>
                </select>
            </div>
            <div class="col-6 col-md-4 col-xl-2">
                <label class="est-filter-label" for="flt-status">Status Servisu</label>
                <select id="flt-status" class="form-select form-select-sm est-filter-input">
                    <option value="">-- Hotu --</option>
                </select>
            </div>
            <div class="col-12 col-md-4 col-xl-2">
                <label class="est-filter-label" for="flt-tinan">Períodu Tinan</label>
                <select id="flt-tinan" class="form-select form-select-sm est-filter-input">
                    <option value="">-- Hotu --</option>
                </select>
            </div>

            <div class="col-12 d-flex flex-wrap justify-content-end gap-2 pt-2 border-top mt-3">
                <button type="button" class="btn btn-outline-secondary btn-sm px-3 rounded-3" id="est-btn-reset">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>RESET FILTER
                </button>
                <button type="submit" class="btn btn-primary btn-sm px-4 fw-semibold rounded-3 shadow-sm" id="est-btn-apply">
                    <i class="bi bi-funnel-fill me-1"></i>FILTRA
                </button>
            </div>
        </form>
    </div>

    <!-- 3. KPI STATISTICS CARDS -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
            <div class="est-kpi-card accent-navy p-3">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <div class="text-muted small fw-bold text-uppercase">Total Funsionárius</div>
                        <h2 class="fw-bold mb-1 mt-1 text-dark" id="kpi-total">0</h2>
                        <span class="small text-primary fw-semibold"><i class="bi bi-database-fill me-1"></i>Rejistu Atuál</span>
                    </div>
                    <div class="est-kpi-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-sm-6 col-lg-4 col-xl-3">
            <div class="est-kpi-card accent-blue p-3">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <div class="text-muted small fw-bold text-uppercase">Total Mane (Male)</div>
                        <h2 class="fw-bold mb-1 mt-1 text-primary" id="kpi-mane">0</h2>
                        <span class="small text-muted" id="kpi-mane-pct">0% husi totál</span>
                    </div>
                    <div class="est-kpi-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-gender-male"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-sm-6 col-lg-4 col-xl-3">
            <div class="est-kpi-card accent-sky p-3">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <div class="text-muted small fw-bold text-uppercase">Total Feto (Female)</div>
                        <h2 class="fw-bold mb-1 mt-1 text-info" id="kpi-feto">0</h2>
                        <span class="small text-muted" id="kpi-feto-pct">0% husi totál</span>
                    </div>
                    <div class="est-kpi-icon bg-info bg-opacity-10 text-info">
                        <i class="bi bi-gender-female"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
            <div class="est-kpi-card accent-teal p-3">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <div class="text-muted small fw-bold text-uppercase">Status Servisu</div>
                        <h2 class="fw-bold mb-1 mt-1 text-success" id="kpi-ativu">0</h2>
                        <div class="d-flex flex-wrap gap-1 mt-1" id="kpi-status-badges"></div>
                    </div>
                    <div class="est-kpi-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-person-check-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-4">
            <div class="est-kpi-card accent-indigo p-3">
                <div class="d-flex justify-content-between align-items-center gap-2">
                    <div>
                        <div class="text-muted small fw-bold text-uppercase">Total Direção</div>
                        <div class="d-flex align-items-baseline gap-2 mt-1">
                            <h3 class="fw-bold mb-0 text-dark" id="kpi-direcao-geral">0</h3>
                            <span class="small text-muted">Jerál</span>
                            <span class="text-muted">/</span>
                            <h4 class="fw-bold mb-0 text-primary" id="kpi-direcao-nacional">0</h4>
                            <span class="small text-muted">Nasionál</span>
                        </div>
                    </div>
                    <div class="est-kpi-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-buildings-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-sm-4">
            <div class="est-kpi-card accent-blue p-3">
                <div class="d-flex justify-content-between align-items-center gap-2">
                    <div>
                        <div class="text-muted small fw-bold text-uppercase">Total Divizaun</div>
                        <h3 class="fw-bold mb-0 mt-1 text-dark" id="kpi-divizaun">0</h3>
                        <small class="text-muted">Departamentu Ativu</small>
                    </div>
                    <div class="est-kpi-icon bg-info bg-opacity-10 text-info">
                        <i class="bi bi-diagram-3-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-sm-4">
            <div class="est-kpi-card accent-slate p-3">
                <div class="d-flex justify-content-between align-items-center gap-2">
                    <div>
                        <div class="text-muted small fw-bold text-uppercase">Total Município</div>
                        <h3 class="fw-bold mb-0 mt-1 text-dark" id="kpi-municipio">0</h3>
                        <small class="text-muted">Munisípiu Hela Fatin</small>
                    </div>
                    <div class="est-kpi-icon bg-secondary bg-opacity-10 text-secondary">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. PIE CHART & BAR CHART -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-lg-6">
            <div class="est-card p-3 p-md-4 h-100">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div>
                        <h6 class="fw-bold mb-0 text-dark">
                            <i class="bi bi-pie-chart-fill text-primary me-2"></i>A. Pie Chart — Persentajen Distribusaun
                        </h6>
                        <small class="text-muted">Distribusaun porsentu tuir kategoria dadus</small>
                    </div>
                    <div class="btn-group btn-group-sm" role="group" id="est-pie-tabs">
                        <button type="button" class="btn btn-outline-primary est-tab-btn active" data-pie="gender">Gender</button>
                        <button type="button" class="btn btn-outline-primary est-tab-btn" data-pie="status">Status</button>
                        <button type="button" class="btn btn-outline-primary est-tab-btn" data-pie="regime">Kategoria</button>
                        <button type="button" class="btn btn-outline-primary est-tab-btn" data-pie="grau">Grau</button>
                        <button type="button" class="btn btn-outline-primary est-tab-btn" data-pie="habilitacao">Edukasaun</button>
                    </div>
                </div>
                <div class="est-chart-wrap">
                    <canvas id="estPieChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="est-card p-3 p-md-4 h-100">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div>
                        <h6 class="fw-bold mb-0 text-dark">
                            <i class="bi bi-list-ol text-primary me-2"></i>D. Bar Chart — Ranking Kategoria & Unidade
                        </h6>
                        <small class="text-muted">Ranking númeru funsionáriu husi aas ba kraik</small>
                    </div>
                    <div class="btn-group btn-group-sm" role="group" id="est-bar-tabs">
                        <button type="button" class="btn btn-outline-primary est-tab-btn active" data-bar="cargo">Kargu</button>
                        <button type="button" class="btn btn-outline-primary est-tab-btn" data-bar="unidade">Divizaun</button>
                        <button type="button" class="btn btn-outline-primary est-tab-btn" data-bar="kargo_actual">Kargo Atual</button>
                        <button type="button" class="btn btn-outline-primary est-tab-btn" data-bar="grau">Grau</button>
                    </div>
                </div>
                <div class="est-chart-wrap">
                    <canvas id="estBarChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- 5. LINE CHART & AREA CHART -->
    <div class="est-card p-3 p-md-4 mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-2 border-bottom">
            <div>
                <h6 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-graph-up text-primary me-2"></i>B. Line Chart & E. Area Chart — Evolusaun Funsionáriu tuir Tempu
                </h6>
                <small class="text-muted" id="est-timeline-note">Bazeia ba kampu data iha baze de dadus</small>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <select id="est-timeline-field" class="form-select form-select-sm" style="width: auto;">
                    <option value="data_comesa_servisu">Data Hahú Servisu</option>
                    <option value="created_at">Data Rejistu Sistema</option>
                </select>
                <div class="btn-group btn-group-sm" role="group" id="est-timeline-granularity">
                    <button type="button" class="btn btn-outline-primary est-tab-btn active" data-gran="year">Tinan</button>
                    <button type="button" class="btn btn-outline-primary est-tab-btn" data-gran="month">Fulan</button>
                    <button type="button" class="btn btn-outline-primary est-tab-btn" data-gran="day">Loron</button>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-12 col-lg-6">
                <div class="border rounded-3 p-3 bg-light bg-opacity-50 h-100">
                    <div class="fw-semibold small text-secondary text-uppercase mb-2">
                        <i class="bi bi-activity text-primary me-1"></i>B. Line Chart (Entrada / Rejistu Foun per Períodu)
                    </div>
                    <div class="est-chart-wrap" style="height: 270px;">
                        <canvas id="estLineChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div class="border rounded-3 p-3 bg-light bg-opacity-50 h-100">
                    <div class="fw-semibold small text-secondary text-uppercase mb-2">
                        <i class="bi bi-layers-fill text-info me-1"></i>E. Area Chart (Kresimentu Akumuladu tuir Períodu)
                    </div>
                    <div class="est-chart-wrap" style="height: 270px;">
                        <canvas id="estAreaChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 6. COLUMN CHART & GENERAL CHART -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-lg-6">
            <div class="est-card p-3 p-md-4 h-100">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div>
                        <h6 class="fw-bold mb-0 text-dark">
                            <i class="bi bi-bar-chart-fill text-primary me-2"></i>C. Column Chart — Komparasaun Unidade & Munisípiu
                        </h6>
                        <small class="text-muted">Komparasaun totál funsionáriu</small>
                    </div>
                    <div class="btn-group btn-group-sm" role="group" id="est-col-tabs">
                        <button type="button" class="btn btn-outline-primary est-tab-btn active" data-col="diresaun_geral">Dir. Jerál</button>
                        <button type="button" class="btn btn-outline-primary est-tab-btn" data-col="diresaun_nacional">Dir. Nasionál</button>
                        <button type="button" class="btn btn-outline-primary est-tab-btn" data-col="divizaun">Divizaun</button>
                        <button type="button" class="btn btn-outline-primary est-tab-btn" data-col="municipio">Município</button>
                    </div>
                </div>
                <div class="est-chart-wrap">
                    <canvas id="estColumnChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="est-card p-3 p-md-4 h-100">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div>
                        <h6 class="fw-bold mb-0 text-dark">
                            <i class="bi bi-columns-gap text-primary me-2"></i>G. General Chart — Komparasaun Multi-Kategoria (Mane vs Feto)
                        </h6>
                        <small class="text-muted">Análize krusadu jéneru ba kada kategoria</small>
                    </div>
                    <div class="btn-group btn-group-sm" role="group" id="est-gen-tabs">
                        <button type="button" class="btn btn-outline-primary est-tab-btn active" data-gen="direcao_gender">Direção</button>
                        <button type="button" class="btn btn-outline-primary est-tab-btn" data-gen="divizaun_gender">Divizaun</button>
                        <button type="button" class="btn btn-outline-primary est-tab-btn" data-gen="municipio_gender">Munisípiu</button>
                        <button type="button" class="btn btn-outline-primary est-tab-btn" data-gen="grau_gender">Grau</button>
                    </div>
                </div>
                <div class="est-chart-wrap">
                    <canvas id="estGeneralChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- 7. HISTOGRAM 3D (THREE.JS) -->
    <div class="est-card p-3 p-md-4 mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div>
                <h6 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-box-fill text-primary me-2"></i>F. Histogram 3D (Three.js) — Distribusaun Numériku
                </h6>
                <small class="text-muted">Arrasta (drag) atu roda 3D, scroll atu zoom, ka aponta ba barra hodi haree valór</small>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <div class="btn-group btn-group-sm" role="group" id="est-3d-tabs">
                    <button type="button" class="btn btn-outline-primary est-tab-btn active" data-hist="idade">Grupu Idade (Umur)</button>
                    <button type="button" class="btn btn-outline-primary est-tab-btn" data-hist="tinan_servisu">Tinan Servisu (Masa Kerja)</button>
                    <button type="button" class="btn btn-outline-primary est-tab-btn" data-hist="net_pay">Faixa Vensimentu ($)</button>
                </div>
                <button type="button" class="btn btn-light border btn-sm" id="est-3d-reset" title="Reset Kaméra 3D">
                    <i class="bi bi-camera-video me-1"></i>Reset 3D
                </button>
            </div>
        </div>

        <div class="est-3d-wrap" id="est-3d-container">
            <div class="est-3d-tooltip" id="est-3d-tooltip"></div>
            <div id="est-3d-empty" class="position-absolute top-50 start-50 translate-middle text-center text-white p-4 d-none" style="z-index: 15;">
                <i class="bi bi-exclamation-circle fs-1 text-info d-block mb-2"></i>
                <h6 class="fw-bold mb-1">Dadus Numériku Seidauk Disponível</h6>
                <p class="small text-white-50 mb-0">La iha dadus numériku ba kategoria ne'e ho filtru atuál.</p>
            </div>
        </div>
        <div class="d-flex flex-wrap justify-content-center gap-2 mt-3" id="est-3d-legend"></div>
    </div>

    <!-- 8. INTERACTIVE DATA TABLE -->
    <div class="est-card p-3 p-md-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-2 border-bottom">
            <div>
                <h6 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-table text-primary me-2"></i>H. Tabela Dadus Kompletu Funsionárius
                </h6>
                <small class="text-muted" id="est-table-summary">Karrega dadus...</small>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <div class="input-group input-group-sm" style="width: 240px;">
                    <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" id="est-table-search" placeholder="Buka naran, ID, kargu...">
                </div>

                <select id="est-table-perpage" class="form-select form-select-sm" style="width: auto;">
                    <option value="10">10 / pájina</option>
                    <option value="25">25 / pájina</option>
                    <option value="50">50 / pájina</option>
                    <option value="100">100 / pájina</option>
                </select>

                <!-- Column Visibility Dropdown -->
                <div class="dropdown">
                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside">
                        <i class="bi bi-layout-three-columns me-1"></i>Koluna
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end p-2 shadow border-0" id="est-col-visibility-menu" style="min-width: 210px;">
                        <li class="small fw-bold text-muted px-2 pb-1 border-bottom mb-1">Hatudu / Subar Koluna</li>
                        <li><label class="dropdown-item rounded small py-1"><input type="checkbox" class="form-check-input me-2 est-col-toggle" data-col="numero_id" checked> Númeru ID</label></li>
                        <li><label class="dropdown-item rounded small py-1"><input type="checkbox" class="form-check-input me-2 est-col-toggle" data-col="naran_kompletu" checked> Naran Kompletu</label></li>
                        <li><label class="dropdown-item rounded small py-1"><input type="checkbox" class="form-check-input me-2 est-col-toggle" data-col="sexo" checked> Jéneru</label></li>
                        <li><label class="dropdown-item rounded small py-1"><input type="checkbox" class="form-check-input me-2 est-col-toggle" data-col="idade" checked> Idade</label></li>
                        <li><label class="dropdown-item rounded small py-1"><input type="checkbox" class="form-check-input me-2 est-col-toggle" data-col="diresaun" checked> Diresaun</label></li>
                        <li><label class="dropdown-item rounded small py-1"><input type="checkbox" class="form-check-input me-2 est-col-toggle" data-col="departamento" checked> Divizaun</label></li>
                        <li><label class="dropdown-item rounded small py-1"><input type="checkbox" class="form-check-input me-2 est-col-toggle" data-col="municipio" checked> Munisípiu / Hela</label></li>
                        <li><label class="dropdown-item rounded small py-1"><input type="checkbox" class="form-check-input me-2 est-col-toggle" data-col="cargo" checked> Kargu</label></li>
                        <li><label class="dropdown-item rounded small py-1"><input type="checkbox" class="form-check-input me-2 est-col-toggle" data-col="status_servisu" checked> Status</label></li>
                        <li><label class="dropdown-item rounded small py-1"><input type="checkbox" class="form-check-input me-2 est-col-toggle" data-col="data_comesa_servisu"> Data Hahú Servisu</label></li>
                        <li><label class="dropdown-item rounded small py-1"><input type="checkbox" class="form-check-input me-2 est-col-toggle" data-col="net_pay"> Vensimentu ($)</label></li>
                    </ul>
                </div>

                <a href="#" class="btn btn-outline-success btn-sm" id="est-export-excel-tbl">
                    <i class="bi bi-file-earmark-excel me-1"></i>Excel
                </a>
                <a href="#" class="btn btn-outline-danger btn-sm" id="est-export-pdf-tbl">
                    <i class="bi bi-file-earmark-pdf me-1"></i>PDF
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="est-data-table">
                <thead style="background-color: #0b3c68; color: #ffffff;">
                    <tr class="small text-uppercase">
                        <th class="est-sortable" data-sort="numero_id" data-col="numero_id">ID <i class="bi bi-arrow-down-up ms-1 small opacity-50"></i></th>
                        <th class="est-sortable" data-sort="naran_kompletu" data-col="naran_kompletu">Naran Kompletu <i class="bi bi-arrow-down-up ms-1 small opacity-50"></i></th>
                        <th class="est-sortable" data-sort="sexo" data-col="sexo">Jéneru <i class="bi bi-arrow-down-up ms-1 small opacity-50"></i></th>
                        <th class="est-sortable" data-sort="idade" data-col="idade">Idade <i class="bi bi-arrow-down-up ms-1 small opacity-50"></i></th>
                        <th class="est-sortable" data-sort="diresaun_geral" data-col="diresaun">Diresaun <i class="bi bi-arrow-down-up ms-1 small opacity-50"></i></th>
                        <th class="est-sortable" data-sort="departamento" data-col="departamento">Divizaun <i class="bi bi-arrow-down-up ms-1 small opacity-50"></i></th>
                        <th class="est-sortable" data-sort="municipio_hela" data-col="municipio">Munisípiu / Posto / Suco <i class="bi bi-arrow-down-up ms-1 small opacity-50"></i></th>
                        <th class="est-sortable" data-sort="cargo" data-col="cargo">Kargu <i class="bi bi-arrow-down-up ms-1 small opacity-50"></i></th>
                        <th class="est-sortable" data-sort="status_servisu" data-col="status_servisu">Status <i class="bi bi-arrow-down-up ms-1 small opacity-50"></i></th>
                        <th class="est-sortable d-none" data-sort="data_comesa_servisu" data-col="data_comesa_servisu">Data Hahú <i class="bi bi-arrow-down-up ms-1 small opacity-50"></i></th>
                        <th class="est-sortable d-none" data-sort="net_pay" data-col="net_pay">Vensimentu <i class="bi bi-arrow-down-up ms-1 small opacity-50"></i></th>
                        <th class="text-end">Detallu</th>
                    </tr>
                </thead>
                <tbody id="est-table-body">
                    <tr>
                        <td colspan="12" class="text-center py-4 text-muted">
                            <span class="spinner-border spinner-border-sm text-primary me-2"></span>Karrega dadus husi baze de dadus...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-3 pt-2 border-top">
            <div class="small text-muted" id="est-pagination-info">--</div>
            <nav aria-label="Paginasaun Tabela">
                <ul class="pagination pagination-sm mb-0" id="est-pagination-links"></ul>
            </nav>
        </div>
    </div>
</section>

<!-- Employee Detail Modal -->
<div class="modal fade" id="estDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header text-white" style="background: #0b3c68;">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-person-vcard-fill text-info me-2"></i>Detallu Dadus Funsionáriu
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" id="est-detail-body">
                <div class="text-center py-4 text-muted">Karrega detallu...</div>
            </div>
            <div class="modal-footer bg-light">
                <a href="#" class="btn btn-primary btn-sm" id="est-detail-profile-link" target="_blank">
                    <i class="bi bi-box-arrow-up-right me-1"></i>Loke Perfil Kompletu
                </a>
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Taka</button>
            </div>
        </div>
    </div>
</div>
