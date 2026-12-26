<?php

namespace App\Operator\Resources;

use App\Models\Flow;
use App\Operator\Field as F;
use App\Operator\Resource;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class AlurResource extends Resource
{
    public string $key = 'alur';

    public string $label = 'Alur Pendaftaran';

    public string $model = Flow::class;

    public array $search = ['title'];

    public ?string $orderColumn = 'sort_order';

    public array $sort = ['sort_order', 'asc'];

    public ?array $publish = ['is_published', true, false];

    public function columns(): array
    {
        return ['program' => ['Program', 'badge'], 'title' => ['Judul'], 'is_sample' => ['Data contoh', 'bool'], 'is_published' => ['Terbit', 'bool']];
    }

    public function fields(?Model $item = null): array
    {
        return [
            F::make('program', 'Program')->options(Flow::PROGRAMS)->required(),
            F::make('title', 'Judul')->type('text')->required(),
            F::make('register_url', 'Tautan daftar')->type('url'),
            F::make('is_sample', 'Tandai sebagai data contoh (belum resmi)')->type('checkbox'),
            F::make('is_published', 'Terbitkan')->type('checkbox'),
            F::make('steps', 'Langkah alur')->type('steps')->required()->help('Seret untuk mengurutkan. Pada langkah keputusan, isi teks untuk jawaban Tidak.'),
        ];
    }

    public function prepare(array $data, ?Model $item, Request $request): array
    {
        $data['steps'] = collect($data['steps'])->filter(fn ($s) => filled($s['title'] ?? null))->map(fn ($s) => [
            'title' => mb_substr($s['title'], 0, 120),
            'shape' => in_array($s['shape'] ?? '', ['start', 'step', 'ask', 'end'], true) ? $s['shape'] : 'step',
            'phase' => mb_substr($s['phase'] ?? 'Persiapan', 0, 40),
            'lane' => ($s['lane'] ?? '') === 'direktorat' ? 'direktorat' : 'mahasiswa',
            'text' => mb_substr($s['text'] ?? '', 0, 800),
            'docs' => mb_substr($s['docs'] ?? '', 0, 400),
            'due' => mb_substr($s['due'] ?? '', 0, 120),
            'url' => filter_var($s['url'] ?? '', FILTER_VALIDATE_URL) && str_starts_with($s['url'], 'http') ? $s['url'] : '',
            'no' => mb_substr($s['no'] ?? '', 0, 200),
        ])->values()->all();

        return $data;
    }

    public function previewUrl(Model $item): ?string
    {
        return $item->is_published ? route('public.flow', ['program' => $item->program]) : null;
    }
}
