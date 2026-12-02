<!DOCTYPE html>
<html lang="tet">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasaun 2FA (OTP) - Ministério do Interior RDTL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100 p-3" style="background: linear-gradient(135deg, #072542 0%, #0b3c68 100%);">
    <div class="card border-0 shadow-lg rounded-4" style="max-width: 460px; width: 100%;">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                    <i class="bi bi-shield-lock-fill fs-2"></i>
                </div>
                <h4 class="fw-bold text-dark mb-1">Verifikasaun 2FA / MFA</h4>
                <p class="text-muted small mb-0">
                    Hatama kódigu OTP díjitu 6 ne'ebé haruka ba ita-nia email ofisiál
                    @if(session('mfa_target_email'))
                        (<strong class="text-dark">{{ session('mfa_target_email') }}</strong>).
                    @else
                        .
                    @endif
                </p>
            </div>

            @if(app()->environment('local', 'testing') && session('mfa_dev_otp'))
                <div class="alert alert-warning border border-warning rounded-3 small py-2 px-3 mb-3">
                    <div class="fw-bold text-dark mb-1">
                        <i class="bi bi-info-circle-fill text-warning me-1"></i>Modu Lokál / Dezenvolvimentu (SMTP seidauk ativu)
                    </div>
                    <div>
                        Email SMTP seidauk konfiguradu iha servidór lokál. Uza kódigu OTP tuir mai (válidu minutu 10):
                        <span class="badge bg-dark font-monospace fs-6 ms-1">{{ session('mfa_dev_otp') }}</span>
                    </div>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info small py-2">{{ session('info') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger small py-2">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('mfa.verify.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="otp_code" class="form-label small fw-bold">Kódigu OTP (Díjitu 6)</label>
                    <input type="text" id="otp_code" name="otp_code" class="form-control form-control-lg text-center font-monospace fw-bold" maxlength="6" pattern="\d{6}" placeholder="000000" required autofocus>
                </div>
                <button type="submit" class="btn btn-primary w-100 fw-bold py-2 rounded-3 mb-2">
                    <i class="bi bi-check-circle-fill me-1"></i>Verifika & Tama
                </button>
            </form>

            <form action="{{ route('mfa.resend') }}" method="POST" class="mt-2">
                @csrf
                <button type="submit" class="btn btn-outline-secondary btn-sm w-100 rounded-3">
                    <i class="bi bi-arrow-repeat me-1"></i>Haruka Fali Kódigu OTP
                </button>
            </form>

            <div class="text-center mt-3">
                <a href="{{ route('login') }}" class="small text-decoration-none text-muted">Fila ba Login</a>
            </div>
        </div>
    </div>
</body>
</html>
