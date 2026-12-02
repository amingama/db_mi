<!DOCTYPE html>
<html lang="tet">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatóriu Jerál Funsionáriu MI - RDTL</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            color: #000;
            background-color: #fff;
            padding: 20px;
        }

        .official-header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .official-title {
            font-size: 16pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }

        .official-sub {
            font-size: 12pt;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 2px;
        }

        .official-dept {
            font-size: 11pt;
            font-style: italic;
        }

        .report-title {
            font-size: 13pt;
            font-weight: bold;
            text-decoration: underline;
            text-align: center;
            margin-bottom: 15px;
            text-transform: uppercase;
        }

        table.report-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9.5pt;
        }

        table.report-table th, table.report-table td {
            border: 1px solid #444;
            padding: 5px 6px;
        }

        table.report-table th {
            background-color: #f0f0f0;
            text-align: center;
            font-weight: bold;
        }

        .signature-section {
            margin-top: 40px;
            page-break-inside: avoid;
        }

        @media print {
            .no-print {
                display: none !important;
            }
            body {
                padding: 0;
            }
            @page {
                size: A4 landscape;
                margin: 12mm;
            }
        }
    </style>
</head>
<body>

    <!-- Print Control Bar -->
    <div class="no-print d-flex justify-content-between align-items-center bg-light p-3 border rounded-3 mb-4 shadow-sm">
        <div>
            <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-printer me-2"></i>Visualizasaun Impressaun / Esporta ba PDF</h6>
            <small class="text-muted">Ita-boot bele imprime dokumentu ne'e ka salva hanesan PDF uza funsaun navegador (Print -> Save as PDF).</small>
        </div>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-primary px-4">
                <i class="bi bi-printer-fill me-1"></i>Imprime / Salva PDF
            </button>
            <button onclick="window.close()" class="btn btn-outline-secondary">
                Taka Pajina
            </button>
        </div>
    </div>

    <!-- Official Header -->
    <div class="official-header">
        <div class="official-title">REPÚBLICA DEMOCRÁTICA DE TIMOR-LESTE</div>
        <div class="official-sub">MINISTÉRIO DO INTERIOR</div>
        <div class="official-dept">DIRECÇÃO NACIONAL DE RECURSOS HUMANOS (DNRH)</div>
    </div>

    <!-- Report Subheading -->
    <div class="report-title">
        RELATÓRIU JERÁL DADOS FUNSIONÁRIU & SERVIDÓR PÚBLIKU
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3" style="font-size: 10pt;">
        <div>
            Data Relatóriu: <strong>{{ date('d/m/Y') }}</strong> | Totál Rejistu: <strong>{{ $funcionarios->count() }} funsionáriu</strong>
        </div>
        <div>
            Totál Vensimentu Salariál: <strong>${{ number_format($funcionarios->sum('vencimento_salario'), 2) }}</strong>
        </div>
    </div>

    <!-- Report Table -->
    <table class="report-table">
        <thead>
            <tr>
                <th style="width: 30px;">No.</th>
                <th style="width: 75px;">Númeru ID</th>
                <th>Naran Kompletu</th>
                <th style="width: 45px;">Jén.</th>
                <th>Munisípiu</th>
                <th>Relasaun Jurídiku</th>
                <th>Kargu / Pozisaun</th>
                <th>Diresaun & Dept</th>
                <th style="width: 60px;">Grau/Esk.</th>
                <th style="width: 70px;">Vensimentu</th>
                <th style="width: 80px;">Telemóvel</th>
                <th style="width: 60px;">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($funcionarios as $idx => $f)
            <tr>
                <td style="text-align: center;">{{ $idx + 1 }}</td>
                <td style="text-align: center; font-family: monospace;">{{ $f->numero_id }}</td>
                <td><strong>{{ $f->titlu ? $f->titlu . ' ' : '' }}{{ $f->naran_kompletu }}</strong></td>
                <td style="text-align: center;">{{ $f->sexo === 'MANE' ? 'M' : 'F' }}</td>
                <td>{{ $f->municipio_hela ?? 'Díli' }}</td>
                <td>{{ $f->relasaun_juridiku }}</td>
                <td>{{ $f->cargo ?? '-' }}</td>
                <td>
                    @if($f->diresaun_geral)
                        <span style="font-size: 8pt; color: #4b5563;">{{ $f->diresaun_geral }}</span><br>
                    @endif
                    <strong>{{ $f->diresaun_nacional ?? '-' }}</strong>
                    @if($f->departamentu)
                        <br><span style="font-size: 8pt; color: #6b7280;">{{ $f->departamentu }}</span>
                    @endif
                </td>
                <td style="text-align: center;">{{ $f->grau ?? '-' }}-{{ $f->escalao ?? '-' }}</td>
                <td style="text-align: right; font-weight: bold;">${{ number_format($f->vencimento_salario, 2) }}</td>
                <td>{{ $f->numero_mobile ?? '-' }}</td>
                <td style="text-align: center;">{{ $f->status_servisu }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Signature Section -->
    <div class="signature-section row mt-5">
        <div class="col-6">
            <p class="mb-1" style="font-size: 10pt;">Verifika husi:</p>
            <p class="mb-5 fw-bold" style="font-size: 10pt;">Ofisiál de Recursos Humanos</p>
            <p class="mt-4" style="font-size: 10pt;">(____________________________)</p>
        </div>

        <div class="col-6 text-end">
            <p class="mb-1" style="font-size: 10pt;">Díli, {{ date('d') }} de {{ date('M') }} de {{ date('Y') }}</p>
            <p class="mb-5 fw-bold" style="font-size: 10pt;">Director Nacional de Recursos Humanos</p>
            <p class="mt-4" style="font-size: 10pt;">(____________________________)</p>
        </div>
    </div>

</body>
</html>
