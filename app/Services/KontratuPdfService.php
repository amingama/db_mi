<?php

namespace App\Services;

use App\Models\Funcionario;
use App\Models\KontratuFunsionariu;

class KontratuPdfService
{
    public const A4_W = 595.28;
    public const A4_H = 841.89;
    public const MARGIN_L = 48.0;
    public const MARGIN_R = 48.0;

    /**
     * Build shared normalized contract view-data array from a KontratuFunsionariu + Funcionario.
     */
    public static function buildContractData(KontratuFunsionariu $kontratu): array
    {
        /** @var Funcionario|null $emp */
        $emp = $kontratu->funcionario;
        $fallbackAddr = trim(implode(', ', array_filter([
            $emp?->aldeia_hela,
            $emp?->suco_hela,
            $emp?->posto_hela,
            $emp?->municipio_hela,
        ])));

        $salario = (float) ($kontratu->total_vencimentu_por_mes ?: ($emp?->total_vencimento ?? 0));
        $assinaOna = ($kontratu->assina_ona ?? 'Lae') === 'Sim' ? 'Sim' : 'Lae';
        $empSignPath = ($assinaOna === 'Sim' && !empty($emp?->asinatura) && file_exists(public_path($emp->asinatura)))
            ? $emp->asinatura
            : null;
        $dgaf = self::resolveDgafSigner();
        $dgafSignPath = ($assinaOna === 'Sim' && !empty($dgaf['signature_path']))
            ? $dgaf['signature_path']
            : null;

        return [
            'naran_kompletu'      => trim((string) ($emp?->naran_kompletu ?? '-')),
            'fatin_moris'         => trim((string) ($emp?->fatin_moris ?: ($emp?->municipio_moris ?: '-'))) ?: '-',
            'data_moris'          => $emp?->data_moris ? $emp->data_moris->format('d/m/Y') : '-',
            'hela_fatin'          => trim((string) ($emp?->hela_fatin ?: ($fallbackAddr ?: '-'))) ?: '-',
            'data_komesa'         => $kontratu->data_komesa_servisu ? $kontratu->data_komesa_servisu->format('d/m/Y') : ($emp?->data_comesa_servisu ? $emp->data_comesa_servisu->format('d/m/Y') : '-'),
            'data_remata'         => $kontratu->data_remata_servisu ? $kontratu->data_remata_servisu->format('d/m/Y') : ($emp?->data_remata_servisu ? $emp->data_remata_servisu->format('d/m/Y') : '-'),
            'data_emmisaun'       => $kontratu->data_emmisaun ? $kontratu->data_emmisaun->format('d/m/Y') : '-',
            'data_valido'         => $kontratu->data_valido ? $kontratu->data_valido->format('d/m/Y') : '-',
            'diresaun_geral'      => trim((string) ($emp?->diresaun_geral ?: '-')) ?: '-',
            'kargo_actual'        => trim((string) ($emp?->kargo_actual ?: ($emp?->cargo ?: '-'))) ?: '-',
            'klasifikasaun'       => trim((string) ($kontratu->klasifikasaun_servisu ?: ($emp?->klasifikasaun_servisu ?: '-'))) ?: '-',
            'supervisaun'         => trim((string) ($kontratu->supervisaun ?: ($emp?->supervisaun ?: '-'))) ?: '-',
            'salario_formatted'   => '$' . number_format($salario, 2),
            'durasaun_fulan'      => (string) $kontratu->durasaun_fulan,
            'razao_renova'        => $kontratu->razao_renova_kontratu ?? 'Foun',
            'assina_ona'          => $assinaOna,
            'emp_signature_path'  => $empSignPath,
            'status_kontratu'     => $kontratu->dynamic_status,
            'template_type'       => $kontratu->template_type,
            'dgaf_signer_name'    => $dgaf['name'] ?? null,
            'dgaf_signature_path' => $dgafSignPath,
        ];
    }

    /**
     * Resolve DGAF official (Naran Kompletu * + Digital Signature) when Diresaun Jerál / Gabinete * is DGAF.
     */
    public static function resolveDgafSigner(): ?array
    {
        $normalize = function (?string $val): string {
            $v = mb_strtolower(trim((string) $val), 'UTF-8');
            if ($v === '') {
                return '';
            }
            if (function_exists('normalizer_normalize')) {
                $norm = normalizer_normalize($v, \Normalizer::FORM_D);
                if ($norm !== false) {
                    $v = preg_replace('~[\p{Mn}]~u', '', $norm);
                }
            }
            return trim(preg_replace('/\s+/', ' ', $v));
        };

        $candidates = Funcionario::orderByRaw("CASE WHEN status_servisu = 'Ativu' THEN 0 ELSE 1 END")
            ->orderByDesc('id')
            ->get(['id', 'naran_kompletu', 'diresaun_geral', 'kargo_actual', 'cargo', 'status_servisu', 'asinatura']);

        $best = null;
        $bestScore = -1;

        foreach ($candidates as $emp) {
            $dg = $normalize($emp->diresaun_geral);
            $kargo = $normalize($emp->kargo_actual);
            $cargo = $normalize($emp->cargo);
            $isDgaf = str_contains($dg, 'dgaf')
                || ((str_contains($dg, 'direcao-geral') || str_contains($dg, 'direcao geral')) && (str_contains($dg, 'financas') || str_contains($dg, 'fincas')) && (str_contains($dg, 'administracao') || str_contains($dg, 'adminitracao')))
                || ((str_contains($kargo, 'direcao-geral') || str_contains($kargo, 'direcao geral')) && (str_contains($kargo, 'financas') || str_contains($kargo, 'fincas')) && (str_contains($kargo, 'administracao') || str_contains($kargo, 'adminitracao')));

            if (!$isDgaf) {
                continue;
            }

            $score = 1;
            $hasSign = !empty($emp->asinatura) && file_exists(public_path($emp->asinatura));

            if (str_contains($kargo, 'diretor') && str_contains($kargo, 'geral')) {
                $score += 100;
            } elseif (str_contains($kargo, 'diretor') && str_contains($kargo, 'nacional')) {
                $score += 40;
            } elseif (str_contains($cargo, 'director geral') || str_contains($cargo, 'diretor geral')) {
                $score += 15;
            } elseif (str_contains($kargo, 'chefe')) {
                $score += 10;
            }

            if ($hasSign) {
                $score += 25;
            }
            if ($normalize($emp->status_servisu) === 'ativu') {
                $score += 5;
            }

            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $emp;
            }
        }

