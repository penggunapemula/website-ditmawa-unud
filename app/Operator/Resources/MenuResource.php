<?php

namespace App\Operator\Resources;

use App\Models\WebsiteMenu;
use App\Operator\Field as F;
use App\Operator\Resource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class MenuResource extends Resource
{
    public string $key = 'menu';

    public string $label = 'Menu Website';

    public string $model = WebsiteMenu::class;

    public array $search = ['label'];

    public ?string $orderColumn = 'sort_order';

    public int $treeDepth = 2;

    public array $sort = ['sort_order', 'asc'];

    public ?array $publish = ['is_active', true, false];

    public function columns(): array
    {
        return ['label' => ['Label'], 'parent.label' => ['Induk'], 'url' => ['URL'], 'route_name' => ['Halaman'], 'is_active' => ['Aktif', 'bool']];
    }

    public function fields(?Model $item = null): array
    {
        return [
            F::make('label', 'Label')->type('text')->required()->rule('max:100'),
            F::make('parent_id', 'Induk')->options(WebsiteMenu::whereNull('parent_id')->when($item, fn ($q) => $q->whereKeyNot($item->id))->pluck('label', 'id')->all()),
            F::make('route_name', 'Halaman website')->options(config('ditmawa.pages'))->help('Pilih halaman, atau isi URL di bawah.'),
            F::make('url', 'URL luar')->type('url'),
            F::make('is_active', 'Tampilkan')->type('checkbox'),
        ];
    }

    public function query(): Builder
    {
        return WebsiteMenu::with('parent');
    }
}
