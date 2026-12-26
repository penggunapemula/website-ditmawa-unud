<?php

namespace App\Operator\Resources;

use App\Models\Announcement;
use App\Operator\Field as F;
use App\Operator\Resource;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class PengumumanResource extends Resource
{
    public string $key = 'pengumuman';

    public string $label = 'Pengumuman';

    public string $model = Announcement::class;

    public ?array $publish = ['is_published', true, false];

    public function columns(): array
    {
        return ['title' => ['Judul'], 'announcement_number' => ['Nomor'], 'priority' => ['Prioritas', 'badge'], 'is_published' => ['Terbit', 'bool'], 'expires_at' => ['Berakhir', 'date']];
    }

    public function filters(): array
    {
        return ['priority' => ['Prioritas', ['biasa' => 'Biasa', 'penting' => 'Penting']], 'is_published' => ['Status', ['1' => 'Terbit', '0' => 'Draf atau arsip']]];
    }

    public function fields(?Model $item = null): array
    {
        return [
            F::make('title', 'Judul')->type('text')->required()->wide(),
            F::make('announcement_number', 'Nomor')->type('text'),
            F::make('category', 'Kategori')->type('text')->rule('max:50'),
            F::make('priority', 'Prioritas')->options(['biasa' => 'Biasa', 'penting' => 'Penting'])->required(),
            F::make('excerpt', 'Ringkasan')->type('textarea')->rule('max:500'),
            F::make('body', 'Isi')->type('rich')->required(),
            F::make('attachment', 'Lampiran')->type('file'),
            F::make('external_url', 'Tautan')->type('url'),
            F::make('published_at', 'Tanggal terbit')->type('datetime'),
            F::make('expires_at', 'Berakhir')->type('date'),
            F::make('is_published', 'Terbitkan')->type('checkbox'),
        ];
    }

    public function prepare(array $data, ?Model $item, Request $request): array
    {
        $data['slug'] = $item?->slug ?: $this->uniqueSlug($data['title']);
        $data['category'] = ($data['category'] ?? null) ?: 'umum';
        $data['published_at'] = ($data['published_at'] ?? null) ?: ($item?->published_at ?? now());
        $item ?? $data['created_by'] = $request->user()->id;

        return $data;
    }

    public function previewUrl(Model $item): ?string
    {
        return $item->is_published ? route('public.announcements.show', $item) : null;
    }
}
