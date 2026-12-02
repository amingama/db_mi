<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Favor halo login uluk atu bele asesu sistema.');
        }

        $user = auth()->user();

        // Superadmin has access to everything
        if ($user->role === 'superadmin') {
            return $next($request);
        }

        if (!in_array($user->role, $roles)) {
            abort(403, 'Ita-boot la iha autorizasaun (permissaun) atu asesu pajina ne\'e. Papél ita-boot nian: ' . $user->role_label);
        }

        return $next($request);
    }
}
