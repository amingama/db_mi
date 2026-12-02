@php
    $t = $settings['theme'] ?? [];
    $currentPalette = $t['theme_palette'] ?? 'timor_official';

    $palettes = [
        'timor_official' => [
            'name' => 'Timor-Leste Official (Padraun)',
            'desc' => 'Identidade ofisiál RDTL ho kór Azul Marinho, Amarelo Ouro no Mean.',
            'primary' => '#0b3c68',
            'secondary' => '#072542',
            'accent' => '#fed100',
            'danger' => '#c8102e',
        ],
        'navy_executive' => [
            'name' => 'Navy Executive Ministerial',
            'desc' => 'Estilu soberanu ba gabinete no lideransa ho azul escuro elegante.',
            'primary' => '#1a365d',
            'secondary' => '#0f172a',
            'accent' => '#38bdf8',
            'danger' => '#e11d48',
        ],
        'emerald_green' => [
            'name' => 'Modern Emerald Green',
            'desc' => 'Paleta moderna, fresku no foun ho kór verde esmeralda no cinza.',
            'primary' => '#065f46',
            'secondary' => '#022c22',
            'accent' => '#10b981',
            'danger' => '#ef4444',
        ],
        'midnight_dark' => [
            'name' => 'Royal Midnight Dark',
            'desc' => 'Tema escuro sofisticadu ho kontraste a\'as ba efisiénsia visual.',
            'primary' => '#1e1b4b',
            'secondary' => '#09090b',
            'accent' => '#818cf8',
            'danger' => '#f43f5e',
        ],
        'minimalist_light' => [
            'name' => 'Clean Minimalist Light',
            'desc' => 'Design simples, moderno ho fundu mutin no azul pastel.',
            'primary' => '#2563eb',
            'secondary' => '#1e293b',
            'accent' => '#f59e0b',
            'danger' => '#dc2626',
        ],
    ];
@endphp

