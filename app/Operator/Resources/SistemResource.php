<?php

namespace App\Operator\Resources;

use App\Models\ExternalLink;
use App\Operator\Field as F;
use App\Operator\Resource;
use Illuminate\Database\Eloquent\Model;

class SistemResource extends Resource
{
    public string $key = 'tautan';

    public string $label = 'Sistem Informasi';

    public string $model = ExternalLink::class;

    public array $search = ['name', 'url'];

    public ?string $orderColumn = 'sort_order';

    public array $sort = ['sort_order', 'asc'];

    public ?array $publish = ['is_active', true, false];

    public function columns(): array
    {
        return ['logo' => ['Logo', 'image'], 'name' => ['Nama'], 'category' => ['Kategori'], 'check_result' => ['Uji terakhir'], 'is_active' => ['Aktif', 'bool']];
    }

    public function fields(?Model $item = null): array
    {
        return [
            F::make('name', 'Nama')->type('text')->required(),
            F::make('category', 'Kategori')->options(config('ditmawa.link_categories'))->required(),
            F::make('url', 'URL')->type('url')->required()->wide(),
            F::make('description', 'Deskripsi')->type('textarea')->rule('max:500'),
            F::make('logo', 'Logo')->type('image'),
            F::make('target', 'Buka di')->options(['_blank' => 'Tab baru', '_self' => 'Tab yang sama'])->required(),
            F::make('is_active', 'Tampilkan')->type('checkbox'),
        ];
    }
}
