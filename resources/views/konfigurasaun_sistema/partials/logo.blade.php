@php
    $b = $settings['branding'] ?? [];
    $logoItems = [
        [
            'type' => 'logo_principal',
            'title' => '1. Logo Prinsipál Institusaun',
            'desc' => 'Logo ofisiál Ministério do Interior ne\'ebé uza iha dokumentu, relatóriu no imprimi.',
            'current' => $b['logo_principal'] ?? 'images/logo_mi.jpg',
            'badge' => 'Principal',
            'color' => 'primary',
            'accept' => 'image/png,image/jpeg,image/svg+xml,image/webp'
        ],
        [
            'type' => 'logo_alternativa',
            'title' => '2. Logo Alternativa / Brasão RDTL',
            'desc' => 'Brasão ofisiál República Democrática de Timor-Leste ba kabeçallu no marka governu.',
            'current' => $b['logo_alternativa'] ?? 'images/logo_rdtl.png',
            'badge' => 'Nasionál',
            'color' => 'danger',
            'accept' => 'image/png,image/jpeg,image/svg+xml,image/webp'
        ],
        [
            'type' => 'logo_sidebar',
            'title' => '3. Logo Sidebar Menu',
            'desc' => 'Logo ne\'ebé mosu iha parte leten sidebar principál aplikasaun nian.',
            'current' => $b['logo_sidebar'] ?? 'images/logo_mi.jpg',
            'badge' => 'Sidebar',
            'color' => 'warning',
            'accept' => 'image/png,image/jpeg,image/svg+xml,image/webp'
        ],
        [
            'type' => 'logo_login',
            'title' => '4. Logo Pájina Login',
            'desc' => 'Logo ne\'ebé hatudu iha formuláriu autentikasaun / login utilizadór.',
            'current' => $b['logo_login'] ?? 'images/logo_mi.jpg',
            'badge' => 'Login',
            'color' => 'info',
            'accept' => 'image/png,image/jpeg,image/svg+xml,image/webp'
        ],
        [
            'type' => 'favicon',
            'title' => '5. Favicon Browser',
            'desc' => 'Íkone ki\'ik ne\'ebé mosu iha browser tab no bookmark (ICO, PNG ka SVG).',
            'current' => $b['favicon'] ?? 'images/logo_rdtl.png',
            'badge' => 'Favicon',
            'color' => 'dark',
            'accept' => 'image/png,image/jpeg,image/x-icon,image/svg+xml'
        ],
    ];
@endphp

<div class="row g-4">
    @foreach($logoItems as $item)
        @php
            $hasImg = !empty($item['current']) && file_exists(public_path($item['current']));
            $imgUrl = $hasImg ? asset($item['current']) : asset('images/logo_rdtl.png');
        @endphp
        <div class="col-md-6 col-xl-4">
            <div class="card h-100 border rounded-4 shadow-sm p-3 bg-white d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-{{ $item['color'] }} bg-opacity-10 text-{{ $item['color'] }} border border-{{ $item['color'] }} rounded-pill small">
                            {{ $item['badge'] }}
                        </span>
                        <small class="text-muted font-monospace" style="font-size: 0.68rem;">PNG, JPG, SVG, WEBP</small>
                    </div>

                    <h6 class="fw-bold text-dark mb-1">{{ $item['title'] }}</h6>
                    <p class="text-muted small mb-3" style="font-size: 0.75rem; min-height: 34px;">{{ $item['desc'] }}</p>

                    <!-- Image Preview Box -->
                    <div class="p-3 rounded-3 bg-light border text-center mb-3 d-flex align-items-center justify-content-center" style="height: 120px;">
                        <img src="{{ $imgUrl }}" alt="{{ $item['title'] }}" id="preview_{{ $item['type'] }}" class="img-fluid rounded shadow-sm object-fit-contain" style="max-height: 90px; max-width: 140px; background: white; padding: 4px;">
                    </div>
                </div>

                <!-- Upload Form -->
                <form action="{{ route('konfigurasaun_sistema.logo_upload') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="logo_type" value="{{ $item['type'] }}">
                    <input type="hidden" name="tab" value="logo">

                    <div class="mb-2">
                        <input type="file" name="image_file" class="form-control form-control-sm rounded-pill" accept="{{ $item['accept'] }}" required onchange="previewSelectedLogo(this, 'preview_{{ $item['type'] }}')">
                    </div>

                    <button type="submit" class="btn btn-sm btn-outline-primary rounded-pill w-100 fw-bold">
                        <i class="bi bi-upload me-1"></i>Troka & Salva Logo
                    </button>
                </form>
            </div>
        </div>
    @endforeach
</div>

<script>
    function previewSelectedLogo(input, previewId) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById(previewId);
                if (img) img.src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
