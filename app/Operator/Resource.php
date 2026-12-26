<?php

namespace App\Operator;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/** Definisi satu jenis konten operator: kolom daftar, isian formulir, dan aksinya. */
abstract class Resource
{
    public string $key;

    public string $label;

    /** @var class-string<Model> */
    public string $model;

    public array $search = ['title'];

    public array $sort = ['created_at', 'desc'];

    /** Kolom urutan; bila diisi, daftar bisa diseret. */
    public ?string $orderColumn = null;

    /** [kolom, nilai terbit, nilai draf] */
    public ?array $publish = null;

    public bool $duplicable = false;

    /** Kedalaman susunan induk-anak yang bisa diseret; 0 berarti bukan pohon. */
    public int $treeDepth = 0;

    /** Kolom impor => judul templat; kosong berarti tidak bisa diimpor. */
    public array $import = [];

    /** @return array<string,array{0:string,1?:string}> kolom => [judul, jenis] */
    abstract public function columns(): array;

    /** @return Field[] */
    abstract public function fields(?Model $item = null): array;

    /** @return array<string,array{0:string,1:array}> */
    public function filters(): array
    {
        return [];
    }

    public function query(): Builder
    {
        return $this->model::query();
    }

    public function prepare(array $data, ?Model $item, Request $request): array
    {
        return $data;
    }

    public function saved(Model $item, Request $request): void {}

    public function previewUrl(Model $item): ?string
    {
        return null;
    }

    public function title(Model $item): string
    {
        return (string) ($item->title ?? $item->name ?? $item->question ?? $item->label ?? $item->participant_name ?? "#{$item->getKey()}");
    }

    /** Menjalankan filter khusus; default membandingkan kolom secara langsung. */
    public function filter(Builder $query, string $name, string $value): void
    {
        $query->where($name, $value);
    }

    public function importRow(array $data): array
    {
        return $data;
    }

    protected function uniqueSlug(string $text): string
    {
        $base = Str::slug($text) ?: 'data';
        $slug = $base;
        $soft = in_array(SoftDeletes::class, class_uses_recursive($this->model), true);
        for ($i = 2; ($soft ? $this->model::withTrashed() : $this->model::query())->where('slug', $slug)->exists(); $i++) {
            $slug = "{$base}-{$i}";
        }

        return $slug;
    }
}
