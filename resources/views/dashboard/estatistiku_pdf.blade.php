<!DOCTYPE html>
<html lang="tet">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatóriu Dashboard Estatístiku Funsionárius - RDTL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            color: #111827;
            background-color: #ffffff;
            padding: 20px;
        }
        .official-header {
            text-align: center;
            border-bottom: 3px solid #0b3c68;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }
        .official-title {
            font-size: 15pt;
            font-weight: 800;
            color: #0b3c68;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .official-sub {
            font-size: 11.5pt;
            font-weight: 700;
            text-transform: uppercase;
        }
        .official-dept {
            font-size: 10pt;
            color: #4b5563;
        }
        .kpi-strip {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 8px;
            margin-bottom: 16px;
        }
        .kpi-box {
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 8px;
            text-align: center;
            background: #f8fafc;
        }
        .kpi-box .lbl {
            font-size: 7.5pt;
            color: #64748b;
            text-transform: uppercase;
            font-weight: 700;
        }
        .kpi-box .val {
            font-size: 13pt;
            font-weight: 800;
            color: #0b3c68;
        }
        table.report-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5pt;
        }
        table.report-table th, table.report-table td {
            border: 1px solid #cbd5e1;
            padding: 5px 6px;
        }
        table.report-table th {
            background-color: #0b3c68;
            color: #ffffff;
            text-align: left;
            font-weight: 600;
        }
        table.report-table tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }
        @media print {
            .no-print { display: none !important; }
            body { padding: 0; }
            @page { size: A4 landscape; margin: 10mm; }
        }
    </style>
</head>
<body>
    <div class="no-print d-flex justify-content-between align-items-center bg-light p-3 border rounded-3 mb-4 shadow-sm">
        <div>
            <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-file-earmark-pdf-fill text-danger me-2"></i>Esporta PDF - Dashboard Estatístiku Funsionárius</h6>
            <small class="text-muted">Uza funsaun "Print -> Save as PDF" atu rai relatóriu ida-ne'e.</small>
        </div>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-primary px-4">
                <i class="bi bi-printer-fill me-1"></i>Imprime / Salva PDF
            </button>
            <button onclick="window.close()" class="btn btn-outline-secondary">Taka</button>
        </div>
    </div>

    <div class="official-header">
        <div class="official-title">REPÚBLICA DEMOCRÁTICA DE TIMOR-LESTE</div>
        <div class="official-sub">MINISTÉRIO DO INTERIOR</div>
        <div class="official-dept">DASHBOARD ESTATÍSTIKU FUNSIONÁRIUS — RELATÓRIU OFISIÁL ({{ now('Asia/Dili')->format('d/m/Y H:i') }})</div>
    </div>

    @if(!empty($activeFilters))
        <div class="mb-3 p-2 border rounded bg-light small">
            <strong>Filtru Ativu:</strong>
            @foreach($activeFilters as $k => $v)
                <span class="badge bg-primary me-1">{{ $k }}: {{ $v }}</span>
            @endforeach
        </div>
    @endif

    <div class="kpi-strip">
        <div class="kpi-box"><div class="lbl">Totál</div><div class="val">{{ number_format($summary['total']) }}</div></div>
        <div class="kpi-box"><div class="lbl">Mane</div><div class="val">{{ number_format($summary['mane']) }}</div></div>
        <div class="kpi-box"><div class="lbl">Feto</div><div class="val">{{ number_format($summary['feto']) }}</div></div>
        <div class="kpi-box"><div class="lbl">Ativu</div><div class="val">{{ number_format($summary['ativu']) }}</div></div>
        <div class="kpi-box"><div class="lbl">Diresaun</div><div class="val">{{ number_format($summary['direcao']) }}</div></div>
        <div class="kpi-box"><div class="lbl">Divizaun</div><div class="val">{{ number_format($summary['divizaun']) }}</div></div>
        <div class="kpi-box"><div class="lbl">Munisípiu</div><div class="val">{{ number_format($summary['municipio']) }}</div></div>
    </div>

    <table class="report-table">
        <thead>
            <tr>
                <th>#</th>
                <th>ID</th>
                <th>Naran Kompletu</th>
                <th>Jéneru</th>
                <th>Idade</th>
                <th>Diresaun Jerál</th>
                <th>Diresaun Nasionál</th>
                <th>Divizaun / Departamentu</th>
                <th>Munisípiu / Posto / Suco</th>
                <th>Kargu</th>
                <th>Status</th>
                <th>Tinan Servisu</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $i => $r)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $r->numero_id ?? '-' }}</td>
                    <td><strong>{{ $r->naran_kompletu ?? '-' }}</strong></td>
                    <td>{{ $r->sexo ?? '-' }}</td>
                    <td>{{ $r->idade ?? '-' }}</td>
                    <td>{{ $r->diresaun_geral ?? '-' }}</td>
                    <td>{{ $r->diresaun_nacional ?? '-' }}</td>
                    <td>{{ $r->departamento ?? '-' }}</td>
                    <td>{{ collect([$r->municipio_hela ?? null, $r->posto_hela ?? null, $r->suco_hela ?? null])->filter()->implode(' / ') ?: '-' }}</td>
                    <td>{{ $r->cargo ?? ($r->kargo_actual ?? '-') }}</td>
                    <td>{{ $r->status_servisu ?? '-' }}</td>
                    <td>{{ $r->tinan_servisu !== null ? $r->tinan_servisu . ' tinan' : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="12" class="text-center py-3">La iha dadus funsionáriu tuir filtru ne'ebé hili.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
