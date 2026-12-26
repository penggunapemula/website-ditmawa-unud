<?php

namespace App\Operator\Resources;

use App\Modules\PKM\Models\PkmPeriod;
use App\Operator\Field as F;
use App\Operator\Resource;
use Illuminate\Database\Eloquent\Model;

class PeriodeResource extends Resource
{
    public string $key = 'pkm-periode';

    public string $label = 'Periode PKM';

    public string $model = PkmPeriod::class;

    public array $search = ['name'];

    public ?array $publish = ['is_active', true, false];

    public function columns(): array
    {
        return ['name' => ['Nama'], 'open_at' => ['Buka', 'datetime'], 'close_at' => ['Tutup', 'datetime'], 'is_active' => ['Aktif', 'bool']];
    }

    public function fields(?Model $item = null): array
    {
        return [
            F::make('name', 'Nama periode')->type('text')->required()->wide(),
            F::make('open_at', 'Buka')->type('datetime')->required(),
            F::make('close_at', 'Tutup')->type('datetime')->required()->rule('after:open_at'),
            F::make('is_active', 'Aktif')->type('checkbox'),
        ];
    }
}
