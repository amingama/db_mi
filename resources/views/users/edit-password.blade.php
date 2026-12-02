@extends('layouts.app')

@section('title', 'Hadi\'a Password & Foto Perfil')
@section('page_title', 'Definisaun Konta & Seguransa')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
            <div class="card-header bg-primary text-white p-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="position-relative">
                        <img id="avatarPreview" src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="rounded-circle shadow border border-3 border-white object-fit-cover" style="width: 72px; height: 72px;" onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=fed100&color=000&size=128&bold=true';">
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1 text-white">{{ auth()->user()->name }}</h5>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge rounded-pill role-badge-{{ auth()->user()->role }}">
                                <i class="bi bi-shield-check me-1"></i>{{ auth()->user()->role_label }}
                            </span>
                            <span class="small text-white-50"><i class="bi bi-envelope me-1"></i>{{ auth()->user()->email }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body p-4 bg-white">
                @if (session('status'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm d-flex align-items-center mb-4" role="alert">
                        <i class="bi bi-check-circle-fill fs-4 me-2"></i>
                        <div>{{ session('status') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm mb-4">
                        <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i>Favor verifika erru tuir mai ne'e:</div>
                        <ul class="mb-0 ps-3 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('password.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Seccao 1: Foto Perfil -->
                    <div class="p-3 mb-4 rounded-3 border bg-light">
                        <div class="fw-bold text-dark text-uppercase small mb-2 d-flex align-items-center">
                            <i class="bi bi-image text-primary me-2 fs-5"></i>1. Foto Perfil (Avatar Konta)
                        </div>
                        <p class="small text-muted mb-3">Ita-boot bele troka ka upload foto perfil foun ne'ebé sei mosu iha barra leten (top navbar) no sistema laran.</p>

                        <div class="row align-items-center g-3">
                            <div class="col-auto text-center">
                                <img id="avatarPreviewForm" src="{{ auth()->user()->avatar_url }}" alt="Preview" class="rounded-circle shadow-sm border border-2 border-primary object-fit-cover" style="width: 80px; height: 80px;">
                            </div>
                            <div class="col">
                                <label for="avatarInput" class="form-label small fw-bold mb-1">Hili Arquivu Foto Foun</label>
                                <input type="file" class="form-control @error('avatar') is-invalid @enderror" id="avatarInput" name="avatar" accept="image/jpeg,image/png,image/jpg,image/webp" onchange="previewAvatarImage(this);">
                                <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">Formatu: JPG, PNG, WEBP (Medida másimu 3MB).</small>
                                @error('avatar')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Seccao 2: Troka Password -->
                    <div class="p-3 mb-4 rounded-3 border bg-light">
                        <div class="fw-bold text-dark text-uppercase small mb-2 d-flex align-items-center">
                            <i class="bi bi-key-fill text-warning me-2 fs-5"></i>2. Troka Password (Seguransa Konta)
                        </div>
                        <p class="small text-muted mb-3">Preenxe kualker password foun se ita-boot hakarak troka. Se la troka password, husik mamuk de'it field sira-ne'e.</p>

                        <div class="mb-3">
                            <label for="current_password" class="form-label small fw-bold">Password Atual <span class="text-muted fw-normal">(Presiza se troka password)</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="bi bi-lock-fill text-muted"></i></span>
                                <input type="password" class="form-control @error('current_password') is-invalid @enderror" id="current_password" name="current_password" placeholder="••••••••">
                            </div>
                            @error('current_password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label small fw-bold">Password Foun</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="bi bi-shield-lock-fill text-primary"></i></span>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Mínimu karákter 12 (letra boot, ki'ik, númeru, símbolu)">
                            </div>
                            @error('password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-1">
                            <label for="password_confirmation" class="form-label small fw-bold">Konfirma Password Foun</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="bi bi-shield-check text-success"></i></span>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Repete password foun">
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-2">
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Fila ba Painél
                        </a>
                        <button type="submit" class="btn btn-primary px-4 shadow-sm">
                            <i class="bi bi-check-circle-fill me-1"></i>Rai Mudansa
                        </button>
                    </div>
                </form>

                <!-- Seccao 3: Two-Factor Authentication (2FA / MFA) -->
                <div class="p-3 mt-4 rounded-3 border bg-light d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <div class="fw-bold text-dark text-uppercase small d-flex align-items-center">
                            <i class="bi bi-shield-lock-fill text-danger me-2 fs-5"></i>3. Autentikasaun Fatór-Rua (2FA / MFA)
                        </div>
                        <small class="text-muted">
                            Status:
                            @if(auth()->user()->two_factor_enabled)
                                <span class="badge bg-success">Ativu (Email OTP)</span>
                            @else
                                <span class="badge bg-secondary">Inativu</span>
                            @endif
                        </small>
                    </div>
                    <form method="POST" action="{{ route('user.two_factor.toggle') }}">
                        @csrf
                        <button type="submit" class="btn btn-sm {{ auth()->user()->two_factor_enabled ? 'btn-outline-danger' : 'btn-success' }} rounded-pill px-3 fw-semibold">
                            <i class="bi {{ auth()->user()->two_factor_enabled ? 'bi-shield-x' : 'bi-shield-check' }} me-1"></i>
                            {{ auth()->user()->two_factor_enabled ? 'Dezativa 2FA' : 'Ativa 2FA (OTP)' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function previewAvatarImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var p1 = document.getElementById('avatarPreview');
            var p2 = document.getElementById('avatarPreviewForm');
            if (p1) p1.src = e.target.result;
            if (p2) p2.src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
