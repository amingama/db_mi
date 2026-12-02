<!DOCTYPE html>
<html lang="tet">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ficha Biográfica - {{ $funcionario->naran_kompletu }}</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            color: #000;
            background-color: #fff;
            padding: 25px;
        }

        .official-header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .official-title {
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
        }

        .official-sub {
            font-size: 11pt;
            font-weight: bold;
            text-transform: uppercase;
        }

        .official-dept {
            font-size: 10pt;
            font-style: italic;
        }

        .doc-title {
            font-size: 13pt;
            font-weight: bold;
            text-align: center;
            text-decoration: underline;
            margin: 15px 0;
            text-transform: uppercase;
        }

        .section-header {
            background-color: #e9ecef;
            font-weight: bold;
            font-size: 10pt;
            padding: 4px 8px;
            border: 1px solid #000;
            margin-top: 15px;
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        table.info-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9.5pt;
        }

        table.info-table td {
            padding: 4px 6px;
            vertical-align: top;
        }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9pt;
            margin-top: 4px;
        }

        table.data-table th, table.data-table td {
            border: 1px solid #333;
            padding: 4px 6px;
        }

        table.data-table th {
            background-color: #f2f2f2;
            text-align: center;
        }

        .photo-box {
            width: 100px;
            height: 120px;
            border: 1px solid #000;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-size: 8pt;
            color: #777;
            margin-left: auto;
        }

        @media print {
            .no-print {
                display: none !important;
            }
            body {
                padding: 0;
            }
            @page {
                size: A4 portrait;
                margin: 15mm;
            }
        }
    </style>
