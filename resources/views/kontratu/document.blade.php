<!DOCTYPE html>
<html lang="tet">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $kontratu->template_type === 'ajente' ? 'KONTRATU BA SERBISU' : 'ACORDO KONA-BA SERBISU PERIODO BADAK OU TEMPORÁRIO' }} - {{ $docData['naran_kompletu'] }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        @page {
            size: A4 portrait;
            margin: 12mm 16mm;
        }

        body {
            background: #e2e8f0;
            color: #000000;
            font-family: "Times New Roman", Times, serif;
            margin: 0;
            padding: 0;
        }

        .doc-toolbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: #0b3c68;
            color: #ffffff;
            padding: 0.75rem 1.25rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
        }

        .a4-sheet {
            width: 210mm;
            min-height: 297mm;
            background: #ffffff;
            margin: 14px auto;
            padding: 12mm 16mm;
            box-shadow: 0 8px 28px rgba(15, 23, 42, 0.22);
            box-sizing: border-box;
            position: relative;
            font-size: 10.5pt;
            line-height: 1.38;
        }

        .a4-sheet + .a4-sheet {
            page-break-before: always;
            break-before: page;
        }

        /* Symmetric RDTL & Ministério do Interior Header */
        .kop-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 2.5px solid #0b3c68;
            padding-bottom: 7px;
            margin-bottom: 12px;
            position: relative;
        }

        .kop-header::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: -5px;
            border-bottom: 1.2px solid #ee8418;
        }

        .kop-logo {
            width: 58px;
            height: 58px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .kop-center {
            flex: 1;
            text-align: center;
            padding: 0 12px;
            line-height: 1.2;
        }

        .kop-rdtl {
            font-size: 12pt;
            font-weight: bold;
            color: #0b3c68;
            letter-spacing: 0.3px;
        }

        .kop-gov {
            font-size: 10pt;
            font-weight: bold;
            color: #0b3c68;
        }

        .kop-mi {
            font-size: 11.5pt;
            font-weight: bold;
            color: #d96b08;
            margin-top: 2px;
        }

        .kop-dept {
            font-size: 9pt;
            color: #334155;
            font-family: Arial, sans-serif;
        }

        .doc-title {
            text-align: center;
            font-size: 12.5pt;
            font-weight: bold;
            text-decoration: underline;
            margin: 12px 0 12px;
        }

        .section-subtitle {
            text-align: center;
            font-size: 11.5pt;
            font-weight: bold;
            text-decoration: underline;
            margin: 12px 0 8px;
        }

        table.meta-list {
            width: 100%;
            border-collapse: collapse;
            margin: 6px 0 8px 18px;
            font-size: 10.5pt;
        }

        table.meta-list td {
            padding: 1.5px 4px;
            vertical-align: top;
        }

        table.meta-grid {
            width: 97%;
            border-collapse: collapse;
            margin: 6px 0 10px 18px;
            font-size: 10pt;
        }

        table.meta-grid td {
            padding: 2px 4px;
            vertical-align: top;
        }

        .clause-p {
            margin: 4px 0;
            text-align: justify;
        }

        .clause-indent {
            margin: 3px 0 5px 18px;
            text-align: justify;
        }

        .sub-alpha {
            margin: 3px 0 3px 22px;
            text-align: justify;
        }

        .sig-row {
            display: flex;
            justify-content: space-between;
            margin-top: 42px;
            gap: 30px;
        }

        .sig-box {
            width: 44%;
            font-size: 10.5pt;
        }

        .sig-line-wrap {
            display: flex;
            align-items: flex-end;
            gap: 6px;
        }

        .sig-line {
            position: relative;
            border-bottom: 1px solid #000000;
            display: inline-block;
            width: 185px;
            height: 38px;
        }

        .sig-img {
            position: absolute;
            left: 50%;
            bottom: 2px;
            transform: translateX(-50%);
            max-width: 165px;
            max-height: 44px;
            object-fit: contain;
            mix-blend-mode: multiply;
            pointer-events: none;
        }

        .nb-footer {
            margin-top: 90px;
            background: #000000;
            color: #ffffff;
            padding: 4px 8px;
            font-size: 9pt;
            font-style: italic;
            font-weight: bold;
            line-height: 1.3;
        }

        .page-foot-meta {
            position: absolute;
            bottom: 9mm;
            left: 16mm;
            right: 16mm;
            display: flex;
            justify-content: space-between;
            font-size: 8.5pt;
            color: #64748b;
            font-style: italic;
            border-top: 0.5px solid #cbd5e1;
            padding-top: 4px;
        }

        @media print {
            body {
                background: #ffffff !important;
            }
            .no-print {
                display: none !important;
            }
            .a4-sheet {
                margin: 0 !important;
                box-shadow: none !important;
                width: auto !important;
                min-height: 270mm !important;
                padding: 0 !important;
            }
            .page-foot-meta {
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
            }
        }
    </style>
</head>
<body>
    <div class="doc-toolbar no-print d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <div class="fw-bold"><i class="bi bi-file-earmark-text-fill text-warning me-2"></i>{{ $kontratu->template_label }} &bull; {{ $docData['naran_kompletu'] }}</div>
            <small class="text-white-50">
                Klasifikasaun: <strong>{{ $docData['klasifikasaun'] }}</strong> &bull;
                Status: <strong>{{ $docData['status_kontratu'] }}</strong> &bull;
                Formatu: <strong>A4 Portrait</strong>
            </small>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button type="button" onclick="window.print()" class="btn btn-warning btn-sm fw-bold text-dark">
                <i class="bi bi-printer-fill me-1"></i>Print Kontratu
            </button>
            <a href="{{ route('kontratu.pdf', $kontratu->id) }}" class="btn btn-danger btn-sm">
                <i class="bi bi-file-earmark-pdf-fill me-1"></i>Download PDF
            </a>
            <a href="{{ route('kontratu.show', $kontratu->id) }}" class="btn btn-outline-light btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Haree Detallu
            </a>
            <button type="button" onclick="window.close()" class="btn btn-outline-light btn-sm">Taka</button>
        </div>
    </div>

    @if($kontratu->template_type === 'termu_certu')
        <!-- ===============================================================
             TEMPLATE A: TERMU CERTU (ACORDO KONA-BA SERBISU PERIODO BADAK OU TEMPORÁRIO)
             =============================================================== -->
        <div class="a4-sheet">
            <div class="kop-header">
                <img src="{{ asset('images/logo_rdtl.png') }}" alt="RDTL" class="kop-logo">
                <div class="kop-center">
                    <div class="kop-rdtl">REPÚBLICA DEMOCRÁTICA DE TIMOR-LESTE</div>
                    <div class="kop-gov">IX GOVERNO CONSTITUCIONAL</div>
                    <div class="kop-mi">MINISTÉRIO DO INTERIOR</div>
                    <div class="kop-dept">Direção-Geral de Administração e Finanças</div>
                </div>
                <img src="{{ asset('images/logo_mi.png') }}" alt="Ministério do Interior" class="kop-logo">
            </div>

            <div class="doc-title">ACORDO KONA-BA SERBISU PERIODO BADAK OU TEMPORÁRIO</div>

            <p class="clause-p">1. Ne’e mecanismo ne’ebe prepara tiha ona kona ba serbisu temporario nian, hanesan nune’e</p>

            <table class="meta-list">
                <tr><td style="width: 155px;">Naran Completo</td><td>: <strong>{{ $docData['naran_kompletu'] }}</strong></td></tr>
                <tr><td>Fatin Moris</td><td>: {{ $docData['fatin_moris'] }}</td></tr>
                <tr><td>Data Moris</td><td>: {{ $docData['data_moris'] }}</td></tr>
                <tr><td>Hela Fatin</td><td>: {{ $docData['hela_fatin'] }}</td></tr>
            </table>

            <p class="clause-p">2. Empregado sei serbisu iha periodo temporariamente ba administrasaun Ministério do Plano e Ordenamento.</p>
            <p class="clause-p">3. Serbisu ne’e sei hahu no remata tuir data ne’ebe iha okos ne’e :</p>

            <table class="meta-grid">
                <tr>
                    <td style="width: 155px;">Data komesa serbisu</td>
                    <td style="width: 175px;">: <strong>{{ $docData['data_komesa'] }}</strong></td>
                    <td style="width: 130px;">Data remata Serbisu</td>
                    <td>: <strong>{{ $docData['data_remata'] }}</strong></td>
                </tr>
                <tr>
                    <td>Empregado sei serbisu iha</td>
                    <td>: {{ $docData['diresaun_geral'] }}</td>
                    <td>Knár Serbisu</td>
                    <td>: {{ $docData['kargo_actual'] }}</td>
                </tr>
                <tr>
                    <td>Tekniku Profesional</td>
                    <td>: {{ $docData['klasifikasaun'] }}</td>
                    <td>Hetan Supervisaun</td>
                    <td>: {{ $docData['supervisaun'] }}</td>
                </tr>
            </table>

            <p class="clause-p">4. Empregado sei hatudu servisu ho profesionalidade, matenek ka badaen, no iha kbi’it profisaun hodi hala’o knar ho diak, hodi kontribui ba dezenvolvimento instituisaun no fo atendementu ba públiku ne’ebé maka efisiente no efikas, serbisu sira ne’e hotu sei hetan kontrola direitamente husi ulun bo’ot sira ne’ebé empregado halo kna’r ba.</p>
            <p class="clause-p">5. Servisu nain sei fo assistensia diak ba empregado, bainhira hetan asidente ruma iha oras serbisu.</p>
            <p class="clause-p">6. Servisu nain bele hakotu akordo ho empregado nia serbisu baihira iha razaun los, hanesan empregado aplika atitudi a’at ou la diak iha serbisu fatin hanesan bosok, la tama serbisu la ho justifikasaun ou asaun balun ne’ebé fo impaktu, ikus mai bele kria todan ou hasusar iha fatin serbisu.</p>
            <p class="clause-p">7. Empregado sei simu pagamento ho montante : <strong>{{ $docData['salario_formatted'] }}</strong> pagamento sei kalkula tuir loron tama serbisu bainhira la tama servisu no la ho justifikasaun klaru sei konsidera falta no sei halo deskontu ba salariu.</p>
            <p class="clause-p">8. Loron no horas serbisu, hahu Segunda to’o Sexta-feira, husi tuku 8.00 to’o tuku 5.30 lokraik. Horas han meudia, husi 12.00-13.00</p>
            <p class="clause-p">9. *Lisensa Annual, empregado iha direitu lisensa ba loron serbisu nian hamutuk 20 kada tinan, minimu tempo serbisu tinan 1 (ida).</p>
            <p class="clause-p">10. *Empregado mos iha direitu ba lisensa sira seluk mak hanesan; moras, kazamento, lisensa lutu durante loron tolu (3) no husu atu hato’o pedidu loron tolu antes, karik moras persiza anexa atestadu médiku.</p>
            <p class="clause-p">11. Acordo ne’e sei la fo garantia atu sai nudar funsionario permanente iha Ministério do Plano e Ordenamento.</p>
            <p class="clause-p">12. Wainhira <strong><u>MOSU</u></strong> desijaun politika nebe haktuir katak, hasai/ hamenus orsamentu kategoria Assistensia Téknika/ Bens de Serbisu, ho ida ne’e <strong><u>AUTOMATIKAMENTE</u></strong> serbisu nain sei <strong><u>HAPARA/ TERMINA</u></strong> kontratu ho empregadu.</p>

            <div style="margin: 12px 0 4px 12px;">
                <strong>Aceitasaun no deklarasaun :</strong>
                <div style="margin-left: 14px; margin-top: 4px;">
                    1. Ida ne’e maka kondisaun servisu ne’ebé hetan konkordansia husi serbisu nain no empregadu.
                </div>
                <div style="margin-left: 14px; margin-top: 3px; font-style: italic;">
                    2. Deklarasaun husi empregadu : “ Hau kumpriende no aseita pontus hotu kona ba akordu hanesan mensiona iha leten.
                </div>
            </div>

            <div class="sig-row">
                <div class="sig-box">
                    <div class="sig-line-wrap">
                        <span>Assinatura</span>
                        <span class="sig-line">
                            @if(!empty($docData['emp_signature_path']))
                                <img src="{{ asset($docData['emp_signature_path']) }}" alt="Asinatura Empregadu" class="sig-img">
                            @endif
                        </span>
                    </div>
                    <div style="margin-top: 12px; font-weight: bold;">{{ $docData['naran_kompletu'] }}</div>
                    <div>(Empregadu)</div>
                    <div style="margin-top: 2px;">Data :</div>
                </div>
                <div class="sig-box">
                    <div class="sig-line-wrap">
                        <span>Assinatura</span>
                        <span class="sig-line">
                            @if(!empty($docData['dgaf_signature_path']))
                                <img src="{{ asset($docData['dgaf_signature_path']) }}" alt="Asinatura DGAF" class="sig-img">
                            @endif
                        </span>
                    </div>
                    <div style="margin-top: 12px; font-weight: bold;">{{ $docData['dgaf_signer_name'] ?: "\u{00A0}" }}</div>
                    <div>&nbsp;</div>
                    <div style="margin-top: 2px;">Data :</div>
                </div>
            </div>

            <div class="page-foot-meta">
                <span>Ministério do Interior – Timor-Leste</span>
                <span>Pájina 1 / 1</span>
            </div>
        </div>
    @else
        <!-- ===============================================================
             TEMPLATE B: AJENTE ADMINISTRASAUN PÚBLIKU (PAGE 1 - Agente_1.png)
             =============================================================== -->
        <div class="a4-sheet">
            <div class="kop-header">
                <img src="{{ asset('images/logo_rdtl.png') }}" alt="RDTL" class="kop-logo">
                <div class="kop-center">
                    <div class="kop-rdtl">REPÚBLICA DEMOCRÁTICA DE TIMOR-LESTE</div>
                    <div class="kop-gov">IX GOVERNO CONSTITUCIONAL</div>
                    <div class="kop-mi">MINISTÉRIO DO INTERIOR</div>
                    <div class="kop-dept">Direção-Geral de Administração e Finanças</div>
                </div>
                <img src="{{ asset('images/logo_mi.png') }}" alt="Ministério do Interior" class="kop-logo">
            </div>

            <div class="doc-title">KONTRATU BA SERBISU</div>

            <table class="meta-list">
                <tr><td style="width: 155px;">Naran Completo</td><td>: <strong>{{ $docData['naran_kompletu'] }}</strong></td></tr>
                <tr><td>Fatin Moris</td><td>: {{ $docData['fatin_moris'] }}</td></tr>
                <tr><td>Data Moris</td><td>: {{ $docData['data_moris'] }}</td></tr>
                <tr><td>Hela Fatin</td><td>: {{ $docData['hela_fatin'] }}</td></tr>
            </table>

            <p class="clause-p" style="margin: 10px 0;">
                Kontratu Serbisu : <strong>{{ mb_strtoupper($docData['kargo_actual'], 'UTF-8') }}</strong>
            </p>

            <p class="clause-p">
                Termo ho kondisoens ne’ebé iha relasaun ho pozisaun ne’e mak hakerek iha surat ne’e. Wainhira assina surat ida ne’e hatudu ona katak ita simu pozisaun ne’e no simu termos kondisoens ne’ebé mak iha.
            </p>

            <div class="section-subtitle">TERMOS HO KONDISOENS</div>

            <p class="clause-p">1. Termos de Referencia</p>
            <p class="clause-indent">Hanesan iha aneksu</p>

            <p class="clause-p">2. Periodu ba Serbisu</p>
            <p class="clause-indent">Konratu ida ne’e, halo ho nia durasaun fulan ( {{ $docData['durasaun_fulan'] }} ) nia laran no sei bele estende tan bainhira sei persija, hahu husi :</p>
            <table class="meta-list" style="margin-left: 26px;">
                <tr><td style="width: 145px;">Data komesa serbisu</td><td>: <strong>{{ $docData['data_komesa'] }}</strong></td></tr>
                <tr><td>Data remata serbisu</td><td>: <strong>{{ $docData['data_remata'] }}</strong></td></tr>
            </table>

            <p class="clause-p">3. Remunerasaun</p>
            <p class="clause-indent">Salario hamutuk dollar Amerikanu <strong>{{ $docData['salario_formatted'] }}</strong> kada fulan.</p>

            <p class="clause-p">4. Loron no Oras Serbisu</p>
            <p class="clause-indent">Segunda to’o Sexta-feira, husi tuku 8.00 to’o tuku 5.30 lokraik. Horas han meudia, husi 12.00-13.00</p>

            <p class="clause-p">5. Empregadu wainhira la halo’o serbisu relasaun ho numero 4 / la tama serbisu maka sei halo deskontu salariu tuir loron ne’ebé iha.</p>

            <p class="clause-p">6. Lisensa Annual.</p>
            <p class="clause-indent">*Husu lisensa annual, iha loron serbisu nian hamutuk 20 kada tinan, minimu tempo serbisu tinan 1 (ida).</p>

            <p class="clause-p">7. Lisensa sira seluk</p>
            <p class="clause-indent">*Empregado mos iha direitu ba lisensa sira seluk mak hanesan; moras, kazamento, lisensa lutu durante loron tolu (3) no husu atu hato’o pedidu loron tolu antes, karik moras persiza anexa atestadu médiku.</p>

            <p class="clause-p">8. Terminasaun Akordu.</p>
            <p class="clause-indent">Directora Jeral Administrasaun no Finansas, MPO nudar empregador ba empregadu bele termina akordu ne’e liu husi nota eskrita ida.</p>

            <div class="section-subtitle">ESTIPULASAUN GERAL</div>

            <p class="clause-p">9. Hahalok Etika.</p>
            <p class="clause-indent">Empregadu sei la simu ou halo pagamento, kona ba saida deit, ne’ebé konsidera ilegal ou pratika korupsaun, direita ou indireta ba kualker hamaus (inducement) ou fo buat ilegal ruma durante hala’o serbisu iha Gabinete Jeral Administrasaun no Finansas. Karik akontense pratika ilegal ou korupsaun ne’e hanesan baze hodi termina akordu ne’e.</p>
            <p class="clause-indent">Durante periodu serbisu, empregadu sei :</p>
            <p class="sub-alpha">a) Respeita no labele viola lei ho regulamentus ne’ebé vigora iha Timor-Leste</p>
            <p class="sub-alpha">b) Labele publika, parte balu ou tomak, ho intesaun saida deit, kuaker dokumentasaun ne’ebé relasiona ho MPO ou organizasaun Govermental seluk sei la iha autorizasaun escrita husi orgauns kompotente.</p>
            <p class="sub-alpha">c) Tahan an husi kualker asaun ne’ebé sei hamosu dezentendimentu, dezarmonizasaun ou inmizade entre empregadus sira ou perturba serbisu Estado nian.</p>

            <div class="page-foot-meta">
                <span>Ministério do Interior – Timor-Leste</span>
                <span>Pájina 1 / 2</span>
            </div>
        </div>

        <!-- ===============================================================
             TEMPLATE B: AJENTE ADMINISTRASAUN PÚBLIKU (PAGE 2 - Agente_2.png)
             =============================================================== -->
        <div class="a4-sheet">
            <div class="kop-header">
                <img src="{{ asset('images/logo_rdtl.png') }}" alt="RDTL" class="kop-logo">
                <div class="kop-center">
                    <div class="kop-rdtl">REPÚBLICA DEMOCRÁTICA DE TIMOR-LESTE</div>
                    <div class="kop-gov">IX GOVERNO CONSTITUCIONAL</div>
                    <div class="kop-mi">MINISTÉRIO DO INTERIOR</div>
                    <div class="kop-dept">Direção-Geral de Administração e Finanças</div>
                </div>
                <img src="{{ asset('images/logo_mi.png') }}" alt="Ministério do Interior" class="kop-logo">
            </div>

            <p class="clause-p" style="margin-top: 18px;">10. Konfidensialidade</p>
            <p class="clause-indent">Empregadu aseitahalo tuir prosidementu hotu-hotu no proibidu fo sai ba publikus ne’ebé iha relasaun ho konfidensialidade ho seguransa informasaun ka dokumentus confidensiais Governu Timor-Leste nina. Kualker pratika ne’ebé viola buat hirak ne’e sei hetan tratamento tuir lei disiplina ho regulamentu sira Timor-Leste nian.</p>

            <p class="clause-p" style="margin-top: 12px;">11. Relatorius</p>
            <p class="clause-indent">Halo relatoriu reguler, kona ba aktividades hotu-hotu, hodi hato’o ba S.E MPO no Directora Jeral Administrasaun no Finansas.</p>

            <p style="text-align: center; margin-top: 32px; font-size: 10.8pt;">Akordu ne’e assina husi :</p>

            <div class="sig-row" style="margin-top: 52px;">
                <div class="sig-box">
                    <div class="sig-line-wrap">
                        <span>Assinatura</span>
                        <span class="sig-line">
                            @if(!empty($docData['emp_signature_path']))
                                <img src="{{ asset($docData['emp_signature_path']) }}" alt="Asinatura Empregadu" class="sig-img">
                            @endif
                        </span>
                    </div>
                    <div style="margin-top: 12px; font-weight: bold;">{{ $docData['naran_kompletu'] }}</div>
                    <div>(Empregadu)</div>
                    <div style="margin-top: 2px;">Data :</div>
                </div>
                <div class="sig-box">
                    <div class="sig-line-wrap">
                        <span>Assinatura</span>
                        <span class="sig-line">
                            @if(!empty($docData['dgaf_signature_path']))
                                <img src="{{ asset($docData['dgaf_signature_path']) }}" alt="Asinatura DGAF" class="sig-img">
                            @endif
                        </span>
                    </div>
                    <div style="margin-top: 12px; font-weight: bold;">{{ $docData['dgaf_signer_name'] ?: "\u{00A0}" }}</div>
                    <div>&nbsp;</div>
                    <div style="margin-top: 2px;">Data :</div>
                </div>
            </div>

            <div class="nb-footer">
                <div>Nb :</div>
                <div>*Artigo 53, Lei No. 5/2009, de 15 Julho Primeira Alteração da Lei No. 8/2004 de 16 de Junho Aprovação e Estatuto da Função Pública</div>
            </div>

            <div class="page-foot-meta">
                <span>Ministério do Interior – Timor-Leste</span>
                <span>Pájina 2 / 2</span>
            </div>
        </div>
    @endif

    @if(!empty($autoPrint))
    <script>
        window.addEventListener('load', function () {
            setTimeout(function () { window.print(); }, 350);
        });
    </script>
    @endif
</body>
</html>
