<?php

use App\Models\Announcement;
use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    $this->withoutVite();
    $this->seed(DatabaseSeeder::class);
});

it('menyediakan halaman pengingat tersimpan dari navigasi publik', function () {
    $this->get(route('home'))->assertOk()->assertSee(route('public.saved'))->assertSee('data-saved-count', false);
    $this->get(route('public.saved'))->assertOk();
});

it('menyediakan tombol simpan pada detail pengumuman', function () {
    $item = Announcement::create(['title' => 'Info uji', 'slug' => 'info-uji', 'body' => 'Isi', 'category' => 'umum', 'priority' => 'biasa', 'is_published' => true, 'published_at' => now()->subDay()]);

    $this->get(route('public.announcements.show', $item))->assertOk()->assertSee('data-save=', false);
});
