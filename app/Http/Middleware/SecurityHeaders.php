<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Handle an incoming request and apply security hardening.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $uri = $request->getRequestUri();

        // 1. Block access to hidden/dotfiles (e.g., /.htaccess, /.env, /.git)
        if (preg_match('/^\/\./', $uri) || str_contains($uri, '/.')) {
            abort(403, 'Akses ke konfigurasi berkas ditolak.');
        }

        // 2. Restrict HTTP OPTIONS if not an explicit CORS preflight
        if ($request->isMethod('OPTIONS')) {
            return response('Method Not Allowed', 405, [
                'Allow' => 'GET, POST, PUT, DELETE, PATCH',
            ]);
        }

        // Strip X-Powered-By from PHP header pool
        if (function_exists('header_remove') && !headers_sent()) {
            @header_remove('X-Powered-By');
        }

        /** @var Response $response */
        $response = $next($request);

        // Remove PHP header from response headers
        $response->headers->remove('X-Powered-By');

        // Security Headers
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        // Content Security Policy
        $csp = "default-src 'self' 'unsafe-inline' 'unsafe-eval' data: blob: https:; " .
               "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.jsdelivr.net https://code.jquery.com https://unpkg.com; " .
               "style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://fonts.googleapis.com https://unpkg.com; " .
               "font-src 'self' data: https://cdn.jsdelivr.net https://fonts.gstatic.com; " .
               "img-src 'self' data: blob: https:; " .
               "frame-src 'self' https://www.google.com https://maps.google.com; " .
               "frame-ancestors 'self';";
        $response->headers->set('Content-Security-Policy', $csp);

        // HSTS (Strict-Transport-Security)
        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }
}
