@php
    $s = $settings['sidebar'] ?? [];

    $menuModules = [
        ['key' => 'enable_agenda_menu', 'title' => 'Agenda Ministru do Interior', 'desc' => 'Módulu jestaun agenda ofisiál, vizita, reuniaun no kalendáriu Ministru.', 'icon' => 'bi-calendar-check-fill', 'color' => 'danger'],
        ['key' => 'enable_attendance_menu', 'title' => 'Absénsia Dijitál (Clock In/Out)', 'desc' => 'Módulu absénsia biometrika ho selfie, GPS geofence no oráriu ofisiál.', 'icon' => 'bi-fingerprint', 'color' => 'warning'],
        ['key' => 'enable_sugestaun_menu', 'title' => 'Sugestões e Crítica Digital', 'desc' => 'Plataforma submete sugestaun no krítika anónimu tuir hierarkia orgánika.', 'icon' => 'bi-chat-heart-fill', 'color' => 'success'],
        ['key' => 'enable_karta_menu', 'title' => 'Karta Dijitál (Korespondénsia)', 'desc' => 'Módulu jestaun karta tama, karta sai, distribuisaun no arkivu digital.', 'icon' => 'bi-envelope-paper-fill', 'color' => 'info'],
        ['key' => 'enable_gps_menu', 'title' => 'GPS Tracking & Servisu Liur', 'desc' => 'Rastreiu satélite GPS live ba atividade no viajen servisu ofisiál.', 'icon' => 'bi-geo-alt-fill', 'color' => 'danger'],
        ['key' => 'enable_funcionarios_menu', 'title' => 'Baze de Dadus Funsionáriu', 'desc' => 'Jestaun perfil kompletu rekursus umanus, kontratu, saláriu no licensas.', 'icon' => 'bi-people-fill', 'color' => 'primary'],
        ['key' => 'enable_estrutura_menu', 'title' => 'Estrutura Orgánika (Organigrama)', 'desc' => 'Hierarkia diresaun jerál, diresaun nasionál, departamentu no seksaun.', 'icon' => 'bi-diagram-3-fill', 'color' => 'secondary'],
        ['key' => 'enable_relatorio_menu', 'title' => 'Relatóriu Atividade Diária', 'desc' => 'Relatóriu servisu loroloron funsionáriu no monitorizasaun.', 'icon' => 'bi-journal-check', 'color' => 'warning'],
        ['key' => 'enable_papan_menu', 'title' => 'Papan Informasaun Digital', 'desc' => 'Mural komunikadu ofisiál, sirkulár no notísia interna ministériu.', 'icon' => 'bi-megaphone-fill', 'color' => 'success'],
        ['key' => 'enable_mensajen_menu', 'title' => 'Mensajen Internu (Chat)', 'desc' => 'Komunikasaun direta privadu no grupu entre funsionáriu.', 'icon' => 'bi-chat-dots-fill', 'color' => 'primary'],
    ];
@endphp

<form action="{{ route('konfigurasaun_sistema.update') }}" method="POST">
    @csrf
    <input type="hidden" name="group" value="sidebar">
    <input type="hidden" name="tab" value="sidebar">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h6 class="fw-bold text-dark mb-1"><i class="bi bi-layout-sidebar-inset text-primary me-2"></i>Ativa ka Dezativa Menu iha Sidebar</h6>
            <small class="text-muted">Kontrola visibilidade módulu sira iha barra lateral ba utilizadór hotu.</small>
        </div>
        <div class="form-check form-switch fs-5">
            <input class="form-check-input" type="checkbox" role="switch" name="sidebar_collapsed_default" value="1" {{ !empty($s['sidebar_collapsed_default']) ? 'checked' : '' }} id="chkCollapseDefault">
            <label class="form-check-label small fw-normal ms-2" for="chkCollapseDefault" style="font-size: 0.8rem;">Minimiza sidebar padraun</label>
        </div>
    </div>

    <div class="row g-3 mb-4">
        @foreach($menuModules as $m)
            @php $isAct = !empty($s[$m['key']]) || !isset($s[$m['key']]); @endphp
            <div class="col-md-6">
                <div class="card h-100 rounded-4 border p-3 bg-white shadow-sm transition-all">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="d-flex align-items-center gap-3">
                            <div class="p-2 rounded-3 bg-{{ $m['color'] }} bg-opacity-10 text-{{ $m['color'] }}">
                                <i class="bi {{ $m['icon'] }} fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1">{{ $m['title'] }}</h6>
                                <p class="text-muted small mb-0" style="font-size: 0.72rem; line-height: 1.3;">{{ $m['desc'] }}</p>
                            </div>
                        </div>
                        <div class="form-check form-switch fs-4 ms-2">
                            <input class="form-check-input" type="checkbox" role="switch" name="{{ $m['key'] }}" value="1" {{ $isAct ? 'checked' : '' }}>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="border-top pt-3 d-flex justify-content-end">
        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
            <i class="bi bi-check-circle-fill me-1"></i>SAVE CHANGES (Rai Menu Sidebar)
        </button>
    </div>
</form>
