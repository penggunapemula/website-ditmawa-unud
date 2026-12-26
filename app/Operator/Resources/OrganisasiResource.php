<?php

namespace App\Operator\Resources;

use App\Models\OrganizationalPosition;
use App\Operator\Field as F;
use App\Operator\Resource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class OrganisasiResource extends Resource
{
    public string $key = 'organisasi';

    public string $label = 'Struktur Organisasi';

    public string $model = OrganizationalPosition::class;

    public array $search = ['name', 'title'];

    public ?string $orderColumn = 'sort_order';

    public int $treeDepth = 6;

    public array $sort = ['sort_order', 'asc'];

    public ?array $publish = ['is_active', true, false];

    public function columns(): array
    {
        return ['photo' => ['Foto', 'image'], 'name' => ['Nama'], 'title' => ['Jabatan'], 'parent.title' => ['Atasan'], 'is_active' => ['Aktif', 'bool']];
    }

    public function fields(?Model $item = null): array
    {
        return [
            F::make('name', 'Nama')->type('text')->required(),
            F::make('title', 'Jabatan')->type('text')->required(),
            F::make('unit_name', 'Unit')->type('text'),
            F::make('parent_id', 'Atasan')->options(OrganizationalPosition::when($item, fn ($q) => $q->whereKeyNot($item->id))->pluck('title', 'id')->all()),
            F::make('email', 'Email')->type('email'),
            F::make('phone', 'Telepon')->type('text')->rule('max:30'),
            F::make('description', 'Uraian tugas')->type('textarea'),
            F::make('photo', 'Foto')->type('image'),
            F::make('is_active', 'Tampilkan')->type('checkbox'),
        ];
    }

    public function query(): Builder
    {
        return OrganizationalPosition::with('parent');
    }

    public function previewUrl(Model $item): ?string
    {
        return route('directorate.organization');
    }
}
