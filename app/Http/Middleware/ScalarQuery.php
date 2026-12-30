<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Tidak ada halaman yang menerima parameter alamat berbentuk larik; ?q[]=a sebelumnya membuat galat 500. */
class ScalarQuery
{
    public function handle(Request $request, Closure $next)
    {
        foreach ($request->query->all() as $key => $value) {
            if (is_array($value)) {
                $request->query->remove($key);
            }
        }

        return $next($request);
    }
}
