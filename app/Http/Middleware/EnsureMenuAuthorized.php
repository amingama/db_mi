<?php

namespace App\Http\Middleware;

use App\Models\MenuAuthorization;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureMenuAuthorized
{
    /**
     * Handle an incoming request for a protected menu module.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $menuKey): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Favor halo login uluk atu bele asesu sistema.');
        }

        // Superadmin always has full access
        if ($user->isSuperAdmin()) {
            return $next($request);
        }

        // Verify explicit Superadmin approval and active status in MySQL
        if (!MenuAuthorization::isAuthorized($user, $menuKey)) {
            MenuAuthorization::recordAttemptIfMissing($user, $menuKey);

            $message = MenuAuthorization::UNAUTHORIZED_MESSAGE;

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success'      => false,
                    'unauthorized' => true,
                    'menu_key'     => $menuKey,
                    'message'      => $message,
                ], 403);
            }

            return redirect()->route('dashboard')->with('menu_auth_error', $message);
        }

        return $next($request);
    }
}
