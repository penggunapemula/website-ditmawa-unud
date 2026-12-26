<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class OperatorOnly
{
    public function handle(Request $request, Closure $next)
    {
        abort_unless($request->user()?->isOperator(), 403, 'Halaman ini khusus operator.');

        return $next($request);
    }
}
