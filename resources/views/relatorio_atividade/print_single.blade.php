<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Relatóriu Atividade Diária - {{ $report->naran_kompletu }} ({{ $report->data_atividade->format('d/m/Y') }})</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            color: #000;
            background: #fff;
            padding: 20px;
        }
        .header-title {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header-logo {
            width: 75px;
            height: 75px;
            object-fit: contain;
        }
        .section-title {
            background-color: #f0f0f0;
            font-weight: bold;
            padding: 4px 8px;
            margin-top: 15px;
            margin-bottom: 10px;
            border-left: 4px solid #0d6efd;
            font-size: 10.5pt;
            text-transform: uppercase;
        }
        .content-box {
            border: 1px solid #ccc;
            padding: 10px;
            border-radius: 4px;
            white-space: pre-wrap;
            line-height: 1.5;
            min-height: 60px;
            font-size: 10.5pt;
        }
        .sig-box {
            text-align: center;
            padding-top: 10px;
        }
        @media print {
            body { padding: 0; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>

    <!-- Print Button Floating Bar -->
    <div class="no-print mb-4 p-3 bg-light border rounded d-flex justify-content-between align-items-center">
        <div>
            <strong>Modu Imprime / PDF:</strong> Relatóriu Atividade Diária - {{ $report->naran_kompletu }}
        </div>
        <div>
            <button onclick="window.print()" class="btn btn-primary btn-sm me-2">
                <i class="bi bi-printer"></i> Imprime / Rai PDF
            </button>
            <button onclick="window.close()" class="btn btn-secondary btn-sm">
                Taka
            </button>
        </div>
    </div>

    <!-- Official Header -->
    <div class="header-title">
        <div class="d-flex align-items-center justify-content-center gap-3">
            <img src="{{ file_exists(public_path('images/logo_mi.jpg')) ? asset('images/logo_mi.jpg') : asset('images/logo_rdtl.png') }}" class="header-logo" alt="Logo">
            <div>
                <h5 class="mb-0 fw-bold text-uppercase" style="letter-spacing: 1px;">República Democrática de Timor-Leste</h5>
                <h6 class="mb-0 fw-bold text-uppercase">Ministério do Interior</h6>
                <div class="small text-muted mt-1 fw-bold text-uppercase">Relatóriu Atividade Diária Funsionáriu</div>
            </div>
        </div>
    </div>

    <!-- Section I: Identidade Funsionáriu -->
    <div class="section-title">I. Identidade & Unidade Orgánika</div>
    <table class="table table-sm table-bordered mb-3" style="font-size: 10.5pt;">
        <tr>
            <th style="width: 25%;" class="bg-light">Naran Kompletu</th>
            <td style="width: 40%;" class="fw-bold">{{ $report->naran_kompletu }}</td>
            <th style="width: 15%;" class="bg-light">Númeru ID</th>
            <td style="width: 20%;" class="font-monospace fw-bold">{{ $report->numero_id ?? '-' }}</td>
        </tr>
        <tr>
            <th class="bg-light">Kargu / Pozisaun</th>
            <td>{{ $report->kargo ?? 'Funsionáriu' }}</td>
            <th class="bg-light">Status Relatóriu</th>
            <td class="fw-bold">{{ strtoupper($report->status) }}</td>
        </tr>
        <tr>
            <th class="bg-light">Diresaun Jerál</th>
            <td colspan="3">{{ $report->diresaun_geral ?? '-' }}</td>
        </tr>
        <tr>
            <th class="bg-light">Diresaun Nasionál</th>
            <td colspan="3">{{ $report->diresaun_nacional ?? '-' }}</td>
        </tr>
        <tr>
            <th class="bg-light">Departamentu / Seksaun</th>
            <td colspan="3">
                {{ $report->departamento ?? '-' }}
                @if($report->seccao)
                    / {{ $report->seccao }}
                @endif
            </td>
        </tr>
    </table>

    <!-- Section II: Data & Oras Servisu -->
    <div class="section-title">II. Data & Oras Servisu</div>
    <table class="table table-sm table-bordered mb-3 text-center" style="font-size: 10.5pt;">
        <thead class="bg-light">
            <tr>
                <th style="width: 34%;">Data Atividade</th>
                <th style="width: 33%;">Hora Entrada</th>
                <th style="width: 33%;">Hora Sai</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="fw-bold">{{ $report->data_atividade->translatedFormat('l, d F Y') }}</td>
                <td class="fw-bold text-success">{{ $report->hora_entrada }}</td>
                <td class="fw-bold text-danger">{{ $report->hora_sai }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Section III: Konteúdu Atividade -->
    <div class="section-title">III. Deskrisaun Atividade Servisu</div>
    <div class="content-box mb-3">
{{ $report->deskrisaun_atividade }}
    </div>

    <!-- Section IV: Rezultadu / Output -->
    <div class="section-title">IV. Rezultadu ka Progresu Atividade (Output)</div>
    <div class="content-box mb-3">
{{ $report->rezultadu_progresu }}
    </div>

    @if($report->observasaun)
    <div class="section-title">V. Observasaun / Nota</div>
    <div class="content-box mb-3">
{{ $report->observasaun }}
    </div>
    @endif

    <!-- Section V: Avaliasaun Superior -->
    <div class="section-title">V. Avaliasaun husi Superior Jerárkiku</div>
    <table class="table table-sm table-bordered mb-4" style="font-size: 10.5pt;">
        <tr>
            <th style="width: 25%;" class="bg-light">Superior Responsável</th>
            <td style="width: 40%;">{{ $report->superior_kargo }} ({{ $report->superior_naran ?? '-' }})</td>
            <th style="width: 15%;" class="bg-light">Desizaun</th>
            <td style="width: 20%;" class="fw-bold">{{ strtoupper($report->status) }}</td>
        </tr>
        @if($report->aprovadoPor)
        <tr>
            <th class="bg-light">Avalia Husi</th>
            <td>{{ $report->aprovadoPor->name }}</td>
            <th class="bg-light">Data Avaliasaun</th>
            <td>{{ $report->aprovado_em ? $report->aprovado_em->format('d/m/Y H:i') : '-' }}</td>
        </tr>
        @endif
        @if($report->komentariu_superior)
        <tr>
            <th class="bg-light">Komentáriu Superior</th>
            <td colspan="3" class="fst-italic">{{ $report->komentariu_superior }}</td>
        </tr>
        @endif
    </table>

    <!-- Signatures -->
    <div class="row mt-5" style="page-break-inside: avoid;">
        <div class="col-6 sig-box">
            <p class="mb-1">Díli, {{ $report->data_atividade->format('d/m/Y') }}</p>
            <p class="mb-5"><strong>Funsionáriu Responsável,</strong></p>
            <br><br>
            <p class="mb-0 fw-bold"><u>{{ $report->naran_kompletu }}</u></p>
            <small class="text-muted">{{ $report->kargo ?? 'Funsionáriu' }}</small>
        </div>
        <div class="col-6 sig-box">
            <p class="mb-1">Visto no Aprovado,</p>
            <p class="mb-5"><strong>{{ $report->superior_kargo ?? 'Superior Jerárkiku' }},</strong></p>
            <br><br>
            <p class="mb-0 fw-bold"><u>{{ $report->aprovadoPor ? $report->aprovadoPor->name : ($report->superior_naran ?? '____________________') }}</u></p>
            <small class="text-muted">{{ $report->superior_kargo ?? 'Superior' }}</small>
        </div>
    </div>

</body>
</html>
