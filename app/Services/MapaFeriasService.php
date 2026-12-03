<?php

namespace App\Services;

use App\Models\Funcionario;
use App\Models\MapaFerias;
use App\Models\PublicHoliday;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class MapaFeriasService
{
    public const A4_W = 595.28;
    public const A4_H = 841.89;
    public const MARGIN_L = 36.0;
    public const MARGIN_R = 36.0;

    /**
     * Calculate working days between Loron Hahu and Data Remata (inclusive),
     * excluding Saturday, Sunday, and holidays in ferias_feriados (never double-deducting weekend holidays).
     */
    public function calculateWorkingDays(string $loronHahu, string $dataRemata): array
    {
        $start = Carbon::parse($loronHahu, 'Asia/Dili')->startOfDay();
        $end   = Carbon::parse($dataRemata, 'Asia/Dili')->startOfDay();

        if ($start->gt($end)) {
            throw new \InvalidArgumentException('Data Remata labele sedu liu fali Loron Hahu.');
        }

        $holidays = PublicHoliday::where('is_active', true)
            ->whereBetween('holiday_date', [
                $start->format('Y-m-d'),
                $end->format('Y-m-d'),
            ])
            ->orderBy('holiday_date')
            ->get();

        $holidayMap = [];
        foreach ($holidays as $h) {
            if ($h->holiday_date) {
                $holidayMap[$h->holiday_date->format('Y-m-d')] = $h->holiday_name;
            }
        }

        $totalWorkingDays = 0;
        $calendarDays = 0;
        $weekendsExcluded = 0;
        $holidaysExcluded = 0;
        $matchedHolidays = [];

        $cursor = $start->copy();
        while ($cursor->lte($end)) {
            $calendarDays++;
            $dateStr = $cursor->format('Y-m-d');

            if ($cursor->isWeekend()) {
                $weekendsExcluded++;
            } elseif (isset($holidayMap[$dateStr])) {
                $holidaysExcluded++;
                $matchedHolidays[] = [
                    'date' => $cursor->format('d/m/Y'),
                    'name' => $holidayMap[$dateStr],
                ];
            } else {
                $totalWorkingDays++;
            }

            $cursor->addDay();
        }

        // Suggest next working day after Data Remata for Data Hahu Servico
        $nextDay = $end->copy()->addDay();
        $futureHolidays = PublicHoliday::where('is_active', true)
            ->whereBetween('holiday_date', [
                $nextDay->format('Y-m-d'),
                $nextDay->copy()->addDays(21)->format('Y-m-d'),
            ])
            ->pluck('holiday_date')
            ->map(fn ($d) => Carbon::parse($d)->format('Y-m-d'))
            ->all();

        $safety = 0;
        while (($nextDay->isWeekend() || in_array($nextDay->format('Y-m-d'), $futureHolidays, true)) && $safety < 21) {
            $nextDay->addDay();
            $safety++;
        }

        return [
            'total_loron'           => $totalWorkingDays,
            'calendar_days'         => $calendarDays,
            'weekends_excluded'     => $weekendsExcluded,
            'holidays_excluded'     => $holidaysExcluded,
            'matched_holidays'      => $matchedHolidays,
            'suggested_return_date' => $nextDay->format('Y-m-d'),
        ];
    }

    /**
     * Determine annual leave allowance (20 or 10) automatically from Funcionario Klasifikasaun Servisu.
     *
     * 20 days: Funsionáriu Públiku, Lateral Entry, Apontamento Polítiku / Apontamentu Politiku,
     *          Ajente Administrasaun Públika / Públiku / Agente Administrasaun Publiku.
     * 10 days: All other classifications.
     */
    public function getAnnualQuota(?string $klasifikasaunServisu): int
    {
        $norm = mb_strtolower(trim((string) $klasifikasaunServisu), 'UTF-8');
        if ($norm !== '' && function_exists('normalizer_normalize')) {
            $d = normalizer_normalize($norm, \Normalizer::FORM_D);
            if ($d !== false) {
                $norm = preg_replace('~[\p{Mn}]~u', '', $d);
            }
        }
        $norm = trim(preg_replace('/\s+/', ' ', $norm));

        if (
            str_contains($norm, 'funsionariu') && str_contains($norm, 'publik')
            || str_contains($norm, 'funsionarius') && str_contains($norm, 'publik')
            || str_contains($norm, 'lateral entry')
            || (str_contains($norm, 'apontament') && str_contains($norm, 'politik'))
            || ((str_contains($norm, 'ajente') || str_contains($norm, 'agente')) && str_contains($norm, 'administrasaun'))
        ) {
            return 20;
        }

        return 10;
    }

    /**
     * Resolve automatic Total Loron Licenca for an employee in a given year:
     * - First leave of the year -> annual quota (20 or 10 based on Klasifikasaun Servisu).
     * - Subsequent leaves in the same year -> remaining Restu Loron Licenca from previous leave(s) in that year (down to 0).
     */
    public function resolveAvailableLicenca(Funcionario $emp, int $year, ?int $excludeFeriasId = null, ?string $loronHahu = null): array
    {
        $annualQuota = $this->getAnnualQuota($emp->klasifikasaun_servisu);

        $rows = MapaFerias::where('funsionariu_id', $emp->id)
            ->whereYear('loron_hahu', $year)
            ->when($excludeFeriasId !== null, fn ($q) => $q->where('id', '!=', $excludeFeriasId))
            ->orderBy('loron_hahu')
            ->orderBy('id')
            ->get();

        // Filter to records chronologically before the target record when editing / specifying loron_hahu
        if ($excludeFeriasId !== null) {
            $targetDate = $loronHahu ? Carbon::parse($loronHahu)->format('Y-m-d') : null;
            if (!$targetDate) {
                $existing = MapaFerias::find($excludeFeriasId);
                $targetDate = $existing?->loron_hahu?->format('Y-m-d');
            }
            if ($targetDate) {
                $rows = $rows->filter(function ($r) use ($targetDate, $excludeFeriasId) {
                    $rDate = $r->loron_hahu?->format('Y-m-d') ?? '';
                    return $rDate < $targetDate || ($rDate === $targetDate && $r->id < $excludeFeriasId);
                })->values();
            }
        } elseif ($loronHahu) {
            $targetDate = Carbon::parse($loronHahu)->format('Y-m-d');
            $prior = $rows->filter(fn ($r) => ($r->loron_hahu?->format('Y-m-d') ?? '') <= $targetDate)->values();
            if ($prior->isNotEmpty()) {
                $rows = $prior;
            }
        }

        $isCarryOver = $rows->isNotEmpty();
        if ($isCarryOver) {
            $last = $rows->last();
            $available = max(0, (int) $last->restu_loron_licenca);
        } else {
            $available = $annualQuota;
        }

        return [
            'annual_quota'      => $annualQuota,
            'available_licenca' => $available,
            'is_carry_over'     => $isCarryOver,
            'can_take_leave'    => $available > 0,
            'year'              => $year,
        ];
    }

    /**
     * Chronologically recalculate an employee's leave chain within a single year
     * so every record's Total Loron, Total Loron Licenca, and Restu Loron Licenca stay synchronized.
     */
    public function recalculateEmployeeYear(int $funcionarioId, int $year): int
    {
        $emp = Funcionario::find($funcionarioId);
        if (!$emp) {
            return 0;
        }

        $runningLicenca = $this->getAnnualQuota($emp->klasifikasaun_servisu);
        $updated = 0;

        $rows = MapaFerias::where('funsionariu_id', $funcionarioId)
            ->whereYear('loron_hahu', $year)
            ->orderBy('loron_hahu')
            ->orderBy('id')
            ->get();

        foreach ($rows as $row) {
            if (!$row->loron_hahu || !$row->data_remata) {
                continue;
            }
            $calc = $this->calculateWorkingDays($row->loron_hahu->format('Y-m-d'), $row->data_remata->format('Y-m-d'));
            $newTotal = $calc['total_loron'];
            $newLicenca = max(0, $runningLicenca);
            $newRestu = $this->calculateRestu($newTotal, $newLicenca);

            if (
                (int) $row->total_loron !== $newTotal
                || (int) $row->total_loron_licenca !== $newLicenca
                || (int) $row->restu_loron_licenca !== $newRestu
            ) {
                $row->forceFill([
                    'total_loron'         => $newTotal,
                    'total_loron_licenca' => $newLicenca,
                    'restu_loron_licenca' => $newRestu,
                ])->saveQuietly();
                $updated++;
            }

            $runningLicenca = max(0, $newRestu);
        }

        return $updated;
    }

    /**
     * Sum working leave days already recorded for an employee in a given year.
     */
    public function getUsedWorkingDaysInYear(int $funcionarioId, int $year, ?int $excludeFeriasId = null): int
    {
        return (int) MapaFerias::where('funsionariu_id', $funcionarioId)
            ->whereYear('loron_hahu', $year)
            ->when($excludeFeriasId !== null, fn ($q) => $q->where('id', '!=', $excludeFeriasId))
            ->sum('total_loron');
    }

    /**
     * Calculate Restu Loron Licenca = Total Loron Licenca - Total Loron (whole integer days).
     */
    public function calculateRestu(int $totalLoron, int $totalLoronLicenca): int
    {
        return $totalLoronLicenca - $totalLoron;
    }

    /**
     * Recalculate all stored mapa_ferias records chronologically per employee/year.
     */
    public function recalculateAll(): int
    {
        $updated = 0;
        $pairs = MapaFerias::selectRaw('funsionariu_id, YEAR(loron_hahu) as yr')
            ->whereNotNull('loron_hahu')
            ->distinct()
            ->get();

        foreach ($pairs as $pair) {
            $updated += $this->recalculateEmployeeYear((int) $pair->funsionariu_id, (int) $pair->yr);
        }

        return $updated;
    }

    /**
     * Generate official A4 Portrait PDF for Mapa Férias (single employee or filtered report).
     */
    public function generatePortraitPdf(Collection $records, string $title = 'MAPA FÉRIAS', array $metaLines = [], ?Funcionario $singleEmployee = null): string
    {
        $w = self::A4_W;
        $h = self::A4_H;
        $mL = self::MARGIN_L;
        $mR = self::MARGIN_R;
        $usableW = $w - $mL - $mR; // 523.28

        $colWidths = [24, 122, 55, 55, 50, 58, 53, 53, 53.28]; // sum = 523.28
        $headers   = ['No.', 'Naran Kompletu', 'Loron Hahu', 'Data Remata', 'Total Loron', 'Hahu Servico', 'Total Licenca', 'Restu Licenca', 'Status'];

        $pages = [];
        $buf = '';
        $y = $this->appendKopHeader($buf, $w, $h, $mL, $mR, $title);

        if ($singleEmployee) {
            $buf .= $this->pdfText('F2', 9.2, $mL, $y, 'Naran Kompletu: ' . ($singleEmployee->naran_kompletu ?? '-'));
            $buf .= $this->pdfText('F1', 9.0, $mL + 290, $y, 'ID Funsionáriu: ' . ($singleEmployee->numero_id ?? '-'));
            $y -= 13;
            $buf .= $this->pdfText('F1', 8.8, $mL, $y, 'Diresaun Jerál: ' . $this->truncateToWidth((string) ($singleEmployee->diresaun_geral ?? '-'), 'F1', 8.8, 260));
            $buf .= $this->pdfText('F1', 8.8, $mL + 290, $y, 'Kargo Actual: ' . $this->truncateToWidth((string) ($singleEmployee->kargo_actual ?: ($singleEmployee->cargo ?: '-')), 'F1', 8.8, 170));
            $y -= 14;
        }

        foreach ($metaLines as $mLine) {
            $buf .= "0.30 0.35 0.42 rg\n";
            $buf .= $this->pdfText('F3', 8.3, $mL, $y, (string) $mLine);
            $buf .= "0 0 0 rg\n";
            $y -= 11;
        }
        $y -= 6;

        $drawTableHead = function () use (&$buf, &$y, $headers, $colWidths, $mL, $usableW) {
            $buf .= "0.043 0.235 0.408 rg\n";
            $buf .= sprintf("%.2F %.2F %.2F %.2F re f\n", $mL, $y - 18, $usableW, 18);
            $buf .= "1 1 1 rg\n";
            $cx = $mL;
            foreach ($headers as $i => $head) {
                $buf .= $this->pdfText('F2', 7.3, $cx + 2.5, $y - 12, $this->truncateToWidth($head, 'F2', 7.3, $colWidths[$i] - 4));
                $cx += $colWidths[$i];
            }
            $buf .= "0 0 0 rg\n";
            $y -= 19;
        };

        $drawTableHead();

        $sumLoron = 0;
        $sumLicenca = 0;
        $sumRestu = 0;

        if ($records->isEmpty()) {
            $buf .= $this->pdfText('F3', 9.0, $mL + 6, $y - 14, 'Seidauk iha dadus férias tuir filtru ne\'ebé hili.');
            $y -= 22;
        } else {
            foreach ($records as $idx => $rec) {
                if ($y < 95) {
                    $pages[] = $buf;
                    $buf = '';
                    $y = $this->appendKopHeader($buf, $w, $h, $mL, $mR, $title);
                    $y -= 8;
                    $drawTableHead();
                }

                if ($idx % 2 === 1) {
                    $buf .= "0.965 0.975 0.990 rg\n";
                    $buf .= sprintf("%.2F %.2F %.2F %.2F re f\n", $mL, $y - 15, $usableW, 15);
                }
                $buf .= "0.82 0.85 0.90 RG 0.4 w\n";
                $buf .= sprintf("%.2F %.2F m %.2F %.2F l S\n", $mL, $y - 15, $mL + $usableW, $y - 15);
                $buf .= "0.08 0.08 0.08 rg\n";

                $sumLoron += (int) $rec->total_loron;
                $sumLicenca += (int) $rec->total_loron_licenca;
                $sumRestu += (int) $rec->restu_loron_licenca;

                $statusText = match ($rec->balance_status) {
                    'negativu'   => 'Negativu',
                    'hotu'       => 'Hotu (0)',
                    'besik_hotu' => 'Besik Hotu',
                    default      => 'Disponível',
                };

                $rowVals = [
                    (string) ($idx + 1),
                    (string) ($rec->funcionario?->naran_kompletu ?? '-'),
                    $rec->loron_hahu ? $rec->loron_hahu->format('d/m/Y') : '-',
                    $rec->data_remata ? $rec->data_remata->format('d/m/Y') : '-',
                    (string) $rec->total_loron . ' d',
                    $rec->data_hahu_servico ? $rec->data_hahu_servico->format('d/m/Y') : '-',
                    (string) ((int) $rec->total_loron_licenca),
                    (string) ((int) $rec->restu_loron_licenca),
                    $statusText,
                ];

                $cx = $mL;
                foreach ($rowVals as $i => $val) {
                    $font = ($i === 1 || $i === 7) ? 'F2' : 'F1';
                    if ($i === 7 && (int) $rec->restu_loron_licenca < 0) {
                        $buf .= "0.80 0.10 0.10 rg\n";
                    } else {
                        $buf .= "0.08 0.08 0.08 rg\n";
                    }
                    $buf .= $this->pdfText($font, 7.5, $cx + 2.5, $y - 11, $this->truncateToWidth($val, $font, 7.5, $colWidths[$i] - 4));
                    $cx += $colWidths[$i];
                }
                $y -= 15;
            }

            // Summary Totals Bar
            if ($y < 95) {
                $pages[] = $buf;
                $buf = '';
                $y = $this->appendKopHeader($buf, $w, $h, $mL, $mR, $title);
                $y -= 8;
            }
            $buf .= "0.91 0.94 0.98 rg\n";
            $buf .= sprintf("%.2F %.2F %.2F %.2F re f\n", $mL, $y - 18, $usableW, 18);
            $buf .= "0.043 0.235 0.408 rg\n";
            $buf .= $this->pdfText('F2', 8.0, $mL + 6, $y - 12.5, 'TOTÁL GERAL:');
            $buf .= $this->pdfText('F2', 8.0, $mL + 264, $y - 12.5, $sumLoron . ' loron');
            $buf .= $this->pdfText('F2', 8.0, $mL + 366, $y - 12.5, (string) $sumLicenca);
            $buf .= $this->pdfText('F2', 8.0, $mL + 418, $y - 12.5, (string) $sumRestu);
            $buf .= "0 0 0 rg\n";
            $y -= 30;
        }

        // Signature Section
        if ($y < 105) {
            $pages[] = $buf;
            $buf = '';
            $y = $this->appendKopHeader($buf, $w, $h, $mL, $mR, $title);
            $y -= 20;
        }
        $y -= 16;
        $buf .= $this->pdfText('F1', 8.5, $mL + 10, $y, 'Preparadu husi (Administradór),');
        $buf .= $this->pdfText('F1', 8.5, $mL + 310, $y, 'Aprovadu husi (Diretór Recursos Humanos),');
        $y -= 42;
        $buf .= $this->pdfText('F1', 8.5, $mL + 10, $y, '_____________________________________');
        $buf .= $this->pdfText('F1', 8.5, $mL + 310, $y, '_____________________________________');
        $y -= 13;
        $buf .= $this->pdfText('F1', 8.3, $mL + 10, $y, 'Data : ' . now('Asia/Dili')->format('d/m/Y'));
        $buf .= $this->pdfText('F1', 8.3, $mL + 310, $y, 'Data : ' . now('Asia/Dili')->format('d/m/Y'));

        $pages[] = $buf;

        return $this->assembleA4PortraitPdf($pages);
    }

    private function appendKopHeader(string &$buf, float $w, float $h, float $mL, float $mR, string $title): float
    {
        $topY = $h - 32;
        $buf .= sprintf("q 44 0 0 44 %.2F %.2F cm /LogoRdtl Do Q\n", $mL, $topY - 40);
        $buf .= sprintf("q 44 0 0 44 %.2F %.2F cm /LogoMi Do Q\n", $w - $mR - 44, $topY - 40);

        $cx = $w / 2;
        $buf .= "0.043 0.235 0.408 rg\n";
        $buf .= $this->pdfCenteredText('F2', 11.0, $cx, $topY - 6, 'REPÚBLICA DEMOCRÁTICA DE TIMOR-LESTE');
        $buf .= $this->pdfCenteredText('F2', 9.3, $cx, $topY - 18, 'IX GOVERNO CONSTITUCIONAL');
        $buf .= "0.86 0.43 0.04 rg\n";
        $buf .= $this->pdfCenteredText('F2', 10.8, $cx, $topY - 31, 'MINISTÉRIO DO INTERIOR');
        $buf .= "0.20 0.24 0.30 rg\n";
        $buf .= $this->pdfCenteredText('F1', 8.3, $cx, $topY - 42, 'Direção-Geral de Administração e Finanças • Módulo Mapa Férias');
        $buf .= "0 0 0 rg\n";

        $lineY = $topY - 50;
        $buf .= sprintf("0.043 0.235 0.408 RG 1.4 w %.2F %.2F m %.2F %.2F l S\n", $mL, $lineY, $w - $mR, $lineY);
        $buf .= sprintf("0.93 0.52 0.09 RG 0.8 w %.2F %.2F m %.2F %.2F l S\n", $mL, $lineY - 2.5, $w - $mR, $lineY - 2.5);
        $buf .= "0 0 0 RG\n";

        $curY = $lineY - 16;
        $buf .= $this->pdfCenteredText('F2', 12.0, $cx, $curY, $title);
        $curY -= 12;
        $buf .= "0.35 0.40 0.48 rg\n";
        $buf .= $this->pdfCenteredText('F3', 8.2, $cx, $curY, 'Data Impresaun: ' . now('Asia/Dili')->format('d/m/Y H:i') . ' (Asia/Dili)');
        $buf .= "0 0 0 rg\n";

        return $curY - 14;
    }

    private function assembleA4PortraitPdf(array $pageStreams): string
    {
        $w = self::A4_W;
        $h = self::A4_H;

        $rdtlImg = $this->imageToPdfImageObject(public_path('images/logo_rdtl.png'));
        $miImg   = $this->imageToPdfImageObject(public_path('images/logo_mi.png'));

        $objects = [];
        $objects[1] = "<< /Type /Catalog /Pages 2 0 R >>";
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

        $total = count($pageStreams);
        $pageObjIds = [];
        $nextId = 9;

        foreach ($pageStreams as $idx => $stream) {
            $pageNum = $idx + 1;
            $footer = "0.45 0.48 0.54 rg\n"
                . $this->pdfText('F3', 7.8, self::MARGIN_L, 26, 'Ministério do Interior – Timor-Leste • Sistema Jestaun Mapa Férias')
                . $this->pdfText('F3', 7.8, $w - 92, 26, "Pájina {$pageNum} / {$total}")
                . "0 0 0 rg\n";

            $compressed = gzcompress($stream . "\n" . $footer, 6);
            $contentId = $nextId++;
            $pageId = $nextId++;
            $pageObjIds[] = $pageId;

            $objects[$contentId] = sprintf("<< /Length %d /Filter /FlateDecode >>\nstream\n%s\nendstream", strlen($compressed), $compressed);
            $objects[$pageId] = sprintf(
                "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %.2F %.2F] /Resources << /Font << /F1 3 0 R /F2 4 0 R /F3 5 0 R /F4 6 0 R >> /XObject << /LogoRdtl 7 0 R /LogoMi 8 0 R >> >> /Contents %d 0 R >>",
                $w, $h, $contentId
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
