@extends('layouts.app')

@section('title', 'System Security Center')
@section('page_title', 'SYSTEM SECURITY CENTER (SENTRU SEGURANSA)')

@section('content')
<div class="container-fluid px-0">
    <!-- Header Banner -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 text-white overflow-hidden" style="background: linear-gradient(135deg, #072542 0%, #0b3c68 65%, #125694 100%);">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="badge bg-danger px-2 py-1"><i class="bi bi-shield-lock-fill me-1"></i>SUPERADMIN SECURITY CONSOLE</span>
                        <span class="badge bg-white bg-opacity-10 border border-white border-opacity-25">OWASP ASVS / ISO 27001</span>
                    </div>
                    <h4 class="fw-bold mb-1 text-white">SYSTEM SECURITY CENTER</h4>
                    <p class="mb-0 small text-white text-opacity-75">
                        Monitorizasaun seguransa aplikasaun, baze de dadus MySQL, tentativu login, insidente, backup enkriptadu, no relatóriu auditoria.
                    </p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <form action="{{ route('security_center.run_assessment') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-warning text-dark fw-bold btn-sm px-3 rounded-pill shadow-sm">
                            <i class="bi bi-radar me-1"></i>Run Security Scan
                        </button>
                    </form>
                    <a href="{{ route('security_center.export_excel') }}" class="btn btn-light text-success fw-semibold btn-sm px-3 rounded-pill shadow-sm">
                        <i class="bi bi-file-earmark-excel-fill me-1"></i>Export Excel
                    </a>
                    <a href="{{ route('security_center.export_pdf') }}" target="_blank" class="btn btn-light text-danger fw-semibold btn-sm px-3 rounded-pill shadow-sm">
                        <i class="bi bi-file-earmark-pdf-fill me-1"></i>Export PDF
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Top KPI Metrics -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm rounded-4 p-3 h-100 bg-white border-top border-primary border-4">
                <div class="small text-muted fw-bold text-uppercase">Total Users</div>
                <h3 class="fw-bold mb-0 mt-1 text-dark">{{ $stats['total_users'] }}</h3>
                <small class="text-muted">{{ $stats['mfa_enabled_users'] }} ho 2FA ativu</small>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm rounded-4 p-3 h-100 bg-white border-top border-success border-4">
                <div class="small text-muted fw-bold text-uppercase">Login Susesu</div>
                <h3 class="fw-bold mb-0 mt-1 text-success">{{ $stats['login_success_count'] }}</h3>
                <small class="text-muted">Autentikadu</small>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm rounded-4 p-3 h-100 bg-white border-top border-danger border-4">
                <div class="small text-muted fw-bold text-uppercase">Login Falla</div>
                <h3 class="fw-bold mb-0 mt-1 text-danger">{{ $stats['login_failed_count'] }}</h3>
                <small class="text-muted">{{ $stats['suspicious_count'] }} suspeitu</small>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm rounded-4 p-3 h-100 bg-white border-top border-warning border-4">
                <div class="small text-muted fw-bold text-uppercase">Insidente</div>
                <h3 class="fw-bold mb-0 mt-1 text-warning">{{ $stats['open_incidents_count'] }}</h3>
                <small class="text-muted">Husi {{ $stats['total_incidents_count'] }} totál</small>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm rounded-4 p-3 h-100 bg-white border-top border-info border-4">
                <div class="small text-muted fw-bold text-uppercase">Backup Enkriptadu</div>
                <h3 class="fw-bold mb-0 mt-1 text-info">{{ $stats['encrypted_backups'] }}</h3>
                <small class="text-muted">Husi {{ $stats['backups_count'] }} kompletu</small>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm rounded-4 p-3 h-100 bg-white border-top border-dark border-4">
                <div class="small text-muted fw-bold text-uppercase">Postura Seguransa</div>
                <h3 class="fw-bold mb-0 mt-1 text-primary">{{ $evaluation['overall_score'] }}%</h3>
                <small class="text-muted">{{ $evaluation['pass_count'] }} PASS / {{ $evaluation['fail_count'] }} FAIL</small>
            </div>
        </div>
    </div>

    <!-- Section Navigation Tabs -->
    <ul class="nav nav-pills flex-wrap gap-2 bg-white p-2 rounded-4 shadow-sm mb-4">
        @php
            $sections = [
                'overview'  => ['label' => '1. Security Overview', 'icon' => 'bi-shield-check'],
                'database'  => ['label' => '2. Database Security', 'icon' => 'bi-database-lock'],
                'users'     => ['label' => '3. User Access', 'icon' => 'bi-people-fill'],
                'logins'    => ['label' => '4–5. Login & Failed', 'icon' => 'bi-door-open-fill'],
                'audits'    => ['label' => '6. Audit Logs', 'icon' => 'bi-journal-text'],
                'incidents' => ['label' => '7. Incidents', 'icon' => 'bi-exclamation-triangle-fill'],
                'backups'   => ['label' => '8. Backups & DR', 'icon' => 'bi-hdd-stack-fill'],
                'vulns'     => ['label' => '9. Vulnerability Report', 'icon' => 'bi-bug-fill'],
                'config'    => ['label' => '10. Security Config', 'icon' => 'bi-sliders'],
                'history'   => ['label' => '11. Audit History', 'icon' => 'bi-clock-history'],
            ];
        @endphp
        @foreach($sections as $sKey => $sMeta)
            <li class="nav-item">
                <a class="nav-link rounded-pill small fw-semibold {{ $activeSection === $sKey ? 'active' : 'text-dark' }}" href="{{ route('security_center.index', ['section' => $sKey]) }}">
                    <i class="bi {{ $sMeta['icon'] }} me-1"></i>{{ $sMeta['label'] }}
                </a>
            </li>
        @endforeach
    </ul>

    <!-- SECTION 1: SECURITY OVERVIEW -->
    @if($activeSection === 'overview')
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <div>
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-shield-check text-primary me-2"></i>1. Verifikasaun Kontrolu Seguransa (Live Checks)</h6>
                <small class="text-muted">Indikadór bazeia ba inspesaun reál iha sistema; kontrolu ne'ebé seidauk hala'o marka hanesan NOT TESTED.</small>
            </div>
            <div class="d-flex gap-2 small">
                <span class="badge bg-success">PASS: {{ $evaluation['pass_count'] }}</span>
                <span class="badge bg-warning text-dark">WARNING: {{ $evaluation['warning_count'] }}</span>
                <span class="badge bg-danger">FAIL: {{ $evaluation['fail_count'] }}</span>
                <span class="badge bg-secondary">NOT TESTED: {{ $evaluation['not_tested_count'] }}</span>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kódigu</th>
                        <th>Módulu</th>
                        <th>Kontrolu Seguransa</th>
                        <th>Status</th>
                        <th>Evidénsia Tékniku</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($evaluation['checks'] as $chk)
                        @php
                            $badge = match($chk['status']) {
                                'PASS' => 'bg-success',
                                'FAIL' => 'bg-danger',
                                'WARNING' => 'bg-warning text-dark',
                                default => 'bg-secondary',
                            };
                        @endphp
                        <tr>
                            <td class="font-monospace fw-bold">{{ $chk['code'] }}</td>
                            <td>{{ $chk['module'] }}</td>
                            <td class="fw-semibold text-dark">{{ $chk['control'] }}</td>
                            <td><span class="badge {{ $badge }}">{{ $chk['status'] }}</span></td>
                            <td class="text-muted">{{ $chk['evidence'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- SECTION 2: DATABASE SECURITY -->
    @if($activeSection === 'database')
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-database-lock text-primary me-2"></i>2. Monitorizasaun Seguransa Baze de Dadus (MySQL)</h6>
        <div class="row g-3 mb-3">
            <div class="col-md-4"><div class="p-3 border rounded-3 bg-light"><div class="small text-muted">Host / Port</div><div class="fw-bold">{{ $dbInfo['host'] }}:{{ $dbInfo['port'] }}</div></div></div>
            <div class="col-md-4"><div class="p-3 border rounded-3 bg-light"><div class="small text-muted">Database / Tables</div><div class="fw-bold">{{ $dbInfo['database'] }} ({{ $dbInfo['tables_count'] }} tables)</div></div></div>
            <div class="col-md-4">
                <div class="p-3 border rounded-3 bg-light">
                    <div class="small text-muted">Konta Aplikasaun</div>
                    <div class="fw-bold">
                        {{ $dbInfo['username'] }}
                        <span class="badge {{ $dbInfo['is_root'] ? 'bg-danger' : 'bg-success' }} ms-2">{{ $dbInfo['is_root'] ? 'FAIL (Root)' : 'PASS (Least Privilege)' }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="p-3 border rounded-3 bg-dark text-light small font-monospace">
            <div class="text-warning mb-1">SHOW GRANTS FOR CURRENT_USER():</div>
            @foreach($dbInfo['grants'] as $g)
                <div>{{ $g }}</div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- SECTION 3: USER ACCESS MONITORING -->
    @if($activeSection === 'users')
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-people-fill text-primary me-2"></i>3. Monitorizasaun Asesu Utilizadór & 2FA/MFA</h6>
        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Utilizadór</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>2FA / MFA</th>
                        <th>Login Ikus</th>
                        <th class="text-end">Kontrolu 2FA</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($usersList as $u)
                        <tr>
                            <td>
                                <div class="fw-bold">{{ $u->name }}</div>
                                <small class="text-muted">{{ $u->username }} &bull; {{ $u->email }}</small>
                            </td>
                            <td><span class="badge role-badge-{{ $u->role }}">{{ strtoupper($u->role) }}</span></td>
                            <td><span class="badge {{ $u->status === 'Ativu' ? 'bg-success' : 'bg-secondary' }}">{{ $u->status }}</span></td>
                            <td><span class="badge {{ $u->two_factor_enabled ? 'bg-success' : 'bg-warning text-dark' }}">{{ $u->two_factor_enabled ? '2FA Ativu' : '2FA Inativu' }}</span></td>
                            <td>{{ $u->last_login_at ? $u->last_login_at->format('d/m/Y H:i') : '-' }}</td>
                            <td class="text-end">
                                <form action="{{ route('users.two_factor.toggle', $u->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $u->two_factor_enabled ? 'btn-outline-danger' : 'btn-outline-success' }} rounded-pill px-3">
                                        {{ $u->two_factor_enabled ? 'Dezativa 2FA' : 'Ativa 2FA' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- SECTION 4 & 5: LOGIN ATTEMPT & FAILED LOGIN MONITORING -->
    @if($activeSection === 'logins')
    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold text-dark mb-0"><i class="bi bi-door-open-fill text-primary me-2"></i>4. Rejistu Tentativa Login</h6>
                    <form method="GET" action="{{ route('security_center.index') }}" class="d-flex gap-2">
                        <input type="hidden" name="section" value="logins">
                        <select name="login_event" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">-- Eventu Hotu --</option>
                            @foreach(['login_success','login_failed','lockout','logout','mfa_success','mfa_failed','session_timeout','password_reset'] as $ev)
                                <option value="{{ $ev }}" {{ request('login_event') === $ev ? 'selected' : '' }}>{{ $ev }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle small mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Data/Oras</th>
                                <th>Identifikadór</th>
                                <th>Eventu</th>
                                <th>IP</th>
                                <th>Suspeitu</th>
                                <th>Detallu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($loginLogs as $ll)
                                <tr>
                                    <td class="font-monospace">{{ $ll->created_at ? $ll->created_at->format('d/m/Y H:i:s') : '-' }}</td>
                                    <td class="fw-semibold">{{ $ll->identifier }}</td>
                                    <td>
                                        <span class="badge {{ str_contains($ll->event_type, 'fail') || $ll->event_type === 'lockout' ? 'bg-danger' : ($ll->event_type === 'login_success' ? 'bg-success' : 'bg-secondary') }}">
                                            {{ $ll->event_type }}
                                        </span>
                                    </td>
                                    <td class="font-monospace">{{ $ll->ip_address }}</td>
                                    <td>{!! $ll->is_suspicious ? '<span class="badge bg-warning text-dark">SUSPEITU</span>' : '<span class="text-muted">Normal</span>' !!}</td>
                                    <td class="text-muted">{{ $ll->details }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center py-3 text-muted">Seidauk iha rejistu login.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $loginLogs->links() }}</div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4 h-100">
                <h6 class="fw-bold text-dark mb-3"><i class="bi bi-exclamation-octagon-fill text-danger me-2"></i>5. Detesaun Login Falla (Top IPs)</h6>
                <div class="table-responsive">
                    <table class="table table-sm small mb-0">
                        <thead class="table-light"><tr><th>IP Address</th><th class="text-end">Falla</th></tr></thead>
                        <tbody>
                            @forelse($failedByIp as $fip)
                                <tr>
                                    <td class="font-monospace">{{ $fip->ip_address }}</td>
                                    <td class="text-end"><span class="badge bg-danger">{{ $fip->attempts }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="2" class="text-center text-muted py-3">La iha tentativa falla.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- SECTION 6: AUDIT LOG MONITORING -->
    @if($activeSection === 'audits')
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <h6 class="fw-bold text-dark mb-0"><i class="bi bi-journal-text text-primary me-2"></i>6. Audit Log Atividade Sistema (Imutável)</h6>
            <form method="GET" action="{{ route('security_center.index') }}" class="d-flex gap-2">
                <input type="hidden" name="section" value="audits">
                <input type="text" name="audit_search" class="form-control form-control-sm" value="{{ request('audit_search') }}" placeholder="Buka asaun, módulu, IP...">
                <button class="btn btn-sm btn-primary">Buka</button>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Data/Oras</th>
                        <th>Utilizadór</th>
                        <th>Asaun</th>
                        <th>Módulu</th>
                        <th>IP</th>
                        <th>Detallu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($auditLogs as $al)
                        <tr>
                            <td class="font-monospace">{{ $al->created_at ? $al->created_at->format('d/m/Y H:i:s') : '-' }}</td>
                            <td class="fw-semibold">{{ $al->user?->name ?? 'Sistema' }}</td>
                            <td>{{ $al->action }}</td>
                            <td><span class="badge bg-primary bg-opacity-10 text-primary">{{ $al->module }}</span></td>
                            <td class="font-monospace">{{ $al->ip_address }}</td>
                            <td class="text-muted">{{ Str::limit($al->new_values ?: $al->old_values, 80) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-3 text-muted">Seidauk iha audit log.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $auditLogs->links() }}</div>
    </div>
    @endif

    <!-- SECTION 7: SECURITY INCIDENTS -->
    @if($activeSection === 'incidents')
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-exclamation-triangle-fill text-warning me-2"></i>7. Relatóriu Insidente Seguransa</h6>
        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Data</th>
                        <th>Severidade</th>
                        <th>Kategoria & Títulu</th>
                        <th>IP</th>
                        <th>Status</th>
                        <th class="text-end">Asaun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($incidents as $inc)
                        <tr>
                            <td class="font-monospace">{{ $inc->created_at->format('d/m/Y H:i') }}</td>
                            <td><span class="badge {{ in_array($inc->severity, ['CRITICAL','HIGH']) ? 'bg-danger' : 'bg-warning text-dark' }}">{{ $inc->severity }}</span></td>
                            <td>
                                <div class="fw-bold text-dark">{{ $inc->title }}</div>
                                <small class="text-muted">{{ $inc->category }} — {{ $inc->description }}</small>
                            </td>
                            <td class="font-monospace">{{ $inc->ip_address }}</td>
                            <td><span class="badge {{ $inc->status === 'resolved' ? 'bg-success' : 'bg-danger' }}">{{ strtoupper($inc->status) }}</span></td>
                            <td class="text-end">
                                <form action="{{ route('security_center.incident.update', $inc->id) }}" method="POST" class="d-inline-flex gap-1">
                                    @csrf
                                    <select name="status" class="form-select form-select-sm" style="width: auto;">
                                        <option value="open" {{ $inc->status === 'open' ? 'selected' : '' }}>open</option>
                                        <option value="investigating" {{ $inc->status === 'investigating' ? 'selected' : '' }}>investigating</option>
                                        <option value="resolved" {{ $inc->status === 'resolved' ? 'selected' : '' }}>resolved</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-primary">Salva</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-4 text-muted">Seidauk iha insidente seguransa rejistadu.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $incidents->links() }}</div>
    </div>
    @endif

    <!-- SECTION 8: BACKUP STATUS MONITORING -->
    @if($activeSection === 'backups')
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <div>
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-hdd-stack-fill text-primary me-2"></i>8. Monitorizasaun Backup & Disaster Recovery (3-2-1)</h6>
                <small class="text-muted">RPO Target: 24 Oras (Backup Diáriu Automátiku) &bull; RTO Target: &le; 2 Oras &bull; Enkripsaun AES-256 (Laravel Crypt) + SHA-256</small>
            </div>
            <form action="{{ route('konfigurasaun_sistema.backup.create') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-sm btn-warning text-dark fw-bold rounded-pill px-3">
                    <i class="bi bi-cloud-arrow-down-fill me-1"></i>Kria Backup Enkriptadu Agora
                </button>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Ficheiru</th>
                        <th>Medida</th>
                        <th>Enkripsaun</th>
                        <th>SHA-256</th>
                        <th>Verifikadu Ikus</th>
                        <th class="text-end">Asaun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($backups as $b)
                        <tr>
                            <td class="fw-semibold">{{ $b->file_name }}</td>
                            <td>{{ $b->formatted_size }}</td>
                            <td><span class="badge {{ $b->is_encrypted ? 'bg-success' : 'bg-warning text-dark' }}">{{ $b->is_encrypted ? 'AES Encrypted' : 'Plain SQL' }}</span></td>
                            <td class="font-monospace small">{{ $b->sha256_hash ? substr($b->sha256_hash, 0, 14) . '...' : '-' }}</td>
                            <td>{{ $b->verified_at ? $b->verified_at->format('d/m/Y H:i') : 'Seidauk' }}</td>
                            <td class="text-end">
                                <form action="{{ route('security_center.backup.verify', $b->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-success">Verifika Integridade</button>
                                </form>
                                <a href="{{ route('konfigurasaun_sistema.backup.download', $b->id) }}" class="btn btn-sm btn-outline-primary">Download</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-4 text-muted">Seidauk iha backup rejistadu iha database.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- SECTION 9: VULNERABILITY ASSESSMENT REPORT -->
    @if($activeSection === 'vulns')
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-bug-fill text-danger me-2"></i>9. Relatóriu Avaliasaun Vulnerabilidade (Risk Register)</h6>
        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Vulnerabilidade</th>
                        <th>Módulu</th>
                        <th>Risku</th>
                        <th>Status</th>
                        <th>Solusaun / Mitigasaun</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($vulnFindings as $v)
                        @php
                            $rBadge = match($v['risk']) {
                                'CRITICAL' => 'bg-danger',
                                'HIGH' => 'bg-warning text-dark',
                                'MEDIUM' => 'bg-info text-dark',
                                default => 'bg-secondary',
                            };
                        @endphp
                        <tr>
                            <td class="font-monospace fw-bold">{{ $v['id'] }}</td>
                            <td class="fw-semibold text-dark">{{ $v['name'] }}</td>
                            <td>{{ $v['module'] }}</td>
                            <td><span class="badge {{ $rBadge }}">{{ $v['risk'] }}</span></td>
                            <td><span class="badge {{ str_starts_with($v['status'], 'FIXED') ? 'bg-success' : 'bg-warning text-dark' }}">{{ $v['status'] }}</span></td>
                            <td class="text-muted">{{ $v['solution'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- SECTION 10: SECURITY CONFIGURATION -->
    @if($activeSection === 'config')
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-sliders text-primary me-2"></i>10. Konfigurasaun Seguransa Atuál</h6>
        @include('konfigurasaun_sistema.partials.seguransa', ['settings' => ['security' => $secSettings]])
    </div>
    @endif

    <!-- SECTION 11: SECURITY AUDIT HISTORY -->
    @if($activeSection === 'history')
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-clock-history text-primary me-2"></i>11. Istóriku Avaliasaun Seguransa</h6>
        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Data Scan</th>
                        <th>Ezekuta Husi</th>
                        <th>Pontuasaun</th>
                        <th>PASS</th>
                        <th>WARNING</th>
                        <th>FAIL</th>
                        <th>NOT TESTED</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($assessments as $a)
                        <tr>
                            <td class="font-monospace">{{ $a->created_at ? $a->created_at->format('d/m/Y H:i:s') : '-' }}</td>
                            <td>{{ $a->runner?->name ?? 'Sistema' }}</td>
                            <td><span class="badge bg-primary">{{ $a->overall_score }}%</span></td>
                            <td><span class="badge bg-success">{{ $a->pass_count }}</span></td>
                            <td><span class="badge bg-warning text-dark">{{ $a->warning_count }}</span></td>
                            <td><span class="badge bg-danger">{{ $a->fail_count }}</span></td>
                            <td><span class="badge bg-secondary">{{ $a->not_tested_count }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted">Seidauk iha istóriku scan. Klike "Run Security Scan" iha leten.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection
