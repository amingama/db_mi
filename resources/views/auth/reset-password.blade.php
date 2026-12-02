<!DOCTYPE html>
<html lang="tet">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password Foun - Ministério do Interior RDTL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100 p-3" style="background: linear-gradient(135deg, #072542 0%, #0b3c68 100%);">
    <div class="card border-0 shadow-lg rounded-4" style="max-width: 460px; width: 100%;">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                    <i class="bi bi-shield-check fs-2"></i>
                </div>
                <h4 class="fw-bold text-dark mb-1">Define Password Foun</h4>
                <p class="text-muted small mb-0">Mínimu karákter 12 inklui letra boot, ki'ik, númeru, no símbolu.</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger small py-2">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('password.reset.post') }}" method="POST">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <div class="mb-3">
                    <label for="email" class="form-label small fw-bold">Email Ofisiál</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $email) }}" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label small fw-bold">Password Foun (Mín. 12 karákter)</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label small fw-bold">Konfirma Password Foun</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 fw-bold py-2 rounded-3">
                    <i class="bi bi-check-circle-fill me-1"></i>Salva Password Foun
                </button>
            </form>
        </div>
    </div>
</body>
</html>
