<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Http\Requests\ResourceRequest;
use App\Models\Competition;
use App\Models\DirectorateDocument;
use App\Models\Media;
use App\Modules\PKM\Models\PkmPeriod;
use App\Modules\PKM\Models\PkmScheme;
use App\Modules\PKM\Models\PkmTeam;
use App\Operator\Registry;
use App\Operator\Resource;
use App\Support\ActivityLogger;
use App\Support\DocumentFile;
use App\Support\MediaStore;
use App\Support\Navigation;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;

/** Satu pola daftar dan formulir untuk semua jenis konten; rinciannya ada di App\Operator\Resources. */
class ResourceController extends Controller
{
    public function index(Request $request)
    {
        $resource = $this->resource($request);
        $query = $resource->query();
        if (($term = trim((string) $request->query('q'))) !== '') {
            $query->where(function ($q) use ($resource, $term) {
                foreach ($resource->search as $column) {
                    $q->orWhere($column, 'like', "%{$term}%");
                }
            });
        }
        foreach ($resource->filters() as $name => $filter) {
            $value = (string) $request->query($name);
            if ($value !== '') {
                $resource->filter($query, $name, $value);
            }
        }
        $columns = $resource->columns();
        $sortable = array_keys(array_filter($columns, fn ($c, $k) => ! str_contains($k, '.') && ! in_array($k, ['state', 'open_state']), ARRAY_FILTER_USE_BOTH));
        $sort = in_array($request->query('urut'), $sortable, true) ? $request->query('urut') : $resource->sort[0];
        $direction = $request->query('arah') ? ($request->query('arah') === 'asc' ? 'asc' : 'desc') : $resource->sort[1];

        return view('operator.resource.index', [
            'resource' => $resource,
            'items' => $query->orderBy($sort, $direction)->orderByDesc('id')->paginate($resource->orderColumn ? 100 : 15)->withQueryString(),
            'columns' => $columns,
            'sortable' => $sortable,
            'sort' => $sort,
            'direction' => $direction,
            'tree' => $resource->treeDepth ? $resource->model::orderBy($resource->orderColumn)->orderBy('id')->get() : null,
            'reorderable' => ! $resource->treeDepth && $resource->orderColumn && $sort === $resource->orderColumn && $direction === 'asc' && ! $request->query('q'),
        ]);
    }

    public function create(Request $request)
    {
        $resource = $this->resource($request);

        return $this->form($resource, new $resource->model);
    }

    public function edit(Request $request)
    {
        $resource = $this->resource($request);

        return $this->form($resource, $this->item($request, $resource));
    }

    private function form(Resource $resource, Model $item)
    {
        return view('operator.resource.form', [
            'resource' => $resource,
            'item' => $item,
            'fields' => $resource->fields($item->exists ? $item : null),
            'library' => Media::where('mime', 'like', 'image/%')->latest()->take(40)->get(),
        ]);
    }

    public function store(ResourceRequest $request)
    {
        return $this->save($request, $this->resource($request), null);
    }

    public function update(ResourceRequest $request)
    {
        $resource = $this->resource($request);

        return $this->save($request, $resource, $this->item($request, $resource));
    }

