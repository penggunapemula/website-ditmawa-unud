<?php

namespace App\Operator\Resources;

use App\Models\Guide;
use App\Operator\Field as F;
use App\Operator\Resource;
use Illuminate\Database\Eloquent\Model;

class PanduanResource extends Resource
{
    public string $key = 'panduan';

    public string $label = 'Panduan Mahasiswa Baru';

    public string $model = Guide::class;

    public array $search = ['title'];

    public ?string $orderColumn = 'sort_order';

    public array $sort = ['sort_order', 'asc'];

    public ?array $publish = ['is_active', true, false];

    public function columns(): array
    {
        return ['title' => ['Langkah'], 'url' => ['Tautan'], 'sort_order' => ['Urutan'], 'is_active' => ['Aktif', 'bool']];
    }

    public function fields(?Model $item = null): array
    {
        return [
            F::make('title', 'Langkah')->type('text')->required()->wide(),
            F::make('description', 'Penjelasan')->type('textarea'),
            F::make('url', 'Tautan')->type('url'),
            F::make('is_active', 'Tampilkan')->type('checkbox'),
        ];
    }
}
