@php
    $n = $settings['notification'] ?? [];
@endphp

<form action="{{ route('konfigurasaun_sistema.update') }}" method="POST">
    @csrf
    <input type="hidden" name="group" value="notification">
    <input type="hidden" name="tab" value="notifikasaun">

    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-bell-fill text-warning me-2"></i>Eventos & Disparador Notifikasaun Automátika</h6>

            <div class="list-group rounded-4 border shadow-sm overflow-hidden mb-4">
                <div class="list-group-item d-flex justify-content-between align-items-center p-3">
                    <div>
                        <div class="fw-bold text-dark">Agenda Foun Publika</div>
                        <small class="text-muted">Haruka avizu bainhira Gabinete publika atividade foun ba Ministru.</small>
                    </div>
                    <div class="form-check form-switch fs-4">
                        <input class="form-check-input" type="checkbox" role="switch" name="notify_agenda_published" value="1" {{ !empty($n['notify_agenda_published']) ? 'checked' : '' }}>
                    </div>
                </div>

                <div class="list-group-item d-flex justify-content-between align-items-center p-3">
                    <div>
                        <div class="fw-bold text-dark">Agenda Muda Data / Oras (Rescheduled)</div>
                        <small class="text-muted">Notifika utilizadór autorizadu bainhira oráriu atividade muda.</small>
                    </div>
                    <div class="form-check form-switch fs-4">
                        <input class="form-check-input" type="checkbox" role="switch" name="notify_agenda_rescheduled" value="1" {{ !empty($n['notify_agenda_rescheduled']) ? 'checked' : '' }}>
                    </div>
                </div>

                <div class="list-group-item d-flex justify-content-between align-items-center p-3">
                    <div>
                        <div class="fw-bold text-dark">Agenda Kansela ka Adia</div>
                        <small class="text-muted">Avizu urjente bainhira atividade Ministru kansela.</small>
                    </div>
                    <div class="form-check form-switch fs-4">
                        <input class="form-check-input" type="checkbox" role="switch" name="notify_agenda_cancelled" value="1" {{ !empty($n['notify_agenda_cancelled']) ? 'checked' : '' }}>
                    </div>
                </div>

                <div class="list-group-item d-flex justify-content-between align-items-center p-3">
                    <div>
                        <div class="fw-bold text-dark">Sugestaun ka Krítika Foun Tama</div>
                        <small class="text-muted">Notifika lideransa destinatáriu kona-ba mensajen anónimu foun.</small>
                    </div>
                    <div class="form-check form-switch fs-4">
                        <input class="form-check-input" type="checkbox" role="switch" name="notify_sugestaun_received" value="1" {{ !empty($n['notify_sugestaun_received']) ? 'checked' : '' }}>
                    </div>
                </div>

                <div class="list-group-item d-flex justify-content-between align-items-center p-3">
                    <div>
                        <div class="fw-bold text-dark">Lembrete Oráriu Absénsia (Clock In/Out)</div>
                        <small class="text-muted">Avizu minutu 15 molok oráriu absénsia taka.</small>
                    </div>
                    <div class="form-check form-switch fs-4">
                        <input class="form-check-input" type="checkbox" role="switch" name="notify_attendance_alert" value="1" {{ !empty($n['notify_attendance_alert']) ? 'checked' : '' }}>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card rounded-4 border p-4 bg-light shadow-sm mb-3">
                <h6 class="fw-bold text-dark mb-3"><i class="bi bi-volume-up-fill text-primary me-2"></i>Efeitu Lian & Browser Push</h6>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <div class="fw-bold small text-dark">Lian Notifikasaun (Audio Chime)</div>
                        <small class="text-muted">Toka audio suave bainhira notifikasaun mosu.</small>
                    </div>
                    <div class="form-check form-switch fs-4">
                        <input class="form-check-input" type="checkbox" role="switch" name="notification_bell_sound" value="1" {{ !empty($n['notification_bell_sound']) ? 'checked' : '' }}>
                    </div>
                </div>

                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill mb-4" onclick="playTestChime()">
                    <i class="bi bi-play-circle me-1"></i>Teste Lian Notifikasaun
                </button>

                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                    <div>
                        <div class="fw-bold small text-dark">Browser Push Notifications</div>
                        <small class="text-muted">Permite notifikasaun desktop husi Chrome/Edge.</small>
                    </div>
                    <div class="form-check form-switch fs-4">
                        <input class="form-check-input" type="checkbox" role="switch" name="browser_push_notifications" value="1" {{ !empty($n['browser_push_notifications']) ? 'checked' : '' }}>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="border-top pt-3 d-flex justify-content-end">
        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
            <i class="bi bi-check-circle-fill me-1"></i>SAVE CHANGES (Rai Konfigurasaun Notifikasaun)
        </button>
    </div>
</form>

<script>
    function playTestChime() {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const now = ctx.currentTime;
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.type = 'sine';
            osc.frequency.setValueAtTime(587.33, now); // D5
            osc.frequency.setValueAtTime(880.00, now + 0.12); // A5
            gain.gain.setValueAtTime(0.25, now);
            gain.gain.exponentialRampToValueAtTime(0.001, now + 0.38);
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.start(now);
            osc.stop(now + 0.38);
        } catch (e) {
            alert("Audio permitidu ona iha browser.");
        }
    }
</script>
