<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Relatóriu Karta Digital - Ministério do Interior</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @page {
            size: A4 landscape;
            margin: 12mm 15mm;
        }
        body {
            font-family: 'Times New Roman', serif;
            font-size: 11px;
            color: #000;
            background: #fff;
        }
        .header-emblem {
            width: 75px;
            height: auto;
        }
        .table-report th {
            background-color: #f1f5f9 !important;
            border: 1px solid #000 !important;
            font-size: 10px;
            text-transform: uppercase;
            padding: 4px 6px;
        }
        .table-report td {
            border: 1px solid #333 !important;
            padding: 4px 6px;
            font-size: 10px;
        }
        @media print {
            .no-print { display: none !important; }
        }
    </style>
</head>
<body onload="window.print();">

    <div class="no-print p-3 bg-light border-bottom mb-3 d-flex justify-content-between">
        <div><strong>Modo de Impressão (A4 Paisagem)</strong> - Ministério do Interior</div>
        <div>
            <button onclick="window.print();" class="btn btn-sm btn-primary">Imprimir Novamente</button>
            <button onclick="window.close();" class="btn btn-sm btn-secondary">Fechar</button>
        </div>
    </div>

    <!-- Official Header -->
    <div class="text-center mb-3">
        <img src="{{ asset('images/logo_rdtl.png') }}" class="header-emblem mb-1" alt="RDTL">
        <h5 class="fw-bold mb-0 text-uppercase" style="letter-spacing: 0.5px;">REPÚBLICA DEMOCRÁTICA DE TIMOR-LESTE</h5>
        <h6 class="fw-bold mb-0 text-uppercase">MINISTÉRIO DO INTERIOR</h6>
        <div class="small fw-semibold mt-1">SISTEMA GESTAUN KARTA DIGITAL – RELATÓRIU OFISIÁL</div>
        <div class="small text-muted">Períodu: {{ $dateFrom ?: '-' }} to'o {{ $dateTo ?: '-' }} | Data Emisaun: {{ $dataEmissao }}</div>
        <hr class="border-2 border-dark my-2">
    </div>

    <!-- Incoming Letters -->
    @if($reportType === 'incoming' || $reportType === 'all')
        <div class="mb-4">
            <h6 class="fw-bold text-uppercase mb-2">I. Lista Karta Tama (Incoming Correspondence) - Totál: {{ $incomingResults->count() }}</h6>
            <table class="table table-bordered table-report w-100 mb-0">
                <thead>
                    <tr>
                        <th style="width: 30px;" class="text-center">No</th>
                        <th style="width: 140px;">No. Referénsia</th>
                        <th style="width: 80px;">Data Simu</th>
                        <th style="width: 180px;">Remetente (Husi)</th>
                        <th>Asuntu / Konteúdu</th>
                        <th style="width: 160px;">Destinatáriu (Ba)</th>
                        <th style="width: 80px;" class="text-center">Prioridade</th>
                        <th style="width: 80px;" class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($incomingResults as $idx => $inc)
                        <tr>
                            <td class="text-center">{{ $idx + 1 }}</td>
                            <td class="fw-bold font-monospace">{{ $inc->reference_number }}</td>
                            <td>{{ $inc->received_date ? \Carbon\Carbon::parse($inc->received_date)->format('d/m/Y') : '-' }}</td>
                            <td>{{ $inc->sender_institution_name ?: ($inc->senderInstitution->name ?? '-') }}</td>
                            <td>{{ $inc->subject }}</td>
                            <td>{{ $inc->targetDg->naran ?? ($inc->targetDn->naran ?? 'Geral') }}</td>
                            <td class="text-center">{{ strtoupper($inc->priority) }}</td>
                            <td class="text-center">{{ strtoupper($inc->status) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center py-2">La iha dadus karta tama.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif

    <!-- Outgoing Letters -->
    @if($reportType === 'outgoing' || $reportType === 'all')
        <div class="mb-4">
            <h6 class="fw-bold text-uppercase mb-2">II. Lista Karta Sai (Outgoing Correspondence) - Totál: {{ $outgoingResults->count() }}</h6>
            <table class="table table-bordered table-report w-100 mb-0">
                <thead>
                    <tr>
                        <th style="width: 30px;" class="text-center">No</th>
                        <th style="width: 140px;">No. Referénsia</th>
                        <th style="width: 80px;">Data Karta</th>
                        <th style="width: 180px;">Destinatáriu (Ba)</th>
                        <th>Asuntu / Konteúdu</th>
                        <th style="width: 160px;">Unidade Remetente</th>
                        <th style="width: 80px;" class="text-center">Aprovasaun</th>
                        <th style="width: 80px;" class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($outgoingResults as $idx => $out)
                        <tr>
                            <td class="text-center">{{ $idx + 1 }}</td>
                            <td class="fw-bold font-monospace">{{ $out->reference_number }}</td>
                            <td>{{ $out->document_date ? \Carbon\Carbon::parse($out->document_date)->format('d/m/Y') : '-' }}</td>
                            <td>{{ $out->recipient_institution_name ?: ($out->externalInstitution->name ?? '-') }}</td>
                            <td>{{ $out->subject }}</td>
                            <td>{{ $out->senderDg->naran ?? ($out->senderDn->naran ?? 'MI') }}</td>
                            <td class="text-center">{{ strtoupper($out->status) }}</td>
                            <td class="text-center">{{ $out->status === 'enviado' ? 'ENVIADU' : '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center py-2">La iha dadus karta sai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif

    <!-- Signatures -->
    <div class="row mt-5 pt-3">
        <div class="col-6 text-center">
            <p class="mb-5">Verifika husi,<br><strong>Xefe Gabinete / Diretór Nasionál</strong></p>
            <p class="mt-5 fw-bold">( __________________________________ )</p>
        </div>
        <div class="col-6 text-center">
            <p class="mb-5">Díli, {{ $dataEmissao }}<br>Aprova husi,<br><strong>Diretór Jerál / Ministru do Interior</strong></p>
            <p class="mt-5 fw-bold">( __________________________________ )</p>
        </div>
    </div>

</body>
</html>
