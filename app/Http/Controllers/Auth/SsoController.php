<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Support\ActivityLogger;
use App\Support\Simak\SimakIdentity;
use App\Support\Simak\SimakTokenException;
use App\Support\Simak\SimakTokenVerifier;
use App\Support\Simak\SimakUserProvisioner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Titik masuk dari SIMAK-NG: GET /sso?token=<JWT>[&to=/jalur/internal] */
class SsoController extends Controller
{
    public function consume(Request $request, SimakTokenVerifier $verifier, SimakUserProvisioner $provisioner, ActivityLogger $log)
    {
        abort_unless(config('simak.mode') === 'simak', 404);

        try {
            $claims = $verifier->verify((string) $request->query('token', ''));
            $user = $provisioner->provision(SimakIdentity::fromClaims($claims));
        } catch (SimakTokenException $e) {
            return redirect()->route('login')->with('sso_error', $e->getMessage());
        }

        Auth::login($user);
        $request->session()->regenerate();
        $log->log($user, 'auth.sso', 'Masuk melalui SIMAK-NG');

        return redirect($this->safePath($request->query('to')) ?? route($user->role->dashboardRoute()));
    }

    /** Hanya jalur internal (diawali satu "/"), mencegah open redirect. */
    private function safePath(mixed $to): ?string
    {
        $to = is_string($to) ? $to : '';

        return preg_match('#^/(?!/)[^\s\\\\]*$#', $to) ? $to : null;
    }
}
