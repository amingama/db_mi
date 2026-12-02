<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeadersMiddleware
{
    /**
     * Append defense-in-depth HTTP security headers to all web responses.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Optional HTTPS enforcement in non-local deployments when configured
        try {
            $host = $request->getHost();
            $isLocal = in_array($host, ['localhost', '127.0.0.1', '::1'], true);
            if (!$isLocal && !$request->isSecure() && \App\Models\SystemSetting::get('force_ssl_redirect')) {
                return redirect()->secure($request->getRequestUri(), 301);
            }
        } catch (\Throwable $e) {
            // Do not block requests if settings table is not yet initialized
        }

        $response = $next($request);

        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-XSS-Protection', '0');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(self), geolocation=(self), microphone=()');

        $csp = implode('; ', [
            "default-src 'self'",
            "script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://unpkg.com",
            "style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://unpkg.com",
            "img-src 'self' data: blob: https://ui-avatars.com https://*.tile.openstreetmap.org https://unpkg.com",
            "font-src 'self' data: https://cdn.jsdelivr.net",
            "connect-src 'self' https://cdn.jsdelivr.net https://unpkg.com",
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'self'",
        ]);
        $response->headers->set('Content-Security-Policy', $csp);

        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }
}
