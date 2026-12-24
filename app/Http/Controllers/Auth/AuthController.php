<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view(config('simak.mode') === 'simak' ? 'auth.simak-required' : 'auth.login');
    }

    public function login(Request $request)
    {
        // Dalam mode SIMAK, hanya login operator lokal yang dibuka.
        abort_if(config('simak.mode') === 'simak' && ! $request->routeIs('operator.login.attempt'), 404);

        $credentials = $request->validate(['email' => ['required', 'string', 'max:255'], 'password' => ['required', 'string']]);

        // Pembatasan percobaan masuk (per email + IP) untuk mencegah tebak kata sandi.
        $throttleKey = Str::lower($credentials['email']).'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            throw ValidationException::withMessages(['email' => 'Terlalu banyak percobaan masuk. Coba lagi dalam '.RateLimiter::availableIn($throttleKey).' detik.']);
        }

        $identity = $this->identity($credentials['email']);
        $user = User::query()
            ->where(array_key_first($identity), reset($identity))
            ->where('is_active', true)
            ->when($request->routeIs('operator.login.attempt'), fn ($q) => $q->where('role', 'admin'))
            ->first();

        if (! $user || ! $this->verifyPassword($user, $credentials['password'])) {
            RateLimiter::hit($throttleKey, 60);
            throw ValidationException::withMessages(['email' => 'NIM/email atau kata sandi salah, atau akun tidak aktif.']);
        }
        RateLimiter::clear($throttleKey);

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        if (Auth::user()->isAdmin() && $request->routeIs('operator.login.attempt')) {
            return redirect()->intended(route('operator.dashboard'));
        }

        return redirect()->intended(route(Auth::user()->role->dashboardRoute()));
    }

    /** Email dipakai apa adanya; selain itu dianggap NIM mahasiswa. Role tetap dibaca dari database. */
    private function identity(string $value): array
    {
        if (str_contains($value, '@')) {
            return ['email' => $value];
        }

        return ['id' => StudentProfile::where('nim', $value)->value('user_id') ?? 0];
    }

    private function verifyPassword(User $user, string $password): bool
    {
        $hash = $user->getAuthPassword();
        $algorithm = password_get_info($hash)['algoName'] ?? 'unknown';

        if (! in_array($algorithm, ['bcrypt', 'argon2i', 'argon2id'], true) || ! password_verify($password, $hash)) {
            return false;
        }

        if (Hash::needsRehash($hash)) {
            $user->forceFill(['password' => Hash::make($password)])->save();
        }

        return true;
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Dalam mode SIMAK, sesi utama ada di SIMAK-NG: kembali ke portal.
        if (config('simak.mode') === 'simak') {
            return redirect()->away(config('simak.portal_url'));
        }

        return redirect()->route('operator.login');
    }
}
