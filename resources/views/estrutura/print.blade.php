<!DOCTYPE html>
<html lang="tet">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estrutura Organizasaun Ofisiál - Ministério do Interior RDTL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, "Helvetica Neue", sans-serif;
            font-size: 9pt;
            color: #111;
            background-color: #f8fafc;
        }

        .official-header {
            text-align: center;
            border-bottom: 2px solid #111;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }
        .official-title {
            font-size: 13pt;
            font-weight: bold;
            letter-spacing: 0.8px;
        }
        .official-sub {
            font-size: 11pt;
            font-weight: bold;
            color: #0b3c68;
        }
        .doc-title {
            text-align: center;
            font-size: 11pt;
            font-weight: bold;
            margin: 10px 0 14px 0;
            background-color: #f1f5f9;
            padding: 6px;
            border: 1px solid #cbd5e1;
            letter-spacing: 0.5px;
        }

        .tree-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .tree-table th {
            background-color: #0b3c68;
            color: #ffffff;
            font-size: 8pt;
            text-transform: uppercase;
            padding: 6px 8px;
            border: 1px solid #334155;
            text-align: center;
        }
        .tree-table td {
            border: 1px solid #cbd5e1;
            padding: 5px 8px;
            vertical-align: middle;
            font-size: 8.5pt;
        }

        .badge-lvl1 { background-color: #072542; color: #fed100; font-weight: bold; padding: 2px 6px; border-radius: 4px; }
        .badge-lvl2 { background-color: #0284c7; color: #ffffff; font-weight: bold; padding: 2px 6px; border-radius: 4px; }
        .badge-lvl3 { background-color: #0d9488; color: #ffffff; font-weight: bold; padding: 2px 6px; border-radius: 4px; }
        .badge-lvl4 { background-color: #f59e0b; color: #111; font-weight: bold; padding: 2px 6px; border-radius: 4px; }
        .badge-lvl5 { background-color: #7c3aed; color: #ffffff; font-weight: bold; padding: 2px 6px; border-radius: 4px; }
        .badge-lvl6 { background-color: #64748b; color: #ffffff; font-weight: normal; padding: 2px 6px; border-radius: 4px; }

        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background-color: #fff !important;
                padding: 0 !important;
            }
            @page {
                size: A4 landscape;
                margin: 10mm;
            }
            .tree-table th {
                background-color: #0b3c68 !important;
                color: #ffffff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body class="p-4">

    <!-- Top Action Bar (hidden on print) -->
    <div class="no-print bg-white p-3 rounded-3 shadow-sm border mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-printer me-2 text-primary"></i>Visualizasaun Impressaun / Esporta ba PDF</h5>
            <small class="text-muted">Formatu otimizadu ba folha A4 Landscape (Paisagem).</small>
        </div>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-primary px-4 shadow-sm">
                <i class="bi bi-printer-fill me-1"></i>Imprime Agora / Salva PDF
            </button>
            <button onclick="window.close()" class="btn btn-outline-secondary">
                Taka
            </button>
        </div>
    </div>

    <!-- Official Header -->
    <div class="official-header d-flex align-items-center justify-content-center gap-3">
        <img src="{{ asset('images/logo_rdtl.png') }}" alt="RDTL" style="width: 65px; height: 65px; object-fit: contain;">
        <div>
            <div class="official-title">REPÚBLICA DEMOCRÁTICA DE TIMOR-LESTE</div>
            <div class="official-sub">MINISTÉRIO DO INTERIOR</div>
            <small class="text-muted">Gabinete do Ministro & Direcção Nacional de Recursos Humanos</small>
        </div>
    </div>

    <div class="doc-title text-uppercase">
        ESTRUTURA ORGANIZASAUN & QUADRU DE PESSOAL DINÁMIKU (6 NIVEL)
    </div>

    <div class="d-flex justify-content-between align-items-center mb-2" style="font-size: 8pt;">
        <div>Data Relatóriu: <strong>{{ $dataAtual }}</strong> | Totál Estrutura Jerárkika Dinámiku</div>
        <div>Fonte Dadus: <strong>Baze de Dadus DB_MI (Ofisiál)</strong></div>
    </div>

    <!-- Hierarchy Table -->
    <table class="tree-table">
        <thead>
            <tr>
                <th style="width: 200px;">1. Diresaun Jerál</th>
                <th style="width: 220px;">2. Diresaun Nasionál</th>
                <th style="width: 220px;">3. Departamentu</th>
                <th style="width: 120px;">Nivel & Funsaun</th>
                <th>Funsionáriu Na'in (Naran & Númeru ID)</th>
                <th style="width: 180px;">Kargu Ofisiál</th>
            </tr>
        </thead>
        <tbody>
            @foreach($treeData['nodes'] as $dg)
                <!-- Level 1 Leader -->
                <tr style="background-color: #f8fafc;">
                    <td rowspan="{{ max(1, $dg['total_funcionarios']) }}" class="align-top fw-bold" style="background-color: #f1f5f9;">
                        <span class="badge-lvl1 me-1">L1</span> {{ $dg['naran'] }}
                        @if($dg['codigo'])<br><span class="badge bg-secondary font-monospace mt-1">[{{ $dg['codigo'] }}]</span>@endif
                        <div class="small text-muted mt-2">Totál: {{ $dg['total_funcionarios'] }} Funsionáriu</div>
                    </td>

                    @if($dg['leader'])
                        <td colspan="2" class="text-muted fst-italic bg-light">Gabinete Diretór Jerál</td>
                        <td class="text-center"><span class="badge-lvl1">Level 1: Dir. Jerál</span></td>
                        <td><strong>{{ $dg['leader']['naran_formatadu'] }}</strong> <span class="badge bg-light text-dark border font-monospace">{{ $dg['leader']['numero_id'] }}</span></td>
                        <td>{{ $dg['leader']['cargo'] }}</td>
                    @endif
                </tr>

                <!-- Direct DG Staff -->
                @foreach($dg['staf_diretu'] as $sdg)
                <tr>
                    <td colspan="2" class="text-muted fst-italic">Gabinete Diretór Jerál (Staf)</td>
                    <td class="text-center"><span class="badge-lvl6">Level {{ $sdg['level'] }}</span></td>
                    <td>{{ $sdg['naran_formatadu'] }} <span class="badge bg-light text-dark border font-monospace">{{ $sdg['numero_id'] }}</span></td>
                    <td>{{ $sdg['cargo'] }}</td>
                </tr>
                @endforeach

                <!-- Level 2 Sub-Directorates -->
                @foreach($dg['diresoens_nacionais'] as $dn)
                    <!-- DN Leader -->
                    @if($dn['leader'])
                    <tr>
                        <td rowspan="{{ max(1, $dn['total_funcionarios']) }}" class="align-top" style="background-color: #f8fafc;">
                            <span class="badge-lvl2 me-1">L2</span> <strong>{{ $dn['naran'] }}</strong>
                            <div class="small text-muted">Totál: {{ $dn['total_funcionarios'] }} ema</div>
                        </td>
                        <td class="text-muted fst-italic">Gabinete Diresaun Nasionál</td>
                        <td class="text-center"><span class="badge-lvl2">Level 2: Dir. Nasionál</span></td>
                        <td><strong>{{ $dn['leader']['naran_formatadu'] }}</strong> <span class="badge bg-light text-dark border font-monospace">{{ $dn['leader']['numero_id'] }}</span></td>
                        <td>{{ $dn['leader']['cargo'] }}</td>
                    </tr>
                    @else
                    <tr>
                        <td rowspan="{{ max(1, $dn['total_funcionarios']) }}" class="align-top" style="background-color: #f8fafc;">
                            <span class="badge-lvl2 me-1">L2</span> <strong>{{ $dn['naran'] }}</strong>
                            <div class="small text-muted">Totál: {{ $dn['total_funcionarios'] }} ema</div>
                        </td>
                        <td colspan="4" class="text-muted fst-italic py-1">(Diretór Nasionál: Vago)</td>
                    </tr>
                    @endif

                    <!-- Direct DN Staff -->
                    @foreach($dn['staf_diretu'] as $sdn)
                    <tr>
                        <td class="text-muted fst-italic">Staf Diretu Diresaun</td>
                        <td class="text-center"><span class="badge-lvl6">Level {{ $sdn['level'] }}</span></td>
                        <td>{{ $sdn['naran_formatadu'] }} <span class="badge bg-light text-dark border font-monospace">{{ $sdn['numero_id'] }}</span></td>
                        <td>{{ $sdn['cargo'] }}</td>
                    </tr>
                    @endforeach

                    <!-- Level 3 Departments -->
                    @foreach($dn['departamentus'] as $dep)
                        <!-- Xefes Dept (Level 4) -->
                        @foreach($dep['xefes_departamentu'] as $xd)
                        <tr>
                            <td class="fw-semibold"><span class="badge-lvl3 me-1">L3</span> {{ $dep['naran'] }}</td>
                            <td class="text-center"><span class="badge-lvl4">Level 4: Xefe Dept</span></td>
                            <td><strong>{{ $xd['naran_formatadu'] }}</strong> <span class="badge bg-light text-dark border font-monospace">{{ $xd['numero_id'] }}</span></td>
                            <td>{{ $xd['cargo'] }}</td>
                        </tr>
                        @endforeach

                        <!-- Xefes Seksaun (Level 5) -->
                        @foreach($dep['xefes_seksaun'] as $xs)
                        <tr>
                            <td class="fw-semibold"><span class="badge-lvl3 me-1">L3</span> {{ $dep['naran'] }}</td>
                            <td class="text-center"><span class="badge-lvl5">Level 5: Xefe Seksão</span></td>
                            <td><strong>{{ $xs['naran_formatadu'] }}</strong> <span class="badge bg-light text-dark border font-monospace">{{ $xs['numero_id'] }}</span></td>
                            <td>{{ $xs['cargo'] }}</td>
                        </tr>
                        @endforeach

                        <!-- Staf (Level 6) -->
                        @foreach($dep['staf'] as $st)
                        <tr>
                            <td class="text-muted"><span class="badge-lvl3 me-1">L3</span> {{ $dep['naran'] }}</td>
                            <td class="text-center"><span class="badge-lvl6">Level 6: Staf</span></td>
                            <td>{{ $st['naran_formatadu'] }} <span class="badge bg-light text-dark border font-monospace">{{ $st['numero_id'] }}</span></td>
                            <td>{{ $st['cargo'] }}</td>
                        </tr>
                        @endforeach

                        <!-- Secção Sub-units (Cascade Level 4 Entity) -->
                        @foreach($dep['seccaos'] as $sec)
                            @foreach($sec['xefes_seksaun'] as $xsec)
                            <tr>
                                <td class="ps-3"><span class="badge-lvl5 me-1">Sec</span> {{ $dep['naran'] }} &rarr; <strong>{{ $sec['naran'] }}</strong></td>
                                <td class="text-center"><span class="badge-lvl5">Xefe Secção</span></td>
                                <td><strong>{{ $xsec['naran_formatadu'] }}</strong> <span class="badge bg-light text-dark border font-monospace">{{ $xsec['numero_id'] }}</span></td>
                                <td>{{ $xsec['cargo'] }}</td>
                            </tr>
                            @endforeach

                            @foreach($sec['staf'] as $secst)
                            <tr>
                                <td class="ps-3 text-muted"><span class="badge-lvl5 me-1">Sec</span> {{ $dep['naran'] }} &rarr; {{ $sec['naran'] }}</td>
                                <td class="text-center"><span class="badge-lvl6">Staf Secção</span></td>
                                <td>{{ $secst['naran_formatadu'] }} <span class="badge bg-light text-dark border font-monospace">{{ $secst['numero_id'] }}</span></td>
                                <td>{{ $secst['cargo'] }}</td>
                            </tr>
                            @endforeach

                            @if($sec['total_funcionarios'] === 0)
                            <tr>
                                <td class="ps-3 text-muted"><span class="badge-lvl5 me-1">Sec</span> {{ $dep['naran'] }} &rarr; {{ $sec['naran'] }}</td>
                                <td colspan="3" class="text-muted fst-italic py-1">(Secção mamuk - la iha funsionáriu)</td>
                            </tr>
                            @endif
                        @endforeach

                        @if($dep['total_funcionarios'] === 0)
                        <tr>
                            <td class="text-muted"><span class="badge-lvl3 me-1">L3</span> {{ $dep['naran'] }}</td>
                            <td colspan="3" class="text-muted fst-italic">(La iha funsionáriu ne'ebé rejistadu)</td>
                        </tr>
                        @endif
                    @endforeach
                @endforeach
            @endforeach
        </tbody>
    </table>

    <!-- Official Signatures -->
    <div class="row mt-4 pt-3" style="page-break-inside: avoid;">
        <div class="col-6 text-center">
            <p class="mb-1">Elaboradu husi:</p>
            <p class="mb-5 fw-bold">Ofisiál de Recursos Humanos</p>
            <p class="mt-4">(____________________________________)</p>
        </div>
        <div class="col-6 text-center">
            <p class="mb-1">Aprovadu husi:</p>
            <p class="mb-5 fw-bold">Diretór Nasionál de Recursos Humanos</p>
            <p class="mt-4">(____________________________________)</p>
        </div>
    </div>

</body>
</html>
