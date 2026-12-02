<!DOCTYPE html>
<html lang="tet">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asezu ba Sistema - Ministério do Interior RDTL</title>
    <!-- Fonts: Inter / Plus Jakarta Sans & Serif -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@700;800;900&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --primary-navy: #07223d;
            --primary-dark: #041424;
            --accent-gold: #fed100;
            --accent-red: #c8102e;
            --input-border: #d0d7de;
            --input-focus: #10b981;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            min-height: 100vh;
            background-color: #0b1f36;
            overflow-x: hidden;
        }

        .login-wrapper {
            min-height: 100vh;
            display: flex;
            position: relative;
        }

        /* -------------------------------------------------------------
           LEFT HERO SIDE (Panorama Awan & Ministério do Interior Branding)
           ------------------------------------------------------------- */
        .hero-section {
            flex: 1.35;
            background: linear-gradient(135deg, rgba(4, 20, 36, 0.76) 0%, rgba(7, 34, 62, 0.62) 50%, rgba(11, 48, 86, 0.52) 100%),
                        url("{{ asset('images/panorama_awan.jpg') }}") no-repeat center center;
            background-size: cover;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 48px 56px 40px 56px;
            color: #ffffff;
            overflow: hidden;
        }

        /* Top Government Header */
        .hero-top {
            display: flex;
            align-items: center;
            gap: 18px;
            z-index: 2;
        }

        .hero-logo-badge {
            width: 88px;
            height: 88px;
            background: #ffffff;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 4px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.4);
            border: 2.5px solid rgba(254, 209, 0, 0.95);
            flex-shrink: 0;
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .hero-logo-badge:hover {
            transform: scale(1.04);
        }

        .hero-logo-badge img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .hero-gov-text {
            font-size: 0.88rem;
            letter-spacing: 1.4px;
            font-weight: 800;
            line-height: 1.4;
            text-transform: uppercase;
            color: #ffffff;
            text-shadow: 0 2px 6px rgba(0,0,0,0.5);
        }

        .hero-gov-sub {
            color: #fed100;
            font-size: 0.8rem;
            letter-spacing: 1.2px;
            font-weight: 800;
            text-shadow: 0 2px 4px rgba(0,0,0,0.4);
        }

        /* Main Center Title */
        .hero-middle {
            margin: auto 0;
            padding: 36px 0;
            z-index: 2;
        }

        .hero-dept-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(254, 209, 0, 0.18);
            border: 1px solid rgba(254, 209, 0, 0.45);
            color: #fed100;
            padding: 5px 14px;
            border-radius: 20px;
            font-size: 0.74rem;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 16px;
            backdrop-filter: blur(4px);
        }

        .hero-main-title {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: clamp(2.4rem, 4.4vw, 4rem);
            font-weight: 900;
            line-height: 1.1;
            letter-spacing: 1px;
            color: #ffffff;
            text-shadow: 0 4px 16px rgba(0, 0, 0, 0.55);
            text-transform: uppercase;
            margin-bottom: 22px;
            max-width: 760px;
        }

        .hero-motto {
            font-size: 1.1rem;
            font-weight: 800;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
            letter-spacing: 0.6px;
            text-shadow: 0 2px 8px rgba(0,0,0,0.4);
        }

        .motto-gold {
            color: #fed100;
        }

        .motto-white {
            color: #ffffff;
        }

        .hero-motto .bullet {
            color: #fed100;
            font-size: 1.3rem;
            line-height: 1;
        }

        .hero-submotto {
            font-size: 0.88rem;
            color: rgba(255, 255, 255, 0.85);
            font-weight: 600;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            margin-top: 8px;
        }

        .hero-submotto .bullet-sm {
            color: rgba(254, 209, 0, 0.7);
        }

        /* Bottom Pill Badge */
        .hero-bottom {
            z-index: 2;
            padding-bottom: 10px;
        }

        .platform-badge-box {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: rgba(7, 26, 48, 0.72);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(254, 209, 0, 0.35);
            padding: 10px 18px;
            border-radius: 14px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        }

        .platform-badge-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #fed100 0%, #d97706 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #07223d;
            font-size: 1.35rem;
            box-shadow: 0 3px 8px rgba(217, 119, 6, 0.4);
        }

        .platform-badge-text .tag {
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 1.3px;
            color: #fed100;
            font-weight: 800;
            display: block;
        }

        .platform-badge-text .system-name {
            font-size: 0.9rem;
            font-weight: 700;
            color: #ffffff;
        }

        /* Flag Stripe Accent at very bottom */
        .hero-flag-stripe {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 6px;
            background: linear-gradient(to right, #059669 0%, #059669 35%, #f59e0b 35%, #f59e0b 65%, #dc2626 65%, #dc2626 100%);
            z-index: 5;
        }

        /* -------------------------------------------------------------
           RIGHT FORM SIDE (Soft Sky Atmosphere & Floating Card)
           ------------------------------------------------------------- */
        .form-section {
            flex: 0.95;
            min-width: 430px;
            background: linear-gradient(135deg, rgba(248, 250, 252, 0.94) 0%, rgba(241, 245, 249, 0.96) 60%, rgba(226, 232, 240, 0.95) 100%),
                        url("{{ asset('images/panorama_awan.jpg') }}") no-repeat right center;
            background-size: cover;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 32px 48px;
            position: relative;
        }

        /* Top Bar: Language Dropdown */
        .form-top-bar {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 20px;
        }

        .lang-pill {
            background: #0f2c4c;
            color: #ffffff;
            font-size: 0.78rem;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 20px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            transition: all 0.2s;
        }
        .lang-pill:hover {
            color: #fed100;
            background: #07223d;
        }

        /* Centered Floating Card */
        .login-card-container {
            margin: auto 0;
            display: flex;
            justify-content: center;
            width: 100%;
        }

        .auth-card {
            background: #ffffff;
            border-radius: 24px;
            padding: 36px 36px 30px 36px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 24px 50px rgba(15, 23, 42, 0.12), 0 2px 6px rgba(0,0,0,0.04);
            border: 1px solid rgba(226, 232, 240, 0.9);
            position: relative;
        }

        .auth-card-header {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 18px;
            padding-bottom: 14px;
            border-bottom: 1px solid #f1f5f9;
        }

        .auth-card-logo {
            width: 58px;
            height: 58px;
            background: #ffffff;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            border: 1.5px solid rgba(254, 209, 0, 0.8);
            flex-shrink: 0;
        }

        .auth-card-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .auth-tag {
            color: #b45309;
            font-size: 0.68rem;
            font-weight: 800;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            display: block;
            margin-bottom: 2px;
        }

        .auth-card-title {
            font-size: 1.12rem;
            font-weight: 800;
            color: #0b1f36;
            margin: 0;
            line-height: 1.2;
        }

        .auth-title {
            font-size: 1.65rem;
            font-weight: 800;
            color: #0b1f36;
            margin-bottom: 4px;
            letter-spacing: -0.4px;
        }

        .auth-subtitle {
            font-size: 0.84rem;
            color: #64748b;
            margin-bottom: 24px;
            line-height: 1.45;
        }

        /* Form Inputs */
        .form-label-custom {
            font-size: 0.82rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .form-label-custom i {
            color: #10b981;
            font-size: 0.95rem;
        }

        .input-group-custom {
            position: relative;
            margin-bottom: 18px;
        }

        .form-control-custom {
            width: 100%;
            height: 48px;
            padding: 10px 16px;
            border-radius: 12px;
            border: 1.5px solid #d1d5db;
            background: #ffffff;
            font-size: 0.9rem;
            color: #1e293b;
            transition: all 0.2s ease;
        }

        .form-control-custom:focus {
            border-color: #10b981;
            outline: none;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.18);
        }

        .form-control-custom::placeholder {
            color: #9ca3af;
            font-size: 0.85rem;
        }

        .password-toggle-btn {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #94a3b8;
            cursor: pointer;
            padding: 4px;
            font-size: 1.1rem;
        }

        .password-toggle-btn:hover {
            color: #475569;
        }

        /* Submit Button */
        .btn-submit-login {
            width: 100%;
            height: 48px;
            background: #082846;
            color: #ffffff;
            border: none;
            border-radius: 12px;
            font-size: 0.94rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 4px 12px rgba(8, 40, 70, 0.2);
            margin-top: 6px;
            margin-bottom: 16px;
        }

        .btn-submit-login:hover {
            background: #04172a;
            color: #fed100;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(8, 40, 70, 0.3);
        }

        /* Green Security Notice Pill Box */
        .security-notice-box {
            background: #ecfdf5;
            border: 1px solid #d1fae5;
            border-radius: 12px;
            padding: 10px 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.74rem;
            color: #065f46;
            line-height: 1.4;
            margin-bottom: 12px;
        }

        .security-notice-box i {
            color: #10b981;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        /* Card Bottom Copyright */
        .card-copyright {
            text-align: center;
            font-size: 0.72rem;
            color: #94a3b8;
            margin-top: 10px;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .login-wrapper {
                flex-direction: column;
            }
            .hero-section {
                padding: 36px 28px;
                min-height: 380px;
            }
            .hero-main-title {
                font-size: 2.2rem;
            }
            .form-section {
                min-width: 100%;
                padding: 28px 16px;
            }
            .auth-card {
                padding: 28px 22px;
                box-shadow: none;
            }
        }
    </style>
</head>
<body>

    <div class="login-wrapper">

        <!-- ============================================================ -->
        <!-- LEFT HERO SECTION (PANORAMA AWAN & MINISTÉRIO DO INTERIOR)   -->
        <!-- ============================================================ -->
        <div class="hero-section">
            
            <!-- Top Header: Logo & Country Title -->
            <div class="hero-top">
                <div class="hero-logo-badge">
                    <img src="{{ asset('images/logo_mi.jpg') }}" alt="Logo Ministério do Interior">
                </div>
                <div>
                    <div class="hero-gov-text">REPÚBLIKA DEMOKRÁTIKA TIMOR-LESTE</div>
                    <div class="hero-gov-sub">IX GOVERNU KONSTITUSIONÁL</div>
                </div>
            </div>

            <!-- Middle: Main Institutional Title -->
            <div class="hero-middle">
                <div class="hero-dept-badge">
                    <i class="bi bi-shield-fill-check me-1"></i>SISTEMA OFISIÁL RDTL
                </div>
                <h1 class="hero-main-title">
                    MINISTÉRIO<br>
                    DO INTERIOR
                </h1>
                <div class="hero-motto">
                    <span class="motto-gold">Unidade</span>
                    <span class="bullet">&bull;</span>
                    <span class="motto-white">Acção</span>
                    <span class="bullet">&bull;</span>
                    <span class="motto-gold">Progresso</span>
                </div>
                <div class="hero-submotto">
                    <span>Seguransa Nasionál</span>
                    <span class="bullet-sm">&bull;</span>
                    <span>Órden Públika</span>
                    <span class="bullet-sm">&bull;</span>
                    <span>Soberania do Estadu</span>
                </div>
            </div>

            <!-- Bottom: Official Platform Badge -->
            <div class="hero-bottom">
                <div class="platform-badge-box">
                    <div class="platform-badge-icon">
                        <i class="bi bi-shield-shaded"></i>
                    </div>
                    <div class="platform-badge-text">
                        <span class="tag">PLATAFORMA OFISIÁL</span>
                        <span class="system-name">Sistema Integradu Ministério do Interior (DB_MI)</span>
                    </div>
                </div>
            </div>

            <!-- Bottom Flag Accent Stripe -->
            <div class="hero-flag-stripe"></div>
        </div>

        <!-- ============================================================ -->
        <!-- RIGHT FORM SECTION (LOGIN CARD)                             -->
        <!-- ============================================================ -->
        <div class="form-section">
            
            <!-- Top Bar: Language Indicator -->
            <div class="form-top-bar">
                <div class="dropdown">
                    <button class="btn btn-sm lang-pill dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-globe"></i> <span>TET</span> <span>Tetun</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li><a class="dropdown-item active" href="#">Tetun (TET)</a></li>
                        <li><a class="dropdown-item" href="#">Português (PT)</a></li>
                        <li><a class="dropdown-item" href="#">English (EN)</a></li>
                    </ul>
                </div>
            </div>

            <!-- Centered Auth Card -->
            <div class="login-card-container">
                <div class="auth-card">
                    
                    <!-- Header with Official Logo & Ministry Name -->
                    <div class="auth-card-header">
                        <div class="auth-card-logo">
                            <img src="{{ asset('images/logo_mi.jpg') }}" alt="Logo MI">
                        </div>
                        <div>
                            <span class="auth-tag">ASESU SEGURU &bull; MI</span>
                            <h5 class="auth-card-title">Ministério do Interior</h5>
                            <small class="text-muted" style="font-size: 0.75rem;">Sistema Baze de Dadus Integradu</small>
                        </div>
                    </div>

                    <!-- Header Titles -->
                    <h2 class="auth-title">Bemvindu fila fali</h2>
                    <p class="auth-subtitle">
                        Tama ho ita-nia username ka email no password atu kontinua.
                    </p>

                    <!-- Flash Message Errors -->
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show border-0 rounded-3 py-2 px-3 small mb-3" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
                            <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show border-0 rounded-3 py-2 px-3 small mb-3" role="alert">
                            <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                            <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Login Form -->
                    <form action="{{ route('login.post') }}" method="POST">
                        @csrf

                        <!-- Username / Email Field -->
                        <div class="mb-3">
                            <label for="login" class="form-label-custom">
                                <i class="bi bi-person-fill"></i> Username or email
                            </label>
                            <input type="text" 
                                   class="form-control-custom @error('login') border-danger @enderror" 
                                   id="login" 
                                   name="login" 
                                   value="{{ old('login') }}" 
                                   placeholder="Hakerek username ka email" 
                                   required 
                                   autofocus>
                            @error('login')
                                <div class="text-danger small mt-1" style="font-size: 0.74rem;">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Password Field -->
                        <div class="mb-3">
                            <label for="password" class="form-label-custom">
                                <i class="bi bi-lock-fill"></i> Password
                            </label>
                            <div class="input-group-custom">
                                <input type="password" 
                                       class="form-control-custom @error('password') border-danger @enderror" 
                                       id="password" 
                                       name="password" 
                                       placeholder="Hakerek password" 
                                       required>
                                <button type="button" class="password-toggle-btn" onclick="togglePasswordVisibility()" title="Hatudu/Subar Password">
                                    <i class="bi bi-eye" id="toggleIcon"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="text-danger small mt-1" style="font-size: 0.74rem;">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn-submit-login">
                            <span>Tama ba Sistema</span>
                            <i class="bi bi-arrow-right"></i>
                        </button>

                        <div class="text-end mt-2">
                            <a href="{{ route('password.request') }}" class="small text-decoration-none text-primary fw-semibold">
                                <i class="bi bi-key me-1"></i>Haluhan Password?
                            </a>
                        </div>
                    </form>

                    <!-- Green Security Notice Box -->
                    <div class="security-notice-box">
                        <i class="bi bi-shield-check"></i>
                        <span>Ligasaun seguru no atividade asesu rejistadu ba auditoria.</span>
                    </div>

                    <!-- Copyright in Card -->
                    <div class="card-copyright">
                        &copy; 2026 Ministério do Interior (MI) &bull; Dili, Timor-Leste
                    </div>

                </div>
            </div>

            <!-- Empty bottom spacer for balance -->
            <div style="height: 10px;"></div>
        </div>

    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePasswordVisibility() {
            const pwdInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            if (pwdInput.type === 'password') {
                pwdInput.type = 'text';
                toggleIcon.classList.remove('bi-eye');
                toggleIcon.classList.add('bi-eye-slash');
            } else {
                pwdInput.type = 'password';
                toggleIcon.classList.remove('bi-eye-slash');
                toggleIcon.classList.add('bi-eye');
            }
        }
    </script>
</body>
</html>
