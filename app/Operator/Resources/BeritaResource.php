<?php

namespace App\Operator\Resources;

use App\Models\News;
use App\Models\NewsCategory;
use App\Operator\Field as F;
use App\Operator\Resource;
use App\Support\VideoEmbed;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BeritaResource extends Resource
{
    public string $key = 'berita';

    public string $label = 'Berita';

    public string $model = News::class;

    public ?array $publish = ['status', 'published', 'draft'];

    public function columns(): array
    {
        return ['thumbnail' => ['Gambar', 'image'], 'title' => ['Judul'], 'category.name' => ['Kategori'], 'status' => ['Status', 'status'], 'is_featured' => ['Unggulan', 'bool'], 'published_at' => ['Tanggal terbit', 'datetime']];
    }

    public function query(): Builder
    {
        return News::with('category');
    }

    public function filters(): array
    {
        return ['status' => ['Status', ['published' => 'Terbit', 'draft' => 'Draf', 'archived' => 'Arsip']], 'category_id' => ['Kategori', NewsCategory::pluck('name', 'id')->all()]];
    }

    public function fields(?Model $item = null): array
    {
        return [
            F::make('title', 'Judul')->type('text')->required()->wide(),
            F::make('category_id', 'Kategori')->options(NewsCategory::where('is_active', true)->pluck('name', 'id')->all()),
            F::make('status', 'Status')->options(['draft' => 'Draf', 'published' => 'Terbit', 'archived' => 'Arsip'])->required(),
            F::make('published_at', 'Jadwal terbit')->type('datetime')->help('Isi waktu mendatang untuk menjadwalkan.'),
            F::make('is_featured', 'Jadikan berita utama')->type('checkbox'),
            F::make('excerpt', 'Ringkasan')->type('textarea')->rule('max:500'),
            F::make('content', 'Isi berita')->type('rich')->required(),
            F::make('featured_image', 'Gambar utama')->type('image'),
            F::make('image_caption', 'Keterangan gambar')->type('text'),
            F::make('video_url', 'Tautan video YouTube atau Vimeo')->type('url')->rule(function ($a, $v, $fail) {
                if ($v && ! VideoEmbed::url($v)) {
                    $fail('Gunakan tautan video YouTube atau Vimeo yang valid.');
                }
            }),
            F::make('seo_title', 'Judul SEO')->type('text'),
            F::make('meta_description', 'Deskripsi SEO')->type('textarea')->rule('max:500'),
        ];
    }

    public function prepare(array $data, ?Model $item, Request $request): array
    {
        $data['slug'] = $item?->slug ?: $this->uniqueSlug($data['title']);
        $data['excerpt'] = ($data['excerpt'] ?? null) ?: Str::limit(trim(html_entity_decode(strip_tags(str_replace('<', ' <', $data['content'])))), 160);
        $data['published_at'] = $data['status'] === 'published' ? (($data['published_at'] ?? null) ?: ($item?->published_at ?? now())) : null;
        if (isset($data['featured_image'])) {
            $data['thumbnail'] = $data['featured_image'];
        }
        $item ?? $data['author_id'] = $request->user()->id;

        return $data;
    }

    public function previewUrl(Model $item): ?string
    {
        return $item->status === 'published' ? route('public.news.show', $item) : null;
    }
}
