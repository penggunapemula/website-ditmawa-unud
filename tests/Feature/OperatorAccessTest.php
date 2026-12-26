<?php

use App\Models\User;
use App\Support\Navigation;
use Illuminate\Support\Facades\Notification;

it('mengalihkan tamu ke halaman masuk', function (string $path) {
    $this->get($path)->assertRedirect(route('operator.login'));
})->with(['/operator/dashboard', '/operator/cms/galeri', '/operator/berita', '/admin/pengumuman', '/pkm/admin', '/prestasi/admin', '/live-chat/operator', '/operator/cadangan']);

it('memasukkan operator hasil seeder ke dashboard', function () {
    $this->seed();

    $this->post('/operator/masuk', ['email' => config('operator.email'), 'password' => config('operator.password')])
        ->assertRedirect(route('operator.dashboard'));
    $this->assertAuthenticated();
});

it('menolak kata sandi salah dan membatasi percobaan', function () {
    $user = operator();
    foreach (range(1, 8) as $i) {
        $response = $this->from('/operator/masuk')->post('/operator/masuk', ['email' => $user->email, 'password' => 'salah']);
    }

    $this->assertGuest();
    expect($response->status())->toBeIn([302, 429]);
    $this->post('/operator/masuk', ['email' => $user->email, 'password' => 'kata-sandi-uji']);
    $this->assertGuest();
});

it('menolak akun nonaktif dan akun bukan operator', function (array $state) {
    $user = User::factory()->create($state);

    $this->post('/operator/masuk', ['email' => $user->email, 'password' => 'kata-sandi-uji']);
    $this->assertGuest();
})->with([[['is_active' => false]], [['role' => 'student']]]);

it('menonaktifkan akun demo lama tanpa menghapusnya', function () {
    User::factory()->create(['email' => 'admin@unud.ac.id']);
    $this->seed();

    expect(User::where('email', 'admin@unud.ac.id')->first()->is_active)->toBeFalse();
});

it('tidak memuat alamat ganda pada sidebar', function () {
    $this->actingAs(operator());
    $urls = collect(Navigation::groups())->flatten(1)->pluck('url');

    expect($urls->duplicates()->all())->toBe([]);
    $urls->each(fn ($url) => $this->get($url)->assertOk());
});

it('mengakhiri sesi yang lama tidak aktif', function () {
    $this->actingAs(operator())->withSession(['last_seen' => now()->subDay()->timestamp])
        ->get('/operator/dashboard')->assertRedirect(route('operator.login'));
});

it('mengirim tautan atur ulang kata sandi', function () {
    Notification::fake();
    $user = operator();

    $this->post('/operator/lupa-sandi', ['email' => $user->email])->assertSessionHas('status');
    Notification::assertCount(1);
});