</head>
<body>

    <!-- Print Control Bar -->
    <div class="no-print d-flex justify-content-between align-items-center bg-light p-3 border rounded-3 mb-4 shadow-sm">
        <div>
            <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-person-badge me-2"></i>Ficha Biográfica Individuál</h6>
            <small class="text-muted">Prontu atu imprime ka salva hanesan formatu PDF.</small>
        </div>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-primary px-4">
                <i class="bi bi-printer-fill me-1"></i>Imprime Ficha
            </button>
            <button onclick="window.close()" class="btn btn-outline-secondary">
                Taka
            </button>
        </div>
    </div>

    <!-- Official Header -->
    <div class="official-header">
        <div class="official-title">REPÚBLICA DEMOCRÁTICA DE TIMOR-LESTE</div>
        <div class="official-sub">MINISTÉRIO DO INTERIOR</div>
        <div class="official-dept">DIRECÇÃO NACIONAL DE RECURSOS HUMANOS (DNRH)</div>
    </div>

    <div class="doc-title">
        CURRICULUM VITAE / FICHA BIOGRÁFICA FUNSIONÁRIU
    </div>

    <!-- Row with Photo and Core Info -->
    <div class="row align-items-start mb-2">
        <div class="col-9">
            <table class="info-table">
                <tr>
                    <td style="width: 150px;"><strong>Númeru ID:</strong></td>
                    <td style="font-family: monospace; font-size: 11pt;"><strong>{{ $funcionario->numero_id }}</strong></td>
                </tr>
                <tr>
                    <td><strong>Naran Kompletu:</strong></td>
                    <td style="font-size: 11pt;"><strong>{{ $funcionario->titlu ? $funcionario->titlu . ' ' : '' }}{{ $funcionario->naran_kompletu }}{{ $funcionario->apalido ? ' (' . $funcionario->apalido . ')' : '' }}</strong></td>
                </tr>
                @if($funcionario->apalido)
                <tr>
                    <td><strong>Apalido:</strong></td>
                    <td><strong>{{ $funcionario->apalido }}</strong></td>
                </tr>
                @endif
                <tr>
                    <td><strong>Jéneru & Alturas:</strong></td>
                    <td>{{ $funcionario->sexo === 'MANE' ? 'Mane (Masculino)' : 'Feto (Feminino)' }} | Alturas: <strong>{{ $funcionario->alturas ? $funcionario->alturas . ' cm' : '-' }}</strong></td>
                </tr>
                <tr>
                    <td><strong>Data & Fatin Moris:</strong></td>
                    <td>{{ $funcionario->data_moris ? $funcionario->data_moris->format('d/m/Y') : '-' }} ({{ $funcionario->idade ?? ($funcionario->data_moris ? \Carbon\Carbon::parse($funcionario->data_moris)->age : '-') }} anos), {{ $funcionario->fatin_moris }} (Munisípiu {{ $funcionario->municipio_moris }})</td>
                </tr>
                <tr>
                    <td><strong>Nasionálidade:</strong></td>
                    <td>{{ $funcionario->nacionalidade ?? 'Timorense' }} | Estadu Sivíl: {{ $funcionario->estado_civil ?? '-' }} | Relijiaun: {{ $funcionario->religiao ?? 'Katólika' }}</td>
                </tr>
                <tr>
                    <td><strong>Grupu Sanguíneu & Eleitorál:</strong></td>
                    <td>Grupu Sanguíneu: <strong>{{ $funcionario->grupo_sanguineo ?? 'O+' }}</strong> | Kartuan Eleitorál: <strong>{{ $funcionario->no_cartao_eleitoral ?? '-' }}</strong></td>
                </tr>
                <tr>
                    <td><strong>NISS & Payroll:</strong></td>
                    <td>NISS: <strong>{{ $funcionario->niss ?? '-' }}</strong> | No. Payroll / Vendor: <strong style="font-family: monospace;">{{ $funcionario->no_payroll ?? '-' }}</strong></td>
                </tr>
            </table>
        </div>
        <div class="col-3">
            <div class="photo-box" style="overflow: hidden; padding: 0;">
                @if($funcionario->fotografia && file_exists(public_path($funcionario->fotografia)))
                    <img src="{{ asset($funcionario->fotografia) }}" alt="Foto" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    FOTOGRAFIA<br>3 x 4 cm
                @endif
            </div>
        </div>
    </div>

    <!-- Section 1: Informasaun Servisu Atual -->
    <div class="section-header">1. Informasaun Servisu Atual</div>
    <table class="info-table">
        <tr>
            <td style="width: 150px;"><strong>Kargu / Pozisaun:</strong></td>
            <td>
                <strong>{{ $funcionario->cargo ?? '-' }}</strong>
                @if($funcionario->kargo_actual)
                    <br><span style="color: #0369a1; font-size: 0.88em;">(Kargo Actual: <strong>{{ $funcionario->kargo_actual }}</strong>)</span>
                @endif
            </td>
            <td style="width: 140px;"><strong>Klasifikasaun Servisu:</strong></td>
            <td><strong>{{ $funcionario->klasifikasaun_servisu ?? ($funcionario->categoria ?? 'Carreira Geral') }}</strong></td>
        </tr>
        <tr>
            <td><strong>Diresaun & Dept:</strong></td>
            <td>
                @if($funcionario->diresaun_geral)
                    <span style="color: #475569; font-size: 0.88em; font-weight: 600;">{{ $funcionario->diresaun_geral }}</span><br>
                @endif
                <strong>{{ $funcionario->diresaun_nacional ?? '-' }}</strong>
                @if($funcionario->departamentu)
                    <br><span style="color: #64748b; font-size: 0.88em;">{{ $funcionario->departamentu }}</span>
                @endif
            </td>
            <td><strong>Relasaun Jurídiku:</strong></td>
            <td><strong>{{ $funcionario->relasaun_juridiku }}</strong></td>
        </tr>
        <tr>
            <td><strong>Fatin & Munisípiu Servisu:</strong></td>
            <td>{{ $funcionario->fatin_servisu ?? 'Nasionál' }} ({{ $funcionario->distrito_servisu ?? 'Díli' }}){{ $funcionario->lokalizasaun_edifisiu ? ' - ' . $funcionario->lokalizasaun_edifisiu : '' }}</td>
            <td><strong>Data Hahú Servisu:</strong></td>
            <td>{{ $funcionario->data_comesa_servisu ? $funcionario->data_comesa_servisu->format('d/m/Y') : '-' }} (Durasaun: <strong>{{ $funcionario->tinan_servisu ?? ($funcionario->data_comesa_servisu ? \Carbon\Carbon::parse($funcionario->data_comesa_servisu)->diffInYears(now()) : '-') }} Tinan</strong>)</td>
        </tr>
        @if($funcionario->categoria_colocacao || $funcionario->fatin_colocacao)
        <tr>
            <td><strong>Kolokasaun Guarda:</strong></td>
            <td colspan="3">
                <strong>{{ $funcionario->categoria_colocacao ?? '-' }}</strong>
                @if($funcionario->municipio_colocacao)
                    | Munisípiu: <strong>{{ $funcionario->municipio_colocacao }}</strong>
                @endif
                @if($funcionario->posto_colocacao)
                    | Postu: <strong>{{ $funcionario->posto_colocacao }}</strong>
                @endif
                @if($funcionario->fatin_colocacao)
                    | Fatin: <strong>{{ $funcionario->fatin_colocacao }}</strong>
                @endif
            </td>
        </tr>
        @endif
        <tr>
            <td><strong>Grau & Eskalaun:</strong></td>
            <td>Grau {{ $funcionario->grau ?? '-' }} | Eskalaun {{ $funcionario->escalao ?? '-' }}</td>
            <td><strong>Saláriu Baze ($):</strong></td>
            <td><strong>${{ number_format((float)($funcionario->vencimento_salario ?? 0), 2) }}</strong></td>
        </tr>
        <tr>
            <td><strong>Vencimentu Cargo:</strong></td>
            <td>${{ number_format((float)($funcionario->vencimento_cargo ?? 0), 2) }}</td>
            <td><strong>Subsídiu Transporte:</strong></td>
            <td>${{ number_format((float)($funcionario->subsidio_transporte ?? 0), 2) }} ({{ $funcionario->categoria_transporte ?? '-' }})</td>
        </tr>
        <tr>
            <td><strong>Subsídiu Alimentasaun / Fen-Lae:</strong></td>
            <td>Alimentasaun: ${{ number_format((float)($funcionario->subsidio_alimentacao ?? 0), 2) }} | Fen/Lae: ${{ number_format((float)($funcionario->subsidio_fenlae ?? 0), 2) }}</td>
            <td><strong>Subsídiu Oan / Adisionál:</strong></td>
            <td>Oan: ${{ number_format((float)($funcionario->subsidio_oan ?? 0), 2) }} | Adisionál: ${{ number_format((float)($funcionario->adicional ?? 0), 2) }}</td>
        </tr>
        <tr style="background-color: #f0fdf4;">
            <td><strong>Total Remunerasaun por Mês:</strong></td>
            <td><strong style="color: #166534; font-size: 1.05em;">${{ number_format((float)($funcionario->total_vencimento ?? 0), 2) }}</strong></td>
            <td><strong>Net Pay ($):</strong></td>
            <td><strong style="color: #15803d; font-size: 1.05em;">${{ number_format((float)($funcionario->net_pay ?? ($funcionario->total_vencimento - $funcionario->taca - $funcionario->seguranca_social)), 2) }}</strong> <small style="color:#6b7280;">(Total − Taca − Seg. Sosiál)</small></td>
        </tr>
        <tr style="background-color: #fffbeb;">
            <td><strong>Taca / Taxa Rendimentu:</strong></td>
            <td><strong style="color: #92400e;">${{ number_format((float)($funcionario->taca ?? 0), 2) }}</strong> <small style="color:#6b7280;">(10% × (Total−$500) se Total &gt; $500)</small></td>
            <td><strong>Seguransa Sosiál:</strong></td>
            <td><strong style="color: #0e7490;">${{ number_format((float)($funcionario->seguranca_social ?? 0), 2) }}</strong> <small style="color:#6b7280;">(4% × Total)</small></td>
        </tr>
        <tr>
            <td><strong>Status Servisu:</strong></td>
            <td><strong>{{ $funcionario->status_servisu }}</strong></td>
            <td><strong>Banku, Kontu & IBAN:</strong></td>
            <td>{{ $funcionario->banco ?? '-' }} | Kontu: <span style="font-family: monospace;">{{ $funcionario->numero_rekening_banco ?? '-' }}</span> | IBAN: <span style="font-family: monospace;">{{ $funcionario->iban ?? '-' }}</span></td>
        </tr>
        <tr>
            <td><strong>Telemóvel & Email:</strong></td>
            <td>{{ $funcionario->numero_mobile ?? '-' }} | {{ $funcionario->email ?? '-' }}</td>
            <td><strong>Hela Fatin Atual:</strong></td>
            <td>{{ $funcionario->hela_fatin ?? '-' }}, Munisípiu {{ $funcionario->municipio_hela ?? 'Díli' }}</td>
        </tr>
        @if($funcionario->naran_kontaktu_emergencia || $funcionario->numero_emergencia)
        <tr>
            <td><strong>Kontaktu Emerjénsia:</strong></td>
            <td colspan="3">{{ $funcionario->naran_kontaktu_emergencia ?? '-' }} (Relasaun: <strong>{{ $funcionario->relasaun_emergencia ?? '-' }}</strong>) | Telemóvel Emerjénsia: <strong>{{ $funcionario->numero_emergencia ?? '-' }}</strong></td>
        </tr>
        @endif
    </table>

    <!-- Section 2: Kualifikasaun Akadémika -->
    <div class="section-header">2. Kualifikasaun Akadémika & Kursus</div>
    <table class="info-table mb-2">
        <tr>
            <td style="width: 150px;"><strong>Habilitasaun Literária:</strong></td>
            <td>{{ $funcionario->habilitacao_literaria ?? 'Ensino Secundário' }}</td>
            <td style="width: 140px;"><strong>Espesialidade:</strong></td>
            <td>{{ $funcionario->espesialidade ?? 'Administração' }}</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th>Treinamentu / Kursu</th>
                <th>Instituisaun / Fatin</th>
                <th>Durasaun</th>
                <th>Data</th>
                <th>Sertifikadu</th>
            </tr>
        </thead>
        <tbody>
            @forelse($funcionario->cursosFormacoes as $c)
            <tr>
                <td>{{ $c->tipo_treino }}</td>
                <td>{{ $c->fatin_treino ?? '-' }}</td>
                <td style="text-align: center;">{{ $c->durante ?? '-' }}</td>
                <td style="text-align: center;">{{ $c->data_hahu ? $c->data_hahu->format('d/m/Y') : '-' }}</td>
                <td style="text-align: center;">{{ $c->sertifikadu ? 'Sim' : 'La Iha' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center; color: #777;">La iha rejistu kursu.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Section 3: Istoriku Kolokasaun -->
    <div class="section-header">3. Istóriku Kolokasaun (Fatin Servisu)</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Númeru</th>
                <th>Diresaun Jerál / Nasionál</th>
                <th>Departamentu</th>
                <th>Munisípiu</th>
                <th>Data</th>
            </tr>
        </thead>
        <tbody>
            @forelse($funcionario->colocacoes as $col)
            <tr>
                <td style="font-family: monospace; text-align: center;">{{ $col->numero }}</td>
                <td>{{ $col->diresaun_geral ?? $col->diresaun_nacional }}</td>
                <td>{{ $col->departamento ?? '-' }}</td>
                <td style="text-align: center;">{{ $col->municipio_servisu ?? 'DILI' }}</td>
                <td style="text-align: center;">{{ $col->data_ministerio ? $col->data_ministerio->format('d/m/Y') : '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center; color: #777;">La iha rejistu kolokasaun.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Section 4: Dadus Familia -->
    <div class="section-header">4. Membru Família & Emerjénsia</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Naran Membru Família</th>
                <th>Relasaun</th>
                <th>Jéneru</th>
                <th>Data Moris / Idade</th>
                <th>Dokumentu Identidade</th>
            </tr>
        </thead>
        <tbody>
            @forelse($funcionario->dadosFamilias as $fam)
            <tr>
                <td>{{ $fam->nome_familia }}</td>
                <td style="text-align: center;">{{ $fam->relasaun_familia }}</td>
                <td style="text-align: center;">{{ $fam->sexo }}</td>
                <td style="text-align: center;">{{ $fam->data_moris ? $fam->data_moris->format('d/m/Y') : '-' }} ({{ $fam->idade }} anos)</td>
                <td>{{ $fam->tipo_documentos ?? 'Sertidaun' }}: {{ $fam->numero_identidade ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center; color: #777;">La iha rejistu família.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Signature Section -->
    <div class="row mt-4 pt-3" style="page-break-inside: avoid;">
        <div class="col-6 text-center">
            <p class="mb-1" style="font-size: 10pt;">Asinatura Funsionáriu,</p>
            <p class="mb-5" style="font-size: 10pt;">Data: ____ / ____ / ________</p>
            <p class="mt-4" style="font-size: 10pt;"><strong>{{ $funcionario->naran_kompletu }}</strong></p>
        </div>

        <div class="col-6 text-center">
            <p class="mb-1" style="font-size: 10pt;">Díli, {{ date('d/m/Y') }}</p>
            <p class="mb-5" style="font-size: 10pt;"><strong>Director Nacional de Recursos Humanos</strong></p>
            <p class="mt-4" style="font-size: 10pt;">(____________________________)</p>
        </div>
    </div>

</body>
</html>
