<?php

use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    $this->withoutVite();
    $this->seed(DatabaseSeeder::class);
});

it('provides a saved reading list without the program tile strip in the footer', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('data-reading-list-open', false)
        ->assertSee('data-reading-list-dialog', false)
        ->assertDontSee('foot-programs');
});

it('offers saving public announcements for later', function () {
    $this->get(route('public.announcements'))
        ->assertOk()
        ->assertSee('data-reading-list-item="announcement-', false)
        ->assertSee('Simpan untuk nanti');
});
