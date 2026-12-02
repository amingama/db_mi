@php
    $d = $settings['dashboard'] ?? [];
@endphp

<form action="{{ route('konfigurasaun_sistema.update') }}" method="POST">
    @csrf
    <input type="hidden" name="group" value="dashboard">
    <input type="hidden" name="tab" value="dashboard">

    <div class="row g-4">
        <div class="col-lg-8">
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-ui-checks-grid text-success me-2"></i>Ativa ka Dezativa Widgets Dashboard</h6>

            <div class="list-group rounded-4 border shadow-sm overflow-hidden mb-4">
                <!-- 1. Stats Cards -->
                <div class="list-group-item d-flex justify-content-between align-items-center p-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="p-2 bg-primary bg-opacity-10 text-primary rounded-3"><i class="bi bi-graph-up-arrow fs-5"></i></div>
                        <div>
                            <div class="fw-bold text-dark">Card Estatístika Prinsipál</div>
                            <small class="text-muted">Hatudu total funsionáriu, total karta, atividade no prezensa.</small>
                        </div>
                    </div>
                    <div class="form-check form-switch fs-4">
                        <input class="form-check-input" type="checkbox" role="switch" name="show_stats_cards" value="1" {{ !empty($d['show_stats_cards']) ? 'checked' : '' }}>
                    </div>
                </div>

                <!-- 2. Quick Actions -->
                <div class="list-group-item d-flex justify-content-between align-items-center p-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="p-2 bg-warning bg-opacity-10 text-warning rounded-3"><i class="bi bi-lightning-charge-fill fs-5"></i></div>
                        <div>
                            <div class="fw-bold text-dark">Botaun Asesu Lalais (Quick Actions)</div>
                            <small class="text-muted">Akesu diretamente ba kria agenda, halo absénsia, haruka sugestaun.</small>
                        </div>
                    </div>
                    <div class="form-check form-switch fs-4">
                        <input class="form-check-input" type="checkbox" role="switch" name="show_quick_actions" value="1" {{ !empty($d['show_quick_actions']) ? 'checked' : '' }}>
                    </div>
                </div>

                <!-- 3. Today Agenda Widget -->
                <div class="list-group-item d-flex justify-content-between align-items-center p-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="p-2 bg-danger bg-opacity-10 text-danger rounded-3"><i class="bi bi-calendar-event-fill fs-5"></i></div>
                        <div>
                            <div class="fw-bold text-dark">Widget Agenda Ministru Ohin Loron</div>
                            <small class="text-muted">Hatudu oráriu no atividade ofisiál Ministru nian ba loron ohin.</small>
                        </div>
                    </div>
                    <div class="form-check form-switch fs-4">
                        <input class="form-check-input" type="checkbox" role="switch" name="show_today_agenda" value="1" {{ !empty($d['show_today_agenda']) ? 'checked' : '' }}>
                    </div>
                </div>

                <!-- 4. Birthdays Widget -->
                <div class="list-group-item d-flex justify-content-between align-items-center p-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="p-2 bg-info bg-opacity-10 text-info rounded-3"><i class="bi bi-cake2-fill fs-5"></i></div>
                        <div>
                            <div class="fw-bold text-dark">Widget Aniversáriu Funsionáriu</div>
                            <small class="text-muted">Avizu no parabéns ba funsionáriu ne'ebé selebra aniversáriu ohin loron.</small>
                        </div>
                    </div>
                    <div class="form-check form-switch fs-4">
                        <input class="form-check-input" type="checkbox" role="switch" name="show_birthdays_widget" value="1" {{ !empty($d['show_birthdays_widget']) ? 'checked' : '' }}>
                    </div>
                </div>

                <!-- 5. Recent Notices -->
                <div class="list-group-item d-flex justify-content-between align-items-center p-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="p-2 bg-success bg-opacity-10 text-success rounded-3"><i class="bi bi-megaphone-fill fs-5"></i></div>
                        <div>
                            <div class="fw-bold text-dark">Avizu Papan Informasaun Recente</div>
                            <small class="text-muted">Lista sirkulár no komunikadu ofisiál foun husi ministériu.</small>
                        </div>
                    </div>
                    <div class="form-check form-switch fs-4">
                        <input class="form-check-input" type="checkbox" role="switch" name="show_recent_notices" value="1" {{ !empty($d['show_recent_notices']) ? 'checked' : '' }}>
                    </div>
                </div>

                <!-- 6. Recent Messages -->
                <div class="list-group-item d-flex justify-content-between align-items-center p-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="p-2 bg-primary bg-opacity-10 text-primary rounded-3"><i class="bi bi-chat-left-text-fill fs-5"></i></div>
                        <div>
                            <div class="fw-bold text-dark">Mensajen Internu Recente</div>
                            <small class="text-muted">Aprezenta komunikasaun internu ne'ebé seidauk lee.</small>
                        </div>
                    </div>
                    <div class="form-check form-switch fs-4">
                        <input class="form-check-input" type="checkbox" role="switch" name="show_recent_messages" value="1" {{ !empty($d['show_recent_messages']) ? 'checked' : '' }}>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card rounded-4 border p-4 bg-light shadow-sm">
                <h6 class="fw-bold text-dark mb-3"><i class="bi bi-arrow-repeat text-primary me-2"></i>Atualizasaun Automátiku</h6>
                <div class="mb-3">
                    <label class="form-label small fw-bold text-dark">Intervalu Atualizasaun (Segundu)</label>
                    <div class="input-group">
                        <input type="number" name="dashboard_refresh_interval" class="form-control" value="{{ $d['dashboard_refresh_interval'] ?? 60 }}" min="10" max="600">
                        <span class="input-group-text">seg</span>
                    </div>
                    <small class="text-muted">Tempu espera molok widgets atualiza dadus foun automatikamente.</small>
                </div>

                <div class="alert alert-info border-0 rounded-3 p-3 small mb-0">
                    <i class="bi bi-info-circle-fill me-1"></i>
                    Widgets sira ne'e bele ajusta tuir nesesidade institusionál la presiza reboot servidor.
                </div>
            </div>
        </div>
    </div>

    <div class="border-top pt-3 d-flex justify-content-end">
        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
            <i class="bi bi-check-circle-fill me-1"></i>SAVE CHANGES (Rai Konfigurasaun Dashboard)
        </button>
    </div>
</form>
