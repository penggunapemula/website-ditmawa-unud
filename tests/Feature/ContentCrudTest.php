<?php

use App\Models\Story;
use App\Operator\Registry;
use App\Support\Navigation;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/** Isian minimal yang sah, diturunkan dari definisi formulir. */
function payload(array $fields): array
{
    $data = [];
    foreach ($fields as $field) {
        if (! in_array('required', $field->rules, true)) {
            continue;
        }
        $data[$field->name] = match ($field->type) {
            'select' => array_key_first($field->options),
            'date' => $field->name === 'open_at' ? '2026-01-01' : '2026-12-31',
            'datetime' => $field->name === 'start_at' || $field->name === 'open_at' ? '2026-01-01T08:00' : '2026-12-31T08:00',
            'number' => 2026,
            'url' => 'https://example.org',
            'email' => 'uji@example.org',
            'file' => UploadedFile::fake()->create('uji.pdf', 10, 'application/pdf'),
            'steps' => [['title' => 'Mulai', 'shape' => 'start', 'phase' => 'Persiapan', 'lane' => 'mahasiswa']],
            default => 'Uji '.$field->name,
        };
    }

    return $data;
}

beforeEach(function () {
    Storage::fake('public');
    $this->seed();
    $this->actingAs(operator());
});

it('menambah, mengubah, dan menghapus data', function (string $key) {
    $resource = Registry::get($key);
    $model = $resource->model;
    $before = $model::count();

    $this->get(route('operator.cms.create', $key))->assertOk();
    $data = payload($resource->fields(null));
    $this->post(route('operator.cms.store', $key), $data)->assertSessionHasNoErrors()->assertRedirect();
    expect($model::count())->toBe($before + 1);

    $item = $model::orderByDesc('id')->first();
    $this->get(Navigation::url($key))->assertOk();
    $this->get(route('operator.cms.edit', [$key, $item->getKey()]))->assertOk();
    $this->put(route('operator.cms.update', [$key, $item->getKey()]), payload($resource->fields($item)))->assertSessionHasNoErrors()->assertRedirect();
    $this->post(route('operator.cms.preview', $key), $data)->assertOk();

    $this->delete(route('operator.cms.destroy', [$key, $item->getKey()]))->assertRedirect();
    expect($model::count())->toBe($before);

    if (in_array(SoftDeletes::class, class_uses_recursive($model), true)) {
        $this->get(route('operator.trash.index'))->assertOk();
        $this->post(route('operator.trash.restore', [$key, $item->getKey()]))->assertRedirect();
        expect($model::count())->toBe($before + 1);
    }
})->with(array_keys(Registry::MAP));

it('lists uploaded documents without requiring intl', function () {
    $this->post(route('operator.cms.store', 'dokumen'), payload(Registry::get('dokumen')->fields(null)))
        ->assertSessionHasNoErrors();

    $this->get(Navigation::url('dokumen'))->assertOk()->assertSee('10 KB');
});

it('previews edited documents submitted with put', function () {
    $this->put(route('operator.cms.preview', 'dokumen'), payload(Registry::get('dokumen')->fields(null)))
        ->assertOk();
});

it('menggandakan data yang mendukung salinan', function (string $key) {
    $resource = Registry::get($key);
    $this->post(route('operator.cms.store', $key), payload($resource->fields(null)));
    $item = $resource->model::orderByDesc('id')->first();

    $this->post(route('operator.cms.duplicate', [$key, $item->getKey()]))->assertRedirect()->assertSessionHasNoErrors();
})->with(fn () => collect(Registry::MAP)->filter(fn ($class) => (new $class)->duplicable)->keys()->all());

it('menyimpan urutan hasil seret', function (string $key) {
    $resource = Registry::get($key);
    foreach ([1, 2] as $i) {
        $this->post(route('operator.cms.store', $key), payload($resource->fields(null)));
    }
    $ids = $resource->model::orderByDesc('id')->take(2)->pluck('id')->all();

    $this->postJson(route('operator.cms.reorder', $key), ['ids' => $ids])->assertOk();
    expect((int) $resource->model::find($ids[0])->{$resource->orderColumn})->toBe(1);
})->with(fn () => collect(Registry::MAP)->filter(fn ($class) => (new $class)->orderColumn !== null)->keys()->all());

it('menjalankan aksi massal terbit dan hapus', function (string $key) {
    $resource = Registry::get($key);
    $this->post(route('operator.cms.store', $key), payload($resource->fields(null)));
    $id = $resource->model::orderByDesc('id')->value('id');

    foreach (['publish', 'unpublish', 'delete'] as $action) {
        $this->post(route('operator.content.bulk', $key), ['ids' => [$id], 'action' => $action])->assertRedirect()->assertSessionHasNoErrors();
    }
    expect($resource->model::find($id))->toBeNull();
})->with(fn () => collect(Registry::MAP)->filter(fn ($class) => (new $class)->publish !== null)->keys()->all());

it('menolak menerbitkan cerita tanpa persetujuan', function () {
    $this->post(route('operator.cms.store', 'cerita'), ['title' => 'Kisah', 'body' => 'Isi', 'is_published' => 1])
        ->assertSessionHasErrors('is_published');
    expect(Story::count())->toBe(0);
});

it('menolak gambar lebih dari 4 MB', function () {
    $this->post(route('operator.cms.store', 'banner'), ['title' => 'Besar', 'image' => UploadedFile::fake()->image('besar.jpg')->size(5000)])
        ->assertSessionHasErrors('image');
});

it('menyimpan album beserta fotonya', function () {
    $this->post(route('operator.cms.store', 'galeri'), ['title' => 'Album', 'is_published' => 1, 'images' => [UploadedFile::fake()->image('a.jpg')]])
        ->assertSessionHasNoErrors();
    $this->get('/galeri')->assertOk()->assertSee('Album');
});
