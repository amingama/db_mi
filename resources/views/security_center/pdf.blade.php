<!DOCTYPE html>
<html lang="tet">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatóriu Auditoria Seguransa - Ministério do Interior RDTL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: "Segoe UI", Arial, sans-serif; color: #111827; padding: 20px; }
        .hdr { border-bottom: 3px solid #0b3c68; padding-bottom: 10px; margin-bottom: 16px; text-align: center; }
        table.rep { width: 100%; border-collapse: collapse; font-size: 9pt; margin-bottom: 18px; }
        table.rep th, table.rep td { border: 1px solid #cbd5e1; padding: 5px 7px; }
        table.rep th { background: #0b3c68; color: #fff; }
        @media print { .no-print { display: none !important; } @page { size: A4 landscape; margin: 10mm; } }
    </style>
</head>
<body>
    <div class="no-print d-flex justify-content-between align-items-center bg-light p-3 border rounded mb-3">
        <strong class="small">SYSTEM SECURITY CENTER — RELATÓRIU PDF</strong>
        <div>
            <button onclick="window.print()" class="btn btn-primary btn-sm">Imprime / Salva PDF</button>
            <button onclick="window.close()" class="btn btn-outline-secondary btn-sm">Taka</button>
        </div>
    </div>

    <div class="hdr">
        <h5 class="fw-bold mb-0">REPÚBLICA DEMOCRÁTICA DE TIMOR-LESTE — MINISTÉRIO DO INTERIOR</h5>
        <div class="small text-muted">SYSTEM SECURITY AUDIT & VULNERABILITY REPORT ({{ now('Asia/Dili')->format('d/m/Y H:i') }})</div>
    </div>

    <p class="small">
        <strong>Overall Score:</strong> {{ $eval['overall_score'] }}% |
        <strong>PASS:</strong> {{ $eval['pass_count'] }} |
        <strong>WARNING:</strong> {{ $eval['warning_count'] }} |
        <strong>FAIL:</strong> {{ $eval['fail_count'] }} |
        <strong>NOT TESTED:</strong> {{ $eval['not_tested_count'] }} |
        <strong>DB Account:</strong> {{ $dbInfo['username'] }}&#64;{{ $dbInfo['host'] }}
    </p>

    <h6 class="fw-bold">1. Security Controls Verification</h6>
    <table class="rep">
        <thead><tr><th>Code</th><th>Module</th><th>Control</th><th>Status</th><th>Evidence</th></tr></thead>
        <tbody>
            @foreach($eval['checks'] as $c)
                <tr><td>{{ $c['code'] }}</td><td>{{ $c['module'] }}</td><td>{{ $c['control'] }}</td><td><strong>{{ $c['status'] }}</strong></td><td>{{ $c['evidence'] }}</td></tr>
            @endforeach
        </tbody>
    </table>

    <h6 class="fw-bold">2. Vulnerability Risk Register</h6>
    <table class="rep">
        <thead><tr><th>ID</th><th>Vulnerability</th><th>Module</th><th>Risk</th><th>Status</th><th>Solution</th></tr></thead>
        <tbody>
            @foreach($vulns as $v)
                <tr><td>{{ $v['id'] }}</td><td>{{ $v['name'] }}</td><td>{{ $v['module'] }}</td><td><strong>{{ $v['risk'] }}</strong></td><td>{{ $v['status'] }}</td><td>{{ $v['solution'] }}</td></tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
