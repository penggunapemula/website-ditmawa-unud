<?php

use App\Models\WebsiteMenu;
use App\Support\Menu;

it('menjadikan Tentang tautan langsung dengan pilihan Profil dan Organisasi', function () {
    $about = collect(Menu::tree())->firstWhere('label', 'Tentang');
    expect($about['children'])->toBe([])->and($about['href'])->toBe(route('directorate.profile'));

    foreach (['directorate.profile', 'directorate.organization'] as $page) {
        $this->get(route($page))->assertOk()->assertSee('class="about-nav wrap"', false)->assertDontSee('Apakah informasi ini membantu?');
    }
});

it('menyesuaikan menu Tentang lama tanpa menghapus subitemnya', function () {
    $parent = WebsiteMenu::create(['label' => 'Tentang', 'sort_order' => 1, 'is_active' => true, 'is_dropdown' => true]);
    $child = WebsiteMenu::create(['parent_id' => $parent->id, 'label' => 'Deskripsi', 'url' => '/direktorat/profil', 'sort_order' => 2, 'is_active' => true]);

    (require database_path('migrations/2027_01_03_000000_make_about_menu_a_direct_link.php'))->up();

    expect($parent->fresh()->route_name)->toBe('directorate.profile')->and($child->fresh()->is_active)->toBeFalsy();
});

it('tetap menyembunyikan dropdown Tentang meski data lama belum dimigrasi', function () {
    $parent = WebsiteMenu::create(['label' => 'Tentang', 'sort_order' => 1, 'is_active' => true, 'is_dropdown' => true]);
    WebsiteMenu::create(['parent_id' => $parent->id, 'label' => 'Profil', 'route_name' => 'directorate.profile', 'sort_order' => 2, 'is_active' => true]);
    WebsiteMenu::create(['parent_id' => $parent->id, 'label' => 'Organisasi', 'route_name' => 'directorate.organization', 'sort_order' => 3, 'is_active' => true]);

    $about = collect(Menu::tree())->firstWhere('label', 'Tentang');

    expect($about['href'])->toBe(route('directorate.profile'))
        ->and($about['children'])->toBe([]);
});
