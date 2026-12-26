<?php

namespace Database\Seeders;

use App\Models\WebsiteMenu;
use App\Support\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        // Menu lama yang belum menunjuk halaman mana pun diganti susunan baru; suntingan operator dibiarkan.
        if (WebsiteMenu::withTrashed()->whereIn('route_name', array_keys(config('ditmawa.pages')))->exists()) {
            return;
        }
        WebsiteMenu::query()->delete();
        $order = 0;
        foreach (Menu::defaults() as $item) {
            $parent = WebsiteMenu::create(['label' => $item['label'], 'route_name' => $item['route'], 'sort_order' => ++$order, 'is_active' => true, 'is_dropdown' => (bool) $item['children']]);
            foreach ($item['children'] as $child) {
                WebsiteMenu::create(['parent_id' => $parent->id, 'label' => $child['label'], 'route_name' => $child['route'], 'sort_order' => ++$order, 'is_active' => true]);
            }
        }
    }
}
