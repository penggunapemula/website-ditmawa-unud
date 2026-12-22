<?php

namespace App\Support\Simak;

use Illuminate\Support\Facades\Cache;

/**
 * Memverifikasi JWT HS256 dari SIMAK-NG tanpa pustaka tambahan.
 * Pemeriksaan: algoritma, tanda tangan, exp (wajib), umur maksimum, nbf, iss, aud, dan pemakaian tunggal (jti).
 */
class SimakTokenVerifier
{
    /** @return array<string,mixed> klaim yang sudah tervalidasi */
    public function verify(string $jwt): array
    {
        $secret = (string) config('simak.sso.secret');
        if ($secret === '') {
            throw new SimakTokenException('Integrasi SIMAK-NG belum dikonfigurasi (SIMAK_SSO_SECRET kosong).');
        }

        $parts = explode('.', trim($jwt));
        if (count($parts) !== 3 || in_array('', $parts, true)) {
            throw new SimakTokenException('Token tidak valid.');
        }
        [$h, $p, $s] = $parts;

        $header = json_decode((string) $this->b64d($h), true);
        if (! is_array($header) || ($header['alg'] ?? null) !== 'HS256') {
            throw new SimakTokenException('Algoritma token tidak didukung.');
        }

        $expected = hash_hmac('sha256', "$h.$p", $secret, true);
        $given = $this->b64d($s);
        if ($given === false || ! hash_equals($expected, $given)) {
            throw new SimakTokenException('Tanda tangan token tidak valid.');
        }

        $claims = json_decode((string) $this->b64d($p), true);
        if (! is_array($claims)) {
            throw new SimakTokenException('Isi token tidak valid.');
        }

        $this->validateClaims($claims);

        return $claims;
    }

    /** @param array<string,mixed> $c */
    private function validateClaims(array $c): void
    {
        $now = time();
        $leeway = (int) config('simak.sso.leeway');
        $max = (int) config('simak.sso.max_lifetime');

        if (! isset($c['exp']) || ! is_numeric($c['exp'])) {
            throw new SimakTokenException('Token tidak memiliki masa berlaku.');
        }
        if ($now - $leeway >= (int) $c['exp']) {
            throw new SimakTokenException('Token sudah kedaluwarsa. Silakan buka ulang dari SIMAK-NG.');
        }
        if ((int) $c['exp'] > $now + $max + $leeway) {
            throw new SimakTokenException('Masa berlaku token terlalu panjang.');
        }
        if (isset($c['nbf']) && (int) $c['nbf'] > $now + $leeway) {
            throw new SimakTokenException('Token belum berlaku.');
        }
        if (($iss = config('simak.sso.issuer')) && ($c['iss'] ?? null) !== $iss) {
            throw new SimakTokenException('Penerbit token tidak dikenali.');
        }
        if (($aud = config('simak.sso.audience')) && ! in_array($aud, (array) ($c['aud'] ?? []), true)) {
            throw new SimakTokenException('Token bukan ditujukan untuk aplikasi ini.');
        }

        $jti = $c['jti'] ?? null;
        if ($jti === null || $jti === '') {
            if (config('simak.sso.require_jti')) {
                throw new SimakTokenException('Token tidak memiliki pengenal (jti).');
            }

            return;
        }
        // Cache::add atomik: false bila jti sudah pernah dipakai.
        if (! Cache::add('simak:jti:'.hash('sha256', (string) $jti), 1, $max + 2 * $leeway)) {
            throw new SimakTokenException('Token sudah pernah digunakan. Silakan buka ulang dari SIMAK-NG.');
        }
    }

    private function b64d(string $v): string|false
    {
        return base64_decode(strtr($v, '-_', '+/').str_repeat('=', (4 - strlen($v) % 4) % 4), true);
    }

    /** Membuat token (untuk pengujian, perintah simak:token, dan contoh sisi SIMAK). */
    public static function issue(array $claims, ?string $secret = null): string
    {
        $b64 = fn (string $v) => rtrim(strtr(base64_encode($v), '+/', '-_'), '=');
        $head = $b64(json_encode(['alg' => 'HS256', 'typ' => 'JWT']));
        $body = $b64(json_encode($claims));
        $sig = $b64(hash_hmac('sha256', "$head.$body", $secret ?? (string) config('simak.sso.secret'), true));

        return "$head.$body.$sig";
    }
}
