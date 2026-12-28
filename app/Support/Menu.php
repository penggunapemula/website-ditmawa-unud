<?php

namespace App\Support;

use App\Models\WebsiteMenu;
use Illuminate\Support\Facades\Route;

class Menu
{
    public static function defaults(): array
    {
        $pages = config('ditmawa.pages');

        return collect(config('ditmawa.menu'))->map(fn ($target, $label) => [
            'label' => $label,
            'route' => is_string($target) ? $target : null,
            'url' => null,
            'children' => is_string($target) ? [] : array_map(fn ($r) => ['label' => $pages[$r], 'route' => $r, 'url' => null, 'children' => []], $target),
        ])->values()->all();
    }

    /** @return array<int,array{label:string,href:?string,active:bool,children:array}> */
    public static function tree(): array
    {
        $rows = WebsiteMenu::where('is_active', true)->orderBy('sort_order')->get();
        $build = fn ($row) => ['label' => $row->label, 'route' => $row->route_name, 'url' => $row->url, 'children' => []];
        $items = $rows->isEmpty() ? self::defaults() : $rows->whereNull('parent_id')->map(fn ($p) => array_merge($build($p), ['children' => $rows->where('parent_id', $p->id)->map($build)->values()->all()]))->values()->all();
        $resolve = function (array $item) use (&$resolve) {
            if ($item['label'] === 'Tentang') {
                return [
                    'label' => 'Tentang',
                    'href' => route('directorate.profile'),
                    'active' => request()->routeIs('directorate.profile', 'directorate.organization'),
                    'children' => [],
                ];
            }

            $route = $item['route'] && Route::has($item['route']) ? $item['route'] : null;
            $children = array_values(array_filter(array_map($resolve, $item['children']), fn ($c) => $c['href']));

            return [
                'label' => $item['label'],
                'href' => $route ? route($route) : ($item['url'] ?: null),
                'active' => ($route && request()->routeIs($route, preg_replace(['/\.index$/', '/^directorate\.profile$/'], ['.*', 'directorate.*'], $route))) || collect($children)->contains('active', true),
                'children' => $children,
            ];
        };

        return array_values(array_filter(array_map($resolve, $items), fn ($i) => $i['href'] || $i['children']));
    }
}
