@php
    $cardSide = $side ?? 'front';
    $cardOrientation = ($orientation ?? 'portrait') === 'landscape' ? 'landscape' : 'portrait';
    $emp = $funcionario;
    $drh = $diretorRh ?? null;
    $drhName = is_array($drh) ? ($drh['name'] ?? null) : null;
    $drhSign = is_array($drh) ? ($drh['signature_path'] ?? null) : null;

    $parts = preg_split('/\s+/', trim((string) ($emp->naran_kompletu ?? '')));
    $initials = '';
    foreach (array_slice($parts ?: [], 0, 2) as $p) {
        if ($p !== '') {
            $initials .= mb_strtoupper(mb_substr($p, 0, 1, 'UTF-8'), 'UTF-8');
        }
    }
    $hasPhoto = !empty($emp->fotografia) && file_exists(public_path($emp->fotografia));
    $hasSignature = !empty($drhSign) && file_exists(public_path($drhSign));
    $rawValido = $emp->data_valido;
    if (!$rawValido && $emp->relationLoaded('idCards')) {
        $rawValido = optional($emp->idCards->whereNotNull('data_valido')->first())->data_valido;
    }
    $validoDisplay = $rawValido ? \Carbon\Carbon::parse($rawValido)->format('d/m/Y') : null;
@endphp
<div class="id-card-cr80 {{ $cardOrientation === 'landscape' ? 'is-landscape' : '' }}" data-side="{{ $cardSide }}" data-orientation="{{ $cardOrientation }}" data-employee-id="{{ $emp->id }}">
    @if($cardOrientation === 'portrait')
        @if($cardSide === 'front')
            <img src="{{ asset('images/id_card/MI_oin_2.png') }}" alt="MI Front Portrait Template" class="id-card-template-img">

            {{-- 1. Númeru ID Funsionáriu --}}
            <div class="id-card-num-id">ID: {{ $emp->numero_id ?? '-' }}</div>

            {{-- 2. Fotografia Funsionáriu (Portrait 3x4, object-fit: cover) --}}
            <div class="id-card-photo-box">
                @if($hasPhoto)
                    <img src="{{ asset($emp->fotografia) }}" alt="{{ $emp->naran_kompletu }}">
                @else
                    <span class="id-card-photo-initials">{{ $initials ?: 'MI' }}</span>
                @endif
            </div>

            {{-- 3. Naran Kompletu --}}
            <div class="id-card-name">{{ $emp->naran_kompletu ?? '-' }}</div>

            {{-- 4. Kargo Actual --}}
            <div class="id-card-kargo">{{ $emp->kargo_actual ?: ($emp->cargo ?: '-') }}</div>

            {{-- 5. Klasifikasaun Servisu --}}
            <div class="id-card-klasifikasaun">{{ $emp->klasifikasaun_servisu ?: '-' }}</div>

            {{-- 5b. Data Valido (iha kraik husi Klasifikasaun Servisu) --}}
            @if($validoDisplay)
                <div class="id-card-valido">Data Valido: {{ $validoDisplay }}</div>
            @endif

            {{-- 6. Asinatura Dijitál Diretor Recursos Humanos (PNG iha leten) --}}
            @if($hasSignature)
                <div class="id-card-director-sign">
                    <img src="{{ asset($drhSign) }}" alt="Asinatura Diretor Recursos Humanos">
                </div>
            @endif

            {{-- 7. Naran Diretor Recursos Humanos iha kraik husi Diretor Recursos Humanos --}}
            @if(!empty($drhName))
                <div class="id-card-director-name">{{ $drhName }}</div>
            @endif
        @else
            <img src="{{ asset('images/id_card/MI_kotuk.png') }}" alt="MI Back Portrait Template" class="id-card-template-img">
        @endif
    @else
        @if($cardSide === 'front')
            <div class="id-card-ls-header">
                <img src="{{ asset('images/logo_rdtl.png') }}" alt="RDTL" class="id-card-ls-header-logo">
                <div class="id-card-ls-header-text">
                    <div class="t1">REPÚBLICA DEMOCRÁTICA DE TIMOR-LESTE</div>
                    <div class="t2">IX GOVERNO CONSTITUSIONAL</div>
                    <div class="t3">MINISTÉRIO DO INTERIOR</div>
                </div>
                <img src="{{ asset('images/logo_mi.png') }}" alt="MI" class="id-card-ls-header-logo is-mi">
            </div>

            <div class="id-card-num-id">ID: {{ $emp->numero_id ?? '-' }}</div>

            <div class="id-card-photo-box">
                @if($hasPhoto)
                    <img src="{{ asset($emp->fotografia) }}" alt="{{ $emp->naran_kompletu }}">
                @else
                    <span class="id-card-photo-initials">{{ $initials ?: 'MI' }}</span>
                @endif
            </div>

            <div class="id-card-name">{{ $emp->naran_kompletu ?? '-' }}</div>
            <div class="id-card-kargo">{{ $emp->kargo_actual ?: ($emp->cargo ?: '-') }}</div>
            <div class="id-card-klasifikasaun">{{ $emp->klasifikasaun_servisu ?: '-' }}</div>
            @if($validoDisplay)
                <div class="id-card-valido">Data Valido: {{ $validoDisplay }}</div>
            @endif

            @if($hasSignature)
                <div class="id-card-director-sign">
                    <img src="{{ asset($drhSign) }}" alt="Asinatura Diretor Recursos Humanos">
                </div>
            @endif

            <div class="id-card-ls-footer">
                <div class="drh-title">Diretor Recursos Humanos</div>
                @if(!empty($drhName))
                    <div class="drh-name">{{ $drhName }}</div>
                @endif
            </div>
        @else
            <div class="id-card-ls-back">
                <img src="{{ asset('images/logo_rdtl.png') }}" alt="Watermark" class="id-card-ls-back-watermark">
                <div class="id-card-ls-back-title">TERMOS UZA CARTÃO</div>
                <div class="id-card-ls-back-bar"></div>
                <div class="id-card-ls-back-terms">
                    <p>1. Cartão ne'e propriedade MI nian no kondisoens bá utilizasaun sei regula tuir MI nia prosedimentu.</p>
                    <p>2. Cartão ne'e utiliza deit bá kualker atividade iha edifisio MI nian;</p>
                    <p>3. Favor relata bá Rekursu Humanos-MI karik cartão ne'e lakon.</p>
                </div>
                <div class="id-card-ls-back-footer">
                    <div class="web-row">https://mi.gov.tl</div>
                    <div class="addr">Avenida dos Mártires da Pátria, Vila Verde, Dili, Timor-Leste</div>
                </div>
            </div>
        @endif
    @endif
</div>