<form action="{{ route('konfigurasaun_sistema.update') }}" method="POST">
    @csrf
    <input type="hidden" name="group" value="theme">
    <input type="hidden" name="tab" value="tema">

    <!-- Section 1: Preset Palettes -->
    <h6 class="fw-bold text-dark mb-3"><i class="bi bi-palette2 text-primary me-2"></i>1. Hili Paleta Tema Predifinidu</h6>
    <div class="row g-3 mb-4">
        @foreach($palettes as $pKey => $pal)
            @php $isSelected = ($currentPalette === $pKey); @endphp
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 rounded-4 border-2 p-3 transition-all cursor-pointer {{ $isSelected ? 'border-primary shadow bg-primary bg-opacity-10' : 'border-light-subtle bg-white shadow-sm' }}" onclick="selectPalette('{{ $pKey }}', '{{ $pal['primary'] }}', '{{ $pal['secondary'] }}', '{{ $pal['accent'] }}', '{{ $pal['danger'] }}')">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold small text-dark">{{ $pal['name'] }}</span>
                        <input class="form-check-input" type="radio" name="theme_palette" id="radio_{{ $pKey }}" value="{{ $pKey }}" {{ $isSelected ? 'checked' : '' }}>
                    </div>
                    <p class="text-muted small mb-3" style="font-size: 0.72rem; min-height: 28px;">{{ $pal['desc'] }}</p>
                    <div class="d-flex gap-2">
                        <span class="rounded-circle shadow-sm" style="width: 22px; height: 22px; background: {{ $pal['primary'] }};" title="Primária"></span>
                        <span class="rounded-circle shadow-sm" style="width: 22px; height: 22px; background: {{ $pal['secondary'] }};" title="Sekundária"></span>
                        <span class="rounded-circle shadow-sm" style="width: 22px; height: 22px; background: {{ $pal['accent'] }};" title="Destake"></span>
                        <span class="rounded-circle shadow-sm" style="width: 22px; height: 22px; background: {{ $pal['danger'] }};" title="Mean"></span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Section 2: Custom Hex Colors -->
    <h6 class="fw-bold text-dark mb-3"><i class="bi bi-eyedropper text-danger me-2"></i>2. Personaliza Kór Hex Específiku</h6>
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-md-3">
            <label class="form-label small fw-bold text-dark">Kór Primária</label>
            <div class="input-group">
                <input type="color" name="primary_color" id="primary_color_input" class="form-control form-control-color w-25" value="{{ $t['primary_color'] ?? '#0b3c68' }}">
                <input type="text" id="primary_color_text" class="form-control font-monospace" value="{{ $t['primary_color'] ?? '#0b3c68' }}" onchange="document.getElementById('primary_color_input').value = this.value">
            </div>
        </div>

        <div class="col-sm-6 col-md-3">
            <label class="form-label small fw-bold text-dark">Kór Sekundária (Sidebar)</label>
            <div class="input-group">
                <input type="color" name="secondary_color" id="secondary_color_input" class="form-control form-control-color w-25" value="{{ $t['secondary_color'] ?? '#072542' }}">
                <input type="text" id="secondary_color_text" class="form-control font-monospace" value="{{ $t['secondary_color'] ?? '#072542' }}" onchange="document.getElementById('secondary_color_input').value = this.value">
            </div>
        </div>

        <div class="col-sm-6 col-md-3">
            <label class="form-label small fw-bold text-dark">Kór Destake (Amarelo)</label>
            <div class="input-group">
                <input type="color" name="accent_color" id="accent_color_input" class="form-control form-control-color w-25" value="{{ $t['accent_color'] ?? '#fed100' }}">
                <input type="text" id="accent_color_text" class="form-control font-monospace" value="{{ $t['accent_color'] ?? '#fed100' }}" onchange="document.getElementById('accent_color_input').value = this.value">
            </div>
        </div>

        <div class="col-sm-6 col-md-3">
            <label class="form-label small fw-bold text-dark">Kór Alerta / Mean RDTL</label>
            <div class="input-group">
                <input type="color" name="danger_color" id="danger_color_input" class="form-control form-control-color w-25" value="{{ $t['danger_color'] ?? '#c8102e' }}">
                <input type="text" id="danger_color_text" class="form-control font-monospace" value="{{ $t['danger_color'] ?? '#c8102e' }}" onchange="document.getElementById('danger_color_input').value = this.value">
            </div>
        </div>
    </div>

    <!-- Section 3: Template Choosers -->
    <h6 class="fw-bold text-dark mb-3"><i class="bi bi-layout-text-sidebar-reverse text-info me-2"></i>3. Estilu Template Pájina</h6>
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <label class="form-label small fw-bold text-dark">Admin Dashboard Template</label>
            <select name="dashboard_template" class="form-select">
                <option value="modern_executive" {{ ($t['dashboard_template'] ?? '') == 'modern_executive' ? 'selected' : '' }}>Modern Executive (Padraun)</option>
                <option value="classic_admin" {{ ($t['dashboard_template'] ?? '') == 'classic_admin' ? 'selected' : '' }}>Classic Admin Grid</option>
                <option value="compact_cards" {{ ($t['dashboard_template'] ?? '') == 'compact_cards' ? 'selected' : '' }}>Compact Cards View</option>
            </select>
        </div>

        <div class="col-md-4">
            <label class="form-label small fw-bold text-dark">Login Page Template</label>
            <select name="login_template" class="form-select">
                <option value="split_hero" {{ ($t['login_template'] ?? '') == 'split_hero' ? 'selected' : '' }}>Split Hero Panorama (Padraun)</option>
                <option value="centered_card" {{ ($t['login_template'] ?? '') == 'centered_card' ? 'selected' : '' }}>Centered Glassmorphism Card</option>
                <option value="minimal_clean" {{ ($t['login_template'] ?? '') == 'minimal_clean' ? 'selected' : '' }}>Minimal Institutional</option>
            </select>
        </div>

        <div class="col-md-4">
            <label class="form-label small fw-bold text-dark">Sidebar Template</label>
            <select name="sidebar_template" class="form-select">
                <option value="navy_gradient" {{ ($t['sidebar_template'] ?? '') == 'navy_gradient' ? 'selected' : '' }}>Navy Blue Gradient (Padraun)</option>
                <option value="dark_slate" {{ ($t['sidebar_template'] ?? '') == 'dark_slate' ? 'selected' : '' }}>Dark Slate Professional</option>
                <option value="royal_blue" {{ ($t['sidebar_template'] ?? '') == 'royal_blue' ? 'selected' : '' }}>Royal Deep Blue</option>
            </select>
        </div>

        <div class="col-md-4">
            <label class="form-label small fw-bold text-dark">Header Template</label>
            <select name="header_template" class="form-select">
                <option value="clean_shadow" {{ ($t['header_template'] ?? '') == 'clean_shadow' ? 'selected' : '' }}>Clean Shadow White (Padraun)</option>
                <option value="bordered_flat" {{ ($t['header_template'] ?? '') == 'bordered_flat' ? 'selected' : '' }}>Bordered Flat Header</option>
            </select>
        </div>

        <div class="col-md-4">
            <label class="form-label small fw-bold text-dark">Table Template</label>
            <select name="table_template" class="form-select">
                <option value="bordered_clean" {{ ($t['table_template'] ?? '') == 'bordered_clean' ? 'selected' : '' }}>Bordered Clean Hover (Padraun)</option>
                <option value="striped_modern" {{ ($t['table_template'] ?? '') == 'striped_modern' ? 'selected' : '' }}>Striped Modern Accent</option>
            </select>
        </div>

        <div class="col-md-4">
            <label class="form-label small fw-bold text-dark">Form Template</label>
            <select name="form_template" class="form-select">
                <option value="floating_rounded" {{ ($t['form_template'] ?? '') == 'floating_rounded' ? 'selected' : '' }}>Rounded 3 Modern (Padraun)</option>
                <option value="square_compact" {{ ($t['form_template'] ?? '') == 'square_compact' ? 'selected' : '' }}>Square Compact Administrative</option>
            </select>
        </div>
    </div>

    <div class="border-top pt-3 d-flex justify-content-end">
        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
            <i class="bi bi-check-circle-fill me-1"></i>SAVE CHANGES (Rai Tema & Estilu)
        </button>
    </div>
</form>

<script>
    function selectPalette(key, primary, secondary, accent, danger) {
        document.getElementById('radio_' + key).checked = true;
        document.getElementById('primary_color_input').value = primary;
        document.getElementById('primary_color_text').value = primary;
        document.getElementById('secondary_color_input').value = secondary;
        document.getElementById('secondary_color_text').value = secondary;
        document.getElementById('accent_color_input').value = accent;
        document.getElementById('accent_color_text').value = accent;
        document.getElementById('danger_color_input').value = danger;
        document.getElementById('danger_color_text').value = danger;
    }
</script>
