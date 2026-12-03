<?php

namespace App\Http\Controllers;

use App\Models\Funcionario;
use App\Models\FuncionarioIdCard;
use App\Models\SystemAuditLog;
use Illuminate\Http\Request;

class IdCardController extends Controller
{
    public const CARD_WIDTH_MM = 54.0;
    public const CARD_HEIGHT_MM = 85.6;
    public const EXPORT_DPI = 300;
    public const EXPORT_WIDTH_PX = 638;   // 54mm / 25.4 * 300 = 638px (Portrait W)
    public const EXPORT_HEIGHT_PX = 1011; // 85.6mm / 25.4 * 300 = 1011px (Portrait H)

    /**
     * Resolve requested orientation ('portrait' default, or 'landscape').
     */
    private function resolveOrientation(?string $raw): string
    {
        return strtolower(trim((string) $raw)) === 'landscape' ? 'landscape' : 'portrait';
    }

    /**
     * Resolve Data Valido display text from funcionario (synced with funcionario_id_cards).
     */
    private function resolveDataValidoText(Funcionario $f): ?string
    {
        $dt = $f->data_valido;
        if (!$dt) {
            $latest = FuncionarioIdCard::where('funcionario_id', $f->numero_id)
                ->whereNotNull('data_valido')
                ->orderByDesc('data_emmisaun')
                ->orderByDesc('id')
                ->first();
            $dt = $latest?->data_valido;
        }
        if (!$dt) {
            return null;
        }
        try {
            return 'Data Valido: ' . \Carbon\Carbon::parse($dt)->format('d/m/Y');
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Resolve Diretor Recursos Humanos (Name + Digital Signature PNG) from DB:
     * kargo_actual matches "Diretor Nacional (a)" AND diresaun_nacional matches "Direção/Diretor Nacional de Recursos Humanos".
     */
    private function resolveDiretorRecursosHumanos(): ?array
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
            ->get(['id', 'numero_id', 'naran_kompletu', 'kargo_actual', 'diresaun_nacional', 'status_servisu', 'asinatura']);

        $best = null;
        $bestScore = -1;

        foreach ($candidates as $emp) {
            $kargo = $normalize($emp->kargo_actual);
            $dn    = $normalize($emp->diresaun_nacional);

            $isDirNac = str_contains($kargo, 'diretor') && str_contains($kargo, 'nacional');
            $isRhDept = str_contains($dn, 'recursos humanos') || str_contains($dn, 'recusos humanos');

            if (!$isDirNac || !$isRhDept) {
                continue;
            }

            $score = 1;
            if (str_contains($kargo, 'diretor nacional (a)') || str_contains($kargo, 'diretor (a) nacional')) {
                $score += 2;
            }
            if (!empty($emp->asinatura) && file_exists(public_path($emp->asinatura))) {
                $score += 2;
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
            'funcionario'    => $best,
        ];
    }

    /**
     * Interactive Portrait/Landscape ID Card Preview, Multi-Select & Export Studio.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $orientation = $this->resolveOrientation($request->input('orientation'));
        $query = Funcionario::visibleToUser($user);

        if ($request->filled('buka')) {
            $search = trim((string) $request->input('buka'));
            $query->where(function ($q) use ($search) {
                $q->where('naran_kompletu', 'like', "%{$search}%")
                  ->orWhere('numero_id', 'like', "%{$search}%")
                  ->orWhere('kargo_actual', 'like', "%{$search}%")
                  ->orWhere('cargo', 'like', "%{$search}%")
                  ->orWhere('klasifikasaun_servisu', 'like', "%{$search}%");
            });
        }

        $funcionarios = $query->orderBy('naran_kompletu')->get();

        $selected = null;
        if ($request->filled('funcionario_id')) {
            $candidate = Funcionario::find((int) $request->input('funcionario_id'));
            if ($candidate) {
                if (!$user->canAccessFuncionario($candidate)) {
                    abort(403, 'Aksesu la autorizadu ba ID Card funsionáriu seluk.');
                }
                $selected = $candidate;
            }
        }

        if (!$selected) {
            $selected = $funcionarios->first();
        }

        if ($selected) {
            $selected->load('idCards');
        }

        $diretorRh = $this->resolveDiretorRecursosHumanos();

        return view('id_card.index', [
            'funcionarios' => $funcionarios,
            'selected'     => $selected,
            'search'       => $request->input('buka', ''),
            'orientation'  => $orientation,
            'diretorRh'    => $diretorRh,
        ]);
    }

    /**
     * Store a new ID Card tracking record (sub-form) and sync dates onto funcionarios.
     */
    public function storeSubform(Request $request, $id)
    {
        $funcionario = Funcionario::with('idCards')->findOrFail($id);
        $user = auth()->user();
        if (!$user || !$user->isAdmin() || !$user->canAccessFuncionario($funcionario)) {
            abort(403, 'Aksesu la autorizadu.');
        }

        $validated = $request->validate([
            'data_mai_trata' => 'nullable|date',
            'foti_ona'       => 'required|in:Sim,Lae',
            'data_simu'      => 'nullable|date',
            'razao_trata_id' => 'required|in:Foun,Renova,Lakon',
            'data_emmisaun'  => 'nullable|date',
            'data_valido'    => 'nullable|date',
        ]);

        $validated['funcionario_id'] = $funcionario->numero_id;
        $validated['operador_mudanca'] = $user->name ?? 'admin';

        $created = FuncionarioIdCard::create($validated);
        FuncionarioIdCard::syncDatesToFuncionario($funcionario);

        SystemAuditLog::record('Rejistu Subform ID Card', 'id_card', null, [
            'funcionario_id' => $funcionario->id,
            'numero_id'      => $funcionario->numero_id,
            'record_id'      => $created->id,
        ]);

        return redirect()->route('id_card.index', array_filter([
            'funcionario_id' => $funcionario->id,
            'orientation'    => $this->resolveOrientation($request->input('orientation')),
            'buka'           => $request->input('buka'),
        ]))->with('success', 'Rejistu ID Card foun grava ona no sinkroniza ho dadus funsionáriu!');
    }

    /**
     * Update an existing ID Card tracking record (sub-form) and sync dates onto funcionarios.
     */
    public function updateSubform(Request $request, $id, $recordId)
    {
        $funcionario = Funcionario::with('idCards')->findOrFail($id);
        $user = auth()->user();
        if (!$user || !$user->isAdmin() || !$user->canAccessFuncionario($funcionario)) {
            abort(403, 'Aksesu la autorizadu.');
        }

        $record = FuncionarioIdCard::where('id', $recordId)
            ->where('funcionario_id', $funcionario->numero_id)
            ->firstOrFail();

        $validated = $request->validate([
            'data_mai_trata' => 'nullable|date',
            'foti_ona'       => 'required|in:Sim,Lae',
            'data_simu'      => 'nullable|date',
            'razao_trata_id' => 'required|in:Foun,Renova,Lakon',
            'data_emmisaun'  => 'nullable|date',
            'data_valido'    => 'nullable|date',
        ]);

        $validated['operador_mudanca'] = $user->name ?? 'admin';
        $record->update($validated);
        FuncionarioIdCard::syncDatesToFuncionario($funcionario);

        SystemAuditLog::record('Atualiza Subform ID Card', 'id_card', null, [
            'funcionario_id' => $funcionario->id,
            'numero_id'      => $funcionario->numero_id,
            'record_id'      => $record->id,
        ]);

        return redirect()->route('id_card.index', array_filter([
            'funcionario_id' => $funcionario->id,
            'orientation'    => $this->resolveOrientation($request->input('orientation')),
            'buka'           => $request->input('buka'),
        ]))->with('success', 'Rejistu ID Card atualizadu ona no sinkroniza ho dadus funsionáriu!');
    }

    /**
     * Delete an ID Card tracking record (sub-form) and re-sync dates onto funcionarios.
     */
    public function destroySubform(Request $request, $id, $recordId)
    {
        $user = auth()->user();
        if (!$user || !$user->isSuperAdmin()) {
            abort(403, 'Super Admin de\'it mak bele hamoos rejistu ID Card.');
        }

        $funcionario = Funcionario::with('idCards')->findOrFail($id);
        $record = FuncionarioIdCard::where('id', $recordId)
            ->where('funcionario_id', $funcionario->numero_id)
            ->firstOrFail();

        $record->delete();
        FuncionarioIdCard::syncDatesToFuncionario($funcionario);

        SystemAuditLog::record('Hamos Subform ID Card', 'id_card', [
            'funcionario_id' => $funcionario->id,
            'record_id'      => $recordId,
        ], null);

        return redirect()->route('id_card.index', array_filter([
            'funcionario_id' => $funcionario->id,
            'orientation'    => $this->resolveOrientation($request->input('orientation')),
            'buka'           => $request->input('buka'),
        ]))->with('success', 'Rejistu ID Card hamoos ona no sinkroniza ho dadus funsionáriu!');
    }

    /**
     * Print preview for a single employee (front, back, or both sides).
     */
    public function printCard(Request $request, $id)
    {
        $funcionario = Funcionario::with('idCards')->findOrFail($id);
        $user = auth()->user();
        if (!$user || !$user->canAccessFuncionario($funcionario)) {
            abort(403, 'Aksesu la autorizadu ba ID Card funsionáriu ne\'e.');
        }

        $mode = in_array($request->query('mode'), ['front', 'back', 'both'], true)
            ? $request->query('mode')
            : 'both';
        $orientation = $this->resolveOrientation($request->query('orientation'));

        SystemAuditLog::record('Imprime ID Card (' . ucfirst($orientation) . ')', 'id_card', null, [
            'funcionario_id' => $funcionario->id,
            'numero_id'      => $funcionario->numero_id,
            'mode'           => $mode,
            'orientation'    => $orientation,
        ]);

        return view('id_card.print', [
            'cards'       => collect([$funcionario]),
            'mode'        => $mode,
            'orientation' => $orientation,
            'diretorRh'   => $this->resolveDiretorRecursosHumanos(),
            'autoPrint'   => $request->boolean('autoprint', true),
        ]);
    }

    /**
     * Print multiple ID cards (batch CR80).
     */
    public function printMultiple(Request $request)
    {
        $rawIds = $request->input('ids', []);
        if (is_string($rawIds)) {
            $rawIds = array_filter(explode(',', $rawIds));
        }
        $ids = array_values(array_unique(array_map('intval', (array) $rawIds)));

        if (empty($ids)) {
            return redirect()->route('id_card.index')
                ->with('error', 'Favor hili pelomenus funsionáriu ida atu imprime ID Card.');
        }

        $user = auth()->user();
        $cards = Funcionario::visibleToUser($user)
            ->with('idCards')
            ->whereIn('id', $ids)
            ->orderBy('naran_kompletu')
            ->get();

        if ($cards->isEmpty()) {
            abort(403, 'Laiha funsionáriu autorizadu iha lista ne\'ebé hili.');
        }

        $mode = in_array($request->input('mode'), ['front', 'back', 'both'], true)
            ? $request->input('mode')
            : 'both';
        $orientation = $this->resolveOrientation($request->input('orientation'));

        SystemAuditLog::record('Imprime ID Card Múltiplu (' . ucfirst($orientation) . ')', 'id_card', null, [
            'count'       => $cards->count(),
            'ids'         => $cards->pluck('id')->all(),
            'mode'        => $mode,
            'orientation' => $orientation,
        ]);

        return view('id_card.print', [
            'cards'       => $cards,
            'mode'        => $mode,
            'orientation' => $orientation,
            'diretorRh'   => $this->resolveDiretorRecursosHumanos(),
            'autoPrint'   => $request->boolean('autoprint', true),
        ]);
    }

    /**
     * Export crisp 300 DPI PNG (638x1011 Portrait or 1011x638 Landscape).
     */
    public function exportPng(Request $request, $id)
    {
        $funcionario = Funcionario::with('idCards')->findOrFail($id);
        $user = auth()->user();
        if (!$user || !$user->canAccessFuncionario($funcionario)) {
            abort(403, 'Aksesu la autorizadu atu esporta ID Card funsionáriu ne\'e.');
        }

        $side = in_array($request->query('side'), ['front', 'back', 'both'], true)
            ? $request->query('side')
            : 'front';
        $orientation = $this->resolveOrientation($request->query('orientation'));
        $diretorRh = $this->resolveDiretorRecursosHumanos();

        $cardW = $orientation === 'landscape' ? self::EXPORT_HEIGHT_PX : self::EXPORT_WIDTH_PX;
        $cardH = $orientation === 'landscape' ? self::EXPORT_WIDTH_PX : self::EXPORT_HEIGHT_PX;

        if ($side === 'front') {
            $gdImg = $orientation === 'landscape'
                ? $this->renderFrontGdImageLandscape($funcionario, $diretorRh)
                : $this->renderFrontGdImagePortrait($funcionario, $diretorRh);
        } elseif ($side === 'back') {
            $gdImg = $orientation === 'landscape'
                ? $this->renderBackGdImageLandscape()
                : $this->renderBackGdImagePortrait();
        } else {
            $front = $orientation === 'landscape'
                ? $this->renderFrontGdImageLandscape($funcionario, $diretorRh)
                : $this->renderFrontGdImagePortrait($funcionario, $diretorRh);
            $back = $orientation === 'landscape'
                ? $this->renderBackGdImageLandscape()
                : $this->renderBackGdImagePortrait();
            $gap   = 40;
            $w     = ($cardW * 2) + $gap;
            $h     = $cardH;
            $gdImg = imagecreatetruecolor($w, $h);
            $white = imagecolorallocate($gdImg, 255, 255, 255);
            imagefill($gdImg, 0, 0, $white);
            imagecopy($gdImg, $front, 0, 0, 0, 0, $cardW, $h);
            imagecopy($gdImg, $back, $cardW + $gap, 0, 0, 0, $cardW, $h);
            imagedestroy($front);
            imagedestroy($back);
            if (function_exists('imageresolution')) {
                imageresolution($gdImg, self::EXPORT_DPI, self::EXPORT_DPI);
            }
        }

        ob_start();
        imagepng($gdImg, null, 6);
        $pngBinary = ob_get_clean();
        imagedestroy($gdImg);

        $safeId = preg_replace('/[^A-Za-z0-9_-]/', '_', (string) $funcionario->numero_id);
        $filename = "ID_Card_{$safeId}_{$orientation}_{$side}_300dpi.png";

        SystemAuditLog::record('Esporta ID Card PNG (300 DPI)', 'id_card', null, [
            'funcionario_id' => $funcionario->id,
            'numero_id'      => $funcionario->numero_id,
            'side'           => $side,
            'orientation'    => $orientation,
        ]);

        return response($pngBinary, 200, [
            'Content-Type'        => 'image/png',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control'       => 'no-store, no-cache, must-revalidate',
        ]);
    }

    /**
     * Download genuine CR80 PDF (exact 54x85.6mm Portrait or 85.6x54mm Landscape, 300 DPI embedded).
     */
    public function exportPdf(Request $request, $id)
    {
        $funcionario = Funcionario::with('idCards')->findOrFail($id);
        $user = auth()->user();
        if (!$user || !$user->canAccessFuncionario($funcionario)) {
            abort(403, 'Aksesu la autorizadu atu download PDF ID Card funsionáriu ne\'e.');
        }

        $mode = in_array($request->query('mode'), ['front', 'back', 'both'], true)
            ? $request->query('mode')
            : 'both';
        $orientation = $this->resolveOrientation($request->query('orientation'));
        $diretorRh = $this->resolveDiretorRecursosHumanos();

        $pages = [];
        if ($mode === 'front' || $mode === 'both') {
            $pages[] = $orientation === 'landscape'
                ? $this->renderFrontGdImageLandscape($funcionario, $diretorRh)
                : $this->renderFrontGdImagePortrait($funcionario, $diretorRh);
        }
        if ($mode === 'back' || $mode === 'both') {
            $pages[] = $orientation === 'landscape'
                ? $this->renderBackGdImageLandscape()
                : $this->renderBackGdImagePortrait();
        }

        $pdfBinary = $this->buildCr80Pdf($pages, $orientation);
        foreach ($pages as $img) {
            imagedestroy($img);
        }

        $safeId = preg_replace('/[^A-Za-z0-9_-]/', '_', (string) $funcionario->numero_id);
        $orientLabel = ucfirst($orientation);
        $filename = "ID_Card_{$safeId}_CR80_{$orientLabel}.pdf";

        SystemAuditLog::record("Download ID Card PDF (CR80 {$orientLabel})", 'id_card', null, [
            'funcionario_id' => $funcionario->id,
            'numero_id'      => $funcionario->numero_id,
            'mode'           => $mode,
            'orientation'    => $orientation,
        ]);

        return response($pdfBinary, 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control'       => 'no-store, no-cache, must-revalidate',
        ]);
    }

    /**
     * Render Portrait Front Side at 638 x 1011 px (300 DPI) using official MI_oin_2.png.
     */
    private function renderFrontGdImagePortrait(Funcionario $f, ?array $diretorRh)
    {
        $w = self::EXPORT_WIDTH_PX;
        $h = self::EXPORT_HEIGHT_PX;
        $canvas = $this->createContainedTemplateCanvas(public_path('images/id_card/MI_oin_2.png'), $w, $h);

        $navy      = imagecolorallocate($canvas, 11, 60, 104);
        $white     = imagecolorallocate($canvas, 255, 255, 255);
        $slate     = imagecolorallocate($canvas, 30, 41, 59);
        $bgFoto    = imagecolorallocate($canvas, 241, 245, 249);
        $darkFrame = imagecolorallocate($canvas, 15, 23, 42);

        [, $fontBold] = $this->resolveFontPaths();

        // 1. Númeru ID Funsionáriu (above photo box)
        $idText = 'ID: ' . trim((string) ($f->numero_id ?? '-'));
        $this->drawCenteredTtf($canvas, $fontBold, $idText, (int) ($w * 0.497), (int) ($h * 0.290), (int) ($w * 0.56), 21, 13, $navy);

        // 2. Fotografia Funsionáriu (portrait 3:4, object-fit: cover, crisp dark frame)
        $photoW = (int) round($w * 0.3115);
        $photoH = (int) round($h * 0.2620);
        $photoX = (int) round($w * 0.4969 - ($photoW / 2));
        $photoY = (int) round($h * 0.3420);

        $this->drawEmployeePortraitPhoto($canvas, $f, $photoX, $photoY, $photoW, $photoH, $bgFoto, $darkFrame, $navy, $fontBold, 2);

        // 3. Naran Kompletu (directly below photo box)
        $nameText = trim((string) ($f->naran_kompletu ?? '-'));
        $this->drawCenteredWrappedTtf($canvas, $fontBold, $nameText, (int) ($w * 0.50), (int) ($h * 0.649), (int) ($w * 0.88), 21, 13, 24, $navy, 2);

        // 4. Kargo Actual (white bold text inside orange bar y=68.64%..73.77%)
        $kargoText = trim((string) ($f->kargo_actual ?: ($f->cargo ?: '-')));
        $this->drawCenteredTtf($canvas, $fontBold, mb_strtoupper($kargoText, 'UTF-8'), (int) ($w * 0.514), (int) ($h * 0.712), (int) ($w * 0.86), 18, 10, $white);

        // 5. Klasifikasaun Servisu (below orange bar)
        $klasText = trim((string) ($f->klasifikasaun_servisu ?: '-'));
        $this->drawCenteredWrappedTtf($canvas, $fontBold, $klasText, (int) ($w * 0.50), (int) ($h * 0.766), (int) ($w * 0.78), 16, 10, 20, $slate, 2);

        // 5b. Data Valido (directly below Klasifikasaun Servisu)
        if ($validoText = $this->resolveDataValidoText($f)) {
            $this->drawCenteredTtf($canvas, $fontBold, $validoText, (int) ($w * 0.50), (int) ($h * 0.812), (int) ($w * 0.78), 14, 9, $navy);
        }

        // 6 & 7. Diretor Recursos Humanos Digital Signature (above "Diretor Recursos Humanos") + Name (below "Diretor Recursos Humanos")
        if ($diretorRh) {
            if (!empty($diretorRh['signature_path'])) {
                $sigW = (int) round($w * 0.44);
                $sigH = (int) round($h * 0.095);
                $sigX = (int) round(($w - $sigW) / 2);
                $sigY = (int) round($h * 0.838);
                $this->drawDigitalSignature($canvas, public_path($diretorRh['signature_path']), $sigX, $sigY, $sigW, $sigH);
            }

            if (!empty($diretorRh['name'])) {
                $this->drawCenteredTtf($canvas, $fontBold, $diretorRh['name'], (int) ($w * 0.50), (int) ($h * 0.983), (int) ($w * 0.84), 14, 9, $white);
            }
        }

        if (function_exists('imageresolution')) {
            imageresolution($canvas, self::EXPORT_DPI, self::EXPORT_DPI);
        }

        return $canvas;
    }

    /**
     * Render Portrait Back Side at 638 x 1011 px (300 DPI) using official MI_kotuk.png.
     */
    private function renderBackGdImagePortrait()
    {
        $canvas = $this->createContainedTemplateCanvas(
            public_path('images/id_card/MI_kotuk.png'),
            self::EXPORT_WIDTH_PX,
            self::EXPORT_HEIGHT_PX
        );

        if (function_exists('imageresolution')) {
            imageresolution($canvas, self::EXPORT_DPI, self::EXPORT_DPI);
        }

        return $canvas;
    }

    /**
     * Render Landscape Front Side at 1011 x 638 px (300 DPI) using official MI_oin_2 colors & emblems.
     */
    private function renderFrontGdImageLandscape(Funcionario $f, ?array $diretorRh)
    {
        $w = self::EXPORT_HEIGHT_PX; // 1011
        $h = self::EXPORT_WIDTH_PX;  // 638
        $canvas = imagecreatetruecolor($w, $h);
        $white     = imagecolorallocate($canvas, 255, 255, 255);
        $orange    = imagecolorallocate($canvas, 238, 132, 24);
        $navy      = imagecolorallocate($canvas, 11, 60, 104);
        $slate     = imagecolorallocate($canvas, 30, 41, 59);
        $bgFoto    = imagecolorallocate($canvas, 241, 245, 249);
        $darkFrame = imagecolorallocate($canvas, 15, 23, 42);
        $orangeLt  = imagecolorallocatealpha($canvas, 238, 132, 24, 90);
        imagefill($canvas, 0, 0, $white);

        [$fontRegular, $fontBold] = $this->resolveFontPaths();

        // Top Header Band
        $hdrH = 148;
        imagefilledrectangle($canvas, 0, 0, $w, $hdrH, $orange);
        imagefilledrectangle($canvas, 0, 68, $w, 71, $white);

        // RDTL Seal (left of header) & MI Crest (right body) cropped cleanly from MI_oin_2.png
        $oinPath = public_path('images/id_card/MI_oin_2.png');
        if (file_exists($oinPath) && ($oinSrc = @imagecreatefrompng($oinPath))) {
            imagecopyresampled($canvas, $oinSrc, 24, 14, 16, 12, 110, 110, 98, 98);
            imagecopyresampled($canvas, $oinSrc, $w - 150, 185, 462, 382, 122, 132, 166, 180);
            imagedestroy($oinSrc);
        }

        // Header titles
        $this->drawCenteredTtf($canvas, $fontBold, 'REPÚBLICA DEMOCRÁTICA DE TIMOR-LESTE', (int) ($w * 0.54), 26, (int) ($w * 0.76), 19, 12, $white);
        $this->drawCenteredTtf($canvas, $fontBold, 'IX GOVERNO CONSTITUSIONAL', (int) ($w * 0.54), 52, (int) ($w * 0.72), 16, 11, $white);
        $this->drawCenteredTtf($canvas, $fontBold, 'MINISTÉRIO DO INTERIOR', (int) ($w * 0.50), 96, (int) ($w * 0.88), 18, 12, $white);
        $this->drawCenteredTtf($canvas, $fontBold, 'DIREÇÃO GERAL DE ADMINISTRAÇÃO E FINANÇAS', (int) ($w * 0.50), 126, (int) ($w * 0.90), 17, 11, $white);

        // Subtle orange geometric corner accent
        imagealphablending($canvas, true);
        imagefilledpolygon($canvas, [$w - 120, $h - 54, $w, $h - 170, $w, $h - 54], $orangeLt);

        // Left Column: 1. Numero ID + 2. Portrait 3:4 Photo
        $photoW = 200;
        $photoH = 266; // exact 3:4
        $photoX = 54;
        $photoY = 206;
        $this->drawCenteredTtf($canvas, $fontBold, 'ID: ' . trim((string) ($f->numero_id ?? '-')), $photoX + (int) ($photoW / 2), 178, 220, 19, 12, $navy);
        $this->drawEmployeePortraitPhoto($canvas, $f, $photoX, $photoY, $photoW, $photoH, $bgFoto, $darkFrame, $navy, $fontBold, 2);

        // Right Column: 3. Naran Kompletu -> 4. Orange bar Kargo Actual -> 5. Klasifikasaun Servisu -> 5b. Data Valido -> 6. Signature
        $colCenterX = 560;
        $colMaxW    = 530;
        $this->drawCenteredWrappedTtf($canvas, $fontBold, trim((string) ($f->naran_kompletu ?? '-')), $colCenterX, 226, $colMaxW, 24, 15, 28, $navy, 2);

        imagefilledrectangle($canvas, 295, 278, 830, 326, $orange);
        $kargoText = trim((string) ($f->kargo_actual ?: ($f->cargo ?: '-')));
        $this->drawCenteredTtf($canvas, $fontBold, mb_strtoupper($kargoText, 'UTF-8'), $colCenterX, 302, 510, 18, 11, $white);

        $klasText = trim((string) ($f->klasifikasaun_servisu ?: '-'));
        $this->drawCenteredTtf($canvas, $fontBold, $klasText, $colCenterX, 356, $colMaxW, 18, 12, $slate);

        if ($validoText = $this->resolveDataValidoText($f)) {
            $this->drawCenteredTtf($canvas, $fontBold, $validoText, $colCenterX, 398, $colMaxW, 15, 10, $navy);
        }

        if ($diretorRh && !empty($diretorRh['signature_path'])) {
            $this->drawDigitalSignature($canvas, public_path($diretorRh['signature_path']), 410, 442, 300, 108);
        }

        // Bottom orange footer strip with Diretor Recursos Humanos + Name
        imagefilledrectangle($canvas, 0, $h - 68, $w, $h, $orange);
        $this->drawCenteredTtf($canvas, $fontBold, 'Diretor Recursos Humanos', (int) ($w * 0.50), $h - 46, (int) ($w * 0.85), 16, 11, $white);
        if ($diretorRh && !empty($diretorRh['name'])) {
            $this->drawCenteredTtf($canvas, $fontBold, $diretorRh['name'], (int) ($w * 0.50), $h - 20, (int) ($w * 0.85), 15, 10, $white);
        }

        if (function_exists('imageresolution')) {
            imageresolution($canvas, self::EXPORT_DPI, self::EXPORT_DPI);
        }

        return $canvas;
    }

    /**
     * Render Landscape Back Side at 1011 x 638 px (300 DPI) preserving all MI_kotuk content & colors.
     */
    private function renderBackGdImageLandscape()
    {
        $w = self::EXPORT_HEIGHT_PX; // 1011
        $h = self::EXPORT_WIDTH_PX;  // 638
        $canvas = imagecreatetruecolor($w, $h);
        $white  = imagecolorallocate($canvas, 255, 255, 255);
        $orange = imagecolorallocate($canvas, 238, 132, 24);
        $dark   = imagecolorallocate($canvas, 47, 41, 40);
        $navy   = imagecolorallocate($canvas, 28, 43, 120);
        imagefill($canvas, 0, 0, $white);

        [$fontRegular, $fontBold] = $this->resolveFontPaths();

        // Top Title + Black bar
        $this->drawCenteredTtf($canvas, $fontRegular, 'TERMOS UZA CARTÃO', (int) ($w * 0.50), 42, 860, 28, 18, $orange);
        imagefilledrectangle($canvas, 0, 82, $w, 132, $dark);

        // Subtle watermark of RDTL emblem in center
        $rdtlPath = public_path('images/logo_rdtl.png');
        if (file_exists($rdtlPath) && ($rdtl = @imagecreatefrompng($rdtlPath))) {
            $rw = imagesx($rdtl); $rh = imagesy($rdtl);
            $wm = imagecreatetruecolor(280, 280);
            imagefill($wm, 0, 0, $white);
            imagecopyresampled($wm, $rdtl, 0, 0, 0, 0, 280, 280, $rw, $rh);
            imagecopymerge($canvas, $wm, (int) (($w - 280) / 2), 170, 0, 0, 280, 280, 12);
            imagedestroy($wm);
            imagedestroy($rdtl);
        }

        // Bottom orange footer + curve accent
        imagefilledellipse($canvas, (int) ($w * 0.85), $h + 60, 920, 480, $orange);
        imagefilledrectangle($canvas, 0, $h - 110, $w, $h, $orange);
        imagefilledrectangle($canvas, 0, $h - 94, (int) ($w * 0.36), $h - 80, $white);
        imagefilledrectangle($canvas, (int) ($w * 0.64), $h - 94, $w, $h - 80, $white);

        $this->drawCenteredTtf($canvas, $fontBold, 'https://mi.gov.tl', (int) ($w * 0.50), $h - 87, 300, 16, 12, $white);
        $this->drawCenteredTtf($canvas, $fontBold, 'Avenida dos Mártires da Pátria', (int) ($w * 0.50), $h - 50, 800, 15, 11, $white);
        $this->drawCenteredTtf($canvas, $fontBold, 'Vila Verde, Dili, Timor-Leste', (int) ($w * 0.50), $h - 24, 800, 15, 11, $white);

        // 3 Official Terms points
        $terms = [
            "1. Cartão ne'e propreidade MI nian no kondisoens bá utilizasaun sei regula tuir MI nia prosedimentu.",
            "2. Cartão ne'e utiliza deit bá kualker atividade iha edifisio MI nian;",
            "3. Favor relata bá Rekursu Humanos-MI karik cartão ne'e lakon.",
        ];
        $y = 175;
        foreach ($terms as $t) {
            if ($fontRegular !== '' && function_exists('imagettftext')) {
                $words = preg_split('/\s+/', $t);
                $line = '';
                foreach ($words as $word) {
                    $cand = $line === '' ? $word : ($line . ' ' . $word);
                    $box = imagettfbbox(18, 0, $fontRegular, $cand);
                    if (abs($box[2] - $box[0]) <= 880) {
                        $line = $cand;
                    } else {
                        imagettftext($canvas, 18, 0, 56, $y, $navy, $fontRegular, $line);
                        $y += 30;
                        $line = $word;
                    }
                }
                if ($line !== '') {
                    imagettftext($canvas, 18, 0, 56, $y, $navy, $fontRegular, $line);
                    $y += 40;
                }
            } else {
                imagestring($canvas, 5, 56, $y, $t, $navy);
                $y += 32;
            }
        }

        imagerectangle($canvas, 0, 0, $w - 1, $h - 1, $dark);

        if (function_exists('imageresolution')) {
            imageresolution($canvas, self::EXPORT_DPI, self::EXPORT_DPI);
        }

        return $canvas;
    }

    /**
     * Load a portrait PNG template and fit it onto a target canvas preserving exact aspect ratio.
     */
    private function createContainedTemplateCanvas(string $templatePath, int $targetW, int $targetH)
    {
        $canvas = imagecreatetruecolor($targetW, $targetH);
        $white = imagecolorallocate($canvas, 255, 255, 255);
        imagefill($canvas, 0, 0, $white);

        if (file_exists($templatePath)) {
            $src = imagecreatefrompng($templatePath);
            if ($src) {
                $srcW = imagesx($src);
                $srcH = imagesy($src);
                $scale = min($targetW / $srcW, $targetH / $srcH);
                $dstW = (int) round($srcW * $scale);
                $dstH = (int) round($srcH * $scale);
                $dstX = (int) floor(($targetW - $dstW) / 2);
                $dstY = (int) floor(($targetH - $dstH) / 2);

                imagealphablending($canvas, true);
                imagecopyresampled($canvas, $src, $dstX, $dstY, 0, 0, $dstW, $dstH, $srcW, $srcH);
                imagedestroy($src);
            }
        }

        return $canvas;
    }

    /**
     * Draw digital signature image centered inside target box, preserving PNG transparency and keying near-white backgrounds.
     */
    private function drawDigitalSignature($canvas, string $absPath, int $boxX, int $boxY, int $boxW, int $boxH): void
    {
        if (!file_exists($absPath)) {
            return;
        }
        $info = @getimagesize($absPath);
        if (!$info || !isset($info['mime'])) {
            return;
        }
        $src = match ($info['mime']) {
            'image/png'  => @imagecreatefrompng($absPath),
            'image/jpeg' => @imagecreatefromjpeg($absPath),
            'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($absPath) : null,
            default      => null,
        };
        if (!$src) {
            return;
        }

        $srcW = imagesx($src);
        $srcH = imagesy($src);

        // Convert to RGBA and make near-white pixels transparent so scanned/white-bg signatures blend cleanly
        $clean = imagecreatetruecolor($srcW, $srcH);
        imagealphablending($clean, false);
        imagesavealpha($clean, true);
        $transparent = imagecolorallocatealpha($clean, 255, 255, 255, 127);
        imagefill($clean, 0, 0, $transparent);

        for ($y = 0; $y < $srcH; $y++) {
            for ($x = 0; $x < $srcW; $x++) {
                $rgba = imagecolorat($src, $x, $y);
                $a = ($rgba >> 24) & 0x7F;
                $r = ($rgba >> 16) & 0xFF;
                $g = ($rgba >> 8) & 0xFF;
                $b = $rgba & 0xFF;
                if ($a >= 120 || ($r > 235 && $g > 235 && $b > 235)) {
                    continue;
                }
                $col = imagecolorallocatealpha($clean, $r, $g, $b, $a);
                imagesetpixel($clean, $x, $y, $col);
            }
        }
        imagedestroy($src);

        $scale = min($boxW / $srcW, $boxH / $srcH);
        $dstW = max(1, (int) round($srcW * $scale));
        $dstH = max(1, (int) round($srcH * $scale));
        $dstX = $boxX + (int) floor(($boxW - $dstW) / 2);
        $dstY = $boxY + (int) floor(($boxH - $dstH) / 2);

        imagealphablending($canvas, true);
        imagecopyresampled($canvas, $clean, $dstX, $dstY, 0, 0, $dstW, $dstH, $srcW, $srcH);
        imagedestroy($clean);
    }

    /**
     * Draw employee portrait photograph inside the given 3:4 rectangle using cover-crop (top-centered).
     */
    private function drawEmployeePortraitPhoto($canvas, Funcionario $f, int $dstX, int $dstY, int $dstW, int $dstH, $bgColor, $borderColor, $textColor, string $fontBold, int $borderThickness = 2): void
    {
        imagefilledrectangle($canvas, $dstX, $dstY, $dstX + $dstW, $dstY + $dstH, $bgColor);

        $photoSrc = null;
        if (!empty($f->fotografia)) {
            $abs = public_path($f->fotografia);
            if (file_exists($abs)) {
                $info = @getimagesize($abs);
                if ($info && isset($info['mime'])) {
                    $photoSrc = match ($info['mime']) {
                        'image/jpeg' => @imagecreatefromjpeg($abs),
                        'image/png'  => @imagecreatefrompng($abs),
                        'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($abs) : null,
                        default      => null,
                    };
                }
            }
        }

        if ($photoSrc) {
            $srcW = imagesx($photoSrc);
            $srcH = imagesy($photoSrc);
            $targetRatio = $dstW / $dstH;
            $srcRatio = $srcW / $srcH;

            if ($srcRatio > $targetRatio) {
                $cropH = $srcH;
                $cropW = (int) round($srcH * $targetRatio);
                $cropX = (int) floor(($srcW - $cropW) / 2);
                $cropY = 0;
            } else {
                $cropW = $srcW;
                $cropH = (int) round($srcW / $targetRatio);
                $cropX = 0;
                $cropY = (int) floor(($srcH - $cropH) * 0.15);
            }

            imagecopyresampled($canvas, $photoSrc, $dstX, $dstY, $cropX, $cropY, $dstW, $dstH, $cropW, $cropH);
            imagedestroy($photoSrc);
        } else {
            $parts = preg_split('/\s+/', trim((string) $f->naran_kompletu));
            $initials = '';
            foreach (array_slice($parts, 0, 2) as $p) {
                if ($p !== '') {
                    $initials .= mb_strtoupper(mb_substr($p, 0, 1, 'UTF-8'), 'UTF-8');
                }
            }
            $this->drawCenteredTtf($canvas, $fontBold, $initials ?: 'MI', (int) ($dstX + $dstW / 2), (int) ($dstY + $dstH / 2), $dstW - 16, 44, 24, $textColor);
        }

        for ($t = 0; $t < $borderThickness; $t++) {
            imagerectangle($canvas, $dstX + $t, $dstY + $t, $dstX + $dstW - $t, $dstY + $dstH - $t, $borderColor);
        }
    }

    private function resolveFontPaths(): array
    {
        $regularCandidates = [
            'C:/Windows/Fonts/arial.ttf',
            'C:/Windows/Fonts/segoeui.ttf',
            'C:/Windows/Fonts/calibri.ttf',
        ];
        $boldCandidates = [
            'C:/Windows/Fonts/arialbd.ttf',
            'C:/Windows/Fonts/segoeuib.ttf',
            'C:/Windows/Fonts/calibrib.ttf',
        ];

        $regular = collect($regularCandidates)->first(fn($p) => file_exists($p)) ?? '';
        $bold    = collect($boldCandidates)->first(fn($p) => file_exists($p)) ?? $regular;

        return [$regular, $bold];
    }

    private function drawCenteredTtf($canvas, string $font, string $text, int $centerX, int $centerY, int $maxWidth, int $maxSize, int $minSize, $color): void
    {
        if ($font === '' || !function_exists('imagettftext')) {
            imagestring($canvas, 5, max(0, $centerX - (int) (strlen($text) * 4.5)), $centerY - 8, $text, $color);
            return;
        }

        $size = $maxSize;
        while ($size > $minSize) {
            $box = imagettfbbox($size, 0, $font, $text);
            $textW = abs($box[2] - $box[0]);
            if ($textW <= $maxWidth) {
                break;
            }
            $size--;
        }

        $box = imagettfbbox($size, 0, $font, $text);
        $textW = abs($box[2] - $box[0]);
        $x = (int) round($centerX - ($textW / 2) - $box[0]);
        $y = (int) round($centerY - (($box[1] + $box[7]) / 2));

        imagettftext($canvas, $size, 0, $x, $y, $color, $font, $text);
    }

    private function drawCenteredWrappedTtf($canvas, string $font, string $text, int $centerX, int $centerY, int $maxWidth, int $maxSize, int $minSize, int $lineHeight, $color, int $maxLines = 2): void
    {
        if ($font === '' || !function_exists('imagettftext')) {
            $this->drawCenteredTtf($canvas, $font, $text, $centerX, $centerY, $maxWidth, $maxSize, $minSize, $color);
            return;
        }

        $size = $maxSize;
        $lines = [$text];

        while ($size >= $minSize) {
            $words = preg_split('/\s+/', trim($text));
            $lines = [];
            $current = '';
            foreach ($words as $word) {
                $candidate = $current === '' ? $word : ($current . ' ' . $word);
                $box = imagettfbbox($size, 0, $font, $candidate);
                if (abs($box[2] - $box[0]) <= $maxWidth) {
                    $current = $candidate;
                } else {
                    if ($current !== '') {
                        $lines[] = $current;
                    }
                    $current = $word;
                }
            }
            if ($current !== '') {
                $lines[] = $current;
            }
            if (count($lines) <= $maxLines) {
                $allFit = true;
                foreach ($lines as $ln) {
                    $b = imagettfbbox($size, 0, $font, $ln);
                    if (abs($b[2] - $b[0]) > $maxWidth) {
                        $allFit = false;
                        break;
                    }
                }
                if ($allFit) {
                    break;
                }
            }
            $size--;
        }

        $lines = array_slice($lines, 0, $maxLines);
        $lineCount = count($lines);
        $actualLineH = min($lineHeight, (int) round($size * 1.35));
        $blockStartCenterY = $centerY - (($lineCount - 1) * $actualLineH / 2);

        foreach ($lines as $idx => $line) {
            $box = imagettfbbox($size, 0, $font, $line);
            $textW = abs($box[2] - $box[0]);
            $x = (int) round($centerX - ($textW / 2) - $box[0]);
            $targetLineCenterY = $blockStartCenterY + ($idx * $actualLineH);
            $y = (int) round($targetLineCenterY - (($box[1] + $box[7]) / 2));
            imagettftext($canvas, $size, 0, $x, $y, $color, $font, $line);
        }
    }

    /**
     * Build a standards-compliant PDF 1.4 document with exact CR80 physical MediaBox (Portrait 54x85.6mm or Landscape 85.6x54mm).
     *
     * @param array<int, \GdImage|resource> $gdImages
     */
    private function buildCr80Pdf(array $gdImages, string $orientation = 'portrait'): string
    {
        $wMm = $orientation === 'landscape' ? self::CARD_HEIGHT_MM : self::CARD_WIDTH_MM;
        $hMm = $orientation === 'landscape' ? self::CARD_WIDTH_MM : self::CARD_HEIGHT_MM;

        $pageW = round($wMm * 72 / 25.4, 4);
        $pageH = round($hMm * 72 / 25.4, 4);

        $objects = [];
        $addObj = function (string $body) use (&$objects): int {
            $id = count($objects) + 1;
            $objects[$id] = $body;
            return $id;
        };

        $catalogId = $addObj('');
        $pagesId   = $addObj('');
        $pageIds   = [];

        foreach ($gdImages as $index => $img) {
            $w = imagesx($img);
            $h = imagesy($img);

            $rgb = '';
            for ($y = 0; $y < $h; $y++) {
                for ($x = 0; $x < $w; $x++) {
                    $c = imagecolorat($img, $x, $y);
                    $rgb .= chr(($c >> 16) & 0xFF) . chr(($c >> 8) & 0xFF) . chr($c & 0xFF);
                }
            }
            $compressed = gzcompress($rgb, 6);
            $imgName = 'Im' . ($index + 1);

            $imgObjId = $addObj(
                "<< /Type /XObject /Subtype /Image /Width {$w} /Height {$h} /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /FlateDecode /Length " . strlen($compressed) . " >>\n" .
                "stream\n" . $compressed . "\nendstream"
            );

            $contentStream = sprintf("q\n%.4F 0 0 %.4F 0 0 cm\n/%s Do\nQ\n", $pageW, $pageH, $imgName);
            $contentObjId = $addObj(
                "<< /Length " . strlen($contentStream) . " >>\nstream\n" . $contentStream . "endstream"
            );

            $pageObjId = $addObj(
                "<< /Type /Page /Parent {$pagesId} 0 R /MediaBox [0 0 {$pageW} {$pageH}] " .
                "/Resources << /ProcSet [/PDF /ImageC] /XObject << /{$imgName} {$imgObjId} 0 R >> >> " .
                "/Contents {$contentObjId} 0 R >>"
            );
            $pageIds[] = $pageObjId;
        }

        $kidsStr = implode(' ', array_map(fn($pid) => "{$pid} 0 R", $pageIds));
        $objects[$pagesId] = "<< /Type /Pages /Count " . count($pageIds) . " /Kids [ {$kidsStr} ] >>";
        $objects[$catalogId] = "<< /Type /Catalog /Pages {$pagesId} 0 R >>";

        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $offsets = [0];
        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$body}\nendobj\n";
        }

        $xrefPos = strlen($pdf);
        $totalObjs = count($objects) + 1;
        $pdf .= "xref\n0 {$totalObjs}\n0000000000 65535 f \n";
        for ($i = 1; $i < $totalObjs; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }

        $pdf .= "trailer\n<< /Size {$totalObjs} /Root {$catalogId} 0 R >>\nstartxref\n{$xrefPos}\n%%EOF";

        return $pdf;
    }
}
