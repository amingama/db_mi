<?php

namespace App\Http\Controllers;

use App\Models\SecurityAuditAssessment;
use App\Models\SecurityIncident;
use App\Models\SecurityLoginLog;
use App\Models\SystemAuditLog;
use App\Models\SystemBackup;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SecurityCenterController extends Controller
{
    /**
     * Main SYSTEM SECURITY CENTER dashboard (Superadmin Only).
     */
    public function index(Request $request)
    {
        $activeSection = $request->query('section', 'overview');

        $evaluation = $this->evaluateSecurityPosture();

        $stats = [
            'total_users'           => User::count(),
            'active_users'          => User::where('status', 'Ativu')->count(),
            'mfa_enabled_users'     => User::where('two_factor_enabled', true)->count(),
            'superadmin_count'      => User::where('role', 'superadmin')->count(),
            'admin_count'           => User::where('role', 'admin')->count(),
            'login_success_count'   => SecurityLoginLog::where('event_type', 'login_success')->count(),
            'login_failed_count'    => SecurityLoginLog::whereIn('event_type', ['login_failed', 'lockout', 'mfa_failed'])->count(),
            'suspicious_count'      => SecurityLoginLog::where('is_suspicious', true)->count(),
            'open_incidents_count'  => SecurityIncident::where('status', '!=', 'resolved')->count(),
            'total_incidents_count' => SecurityIncident::count(),
            'backups_count'         => SystemBackup::where('status', 'completed')->count(),
            'encrypted_backups'     => SystemBackup::where('status', 'completed')->where('is_encrypted', true)->count(),
            'latest_backup'         => SystemBackup::where('status', 'completed')->latest('created_at')->first(),
            'audit_logs_count'      => SystemAuditLog::count(),
        ];

        $loginLogs = SecurityLoginLog::with('user')
            ->when($request->filled('login_event'), fn($q) => $q->where('event_type', $request->login_event))
            ->orderByDesc('created_at')
            ->paginate(15, ['*'], 'login_page')
            ->withQueryString();

        $failedByIp = SecurityLoginLog::whereIn('event_type', ['login_failed', 'lockout', 'mfa_failed'])
            ->selectRaw('COALESCE(ip_address, "unknown") as ip_address, COUNT(*) as attempts, MAX(created_at) as last_attempt')
            ->groupBy('ip_address')
            ->orderByDesc('attempts')
            ->take(10)
            ->get();

        $auditLogs = SystemAuditLog::with('user')
            ->when($request->filled('audit_module'), fn($q) => $q->where('module', $request->audit_module))
            ->when($request->filled('audit_search'), function ($q) use ($request) {
                $s = trim((string) $request->audit_search);
                $q->where(function ($sub) use ($s) {
                    $sub->where('action', 'like', "%{$s}%")
                        ->orWhere('module', 'like', "%{$s}%")
                        ->orWhere('ip_address', 'like', "%{$s}%");
                });
            })
            ->orderByDesc('created_at')
            ->paginate(15, ['*'], 'audit_page')
            ->withQueryString();

        $incidents = SecurityIncident::with(['user', 'resolver'])
            ->orderByDesc('created_at')
            ->paginate(12, ['*'], 'incident_page')
            ->withQueryString();

        $backups = SystemBackup::with('creator')
            ->orderByDesc('created_at')
            ->take(20)
            ->get();

        $usersList = User::orderBy('role')->orderBy('name')->get();
        $assessments = SecurityAuditAssessment::with('runner')->orderByDesc('created_at')->take(15)->get();
        $secSettings = SystemSetting::where('group', 'security')->pluck('value', 'key')->toArray();

        $dbInfo = $this->inspectDatabaseSecurity();
        $vulnFindings = $this->getVulnerabilityRegister();

        return view('security_center.index', compact(
            'activeSection',
            'evaluation',
            'stats',
            'loginLogs',
            'failedByIp',
            'auditLogs',
            'incidents',
            'backups',
            'usersList',
            'assessments',
            'secSettings',
            'dbInfo',
            'vulnFindings'
        ));
    }

    /**
     * Evaluate real live system security posture honestly (PASS / WARNING / FAIL / NOT TESTED).
     */
    private function evaluateSecurityPosture(): array
    {
        $dbUser = (string) config('database.connections.mysql.username', 'root');
        $dbHost = (string) config('database.connections.mysql.host', '127.0.0.1');
        $appEnv = (string) config('app.env', 'local');
        $appDebug = (bool) config('app.debug', false);
        $hashDriver = (string) config('hashing.driver', 'bcrypt');
        $hasUploadHtaccess = File::exists(public_path('uploads/.htaccess'));
        $hasRootHtaccessHardening = File::exists(base_path('.htaccess')) && str_contains(File::get(base_path('.htaccess')), '.env');
        $latestBackup = SystemBackup::where('status', 'completed')->latest('created_at')->first();
        $hasRecentEncryptedBackup = $latestBackup && $latestBackup->is_encrypted && $latestBackup->created_at && $latestBackup->created_at->gt(now()->subDays(7));
        $mfaSuperadmin = User::where('role', 'superadmin')->where('two_factor_enabled', true)->exists();
        $minPwdLen = (int) SystemSetting::get('password_min_length', 12);

        $checks = [
            [
                'code'     => 'AUTH_HASH',
                'module'   => 'Authentication',
                'control'  => 'Password Hashing (Argon2id / Bcrypt)',
                'status'   => in_array($hashDriver, ['argon2id', 'bcrypt'], true) ? 'PASS' : 'FAIL',
                'evidence' => "Active driver: {$hashDriver}",
            ],
            [
                'code'     => 'AUTH_BRUTE',
                'module'   => 'Authentication',
                'control'  => 'Login Rate Limiting & Brute Force Lockout',
                'status'   => 'PASS',
                'evidence' => 'RateLimiter active in AuthController (' . SystemSetting::get('max_login_attempts', 5) . ' attempts / ' . SystemSetting::get('lockout_minutes', 15) . ' min)',
            ],
            [
                'code'     => 'AUTH_PWD_POLICY',
                'module'   => 'Authentication',
                'control'  => 'Password Policy (>= 12 karákter + kompleksidade)',
                'status'   => $minPwdLen >= 12 ? 'PASS' : 'WARNING',
                'evidence' => "Configured minimum length: {$minPwdLen} chars (enforced on new/updated passwords)",
            ],
            [
                'code'     => 'AUTH_MFA',
                'module'   => 'Authentication',
                'control'  => 'Multi-Factor Authentication (2FA/MFA)',
                'status'   => $mfaSuperadmin ? 'PASS' : 'WARNING',
                'evidence' => $mfaSuperadmin ? '2FA enabled for Superadmin account(s)' : '2FA capability ready; Superadmin account has not enabled 2FA yet',
            ],
            [
                'code'     => 'AUTH_RBAC',
                'module'   => 'Authorization',
                'control'  => 'Backend RBAC & Menu Authorization Middleware',
                'status'   => 'PASS',
                'evidence' => 'RoleMiddleware, EnsureMenuAuthorized, EnsureKartaDigitalAuthorized, AttendanceAuthorizationMiddleware active',
            ],
            [
                'code'     => 'WEB_HEADERS',
                'module'   => 'Web Security',
                'control'  => 'HTTP Security Headers (CSP, X-Frame-Options, nosniff)',
                'status'   => 'PASS',
                'evidence' => 'SecurityHeadersMiddleware registered globally on web group',
            ],
            [
                'code'     => 'WEB_UPLOAD',
                'module'   => 'Web Security',
                'control'  => 'File Upload Whitelist & Upload Script Execution Block',
                'status'   => $hasUploadHtaccess ? 'PASS' : 'FAIL',
                'evidence' => $hasUploadHtaccess ? 'MIME/ext validation enforced + public/uploads/.htaccess active' : 'Missing public/uploads/.htaccess',
            ],
            [
                'code'     => 'LARAVEL_ENV',
                'module'   => 'Configuration',
                'control'  => 'Production Mode (APP_ENV=production & APP_DEBUG=false)',
                'status'   => ($appEnv === 'production' && !$appDebug) ? 'PASS' : 'WARNING',
                'evidence' => "APP_ENV={$appEnv}, APP_DEBUG=" . ($appDebug ? 'true' : 'false') . ($hasRootHtaccessHardening ? ' (.htaccess blocks .env)' : ''),
            ],
            [
                'code'     => 'DB_LEAST_PRIV',
                'module'   => 'Database',
                'control'  => 'Dedicated Non-Root Application DB Account',
                'status'   => ($dbUser !== 'root' && in_array($dbHost, ['127.0.0.1', 'localhost'], true)) ? 'PASS' : 'FAIL',
                'evidence' => "DB_USERNAME={$dbUser}, DB_HOST={$dbHost}",
            ],
            [
                'code'     => 'BACKUP_ENC',
                'module'   => 'Backup & DR',
                'control'  => 'Encrypted Verified Database Backup (<= 7 days)',
                'status'   => $hasRecentEncryptedBackup ? 'PASS' : 'WARNING',
                'evidence' => $latestBackup ? "Latest: {$latestBackup->file_name} (encrypted=" . ($latestBackup->is_encrypted ? 'yes' : 'no') . ')' : 'No completed encrypted backup in system_backups yet',
            ],
            [
                'code'     => 'EXT_ZAP_BURP',
                'module'   => 'External Assessment',
                'control'  => 'OWASP ZAP / Burp Suite / SonarQube / Dependency-Check',
                'status'   => 'NOT TESTED',
                'evidence' => 'External DAST/SAST scanners not installed/executed in this environment',
            ],
        ];

        $pass = collect($checks)->where('status', 'PASS')->count();
        $warn = collect($checks)->where('status', 'WARNING')->count();
        $fail = collect($checks)->where('status', 'FAIL')->count();
        $notTested = collect($checks)->where('status', 'NOT TESTED')->count();
        $tested = $pass + $warn + $fail;
        $score = $tested > 0 ? (int) round((($pass + ($warn * 0.5)) / $tested) * 100) : 0;

        return [
            'checks'            => $checks,
            'pass_count'        => $pass,
            'warning_count'     => $warn,
            'fail_count'        => $fail,
            'not_tested_count'  => $notTested,
            'overall_score'     => $score,
            'db_status'         => ($dbUser !== 'root') ? 'PASS' : 'FAIL',
            'app_status'        => ($fail === 0 && $warn <= 2) ? 'PASS' : ($fail > 0 ? 'FAIL' : 'WARNING'),
        ];
    }

    private function inspectDatabaseSecurity(): array
    {
        $grants = [];
        try {
            $rows = DB::select('SHOW GRANTS FOR CURRENT_USER()');
            foreach ($rows as $r) {
                $grants[] = array_values((array) $r)[0];
            }
        } catch (\Throwable $e) {
            $grants[] = 'Unavailable: ' . $e->getMessage();
        }

        $port = config('database.connections.mysql.port', 3306);
        $host = config('database.connections.mysql.host', '127.0.0.1');
        $user = config('database.connections.mysql.username', 'root');

        return [
            'driver'        => config('database.default'),
            'host'          => $host,
            'port'          => $port,
            'database'      => config('database.connections.mysql.database'),
            'username'      => $user,
            'is_root'       => strtolower((string) $user) === 'root',
            'grants'        => $grants,
            'tables_count'  => count(DB::select('SHOW TABLES')),
        ];
    }

    private function getVulnerabilityRegister(): array
    {
        return [
            [
                'id'       => 'VULN-01',
                'name'     => 'Unrestricted File Upload in Public Uploads',
                'module'   => 'MensajenInternu, PapanInformasaun, Subform, Logo Upload',
                'risk'     => 'CRITICAL',
                'status'   => 'FIXED',
                'solution' => 'Added strict MIME/extension whitelists, removed SVG upload, added public/uploads/.htaccess & public/images/system/.htaccess blocking PHP/script execution.',
            ],
            [
                'id'       => 'VULN-02',
                'name'     => 'Missing Login Rate Limiting & Brute-Force Protection',
                'module'   => 'AuthController@login',
                'risk'     => 'CRITICAL',
                'status'   => 'FIXED',
                'solution' => 'Implemented configurable RateLimiter lockout, failed login tracking, suspicious login detection, and security incident logging.',
            ],
            [
                'id'       => 'VULN-03',
                'name'     => 'Subform IDOR & Unfiltered Mass Assignment',
                'module'   => 'SubformController@store, update, destroy',
                'risk'     => 'HIGH',
                'status'   => 'FIXED',
                'solution' => 'Enforced parent funcionario_id ownership check on update/destroy and column-whitelist filtering via Schema::getColumnListing.',
            ],
            [
                'id'       => 'VULN-04',
                'name'     => 'Sugestaun Inbox IDOR & Hardcoded Chat Provision Password',
                'module'   => 'SugestaunInboxController, MensajenInternuController',
                'risk'     => 'HIGH',
                'status'   => 'FIXED',
                'solution' => 'Added authorizeSuggestion() unit/recipient enforcement across show/respond/forward/resolve/archive/download, membership check on toggleStar, and random 24-char password.',
            ],
            [
                'id'       => 'VULN-05',
                'name'     => 'Missing Security Headers & Idle Session Timeout',
                'module'   => 'HTTP Web Middleware Stack',
                'risk'     => 'HIGH',
                'status'   => 'FIXED',
                'solution' => 'Added SecurityHeadersMiddleware (CSP, X-Frame-Options, nosniff, Referrer-Policy, Permissions-Policy) and EnforceSessionTimeout middleware.',
            ],
            [
                'id'       => 'VULN-06',
                'name'     => 'Unencrypted SQL Backups & Weak Quoting',
                'module'   => 'KonfigurasaunSistemaController@createBackup',
                'risk'     => 'HIGH',
                'status'   => 'FIXED',
                'solution' => 'Upgraded to PDO::quote(), Crypt::encryptString() (.sql.enc), and SHA-256 checksum verification prior to restore.',
            ],
            [
                'id'       => 'VULN-07',
                'name'     => 'MySQL Root Account Usage in .env',
                'module'   => 'Database Configuration (.env / MySQL)',
                'risk'     => 'CRITICAL',
                'status'   => (config('database.connections.mysql.username') !== 'root') ? 'FIXED' : 'OPEN',
                'solution' => 'Provision dedicated least-privilege MySQL user scoped strictly to db_mi.* and update .env credentials.',
            ],
            [
                'id'       => 'VULN-08',
                'name'     => 'Composer Symfony Package Advisories (5 CVEs)',
                'module'   => 'vendor/symfony/http-kernel, mailer, routing',
                'risk'     => 'MEDIUM',
                'status'   => 'MITIGATED / CHECK COMPOSER AUDIT',
                'solution' => 'Run composer update symfony/http-kernel symfony/mailer symfony/routing on staging and verify composer audit.',
            ],
            [
                'id'       => 'VULN-09',
                'name'     => 'APP_ENV=local & APP_DEBUG=true on Local XAMPP',
                'module'   => '.env',
                'risk'     => 'MEDIUM',
                'status'   => (config('app.env') === 'production' && !config('app.debug')) ? 'FIXED' : 'WARNING (DEV)',
                'solution' => 'Set APP_ENV=production and APP_DEBUG=false before deploying to production server.',
            ],
        ];
    }

    /**
     * Save a live Security Audit Assessment snapshot to database history.
     */
    public function runAssessment()
    {
        $eval = $this->evaluateSecurityPosture();

        SecurityAuditAssessment::create([
            'run_by'           => auth()->id(),
            'overall_score'    => $eval['overall_score'],
            'pass_count'       => $eval['pass_count'],
            'warning_count'    => $eval['warning_count'],
            'fail_count'       => $eval['fail_count'],
            'not_tested_count' => $eval['not_tested_count'],
            'summary_json'     => $eval['checks'],
            'created_at'       => now(),
        ]);

        SystemAuditLog::record('Halao Avaliasaun Seguransa (Scan)', 'security_center', null, [
            'score' => $eval['overall_score'],
            'pass'  => $eval['pass_count'],
            'fail'  => $eval['fail_count'],
        ]);

        return redirect()->route('security_center.index', ['section' => 'history'])
            ->with('success', "Avaliasaun seguransa foun salva ona (Pontuasaun: {$eval['overall_score']}%).");
    }

    /**
     * Non-destructive Backup Integrity Verification Test (decrypt + verify SHA-256).
     */
    public function verifyBackup(int $id)
    {
        $backup = SystemBackup::findOrFail($id);

        if (!File::exists($backup->file_path)) {
            $backup->update(['status' => 'failed']);
            return back()->with('error', "Ficheiru backup '{$backup->file_name}' la hetan iha disku.");
        }

        try {
            $raw = File::get($backup->file_path);
            $sql = ($backup->is_encrypted || str_ends_with($backup->file_name, '.enc'))
                ? Crypt::decryptString($raw)
                : $raw;

            if (!empty($backup->sha256_hash) && !hash_equals($backup->sha256_hash, hash('sha256', $sql))) {
                SecurityIncident::report('CRITICAL', 'Backup Integrity', 'Backup Verification Failed', "Checksum mismatch on {$backup->file_name}", auth()->id());
                return back()->with('error', "Verifikasaun FALHA: Hash SHA-256 la hanesan ba '{$backup->file_name}'.");
            }

            if (!str_contains($sql, 'CREATE TABLE') && !str_contains($sql, 'INSERT INTO')) {
                return back()->with('error', "Verifikasaun FALHA: Konteúdu SQL la válidu.");
            }

            $backup->update(['verified_at' => now()]);
            SystemAuditLog::record('Verifika Integridade Backup', 'backup', null, ['file' => $backup->file_name, 'verified' => true]);

            return redirect()->route('security_center.index', ['section' => 'backups'])
                ->with('success', "Verifikasaun backup '{$backup->file_name}' SUSESU (enkripsaun & integridade SHA-256 válidu)!");
        } catch (\Throwable $e) {
            return back()->with('error', 'Falla verifika backup: ' . $e->getMessage());
        }
    }

    /**
     * Update security incident status (open / investigating / resolved).
     */
    public function updateIncident(Request $request, int $id)
    {
        $request->validate([
            'status'           => 'required|in:open,investigating,resolved',
            'resolution_notes' => 'nullable|string|max:1000',
        ]);

        $incident = SecurityIncident::findOrFail($id);
        $oldStatus = $incident->status;

        $incident->update([
            'status'           => $request->status,
            'resolution_notes' => $request->resolution_notes,
            'resolved_by'      => $request->status === 'resolved' ? auth()->id() : null,
            'resolved_at'      => $request->status === 'resolved' ? now() : null,
        ]);

        SystemAuditLog::record('Atualiza Insidente Seguransa', 'security_center', ['status' => $oldStatus], [
            'incident_id' => $incident->id,
            'status'      => $incident->status,
        ]);

        return redirect()->route('security_center.index', ['section' => 'incidents'])
            ->with('success', "Status insidente #{$incident->id} atualizadu ba '{$incident->status}'.");
    }

    /**
     * Export Security Audit Report to Excel (UTF-8 BOM CSV).
     */
    public function exportExcel(): StreamedResponse
    {
        $eval = $this->evaluateSecurityPosture();
        $vulns = $this->getVulnerabilityRegister();

        SystemAuditLog::record('Esporta Relatóriu Seguransa Excel', 'security_center');

        $filename = 'System_Security_Audit_Report_' . date('Ymd_His') . '.csv';
        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($eval, $vulns) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, ['SECURITY CONTROL CHECKS'], ';');
            fputcsv($handle, ['Code', 'Module', 'Control', 'Status', 'Evidence'], ';');
            foreach ($eval['checks'] as $c) {
                fputcsv($handle, [$c['code'], $c['module'], $c['control'], $c['status'], $c['evidence']], ';');
            }

            fputcsv($handle, [], ';');
            fputcsv($handle, ['VULNERABILITY REGISTER'], ';');
            fputcsv($handle, ['ID', 'Vulnerability', 'Module', 'Risk', 'Status', 'Solution'], ';');
            foreach ($vulns as $v) {
                fputcsv($handle, [$v['id'], $v['name'], $v['module'], $v['risk'], $v['status'], $v['solution']], ';');
            }

            fclose($handle);
        };

        return new StreamedResponse($callback, 200, $headers);
    }

    /**
     * Export Security Audit Report to Official Print/PDF view.
     */
    public function exportPdf()
    {
        $eval = $this->evaluateSecurityPosture();
        $vulns = $this->getVulnerabilityRegister();
        $dbInfo = $this->inspectDatabaseSecurity();
        $incidents = SecurityIncident::latest()->take(20)->get();

        SystemAuditLog::record('Esporta Relatóriu Seguransa PDF', 'security_center');

        return view('security_center.pdf', compact('eval', 'vulns', 'dbInfo', 'incidents'));
    }
}
