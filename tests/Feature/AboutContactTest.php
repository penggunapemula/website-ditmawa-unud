<?php

use App\Support\Menu;

it('menjadikan Tentang tautan langsung dengan pilihan Profil dan Organisasi', function () {
    $about = collect(Menu::tree())->firstWhere('label', 'Tentang');
    expect($about['children'])->toBe([])->and($about['href'])->toBe(route('directorate.profile'));

    foreach (['directorate.profile', 'directorate.organization'] as $page) {
        $this->get(route($page))->assertOk()->assertSee('class="about-nav wrap"', false)->assertDontSee('Apakah informasi ini membantu?');
    }
});

it('menampilkan peta di halaman Kontak', function () {
    $this->get(route('public.contact'))->assertOk()->assertSee('output=embed', false)->assertSee('Peta lokasi');
});