    private function save(ResourceRequest $request, Resource $resource, ?Model $item)
    {
        $data = $request->validated();
        foreach ($resource->fields($item) as $field) {
            if ($field->type === 'checkbox') {
                $data[$field->name] = $request->boolean($field->name);
            }
            if (in_array($field->type, ['image', 'file'], true)) {
                if ($field->type === 'image' && ($pick = Media::find($request->integer("{$field->name}_library")))) {
                    $data[$field->name] = $pick->path;
                } elseif ($field->type === 'image' && $request->hasFile($field->name)) {
                    $data[$field->name] = MediaStore::put($request->file($field->name), $resource->key);
                } elseif ($field->type === 'file' && $field->name !== 'file' && $request->hasFile($field->name)) {
                    $data[$field->name] = MediaStore::put($request->file($field->name), 'attachments');
                } elseif ($field->name !== 'file') {
                    unset($data[$field->name]);
                }
            }
        }
        if ($resource->orderColumn && ! $item) {
            $data[$resource->orderColumn] = (int) $resource->model::max($resource->orderColumn) + 1;
        }
        $data = $resource->prepare($data, $item, $request);
        if ($item) {
            $item->update($data);
        } else {
            $item = $resource->model::create($data);
        }
        $resource->saved($item, $request);
        $verb = $item->wasRecentlyCreated ? 'Membuat' : 'Memperbarui';
        ActivityLogger::log("{$resource->key}.saved", "{$verb} {$resource->label}: {$resource->title($item)}", $item);

        return redirect($this->indexUrl($resource))->with('success', "{$resource->label} berhasil disimpan.")->with('highlight', $item->getKey());
    }

    public function destroy(Request $request)
    {
        $resource = $this->resource($request);
        $item = $this->item($request, $resource);
        $title = $resource->title($item);
        if (! $this->remove($item)) {
            return back()->with('error', "“{$title}” masih dipakai data lain sehingga tidak dapat dihapus.");
        }
        ActivityLogger::log("{$resource->key}.deleted", "Menghapus {$resource->label}: {$title}");

        return redirect($this->indexUrl($resource))->with('success', 'Data dihapus.');
    }

    public function bulk(Request $request)
    {
        $resource = $this->resource($request);
        $data = $request->validate(['ids' => ['required', 'array', 'max:100'], 'ids.*' => ['integer'], 'action' => ['required', 'in:publish,unpublish,delete,restore']]);
        $soft = in_array(SoftDeletes::class, class_uses_recursive($resource->model), true);
        $items = ($soft ? $resource->model::withTrashed() : $resource->model::query())->whereKey($data['ids'])->get();
        $done = 0;
        foreach ($items as $item) {
            if ($data['action'] === 'delete') {
                $done += $this->remove($item) ? 1 : 0;
            } elseif ($data['action'] === 'restore' && $soft) {
                $item->restore();
                $done++;
            } elseif ($resource->publish && in_array($data['action'], ['publish', 'unpublish'], true)) {
                [$column, $on, $off] = $resource->publish;
                $publish = $data['action'] === 'publish';
                if ($publish && $resource->key === 'cerita' && ! $item->has_consent) {
                    continue;
                }
                $item->{$column} = $publish ? $on : $off;
                if (in_array($resource->key, ['berita', 'prestasi', 'pengumuman'], true)) {
                    $item->published_at = $publish ? ($item->published_at ?? now()) : null;
                }
                $item->save();
                $done++;
            }
        }
        ActivityLogger::log("{$resource->key}.bulk", "Aksi massal {$data['action']} pada {$done} {$resource->label}");

        return back()->with('success', "{$done} data diproses.");
    }

    public function reorder(Request $request)
    {
        $resource = $this->resource($request);
        abort_unless($resource->orderColumn, 404);
        $data = $request->validate(['ids' => ['required', 'array', 'max:200'], 'ids.*' => ['integer']]);
        foreach ($data['ids'] as $position => $id) {
            $resource->model::whereKey($id)->update([$resource->orderColumn => $position + 1]);
        }
        ActivityLogger::log("{$resource->key}.reordered", "Mengubah urutan {$resource->label}");

        return response()->json(['ok' => true]);
    }

