<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Routing\Route as LaravelRoute;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

/**
 * Penyapu: setiap akun demo membuka seluruh halaman GET tanpa parameter.
 * Tidak boleh ada respons 5xx; 403 hanya sah untuk halaman role lain.
 */
beforeEach(function () {
    $this->withoutVite();
    Storage::fake('local');
    $this->seed(DatabaseSeeder::class);
});

it('opens every public parameterless GET page without server errors', function () {
    $routes = collect(Route::getRoutes()->getRoutes())->filter(fn (LaravelRoute $r) => in_array('GET', $r->methods(), true)
        && ! str_contains($r->uri(), '{') && ! str_starts_with($r->uri(), 'up') && ! str_starts_with($r->uri(), 'storage') && ! str_starts_with($r->uri(), 'broadcasting')
        && ! str_starts_with($r->uri(), 'dashboard') && ! str_starts_with($r->uri(), 'profil') && ! str_starts_with($r->uri(), 'admin')
        && ! str_starts_with($r->uri(), 'operator') && ! str_starts_with($r->uri(), 'prestasi/') && ! str_starts_with($r->uri(), 'pkm/')
        && ! str_starts_with($r->uri(), 'chat') && ! str_starts_with($r->uri(), 'bimbingan') && ! str_starts_with($r->uri(), 'kompetisi'));

    $checked = 0;
    foreach ($routes as $route) {
        $status = $this->get('/'.$route->uri())->getStatusCode();
        expect($status)->toBeLessThan(500, "GET /{$route->uri()} -> {$status}");
        $checked++;
    }
    expect($checked)->toBeGreaterThan(10);
});

it('serves guest pages', function () {
<<<<<<< HEAD
    foreach (['/', '/direktorat/profil', '/direktorat/visi-misi', '/berita', '/pengumuman', '/agenda', '/layanan', '/kontak'] as $uri) {
=======
    foreach (['/', '/direktorat/tentang', '/direktorat/visi-misi', '/berita', '/pengumuman', '/agenda', '/layanan', '/kontak'] as $uri) {
>>>>>>> main
        $this->get($uri)->assertOk();
    }
});

it('does not expose login or role dashboards', function () {
    $this->get('/login')->assertNotFound();
    $this->get('/dashboard')->assertNotFound();
    $this->get('/dashboard/admin')->assertNotFound();
    $this->get('/dashboard/dosen')->assertNotFound();
    $this->get('/dashboard/mahasiswa')->assertNotFound();
});

it('has no leftover letter (surat) routes', function () {
    $names = collect(Route::getRoutes()->getRoutes())->map->getName()->filter();
    expect($names->filter(fn ($n) => str_starts_with($n, 'surat.')))->toBeEmpty();
});
