<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);
        $response->headers->set('Content-Security-Policy', "frame-ancestors 'self'");
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        if ($request->is('operator*', 'admin*', 'pkm/admin*', 'prestasi/admin*', 'live-chat/operator*')) {
            $response->headers->set('Cache-Control', 'no-store, private, max-age=0');
        }

        return $response;
    }
}
