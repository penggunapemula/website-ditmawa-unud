<?php

use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

it('logs in each role and redirects to its dashboard', function (string $state, string $route) {
    $user = User::factory()->{$state}()->create();

    $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect(route($route));
    $this->assertAuthenticatedAs($user);
})->with([['admin', 'dashboard.admin'], ['dosen', 'dashboard.dosen'], ['mahasiswa', 'dashboard.mahasiswa']]);

it('rejects wrong password and inactive accounts', function () {
    $user = User::factory()->create();
    $this->post('/login', ['email' => $user->email, 'password' => 'salah'])->assertSessionHasErrors('email');

    $inactive = User::factory()->inactive()->create();
    $this->post('/login', ['email' => $inactive->email, 'password' => 'password'])->assertSessionHasErrors('email');
    $this->assertGuest();
});

it('logs a student in with their NIM', function () {
    $user = User::factory()->mahasiswa()->create();
    $profile = StudentProfile::create(['user_id' => $user->id, 'nim' => '2408561001', 'entry_year' => 2024]);

    $this->post('/login', ['email' => $profile->nim, 'password' => 'password'])->assertRedirect(route('dashboard.mahasiswa'));
    $this->assertAuthenticatedAs($user);
});

it('accepts supported legacy hashes and upgrades them to the configured algorithm', function () {
    $user = User::factory()->mahasiswa()->create();
    $legacyHash = password_hash('password', PASSWORD_ARGON2ID);
    DB::table('users')->where('id', $user->id)->update(['password' => $legacyHash]);

    $this->post('/login', ['email' => $user->email, 'password' => 'password'])
        ->assertRedirect(route('dashboard.mahasiswa'));

    $upgradedHash = $user->fresh()->getAuthPassword();
    expect(password_get_info($upgradedHash)['algoName'])->toBe(config('hashing.driver') === 'bcrypt' ? 'bcrypt' : 'argon2id')
        ->and(Hash::needsRehash($upgradedHash))->toBeFalse();
});

it('rejects unknown password formats without raising a hashing exception', function () {
    $user = User::factory()->mahasiswa()->create();
    DB::table('users')->where('id', $user->id)->update(['password' => 'password']);

    $this->post('/login', ['email' => $user->email, 'password' => 'password'])
        ->assertSessionHasErrors('email');
    $this->assertGuest();
});
