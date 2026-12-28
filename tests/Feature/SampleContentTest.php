<?php

use App\Models\Flow;
use App\Models\News;
use App\Models\SampleStat;
use App\Models\User;
use App\Support\SampleContent;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('public');
    $this->seed(DatabaseSeeder::class);
});

it('memasang data contoh sekali saja dan menampilkannya', function () {
    expect(SampleContent::install())->toBeGreaterThan(30)->and(SampleContent::install())->toBe(0);
    foreach (['/', '/berita', '/pengumuman', '/agenda', '/beasiswa', '/ormawa', '/prestasi-publik', '/galeri', '/direktorat/struktur-organisasi'] as $url) {
        $this->get($url)->assertOk()->assertSee('(contoh)');
    }
});

it('menghapus data contoh tanpa menyentuh data operator', function () {
    SampleContent::install();
    $real = News::create(['title' => 'Berita asli', 'slug' => 'berita-asli', 'content' => 'x', 'status' => 'published', 'author_id' => User::first()->id]);
    $adopted = News::where('slug', 'temu-organisasi-mahasiswa-contoh')->first();
    $adopted->update(['title' => 'Temu organisasi']);

    $this->artisan('contoh:hapus')->assertOk();

    expect(News::withTrashed()->pluck('id')->all())->toEqualCanonicalizing([$real->id, $adopted->id])
        ->and(SampleStat::count())->toBe(0)->and(Flow::count())->toBe(0);
});
