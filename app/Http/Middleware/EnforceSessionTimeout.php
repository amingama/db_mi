<?php

namespace App\Http\Middleware;

use App\Models\SecurityLoginLog;
use App\Models\SystemAuditLog;
use App\Models\SystemSetting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnforceSessionTimeout
{
    /**
     * Enforce configurable idle session timeout on authenticated requests.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $timeoutMinutes = 120;
            try {
                $timeoutMinutes = max(15, min(1440, (int) SystemSetting::get('session_lifetime_minutes', 120)));
            } catch (\Throwable $e) {
                $timeoutMinutes = (int) config('session.lifetime', 120);
            }

            $lastActivity = $request->session()->get('last_activity_ts');
            $now = time();

            if ($lastActivity && ($now - (int) $lastActivity) > ($timeoutMinutes * 60)) {
                $user = Auth::user();
                SecurityLoginLog::logEvent('session_timeout', $user?->id, $user?->username ?? $user?->email, false, "Idle > {$timeoutMinutes} min");
                SystemAuditLog::record('Sesaun Expiradu (Idle Timeout)', 'auth', null, ['timeout_minutes' => $timeoutMinutes], $user?->id);

                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json(['message' => 'Sesaun expiradu tanba inativu. Favor halo login fali.'], 401);
                }

                return redirect()->route('login')
                    ->with('error', 'Ita-boot nia sesaun expiradu tanba inativu. Favor halo login fali.');
            }

            $request->session()->put('last_activity_ts', $now);
        }

        return $next($request);
    }
}
