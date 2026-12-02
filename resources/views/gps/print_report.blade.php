<!DOCTYPE html>
<html lang="tet">
<head>
    <meta charset="UTF-8">
    <title>Relatóriu GPS & Servisu Liur - Ministério do Interior</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 11pt;
            color: #000;
            background: #fff;
            margin: 20px;
        }
        .header-title {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .header-title h4 {
            font-size: 14pt;
            font-weight: bold;
            margin-bottom: 2px;
            text-transform: uppercase;
        }
        .header-title h5 {
            font-size: 12pt;
            font-weight: bold;
            margin-bottom: 2px;
        }
        .header-title p {
            margin-bottom: 0;
            font-size: 10pt;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9.5pt;
        }
        table th, table td {
            border: 1px solid #333;
            padding: 5px 7px;
        }
        table th {
            background-color: #f2f2f2;
            text-align: center;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                margin: 0;
            }
        }
    </style>
</head>
<body>
    <div class="no-print mb-3 text-end">
        <button onclick="window.print()" class="btn btn-primary btn-sm">
            Imprime Relatóriu (Print)
        </button>
        <button onclick="window.close()" class="btn btn-secondary btn-sm">
            Taka
        </button>
    </div>

    <!-- Official Header -->
    <div class="header-title">
        <div class="d-flex align-items-center justify-content-center gap-3">
            <img src="{{ file_exists(public_path('images/logo_mi.jpg')) ? asset('images/logo_mi.jpg') : asset('images/logo_rdtl.png') }}" style="height: 65px;" alt="Logo">
            <div>
                <h4>República Democrática de Timor-Leste</h4>
                <h5>MINISTÉRIO DO INTERIOR</h5>
                <p>Direção Nacional de Recursos Humanos (DNRH) - Sistema DB_MI</p>
                <p class="fw-bold mt-1" style="font-size: 11pt; text-decoration: underline;">
                    RELATÓRIU MONITORIZASAUN GPS & SERVISU OFISIÁL LIUR
                </p>
            </div>
        </div>
    </div>

    <div class="row mb-3 small">
        <div class="col-6">
            <div><strong>Data Emisaun:</strong> {{ date('d/m/Y H:i:s') }}</div>
            <div><strong>Filtru Data:</strong> {{ $request->data_inicio ?: 'Husi hahú' }} to'o {{ $request->data_fim ?: 'Agora' }}</div>
        </div>
        <div class="col-6 text-end">
            <div><strong>Totál Sesaun:</strong> {{ $sessions->count() }}</div>
            <div><strong>Totál Distánsia:</strong> {{ number_format($sessions->sum('total_distance_km'), 2) }} km</div>
        </div>
    </div>

    <!-- Data Table -->
    <table>
        <thead>
            <tr>
                <th style="width: 30px;">No.</th>
                <th>Data</th>
                <th>Naran Funsionáriu</th>
                <th>Kargu / Unidade</th>
                <th>Oras Hahú</th>
                <th>Oras Remata</th>
                <th>Distánsia</th>
                <th>Status</th>
                <th>Destinu / Misaun</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sessions as $idx => $s)
                @php $f = $s->funcionario; @endphp
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td class="text-center">{{ $s->start_time ? $s->start_time->format('d/m/Y') : '-' }}</td>
                    <td><strong>{{ $f->naran_kompletu ?? 'N/A' }}</strong> (ID: {{ $f->numero_id ?? '-' }})</td>
                    <td>{{ $f->kargo_actual ?: ($f->cargo ?? 'Staff') }}<br><small>{{ $f->diresaun_geral }}</small></td>
                    <td class="text-center">{{ $s->start_time ? $s->start_time->format('H:i') : '-' }}</td>
                    <td class="text-center">{{ $s->end_time ? $s->end_time->format('H:i') : ($s->is_active ? 'Ativu' : '-') }}</td>
                    <td class="text-end">{{ number_format($s->total_distance_km, 2) }} km</td>
                    <td class="text-center">{{ $s->status }}</td>
                    <td>
                        @if($s->fieldWorkRequest)
                            <strong>{{ $s->fieldWorkRequest->destinu }}</strong>: {{ $s->fieldWorkRequest->objetivu_servisu }}
                        @else
                            Eskritóriu Prinsipál
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center py-3">La iha dadus relatóriu ba períodu ne'e.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Signatures -->
    <div class="row mt-5" style="page-break-inside: avoid;">
        <div class="col-4 text-center">
            <p class="mb-5">Elaboradu husi:</p>
            <p class="fw-bold mb-0">___________________________</p>
            <small>Ofisiál DNRH / Admin</small>
        </div>
        <div class="col-4 text-center">
        </div>
        <div class="col-4 text-center">
            <p class="mb-5">Díli, {{ date('d/m/Y') }}<br>Aprovadu husi:</p>
            <p class="fw-bold mb-0">___________________________</p>
            <small>Diretor Jerál / Nasionál</small>
        </div>
    </div>
</body>
</html>
