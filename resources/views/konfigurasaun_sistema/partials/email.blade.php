@php
    $e = $settings['email'] ?? [];
@endphp

<div class="row g-4">
    <!-- SMTP Settings Form -->
    <div class="col-lg-8">
        <form action="{{ route('konfigurasaun_sistema.update') }}" method="POST">
            @csrf
            <input type="hidden" name="group" value="email">
            <input type="hidden" name="tab" value="email">

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-dark">Mail Driver</label>
                    <select name="mail_driver" class="form-select">
                        <option value="smtp" {{ ($e['mail_driver'] ?? '') == 'smtp' ? 'selected' : '' }}>SMTP (Recomendado)</option>
                        <option value="sendmail" {{ ($e['mail_driver'] ?? '') == 'sendmail' ? 'selected' : '' }}>Sendmail</option>
                        <option value="log" {{ ($e['mail_driver'] ?? '') == 'log' ? 'selected' : '' }}>Log (Dezenvolvimentu)</option>
                    </select>
                </div>

                <div class="col-md-5">
                    <label class="form-label small fw-bold text-dark">SMTP Host</label>
                    <input type="text" name="mail_host" class="form-control" value="{{ $e['mail_host'] ?? 'smtp.mailtrap.io' }}" placeholder="smtp.gmail.com">
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-bold text-dark">SMTP Port</label>
                    <input type="number" name="mail_port" class="form-control" value="{{ $e['mail_port'] ?? 2525 }}" placeholder="587">
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-bold text-dark">SMTP Username</label>
                    <input type="text" name="mail_username" class="form-control" value="{{ $e['mail_username'] ?? '' }}" placeholder="username / email">
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-bold text-dark">SMTP Password</label>
                    <input type="password" name="mail_password" class="form-control" value="{{ $e['mail_password'] ?? '' }}" placeholder="••••••••">
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-bold text-dark">Encryption</label>
                    <select name="mail_encryption" class="form-select">
                        <option value="tls" {{ ($e['mail_encryption'] ?? '') == 'tls' ? 'selected' : '' }}>TLS (Port 587)</option>
                        <option value="ssl" {{ ($e['mail_encryption'] ?? '') == 'ssl' ? 'selected' : '' }}>SSL (Port 465)</option>
                        <option value="none" {{ ($e['mail_encryption'] ?? '') == 'none' ? 'selected' : '' }}>None</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-bold text-dark">Sender Email (From)</label>
                    <input type="email" name="mail_from_address" class="form-control" value="{{ $e['mail_from_address'] ?? 'agenda.ministru@mi.gov.tl' }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-bold text-dark">Sender Name (From Name)</label>
                    <input type="text" name="mail_from_name" class="form-control" value="{{ $e['mail_from_name'] ?? 'Agenda Ministru do Interior' }}">
                </div>
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                    <i class="bi bi-check-circle-fill me-1"></i>SAVE CHANGES (Rai Konfigurasaun Email)
                </button>
            </div>
        </form>
    </div>

    <!-- Test Email Sandbox -->
    <div class="col-lg-4">
        <div class="card rounded-4 border p-4 bg-light shadow-sm">
            <h6 class="fw-bold text-dark mb-2"><i class="bi bi-send-check-fill text-success me-2"></i>Teste Haruka Email</h6>
            <p class="text-muted small mb-3">Verifika se ligasaun SMTP no autentikasaun funsiona loloos.</p>

            <form action="{{ route('konfigurasaun_sistema.test_email') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-bold text-dark">Destinatáriu Teste</label>
                    <input type="email" name="test_email" class="form-control" placeholder="ita-boot@gmail.com" value="{{ auth()->user()->email }}" required>
                </div>

                <button type="submit" class="btn btn-success rounded-pill w-100 fw-bold shadow-sm">
                    <i class="bi bi-send-fill me-1"></i>Haruka Email Teste Agora
                </button>
            </form>
        </div>
    </div>
</div>
