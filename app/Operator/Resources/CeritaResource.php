<?php

namespace App\Operator\Resources;

use App\Models\Story;
use App\Modules\Prestasi\Models\Achievement;
use App\Operator\Field as F;
use App\Operator\Resource;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class CeritaResource extends Resource
{
    public string $key = 'cerita';

    public string $label = 'Cerita Mahasiswa';

    public string $model = Story::class;

    public array $search = ['title'];

    public function columns(): array
    {
        return ['photo' => ['Foto', 'image'], 'title' => ['Judul'], 'has_consent' => ['Persetujuan', 'bool'], 'is_published' => ['Terbit', 'bool']];
    }

    public function fields(?Model $item = null): array
    {
        return [
            F::make('title', 'Judul')->type('text')->required()->wide(),
            F::make('achievement_id', 'Prestasi terkait')->options(Achievement::latest()->limit(200)->pluck('title', 'id')->all()),
            F::make('photo', 'Foto')->type('image'),
            F::make('body', 'Isi cerita')->type('rich')->required(),
            F::make('has_consent', 'Yang bersangkutan sudah menyetujui publikasi')->type('checkbox'),
            F::make('is_published', 'Terbitkan')->type('checkbox')->rule(function ($a, $v, $fail) {
                if ($v && ! request()->boolean('has_consent')) {
                    $fail('Cerita tidak bisa terbit tanpa persetujuan yang bersangkutan.');
                }
            }),
        ];
    }

    public function prepare(array $data, ?Model $item, Request $request): array
    {
        $data['slug'] = $item?->slug ?: $this->uniqueSlug($data['title']);

        return $data;
    }
}
