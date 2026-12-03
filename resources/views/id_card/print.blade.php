@php
    $cardOrientation = ($orientation ?? 'portrait') === 'landscape' ? 'landscape' : 'portrait';
    $isLandscape = $cardOrientation === 'landscape';
    $pageW = $isLandscape ? '85.6mm' : '54mm';
    $pageH = $isLandscape ? '54mm' : '85.6mm';
    $orientLabel = $isLandscape ? 'Landscape' : 'Portrait';
    $dimLabel = $isLandscape ? '85.6 × 54 mm' : '54 × 85.6 mm';
@endphp
<!DOCTYPE html>
<html lang="tet">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Imprime ID Card {{ $orientLabel }} ({{ $dimLabel }}) - Ministério do Interior</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    @include('id_card.partials.card_styles')
    <style>
        @page {
            size: {{ $pageW }} {{ $pageH }};
            margin: 0;
        }

        html, body {
            margin: 0;
            padding: 0;
            background: #e2e8f0;
        }

        .print-toolbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: #0b3c68;
            color: #ffffff;
            padding: 0.75rem 1.25rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .print-canvas-wrap {
            display: flex;
            flex-wrap: wrap;
            gap: 14mm;
            justify-content: center;
            padding: 12mm;
        }

        .id-card-sheet {
            width: {{ $pageW }};
            height: {{ $pageH }};
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.22);
            background: #ffffff;
            page-break-after: always;
            break-after: page;
            overflow: hidden;
        }

        .id-card-sheet:last-child {
            page-break-after: auto;
            break-after: auto;
        }

        @media print {
            html, body {
                width: {{ $pageW }};
                height: {{ $pageH }};
                background: #ffffff !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .no-print {
                display: none !important;
            }

            .print-canvas-wrap {
                display: block !important;
                padding: 0 !important;
                margin: 0 !important;
                gap: 0 !important;
            }

            .id-card-sheet {
                width: {{ $pageW }} !important;
                height: {{ $pageH }} !important;
                box-shadow: none !important;
                margin: 0 !important;
                padding: 0 !important;
            }
        }
    </style>
</head>
<body>
    <div class="print-toolbar no-print d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <div class="fw-bold"><i class="bi bi-person-vcard-fill text-warning me-2"></i>Imprime ID Card {{ $orientLabel }} (CR80: {{ $dimLabel }})</div>
            <small class="text-white-50">
                Modu: <strong>{{ strtoupper($mode) }}</strong> &bull;
                Totál Funsionáriu: <strong>{{ $cards->count() }}</strong> &bull;
                @if($isLandscape)
                    Duplex Landscape: Hili <strong>Landscape + Flip on Short Edge</strong> iha definisaun printer atu kotuk la fila terbalik.
                @else
                    Duplex Portrait: Hili <strong>Portrait + Flip on Long Edge</strong> iha definisaun printer atu kotuk la fila terbalik.
                @endif
            </small>
        </div>
        <div class="d-flex gap-2">
            <button type="button" onclick="window.print()" class="btn btn-warning btn-sm fw-bold text-dark">
                <i class="bi bi-printer-fill me-1"></i>Imprime Agora
            </button>
            <button type="button" onclick="window.close()" class="btn btn-outline-light btn-sm">
                Taka
            </button>
        </div>
    </div>

    <div class="print-canvas-wrap">
        @foreach($cards as $emp)
            @if($mode === 'front' || $mode === 'both')
                <div class="id-card-sheet">
                    @include('id_card.partials.card_face', ['side' => 'front', 'funcionario' => $emp, 'orientation' => $cardOrientation, 'diretorRh' => $diretorRh ?? null])
                </div>
            @endif
            @if($mode === 'back' || $mode === 'both')
                <div class="id-card-sheet">
                    @include('id_card.partials.card_face', ['side' => 'back', 'funcionario' => $emp, 'orientation' => $cardOrientation, 'diretorRh' => $diretorRh ?? null])
                </div>
            @endif
        @endforeach
    </div>

    @if(!empty($autoPrint))
    <script>
        window.addEventListener('load', function () {
            setTimeout(function () { window.print(); }, 350);
        });
    </script>
    @endif
</body>
</html>
