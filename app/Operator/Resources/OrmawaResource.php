<?php

namespace App\Operator\Resources;

use App\Models\Organization;
use App\Operator\Field as F;
use App\Operator\Resource;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class OrmawaResource extends Resource
{
    public string $key = 'ormawa';

    public string $label = 'Ormawa dan UKM';

    public string $model = Organization::class;

    public array $search = ['name'];

    public ?array $publish = ['is_active', true, false];

    public array $import = ['name' => 'Nama', 'type' => 'Jenis', 'level' => 'Tingkat', 'faculty' => 'Fakultas', 'interest' => 'Minat', 'description' => 'Profil', 'contact' => 'Kontak resmi'];

    public function columns(): array
    {
        return ['logo' => ['Logo', 'image'], 'name' => ['Nama'], 'type' => ['Jenis'], 'faculty' => ['Fakultas'], 'is_recruiting' => ['Rekrutmen', 'bool'], 'is_active' => ['Aktif', 'bool']];
    }

    public function fields(?Model $item = null): array
    {
        return [
            F::make('name', 'Nama')->type('text')->required()->wide(),
            F::make('type', 'Jenis')->options(['BEM', 'DPM', 'Himpunan', 'UKM', 'Komunitas'])->required(),
            F::make('level', 'Tingkat')->options(['Universitas', 'Fakultas', 'Program studi'])->required(),
            F::make('faculty', 'Fakultas')->options(config('ditmawa.faculties')),
            F::make('interest', 'Minat')->options(config('ditmawa.interests')),
            F::make('description', 'Profil')->type('textarea'),
            F::make('activities', 'Kegiatan (satu per baris)')->type('textarea'),
            F::make('logo', 'Logo')->type('image'),
            F::make('contact', 'Kontak resmi')->type('text'),
            F::make('social_url', 'Media sosial')->type('url'),
            F::make('is_recruiting', 'Sedang membuka rekrutmen')->type('checkbox'),
            F::make('is_active', 'Aktif (tampil di direktori)')->type('checkbox'),
        ];
    }

    public function prepare(array $data, ?Model $item, Request $request): array
    {
        $data['slug'] = $item?->slug ?: $this->uniqueSlug($data['name']);

        return $data;
    }

    public function importRow(array $data): array
    {
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['is_active'] = false;

        return $data;
    }
}