    public function arrange(Request $request)
    {
        $resource = $this->resource($request);
        abort_unless($resource->treeDepth, 404);
        $data = $request->validate(['items' => ['required', 'array', 'max:200'], 'items.*.id' => ['required', 'integer', 'distinct'], 'items.*.parent_id' => ['nullable', 'integer']]);
        $parents = collect($data['items'])->mapWithKeys(fn ($row) => [(int) $row['id'] => isset($row['parent_id']) ? (int) $row['parent_id'] : null]);
        abort_unless($resource->model::whereKey($parents->keys())->count() === $parents->count(), 422);

        // Setiap butir harus sampai ke akar tanpa melewati batas kedalaman; ini sekaligus menolak lingkaran.
        foreach ($parents as $parent) {
            for ($depth = 1; $parent !== null; $depth++) {
                abort_unless($parents->has($parent) && $depth < $resource->treeDepth, 422, 'Susunan tidak valid.');
                $parent = $parents[$parent];
            }
        }
        $position = 0;
        foreach ($parents as $id => $parent) {
            $resource->model::whereKey($id)->update(['parent_id' => $parent, $resource->orderColumn => ++$position]);
        }
        ActivityLogger::log("{$resource->key}.arranged", "Menyusun ulang {$resource->label}");

        return response()->json(['ok' => true]);
    }

    public function duplicate(Request $request)
    {
        $resource = $this->resource($request);
        abort_unless($resource->duplicable, 404);
        $item = $this->item($request, $resource);
        $copy = $item->replicate();
        if (isset($copy->slug)) {
            $copy->slug = $item->slug.'-salinan-'.now()->format('His');
        }
        if (isset($copy->name)) {
            $copy->name = "{$item->name} (salinan)";
        } else {
            $copy->title = "{$item->title} (salinan)";
        }
        if ($resource->publish) {
            $copy->{$resource->publish[0]} = $resource->publish[2];
        }
        $copy->save();

        return redirect()->route('operator.cms.edit', [$resource->key, $copy->getKey()])->with('success', 'Salinan dibuat sebagai draf. Sesuaikan tanggalnya.');
    }

    public function preview(Request $request)
    {
        $resource = $this->resource($request);
        $rows = collect($resource->fields(null))
            ->reject(fn ($f) => in_array($f->type, ['image', 'images', 'file', 'steps', 'checkbox'], true))
            ->mapWithKeys(function ($f) use ($request) {
                $value = $request->input($f->name);

                return [$f->label => is_scalar($value) ? ($f->options[$value] ?? $value) : null];
            })
            ->filter(fn ($v) => is_scalar($v) && trim((string) $v) !== '');

        return view('operator.resource.preview', ['resource' => $resource, 'rows' => $rows, 'attachment' => $this->previewFile($request, $resource)]);
    }

    /** Berkas yang baru dipilih ditanam langsung di halaman pratinjau, tanpa disimpan di server. */
    private function previewFile(Request $request, Resource $resource): ?array
    {
        $request->validate(['file' => ['nullable', ...DocumentFile::rules()]]);
        if ($file = $request->file('file')) {
            $pdf = strtolower($file->getClientOriginalExtension()) === 'pdf';

            return ['name' => $file->getClientOriginalName(), 'src' => $pdf ? 'data:application/pdf;base64,'.base64_encode($file->getContent()) : null];
        }
        if ($resource->key === 'dokumen' && ($document = DirectorateDocument::find($request->integer('id')))) {
            return ['name' => $document->original_filename, 'src' => $document->mime_type === 'application/pdf' ? route('operator.documents.file', $document) : null];
        }

        return null;
    }

    private function remove(Model $item): bool
    {
        $inUse = match (true) {
            $item instanceof Competition => $item->registrations()->exists(),
            $item instanceof PkmScheme => PkmTeam::where('scheme_id', $item->id)->exists(),
            $item instanceof PkmPeriod => PkmTeam::where('period_id', $item->id)->exists(),
            default => false,
        };

        return ! $inUse && (bool) $item->delete();
    }

    private function resource(Request $request): Resource
    {
        return Registry::get((string) ($request->route('section') ?? $request->route()->defaults['resource'] ?? ''));
    }

    private function item(Request $request, Resource $resource): Model
    {
        $value = $request->route('id') ?? $request->route('news') ?? $request->route('announcement') ?? $request->route('competition');

        return $resource->model::findOrFail((int) $value);
    }

    private function indexUrl(Resource $resource): string
    {
        return Navigation::url($resource->key);
    }
}
