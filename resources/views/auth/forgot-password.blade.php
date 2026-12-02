<!DOCTYPE html>
<html lang="tet">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Haluhan Password - Ministério do Interior RDTL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100 p-3" style="background: linear-gradient(135deg, #072542 0%, #0b3c68 100%);">
    <div class="card border-0 shadow-lg rounded-4" style="max-width: 440px; width: 100%;">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="rounded-circle bg-warning bg-opacity-10 text-warning d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                    <i class="bi bi-key-fill fs-2"></i>
                </div>
                <h4 class="fw-bold text-dark mb-1">Rekupera Password</h4>
                <p class="text-muted small mb-0">Hatama ita-nia email ofisiál atu simu link reset password ho token seguru.</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success small py-2">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger small py-2">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('password.email') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label small fw-bold">Email Ofisiál</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="naran@mi.gov.tl" required autofocus>
                </div>
                <button type="submit" class="btn btn-primary w-100 fw-bold py-2 rounded-3">
                    <i class="bi bi-envelope-check-fill me-1"></i>Haruka Link Reset Password
                </button>
            </form>

            <div class="text-center mt-3">
                <a href="{{ route('login') }}" class="small text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Fila ba Login</a>
            </div>
        </div>
    </div>
</body>
</html>
