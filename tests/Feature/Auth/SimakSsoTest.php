<?php

use App\Enums\UserRole;
use App\Models\Faculty;
use App\Models\StudyProgram;
use App\Models\User;
use App\Support\Simak\SimakTokenVerifier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

beforeEach(function () {
    config(['simak.mode' => 'simak', 'simak.sso.secret' => 'rahasia-uji-yang-panjang-sekali-0123456789']);
    Cache::flush();
});

function ssoClaims(array $over = []): array
{
    return array_merge([
        'iss' => 'simak-ng', 'aud' => 'kemahasiswaan', 'iat' => time(), 'exp' => time() + 120, 'jti' => (string) Str::uuid(),
        'sub' => '2508561009', 'name' => 'Ni Made Contoh', 'email' => 'made@student.unud.ac.id', 'role' => 'mahasiswa',
    ], $over);
}
function ssoUrl(array $claims, ?string $secret = null, array $extra = []): string
{
    return '/sso?'.http_build_query(['token' => SimakTokenVerifier::issue($claims, $secret)] + $extra);
}

it('signs in a student straight from SIMAK without any login form', function () {
    $faculty = Faculty::create(['code' => 'FT', 'name' => 'Fakultas Teknik']);
    StudyProgram::create(['faculty_id' => $faculty->id, 'code' => 'TI', 'name' => 'Teknologi Informasi', 'level' => 'S1']);

    $this->get(ssoUrl(ssoClaims(['nim' => '2508561009', 'study_program' => 'TI', 'entry_year' => 2025])))
        ->assertRedirect(route('dashboard.mahasiswa'));

    $user = User::where('simak_id', '2508561009')->firstOrFail();
    expect($user->role)->toBe(UserRole::Mahasiswa)
        ->and($user->studentProfile->nim)->toBe('2508561009')
        ->and($user->studentProfile->studyProgram->code)->toBe('TI');
    $this->assertAuthenticatedAs($user);
    $this->get(route('dashboard.mahasiswa'))->assertOk();
});

it('maps lecturer and admin roles and reuses the same account on the next visit', function () {
    $this->get(ssoUrl(ssoClaims(['sub' => '198001', 'role' => 'dosen', 'nidn' => '0011223344', 'email' => 'd@unud.ac.id'])))->assertRedirect(route('dashboard.dosen'));
    auth()->logout();
    $this->get(ssoUrl(ssoClaims(['sub' => '198001', 'role' => 'dosen', 'name' => 'Nama Baru', 'email' => 'd@unud.ac.id'])))->assertRedirect(route('dashboard.dosen'));
    expect(User::where('simak_id', '198001')->count())->toBe(1)->and(User::where('simak_id', '198001')->value('name'))->toBe('Nama Baru');

    $this->get(ssoUrl(ssoClaims(['sub' => 'adm1', 'role' => 'admin'])))->assertRedirect(route('dashboard.admin'));
});

it('honours a safe return path and ignores external ones', function () {
    $this->get(ssoUrl(ssoClaims(), null, ['to' => '/pkm/mahasiswa']))->assertRedirect('/pkm/mahasiswa');
    auth()->logout();
    $this->get(ssoUrl(ssoClaims(), null, ['to' => 'https://evil.example']))->assertRedirect(route('dashboard.mahasiswa'));
    auth()->logout();
    $this->get(ssoUrl(ssoClaims(), null, ['to' => '//evil.example']))->assertRedirect(route('dashboard.mahasiswa'));
});

it('rejects forged, expired, replayed, mis-addressed and over-long tokens', function () {
    $bad = [
        'forged' => ssoUrl(ssoClaims(), 'rahasia-lain-yang-juga-panjang-0123456789'),
        'expired' => ssoUrl(ssoClaims(['exp' => time() - 600])),
        'wrong issuer' => ssoUrl(ssoClaims(['iss' => 'orang-lain'])),
        'wrong audience' => ssoUrl(ssoClaims(['aud' => 'app-lain'])),
        'no jti' => ssoUrl(array_diff_key(ssoClaims(), ['jti' => 1])),
        'too long' => ssoUrl(ssoClaims(['exp' => time() + 86400])),
        'unknown role' => ssoUrl(ssoClaims(['role' => 'rektor'])),
        'garbage' => '/sso?token=abc.def',
    ];
    foreach ($bad as $label => $url) {
        $this->get($url)->assertRedirect(route('login'));
        $this->assertGuest();
    }

    $ok = ssoUrl(ssoClaims());
    $this->get($ok)->assertRedirect(route('dashboard.mahasiswa'));
    auth()->logout();
    $this->get($ok)->assertRedirect(route('login')); // jti hanya sekali pakai
    $this->assertGuest();
});

it('rejects alg=none tokens', function () {
    $b = fn ($v) => rtrim(strtr(base64_encode($v), '+/', '-_'), '=');
    $jwt = $b('{"alg":"none"}').'.'.$b(json_encode(ssoClaims())).'.';
    $this->get('/sso?token='.$jwt)->assertRedirect(route('login'));
    $this->assertGuest();
});

it('refuses deactivated accounts', function () {
    User::factory()->create(['simak_id' => '2508561009', 'is_active' => false]);
    $this->get(ssoUrl(ssoClaims()))->assertRedirect(route('login'));
    $this->assertGuest();
});

it('shows a SIMAK prompt instead of a login form and disables password login', function () {
    $this->get('/login')->assertOk()->assertSee('Buka SIMAK-NG')->assertDontSee('Kata sandi');
    $this->post('/login', ['email' => 'a@b.c', 'password' => 'x'])->assertNotFound();
});

it('returns to SIMAK after logout and sends frame-protection headers', function () {
    $this->get(ssoUrl(ssoClaims()));
    $this->post('/logout')->assertRedirect(config('simak.portal_url'));

    config(['simak.embedded.enabled' => true, 'simak.embedded.frame_ancestors' => 'https://simak-ng.unud.ac.id']);
    expect($this->get('/login')->headers->get('Content-Security-Policy'))->toContain("frame-ancestors 'self' https://simak-ng.unud.ac.id");
});

it('keeps the SSO endpoint closed in local mode', function () {
    config(['simak.mode' => 'local']);
    $this->get(ssoUrl(ssoClaims()))->assertNotFound();
});

it('links a pre-existing local account by NIM instead of failing on the unique key', function () {
    $local = User::factory()->mahasiswa()->create(['email' => 'lokal@unud.ac.id']);
    $local->studentProfile()->create(['nim' => '2508561009']);

    $this->get(ssoUrl(ssoClaims(['nim' => '2508561009', 'email' => 'beda@student.unud.ac.id'])))->assertRedirect(route('dashboard.mahasiswa'));

    expect(User::count())->toBe(1)->and($local->fresh()->simak_id)->toBe('2508561009');
    $this->assertAuthenticatedAs($local);
});
