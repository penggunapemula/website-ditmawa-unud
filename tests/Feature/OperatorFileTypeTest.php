<?php

use App\Models\DirectorateDocument;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/** UploadedFile::fake() menebak jenis dari nama; yang ini membaca isi berkas seperti di server. */
function berkasAsli(string $nama, string $isi): UploadedFile
{
    $path = tempnam(sys_get_temp_dir(), 'u');
    file_put_contents($path, $isi);

    return new UploadedFile($path, $nama, null, null, true);
}

/** Berkas ZIP biasa: meniru dokumen Office yang isinya tidak dikenali lebih rinci. */
function berkasZip(string $nama): UploadedFile
{
    $path = tempnam(sys_get_temp_dir(), 'z');
    $zip = new ZipArchive;
    $zip->open($path, ZipArchive::OVERWRITE);
    $zip->addFromString('isi.txt', 'uji');
    $zip->close();

    return new UploadedFile($path, $nama, null, null, true);
}

it('menerima dokumen Office yang terbaca sebagai ZIP dan mempertahankan ekstensinya', function () {
    Storage::fake('public');

    $this->actingAs(User::factory()->create())
        ->post(route('operator.cms.store', 'dokumen'), ['title' => 'Formulir', 'category' => 'Panduan', 'is_public' => 1, 'file' => berkasZip('Formulir.DOCX')])
        ->assertSessionHasNoErrors();

    $dokumen = DirectorateDocument::firstOrFail();
    expect($dokumen->file_path)->toEndWith('.docx');
    expect($dokumen->mime_type)->toBe('application/vnd.openxmlformats-officedocument.wordprocessingml.document');
    $this->get(route('public.documents.download', $dokumen))->assertOk()->assertDownload('Formulir.DOCX');
});

it('menolak berkas dengan ekstensi atau isi yang tidak diizinkan', function (string $nama, string $isi) {
    Storage::fake('public');

    $this->actingAs(User::factory()->create())
        ->post(route('operator.cms.store', 'dokumen'), ['title' => 'X', 'category' => 'Panduan', 'file' => berkasAsli($nama, $isi)])
        ->assertSessionHasErrors('file');

    expect(DirectorateDocument::count())->toBe(0);
})->with([
    'skrip' => ['jahat.php', '<?php echo 1;'],
    'skrip berganti nama' => ['jahat.docx', '<?php echo 1;'],
    'HTML berganti nama' => ['jahat.pdf', '<html><script>alert(1)</script></html>'],
]);
