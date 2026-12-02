<?php

namespace App\Http\Controllers;

use App\Models\SecurityIncident;
use App\Models\SecurityLoginLog;
use App\Models\SystemAuditLog;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login'    => 'required|string|max:255',
            'password' => 'required|string|max:255',
        ], [
            'login.required'    => 'Favor prenxé naran utilizador ka email.',
            'password.required' => 'Favor hatama password.',
        ]);

        $login = trim((string) $request->input('login'));
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $maxAttempts = 5;
        $lockoutMinutes = 15;
        try {
            $maxAttempts = max(3, (int) SystemSetting::get('max_login_attempts', 5));
            $lockoutMinutes = max(1, (int) SystemSetting::get('lockout_minutes', 15));
        } catch (\Throwable $e) {
            // Fallback to defaults
        }

        $throttleKey = 'login:' . Str::lower($login) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, $maxAttempts)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            SecurityLoginLog::logEvent('lockout', null, $login, true, "Bloqueadu durante {$seconds} segundu (Brute force protection)");
            SecurityIncident::report(
                'HIGH',
                'Brute Force / Rate Limit',
                'Tentativa Login Falla Liu Límite',
                "Identifikadór '{$login}' hetan bloqueiu temporáriu tanba tentativa login sala barak liu husi IP {$request->ip()}.",
                null
            );

            return back()->withErrors([
                'login' => "Tentativa login sala barak liu. Favor hein minutu " . ceil($seconds / 60) . " molok tenta fali.",
            ])->onlyInput('login');
        }

        $candidate = User::where($field, $login)->first();

        if (Auth::attempt([$field => $login, 'password' => $request->password], $request->filled('remember'))) {
            $user = Auth::user();
            RateLimiter::clear($throttleKey);

            if ($user->status !== 'Ativu') {
                Auth::logout();
                SecurityLoginLog::logEvent('inactive_blocked', $user->id, $login, true, 'Konta inativu tenta tama ba sistema');
                SecurityIncident::report(
                    'MEDIUM',
                    'Access Control',
                    'Tentativa Login ho Konta Inativu',
                    "Utilizadór '{$user->username}' (status: {$user->status}) tenta halo login husi IP {$request->ip()}.",
                    $user->id
                );
                return back()->with('error', 'Konta utilizador ne\'e inativu hela. Favor kontaktu Super Administrador.');
            }

            // If 2FA / MFA is enabled on this account, issue OTP challenge before finalizing session
            if ($user->two_factor_enabled) {
                $remember = $request->filled('remember');
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                $this->issueMfaOtp($user);
                $request->session()->put('mfa_pending_user_id', $user->id);
                $request->session()->put('mfa_remember', $remember);

                return redirect()->route('mfa.verify')
                    ->with('info', 'Kódigu verifikasaun 2FA (OTP) haruka ona ba ita-nia email ofisiál.');
            }

            return $this->finalizeSuccessfulLogin($request, $user, $login);
        }

        // Record failed login attempt
        RateLimiter::hit($throttleKey, $lockoutMinutes * 60);
        $attempts = RateLimiter::attempts($throttleKey);
        $isSuspicious = $attempts >= 3;

        SecurityLoginLog::logEvent(
            'login_failed',
            $candidate?->id,
            $login,
            $isSuspicious,
            "Kredensiál sala (Tentativa #{$attempts})"
        );
        SystemAuditLog::record('Login Falla', 'auth', null, ['identifier' => $login, 'attempt' => $attempts], $candidate?->id);

        if ($attempts === 3) {
            SecurityIncident::report(
                'MEDIUM',
                'Authentication',
                'Detesaun Tentativa Login Repetidu Falla',
                "Tentativa login sala dala {$attempts} ba '{$login}' husi IP {$request->ip()}.",
                $candidate?->id
            );
        }

        return back()->withErrors([
            'login' => 'Kredensiál la loos. Naran utilizador ka password sala.',
        ])->onlyInput('login');
    }

    private function finalizeSuccessfulLogin(Request $request, User $user, ?string $identifier = null)
    {
        $currentIp = $request->ip();
        $hasPriorLogin = SecurityLoginLog::where('user_id', $user->id)
            ->where('event_type', 'login_success')
            ->exists();
        $knownIp = SecurityLoginLog::where('user_id', $user->id)
            ->where('event_type', 'login_success')
            ->where('ip_address', $currentIp)
            ->exists();

        $isNewIp = $hasPriorLogin && !$knownIp;

        $user->update(['last_login_at' => now()]);
        $request->session()->regenerate();
        $request->session()->put('last_activity_ts', time());

        SecurityLoginLog::logEvent(
            'login_success',
            $user->id,
            $identifier ?? $user->username,
            $isNewIp,
            $isNewIp ? "Login susesu husi IP foun: {$currentIp}" : 'Login susesu'
        );
        SystemAuditLog::record('Login Susesu', 'auth', null, ['ip' => $currentIp, 'new_ip' => $isNewIp], $user->id);

        if ($isNewIp) {
            SecurityIncident::report(
                'LOW',
                'Suspicious Login',
                'Login husi Enderezu IP Foun',
                "Utilizadór '{$user->name}' halo login husi IP foun ({$currentIp}).",
                $user->id
            );
        }

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Benvindu mai Sistema Baze de Dadus Ministério do Interior, ' . $user->name . '!');
    }

    private function maskEmail(string $email): string
    {
        if (!str_contains($email, '@')) {
            return '***';
        }
        [$local, $domain] = explode('@', $email, 2);
        $prefix = mb_substr($local, 0, min(2, mb_strlen($local)));
        return $prefix . str_repeat('*', max(3, mb_strlen($local) - 2)) . '@' . $domain;
    }

    private function issueMfaOtp(User $user): void
    {
        $otp = (string) random_int(100000, 999999);
        $user->two_factor_otp_code = Hash::make($otp);
        $user->two_factor_otp_expires_at = now()->addMinutes(10);
        $user->save();

        session(['mfa_target_email' => $this->maskEmail((string) $user->email)]);

        // Apply dynamic SMTP settings from SystemSetting if configured
        $smtpConfigured = false;
        try {
            $emailCfg = SystemSetting::where('group', 'email')->pluck('value', 'key');
            if (($emailCfg['mail_driver'] ?? '') === 'smtp' && !empty($emailCfg['mail_host']) && !empty($emailCfg['mail_username']) && !empty($emailCfg['mail_password'])) {
                config([
                    'mail.default'                 => 'smtp',
                    'mail.mailers.smtp.host'       => $emailCfg['mail_host'],
                    'mail.mailers.smtp.port'       => (int) ($emailCfg['mail_port'] ?? 587),
                    'mail.mailers.smtp.username'   => $emailCfg['mail_username'],
                    'mail.mailers.smtp.password'   => $emailCfg['mail_password'],
                    'mail.mailers.smtp.encryption' => ($emailCfg['mail_encryption'] ?? 'tls') === 'none' ? null : ($emailCfg['mail_encryption'] ?? 'tls'),
                    'mail.from.address'            => $emailCfg['mail_from_address'] ?? config('mail.from.address'),
                    'mail.from.name'               => $emailCfg['mail_from_name'] ?? config('mail.from.name'),
                ]);
                $smtpConfigured = true;
            }
        } catch (\Throwable $e) {
            // Fall back to .env mail configuration
        }

        $mailer = (string) config('mail.default', 'log');
        $sentOverSmtp = false;

        try {
            $appName = SystemSetting::get('app_name', 'SISTEMA DB_MI');
            Mail::raw(
                "Olá {$user->name},\n\nIta-boot nia kódigu verifikasaun 2FA (OTP) mak: {$otp}\n\nKódigu ne'e válidu durante minutu 10. Keta fahe kódigu ne'e ba ema seluk.\n\n{$appName}",
                function ($msg) use ($user, $appName) {
                    $msg->to($user->email)->subject("Kódigu Verifikasaun 2FA - {$appName}");
                }
            );
            $sentOverSmtp = ($smtpConfigured || !in_array($mailer, ['log', 'array'], true));
        } catch (\Throwable $e) {
            $sentOverSmtp = false;
        }

        if (!$sentOverSmtp && app()->environment('local', 'testing')) {
            session(['mfa_dev_otp' => $otp]);
        } else {
            session()->forget('mfa_dev_otp');
        }
    }

    public function showMfaForm(Request $request)
    {
        if (!$request->session()->has('mfa_pending_user_id')) {
            return redirect()->route('login');
        }
        return view('auth.mfa-verify');
    }

    public function verifyMfa(Request $request)
    {
        $userId = $request->session()->get('mfa_pending_user_id');
        if (!$userId) {
            return redirect()->route('login')->with('error', 'Sesaun 2FA expiradu. Favor halo login fali.');
        }

        $request->validate([
            'otp_code' => 'required|digits:6',
        ], [
            'otp_code.required' => 'Favor hatama kódigu OTP díjitu 6.',
            'otp_code.digits'   => 'Kódigu OTP tenke iha díjitu 6.',
        ]);

        $throttleKey = 'mfa:' . $userId . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            SecurityIncident::report('HIGH', 'MFA Brute Force', 'Tentativa OTP 2FA Falla Barak Liu', "MFA lockout ba user ID {$userId}", (int) $userId);
            return back()->withErrors(['otp_code' => 'Tentativa kódigu OTP sala barak liu. Favor hein minutu 5.']);
        }

        $user = User::find($userId);
        if (!$user || $user->status !== 'Ativu') {
            $request->session()->forget(['mfa_pending_user_id', 'mfa_remember']);
            return redirect()->route('login')->with('error', 'Konta la válidu.');
        }

        if (!$user->two_factor_otp_code || !$user->two_factor_otp_expires_at || $user->two_factor_otp_expires_at->isPast()) {
            return back()->withErrors(['otp_code' => 'Kódigu OTP expiradu ona. Favor klike "Haruka Fali Kódigu".']);
        }

        if (!Hash::check($request->otp_code, $user->two_factor_otp_code)) {
            RateLimiter::hit($throttleKey, 300);
            SecurityLoginLog::logEvent('mfa_failed', $user->id, $user->username, true, 'Kódigu OTP 2FA sala');
            return back()->withErrors(['otp_code' => 'Kódigu OTP la loos.']);
        }

        RateLimiter::clear($throttleKey);
        $user->two_factor_otp_code = null;
        $user->two_factor_otp_expires_at = null;
        $user->save();

        $remember = (bool) $request->session()->pull('mfa_remember', false);
        $request->session()->forget(['mfa_pending_user_id', 'mfa_dev_otp', 'mfa_target_email']);

        Auth::login($user, $remember);
        SecurityLoginLog::logEvent('mfa_success', $user->id, $user->username, false, 'Verifikasaun 2FA susesu');

        return $this->finalizeSuccessfulLogin($request, $user, $user->username);
    }

    public function resendMfa(Request $request)
    {
        $userId = $request->session()->get('mfa_pending_user_id');
        if (!$userId) {
            return redirect()->route('login');
        }

        $throttleKey = 'mfa_resend:' . $userId;
        if (RateLimiter::tooManyAttempts($throttleKey, 3)) {
            return back()->withErrors(['otp_code' => 'Favor hein minutu 2 molok haruka fali kódigu OTP.']);
        }
        RateLimiter::hit($throttleKey, 120);

        $user = User::find($userId);
        if ($user) {
            $this->issueMfaOtp($user);
        }

        return back()->with('info', 'Kódigu OTP foun haruka ona ba ita-nia email.');
    }

    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $throttleKey = 'pwd_reset:' . $request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            return back()->withErrors(['email' => 'Pedido reset barak liu. Favor hein minutu balun.']);
        }
        RateLimiter::hit($throttleKey, 300);

        $user = User::where('email', $request->email)->where('status', 'Ativu')->first();
        if ($user) {
            $plainToken = Str::random(64);
            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $user->email],
                ['token' => Hash::make($plainToken), 'created_at' => now()]
            );

            $resetUrl = route('password.reset', ['token' => $plainToken, 'email' => $user->email]);
            try {
                $appName = SystemSetting::get('app_name', 'SISTEMA DB_MI');
                Mail::raw(
                    "Olá {$user->name},\n\nIta-boot husu atu troka password.\nKlik link tuir mai (válidu minutu 60):\n{$resetUrl}\n\nSe la'ós ita-boot mak husu, ignora mensajen ne'e.",
                    function ($msg) use ($user, $appName) {
                        $msg->to($user->email)->subject("Reset Password - {$appName}");
                    }
                );
            } catch (\Throwable $e) {
                // Keep generic response
            }

            SystemAuditLog::record('Pedido Reset Password', 'auth', null, ['email' => $user->email], $user->id);
        }

        // Always return identical generic message to prevent email enumeration
        return back()->with('success', 'Se email ne\'e rejistadu no ativu, link reset password haruka ona.');
    }

    public function showResetPasswordForm(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $minLen = 12;
        try {
            $minLen = max(12, (int) SystemSetting::get('password_min_length', 12));
        } catch (\Throwable $e) {
            $minLen = 12;
        }

        $request->validate([
            'token'    => 'required|string',
            'email'    => 'required|email',
            'password' => ['required', 'confirmed', Password::min($minLen)->mixedCase()->numbers()->symbols()],
        ], [
            'password.min' => "Password foun tenke iha mínimu karákter {$minLen} ho letra boot/ki'ik, númeru no símbolu.",
        ]);

        $record = DB::table('password_reset_tokens')->where('email', $request->email)->first();
        if (!$record || \Carbon\Carbon::parse($record->created_at)->addMinutes(60)->isPast() || !Hash::check($request->token, $record->token)) {
            return back()->withErrors(['email' => 'Token reset password inválidu ka expiradu ona.']);
        }

        $user = User::where('email', $request->email)->where('status', 'Ativu')->first();
        if (!$user) {
            return back()->withErrors(['email' => 'Utilizadór la hetan ka inativu.']);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        SecurityLoginLog::logEvent('password_reset', $user->id, $user->email, false, 'Password reset via token');
        SystemAuditLog::record('Reset Password ho Token', 'auth', null, ['email' => $user->email], $user->id);

        return redirect()->route('login')->with('success', 'Password foun salva ona. Favor halo login ho password foun.');
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        if ($user) {
            SecurityLoginLog::logEvent('logout', $user->id, $user->username ?? $user->email, false, 'Logout manuál');
            SystemAuditLog::record('Logout', 'auth', null, null, $user->id);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Ita-boot sai ona husi sistema ho susessu.');
    }
}
