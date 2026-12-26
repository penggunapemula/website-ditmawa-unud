<?php

namespace App\Operator\Resources;

use App\Models\Banner;
use App\Operator\Field as F;
use App\Operator\Resource;
use Illuminate\Database\Eloquent\Model;

class BannerResource extends Resource
{
    public string $key = 'banner';

    public string $label = 'Banner';

    public string $model = Banner::class;

    public array $search = ['title'];

    public ?string $orderColumn = 'sort_order';

    public array $sort = ['sort_order', 'asc'];

    public ?array $publish = ['is_active', true, false];

    public function columns(): array
    {
        return ['image' => ['Pratinjau', 'image'], 'title' => ['Judul'], 'starts_at' => ['Mulai tayang', 'datetime'], 'ends_at' => ['Selesai', 'datetime'], 'is_active' => ['Aktif', 'bool']];
    }

    public function fields(?Model $item = null): array
    {
        return [
            F::make('title', 'Judul')->type('text')->required()->wide(),
            F::make('subtitle', 'Subjudul')->type('textarea')->rule('max:500'),
            F::make('image', 'Gambar')->type('image'),
            F::make('button_text', 'Teks tombol')->type('text')->rule('max:50'),
            F::make('button_url', 'Tautan tombol')->type('url'),
            F::make('starts_at', 'Mulai tayang')->type('datetime'),
            F::make('ends_at', 'Selesai tayang')->type('datetime')->rule('after_or_equal:starts_at'),
            F::make('is_active', 'Aktif')->type('checkbox'),
        ];
    }
}
