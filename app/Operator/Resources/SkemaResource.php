<?php

namespace App\Operator\Resources;

use App\Modules\PKM\Models\PkmScheme;
use App\Operator\Field as F;
use App\Operator\Resource;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class SkemaResource extends Resource
{
    public string $key = 'pkm-skema';

    public string $label = 'Skema PKM';

    public string $model = PkmScheme::class;

    public array $search = ['code', 'name'];

    public ?array $publish = ['is_active', true, false];

    public function columns(): array
    {
        return ['code' => ['Kode'], 'name' => ['Nama'], 'min_members' => ['Min. anggota'], 'max_members' => ['Maks. anggota'], 'is_active' => ['Aktif', 'bool']];
    }

    public function fields(?Model $item = null): array
    {
        return [
            F::make('code', 'Kode')->type('text')->required()->rule('max:20', Rule::unique('pkm_schemes', 'code')->ignore($item?->id)),
            F::make('name', 'Nama')->type('text')->required(),
            F::make('min_members', 'Anggota minimal')->type('number')->required(),
            F::make('max_members', 'Anggota maksimal')->type('number')->required()->rule('gte:min_members'),
            F::make('description', 'Penjelasan')->type('textarea'),
            F::make('is_active', 'Aktif')->type('checkbox'),
        ];
    }
}
