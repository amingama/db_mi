@php
    $hf = $settings['header_footer'] ?? [];
    $g = $settings['general'] ?? [];
@endphp

<form action="{{ route('konfigurasaun_sistema.update') }}" method="POST">
    @csrf
    <input type="hidden" name="group" value="header_footer">
    <input type="hidden" name="tab" value="header_footer">

    <div class="row g-4 mb-4">
        <!-- Topbar Configuration -->
        <div class="col-lg-6">
            <div class="card h-100 rounded-4 border p-4 bg-white shadow-sm">
                <h6 class="fw-bold text-dark mb-3"><i class="bi bi-window-stack text-primary me-2"></i>Konfigurasaun Header (Top Navbar)</h6>

                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                        <div>
                            <div class="fw-bold small text-dark">Íkone & Badge Agenda Ministru</div>
                            <small class="text-muted">Hatudu íkone kalendáriu ho kontajen atividade ohin loron.</small>
                        </div>
                        <div class="form-check form-switch fs-4">
                            <input class="form-check-input" type="checkbox" role="switch" name="header_show_agenda_badge" value="1" {{ !empty($hf['header_show_agenda_badge']) ? 'checked' : '' }}>
                        </div>
                    </div>

                    <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                        <div>
                            <div class="fw-bold small text-dark">Íkone & Badge Papan Informasaun</div>
                            <small class="text-muted">Hatudu sirkulár no notifikasaun avizu foun.</small>
                        </div>
                        <div class="form-check form-switch fs-4">
                            <input class="form-check-input" type="checkbox" role="switch" name="header_show_notices_badge" value="1" {{ !empty($hf['header_show_notices_badge']) ? 'checked' : '' }}>
                        </div>
                    </div>

                    <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                        <div>
                            <div class="fw-bold small text-dark">Íkone & Badge Mensajen Internu</div>
                            <small class="text-muted">Hatudu kontajen mensajen foun ne'ebé seidauk lee.</small>
                        </div>
                        <div class="form-check form-switch fs-4">
                            <input class="form-check-input" type="checkbox" role="switch" name="header_show_messages_badge" value="1" {{ !empty($hf['header_show_messages_badge']) ? 'checked' : '' }}>
                        </div>
                    </div>

                    <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                        <div>
                            <div class="fw-bold small text-dark">Subtítulu País (República Democrática de Timor-Leste)</div>
                            <small class="text-muted">Hatudu testu nasionál iha kraik títulu pájina.</small>
                        </div>
                        <div class="form-check form-switch fs-4">
                            <input class="form-check-input" type="checkbox" role="switch" name="header_show_country_subtitle" value="1" {{ !empty($hf['header_show_country_subtitle']) ? 'checked' : '' }}>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Configuration -->
        <div class="col-lg-6">
            <div class="card h-100 rounded-4 border p-4 bg-white shadow-sm">
                <h6 class="fw-bold text-dark mb-3"><i class="bi bi-layout-text-window text-secondary me-2"></i>Konfigurasaun Footer (Rodapé)</h6>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-dark">Textu Copyright</label>
                    <input type="text" name="copyright_text" class="form-control" value="{{ $g['copyright_text'] ?? 'Ministério do Interior - República Democrática de Timor-Leste. Direitu hotu reservadu.' }}">
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-dark">Textu Departamentu / Unidade</label>
                    <input type="text" name="footer_text" class="form-control" value="{{ $g['footer_text'] ?? 'Base de Dadus Rekursus Umanus | DNRH' }}">
                </div>

                <div class="d-flex justify-content-between align-items-center p-3 rounded-3 bg-light border mt-3">
                    <div>
                        <div class="fw-bold small text-dark">Hatudu Versaun Sistema iha Footer</div>
                        <small class="text-muted">Ezemplu: "Versaun Web 2.5 (Laravel 12)"</small>
                    </div>
                    <div class="form-check form-switch fs-4">
                        <input class="form-check-input" type="checkbox" role="switch" name="footer_show_version" value="1" {{ !empty($hf['footer_show_version']) ? 'checked' : '' }}>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="border-top pt-3 d-flex justify-content-end">
        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
            <i class="bi bi-check-circle-fill me-1"></i>SAVE CHANGES (Rai Header & Footer)
        </button>
    </div>
</form>
