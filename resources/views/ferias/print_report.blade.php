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
            size: A4 portrait;
            margin: 14mm;
        }
        body {
            background: #e2e8f0;
            font-family: "Times New Roman", Times, serif;
            color: #000;
        }
        .a4-portrait-sheet {
            width: 210mm;
            min-height: 297mm;
            margin: 14px auto;
            padding: 14mm;
            background: #ffffff;
            box-shadow: 0 8px 26px rgba(15, 23, 42, 0.2);
            box-sizing: border-box;
        }
        .kop-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 2.5px solid #0b3c68;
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
            .a4-portrait-sheet { width: auto; min-height: auto; margin: 0; padding: 0; box-shadow: none; }
        }
    </style>
</head>
<body>
    <div class="bg-dark text-white p-2 px-4 no-print d-flex justify-content-between align-items-center" style="font-family: system-ui, sans-serif;">
        <div class="fw-bold small"><i class="bi bi-calendar-check-fill text-warning me-2"></i>{{ $title }} (A4 Portrait)</div>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-warning btn-sm fw-bold text-dark"><i class="bi bi-printer-fill me-1"></i>Print</button>
            <a href="{{ route('ferias.relatoriu.pdf', request()->query()) }}" class="btn btn-danger btn-sm"><i class="bi bi-file-earmark-pdf-fill me-1"></i>Download PDF</a>
            <button onclick="window.close()" class="btn btn-outline-light btn-sm">Taka</button>
        </div>
    </div>

    <div class="a4-portrait-sheet">
        <div class="kop-header">
            <img src="{{ asset('images/logo_rdtl.png') }}" alt="RDTL" class="kop-logo">
            <div class="text-center" style="line-height: 1.2;">
                <div class="fw-bold" style="color: #0b3c68; font-size: 11.5pt;">REPÚBLICA DEMOCRÁTICA DE TIMOR-LESTE</div>
                <div class="fw-bold" style="color: #0b3c68; font-size: 9.5pt;">IX GOVERNO CONSTITUCIONAL</div>
                <div class="fw-bold" style="color: #d96b08; font-size: 11pt;">MINISTÉRIO DO INTERIOR</div>
                <div style="font-size: 8.5pt; color: #334155;">Direção-Geral de Administração e Finanças &bull; Módulo Mapa Férias</div>
            </div>
            <img src="{{ asset('images/logo_mi.png') }}" alt="MI" class="kop-logo">
        </div>

        <h5 class="text-center fw-bold text-decoration-underline mb-1">{{ $title }}</h5>
        <div class="text-center small text-muted mb-3">Data Impresaun: {{ now('Asia/Dili')->format('d/m/Y H:i') }}</div>

        @if(!empty($employee))
            <table class="table table-sm table-borderless small mb-3" style="font-size: 9.5pt;">
                <tr>
                    <td style="width: 140px;">Naran Kompletu:</td>
                    <td><strong>{{ $employee->naran_kompletu }}</strong></td>
                    <td style="width: 120px;">Númeru ID:</td>
                    <td><strong>{{ $employee->numero_id }}</strong></td>
                </tr>
                <tr>
                    <td>Diresaun Jerál:</td>
                    <td>{{ $employee->diresaun_geral ?? '-' }}</td>
                    <td>Kargo Actual:</td>
                    <td>{{ $employee->kargo_actual ?: ($employee->cargo ?: '-') }}</td>
                </tr>
            </table>
        @endif

        <table class="table table-bordered table-sm align-middle" style="font-size: 9pt;">
            <thead class="table-light">
                <tr>
                    <th class="text-center">No.</th>
                    <th>Naran Kompletu</th>
                    <th>Loron Hahu</th>
                    <th>Data Remata</th>
                    <th class="text-center">Total Loron</th>
                    <th>Hahu Servico</th>
                    <th class="text-end">Total Licenca</th>
                    <th class="text-end">Restu Licenca</th>
                </tr>
            </thead>
            <tbody>
                @forelse($records as $idx => $rec)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td class="fw-bold">{{ $rec->funcionario?->naran_kompletu ?? '-' }}</td>
                        <td>{{ $rec->loron_hahu?->format('d/m/Y') ?? '-' }}</td>
                        <td>{{ $rec->data_remata?->format('d/m/Y') ?? '-' }}</td>
                        <td class="text-center fw-bold">{{ $rec->total_loron }}</td>
                        <td>{{ $rec->data_hahu_servico?->format('d/m/Y') ?? '-' }}</td>
                        <td class="text-end">{{ (int)$rec->total_loron_licenca }}</td>
                        <td class="text-end fw-bold {{ (int)$rec->restu_loron_licenca < 0 ? 'text-danger' : '' }}">{{ (int)$rec->restu_loron_licenca }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center py-3 text-muted">La iha dadus.</td></tr>
                @endforelse
            </tbody>
            <tfoot class="table-light fw-bold">
                <tr>
                    <td colspan="4" class="text-end">TOTÁL GERAL:</td>
                    <td class="text-center">{{ $records->sum('total_loron') }}</td>
                    <td></td>
                    <td class="text-end">{{ (int)$records->sum('total_loron_licenca') }}</td>
                    <td class="text-end">{{ (int)$records->sum('restu_loron_licenca') }}</td>
                </tr>
            </tfoot>
        </table>

        <div class="row mt-5 pt-4 small">
            <div class="col-6">
                <div>Preparadu husi (Administradór),</div>
                <div style="height: 50px;"></div>
                <div>_______________________________________</div>
                <div>Data: {{ now('Asia/Dili')->format('d/m/Y') }}</div>
            </div>
            <div class="col-6 text-end">
                <div>Aprovadu husi (Diretór Recursos Humanos),</div>
                <div style="height: 50px;"></div>
                <div>_______________________________________</div>
                <div>Data: {{ now('Asia/Dili')->format('d/m/Y') }}</div>
            </div>
        </div>
    </div>

    @if(!empty($autoPrint))
    <script>
        window.addEventListener('load', function () {
            setTimeout(function () { window.print(); }, 350);
        });
    </script>
    @endif
</body>
</html>
