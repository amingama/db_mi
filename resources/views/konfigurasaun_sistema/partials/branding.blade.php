@php
    $b = $settings['branding'] ?? [];
    $g = $settings['general'] ?? [];
@endphp

<div class="row g-4">
    <!-- Form Textual Branding -->
    <div class="col-lg-7">
        <form action="{{ route('konfigurasaun_sistema.update') }}" method="POST">
            @csrf
            <input type="hidden" name="group" value="branding">
            <input type="hidden" name="tab" value="branding">

            <div class="mb-3">
                <label class="form-label small fw-bold text-dark">Slogan Ofisiál Aplikasaun</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-chat-quote-fill text-warning"></i></span>
                    <input type="text" name="app_slogan" class="form-control" value="{{ $b['app_slogan'] ?? 'Servi ba Povu ho Integridade, Profesionalizmu no Lealdade' }}">
                </div>
                <div class="form-text text-muted">Slogan institusionál ne'ebé hatudu iha pájina login no aprezentasaun ofisiál.</div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label small fw-bold text-dark">Largura Logo Sidebar (px)</label>
                    <div class="input-group">
                        <input type="number" name="logo_width" class="form-control" value="{{ $b['logo_width'] ?? 50 }}" min="24" max="200">
                        <span class="input-group-text">px</span>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold text-dark">Altura Logo Sidebar (px)</label>
                    <div class="input-group">
                        <input type="number" name="logo_height" class="form-control" value="{{ $b['logo_height'] ?? 50 }}" min="24" max="200">
                        <span class="input-group-text">px</span>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                <i class="bi bi-check-circle-fill me-1"></i>SAVE CHANGES (Rai Slogan & Dimensaun)
            </button>
        </form>

        <hr class="my-4">

        <!-- Upload Background Login Page -->
        <div class="card border rounded-4 p-3 bg-light mb-3">
            <h6 class="fw-bold mb-2 text-dark"><i class="bi bi-image text-primary me-2"></i>Background Pájina Login</h6>
            <p class="text-muted small mb-3">Troka imagem panorama fíziku iha fundu pájina autentikasaun (PNG, JPG, JPEG, WEBP).</p>
            <form action="{{ route('konfigurasaun_sistema.logo_upload') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="logo_type" value="login_background">
                <input type="hidden" name="tab" value="branding">
                <div class="input-group mb-2">
                    <input type="file" name="image_file" class="form-control" accept="image/png,image/jpeg,image/webp" required>
                    <button type="submit" class="btn btn-dark fw-bold px-3">
                        <i class="bi bi-upload me-1"></i>Upload Background
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Live Visual Preview -->
    <div class="col-lg-5">
        <div class="card border-0 rounded-4 shadow-sm bg-dark text-white p-4">
            <h6 class="fw-bold mb-3 text-warning"><i class="bi bi-eye-fill me-2"></i>Pré-vizualizasaun Identidade Visual</h6>

            <!-- Mock Sidebar Header -->
            <div class="p-3 rounded-3 mb-3 border border-secondary" style="background: linear-gradient(180deg, #072542 0%, #0b3c68 100%);">
                <div class="d-flex align-items-center gap-2">
                    @php
                        $sideLogo = !empty($b['logo_sidebar']) && file_exists(public_path($b['logo_sidebar'])) ? asset($b['logo_sidebar']) : asset('images/logo_mi.jpg');
                    @endphp
                    <img src="{{ $sideLogo }}" alt="Logo" class="rounded-3 border border-warning shadow-sm" style="width: {{ $b['logo_width'] ?? 50 }}px; height: {{ $b['logo_height'] ?? 50 }}px; object-fit: contain; background: white; padding: 2px;">
                    <div>
                        <div class="fw-bold text-white small">{{ $g['institution_name'] ?? 'MINISTÉRIO DO INTERIOR' }}</div>
                        <small class="text-warning d-block" style="font-size: 0.7rem;">{{ $g['app_name'] ?? 'AGENDA MINISTRU DO INTERIOR' }}</small>
                    </div>
                </div>
            </div>

            <!-- Mock Slogan Quote -->
            <div class="p-3 rounded-3 bg-secondary bg-opacity-25 border border-secondary mb-3">
                <small class="text-white-50 d-block mb-1 text-uppercase" style="font-size: 0.68rem;">Slogan Ofisiál:</small>
                <div class="fst-italic text-warning small">"{{ $b['app_slogan'] ?? 'Servi ba Povu ho Integridade' }}"</div>
            </div>

            <!-- Login Background Preview -->
            <div>
                <small class="text-white-50 d-block mb-1 text-uppercase" style="font-size: 0.68rem;">Login Background Atual:</small>
                @php
                    $bgUrl = !empty($b['login_background']) && file_exists(public_path($b['login_background'])) ? asset($b['login_background']) : asset('images/panorama_login_mi.jpg');
                @endphp
                <div class="rounded-3 overflow-hidden border border-secondary position-relative" style="height: 120px;">
                    <img src="{{ $bgUrl }}" class="w-100 h-100 object-fit-cover" alt="Login Background">
                    <span class="position-absolute bottom-0 end-0 bg-dark bg-opacity-75 text-white px-2 py-1 small rounded-start" style="font-size: 0.65rem;">Login Page Preview</span>
                </div>
            </div>
        </div>
    </div>
</div>
