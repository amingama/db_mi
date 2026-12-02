<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Report Lista Atividade Diária - Ministério do Interior</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 10pt;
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
            width: 70px;
            height: 70px;
            object-fit: contain;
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
            <strong>Modu Imprime / PDF:</strong> Report Lista Atividade Diária (Totál: {{ count($reports) }} dadus)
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
                <div class="small text-muted mt-1 fw-bold text-uppercase">Report Atividade Diária Funsionáriu</div>
            </div>
        </div>
    </div>

    <!-- Filter Meta info -->
    <div class="mb-3 small d-flex justify-content-between">
        <div>
            <span><strong>Data Imprime:</strong> {{ now()->format('d/m/Y H:i') }}</span>
            @if($request->input('data_inicio') || $request->input('data_fim'))
                <span class="ms-3"><strong>Períodu:</strong> {{ $request->input('data_inicio') ?? 'Inísiu' }} to'o {{ $request->input('data_fim') ?? 'Ohin' }}</span>
            @endif
        </div>
        <div>
            <span><strong>Totál Relatóriu:</strong> {{ count($reports) }}</span>
        </div>
    </div>

    <!-- Reports Table -->
    <table class="table table-sm table-bordered" style="font-size: 9.5pt;">
        <thead class="table-light text-center">
            <tr>
                <th style="width: 30px;">#</th>
                <th style="width: 80px;">Data</th>
                <th style="width: 60px;">Oras</th>
                <th style="width: 140px;">Funsionáriu</th>
                <th style="width: 130px;">Unidade Orgánika</th>
                <th>Atividade & Rezultadu</th>
                <th style="width: 70px;">Status</th>
                <th style="width: 120px;">Superior</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reports as $index => $rep)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center fw-bold">{{ $rep->data_atividade->format('d/m/Y') }}</td>
                <td class="text-center small">{{ $rep->hora_entrada }}-{{ $rep->hora_sai }}</td>
                <td>
                    <div class="fw-bold">{{ $rep->naran_kompletu }}</div>
                    <small class="text-muted">{{ $rep->kargo }} ({{ $rep->numero_id ?? '-' }})</small>
                </td>
                <td class="small">
                    <div>{{ Str::limit($rep->diresaun_geral, 20) }}</div>
                    <small class="text-muted">{{ Str::limit($rep->departamento ?? $rep->diresaun_nacional, 20) }}</small>
                </td>
                <td>
                    <div class="fw-semibold">{{ Str::limit($rep->deskrisaun_atividade, 100) }}</div>
                    <div class="small text-muted"><strong>Rezultadu:</strong> {{ Str::limit($rep->rezultadu_progresu, 80) }}</div>
                </td>
                <td class="text-center fw-bold small">
                    {{ strtoupper($rep->status) }}
                </td>
                <td class="small">
                    <div>{{ $rep->superior_kargo }}</div>
                    @if($rep->status === 'Aprova' && $rep->aprovadoPor)
                        <small class="text-success"><i class="bi bi-check"></i> {{ $rep->aprovadoPor->name }}</small>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center py-4">La iha dadus relatóriu ba filtru ne'e.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Signature Footer -->
    <div class="row mt-5" style="page-break-inside: avoid;">
        <div class="col-8"></div>
        <div class="col-4 text-center">
            <p class="mb-1">Díli, {{ now()->format('d/m/Y') }}</p>
            <p class="mb-5"><strong>Diretoria Geral de Administração e Finanças</strong></p>
            <br><br>
            <p class="mb-0 fw-bold"><u>( _____________________________ )</u></p>
        </div>
    </div>

</body>
</html>
