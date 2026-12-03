<!DOCTYPE html>
<html lang="tet">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $sysAppName = \App\Models\SystemSetting::get('app_name', 'AGENDA MINISTRU DO INTERIOR');
        $sysInstName = \App\Models\SystemSetting::get('institution_name', 'MINISTÉRIO DO INTERIOR');
        $sysSystemName = \App\Models\SystemSetting::get('system_name', 'Sistema DB_MI');
        $sysPrimaryColor = \App\Models\SystemSetting::get('primary_color', '#0b3c68');
        $sysSecondaryColor = \App\Models\SystemSetting::get('secondary_color', '#072542');
        $sysAccentColor = \App\Models\SystemSetting::get('accent_color', '#fed100');
        $sysDangerColor = \App\Models\SystemSetting::get('danger_color', '#c8102e');
        $sysLogoSidebar = \App\Models\SystemSetting::get('logo_sidebar', 'images/logo_mi.jpg');
        $sysLogoWidth = \App\Models\SystemSetting::get('logo_width', 50);
        $sysLogoHeight = \App\Models\SystemSetting::get('logo_height', 50);
        $sysFavicon = \App\Models\SystemSetting::get('favicon', 'images/logo_rdtl.png');
        $sysCopyright = \App\Models\SystemSetting::get('copyright_text', 'Ministério do Interior - República Democrática de Timor-Leste. Direitu hotu reservadu.');
        $sysFooterText = \App\Models\SystemSetting::get('footer_text', 'Base de Dadus Rekursus Umanus | DNRH');
        $sysVersion = \App\Models\SystemSetting::get('system_version', '2.5 (Laravel 12)');
    @endphp
    <title>@yield('title', $sysSystemName) - {{ $sysInstName }} RDTL</title>
    <link rel="icon" type="image/png" href="{{ asset($sysFavicon) }}">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <!-- Leaflet.js CSS & JS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    @yield('styles')
    @stack('styles')

    <style>
        :root {
            --rdtl-red: {{ $sysDangerColor }};
            --rdtl-yellow: {{ $sysAccentColor }};
            --rdtl-black: #111111;
            --primary-blue: {{ $sysPrimaryColor }};
            --primary-dark: {{ $sysSecondaryColor }};
            --sidebar-width: 260px;
        }

        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: #f4f6f9;
            color: #333;
        }

        /* Sidebar */
        #sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            max-height: 100vh;
            background: linear-gradient(180deg, var(--primary-dark) 0%, var(--primary-blue) 100%);
            color: #fff;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            transition: all 0.3s;
            box-shadow: 2px 0 8px rgba(0,0,0,0.15);
            overflow-y: auto;
            overflow-x: hidden;
            scrollbar-width: thin;
            scrollbar-color: rgba(254, 209, 0, 0.45) rgba(0, 0, 0, 0.2);
        }

        /* Custom Scrollbar for Sidebar */
        #sidebar::-webkit-scrollbar {
            width: 6px;
        }

        #sidebar::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.2);
        }

        #sidebar::-webkit-scrollbar-thumb {
            background: rgba(254, 209, 0, 0.45);
            border-radius: 4px;
        }

        #sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(254, 209, 0, 0.85);
        }

        #sidebar .brand {
            padding: 20px 18px;
            background: rgba(11, 60, 104, 0.96);
            backdrop-filter: blur(6px);
            border-bottom: 2px solid var(--rdtl-yellow);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        #sidebar .nav-link {
            color: #d1e2f3;
            padding: 12px 20px;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            border-radius: 6px;
            margin: 4px 10px;
            transition: all 0.2s ease;
        }

        #sidebar .nav-link i {
            font-size: 1.2rem;
            margin-right: 12px;
            width: 24px;
            text-align: center;
        }

        #sidebar .nav-link:hover, #sidebar .nav-link.active {
            color: #fff;
            background-color: rgba(254, 209, 0, 0.2);
            border-left: 4px solid var(--rdtl-yellow);
            font-weight: 600;
        }

        /* Enforce strictly vertical stacking for all sub-menus and dropdowns */
        #sidebar .nav.flex-column {
            flex-direction: column !important;
            flex-wrap: nowrap !important;
        }

        #sidebar .collapse ul.nav {
            flex-direction: column !important;
            flex-wrap: nowrap !important;
            display: flex !important;
            width: 100% !important;
            max-height: none !important;
            overflow: visible !important;
        }

        #sidebar .collapse ul.nav li.nav-item {
            width: 100% !important;
            display: block !important;
            float: none !important;
            flex: 0 0 100% !important;
            max-width: 100% !important;
        }

        #sidebar .collapse ul.nav li.nav-item a.nav-link {
            display: flex !important;
            width: 100% !important;
            text-align: left !important;
            white-space: normal !important;
            word-break: break-word !important;
            padding: 8px 12px !important;
            margin: 2px 0 !important;
        }

        /* Content */
        #content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: all 0.3s;
        }

        /* Top Navbar */
        .top-navbar {
            background-color: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.06);
            padding: 12px 25px;
            position: sticky;
            top: 0;
            z-index: 900;
        }

        .role-badge-superadmin {
            background-color: #dc3545;
            color: white;
        }

        .role-badge-admin {
            background-color: #0d6efd;
            color: white;
        }

        .role-badge-user {
            background-color: #198754;
            color: white;
        }

        .card-stat {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .card-stat:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }

        .card-stat .icon-box {
            width: 52px;
            height: 52px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
        }

        .flag-stripe {
            height: 4px;
            background: linear-gradient(to right, #000 0%, #fed100 30%, #c8102e 70%);
        }

        @media (max-width: 992px) {
            #sidebar {
                margin-left: -260px;
            }
            #sidebar.active {
                margin-left: 0;
            }
            #content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

    <div class="flag-stripe fixed-top" style="z-index: 1050;"></div>

    <!-- Sidebar -->
    <nav id="sidebar">
        <div class="brand d-flex align-items-center">
            @php
                $sideLogoResolved = (!empty($sysLogoSidebar) && file_exists(public_path($sysLogoSidebar))) ? asset($sysLogoSidebar) : asset('images/logo_mi.jpg');
            @endphp
            <img src="{{ $sideLogoResolved }}" alt="Logo MI" class="me-2" style="width: {{ $sysLogoWidth }}px; height: {{ $sysLogoHeight }}px; object-fit: contain; background: white; border-radius: 12px; padding: 2px; box-shadow: 0 2px 6px rgba(0,0,0,0.3); border: 1.5px solid var(--rdtl-yellow);">
            <div>
                <h6 class="mb-0 fw-bold text-white tracking-wide" style="font-size: 0.95rem;">{{ $sysInstName }}</h6>
                <small class="text-warning" style="font-size: 0.72rem;">{{ $sysAppName }}</small>
            </div>
        </div>

        <div class="p-2 pt-3">
            <div class="px-3 pb-2 text-uppercase text-white-50 small fw-bold" style="font-size: 0.72rem; letter-spacing: 0.8px;">Menu Prinsipál</div>
            <ul class="nav flex-column mb-3">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="bi bi-speedometer2"></i>
                        <span>Painél Prinsipál</span>
                    </a>
                </li>
                @if(auth()->user()->isUser())
                    @php $myRec = auth()->user()->getFuncionarioRecord(); @endphp
                    @if($myRec)
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('funcionarios/' . $myRec->id) || request()->is('funcionarios/detallu/' . $myRec->id) ? 'active' : '' }}" href="{{ route('funcionarios.show', $myRec->id) }}">
                            <i class="bi bi-person-badge-fill"></i>
                            <span>Ha'u-nia Perfil</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('relatorios.ficha', $myRec->id) }}" target="_blank">
                            <i class="bi bi-file-earmark-pdf-fill"></i>
                            <span>Ficha Biográfica (PDF)</span>
                        </a>
                    </li>
                    @endif
                @else
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('funcionarios.index') || request()->routeIs('funcionarios.show') ? 'active' : '' }}" href="{{ route('funcionarios.index') }}">
                        <i class="bi bi-people-fill"></i>
                        <span>Dadus Funsionáriu</span>
                    </a>
                </li>
                @if(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('funcionarios.create') ? 'active' : '' }}" href="{{ route('funcionarios.create') }}">
                        <i class="bi bi-person-plus-fill"></i>
                        <span>Rejistu Foun</span>
                    </a>
                </li>
                @endif
                @endif

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('relatorios.*') ? 'active' : '' }}" href="{{ route('relatorios.index') }}">
                        <i class="bi bi-file-earmark-bar-graph-fill"></i>
                        <span>Relatóriu & Esporta</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('id_card.*') ? 'active' : '' }}" href="{{ route('id_card.index') }}">
                        <i class="bi bi-person-vcard-fill text-warning"></i>
                        <span>ID Card Funsionáriu</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('kontratu.*') ? 'active' : '' }}" href="{{ route('kontratu.index') }}">
                        <i class="bi bi-file-earmark-text-fill text-warning"></i>
                        <span>Kontratu Funsionáriu</span>
                    </a>
                </li>

                <!-- Menu MAPA FÉRIAS -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('ferias.*') ? 'active' : '' }}" data-bs-toggle="collapse" href="#menuMapaFerias" role="button" aria-expanded="{{ request()->routeIs('ferias.*') ? 'true' : 'false' }}">
                        <i class="bi bi-calendar-heart-fill text-warning"></i>
                        <span>MAPA FÉRIAS</span>
                        <i class="bi bi-chevron-down ms-auto small"></i>
                    </a>
                    <div class="collapse {{ request()->routeIs('ferias.*') ? 'show' : '' }}" id="menuMapaFerias">
                        <ul class="nav flex-column flex-nowrap ms-3 ps-2 border-start border-white-25 small w-100" style="font-size: 0.84rem;">
                            <li class="nav-item w-100">
                                <a class="nav-link py-1 {{ request()->routeIs('ferias.index') || request()->routeIs('ferias.show') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('ferias.index') }}">
                                    <i class="bi bi-table me-2 text-warning"></i>Mapa Férias
                                </a>
                            </li>
                            <li class="nav-item w-100">
                                <a class="nav-link py-1 {{ request()->routeIs('ferias.relatoriu*') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('ferias.relatoriu') }}">
                                    <i class="bi bi-file-earmark-bar-graph me-2 text-info"></i>Relatoriu Férias
                                </a>
                            </li>
                            <li class="nav-item w-100">
                                <a class="nav-link py-1 {{ request()->routeIs('ferias.kalendariu') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('ferias.kalendariu') }}">
                                    <i class="bi bi-calendar3 me-2 text-success"></i>Kalendáriu Férias
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('estrutura.*') ? 'active' : '' }}" href="{{ route('estrutura.index') }}">
                        <i class="bi bi-diagram-3-fill text-warning"></i>
                        <span>Estrutura Organizasaun</span>
                    </a>
                </li>

                <!-- =========================================================
                     MÓDULO ABSÉNSIA DIJITÁL (MOVE BA PAINÉL PRINSIPÁL)
                     ========================================================= -->
                @if(\App\Models\AttendancePermission::isUserAuthorized(auth()->user()))
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('attendance.*') ? 'active' : '' }}" data-bs-toggle="collapse" href="#menuAbsensiaDigital" role="button" aria-expanded="{{ request()->routeIs('attendance.*') ? 'true' : 'false' }}">
                        <i class="bi bi-fingerprint text-warning"></i>
                        <span>Absensia Digital</span>
                        <i class="bi bi-chevron-down ms-auto small"></i>
                    </a>
                    <div class="collapse {{ request()->routeIs('attendance.*') ? 'show' : '' }}" id="menuAbsensiaDigital">
                        <ul class="nav flex-column flex-nowrap ms-3 ps-2 border-start border-white-25 small w-100" style="font-size: 0.84rem;">
                            <!-- Utilizador Menu (Absénsia Pessoál) -->
                            <li class="nav-item w-100">
                                <a class="nav-link py-1 {{ request()->routeIs('attendance.index') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('attendance.index') }}">
                                    <i class="bi bi-clock-history me-2 text-warning"></i>Rejistu Absénsia
                                </a>
                            </li>
                            <li class="nav-item w-100">
                                <a class="nav-link py-1 {{ request()->routeIs('attendance.history') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('attendance.history') }}">
                                    <i class="bi bi-calendar-check me-2 text-success"></i>Istóriku Absénsia
                                </a>
                            </li>
                            <li class="nav-item w-100">
                                <a class="nav-link py-1 {{ request()->routeIs('attendance.my_report') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('attendance.my_report') }}">
                                    <i class="bi bi-file-earmark-person me-2 text-info"></i>Relatóriu Ha'u-nian
                                </a>
                            </li>

                            @if(auth()->user()->isAdmin())
                            <!-- Jestaun Absénsia (Admin & Superadmin) -->
                            <div class="text-uppercase text-white-50 fw-bold px-2 pt-2 pb-1 border-top border-white-10 mt-1 w-100" style="font-size: 0.68rem; letter-spacing: 0.5px;">Jestaun Absénsia</div>
                            <li class="nav-item w-100">
                                <a class="nav-link py-1 {{ request()->routeIs('attendance.dashboard') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('attendance.dashboard') }}">
                                    <i class="bi bi-speedometer me-2 text-warning"></i>Painél Absénsia
                                </a>
                            </li>
                            <li class="nav-item w-100">
                                <a class="nav-link py-1 {{ request()->routeIs('attendance.records') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('attendance.records') }}">
                                    <i class="bi bi-card-checklist me-2 text-primary"></i>Rejistu Kompletu
                                </a>
                            </li>
                            <li class="nav-item w-100">
                                <a class="nav-link py-1 {{ request()->routeIs('attendance.calendar') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('attendance.calendar') }}">
                                    <i class="bi bi-calendar3 me-2 text-success"></i>Kalendáriu Mensál
                                </a>
                            </li>
                            <li class="nav-item w-100">
                                <a class="nav-link py-1 {{ request()->routeIs('attendance.reports') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('attendance.reports') }}">
                                    <i class="bi bi-file-earmark-bar-graph me-2 text-info"></i>Relatóriu Absénsia
                                </a>
                            </li>
                            <li class="nav-item w-100">
                                <a class="nav-link py-1 {{ request()->routeIs('attendance.working_days.*') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('attendance.working_days.index') }}">
                                    <i class="bi bi-calendar-week me-2 text-warning"></i>Loron & Oráriu
                                </a>
                            </li>
                            @if(auth()->user()->isSuperAdmin())
                            <li class="nav-item w-100">
                                <a class="nav-link py-1 {{ request()->routeIs('attendance.schedule.*') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('attendance.schedule.index') }}">
                                    <i class="bi bi-clock-history me-2 text-warning"></i>Edita Oráriu Absénsia
                                </a>
                            </li>
                            @endif
                            <li class="nav-item w-100">
                                <a class="nav-link py-1 {{ request()->routeIs('attendance.holidays.*') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('attendance.holidays.index') }}">
                                    <i class="bi bi-calendar-event me-2 text-danger"></i>Feriadu Públiku
                                </a>
                            </li>
                            <li class="nav-item w-100">
                                <a class="nav-link py-1 {{ request()->routeIs('attendance.emergency.*') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('attendance.emergency.index') }}">
                                    <i class="bi bi-megaphone-fill me-2 text-danger"></i>Reuniaun Emerjénsia
                                </a>
                            </li>
                            <li class="nav-item w-100">
                                <a class="nav-link py-1 {{ request()->routeIs('attendance.special_work.*') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('attendance.special_work.index') }}">
                                    <i class="bi bi-star-fill me-2 text-warning"></i>Servisu Espesiál
                                </a>
                            </li>
                            <li class="nav-item w-100">
                                <a class="nav-link py-1 {{ request()->routeIs('attendance.face_enrollment.*') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('attendance.face_enrollment.index') }}">
                                    <i class="bi bi-person-bounding-box me-2 text-info"></i>Rejistu Foto Wajah
                                </a>
                            </li>
                            @endif

                            @if(auth()->user()->isSuperAdmin())
                            <!-- Kontrolu & Seguransa Superadmin -->
                            <div class="text-uppercase text-white-50 fw-bold px-2 pt-2 pb-1 border-top border-white-10 mt-1 w-100" style="font-size: 0.68rem; letter-spacing: 0.5px;">Konfigurasaun & Kontrolu</div>
                            <li class="nav-item w-100">
                                <a class="nav-link py-1 {{ request()->routeIs('attendance.permissions.*') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('attendance.permissions.index') }}">
                                    <i class="bi bi-shield-lock-fill me-2 text-danger"></i>Autorizasaun Menu
                                </a>
                            </li>
                            <li class="nav-item w-100">
                                <a class="nav-link py-1 {{ request()->routeIs('attendance.settings.*') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('attendance.settings.index') }}">
                                    <i class="bi bi-gear-fill me-2 text-warning"></i>Konfigurasaun GPS/Modu
                                </a>
                            </li>
                            <li class="nav-item w-100">
                                <a class="nav-link py-1 {{ request()->routeIs('attendance.ip.*') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('attendance.ip.index') }}">
                                    <i class="bi bi-router-fill me-2 text-info"></i>IP Whitelist
                                </a>
                            </li>
                            <li class="nav-item w-100">
                                <a class="nav-link py-1 {{ request()->routeIs('attendance.audit_logs') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('attendance.audit_logs') }}">
                                    <i class="bi bi-shield-shaded me-2 text-light"></i>Audit Logs Absénsia
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
                @endif

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('mensajen.*') ? 'active' : '' }}" href="{{ route('mensajen.index') }}">
                        <i class="bi bi-chat-dots-fill text-success"></i>
                        <span>Mensajen Internu</span>
                        @if(!empty($totalUnreadMessagesCount) && $totalUnreadMessagesCount > 0)
                            <span class="badge rounded-pill bg-danger ms-auto fw-bold" id="sidebar-unread-badge">{{ $totalUnreadMessagesCount }}</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('papan_informasaun.*') ? 'active' : '' }}" href="{{ route('papan_informasaun.index') }}">
                        <i class="bi bi-megaphone-fill text-warning"></i>
                        <span>Quadro Avizo Digital</span>
                        @if(!empty($totalUnreadNoticesCount) && $totalUnreadNoticesCount > 0)
                            <span class="badge rounded-pill bg-danger ms-auto fw-bold" id="sidebar-notice-badge">{{ $totalUnreadNoticesCount }}</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('loron_moris.*') || request()->routeIs('aniversarios.*') ? 'active' : '' }}" href="{{ route('loron_moris.index') }}">
                        <i class="bi bi-cake2-fill text-warning"></i>
                        <span>Loron Moris Funsionáriu</span>
                        @if(!empty($aniversariosOhinCount) && $aniversariosOhinCount > 0)
                            <span class="badge rounded-pill bg-danger ms-auto fw-bold">{{ $aniversariosOhinCount }}</span>
                        @endif
                    </a>
                </li>

                @if(!auth()->user()->isSuperAdmin() && (auth()->user()->isAdmin() || auth()->user()->isUser()))
                    <div class="px-3 pb-2 text-uppercase text-white-50 small fw-bold" style="font-size: 0.72rem; letter-spacing: 0.8px;">Definisaun Konta</div>
                    <ul class="nav flex-column mb-3">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('password.edit') ? 'active' : '' }}" href="{{ route('password.edit') }}">
                                <i class="bi bi-key-fill text-warning"></i>
                                <span>Edit Password</span>
                            </a>
                        </li>
                    </ul>
                @endif
            </ul>

            <!-- =========================================================
                 MÓDULO KARTA DIGITAL (SISTEMA GESTAUN KARTA TAMA & SAI)
                 ========================================================= -->
            @php
                $canAccessKartaDigital = \App\Models\MenuAuthorization::isAuthorized(auth()->user(), \App\Models\MenuAuthorization::MENU_KARTA_DIGITAL);
            @endphp
            <ul class="nav flex-column mb-2">
                <li class="nav-item">
                    @if($canAccessKartaDigital)
                    <a class="nav-link {{ request()->routeIs('karta_digital.*') ? 'active' : '' }}" data-bs-toggle="collapse" href="#menuKartaDigital" role="button" aria-expanded="{{ request()->routeIs('karta_digital.*') ? 'true' : 'false' }}">
                        <i class="bi bi-envelope-paper-fill text-warning"></i>
                        <span>Karta Digital</span>
                        <i class="bi bi-chevron-down ms-auto small"></i>
                    </a>
                    <div class="collapse {{ request()->routeIs('karta_digital.*') ? 'show' : '' }}" id="menuKartaDigital">
                        <ul class="nav flex-column ms-3 ps-2 border-start border-white-25 small" style="font-size: 0.84rem;">
                            <!-- Dashboard -->
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('karta_digital.dashboard') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('karta_digital.dashboard') }}">
                                    <i class="bi bi-speedometer2 me-2 text-warning"></i>Dashboard Karta
                                </a>
                            </li>

                            <!-- Karta Tama Header & Submenus -->
                            <div class="text-uppercase text-white-50 fw-bold px-2 pt-2 pb-1 border-top border-white-10 mt-1" style="font-size: 0.68rem; letter-spacing: 0.5px;">Karta Tama</div>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('karta_digital.karta_tama.create') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('karta_digital.karta_tama.create') }}">
                                    <i class="bi bi-pencil-square me-2 text-success"></i>Input Karta Tama
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ (request()->routeIs('karta_digital.karta_tama.index') && request()->query('tab') != 'pendente' && request()->query('tab') != 'distribuido' && request()->query('tab') != 'dispozisaun' && request()->query('tab') != 'arquivado') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('karta_digital.karta_tama.index') }}">
                                    <i class="bi bi-inbox-fill me-2 text-primary"></i>Lista Karta Tama
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ (request()->routeIs('karta_digital.karta_tama.index') && request()->query('tab') == 'pendente') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('karta_digital.karta_tama.index', ['tab' => 'pendente']) }}">
                                    <i class="bi bi-clock-history me-2 text-warning"></i>Karta Pendente
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ (request()->routeIs('karta_digital.karta_tama.index') && request()->query('tab') == 'dispozisaun') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('karta_digital.karta_tama.index', ['tab' => 'dispozisaun']) }}">
                                    <i class="bi bi-card-checklist me-2 text-info"></i>Karta Dispozisaun
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ (request()->routeIs('karta_digital.karta_tama.index') && request()->query('tab') == 'distribuido') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('karta_digital.karta_tama.index', ['tab' => 'distribuido']) }}">
                                    <i class="bi bi-diagram-3-fill me-2 text-teal" style="color: #0d9488;"></i>Karta Distribuídu
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ (request()->routeIs('karta_digital.karta_tama.index') && request()->query('tab') == 'arquivado') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('karta_digital.karta_tama.index', ['tab' => 'arquivado']) }}">
                                    <i class="bi bi-archive-fill me-2 text-secondary"></i>Karta Arquivadu
                                </a>
                            </li>

                            <!-- Karta Sai Header & Submenus -->
                            <div class="text-uppercase text-white-50 fw-bold px-2 pt-2 pb-1 border-top border-white-10 mt-1" style="font-size: 0.68rem; letter-spacing: 0.5px;">Karta Sai</div>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('karta_digital.karta_sai.create') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('karta_digital.karta_sai.create') }}">
                                    <i class="bi bi-send-plus-fill me-2 text-success"></i>Input Karta Sai
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ (request()->routeIs('karta_digital.karta_sai.index') && !request()->query('tab')) ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('karta_digital.karta_sai.index') }}">
                                    <i class="bi bi-send-fill me-2 text-info"></i>Lista Karta Sai
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ (request()->routeIs('karta_digital.karta_sai.index') && request()->query('tab') == 'pendente') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('karta_digital.karta_sai.index', ['tab' => 'pendente']) }}">
                                    <i class="bi bi-hourglass-split me-2 text-warning"></i>Karta Pendente Aprovasaun
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ (request()->routeIs('karta_digital.karta_sai.index') && request()->query('tab') == 'aprovado') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('karta_digital.karta_sai.index', ['tab' => 'aprovado']) }}">
                                    <i class="bi bi-check-circle-fill me-2 text-success"></i>Karta Aprovadu
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ (request()->routeIs('karta_digital.karta_sai.index') && request()->query('tab') == 'rejeitado') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('karta_digital.karta_sai.index', ['tab' => 'rejeitado']) }}">
                                    <i class="bi bi-x-circle-fill me-2 text-danger"></i>Karta Rejeitadu
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ (request()->routeIs('karta_digital.karta_sai.index') && request()->query('tab') == 'enviado') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('karta_digital.karta_sai.index', ['tab' => 'enviado']) }}">
                                    <i class="bi bi-send-check-fill me-2 text-primary"></i>Karta Enviadu
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ (request()->routeIs('karta_digital.karta_sai.index') && request()->query('tab') == 'arquivado') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('karta_digital.karta_sai.index', ['tab' => 'arquivado']) }}">
                                    <i class="bi bi-archive-fill me-2 text-secondary"></i>Karta Arquivadu
                                </a>
                            </li>

                            <!-- Operasaun & Arquivu -->
                            <div class="text-uppercase text-white-50 fw-bold px-2 pt-2 pb-1 border-top border-white-10 mt-1" style="font-size: 0.68rem; letter-spacing: 0.5px;">Operasaun & Arquivu</div>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('karta_digital.distribuisaun.*') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('karta_digital.distribuisaun.index') }}">
                                    <i class="bi bi-share-fill me-2 text-info"></i>Distribuisaun Karta
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('karta_digital.dispozisaun.*') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('karta_digital.dispozisaun.index') }}">
                                    <i class="bi bi-card-text me-2 text-warning"></i>Dispozisaun Karta
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('karta_digital.folders.*') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('karta_digital.folders.index') }}">
                                    <i class="bi bi-folder-fill me-2 text-warning"></i>Folder / Arquivu Digital
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('karta_digital.relatoriu.*') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('karta_digital.relatoriu.index') }}">
                                    <i class="bi bi-file-earmark-bar-graph-fill me-2 text-info"></i>Relatóriu Karta
                                </a>
                            </li>

                            @if(auth()->user()->isSuperAdmin())
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('karta_digital.konfigurasaun.*') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('karta_digital.konfigurasaun.index') }}">
                                    <i class="bi bi-gear-fill me-2 text-danger"></i>Konfigurasaun Karta
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                    @else
                    <a class="nav-link locked-menu-trigger" href="#" data-menu-key="karta_digital" data-menu-label="Karta Digital">
                        <i class="bi bi-envelope-paper-fill text-warning"></i>
                        <span>Karta Digital</span>
                        <i class="bi bi-lock-fill text-warning ms-auto small"></i>
                    </a>
                    @endif
                </li>
            </ul>

            <!-- =========================================================
                 MÓDULO RELATÓRIU ATIVIDADE DIÁRIA
                 ========================================================= -->
            <ul class="nav flex-column mb-2">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('relatorio_atividade.*') ? 'active' : '' }}" data-bs-toggle="collapse" href="#menuRelatorioAtividade" role="button" aria-expanded="{{ request()->routeIs('relatorio_atividade.*') ? 'true' : 'false' }}">
                        <i class="bi bi-journal-check text-warning"></i>
                        <span>Atividade Diária</span>
                        <i class="bi bi-chevron-down ms-auto small"></i>
                    </a>
                    <div class="collapse {{ request()->routeIs('relatorio_atividade.*') ? 'show' : '' }}" id="menuRelatorioAtividade">
                        <ul class="nav flex-column ms-3 ps-2 border-start border-white-25 small" style="font-size: 0.84rem;">
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('relatorio_atividade.dashboard') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('relatorio_atividade.dashboard') }}">
                                    <i class="bi bi-speedometer2 me-2 text-warning"></i>Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('relatorio_atividade.index') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('relatorio_atividade.index') }}">
                                    <i class="bi bi-file-earmark-text me-2 text-info"></i>Report
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('relatorio_atividade.create') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('relatorio_atividade.create') }}">
                                    <i class="bi bi-pencil-square me-2 text-success"></i>Input Relatóriu
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>

            <!-- =========================================================
                 MÓDULO GPS TRACKING & MONITORIZASAUN SERVISU LIUR
                 ========================================================= -->
            @php
                $canAccessGpsTracking = \App\Models\MenuAuthorization::isAuthorized(auth()->user(), \App\Models\MenuAuthorization::MENU_GPS_TRACKING);
            @endphp
            <ul class="nav flex-column mb-2">
                <li class="nav-item">
                    @if($canAccessGpsTracking)
                    <a class="nav-link {{ request()->routeIs('gps.*') ? 'active' : '' }}" data-bs-toggle="collapse" href="#menuGpsTracking" role="button" aria-expanded="{{ request()->routeIs('gps.*') ? 'true' : 'false' }}">
                        <i class="bi bi-geo-alt-fill text-danger"></i>
                        <span>GPS Tracking</span>
                        <i class="bi bi-chevron-down ms-auto small"></i>
                    </a>
                    <div class="collapse {{ request()->routeIs('gps.*') ? 'show' : '' }}" id="menuGpsTracking">
                        <ul class="nav flex-column ms-3 ps-2 border-start border-white-25 small" style="font-size: 0.84rem;">
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('gps.dashboard') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('gps.dashboard') }}">
                                    <i class="bi bi-speedometer2 me-2 text-warning"></i>Dashboard GPS
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('gps.live') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('gps.live') }}">
                                    <i class="bi bi-broadcast me-2 text-danger"></i>Live GPS Tracking
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('gps.history') || request()->routeIs('gps.route.*') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('gps.history') }}">
                                    <i class="bi bi-clock-history me-2 text-info"></i>Istóriku Viajen
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('gps.field_work.*') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('gps.field_work.index') }}">
                                    <i class="bi bi-briefcase-fill me-2 text-primary"></i>Pedidu Servisu Liur
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('gps.my_tracker') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('gps.my_tracker') }}">
                                    <i class="bi bi-person-bounding-box me-2 text-success"></i>Ha'u-nia GPS Tracker
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('gps.reports') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('gps.reports') }}">
                                    <i class="bi bi-file-earmark-bar-graph me-2 text-info"></i>Relatóriu GPS
                                </a>
                            </li>
                            @if(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('gps.settings') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('gps.settings') }}">
                                    <i class="bi bi-gear-fill me-2 text-warning"></i>Konfigurasaun GPS
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                    @else
                    <a class="nav-link locked-menu-trigger" href="#" data-menu-key="gps_tracking" data-menu-label="GPS Tracking">
                        <i class="bi bi-geo-alt-fill text-danger"></i>
                        <span>GPS Tracking</span>
                        <i class="bi bi-lock-fill text-warning ms-auto small"></i>
                    </a>
                    @endif
                </li>
            </ul>

            <!-- =========================================================
                 MÓDULO SUGESTÕES E CRÍTICA DIGITAL (ANÓNIMU & SEGURO)
                 ========================================================= -->
            <ul class="nav flex-column mb-2">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('sugestaun.*') ? 'active' : '' }}" data-bs-toggle="collapse" href="#menuSugestoesCritica" role="button" aria-expanded="{{ request()->routeIs('sugestaun.*') ? 'true' : 'false' }}">
                        <i class="bi bi-chat-heart-fill text-warning"></i>
                        <span>Sugestões e Crítica</span>
                        <i class="bi bi-chevron-down ms-auto small"></i>
                    </a>
                    <div class="collapse {{ request()->routeIs('sugestaun.*') ? 'show' : '' }}" id="menuSugestoesCritica">
                        <ul class="nav flex-column ms-3 ps-2 border-start border-white-25 small" style="font-size: 0.84rem;">
                            <!-- Dashboard -->
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('sugestaun.dashboard') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('sugestaun.dashboard') }}">
                                    <i class="bi bi-speedometer2 me-2 text-warning"></i>Dashboard Sugestões
                                </a>
                            </li>

                            <!-- Submisaun Pessoál (All Users) -->
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('sugestaun.create') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('sugestaun.create') }}">
                                    <i class="bi bi-pencil-square me-2 text-warning"></i>Haruka Sugestaun / Krítika
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('sugestaun.my_submissions') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('sugestaun.my_submissions') }}">
                                    <i class="bi bi-person-fill-lock me-2 text-info"></i>Ha'u nia Submisaun
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('sugestaun.track') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('sugestaun.track') }}">
                                    <i class="bi bi-search me-2 text-light"></i>Akompaña ho Token
                                </a>
                            </li>

                            <!-- Jestaun & Resposta ba Lideransa (Admins & Superiors) -->
                            @if(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin() || auth()->user()->employee_id)
                            <div class="text-uppercase text-white-50 fw-bold px-2 pt-2 pb-1 border-top border-white-10 mt-1" style="font-size: 0.68rem; letter-spacing: 0.5px;">Jestaun Lideransa</div>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ (request()->routeIs('sugestaun.inbox') && !request()->query('status')) ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('sugestaun.inbox') }}">
                                    <i class="bi bi-inbox-fill me-2 text-primary"></i>Lista Sugestaun no Krítika
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ (request()->routeIs('sugestaun.inbox') && request()->query('status') == 'pendente_resposta') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('sugestaun.inbox', ['status' => 'pendente_resposta']) }}">
                                    <i class="bi bi-hourglass-split me-2 text-warning"></i>Pendente Resposta
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ (request()->routeIs('sugestaun.inbox') && request()->query('status') == 'em_analise') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('sugestaun.inbox', ['status' => 'em_analise']) }}">
                                    <i class="bi bi-search me-2 text-info"></i>Em Análise
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ (request()->routeIs('sugestaun.inbox') && request()->query('status') == 'respondidu') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('sugestaun.inbox', ['status' => 'respondidu']) }}">
                                    <i class="bi bi-check-circle-fill me-2 text-success"></i>Respondidu
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ (request()->routeIs('sugestaun.inbox') && request()->query('status') == 'arkivadu') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('sugestaun.inbox', ['status' => 'arkivadu']) }}">
                                    <i class="bi bi-archive-fill me-2 text-secondary"></i>Arkivu
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('sugestaun.relatoriu') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('sugestaun.relatoriu') }}">
                                    <i class="bi bi-file-earmark-bar-graph me-2 text-info"></i>Relatóriu
                                </a>
                            </li>
                            @endif

                            @if(auth()->user()->isSuperAdmin())
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('sugestaun.configurasaun') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('sugestaun.configurasaun') }}">
                                    <i class="bi bi-gear-fill me-2 text-danger"></i>Konfigurasaun
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
            </ul>

            <!-- =========================================================
                 MÓDULO AGENDA MINISTRU DO INTERIOR (SISTEMA DIGITAL)
                 ========================================================= -->
            @php
                $canAccessAgendaMinistru = \App\Models\MenuAuthorization::isAuthorized(auth()->user(), \App\Models\MenuAuthorization::MENU_AGENDA_MINISTRU);
            @endphp
            <ul class="nav flex-column mb-2">
                <li class="nav-item">
                    @if($canAccessAgendaMinistru)
                    <a class="nav-link {{ request()->routeIs('agenda.*') ? 'active' : '' }}" data-bs-toggle="collapse" href="#menuAgendaMinistru" role="button" aria-expanded="{{ request()->routeIs('agenda.*') ? 'true' : 'false' }}">
                        <i class="bi bi-calendar-check-fill text-warning"></i>
                        <span>Agenda Ministru</span>
                        @php
                            $todayAgendaCount = \App\Models\Agenda\MinisterAgenda::whereDate('activity_date', today())
                                ->whereIn('status', ['published', 'confirmed'])
                                ->count();
                        @endphp
                        @if($todayAgendaCount > 0)
                            <span class="badge rounded-pill bg-danger ms-auto fw-bold" style="font-size: 0.65rem;">{{ $todayAgendaCount }} Ohin</span>
                        @else
                            <i class="bi bi-chevron-down ms-auto small"></i>
                        @endif
                    </a>
                    <div class="collapse {{ request()->routeIs('agenda.*') ? 'show' : '' }}" id="menuAgendaMinistru">
                        <ul class="nav flex-column ms-3 ps-2 border-start border-white-25 small" style="font-size: 0.84rem;">
                            <!-- Dashboard -->
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('agenda.dashboard') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('agenda.dashboard') }}">
                                    <i class="bi bi-speedometer2 me-2 text-warning"></i>Dashboard Agenda
                                </a>
                            </li>
                            <!-- Kalendáriu -->
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('agenda.calendar') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('agenda.calendar') }}">
                                    <i class="bi bi-calendar3 me-2 text-info"></i>Kalendáriu Digital
                                </a>
                            </li>
                            <!-- Atividade Publikada / Lista -->
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('agenda.index') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('agenda.index') }}">
                                    <i class="bi bi-list-task me-2 text-primary"></i>Lista Atividade
                                </a>
                            </li>

                            @if(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin() || \App\Models\Agenda\MinisterAgendaPermission::canUserManage(auth()->user()))
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('agenda.create') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('agenda.create') }}">
                                    <i class="bi bi-plus-circle-fill me-2 text-success"></i>Kria Agenda Foun
                                </a>
                            </li>
                            @endif

                            <!-- Notifikasaun -->
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('agenda.notifications') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('agenda.notifications') }}">
                                    <i class="bi bi-bell-fill me-2 text-warning"></i>Notifikasaun Agenda
                                </a>
                            </li>

                            <!-- Relatóriu -->
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('agenda.relatorio') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('agenda.relatorio') }}">
                                    <i class="bi bi-file-earmark-bar-graph me-2 text-info"></i>Relatóriu Agenda
                                </a>
                            </li>

                            @if(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('agenda.configurasaun') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('agenda.configurasaun') }}">
                                    <i class="bi bi-gear-fill me-2 text-danger"></i>Konfigurasaun
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                    @else
                    <a class="nav-link locked-menu-trigger" href="#" data-menu-key="agenda_ministru" data-menu-label="Agenda Ministru">
                        <i class="bi bi-calendar-check-fill text-warning"></i>
                        <span>Agenda Ministru</span>
                        <i class="bi bi-lock-fill text-warning ms-auto small"></i>
                    </a>
                    @endif
                </li>
            </ul>

            @if(auth()->user()->isSuperAdmin())
            <div class="px-3 pb-2 text-uppercase text-white-50 small fw-bold" style="font-size: 0.72rem; letter-spacing: 0.8px;">Sentru Kontrolu Sistema</div>
            
            <!-- =========================================================
                 MÓDULO CENTRALIZED SYSTEM CONTROL PANEL – KONFIGURASAUN
                 ========================================================= -->
            <ul class="nav flex-column mb-2">
                <!-- Konfigurasaun Master (SuperAdmin De'it) -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('config.*') ? 'active' : '' }}" data-bs-toggle="collapse" href="#menuKonfigurasaun" role="button" aria-expanded="{{ request()->routeIs('config.*') ? 'true' : 'false' }}">
                        <i class="bi bi-gear-wide-connected text-warning"></i>
                        <span>Konfigurasaun Baze</span>
                        <i class="bi bi-chevron-down ms-auto small"></i>
                    </a>
                    <div class="collapse {{ request()->routeIs('config.*') ? 'show' : '' }}" id="menuKonfigurasaun">
                        <ul class="nav flex-column ms-3 ps-2 border-start border-white-25 small" style="font-size: 0.85rem;">
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('config.diresaun_geral.*') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('config.diresaun_geral.index') }}">
                                    <i class="bi bi-buildings-fill me-2"></i>1. Diresaun Jerál / Gabinete
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('config.diresaun.*') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('config.diresaun.index') }}">
                                    <i class="bi bi-diagram-3-fill me-2"></i>2. Diresaun Nasionál
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('config.departamentu.*') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('config.departamentu.index') }}">
                                    <i class="bi bi-diagram-2-fill me-2"></i>3. Departamentu
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('config.seccao.*') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('config.seccao.index') }}">
                                    <i class="bi bi-folder2-open me-2"></i>4. Secção
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('config.municipio.*') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('config.municipio.index') }}">
                                    <i class="bi bi-geo-alt-fill me-2"></i>5. Munisípiu
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('config.posto.*') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('config.posto.index') }}">
                                    <i class="bi bi-pin-map-fill me-2"></i>6. Postu Admin.
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('config.suco.*') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('config.suco.index') }}">
                                    <i class="bi bi-signpost-split-fill me-2"></i>7. Suku
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('config.aldeia.*') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('config.aldeia.index') }}">
                                    <i class="bi bi-houses-fill me-2"></i>8. Aldeia
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <!-- Master Referénsia Funsionáriu Sub-menu -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('config.referensia.*') ? 'active' : '' }}" data-bs-toggle="collapse" href="#menuReferensia" role="button" aria-expanded="{{ request()->routeIs('config.referensia.*') ? 'true' : 'false' }}">
                        <i class="bi bi-sliders2-vertical text-info"></i>
                        <span>Master Referénsia ({{ count(\App\Models\MasterReferencia::getTiposMeta()) }})</span>
                        <i class="bi bi-chevron-down ms-auto small"></i>
                    </a>
                    <div class="collapse {{ request()->routeIs('config.referensia.*') ? 'show' : '' }}" id="menuReferensia">
                        <ul class="nav flex-column flex-nowrap ms-3 ps-2 border-start border-white-25 small w-100" style="font-size: 0.82rem;">
                            @php
                                $sidebarTipos = \App\Models\MasterReferencia::getTiposMeta();
                                $activeSubTipo = request()->route('tipo') ?? request()->query('tipo');
                                $sNum = 1;
                            @endphp
                            @foreach($sidebarTipos as $sKey => $sMeta)
                                <li class="nav-item">
                                    <a class="nav-link py-1 {{ (request()->routeIs('config.referensia.*') && $activeSubTipo === $sKey) ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('config.referensia.tipo', $sKey) }}">
                                        <i class="bi {{ $sMeta['icon'] }} me-2"></i>{{ $sNum++ }}. {{ $sMeta['label'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('konfigurasaun_sistema.*') ? 'active' : '' }}" data-bs-toggle="collapse" href="#menuKonfigurasaunSistema" role="button" aria-expanded="{{ request()->routeIs('konfigurasaun_sistema.*') ? 'true' : 'false' }}">
                        <i class="bi bi-gear-wide-connected text-warning"></i>
                        <span>KONFIGURASAUN</span>
                        <i class="bi bi-chevron-down ms-auto small"></i>
                    </a>
                    <div class="collapse {{ request()->routeIs('konfigurasaun_sistema.*') ? 'show' : '' }}" id="menuKonfigurasaunSistema">
                        <ul class="nav flex-column ms-3 ps-2 border-start border-white-25 small" style="font-size: 0.82rem;">
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ (request()->routeIs('konfigurasaun_sistema.*') && (request('tab') == 'jeral' || (!request('tab') && !request()->route('tab')))) ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('konfigurasaun_sistema.index', ['tab' => 'jeral']) }}">
                                    <i class="bi bi-sliders me-2 text-primary"></i>1. Konfigurasaun Jeral
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ (request('tab') == 'branding' || request()->route('tab') == 'branding') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('konfigurasaun_sistema.index', ['tab' => 'branding']) }}">
                                    <i class="bi bi-award-fill me-2 text-warning"></i>2. Identidade Institusionál
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ (request('tab') == 'logo' || request()->route('tab') == 'logo') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('konfigurasaun_sistema.index', ['tab' => 'logo']) }}">
                                    <i class="bi bi-image-fill me-2 text-info"></i>3. Jestaun Logo
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ (request('tab') == 'tema' || request()->route('tab') == 'tema') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('konfigurasaun_sistema.index', ['tab' => 'tema']) }}">
                                    <i class="bi bi-palette-fill me-2 text-danger"></i>4. Template no Tema
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ (request('tab') == 'dashboard' || request()->route('tab') == 'dashboard') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('konfigurasaun_sistema.index', ['tab' => 'dashboard']) }}">
                                    <i class="bi bi-speedometer2 me-2 text-success"></i>5. Konfigurasaun Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ (request('tab') == 'sidebar' || request()->route('tab') == 'sidebar') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('konfigurasaun_sistema.index', ['tab' => 'sidebar']) }}">
                                    <i class="bi bi-layout-sidebar-inset me-2 text-primary"></i>6. Jestaun Sidebar Menu
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ (request('tab') == 'header_footer' || request()->route('tab') == 'header_footer') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('konfigurasaun_sistema.index', ['tab' => 'header_footer']) }}">
                                    <i class="bi bi-window-sidebar me-2 text-secondary"></i>7. Konfigurasaun Header & Footer
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ (request('tab') == 'email' || request()->route('tab') == 'email') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('konfigurasaun_sistema.index', ['tab' => 'email']) }}">
                                    <i class="bi bi-envelope-at-fill me-2 text-danger"></i>8. Konfigurasaun Email
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ (request('tab') == 'notifikasaun' || request()->route('tab') == 'notifikasaun') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('konfigurasaun_sistema.index', ['tab' => 'notifikasaun']) }}">
                                    <i class="bi bi-bell-fill me-2 text-warning"></i>9. Konfigurasaun Notifikasaun
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ (request('tab') == 'utilizador' || request()->route('tab') == 'utilizador') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('konfigurasaun_sistema.index', ['tab' => 'utilizador']) }}">
                                    <i class="bi bi-people-fill me-2 text-info"></i>10. Jestaun Utilizadór no Asesu
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ (request('tab') == 'seguransa' || request()->route('tab') == 'seguransa') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('konfigurasaun_sistema.index', ['tab' => 'seguransa']) }}">
                                    <i class="bi bi-shield-lock-fill me-2 text-danger"></i>11. Konfigurasaun Seguransa
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ (request('tab') == 'data_oras' || request()->route('tab') == 'data_oras') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('konfigurasaun_sistema.index', ['tab' => 'data_oras']) }}">
                                    <i class="bi bi-clock-history me-2 text-success"></i>12. Konfigurasaun Data no Oras
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ (request('tab') == 'lokalizasaun' || request()->route('tab') == 'lokalizasaun') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('konfigurasaun_sistema.index', ['tab' => 'lokalizasaun']) }}">
                                    <i class="bi bi-translate me-2 text-primary"></i>13. Konfigurasaun Lokalizasaun no Lian
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ (request('tab') == 'backup' || request()->route('tab') == 'backup') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('konfigurasaun_sistema.index', ['tab' => 'backup']) }}">
                                    <i class="bi bi-database-fill-gear me-2 text-light"></i>14. Backup & Restore
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ (request('tab') == 'audit_log' || request()->route('tab') == 'audit_log') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('konfigurasaun_sistema.index', ['tab' => 'audit_log']) }}">
                                    <i class="bi bi-journal-text me-2 text-secondary"></i>15. Audit Log
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ (request('tab') == 'sistema_info' || request()->route('tab') == 'sistema_info') ? 'active text-warning fw-bold' : 'text-white-50' }}" href="{{ route('konfigurasaun_sistema.index', ['tab' => 'sistema_info']) }}">
                                    <i class="bi bi-cpu-fill me-2 text-info"></i>16. Informasaun Sistema
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>

            <ul class="nav flex-column mb-3">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                        <i class="bi bi-person-gear"></i>
                        <span>Jestaun Utilizador</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('security_center.*') ? 'active' : '' }}" href="{{ route('security_center.index') }}">
                        <i class="bi bi-shield-lock-fill text-danger"></i>
                        <span>System Security Center</span>
                    </a>
                </li>
            </ul>
            @endif
            

            <div class="px-3 pt-3 mt-4 border-top border-white-10">
                <div class="d-flex align-items-center text-white-50 small">
                    <i class="bi bi-info-circle me-2"></i>
                    <span>Versaun Web 1.0 (Laravel 12)</span>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div id="content">
        <!-- Top Navbar -->
        <header class="top-navbar d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <button class="btn btn-outline-secondary d-lg-none me-2" id="sidebarToggle" type="button">
                    <i class="bi bi-list"></i>
                </button>
                <div>
                    <h5 class="mb-0 fw-bold text-dark">@yield('page_title', 'Painél Prinsipál')</h5>
                    <small class="text-muted"><i class="bi bi-geo-alt-fill text-danger me-1"></i>República Democrática de Timor-Leste</small>
                </div>
            </div>

            <div class="d-flex align-items-center gap-3">
                @if($canAccessAgendaMinistru)
                <a href="{{ route('agenda.calendar') }}" class="btn btn-light rounded-circle shadow-sm position-relative d-flex align-items-center justify-content-center" title="Agenda Ministru" style="width: 42px; height: 42px;">
                    <i class="bi bi-calendar-event text-primary fs-5"></i>
                    @php
                        $todayAgendaNavCount = \App\Models\Agenda\MinisterAgenda::whereDate('activity_date', today())
                            ->whereIn('status', ['published', 'confirmed'])
                            ->count();
                    @endphp
                    @if($todayAgendaNavCount > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-light" style="font-size: 0.68rem;">
                            {{ $todayAgendaNavCount }}
                        </span>
                    @endif
                </a>
                @else
                <a href="#" class="btn btn-light rounded-circle shadow-sm position-relative d-flex align-items-center justify-content-center locked-menu-trigger" data-menu-key="agenda_ministru" data-menu-label="Agenda Ministru" title="Agenda Ministru (Presiza Autorizasaun)" style="width: 42px; height: 42px;">
                    <i class="bi bi-calendar-event text-secondary fs-5"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark border border-light" style="font-size: 0.55rem;">
                        <i class="bi bi-lock-fill"></i>
                    </span>
                </a>
                @endif

                <a href="{{ route('papan_informasaun.index') }}" class="btn btn-light rounded-circle shadow-sm position-relative d-flex align-items-center justify-content-center" title="Papan Informasaun Digital" style="width: 42px; height: 42px;">
                    <i class="bi bi-megaphone-fill text-warning fs-5"></i>
                    @if(!empty($totalUnreadNoticesCount) && $totalUnreadNoticesCount > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-light" style="font-size: 0.68rem;" id="nav-notice-badge">
                            {{ $totalUnreadNoticesCount }}
                        </span>
                    @endif
                </a>

                <a href="{{ route('mensajen.index') }}" class="btn btn-light rounded-circle shadow-sm position-relative d-flex align-items-center justify-content-center" title="Mensajen Internu" style="width: 42px; height: 42px;">
                    <i class="bi bi-chat-dots-fill text-success fs-5"></i>
                    @if(!empty($totalUnreadMessagesCount) && $totalUnreadMessagesCount > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-light" style="font-size: 0.68rem;" id="nav-unread-badge">
                            {{ $totalUnreadMessagesCount }}
                        </span>
                    @endif
                </a>

                <div class="text-end d-none d-sm-block">
                    <div class="fw-semibold text-dark">{{ auth()->user()->name }}</div>
                    <span class="badge rounded-pill role-badge-{{ auth()->user()->role }}">
                        <i class="bi bi-shield-check me-1"></i>{{ auth()->user()->role_label }}
                    </span>
                </div>

                @php
                    $curUserPhoto = auth()->user()->avatar_url;
                @endphp
                <div class="dropdown">
                    <button class="btn btn-light rounded-circle shadow-sm p-0 d-flex align-items-center justify-content-center overflow-hidden border border-2 border-white" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="width: 42px; height: 42px; min-width: 42px;" title="{{ auth()->user()->name }}">
                        <img src="{{ $curUserPhoto }}" alt="{{ auth()->user()->name }}" class="rounded-circle" style="width: 42px; height: 42px; object-fit: cover;" onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=0d6efd&color=fff&size=128&bold=true';">
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="min-width: 250px;">
                        <li class="px-3 py-2 border-bottom">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <img src="{{ $curUserPhoto }}" alt="{{ auth()->user()->name }}" class="rounded-circle border" style="width: 46px; height: 46px; object-fit: cover;" onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=0d6efd&color=fff&size=128&bold=true';">
                                <div class="overflow-hidden">
                                    <span class="d-block fw-bold text-dark text-truncate">{{ auth()->user()->name }}</span>
                                    <small class="text-muted d-block text-truncate">{{ auth()->user()->email }}</small>
                                </div>
                            </div>
                            <span class="badge d-block role-badge-{{ auth()->user()->role }}">{{ auth()->user()->role_label }}</span>
                        </li>
                        @if(auth()->user()->isUser() && ($myF = auth()->user()->getFuncionarioRecord()))
                        <li>
                            <a class="dropdown-item py-2" href="{{ route('funcionarios.show', $myF->id) }}">
                                <i class="bi bi-person-badge me-2 text-primary"></i>Ha'u-nia Perfil
                            </a>
                        </li>
                        @endif
                        <li>
                            <a class="dropdown-item py-2" href="{{ route('password.edit') }}">
                                <i class="bi bi-key-fill me-2 text-warning"></i>Troka Password / Foto
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger py-2">
                                    <i class="bi bi-box-arrow-right me-2"></i>Sai husi Sistema (Logout)
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Page Body -->
        <main class="container-fluid p-4 flex-grow-1">
            <!-- Flash Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                    <strong>Susessu!</strong> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                    <strong>Avizu:</strong> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(isset($errors) && $errors->any())
                <div class="alert alert-warning alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-exclamation-circle-fill me-2 fs-5"></i>
                    <strong>Favor verifika formuláriu:</strong>
                    <ul class="mb-0 mt-1">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-white text-muted py-3 px-4 border-top mt-auto">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center">
                <small>&copy; {{ date('Y') }} <strong>{{ $sysInstName }}</strong> - {{ $sysCopyright }}</small>
                <small class="text-secondary mt-1 mt-sm-0">{{ $sysFooterText }} &bull; v{{ $sysVersion }}</small>
            </div>
        </footer>
    </div>

    <!-- Menu Authorization Required Message Box Modal -->
    <div class="modal fade" id="menuAuthRequiredModal" tabindex="-1" aria-labelledby="menuAuthRequiredLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header text-white border-0" style="background: linear-gradient(135deg, #072542 0%, #0b3c68 100%);">
                    <h6 class="modal-title fw-bold d-flex align-items-center" id="menuAuthRequiredLabel">
                        <i class="bi bi-shield-lock-fill text-warning me-2 fs-5"></i>Autorizasaun Nesesáriu
                    </h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-center">
                    <div class="rounded-circle bg-warning bg-opacity-10 text-warning d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                        <i class="bi bi-lock-fill fs-2"></i>
                    </div>
                    <p class="fw-semibold text-dark fs-6 mb-1" id="menuAuthRequiredMessage">
                        {{ session('menu_auth_error') ?? \App\Models\MenuAuthorization::UNAUTHORIZED_MESSAGE }}
                    </p>
                </div>
                <div class="modal-footer bg-light border-0 justify-content-center pb-3">
                    <button type="button" class="btn btn-primary px-4 fw-semibold rounded-pill" data-bs-dismiss="modal">Kompriende</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Sidebar toggle for mobile
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });

        // Menu Authorization Message Box handler
        (function () {
            const authModalEl = document.getElementById('menuAuthRequiredModal');
            if (!authModalEl || typeof bootstrap === 'undefined') return;

            const authModal = bootstrap.Modal.getOrCreateInstance(authModalEl);
            const msgEl = document.getElementById('menuAuthRequiredMessage');
            const defaultMsg = @json(\App\Models\MenuAuthorization::UNAUTHORIZED_MESSAGE);

            document.querySelectorAll('.locked-menu-trigger').forEach(function (el) {
                el.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();

                    const menuKey = el.getAttribute('data-menu-key');
                    if (msgEl) msgEl.textContent = defaultMsg;
                    authModal.show();

                    if (menuKey) {
                        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                        fetch(@json(route('menu_auth.request')), {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrf,
                            },
                            body: JSON.stringify({ menu_key: menuKey }),
                        }).catch(function () {});
                    }
                });
            });

            @if(session('menu_auth_error'))
                if (msgEl) msgEl.textContent = @json(session('menu_auth_error'));
                authModal.show();
            @endif
        })();
    </script>
    @yield('scripts')
    @stack('scripts')
</body>
</html>
