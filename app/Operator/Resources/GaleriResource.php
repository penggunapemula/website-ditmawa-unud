<?php

namespace App\Operator\Resources;

use App\Models\Gallery;
use App\Operator\Field as F;
use App\Operator\Resource;
use App\Support\MediaStore;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class GaleriResource extends Resource
{
    public string $key = 'galeri';

    public string $label = 'Galeri';

    public string $model = Gallery::class;

    public ?array $publish = ['is_published', true, false];

    public function columns(): array
    {
        return ['cover_image' => ['Sampul', 'image'], 'title' => ['Album'], 'images_count' => ['Jumlah foto'], 'event_date' => ['Tanggal', 'date'], 'is_published' => ['Terbit', 'bool']];
    }

    public function query(): Builder
    {
        return Gallery::withCount('images');
    }

    public function fields(?Model $item = null): array
    {
        return [
            F::make('title', 'Nama album')->type('text')->required()->wide(),
            F::make('event_date', 'Tanggal kegiatan')->type('date'),
            F::make('is_published', 'Terbitkan')->type('checkbox'),
            F::make('description', 'Keterangan')->type('textarea'),
            F::make('cover_image', 'Sampul')->type('image'),
            F::make('images', 'Foto album')->type('images')->help('Bisa memilih banyak foto sekaligus, paling banyak 30, masing-masing maksimal 4 MB.'),
        ];
    }

    public function prepare(array $data, ?Model $item, Request $request): array
    {
        $data['slug'] = $item?->slug ?: $this->uniqueSlug($data['title']);
        unset($data['images']);

        return $data;
    }

    public function saved(Model $item, Request $request): void
    {
        $order = (int) $item->images()->max('sort_order');
        foreach ($request->file('images', []) as $image) {
            $item->images()->create(['image_path' => MediaStore::put($image, 'gallery'), 'sort_order' => ++$order]);
        }
        foreach ($request->input('foto', []) as $id => $row) {
            $photo = $item->images()->find($id);
            ! empty($row['hapus']) ? $photo?->delete() : $photo?->update(['caption' => mb_substr((string) ($row['caption'] ?? ''), 0, 255), 'sort_order' => (int) ($row['sort_order'] ?? 0)]);
        }
    }
}
