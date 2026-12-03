<!DOCTYPE html>
<html lang="tet">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} - Ministério do Interior</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        @page {
            size: A4 landscape;
            margin: 12mm;
        }
        body {
            background: #f1f5f9;
            font-family: Arial, "Segoe UI", sans-serif;
            color: #0f172a;
        }
        .report-sheet {
            background: #ffffff;
            max-width: 297mm;
            margin: 16px auto;
            padding: 12mm 14mm;
            box-shadow: 0 6px 24px rgba(15, 23, 42, 0.14);
        }
        .kop-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 3px solid #0b3c68;
            padding-bottom: 8px;
            margin-bottom: 14px;
        }
        .kop-logo {
            width: 56px;
            height: 56px;
            object-fit: contain;
        }
        @media print {
            body { background: #fff !important; }
            .no-print { display: none !important; }
            .report-sheet { margin: 0; padding: 0; box-shadow: none; max-width: 100%; }
        }
    </style>
</head>
<body>
    <div class="bg-dark text-white p-2 px-4 no-print d-flex justify-content-between align-items-center">
        <div class="fw-bold small"><i class="bi bi-file-earmark-bar-graph text-warning me-2"></i>{{ $title }}</div>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-warning btn-sm fw-bold text-dark"><i class="bi bi-printer-fill me-1"></i>Print</button>
            <a href="{{ route('kontratu.report_pdf', request()->query()) }}" class="btn btn-danger btn-sm"><i class="bi bi-file-earmark-pdf-fill me-1"></i>Download PDF</a>
            <button onclick="window.close()" class="btn btn-outline-light btn-sm">Taka</button>
        </div>
    </div>

    <div class="report-sheet">
        <div class="kop-header">
            <img src="{{ asset('images/logo_rdtl.png') }}" alt="RDTL" class="kop-logo">
            <div class="text-center">
                <div class="fw-bold" style="color: #0b3c68; font-size: 13pt;">REPÚBLICA DEMOCRÁTICA DE TIMOR-LESTE &bull; IX GOVERNO CONSTITUCIONAL</div>
                <div class="fw-bold" style="color: #d96b08; font-size: 12pt;">MINISTÉRIO DO INTERIOR</div>
                <div class="small text-muted">Direção-Geral de Administração e Finanças &bull; {{ $title }}</div>
                <div style="font-size: 0.75rem;" class="text-muted">Data Impresaun: {{ now('Asia/Dili')->format('d/m/Y H:i') }}</div>
            </div>
            <img src="{{ asset('images/logo_mi.png') }}" alt="MI" class="kop-logo">
        </div>

        @if($isHistory)
            <table class="table table-bordered table-sm align-middle small">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Númeru ID</th>
                        <th>Naran Completu</th>
                        <th>Klasifikasaun Servisu</th>
                        <th>Data Renova</th>
                        <th>Data Komesa Servisu</th>
                        <th>Data Remata Servisu</th>
                        <th>Razão Renova Kontratu</th>
                        <th>Data Emmisaun</th>
                        <th>Data Valido</th>
                        <th>Criador</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($histories as $i => $h)
                        @php $emp = $h->kontratu?->funcionario; @endphp
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td class="font-monospace">{{ $emp?->numero_id ?? '-' }}</td>
                            <td class="fw-semibold">{{ $emp?->naran_kompletu ?? '-' }}</td>
                            <td>{{ $h->kontratu?->klasifikasaun_servisu ?? '-' }}</td>
                            <td>{{ $h->data_renova ? $h->data_renova->format('d/m/Y') : '-' }}</td>
                            <td>{{ $h->data_komesa_servisu ? $h->data_komesa_servisu->format('d/m/Y') : '-' }}</td>
                            <td>{{ $h->data_remata_servisu ? $h->data_remata_servisu->format('d/m/Y') : '-' }}</td>
                            <td><span class="badge bg-info text-dark">{{ $h->razao_renova_kontratu ?? '-' }}</span></td>
                            <td>{{ $h->data_emmisaun ? $h->data_emmisaun->format('d/m/Y') : '-' }}</td>
                            <td>{{ $h->data_valido ? $h->data_valido->format('d/m/Y') : '-' }}</td>
                            <td>{{ $h->criador ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="11" class="text-center py-4 text-muted">La iha istóriku renova kontratu.</td></tr>
                    @endforelse
                </tbody>
            </table>
        @else
            <table class="table table-bordered table-sm align-middle small">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Númeru ID</th>
                        <th>Naran Completu</th>
                        <th>Klasifikasaun Servisu</th>
                        <th>Data Emmisaun</th>
                        <th>Data Valido</th>
                        <th>Data Komesa Servisu</th>
                        <th>Data Remata Servisu</th>
                        <th>Data Renova</th>
                        <th>Razão Renova</th>
                        <th class="text-end">Total Vencimentu ($)</th>
                        <th>Status Kontratu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contracts as $i => $k)
                        @php $emp = $k->funcionario; @endphp
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td class="font-monospace">{{ $emp?->numero_id ?? '-' }}</td>
                            <td class="fw-semibold">{{ $emp?->naran_kompletu ?? '-' }}</td>
                            <td>{{ $k->klasifikasaun_servisu ?? '-' }}</td>
                            <td>{{ $k->data_emmisaun ? $k->data_emmisaun->format('d/m/Y') : '-' }}</td>
                            <td>{{ $k->data_valido ? $k->data_valido->format('d/m/Y') : '-' }}</td>
                            <td>{{ $k->data_komesa_servisu ? $k->data_komesa_servisu->format('d/m/Y') : '-' }}</td>
                            <td>{{ $k->data_remata_servisu ? $k->data_remata_servisu->format('d/m/Y') : '-' }}</td>
                            <td>{{ $k->data_renova ? $k->data_renova->format('d/m/Y') : '-' }}</td>
                            <td>{{ $k->razao_renova_kontratu ?? '-' }}</td>
                            <td class="text-end font-monospace">${{ number_format((float)$k->total_vencimentu_por_mes, 2) }}</td>
                            <td class="fw-bold">{{ $k->status_kontratu }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="12" class="text-center py-4 text-muted">La iha dadus kontratu tuir filtru ne'ebé hili.</td></tr>
                    @endforelse
                </tbody>
            </table>
        @endif
    </div>
</body>
</html>
