@php
    $g = $settings['general'] ?? [];
@endphp

<form action="{{ route('konfigurasaun_sistema.update') }}" method="POST">
    @csrf
    <input type="hidden" name="group" value="general">
    <input type="hidden" name="tab" value="jeral">

    <div class="row g-3">
        <!-- Application Name -->
        <div class="col-md-6">
            <label class="form-label small fw-bold text-dark">Naran Aplikasaun <span class="text-danger">*</span></label>
            <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-app-indicator text-primary"></i></span>
                <input type="text" name="app_name" class="form-control" value="{{ $g['app_name'] ?? 'AGENDA MINISTRU DO INTERIOR' }}" required>
            </div>
            <div class="form-text text-muted">Naran ofisiál aplikasaun ne'ebé mosu iha títulu pájina no header.</div>
        </div>

        <!-- System Name -->
        <div class="col-md-6">
            <label class="form-label small fw-bold text-dark">Naran Sistema <span class="text-danger">*</span></label>
            <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-hdd-network text-info"></i></span>
                <input type="text" name="system_name" class="form-control" value="{{ $g['system_name'] ?? 'Sistema DB_MI' }}" required>
            </div>
            <div class="form-text text-muted">Naran sigla ka kodigu sistema integradu.</div>
        </div>

        <!-- Description -->
        <div class="col-12">
            <label class="form-label small fw-bold text-dark">Deskrisaun Aplikasaun</label>
            <textarea name="app_description" class="form-control" rows="2">{{ $g['app_description'] ?? '' }}</textarea>
            <div class="form-text text-muted">Deskrisaun komprehensivu kona-ba funsaun no objetivu plataforma.</div>
        </div>

        <!-- Institution Name -->
        <div class="col-md-6">
            <label class="form-label small fw-bold text-dark">Naran Institusaun Tutela</label>
            <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-building text-warning"></i></span>
                <input type="text" name="institution_name" class="form-control" value="{{ $g['institution_name'] ?? 'Ministério do Interior' }}">
            </div>
        </div>

        <!-- Full Ministry Name -->
        <div class="col-md-6">
            <label class="form-label small fw-bold text-dark">Naran Kompletu Ministériu</label>
            <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-bank text-danger"></i></span>
                <input type="text" name="ministry_name" class="form-control" value="{{ $g['ministry_name'] ?? 'Ministério do Interior - República Democrática de Timor-Leste' }}">
            </div>
        </div>

        <!-- Official Website -->
        <div class="col-md-4">
            <label class="form-label small fw-bold text-dark">Website Institusionál</label>
            <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-globe text-primary"></i></span>
                <input type="url" name="website_url" class="form-control" value="{{ $g['website_url'] ?? 'https://mi.gov.tl' }}">
            </div>
        </div>

        <!-- Official Email -->
        <div class="col-md-4">
            <label class="form-label small fw-bold text-dark">Email Ofisiál</label>
            <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-envelope text-info"></i></span>
                <input type="email" name="official_email" class="form-control" value="{{ $g['official_email'] ?? 'info@mi.gov.tl' }}">
            </div>
        </div>

        <!-- Contact Phone -->
        <div class="col-md-4">
            <label class="form-label small fw-bold text-dark">Kontaktu Telefone</label>
            <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-telephone text-success"></i></span>
                <input type="text" name="phone_contact" class="form-control" value="{{ $g['phone_contact'] ?? '+670 333 9000' }}">
            </div>
        </div>

        <!-- Physical Address -->
        <div class="col-12">
            <label class="form-label small fw-bold text-dark">Enderesu Institusionál</label>
            <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-geo-alt-fill text-danger"></i></span>
                <input type="text" name="institution_address" class="form-control" value="{{ $g['institution_address'] ?? 'Vila Verde, Dili, Timor-Leste' }}">
            </div>
        </div>

        <!-- Copyright Text -->
        <div class="col-md-6">
            <label class="form-label small fw-bold text-dark">Copyright Text (Direitu Autór)</label>
            <input type="text" name="copyright_text" class="form-control" value="{{ $g['copyright_text'] ?? 'Ministério do Interior - República Democrática de Timor-Leste. Direitu hotu reservadu.' }}">
        </div>

        <!-- Footer Text -->
        <div class="col-md-6">
            <label class="form-label small fw-bold text-dark">Footer Text (Subtítulu Rodapé)</label>
            <input type="text" name="footer_text" class="form-control" value="{{ $g['footer_text'] ?? 'Base de Dadus Rekursus Umanus & Agenda Institusionál | DNRH' }}">
        </div>

        <!-- Maintenance Mode Switch -->
        <div class="col-12">
            <div class="p-3 rounded-4 border bg-light d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="fw-bold mb-1 text-dark">
                        <i class="bi bi-tools text-warning me-2"></i>Status Aplikasaun (Modu Manutensaun / Maintenance Mode)
                    </h6>
                    <small class="text-muted">
                        Bainhira ativa, utilizadór normál sei haree avizu manutensaun temporáriu, maibé Super Admin sei bele kontinua asesu sistema.
                    </small>
                </div>
                <div class="form-check form-switch fs-4">
                    <input class="form-check-input" type="checkbox" role="switch" name="maintenance_mode" value="1" {{ !empty($g['maintenance_mode']) ? 'checked' : '' }}>
                </div>
            </div>
        </div>
    </div>

    <div class="border-top mt-4 pt-3 d-flex justify-content-end">
        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
            <i class="bi bi-check-circle-fill me-1"></i>SAVE CHANGES (Rai Alterasaun)
        </button>
    </div>
</form>
