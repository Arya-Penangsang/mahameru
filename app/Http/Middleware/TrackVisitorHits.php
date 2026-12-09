<?php

namespace App\Http\Middleware;

use App\Models\VisitorHit;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackVisitorHits
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Hanya lacak request GET non-AJAX pada halaman publik
        if ($request->isMethod('GET') && !$request->ajax() && !$request->is('admin*', 'captcha*', 'api*')) {
            try {
                $sessionKey = 'hit_recorded_' . now()->toDateString();
                if (!$request->session()->has($sessionKey)) {
                    VisitorHit::recordHit($request->ip(), $request->userAgent());
                    $request->session()->put($sessionKey, true);
                }
            } catch (\Throwable $e) {
                // Silently ignore if tracking encounters DB hiccups to avoid breaking user response
            }
        }

        return $response;
    }
}
