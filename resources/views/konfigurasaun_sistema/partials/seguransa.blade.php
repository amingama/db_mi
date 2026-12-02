@php
    $sec = $settings['security'] ?? [];
@endphp

<form action="{{ route('konfigurasaun_sistema.update') }}" method="POST">
    @csrf
    <input type="hidden" name="group" value="security">
    <input type="hidden" name="tab" value="seguransa">

    <div class="row g-4 mb-4">
        <!-- Session & Lockout Policies -->
        <div class="col-lg-6">
            <div class="card h-100 rounded-4 border p-4 bg-white shadow-sm">
                <h6 class="fw-bold text-dark mb-3"><i class="bi bi-hourglass-bottom text-warning me-2"></i>Polítika Sesaun & Bloqueiu</h6>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-dark">Durasaun Sesaun Utilizadór (Minutu)</label>
                    <div class="input-group">
                        <input type="number" name="session_lifetime_minutes" class="form-control" value="{{ $sec['session_lifetime_minutes'] ?? 120 }}" min="15" max="1440">
                        <span class="input-group-text">min</span>
                    </div>
                    <small class="text-muted">Bainhira utilizadór inativu liu minutu hirak ne'e, sistema halo logout automátiku.</small>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-dark">Límite Tentativa Login Falla</label>
                    <div class="input-group">
                        <input type="number" name="max_login_attempts" class="form-control" value="{{ $sec['max_login_attempts'] ?? 5 }}" min="3" max="20">
                        <span class="input-group-text">tentativa</span>
                    </div>
                    <small class="text-muted">Númeru másimu tentativa sala molok blokeia temporariamente.</small>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-dark">Durasaun Blokeiu Login (Minutu)</label>
                    <div class="input-group">
                        <input type="number" name="lockout_minutes" class="form-control" value="{{ $sec['lockout_minutes'] ?? 15 }}" min="1" max="120">
                        <span class="input-group-text">min</span>
                    </div>
                    <small class="text-muted">Tempu espera ba utilizadór ne'ebé tenta liu límite.</small>
                </div>
            </div>
        </div>

        <!-- Password & SSL Policies -->
        <div class="col-lg-6">
            <div class="card h-100 rounded-4 border p-4 bg-white shadow-sm">
                <h6 class="fw-bold text-dark mb-3"><i class="bi bi-key-fill text-danger me-2"></i>Polítika Password & Enkripsaun</h6>

                <div class="mb-4">
                    <label class="form-label small fw-bold text-dark">Komprimentu Mínimu Password</label>
                    <div class="input-group">
                        <input type="number" name="password_min_length" class="form-control" value="{{ max(12, (int)($sec['password_min_length'] ?? 12)) }}" min="12" max="64">
                        <span class="input-group-text">karákter</span>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center p-3 rounded-3 bg-light border mb-3">
                    <div>
                        <div class="fw-bold small text-dark">Ezije Karákter Espesiál</div>
                        <small class="text-muted">Password tenke inklui números ka símbolu (@, #, $, etc.).</small>
                    </div>
                    <div class="form-check form-switch fs-4">
                        <input class="form-check-input" type="checkbox" role="switch" name="require_special_character" value="1" {{ !empty($sec['require_special_character']) ? 'checked' : '' }}>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center p-3 rounded-3 bg-light border">
                    <div>
                        <div class="fw-bold small text-dark">Obriga HTTPS (SSL Redirect)</div>
                        <small class="text-muted">Rediresiona trafego HTTP hotu ba ligasaun seguru HTTPS.</small>
                    </div>
                    <div class="form-check form-switch fs-4">
                        <input class="form-check-input" type="checkbox" role="switch" name="force_ssl_redirect" value="1" {{ !empty($sec['force_ssl_redirect']) ? 'checked' : '' }}>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="border-top pt-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <a href="{{ route('security_center.index') }}" class="btn btn-outline-danger rounded-pill px-4 fw-bold">
            <i class="bi bi-shield-lock-fill me-1"></i>Loke SYSTEM SECURITY CENTER
        </a>
        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
            <i class="bi bi-check-circle-fill me-1"></i>SAVE CHANGES (Rai Konfigurasaun Seguransa)
        </button>
    </div>
</form>
