<?php

namespace App\Operator\Resources;

use App\Models\Scholarship;
use App\Operator\Field as F;
use App\Operator\Resource;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class BeasiswaResource extends Resource
{
    public string $key = 'beasiswa';

    public string $label = 'Beasiswa';

    public string $model = Scholarship::class;

    public array $search = ['name', 'provider'];

    public ?array $publish = ['is_published', true, false];

    public bool $duplicable = true;

    public array $import = ['name' => 'Nama', 'provider' => 'Penyelenggara', 'type' => 'Jenis', 'open_at' => 'Tanggal buka', 'close_at' => 'Tanggal tutup', 'description' => 'Deskripsi', 'requirements' => 'Persyaratan', 'documents' => 'Dokumen', 'official_url' => 'Tautan resmi'];

    public function columns(): array
    {
        return ['name' => ['Nama'], 'provider' => ['Penyelenggara'], 'close_at' => ['Tenggat', 'date'], 'open_state' => ['Status', 'state'], 'is_published' => ['Terbit', 'bool']];
    }

    public function fields(?Model $item = null): array
    {
        return [
            F::make('name', 'Nama beasiswa')->type('text')->required()->wide(),
            F::make('provider', 'Penyelenggara')->type('text')->required(),
            F::make('type', 'Jenis')->options(Scholarship::TYPES)->required(),
            F::make('open_at', 'Tanggal buka')->type('date')->required(),
            F::make('close_at', 'Tanggal tutup')->type('date')->required()->rule('after_or_equal:open_at'),
            F::make('description', 'Deskripsi')->type('textarea'),
            F::make('coverage', 'Cakupan')->type('textarea'),
            F::make('requirements', 'Persyaratan (satu per baris)')->type('textarea'),
            F::make('documents', 'Dokumen (satu per baris)')->type('textarea'),
            F::make('official_url', 'Tautan resmi')->type('url'),
            F::make('recipients', 'Jumlah penerima (agregat)')->type('number'),
            F::make('is_published', 'Terbitkan')->type('checkbox'),
        ];
    }

    public function prepare(array $data, ?Model $item, Request $request): array
    {
        $data['slug'] = $item?->slug ?: $this->uniqueSlug($data['name']);

        return $data;
    }

    public function previewUrl(Model $item): ?string
    {
        return $item->is_published ? route('scholarships.show', $item->slug) : null;
    }

    public function importRow(array $data): array
    {
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['is_published'] = false;

        return $data;
    }
}
