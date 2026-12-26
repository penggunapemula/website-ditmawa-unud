<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Keluar otomatis bila operator tidak aktif melewati batas waktu. */
class IdleLogout
{
    public function handle(Request $request, Closure $next)
    {
        $limit = (int) config('operator.idle_minutes') * 60;
        $last = $request->session()->get('last_seen');

        if ($last && now()->timestamp - $last > $limit) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return $request->expectsJson()
                ? response()->json(['message' => 'Sesi berakhir.'], 401)
                : redirect()->route('operator.login')->with('status', 'Anda keluar otomatis karena lama tidak aktif.');
        }

        // Polling latar (live chat) tidak boleh memperpanjang sesi.
        if (! $request->expectsJson()) {
            $request->session()->put('last_seen', now()->timestamp);
        }

        return $next($request);
    }
}
