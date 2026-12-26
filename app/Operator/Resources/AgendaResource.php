<?php

namespace App\Operator\Resources;

use App\Models\Agenda;
use App\Operator\Field as F;
use App\Operator\Resource;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class AgendaResource extends Resource
{
    public string $key = 'agenda';

    public string $label = 'Agenda';

    public string $model = Agenda::class;

    public array $sort = ['start_at', 'desc'];

    public ?array $publish = ['status', 'published', 'draft'];

    public bool $duplicable = true;

    public function columns(): array
    {
        return ['title' => ['Judul'], 'start_at' => ['Waktu', 'datetime'], 'location' => ['Lokasi'], 'status' => ['Status', 'status']];
    }

    public function filters(): array
    {
        return ['status' => ['Status', ['published' => 'Terbit', 'draft' => 'Draf', 'archived' => 'Arsip']]];
    }

    public function fields(?Model $item = null): array
    {
        return [
            F::make('title', 'Judul')->type('text')->required()->wide(),
            F::make('start_at', 'Mulai (WITA)')->type('datetime')->required(),
            F::make('end_at', 'Selesai (WITA)')->type('datetime')->rule('after_or_equal:start_at'),
            F::make('location', 'Lokasi')->type('text'),
            F::make('organizer', 'Penyelenggara')->type('text'),
            F::make('registration_url', 'Tautan pendaftaran')->type('url'),
            F::make('status', 'Status')->options(['published' => 'Terbit', 'draft' => 'Draf', 'archived' => 'Arsip'])->required(),
            F::make('description', 'Deskripsi')->type('textarea'),
            F::make('poster', 'Poster')->type('image'),
        ];
    }

    public function prepare(array $data, ?Model $item, Request $request): array
    {
        $data['slug'] = $item?->slug ?: $this->uniqueSlug($data['title']);

        return $data;
    }

    public function previewUrl(Model $item): ?string
    {
        return $item->status === 'published' ? route('public.agenda', ['bulan' => $item->start_at->format('Y-m')]) : null;
    }
}
