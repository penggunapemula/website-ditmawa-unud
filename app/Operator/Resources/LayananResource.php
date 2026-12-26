<?php

namespace App\Operator\Resources;

use App\Models\Service;
use App\Operator\Field as F;
use App\Operator\Resource;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class LayananResource extends Resource
{
    public string $key = 'layanan';

    public string $label = 'Katalog Layanan';

    public string $model = Service::class;

    public array $search = ['name', 'short_description'];

    public ?string $orderColumn = 'sort_order';

    public array $sort = ['sort_order', 'asc'];

    public ?array $publish = ['is_active', true, false];

    public function columns(): array
    {
        return ['name' => ['Nama'], 'category' => ['Kategori'], 'sort_order' => ['Urutan'], 'is_active' => ['Aktif', 'bool']];
    }

    public function fields(?Model $item = null): array
    {
        return [
            F::make('name', 'Nama layanan')->type('text')->required()->wide(),
            F::make('category', 'Kategori')->options(config('ditmawa.service_categories'))->required(),
            F::make('participants', 'Peserta')->type('text'),
            F::make('short_description', 'Ringkasan')->type('textarea')->rule('max:500'),
            F::make('content', 'Deskripsi lengkap')->type('textarea'),
            F::make('requirements', 'Persyaratan (satu per baris)')->type('textarea'),
            F::make('procedure', 'Alur (satu langkah per baris)')->type('textarea'),
            F::make('attachment', 'Dokumen unduhan')->type('file'),
            F::make('contact', 'Kontak')->type('text'),
            F::make('external_url', 'Tautan sistem terkait')->type('url'),
            F::make('image', 'Gambar')->type('image'),
            F::make('icon', 'Ikon')->options(['graduation' => 'Toga', 'trophy' => 'Piala', 'flask' => 'Riset', 'users' => 'Organisasi', 'wallet' => 'Dana', 'briefcase' => 'Karier', 'heart' => 'Kesejahteraan', 'file-text' => 'Administrasi']),
            F::make('is_active', 'Tampilkan')->type('checkbox'),
        ];
    }

    public function prepare(array $data, ?Model $item, Request $request): array
    {
        $data['slug'] = $item?->slug ?: $this->uniqueSlug($data['name']);

        return $data;
    }
}
