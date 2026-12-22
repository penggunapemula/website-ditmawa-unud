<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Mengatur siapa yang boleh membingkai aplikasi: hanya SIMAK-NG bila mode tertanam aktif, selain itu hanya diri sendiri. */
class FrameProtection
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $ancestors = config('simak.embedded.enabled')
            ? "'self' ".config('simak.embedded.frame_ancestors')
            : "'self'";
        $response->headers->set('Content-Security-Policy', "frame-ancestors $ancestors");
        $response->headers->remove('X-Frame-Options');

        return $response;
    }
}
