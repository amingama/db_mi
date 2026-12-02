<?php

namespace App\Http\Middleware;

use App\Models\MenuAuthorization;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureKartaDigitalAuthorized
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Favor halo login uluk atu bele asesu sistema.');
        }

        // Super Admin always authorized
        if ($user->isSuperAdmin()) {
            return $next($request);
        }

        // Require explicit Superadmin approval & active status for Karta Digital
        if (!MenuAuthorization::isAuthorized($user, MenuAuthorization::MENU_KARTA_DIGITAL)) {
            MenuAuthorization::recordAttemptIfMissing($user, MenuAuthorization::MENU_KARTA_DIGITAL);

            $message = MenuAuthorization::UNAUTHORIZED_MESSAGE;

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success'      => false,
                    'unauthorized' => true,
                    'menu_key'     => MenuAuthorization::MENU_KARTA_DIGITAL,
                    'message'      => $message,
                ], 403);
            }

            return redirect()->route('dashboard')->with('menu_auth_error', $message);
        }

        return $next($request);
    }
}
