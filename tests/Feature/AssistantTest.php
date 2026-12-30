<?php

use App\Models\Faq;
use App\Models\Scholarship;
use App\Support\Assistant\Assistant;
use App\Support\Assistant\Knowledge;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    config(['services.gemini.key' => null, 'services.groq.key' => null]);
    Http::preventStrayRequests();
    Faq::create(['question' => 'Bagaimana cara mengurus surat keterangan beasiswa', 'answer' => 'Ajukan lewat bagian kemahasiswaan fakultas.', 'category' => 'umum', 'is_active' => true]);
});

function tanya(string $pesan)
{
    return test()->postJson('/live-chat/pesan', ['body' => $pesan, 'mode' => 'ai'])->assertOk();
}

it('menjawab dari data website walau tanpa kunci AI', function () {
    $balasan = tanya('cara urus surat keterangan beasiswa?')->json('messages.1');

    expect($balasan['body'])->toContain('Ajukan lewat bagian kemahasiswaan fakultas');
    expect($balasan['sources'][0]['url'])->toStartWith('http');
});

it('mengaku tidak tahu dan tidak mengarang', function () {
    expect(tanya('resep rendang daging sapi')->json('messages.1.body'))->toContain('belum menemukan');
});

it('mengirim data publik ke Gemini tanpa data pribadi penanya', function () {
    config(['services.gemini.key' => 'kunci-uji']);
    Scholarship::create(['name' => 'Beasiswa Tersembunyi', 'slug' => 'tersembunyi', 'provider' => 'X', 'is_published' => false, 'open_at' => today(), 'close_at' => today()->addDays(3)]);
    Http::fake(['generativelanguage.googleapis.com/*' => Http::response(['candidates' => [['content' => ['parts' => [['text' => 'pikir', 'thought' => true], ['text' => '**Jawaban** dari AI']]]]]])]);

    expect(tanya('surat beasiswa, email saya a@b.com NIM 2305551234')->json('messages.1.body'))->toBe('Jawaban dari AI');

    Http::assertSent(function ($request) {
        $isi = $request->body();

        return $request->hasHeader('x-goog-api-key', 'kunci-uji') && str_contains($isi, 'surat keterangan beasiswa')
            && ! str_contains($isi, 'a@b.com') && ! str_contains($isi, '2305551234') && ! str_contains($isi, 'Tersembunyi');
    });
});

it('pindah ke model cadangan lalu Groq bila Gemini penuh', function () {
    config(['services.gemini.key' => 'a', 'services.groq.key' => 'b']);
    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::response(['error' => ['message' => 'kuota habis']], 429),
        'api.groq.com/*' => Http::response(['choices' => [['message' => ['content' => 'Dari Groq']]]]),
    ]);

    expect(tanya('surat beasiswa')->json('messages.1.body'))->toBe('Dari Groq');
    Http::assertSentCount(3);
});

it('tetap menjawab saat jaringan ke AI putus', function () {
    config(['services.gemini.key' => 'a']);
    Http::fake(fn () => throw new ConnectionException('cURL error 60'));

    expect(tanya('surat keterangan beasiswa')->json('messages.1.body'))->toContain('fakultas');
});

it('berhenti memakai kuota setelah batas per pengunjung', function () {
    config(['services.gemini.key' => 'a', 'services.assistant.per_visitor' => 1]);
    Http::fake(['*' => Http::response(['candidates' => [['content' => ['parts' => [['text' => 'AI']]]]]])]);
    $riwayat = [(object) ['sender' => 'user', 'body' => 'surat keterangan beasiswa']];

    expect(app(Assistant::class)->answer($riwayat, 'x')['by'])->toBe('ai');
    expect(app(Assistant::class)->answer($riwayat, 'x')['by'])->toBe('lokal');
});

it('memberi label data contoh, dan membuangnya di produksi', function () {
    $faq = Faq::create(['question' => 'Zebra', 'answer' => 'Belang', 'category' => 'umum', 'is_active' => true]);
    DB::table('sample_records')->insert(['model' => Faq::class, 'record_id' => $faq->id]);

    expect(app(Knowledge::class)->search('zebra')[0]['text'])->toContain('DATA CONTOH');

    app()->detectEnvironment(fn () => 'production');
    expect(app(Knowledge::class)->search('zebra'))->toBeEmpty();
});

it('tidak galat saat parameter alamat dikirim sebagai larik', function (string $url) {
    $this->get($url.'?q[]=a&kategori[]=b&status[]=c&uid[]=d')->assertOk();
})->with(['/berita', '/beasiswa', '/agenda', '/dokumen', '/ormawa', '/prestasi-publik', '/kalender-tenggat.ics']);