        if (!$best) {
            return null;
        }

        $sigPath = (!empty($best->asinatura) && file_exists(public_path($best->asinatura)))
            ? $best->asinatura
            : null;

        return [
            'name'           => trim((string) $best->naran_kompletu),
            'signature_path' => $sigPath,
        ];
    }

    /**
     * Convenience helper returning resolved DGAF signer name.
     */
    public static function resolveDgafSignerName(): ?string
    {
        $dgaf = self::resolveDgafSigner();
        return $dgaf['name'] ?? null;
    }

    /**
     * Generate genuine multi-page A4 vector PDF for Termu Certu or Ajente Administrasaun Públiku.
     */
    public function generateContractPdf(KontratuFunsionariu $kontratu): string
    {
        $kontratu->loadMissing('funcionario');
        $d = self::buildContractData($kontratu);
        $pages = $kontratu->template_type === KontratuFunsionariu::TEMPLATE_AJENTE
            ? $this->buildAjentePages($d)
            : $this->buildTermuCertuPages($d);

        $extraImages = [];
        if (!empty($d['emp_signature_path'])) {
            $extraImages['SignEmp'] = $this->signatureToPdfImageObject(public_path($d['emp_signature_path']));
        }
        if (!empty($d['dgaf_signature_path'])) {
            $extraImages['SignDgaf'] = $this->signatureToPdfImageObject(public_path($d['dgaf_signature_path']));
        }

        return $this->assembleA4Pdf($pages, false, $extraImages);
    }

    /**
     * Generate multi-page A4 Landscape PDF report for filtered contract lists or renewal histories.
     */
    public function generateReportPdf(string $reportTitle, array $headers, array $rows, string $subtitle = ''): string
    {
        $pageW = self::A4_H; // Landscape: 841.89
        $pageH = self::A4_W; // Landscape: 595.28
        $marginL = 36.0;
        $marginR = 36.0;
        $usableW = $pageW - $marginL - $marginR;

        $colCount = max(1, count($headers));
        $colW = $usableW / $colCount;

        $pages = [];
        $buf = '';
        $y = $this->appendKopHeader($buf, $pageW, $pageH, $marginL, $marginR, $reportTitle, $subtitle);
        $y -= 10;

        $drawTableHeader = function () use (&$buf, &$y, $headers, $colW, $marginL, $usableW) {
            $buf .= "0.043 0.235 0.408 rg\n";
            $buf .= sprintf("%.2F %.2F %.2F %.2F re f\n", $marginL, $y - 18, $usableW, 18);
            $buf .= "1 1 1 rg\n";
            foreach ($headers as $idx => $hText) {
                $cx = $marginL + ($idx * $colW) + 4;
                $buf .= $this->pdfText('F2', 8.0, $cx, $y - 12.5, $this->truncateToWidth((string) $hText, 'F2', 8.0, $colW - 8));
            }
            $buf .= "0 0 0 rg\n";
            $y -= 20;
        };

        $drawTableHeader();

        if (empty($rows)) {
            $buf .= $this->pdfText('F3', 9.5, $marginL + 6, $y - 14, 'La iha dadus tuir filtru ne\'ebé hili.');
            $y -= 22;
        } else {
            foreach ($rows as $rIdx => $row) {
                if ($y < 52) {
                    $pages[] = $buf;
                    $buf = '';
                    $y = $this->appendKopHeader($buf, $pageW, $pageH, $marginL, $marginR, $reportTitle, $subtitle);
                    $y -= 10;
                    $drawTableHeader();
                }

                if ($rIdx % 2 === 1) {
                    $buf .= "0.965 0.975 0.990 rg\n";
                    $buf .= sprintf("%.2F %.2F %.2F %.2F re f\n", $marginL, $y - 16, $usableW, 16);
                }
                $buf .= "0.82 0.85 0.90 RG 0.4 w\n";
                $buf .= sprintf("%.2F %.2F m %.2F %.2F l S\n", $marginL, $y - 16, $marginL + $usableW, $y - 16);
                $buf .= "0.08 0.08 0.08 rg\n";

                foreach (array_values($row) as $idx => $val) {
                    if ($idx >= $colCount) {
                        break;
                    }
                    $cx = $marginL + ($idx * $colW) + 4;
                    $buf .= $this->pdfText('F1', 8.0, $cx, $y - 11.5, $this->truncateToWidth((string) $val, 'F1', 8.0, $colW - 8));
                }
                $y -= 16;
            }
        }

        $pages[] = $buf;

        return $this->assembleA4Pdf($pages, true);
    }

    /**
     * Build Termu Certu contract PDF page stream(s) strictly following Termu Certo.png wording & numbering.
     */
    private function buildTermuCertuPages(array $d): array
    {
        $w = self::A4_W;
        $h = self::A4_H;
        $mL = self::MARGIN_L;
        $mR = self::MARGIN_R;
        $usableW = $w - $mL - $mR;

        $pages = [];
        $buf = '';
        $y = $this->appendKopHeader($buf, $w, $h, $mL, $mR);
        $y -= 10;

        $checkBreak = function (float $needed) use (&$pages, &$buf, &$y, $w, $h, $mL, $mR) {
            if ($y - $needed < 52) {
                $pages[] = $buf;
                $buf = '';
                $y = $this->appendKopHeader($buf, $w, $h, $mL, $mR);
                $y -= 10;
            }
        };

        // Underlined centered document title
        $title = 'ACORDO KONA-BA SERBISU PERIODO BADAK OU TEMPORÁRIO';
        $buf .= $this->pdfCenteredText('F2', 11.5, $w / 2, $y, $title);
        $tw = $this->approxWidth($title, 'F2', 11.5);
        $buf .= sprintf("0 0 0 RG 0.8 w %.2F %.2F m %.2F %.2F l S\n", ($w - $tw) / 2, $y - 2.5, ($w + $tw) / 2, $y - 2.5);
        $y -= 20;

        $writePara = function (string $text, string $font = 'F1', float $size = 9.5, float $indent = 0.0, float $leading = 13.0) use (&$buf, &$y, $mL, $usableW, $checkBreak) {
            $lines = $this->wrapText($text, $font, $size, $usableW - $indent);
            foreach ($lines as $line) {
                $checkBreak($leading + 2);
                $buf .= $this->pdfText($font, $size, $mL + $indent, $y, $line);
                $y -= $leading;
            }
        };

        $writePara("1. Ne’e mecanismo ne’ebe prepara tiha ona kona ba serbisu temporario nian, hanesan nune’e");
        $y -= 3;

        // 4-row personal detail list
        $personalRows = [
            ['Naran Completo', $d['naran_kompletu']],
            ['Fatin Moris', $d['fatin_moris']],
            ['Data Moris', $d['data_moris']],
            ['Hela Fatin', $d['hela_fatin']],
        ];
        foreach ($personalRows as [$lbl, $val]) {
            $checkBreak(15);
            $buf .= $this->pdfText('F1', 9.5, $mL + 18, $y, $lbl);
            $buf .= $this->pdfText('F1', 9.5, $mL + 138, $y, ': ' . $val);
            $y -= 13.5;
        }
        $y -= 4;

        $writePara("2. Empregado sei serbisu iha periodo temporariamente ba administrasaun Ministério do Plano e Ordenamento.");
        $y -= 2;

        $writePara("3. Serbisu ne’e sei hahu no remata tuir data ne’ebe iha okos ne’e :");
        $y -= 2;

        // 2-column service info grid matching Termu Certo.png
        $gridRows = [
            ['Data komesa serbisu', $d['data_komesa'], 'Data remata Serbisu', $d['data_remata']],
            ['Empregado sei serbisu iha', $d['diresaun_geral'], 'Knár Serbisu', $d['kargo_actual']],
            ['Tekniku Profesional', $d['klasifikasaun'], 'Hetan Supervisaun', $d['supervisaun']],
        ];
        foreach ($gridRows as [$l1, $v1, $l2, $v2]) {
            $lines1 = $this->wrapText($v1, 'F1', 9.0, 125);
            $lines2 = $this->wrapText($v2, 'F1', 9.0, 130);
            $rowLines = max(count($lines1), count($lines2));
            $checkBreak(($rowLines * 11.5) + 4);
            $buf .= $this->pdfText('F1', 9.0, $mL + 18, $y, $l1);
            $buf .= $this->pdfText('F1', 9.0, $mL + 268, $y, $l2);
            for ($li = 0; $li < $rowLines; $li++) {
                $curY = $y - ($li * 11.2);
                if (isset($lines1[$li])) {
                    $buf .= $this->pdfText('F1', 9.0, $mL + 132, $curY, ($li === 0 ? ': ' : '  ') . $lines1[$li]);
                }
                if (isset($lines2[$li])) {
                    $buf .= $this->pdfText('F1', 9.0, $mL + 368, $curY, ($li === 0 ? ': ' : '  ') . $lines2[$li]);
                }
            }
            $y -= ($rowLines * 11.2) + 3.0;
        }
        $y -= 4;

        $writePara("4. Empregado sei hatudu servisu ho profesionalidade, matenek ka badaen, no iha kbi’it profisaun hodi hala’o knar ho diak, hodi kontribui ba dezenvolvimento instituisaun no fo atendementu ba públiku ne’ebé maka efisiente no efikas, serbisu sira ne’e hotu sei hetan kontrola direitamente husi ulun bo’ot sira ne’ebé empregado halo kna’r ba.");
        $y -= 2;
        $writePara("5. Servisu nain sei fo assistensia diak ba empregado, bainhira hetan asidente ruma iha oras serbisu.");
        $y -= 2;
        $writePara("6. Servisu nain bele hakotu akordo ho empregado nia serbisu baihira iha razaun los, hanesan empregado aplika atitudi a’at ou la diak iha serbisu fatin hanesan bosok, la tama serbisu la ho justifikasaun ou asaun balun ne’ebé fo impaktu, ikus mai bele kria todan ou hasusar iha fatin serbisu.");
        $y -= 2;
        $writePara("7. Empregado sei simu pagamento ho montante : " . $d['salario_formatted'] . " pagamento sei kalkula tuir loron tama serbisu bainhira la tama servisu no la ho justifikasaun klaru sei konsidera falta no sei halo deskontu ba salariu.");
        $y -= 2;
        $writePara("8. Loron no horas serbisu, hahu Segunda to’o Sexta-feira, husi tuku 8.00 to’o tuku 5.30 lokraik. Horas han meudia, husi 12.00-13.00");
        $y -= 2;
        $writePara("9. *Lisensa Annual, empregado iha direitu lisensa ba loron serbisu nian hamutuk 20 kada tinan, minimu tempo serbisu tinan 1 (ida).");
        $y -= 2;
        $writePara("10. *Empregado mos iha direitu ba lisensa sira seluk mak hanesan; moras, kazamento, lisensa lutu durante loron tolu (3) no husu atu hato’o pedidu loron tolu antes, karik moras persiza anexa atestadu médiku.");
        $y -= 2;
        $writePara("11. Acordo ne’e sei la fo garantia atu sai nudar funsionario permanente iha Ministério do Plano e Ordenamento.");
        $y -= 2;
        $writePara("12. Wainhira MOSU desijaun politika nebe haktuir katak, hasai/ hamenus orsamentu kategoria Assistensia Téknika/ Bens de Serbisu, ho ida ne’e AUTOMATIKAMENTE serbisu nain sei HAPARA/ TERMINA kontratu ho empregadu.");
        $y -= 6;

        // Acceptance section
        $checkBreak(105);
        $buf .= $this->pdfText('F2', 9.5, $mL + 10, $y, 'Aceitasaun no deklarasaun :');
        $y -= 13;
        $writePara("1. Ida ne’e maka kondisaun servisu ne’ebé hetan konkordansia husi serbisu nain no empregadu.", 'F1', 9.3, 18.0, 12.5);
        $writePara("2. Deklarasaun husi empregadu : “ Hau kumpriende no aseita pontus hotu kona ba akordu hanesan mensiona iha leten.", 'F3', 9.3, 18.0, 12.5);

        $y -= 26;
        $checkBreak(68);
        if (!empty($d['emp_signature_path'])) {
            $buf .= sprintf("q 118 0 0 34 %.2F %.2F cm /SignEmp Do Q\n", $mL + 56, $y - 1);
        }
        if (!empty($d['dgaf_signature_path'])) {
            $buf .= sprintf("q 118 0 0 34 %.2F %.2F cm /SignDgaf Do Q\n", $mL + 331, $y - 1);
        }
        $buf .= $this->pdfText('F1', 9.5, $mL, $y, 'Assinatura _____________________________');
        $buf .= $this->pdfText('F1', 9.5, $mL + 275, $y, 'Assinatura _____________________________');
        $y -= 26;
        $buf .= $this->pdfText('F2', 9.5, $mL, $y, $d['naran_kompletu']);
        if (!empty($d['dgaf_signer_name'])) {
            $buf .= $this->pdfText('F2', 9.5, $mL + 275, $y, $d['dgaf_signer_name']);
        }
        $y -= 13;
        $buf .= $this->pdfText('F1', 9.5, $mL, $y, '(Empregadu)');
        $y -= 14;
        $buf .= $this->pdfText('F1', 9.5, $mL, $y, 'Data :');
        $buf .= $this->pdfText('F1', 9.5, $mL + 275, $y, 'Data :');

        $pages[] = $buf;

        return $pages;
    }

    /**
     * Build 2-page Ajente Administrasaun Públiku PDF streams strictly following Agente_1.png & Agente_2.png.
     */
    private function buildAjentePages(array $d): array
    {
        $w = self::A4_W;
        $h = self::A4_H;
        $mL = self::MARGIN_L;
        $mR = self::MARGIN_R;
        $usableW = $w - $mL - $mR;

        // ---------------- PAGE 1 (Agente_1.png) ----------------
        $buf1 = '';
        $y = $this->appendKopHeader($buf1, $w, $h, $mL, $mR);
        $y -= 10;

        $title1 = 'KONTRATU BA SERBISU';
        $buf1 .= $this->pdfCenteredText('F2', 12.5, $w / 2, $y, $title1);
        $tw1 = $this->approxWidth($title1, 'F2', 12.5);
        $buf1 .= sprintf("0 0 0 RG 0.8 w %.2F %.2F m %.2F %.2F l S\n", ($w - $tw1) / 2, $y - 2.5, ($w + $tw1) / 2, $y - 2.5);
        $y -= 22;

        foreach ([
            ['Naran Completo', $d['naran_kompletu']],
            ['Fatin Moris', $d['fatin_moris']],
            ['Data Moris', $d['data_moris']],
            ['Hela Fatin', $d['hela_fatin']],
        ] as [$lbl, $val]) {
            $buf1 .= $this->pdfText('F1', 9.5, $mL + 16, $y, $lbl);
            $buf1 .= $this->pdfText('F1', 9.5, $mL + 136, $y, ': ' . $val);
            $y -= 13.5;
        }
        $y -= 6;

        $buf1 .= $this->pdfText('F1', 9.5, $mL, $y, 'Kontratu Serbisu : ');
        $buf1 .= $this->pdfText('F2', 9.8, $mL + 84, $y, mb_strtoupper($d['kargo_actual'], 'UTF-8'));
        $y -= 18;

        $writeP1 = function (string $text, string $font = 'F1', float $size = 9.3, float $indent = 0.0, float $leading = 12.2) use (&$buf1, &$y, $mL, $usableW) {
            foreach ($this->wrapText($text, $font, $size, $usableW - $indent) as $line) {
                $buf1 .= $this->pdfText($font, $size, $mL + $indent, $y, $line);
                $y -= $leading;
            }
        };

        $writeP1("Termo ho kondisoens ne’ebé iha relasaun ho pozisaun ne’e mak hakerek iha surat ne’e. Wainhira assina surat ida ne’e hatudu ona katak ita simu pozisaun ne’e no simu termos kondisoens ne’ebé mak iha.");
        $y -= 6;

        $sub1 = 'TERMOS HO KONDISOENS';
        $buf1 .= $this->pdfCenteredText('F2', 11.0, $w / 2, $y, $sub1);
        $tws1 = $this->approxWidth($sub1, 'F2', 11.0);
        $buf1 .= sprintf("0 0 0 RG 0.7 w %.2F %.2F m %.2F %.2F l S\n", ($w - $tws1) / 2, $y - 2, ($w + $tws1) / 2, $y - 2);
        $y -= 16;

        $writeP1("1. Termos de Referencia", 'F1', 9.4, 0, 12);
        $writeP1("Hanesan iha aneksu", 'F1', 9.3, 14, 12);
        $y -= 2;

        $writeP1("2. Periodu ba Serbisu", 'F1', 9.4, 0, 12);
        $writeP1("Konratu ida ne’e, halo ho nia durasaun fulan ( " . $d['durasaun_fulan'] . " ) nia laran no sei bele estende tan bainhira sei persija, hahu husi :", 'F1', 9.3, 14, 12);
        $buf1 .= $this->pdfText('F1', 9.3, $mL + 18, $y, 'Data komesa serbisu');
        $buf1 .= $this->pdfText('F1', 9.3, $mL + 130, $y, ': ' . $d['data_komesa']);
        $y -= 12.5;
        $buf1 .= $this->pdfText('F1', 9.3, $mL + 18, $y, 'Data remata serbisu');
        $buf1 .= $this->pdfText('F1', 9.3, $mL + 130, $y, ': ' . $d['data_remata']);
        $y -= 14;

        $writeP1("3. Remunerasaun", 'F1', 9.4, 0, 12);
        $writeP1("Salario hamutuk dollar Amerikanu " . $d['salario_formatted'] . " kada fulan.", 'F1', 9.3, 14, 13);

        $writeP1("4. Loron no Oras Serbisu", 'F1', 9.4, 0, 12);
        $writeP1("Segunda to’o Sexta-feira, husi tuku 8.00 to’o tuku 5.30 lokraik. Horas han meudia, husi 12.00-13.00", 'F1', 9.3, 14, 13);

        $writeP1("5. Empregadu wainhira la halo’o serbisu relasaun ho numero 4 / la tama serbisu maka sei halo deskontu salariu tuir loron ne’ebé iha.", 'F1', 9.3, 0, 12.5);

        $writeP1("6. Lisensa Annual.", 'F1', 9.4, 0, 12);
        $writeP1("*Husu lisensa annual, iha loron serbisu nian hamutuk 20 kada tinan, minimu tempo serbisu tinan 1 (ida).", 'F1', 9.3, 14, 13);

        $writeP1("7. Lisensa sira seluk", 'F1', 9.4, 0, 12);
        $writeP1("*Empregado mos iha direitu ba lisensa sira seluk mak hanesan; moras, kazamento, lisensa lutu durante loron tolu (3) no husu atu hato’o pedidu loron tolu antes, karik moras persiza anexa atestadu médiku.", 'F1', 9.3, 14, 13);

        $writeP1("8. Terminasaun Akordu.", 'F1', 9.4, 0, 12);
        $writeP1("Directora Jeral Administrasaun no Finansas, MPO nudar empregador ba empregadu bele termina akordu ne’e liu husi nota eskrita ida.", 'F1', 9.3, 14, 14);

        $y -= 4;
        $sub2 = 'ESTIPULASAUN GERAL';
        $buf1 .= $this->pdfCenteredText('F2', 11.0, $w / 2, $y, $sub2);
        $tws2 = $this->approxWidth($sub2, 'F2', 11.0);
        $buf1 .= sprintf("0 0 0 RG 0.7 w %.2F %.2F m %.2F %.2F l S\n", ($w - $tws2) / 2, $y - 2, ($w + $tws2) / 2, $y - 2);
        $y -= 16;

        $writeP1("9. Hahalok Etika.", 'F1', 9.4, 0, 12);
        $writeP1("Empregadu sei la simu ou halo pagamento, kona ba saida deit, ne’ebé konsidera ilegal ou pratika korupsaun, direita ou indireta ba kualker hamaus (inducement) ou fo buat ilegal ruma durante hala’o serbisu iha Gabinete Jeral Administrasaun no Finansas. Karik akontense pratika ilegal ou korupsaun ne’e hanesan baze hodi termina akordu ne’e.", 'F1', 9.2, 14, 12);
        $y -= 2;
        $writeP1("Durante periodu serbisu, empregadu sei :", 'F1', 9.2, 14, 12);
        $writeP1("a) Respeita no labele viola lei ho regulamentus ne’ebé vigora iha Timor-Leste", 'F1', 9.2, 14, 12);
        $writeP1("b) Labele publika, parte balu ou tomak, ho intesaun saida deit, kuaker dokumentasaun ne’ebé relasiona ho MPO ou organizasaun Govermental seluk sei la iha autorizasaun escrita husi orgauns kompotente.", 'F1', 9.2, 14, 12);
        $writeP1("c) Tahan an husi kualker asaun ne’ebé sei hamosu dezentendimentu, dezarmonizasaun ou inmizade entre empregadus sira ou perturba serbisu Estado nian.", 'F1', 9.2, 14, 12);

        // ---------------- PAGE 2 (Agente_2.png) ----------------
        $buf2 = '';
        $y2 = $this->appendKopHeader($buf2, $w, $h, $mL, $mR);
        $y2 -= 14;

        $writeP2 = function (string $text, string $font = 'F1', float $size = 9.6, float $indent = 0.0, float $leading = 13.5) use (&$buf2, &$y2, $mL, $usableW) {
            foreach ($this->wrapText($text, $font, $size, $usableW - $indent) as $line) {
                $buf2 .= $this->pdfText($font, $size, $mL + $indent, $y2, $line);
                $y2 -= $leading;
            }
        };

        $writeP2("10. Konfidensialidade", 'F1', 9.6, 0, 13.5);
        $writeP2("Empregadu aseitahalo tuir prosidementu hotu-hotu no proibidu fo sai ba publikus ne’ebé iha relasaun ho konfidensialidade ho seguransa informasaun ka dokumentus confidensiais Governu Timor-Leste nina. Kualker pratika ne’ebé viola buat hirak ne’e sei hetan tratamento tuir lei disiplina ho regulamentu sira Timor-Leste nian.", 'F1', 9.6, 18, 13.5);
        $y2 -= 10;

        $writeP2("11. Relatorius", 'F1', 9.6, 0, 13.5);
        $writeP2("Halo relatoriu reguler, kona ba aktividades hotu-hotu, hodi hato’o ba S.E MPO no Directora Jeral Administrasaun no Finansas.", 'F1', 9.6, 18, 13.5);
        $y2 -= 24;

        $buf2 .= $this->pdfCenteredText('F1', 9.8, $w / 2, $y2, "Akordu ne’e assina husi :");
        $y2 -= 55;

        if (!empty($d['emp_signature_path'])) {
            $buf2 .= sprintf("q 118 0 0 34 %.2F %.2F cm /SignEmp Do Q\n", $mL + 56, $y2 - 1);
        }
        if (!empty($d['dgaf_signature_path'])) {
            $buf2 .= sprintf("q 118 0 0 34 %.2F %.2F cm /SignDgaf Do Q\n", $mL + 331, $y2 - 1);
        }
        $buf2 .= $this->pdfText('F1', 9.6, $mL, $y2, 'Assinatura ___________________________');
        $buf2 .= $this->pdfText('F1', 9.6, $mL + 275, $y2, 'Assinatura ___________________________');
        $y2 -= 28;
        $buf2 .= $this->pdfText('F2', 9.6, $mL, $y2, $d['naran_kompletu']);
        if (!empty($d['dgaf_signer_name'])) {
            $buf2 .= $this->pdfText('F2', 9.6, $mL + 275, $y2, $d['dgaf_signer_name']);
        }
        $y2 -= 13;
        $buf2 .= $this->pdfText('F1', 9.6, $mL, $y2, '(Empregadu)');
        $y2 -= 14;
        $buf2 .= $this->pdfText('F1', 9.6, $mL, $y2, 'Data :');
        $buf2 .= $this->pdfText('F1', 9.6, $mL + 275, $y2, 'Data :');

        // Bottom legal footnote bar matching Agente_2.png
        $buf2 .= "0 0 0 rg\n";
        $buf2 .= sprintf("%.2F %.2F %.2F %.2F re f\n", $mL - 10, 62, $usableW + 20, 32);
        $buf2 .= "1 1 1 rg\n";
        $buf2 .= $this->pdfText('F4', 8.8, $mL - 6, 82, 'Nb :');
        $buf2 .= $this->pdfText('F4', 8.8, $mL - 6, 68, '*Artigo 53, Lei No. 5/2009, de 15 Julho Primeira Alteração da Lei No. 8/2004 de 16 de Junho Aprovação e Estatuto da Função Pública');
        $buf2 .= "0 0 0 rg\n";

        return [$buf1, $buf2];
    }

    /**
     * Draw official symmetric RDTL + Ministério do Interior Kop Header onto PDF page buffer.
     */
    private function appendKopHeader(string &$buf, float $pageW, float $pageH, float $mL, float $mR, ?string $extraTitle = null, ?string $extraSub = null): float
    {
        $topY = $pageH - 36;
        // RDTL Seal left, MI Crest right (46x46 pt)
        $buf .= sprintf("q 46 0 0 46 %.2F %.2F cm /LogoRdtl Do Q\n", $mL, $topY - 42);
        $buf .= sprintf("q 46 0 0 46 %.2F %.2F cm /LogoMi Do Q\n", $pageW - $mR - 46, $topY - 42);

        $cx = $pageW / 2;
        $buf .= "0.043 0.235 0.408 rg\n";
        $buf .= $this->pdfCenteredText('F2', 11.5, $cx, $topY - 6, 'REPÚBLICA DEMOCRÁTICA DE TIMOR-LESTE');
        $buf .= $this->pdfCenteredText('F2', 9.8, $cx, $topY - 19, 'IX GOVERNO CONSTITUCIONAL');
        $buf .= "0.86 0.43 0.04 rg\n";
        $buf .= $this->pdfCenteredText('F2', 11.0, $cx, $topY - 33, 'MINISTÉRIO DO INTERIOR');
        $buf .= "0.20 0.24 0.30 rg\n";
        $buf .= $this->pdfCenteredText('F1', 8.8, $cx, $topY - 45, 'Direção-Geral de Administração e Finanças • Sistema Jestaun Kontratu Funsionáriu');
        $buf .= "0 0 0 rg\n";

        $lineY = $topY - 54;
        $buf .= sprintf("0.043 0.235 0.408 RG 1.4 w %.2F %.2F m %.2F %.2F l S\n", $mL, $lineY, $pageW - $mR, $lineY);
        $buf .= sprintf("0.93 0.52 0.09 RG 0.8 w %.2F %.2F m %.2F %.2F l S\n", $mL, $lineY - 2.5, $pageW - $mR, $lineY - 2.5);
        $buf .= "0 0 0 RG\n";

        $curY = $lineY - 14;
        if (!empty($extraTitle)) {
            $buf .= $this->pdfCenteredText('F2', 11.5, $cx, $curY, $extraTitle);
            $curY -= 14;
        }
        if (!empty($extraSub)) {
            $buf .= "0.35 0.40 0.48 rg\n";
            $buf .= $this->pdfCenteredText('F3', 8.5, $cx, $curY, $extraSub);
            $buf .= "0 0 0 rg\n";
            $curY -= 10;
        }

        return $curY;
    }

    /**
     * Assemble valid PDF 1.4 with Type1 Times fonts and embedded RDTL/MI logo Image XObjects.
     */
    private function assembleA4Pdf(array $pageStreams, bool $landscape, array $extraImages = []): string
    {
        $w = $landscape ? self::A4_H : self::A4_W;
        $h = $landscape ? self::A4_W : self::A4_H;

        $rdtlImg = $this->imageToPdfImageObject(public_path('images/logo_rdtl.png'));
        $miImg   = $this->imageToPdfImageObject(public_path('images/logo_mi.png'));

        $objects = [];
        $objects[1] = "<< /Type /Catalog /Pages 2 0 R >>";

        // Reserve 2=Pages, 3..6=Fonts, 7=LogoRdtl, 8=LogoMi
        $objects[3] = "<< /Type /Font /Subtype /Type1 /BaseFont /Times-Roman /Encoding /WinAnsiEncoding >>";
        $objects[4] = "<< /Type /Font /Subtype /Type1 /BaseFont /Times-Bold /Encoding /WinAnsiEncoding >>";
        $objects[5] = "<< /Type /Font /Subtype /Type1 /BaseFont /Times-Italic /Encoding /WinAnsiEncoding >>";
        $objects[6] = "<< /Type /Font /Subtype /Type1 /BaseFont /Times-BoldItalic /Encoding /WinAnsiEncoding >>";

        $objects[7] = sprintf(
            "<< /Type /XObject /Subtype /Image /Width %d /Height %d /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /FlateDecode /Length %d >>\nstream\n%s\nendstream",
            $rdtlImg['w'], $rdtlImg['h'], strlen($rdtlImg['stream']), $rdtlImg['stream']
        );
        $objects[8] = sprintf(
            "<< /Type /XObject /Subtype /Image /Width %d /Height %d /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /FlateDecode /Length %d >>\nstream\n%s\nendstream",
            $miImg['w'], $miImg['h'], strlen($miImg['stream']), $miImg['stream']
        );

        $nextId = 9;
        $xObjRefs = ['/LogoRdtl 7 0 R', '/LogoMi 8 0 R'];
        foreach ($extraImages as $xName => $imgArr) {
            if (!empty($imgArr['stream'])) {
                $objId = $nextId++;
                $objects[$objId] = sprintf(
                    "<< /Type /XObject /Subtype /Image /Width %d /Height %d /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /FlateDecode /Length %d >>\nstream\n%s\nendstream",
                    $imgArr['w'], $imgArr['h'], strlen($imgArr['stream']), $imgArr['stream']
                );
                $xObjRefs[] = "/{$xName} {$objId} 0 R";
            }
        }
        $xObjDict = implode(' ', $xObjRefs);

        $total = count($pageStreams);
        $pageObjIds = [];

        foreach ($pageStreams as $idx => $stream) {
            $pageNum = $idx + 1;
            $footer = "0.45 0.48 0.54 rg\n"
                . $this->pdfText('F3', 7.8, $landscape ? 36 : self::MARGIN_L, 26, 'Ministério do Interior – Timor-Leste • Dokumentu Ofisiál Kontratu Funsionáriu')
                . $this->pdfText('F3', 7.8, $w - ($landscape ? 92 : 98), 26, "Pájina {$pageNum} / {$total}")
                . "0 0 0 rg\n";

            $fullStream = $stream . "\n" . $footer;
            $compressed = gzcompress($fullStream, 6);

            $contentId = $nextId++;
            $pageId = $nextId++;
            $pageObjIds[] = $pageId;

            $objects[$contentId] = sprintf("<< /Length %d /Filter /FlateDecode >>\nstream\n%s\nendstream", strlen($compressed), $compressed);
            $objects[$pageId] = sprintf(
                "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %.2F %.2F] /Resources << /Font << /F1 3 0 R /F2 4 0 R /F3 5 0 R /F4 6 0 R >> /XObject << %s >> >> /Contents %d 0 R >>",
                $w, $h, $xObjDict, $contentId
            );
        }

        $kidsStr = implode(' ', array_map(fn ($id) => $id . ' 0 R', $pageObjIds));
        $objects[2] = sprintf("<< /Type /Pages /Kids [%s] /Count %d >>", $kidsStr, count($pageObjIds));

        ksort($objects);

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $objId => $body) {
            $offsets[$objId] = strlen($pdf);
            $pdf .= $objId . " 0 obj\n" . $body . "\nendobj\n";
        }

        $xrefPos = strlen($pdf);
        $count = count($objects) + 1;
        $pdf .= "xref\n0 {$count}\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i < $count; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i] ?? 0);
        }
        $pdf .= "trailer\n<< /Size {$count} /Root 1 0 R >>\nstartxref\n{$xrefPos}\n%%EOF";

        return $pdf;
    }

    /**
     * Convert PNG/JPEG/WEBP logo onto white RGB buffer (preserving aspect ratio) and compress into PDF FlateDecode RGB bytes.
     */
    private function imageToPdfImageObject(string $path): array
    {
        $w = 140;
        $h = 140;
        $canvas = imagecreatetruecolor($w, $h);
        $white = imagecolorallocate($canvas, 255, 255, 255);
        imagefill($canvas, 0, 0, $white);

        if (file_exists($path)) {
            $info = @getimagesize($path);
            $src = match ($info['mime'] ?? '') {
                'image/png'  => @imagecreatefrompng($path),
                'image/jpeg' => @imagecreatefromjpeg($path),
                'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : null,
                default      => null,
            };
            if ($src) {
                $sw = imagesx($src);
                $sh = imagesy($src);
                $scale = min($w / $sw, $h / $sh);
                $dw = max(1, (int) round($sw * $scale));
                $dh = max(1, (int) round($sh * $scale));
                $dx = (int) floor(($w - $dw) / 2);
                $dy = (int) floor(($h - $dh) / 2);
                imagealphablending($canvas, true);
                imagecopyresampled($canvas, $src, $dx, $dy, 0, 0, $dw, $dh, $sw, $sh);
                imagedestroy($src);
            }
        }

        $raw = '';
        for ($y = 0; $y < $h; $y++) {
            for ($x = 0; $x < $w; $x++) {
                $rgb = imagecolorat($canvas, $x, $y);
                $raw .= chr(($rgb >> 16) & 0xFF) . chr(($rgb >> 8) & 0xFF) . chr($rgb & 0xFF);
            }
        }
        imagedestroy($canvas);

        return ['w' => $w, 'h' => $h, 'stream' => gzcompress($raw, 6)];
    }

    /**
     * Convert digital signature PNG/JPEG/WEBP onto pure white RGB canvas with near-white cleanup for crisp PDF blending.
     */
    private function signatureToPdfImageObject(string $path): array
    {
        $w = 240;
        $h = 70;
        $canvas = imagecreatetruecolor($w, $h);
        $white = imagecolorallocate($canvas, 255, 255, 255);
        imagefill($canvas, 0, 0, $white);

        if (file_exists($path)) {
            $info = @getimagesize($path);
            $src = match ($info['mime'] ?? '') {
                'image/png'  => @imagecreatefrompng($path),
                'image/jpeg' => @imagecreatefromjpeg($path),
                'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : null,
                default      => null,
            };
            if ($src) {
                $sw = imagesx($src);
                $sh = imagesy($src);
                $tmp = imagecreatetruecolor($sw, $sh);
                $tw = imagecolorallocate($tmp, 255, 255, 255);
                imagefill($tmp, 0, 0, $tw);

                for ($y = 0; $y < $sh; $y++) {
                    for ($x = 0; $x < $sw; $x++) {
                        $rgba = imagecolorat($src, $x, $y);
                        $a = ($rgba >> 24) & 0x7F;
                        $r = ($rgba >> 16) & 0xFF;
                        $g = ($rgba >> 8) & 0xFF;
                        $b = $rgba & 0xFF;
                        if ($a >= 120 || ($r > 225 && $g > 225 && $b > 225)) {
                            continue;
                        }
                        $col = imagecolorallocatealpha($tmp, $r, $g, $b, $a);
                        imagesetpixel($tmp, $x, $y, $col);
                    }
                }
                imagedestroy($src);

                $scale = min($w / $sw, $h / $sh);
                $dw = max(1, (int) round($sw * $scale));
                $dh = max(1, (int) round($sh * $scale));
                $dx = (int) floor(($w - $dw) / 2);
                $dy = (int) floor(($h - $dh) / 2);
                imagealphablending($canvas, true);
                imagecopyresampled($canvas, $tmp, $dx, $dy, 0, 0, $dw, $dh, $sw, $sh);
                imagedestroy($tmp);
            }
        }

        $raw = '';
        for ($y = 0; $y < $h; $y++) {
            for ($x = 0; $x < $w; $x++) {
                $rgb = imagecolorat($canvas, $x, $y);
                $raw .= chr(($rgb >> 16) & 0xFF) . chr(($rgb >> 8) & 0xFF) . chr($rgb & 0xFF);
            }
        }
        imagedestroy($canvas);

        return ['w' => $w, 'h' => $h, 'stream' => gzcompress($raw, 6)];
    }

    private function pdfText(string $font, float $size, float $x, float $y, string $text): string
    {
        return sprintf("BT /%s %.2F Tf 1 0 0 1 %.2F %.2F Tm (%s) Tj ET\n", $font, $size, $x, $y, $this->escapePdfText($text));
    }

    private function pdfCenteredText(string $font, float $size, float $cx, float $y, string $text): string
    {
        $tw = $this->approxWidth($text, $font, $size);
        return $this->pdfText($font, $size, $cx - ($tw / 2), $y, $text);
    }

    private function escapePdfText(string $utf8): string
    {
        $win = @iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $utf8);
        if ($win === false) {
            $win = $utf8;
        }
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $win);
    }

    private function approxWidth(string $text, string $font, float $size): float
    {
        $len = mb_strlen($text, 'UTF-8');
        $factor = ($font === 'F2' || $font === 'F4') ? 0.50 : 0.46;
        return $len * $size * $factor;
    }

    private function wrapText(string $text, string $font, float $size, float $maxW): array
    {
        $words = preg_split('/\s+/u', trim($text)) ?: [];
        $lines = [];
        $line = '';
        foreach ($words as $word) {
            $cand = $line === '' ? $word : ($line . ' ' . $word);
            if ($this->approxWidth($cand, $font, $size) <= $maxW) {
                $line = $cand;
            } else {
                if ($line !== '') {
                    $lines[] = $line;
                }
                $line = $word;
            }
        }
        if ($line !== '') {
            $lines[] = $line;
        }
        return $lines ?: [''];
    }

    private function truncateToWidth(string $text, string $font, float $size, float $maxW): string
    {
        if ($this->approxWidth($text, $font, $size) <= $maxW) {
            return $text;
        }
        $cur = $text;
        while (mb_strlen($cur, 'UTF-8') > 3 && $this->approxWidth($cur . '...', $font, $size) > $maxW) {
            $cur = mb_substr($cur, 0, -1, 'UTF-8');
        }
        return rtrim($cur) . '...';
    }
}
