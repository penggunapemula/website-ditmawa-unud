<?php

use App\Models\DirectorateDocument;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    $this->operator = User::factory()->create();
});

function unggahDokumen($test, array $extra = []): DirectorateDocument
{
    $test->actingAs($test->operator)->post(route('operator.cms.store', 'dokumen'), array_merge([
        'title' => 'Panduan Beasiswa', 'category' => 'Panduan', 'is_public' => '1',
        'file' => UploadedFile::fake()->create('panduan.pdf', 3000, 'application/pdf'),
    ], $extra))->assertSessionHasNoErrors();

    return DirectorateDocument::latest('id')->firstOrFail();
}

it('menampilkan dokumen yang baru diunggah di beranda', function () {
    unggahDokumen($this);

    $this->get('/')->assertSee('Dokumen terbaru')->assertSee('Panduan Beasiswa');
});

it('tidak menampilkan dokumen nonpublik di beranda, tetapi operator tetap bisa melihatnya', function () {
    $document = unggahDokumen($this, ['is_public' => '0']);

    $this->actingAs($this->operator)->get(route('operator.documents.file', $document))->assertOk()->assertHeader('content-type', 'application/pdf');
    $this->get('/')->assertDontSee('Panduan Beasiswa');
    auth()->logout();
    $this->get(route('operator.documents.file', $document))->assertRedirect(route('operator.login'));
});

it('menampilkan isi PDF pada pratinjau, termasuk dari formulir ubah', function () {
    $document = unggahDokumen($this);

    $this->actingAs($this->operator)->put(route('operator.cms.preview', ['section' => 'dokumen', 'id' => $document->id]), ['title' => 'Judul baru'])
        ->assertOk()->assertSee('Judul baru')->assertSee(route('operator.documents.file', $document));
    $this->post(route('operator.cms.preview', 'dokumen'), ['title' => 'X', 'file' => UploadedFile::fake()->create('a.pdf', 10, 'application/pdf')])
        ->assertOk()->assertSee('data:application/pdf;base64,', false);
});
