<script src="https://cdn.jsdelivr.net/npm/three@0.147.0/build/three.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ROUTES = {
        stats: @json(route('dashboard.estatistiku.stats')),
        table: @json(route('dashboard.estatistiku.table')),
        detailBase: @json(url('/api/dashboard-estatistiku/detail')),
        exportExcel: @json(route('dashboard.estatistiku.export_excel')),
        exportPdf: @json(route('dashboard.estatistiku.export_pdf')),
    };

    const PALETTE = [
        '#0b3c68', '#0d6efd', '#0ea5e9', '#38bdf8', '#1d4ed8',
        '#4f46e5', '#0d9488', '#0284c7', '#334155', '#64748b'
    ];

    const state = {
        filters: {
            diresaun_geral: '',
            diresaun_nacional: '',
            departamento: '',
            municipio: '',
            posto: '',
            suco: '',
            aldeia: '',
            sexo: '',
            status: '',
            tinan: '',
        },
        pieTab: 'gender',
        barTab: 'cargo',
        colTab: 'diresaun_geral',
        genTab: 'direcao_gender',
        histTab: 'idade',
        dateField: 'data_comesa_servisu',
        granularity: 'year',
        table: {
            search: '',
            page: 1,
            per_page: 10,
            sort_by: 'naran_kompletu',
            sort_dir: 'asc',
        },
        cachedStats: null,
        hiddenCols: new Set(['data_comesa_servisu', 'net_pay']),
    };

    const charts = {
        pie: null,
        bar: null,
        line: null,
        area: null,
        column: null,
        general: null,
    };

    // Escape HTML safely to prevent XSS
    function esc(str) {
        if (str === null || str === undefined) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function fmtNum(val) {
        return new Intl.NumberFormat('en-US').format(Number(val || 0));
    }

    function buildQueryParams(includeTable = false) {
        const params = new URLSearchParams();
        Object.entries(state.filters).forEach(([k, v]) => {
            if (v !== '') params.set(k, v);
        });
        params.set('date_field', state.dateField);
        params.set('granularity', state.granularity);

        if (includeTable) {
            if (state.table.search.trim() !== '') params.set('search', state.table.search.trim());
            params.set('page', String(state.table.page));
            params.set('per_page', String(state.table.per_page));
            params.set('sort_by', state.table.sort_by);
            params.set('sort_dir', state.table.sort_dir);
        }
        return params;
    }

    function updateExportLinks() {
        const params = buildQueryParams(false);
        if (state.table.search.trim() !== '') {
            params.set('search', state.table.search.trim());
        }
        const qs = params.toString();
        const excelUrl = ROUTES.exportExcel + (qs ? '?' + qs : '');
        const pdfUrl = ROUTES.exportPdf + (qs ? '?' + qs : '');

        ['est-export-excel-top', 'est-export-excel-tbl'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.href = excelUrl;
        });
        ['est-export-pdf-top', 'est-export-pdf-tbl'].forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                el.href = pdfUrl;
                el.target = '_blank';
            }
        });
    }

    function syncFilterBadge() {
        const activeCount = Object.values(state.filters).filter(v => v !== '').length;
        const el = document.getElementById('est-active-filter-count');
        if (el) {
            el.textContent = activeCount > 0
                ? `${activeCount} filtru ativu`
                : 'Filtru hotu (0 ativu)';
            el.className = activeCount > 0
                ? 'badge bg-primary text-white'
                : 'badge bg-light text-secondary border';
        }
    }

    function populateSelect(id, items, selectedValue) {
        const sel = document.getElementById(id);
        if (!sel) return;
        const current = selectedValue || '';
        let html = '<option value="">-- Hotu --</option>';
        (items || []).forEach(item => {
            const val = String(item);
            const isSel = val === String(current) ? ' selected' : '';
            html += `<option value="${esc(val)}"${isSel}>${esc(val)}</option>`;
        });
        sel.innerHTML = html;
    }

    function renderFilterDropdowns(filtersObj) {
        if (!filtersObj) return;
        populateSelect('flt-diresaun-geral', filtersObj.diresaun_geral, state.filters.diresaun_geral);
        populateSelect('flt-diresaun-nacional', filtersObj.diresaun_nacional, state.filters.diresaun_nacional);
        populateSelect('flt-departamento', filtersObj.departamento, state.filters.departamento);
        populateSelect('flt-municipio', filtersObj.municipio, state.filters.municipio);
        populateSelect('flt-posto', filtersObj.posto, state.filters.posto);
        populateSelect('flt-suco', filtersObj.suco, state.filters.suco);
        populateSelect('flt-aldeia', filtersObj.aldeia, state.filters.aldeia);
        populateSelect('flt-sexo', filtersObj.sexo, state.filters.sexo);
        populateSelect('flt-status', filtersObj.status, state.filters.status);
        populateSelect('flt-tinan', filtersObj.tinan, state.filters.tinan);
    }

    function renderKpis(kpis) {
        const total = Number(kpis.total_funsionarius || 0);
        const mane = Number(kpis.total_mane || 0);
        const feto = Number(kpis.total_feto || 0);

        document.getElementById('kpi-total').textContent = fmtNum(total);
        document.getElementById('kpi-mane').textContent = fmtNum(mane);
        document.getElementById('kpi-feto').textContent = fmtNum(feto);
        document.getElementById('kpi-mane-pct').textContent = total > 0 ? `${((mane / total) * 100).toFixed(1)}% husi totál` : '0% husi totál';
        document.getElementById('kpi-feto-pct').textContent = total > 0 ? `${((feto / total) * 100).toFixed(1)}% husi totál` : '0% husi totál';
        document.getElementById('kpi-ativu').textContent = fmtNum(kpis.total_ativu || 0);
        document.getElementById('kpi-direcao-geral').textContent = fmtNum(kpis.total_direcao_geral || 0);
        document.getElementById('kpi-direcao-nacional').textContent = fmtNum(kpis.total_direcao_nacional || 0);
        document.getElementById('kpi-divizaun').textContent = fmtNum(kpis.total_divizaun || 0);
        document.getElementById('kpi-municipio').textContent = fmtNum(kpis.total_municipio || 0);

        const badgeWrap = document.getElementById('kpi-status-badges');
        if (badgeWrap) {
            const list = kpis.status_breakdown || [];
            if (list.length === 0) {
                badgeWrap.innerHTML = '<span class="badge bg-light text-muted border">Zero rejistu</span>';
            } else {
                badgeWrap.innerHTML = list.map(item => {
                    const cls = item.label === 'Ativu'
                        ? 'bg-success bg-opacity-10 text-success border border-success border-opacity-25'
                        : 'bg-secondary bg-opacity-10 text-dark border';
                    return `<span class="badge ${cls}" style="font-size:0.7rem;">${esc(item.label)}: ${fmtNum(item.total)}</span>`;
                }).join('');
            }
        }
    }

    function destroyChart(key) {
        if (charts[key]) {
            charts[key].destroy();
            charts[key] = null;
        }
    }

    function renderPieChart() {
        const canvas = document.getElementById('estPieChart');
        if (!canvas || !state.cachedStats) return;
        destroyChart('pie');

        const rows = state.cachedStats.charts.pie[state.pieTab] || [];
        const labels = rows.length ? rows.map(r => r.label) : ['La iha dadus'];
        const values = rows.length ? rows.map(r => Number(r.total)) : [0];
        const sum = values.reduce((a, b) => a + b, 0);

        charts.pie = new Chart(canvas, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: values,
                    backgroundColor: rows.length ? PALETTE : ['#e2e8f0'],
                    borderColor: '#ffffff',
                    borderWidth: 2,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '52%',
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => {
                                const val = Number(ctx.raw || 0);
                                const pct = sum > 0 ? ((val / sum) * 100).toFixed(1) : '0.0';
                                return ` ${ctx.label}: ${fmtNum(val)} (${pct}%)`;
                            }
                        }
                    }
                }
            }
        });
    }

    function renderBarChart() {
        const canvas = document.getElementById('estBarChart');
        if (!canvas || !state.cachedStats) return;
        destroyChart('bar');

        const rows = (state.cachedStats.charts.bar[state.barTab] || []).slice(0, 12);
        const labels = rows.map(r => r.label);
        const values = rows.map(r => Number(r.total));

        charts.bar = new Chart(canvas, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Totál Funsionárius',
                    data: values,
                    backgroundColor: '#0b3c68',
                    hoverBackgroundColor: '#0d6efd',
                    borderRadius: 6,
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: { beginAtZero: true, ticks: { precision: 0 } },
                    y: { ticks: { font: { size: 11 } } }
                },
                plugins: { legend: { display: false } }
            }
        });
    }

    function renderTimelineCharts() {
        if (!state.cachedStats) return;
        const tl = state.cachedStats.charts.timeline || { points: [], null_date_count: 0, date_field: state.dateField };
        const pts = tl.points || [];
        const labels = pts.map(p => p.period);
        const counts = pts.map(p => p.count);
        const cumulative = pts.map(p => p.cumulative);

        const noteEl = document.getElementById('est-timeline-note');
        if (noteEl) {
            const fieldLabel = tl.date_field === 'created_at' ? 'Data Rejistu Sistema' : 'Data Hahú Servisu';
            noteEl.textContent = pts.length > 0
                ? `Bazeia ba "${fieldLabel}" (${pts.length} períodu disponível${tl.null_date_count > 0 ? ', ' + tl.null_date_count + ' rejistu seidauk iha data' : ''}).`
                : `La iha rejistu ho "${fieldLabel}" ba filtru ida-ne'e.`;
        }

        // Line Chart
        const lineCanvas = document.getElementById('estLineChart');
        if (lineCanvas) {
            destroyChart('line');
            charts.line = new Chart(lineCanvas, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Entrada Foun',
                        data: counts,
                        borderColor: '#0d6efd',
                        backgroundColor: '#0d6efd',
                        borderWidth: 2.5,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        tension: 0.25,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
                    plugins: { legend: { display: false } }
                }
            });
        }

        // Area Chart
        const areaCanvas = document.getElementById('estAreaChart');
        if (areaCanvas) {
            destroyChart('area');
            charts.area = new Chart(areaCanvas, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Totál Akumuladu',
                        data: cumulative,
                        borderColor: '#0ea5e9',
                        backgroundColor: 'rgba(14, 165, 233, 0.22)',
                        fill: true,
                        borderWidth: 2.5,
                        pointRadius: 4,
                        tension: 0.3,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
                    plugins: { legend: { display: false } }
                }
            });
        }
    }

    function renderColumnChart() {
        const canvas = document.getElementById('estColumnChart');
        if (!canvas || !state.cachedStats) return;
        destroyChart('column');

        const rows = state.cachedStats.charts.column[state.colTab] || [];
        charts.column = new Chart(canvas, {
            type: 'bar',
            data: {
                labels: rows.map(r => r.label),
                datasets: [{
                    label: 'Funsionárius',
                    data: rows.map(r => Number(r.total)),
                    backgroundColor: rows.map((_, idx) => PALETTE[idx % PALETTE.length]),
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 } },
                    x: { ticks: { font: { size: 10 } } }
                },
                plugins: { legend: { display: false } }
            }
        });
    }

    function renderGeneralChart() {
        const canvas = document.getElementById('estGeneralChart');
        if (!canvas || !state.cachedStats) return;
        destroyChart('general');

        const rows = state.cachedStats.charts.general[state.genTab] || [];
        charts.general = new Chart(canvas, {
            type: 'bar',
            data: {
                labels: rows.map(r => r.label),
                datasets: [
                    {
                        label: 'Mane (Male)',
                        data: rows.map(r => Number(r.mane)),
                        backgroundColor: '#0b3c68',
                        borderRadius: 5,
                    },
                    {
                        label: 'Feto (Female)',
                        data: rows.map(r => Number(r.feto)),
                        backgroundColor: '#38bdf8',
                        borderRadius: 5,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 } },
                    x: { ticks: { font: { size: 10 } } }
                },
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 12 } }
                }
            }
        });
    }

    // =========================================================================
    // THREE.JS HISTOGRAM 3D ENGINE
    // =========================================================================
    const hist3d = {
        renderer: null,
        scene: null,
        camera: null,
        meshes: [],
        animId: null,
        theta: 0.55,
        phi: 0.95,
        radius: 14,
        isDragging: false,
        prevX: 0,
        prevY: 0,
        raycaster: null,
        pointer: null,
        initialized: false,
        webglFailed: false,
    };

    function update3DCamera() {
        if (!hist3d.camera) return;
        const r = hist3d.radius;
        hist3d.camera.position.x = r * Math.sin(hist3d.phi) * Math.sin(hist3d.theta);
        hist3d.camera.position.y = r * Math.cos(hist3d.phi);
        hist3d.camera.position.z = r * Math.sin(hist3d.phi) * Math.cos(hist3d.theta);
        hist3d.camera.lookAt(0, 1.4, 0);
    }

    function init3DScene() {
        const container = document.getElementById('est-3d-container');
        if (!container || hist3d.initialized || hist3d.webglFailed) return;
        if (typeof THREE === 'undefined') {
            hist3d.webglFailed = true;
            return;
        }

        try {
            const w = container.clientWidth || 640;
            const h = container.clientHeight || 400;

            hist3d.scene = new THREE.Scene();
            hist3d.camera = new THREE.PerspectiveCamera(45, w / h, 0.1, 100);
            update3DCamera();

            hist3d.renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
            hist3d.renderer.setSize(w, h);
            hist3d.renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
            container.appendChild(hist3d.renderer.domElement);

            // Lights
            hist3d.scene.add(new THREE.AmbientLight(0xffffff, 0.7));
            const dirLight = new THREE.DirectionalLight(0xffffff, 0.9);
            dirLight.position.set(8, 15, 10);
            hist3d.scene.add(dirLight);

            // Grid Floor
            const grid = new THREE.GridHelper(16, 16, 0x38bdf8, 0x1e4b7a);
            hist3d.scene.add(grid);

            hist3d.raycaster = new THREE.Raycaster();
            hist3d.pointer = new THREE.Vector2();

            const dom = hist3d.renderer.domElement;
            const tooltip = document.getElementById('est-3d-tooltip');

            dom.addEventListener('pointerdown', (e) => {
                hist3d.isDragging = true;
                hist3d.prevX = e.clientX;
                hist3d.prevY = e.clientY;
            });

            window.addEventListener('pointerup', () => {
                hist3d.isDragging = false;
            });

            dom.addEventListener('pointermove', (e) => {
                const rect = dom.getBoundingClientRect();
                if (hist3d.isDragging) {
                    const dx = e.clientX - hist3d.prevX;
                    const dy = e.clientY - hist3d.prevY;
                    hist3d.prevX = e.clientX;
                    hist3d.prevY = e.clientY;
                    hist3d.theta -= dx * 0.008;
                    hist3d.phi = Math.max(0.25, Math.min(1.45, hist3d.phi - dy * 0.008));
                    update3DCamera();
                }

                if (hist3d.meshes.length > 0 && tooltip) {
                    hist3d.pointer.x = ((e.clientX - rect.left) / rect.width) * 2 - 1;
                    hist3d.pointer.y = -((e.clientY - rect.top) / rect.height) * 2 + 1;
                    hist3d.raycaster.setFromCamera(hist3d.pointer, hist3d.camera);
                    const hits = hist3d.raycaster.intersectObjects(hist3d.meshes);
                    if (hits.length > 0) {
                        const info = hits[0].object.userData;
                        tooltip.innerHTML = `<strong>${esc(info.label)}</strong><br>Totál: ${fmtNum(info.count)} (${info.pct}%)`;
                        tooltip.style.left = (e.clientX - rect.left + 12) + 'px';
                        tooltip.style.top = (e.clientY - rect.top - 10) + 'px';
                        tooltip.style.display = 'block';
                    } else {
                        tooltip.style.display = 'none';
                    }
                }
            });

            dom.addEventListener('wheel', (e) => {
                e.preventDefault();
                hist3d.radius = Math.max(7, Math.min(24, hist3d.radius + e.deltaY * 0.01));
                update3DCamera();
            }, { passive: false });

            if (typeof ResizeObserver !== 'undefined') {
                new ResizeObserver(() => {
                    const nw = container.clientWidth || 640;
                    const nh = container.clientHeight || 400;
                    hist3d.camera.aspect = nw / nh;
                    hist3d.camera.updateProjectionMatrix();
                    hist3d.renderer.setSize(nw, nh);
                }).observe(container);
            }

            function animate() {
                hist3d.animId = requestAnimationFrame(animate);
                if (!hist3d.isDragging) {
                    hist3d.theta += 0.0012;
                    update3DCamera();
                }
                hist3d.renderer.render(hist3d.scene, hist3d.camera);
            }
            animate();
            hist3d.initialized = true;
        } catch (err) {
            hist3d.webglFailed = true;
        }
    }

    function renderHistogram3D() {
        if (!state.cachedStats) return;
        init3DScene();

        const dataObj = state.cachedStats.charts.histogram3d[state.histTab] || { available: false, bins: [] };
        const emptyOverlay = document.getElementById('est-3d-empty');
        const legendWrap = document.getElementById('est-3d-legend');

        // Remove previous 3D bars
        if (hist3d.scene) {
            hist3d.meshes.forEach(m => {
                hist3d.scene.remove(m);
                m.geometry.dispose();
                m.material.dispose();
            });
            hist3d.meshes = [];
        }

        if (!dataObj.available || !dataObj.bins || dataObj.bins.length === 0) {
            if (emptyOverlay) emptyOverlay.classList.remove('d-none');
            if (legendWrap) legendWrap.innerHTML = '';
            return;
        }

        if (emptyOverlay) emptyOverlay.classList.add('d-none');

        const bins = dataObj.bins;
        const maxVal = Math.max(...bins.map(b => b.count), 1);
        const totalValid = bins.reduce((a, b) => a + b.count, 0);
        const colors3d = [0x38bdf8, 0x0ea5e9, 0x0d6efd, 0x2563eb, 0x4f46e5, 0x14b8a6];

        if (hist3d.scene && !hist3d.webglFailed) {
            const spacing = 2.0;
            const startX = -((bins.length - 1) * spacing) / 2;

            bins.forEach((bin, idx) => {
                const height = Math.max(0.18, (bin.count / maxVal) * 5.2);
                const geom = new THREE.BoxGeometry(1.25, height, 1.25);
                const colorHex = colors3d[idx % colors3d.length];
                const mat = new THREE.MeshPhongMaterial({
                    color: colorHex,
                    specular: 0x93c5fd,
                    shininess: 65,
                });
                const mesh = new THREE.Mesh(geom, mat);
                mesh.position.set(startX + idx * spacing, height / 2, 0);
                mesh.userData = {
                    label: bin.label,
                    count: bin.count,
                    pct: totalValid > 0 ? ((bin.count / totalValid) * 100).toFixed(1) : '0.0',
                };
                hist3d.scene.add(mesh);
                hist3d.meshes.push(mesh);
            });
        }

        if (legendWrap) {
            legendWrap.innerHTML = bins.map((bin, idx) => {
                const hex = '#' + colors3d[idx % colors3d.length].toString(16).padStart(6, '0');
                const pct = totalValid > 0 ? ((bin.count / totalValid) * 100).toFixed(1) : '0.0';
                return `<span class="badge bg-light text-dark border px-3 py-2 d-inline-flex align-items-center gap-2">
                    <span style="width:10px;height:10px;border-radius:3px;background:${hex};display:inline-block;"></span>
                    <strong>${esc(bin.label)}:</strong> ${fmtNum(bin.count)} (${pct}%)
                </span>`;
            }).join('');
        }
    }

    // =========================================================================
    // DATA TABLE RENDERING & COLUMN VISIBILITY
    // =========================================================================
    function applyColumnVisibility() {
        document.querySelectorAll('#est-data-table [data-col]').forEach(el => {
            const col = el.getAttribute('data-col');
            if (state.hiddenCols.has(col)) {
                el.classList.add('d-none');
            } else {
                el.classList.remove('d-none');
            }
        });
    }

    function renderTable(res) {
        const tbody = document.getElementById('est-table-body');
        const summary = document.getElementById('est-table-summary');
        const pageInfo = document.getElementById('est-pagination-info');
        const pageLinks = document.getElementById('est-pagination-links');

        const rows = res.data || [];
        if (summary) {
            summary.textContent = `Totál ${fmtNum(res.total)} funsionárius hetan iha baze de dadus`;
        }
        if (pageInfo) {
            pageInfo.textContent = res.total > 0
                ? `Hatudu ${fmtNum(res.from)}–${fmtNum(res.to)} husi ${fmtNum(res.total)} rejistu`
                : 'La iha rejistu';
        }

        if (!tbody) return;

        if (rows.length === 0) {
            tbody.innerHTML = `<tr><td colspan="12" class="text-center py-4 text-muted">La iha dadus funsionáriu tuir filtru ka buka ida-ne'e.</td></tr>`;
        } else {
            tbody.innerHTML = rows.map(r => {
                const statusBadge = r.status_servisu === 'Ativu'
                    ? 'bg-success bg-opacity-10 text-success border border-success border-opacity-25'
                    : (r.status_servisu === 'Falecidu' ? 'bg-danger bg-opacity-10 text-danger border border-danger' : 'bg-warning bg-opacity-10 text-dark border');

                const diresaunStr = [r.diresaun_geral, r.diresaun_nacional].filter(Boolean).join(' / ') || '-';
                const geoStr = [r.municipio_hela, r.posto_hela, r.suco_hela].filter(Boolean).join(' / ') || '-';

                return `<tr>
                    <td data-col="numero_id"><span class="badge bg-secondary font-monospace">${esc(r.numero_id || '-')}</span></td>
                    <td data-col="naran_kompletu">
                        <div class="fw-semibold text-dark">${esc(r.naran_kompletu || '-')}</div>
                        <small class="text-muted">${esc(r.relasaun_juridiku || '')} ${r.grau ? '• Grau ' + esc(r.grau) : ''}</small>
                    </td>
                    <td data-col="sexo">
                        <span class="badge ${r.sexo === 'MANE' ? 'bg-primary' : 'bg-info text-dark'}">${esc(r.sexo || '-')}</span>
                    </td>
                    <td data-col="idade">${r.idade !== null && r.idade !== undefined ? esc(r.idade) + ' tinan' : '-'}</td>
                    <td data-col="diresaun" class="small">${esc(diresaunStr)}</td>
                    <td data-col="departamento" class="small">${esc(r.departamento || '-')}</td>
                    <td data-col="municipio" class="small">${esc(geoStr)}</td>
                    <td data-col="cargo" class="small">${esc(r.cargo || r.kargo_actual || '-')}</td>
                    <td data-col="status_servisu"><span class="badge ${statusBadge}">${esc(r.status_servisu || '-')}</span></td>
                    <td data-col="data_comesa_servisu" class="small">${esc(r.data_comesa_servisu || '-')}</td>
                    <td data-col="net_pay" class="small fw-semibold">$${Number(r.net_pay || 0).toFixed(2)}</td>
                    <td class="text-end">
                        <button type="button" class="btn btn-sm btn-outline-primary est-btn-detail" data-id="${r.id}" title="Haree Detallu">
                            <i class="bi bi-eye-fill me-1"></i>Detallu
                        </button>
                    </td>
                </tr>`;
            }).join('');
        }

        applyColumnVisibility();

        // Pagination links
        if (pageLinks) {
            const cur = res.current_page;
            const last = res.last_page;
            let html = '';
            html += `<li class="page-item ${cur <= 1 ? 'disabled' : ''}">
                <a class="page-link est-page-btn" href="#" data-page="${cur - 1}">&laquo;</a>
            </li>`;
            for (let p = 1; p <= last; p++) {
                if (p === 1 || p === last || (p >= cur - 2 && p <= cur + 2)) {
                    html += `<li class="page-item ${p === cur ? 'active' : ''}">
                        <a class="page-link est-page-btn" href="#" data-page="${p}">${p}</a>
                    </li>`;
                } else if (p === cur - 3 || p === cur + 3) {
                    html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                }
            }
            html += `<li class="page-item ${cur >= last ? 'disabled' : ''}">
                <a class="page-link est-page-btn" href="#" data-page="${cur + 1}">&raquo;</a>
            </li>`;
            pageLinks.innerHTML = html;
        }
    }

    // =========================================================================
    // DATA FETCHING
    // =========================================================================
    async function fetchStats() {
        const refreshIcon = document.getElementById('est-refresh-icon');
        if (refreshIcon) refreshIcon.classList.add('spinner-border', 'spinner-border-sm');

        try {
            const params = buildQueryParams(false);
            const res = await fetch(`${ROUTES.stats}?${params.toString()}`, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            });
            if (!res.ok) throw new Error('HTTP ' + res.status);
            const data = await res.json();
            state.cachedStats = data;

            const srcBadge = document.getElementById('est-source-badge');
            if (srcBadge) srcBadge.innerHTML = `<i class="bi bi-database-check me-1"></i>Tabela: ${esc(data.source_table)}`;

            const updEl = document.getElementById('est-last-updated');
            if (updEl) updEl.innerHTML = `<i class="bi bi-clock me-1"></i>Atualiza: ${esc(data.timestamp)}`;

            renderFilterDropdowns(data.filters);
            renderKpis(data.kpis);
            renderPieChart();
            renderBarChart();
            renderTimelineCharts();
            renderColumnChart();
            renderGeneralChart();
            renderHistogram3D();
        } catch (err) {
            console.error('Erro karrega estatístika:', err);
        } finally {
            if (refreshIcon) refreshIcon.classList.remove('spinner-border', 'spinner-border-sm');
        }
    }

    async function fetchTable() {
        try {
            const params = buildQueryParams(true);
            const res = await fetch(`${ROUTES.table}?${params.toString()}`, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            });
            if (!res.ok) throw new Error('HTTP ' + res.status);
            const data = await res.json();
            renderTable(data);
        } catch (err) {
            console.error('Erro karrega tabela:', err);
        }
    }

    function refreshAll() {
        syncFilterBadge();
        updateExportLinks();
        fetchStats();
        fetchTable();
    }

    async function openDetailModal(id) {
        const modalEl = document.getElementById('estDetailModal');
        const bodyEl = document.getElementById('est-detail-body');
        const linkEl = document.getElementById('est-detail-profile-link');
        if (!modalEl || !bodyEl) return;

        bodyEl.innerHTML = '<div class="text-center py-4 text-muted"><span class="spinner-border spinner-border-sm me-2"></span>Karrega detallu...</div>';
        const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        modal.show();

        try {
            const res = await fetch(`${ROUTES.detailBase}/${id}`, {
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) throw new Error('HTTP ' + res.status);
            const json = await res.json();
            const r = json.record;
            if (linkEl) linkEl.href = json.profile_url;

            const rows = [
                ['Númeru ID', r.numero_id],
                ['Naran Kompletu', [r.titlu, r.naran_kompletu].filter(Boolean).join(' ')],
                ['Jéneru', r.sexo],
                ['Data Moris / Idade', `${r.data_moris || '-'} (${r.idade ?? '-'} tinan)`],
                ['Diresaun Jerál', r.diresaun_geral],
                ['Diresaun Nasionál', r.diresaun_nacional],
                ['Divizaun / Departamentu', r.departamento],
                ['Secção', r.seccao],
                ['Kargu', r.cargo || r.kargo_actual],
                ['Kategoria / Relasaun', [r.categoria, r.relasaun_juridiku].filter(Boolean).join(' • ')],
                ['Status Servisu', r.status_servisu],
                ['Grau & Eskalaun', [r.grau ? 'Grau ' + r.grau : null, r.escalao].filter(Boolean).join(' / ')],
                ['Munisípiu / Posto', [r.municipio_hela, r.posto_hela].filter(Boolean).join(' / ')],
                ['Suco / Aldeia', [r.suco_hela, r.aldeia_hela].filter(Boolean).join(' / ')],
                ['Data Hahú Servisu', `${r.data_comesa_servisu || '-'} (${r.tinan_servisu !== null ? r.tinan_servisu + ' tinan' : '-'})`],
                ['Habilitasaun', r.habilitacao_literaria],
                ['Vensimentu Líquidu', `$${Number(r.net_pay || 0).toFixed(2)}`],
                ['Telemóvel / Email', [r.numero_mobile, r.email].filter(Boolean).join(' • ')],
            ];

            bodyEl.innerHTML = `<div class="row g-2">
                ${rows.map(([label, val]) => `
                    <div class="col-12 col-md-6">
                        <div class="p-2 border rounded bg-light h-100">
                            <div class="text-muted" style="font-size:0.72rem;font-weight:700;text-transform:uppercase;">${esc(label)}</div>
                            <div class="fw-semibold text-dark small mt-1">${esc(val || '-')}</div>
                        </div>
                    </div>
                `).join('')}
            </div>`;
        } catch (err) {
            bodyEl.innerHTML = '<div class="alert alert-danger mb-0">Labele karrega detallu funsionáriu.</div>';
        }
    }

    // =========================================================================
    // EVENT LISTENERS
    // =========================================================================
    const filterMap = [
        ['flt-diresaun-geral', 'diresaun_geral'],
        ['flt-diresaun-nacional', 'diresaun_nacional'],
        ['flt-departamento', 'departamento'],
        ['flt-municipio', 'municipio'],
        ['flt-posto', 'posto'],
        ['flt-suco', 'suco'],
        ['flt-aldeia', 'aldeia'],
        ['flt-sexo', 'sexo'],
        ['flt-status', 'status'],
        ['flt-tinan', 'tinan'],
    ];

    function readFilterInputs() {
        filterMap.forEach(([elId, key]) => {
            const el = document.getElementById(elId);
            state.filters[key] = el ? el.value : '';
        });
    }

    // Cascading resets when parent hierarchy changes
    document.getElementById('flt-diresaun-geral')?.addEventListener('change', () => {
        document.getElementById('flt-diresaun-nacional').value = '';
        document.getElementById('flt-departamento').value = '';
        readFilterInputs();
        state.table.page = 1;
        refreshAll();
    });
    document.getElementById('flt-diresaun-nacional')?.addEventListener('change', () => {
        document.getElementById('flt-departamento').value = '';
        readFilterInputs();
        state.table.page = 1;
        refreshAll();
    });
    document.getElementById('flt-municipio')?.addEventListener('change', () => {
        document.getElementById('flt-posto').value = '';
        document.getElementById('flt-suco').value = '';
        document.getElementById('flt-aldeia').value = '';
        readFilterInputs();
        state.table.page = 1;
        refreshAll();
    });
    document.getElementById('flt-posto')?.addEventListener('change', () => {
        document.getElementById('flt-suco').value = '';
        document.getElementById('flt-aldeia').value = '';
        readFilterInputs();
        state.table.page = 1;
        refreshAll();
    });
    document.getElementById('flt-suco')?.addEventListener('change', () => {
        document.getElementById('flt-aldeia').value = '';
        readFilterInputs();
        state.table.page = 1;
        refreshAll();
    });

    ['flt-departamento', 'flt-aldeia', 'flt-sexo', 'flt-status', 'flt-tinan'].forEach(id => {
        document.getElementById(id)?.addEventListener('change', () => {
            readFilterInputs();
            state.table.page = 1;
            refreshAll();
        });
    });

    document.getElementById('est-global-filter-form')?.addEventListener('submit', function (e) {
        e.preventDefault();
        readFilterInputs();
        state.table.page = 1;
        refreshAll();
    });

    document.getElementById('est-btn-reset')?.addEventListener('click', function () {
        filterMap.forEach(([elId, key]) => {
            state.filters[key] = '';
            const el = document.getElementById(elId);
            if (el) el.value = '';
        });
        state.table.search = '';
        const sEl = document.getElementById('est-table-search');
        if (sEl) sEl.value = '';
        state.table.page = 1;
        refreshAll();
    });

    document.getElementById('est-btn-refresh')?.addEventListener('click', refreshAll);

    // Chart Tabs
    document.querySelectorAll('#est-pie-tabs [data-pie]').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('#est-pie-tabs [data-pie]').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            state.pieTab = this.dataset.pie;
            renderPieChart();
        });
    });

    document.querySelectorAll('#est-bar-tabs [data-bar]').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('#est-bar-tabs [data-bar]').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            state.barTab = this.dataset.bar;
            renderBarChart();
        });
    });

    document.querySelectorAll('#est-col-tabs [data-col]').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('#est-col-tabs [data-col]').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            state.colTab = this.dataset.col;
            renderColumnChart();
        });
    });

    document.querySelectorAll('#est-gen-tabs [data-gen]').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('#est-gen-tabs [data-gen]').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            state.genTab = this.dataset.gen;
            renderGeneralChart();
        });
    });

    document.querySelectorAll('#est-3d-tabs [data-hist]').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('#est-3d-tabs [data-hist]').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            state.histTab = this.dataset.hist;
            renderHistogram3D();
        });
    });

    document.getElementById('est-3d-reset')?.addEventListener('click', () => {
        hist3d.theta = 0.55;
        hist3d.phi = 0.95;
        hist3d.radius = 14;
        update3DCamera();
    });

    document.getElementById('est-timeline-field')?.addEventListener('change', function () {
        state.dateField = this.value;
        fetchStats();
    });

    document.querySelectorAll('#est-timeline-granularity [data-gran]').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('#est-timeline-granularity [data-gran]').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            state.granularity = this.dataset.gran;
            fetchStats();
        });
    });

    // DataTable Search, Per-Page, Sort, Pagination, Column Visibility, Detail
    let searchTimer = null;
    document.getElementById('est-table-search')?.addEventListener('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => {
            state.table.search = this.value;
            state.table.page = 1;
            updateExportLinks();
            fetchTable();
        }, 300);
    });

    document.getElementById('est-table-perpage')?.addEventListener('change', function () {
        state.table.per_page = Number(this.value) || 10;
        state.table.page = 1;
        fetchTable();
    });

    document.querySelectorAll('#est-data-table .est-sortable').forEach(th => {
        th.addEventListener('click', function () {
            const col = this.dataset.sort;
            if (state.table.sort_by === col) {
                state.table.sort_dir = state.table.sort_dir === 'asc' ? 'desc' : 'asc';
            } else {
                state.table.sort_by = col;
                state.table.sort_dir = 'asc';
            }
            state.table.page = 1;
            fetchTable();
        });
    });

    document.querySelectorAll('.est-col-toggle').forEach(cb => {
        cb.addEventListener('change', function () {
            const col = this.dataset.col;
            if (this.checked) {
                state.hiddenCols.delete(col);
            } else {
                state.hiddenCols.add(col);
            }
            applyColumnVisibility();
        });
    });

    document.getElementById('est-pagination-links')?.addEventListener('click', function (e) {
        const btn = e.target.closest('.est-page-btn');
        if (!btn) return;
        e.preventDefault();
        const page = Number(btn.dataset.page);
        if (page > 0) {
            state.table.page = page;
            fetchTable();
        }
    });

    document.getElementById('est-table-body')?.addEventListener('click', function (e) {
        const btn = e.target.closest('.est-btn-detail');
        if (!btn) return;
        openDetailModal(btn.dataset.id);
    });

    // Initial load
    refreshAll();
});
</script>
