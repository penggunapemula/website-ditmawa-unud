<?php

use App\Models\User;

it('lets an operator sign in, open the dashboard, and sign out', function () {
    $admin = User::factory()->create(['role' => 'admin', 'password' => 'rahasia-kuat', 'is_active' => true]);

    $this->post('/operator/masuk', ['email' => $admin->email, 'password' => 'rahasia-kuat'])->assertRedirect(route('operator.dashboard'));
    foreach (['/operator/dashboard', '/operator/jadwal', '/operator/berita', '/operator/berita/tambah', '/operator/pengaturan', '/operator/laporan', '/admin/pengumuman', '/admin/pengumuman/create', '/live-chat/operator', '/operator/cms/agenda', '/operator/cms/organisasi', '/operator/cms/galeri', '/operator/cms/dokumen', '/operator/cms/faq', '/operator/cms/layanan', '/operator/cms/tautan', '/operator/cms/banner'] as $uri) {
        $this->get($uri)->assertOk();
    }
    $this->post('/operator/jadwal', ['name' => 'PKM', 'program' => 'PKM', 'year' => 2027, 'mode' => 'tim', 'open_at' => '2027-01-01', 'close_at' => '2027-02-01'])->assertSessionHasNoErrors();
    $this->post('/logout')->assertRedirect(route('operator.login'));
    $this->assertGuest();
});

it('rejects non-operator accounts', function () {
    $student = User::factory()->create(['role' => 'mahasiswa', 'password' => 'rahasia-kuat', 'is_active' => true]);

    $this->post('/operator/masuk', ['email' => $student->email, 'password' => 'rahasia-kuat'])->assertSessionHasErrors('email');
    $this->assertGuest();
});

it('serves a fresh login form without exposing a sign-in link in public navigation', function () {
    $loginPage = $this->get('/operator/masuk')->assertOk()->assertSee('_token');
    $cacheControl = strtolower($loginPage->headers->get('Cache-Control'));
    expect($cacheControl)->toContain('no-store')->toContain('private')->toContain('max-age=0');

    $this->get('/kontak')
        ->assertOk()
        ->assertDontSee('class="nav-login"');
});

it('mengembalikan alamat tujuan sebagai JSON untuk animasi masuk', function () {
    $user = User::factory()->create(['role' => 'admin', 'is_active' => true, 'password' => 'rahasia-sekali-123']);

    $this->postJson('/operator/masuk', ['email' => $user->email, 'password' => 'salah'])->assertStatus(422);
    $this->postJson('/operator/masuk', ['email' => $user->email, 'password' => 'rahasia-sekali-123'])
        ->assertOk()->assertJsonPath('redirect', route('operator.dashboard'));
});
