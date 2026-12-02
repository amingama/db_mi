<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\AttendancePermission;

class AttendanceAuthorizationMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Favor halo login uluk atu bele asesu sistema.');
        }

        $user = auth()->user();

        // Check if user is authorized via AttendancePermission
        if (!AttendancePermission::isUserAuthorized($user)) {
            $msg = 'Ita-boot seidauk hetan autorizasaun husi Super Administrador atu asesu Módulo Absénsia.';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 403);
            }
            return redirect()->route('dashboard')->with('error', $msg);
        }

        return $next($request);
    }
}
