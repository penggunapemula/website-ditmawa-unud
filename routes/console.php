<?php

use App\Models\User;
use App\Support\Assistant\Assistant;
use App\Support\SampleContent;
use App\Support\Trash;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

Artisan::command('operator:buat', function () {
    $email = $this->ask('Email operator');
    $password = $this->secret('Kata sandi (minimal 10 karakter)');
    if (! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen((string) $password) < 10) {
        $this->error('Email tidak valid atau kata sandi terlalu pendek.');

        return 1;
    }
    User::updateOrCreate(['email' => $email], ['name' => 'Operator Direktorat', 'password' => $password, 'role' => 'admin', 'is_active' => true]);
    $this->info('Akun operator siap.');
})->purpose('Membuat atau memperbarui akun operator');

Artisan::command('sampah:bersihkan', function () {
    $this->info(Trash::purge(30).' data dihapus permanen.');
})->purpose('Menghapus permanen isi Sampah yang berumur lebih dari 30 hari');

Schedule::command('sampah:bersihkan')->daily();

Artisan::command('cadangan:pulihkan {zip}', function (string $zip) {
    $archive = new ZipArchive;
    if ($archive->open($zip) !== true) {
        $this->error('Berkas cadangan tidak dapat dibuka.');

        return 1;
    }
    if (! $this->confirm('Isi tabel akan DIGANTI dengan isi cadangan. Lanjutkan?')) {
        return 1;
    }
    Schema::disableForeignKeyConstraints();
    for ($i = 0; $i < $archive->numFiles; $i++) {
        $name = $archive->getNameIndex($i);
        if (preg_match('~^database/(\w+)\.json$~', $name, $m) && Schema::hasTable($m[1])) {
            DB::table($m[1])->delete();
            foreach (array_chunk(json_decode($archive->getFromIndex($i), true), 100) as $rows) {
                DB::table($m[1])->insert($rows);
            }
        } elseif (preg_match('~^berkas-(publik|privat)/(.+)$~', $name, $m) && ! str_contains($m[2], '..')) {
            Storage::disk($m[1] === 'publik' ? 'public' : 'local')->put($m[2], $archive->getFromIndex($i));
        }
    }
    Schema::enableForeignKeyConstraints();
    $this->info('Pemulihan selesai.');
})->purpose('Memulihkan data dari berkas cadangan');

Artisan::command('contoh:isi', function () {
    try {
        $count = SampleContent::install();
    } catch (RuntimeException $e) {
        $this->error($e->getMessage());

        return 1;
    }
    $this->info($count ? "Data contoh dipasang ({$count} catatan)." : 'Data contoh sudah terpasang.');
})->purpose('Mengisi data contoh berlabel "(contoh)"');

Artisan::command('contoh:hapus', function () {
    $this->info(SampleContent::remove().' data contoh dihapus. Data operator tidak disentuh.');
})->purpose('Menghapus seluruh data contoh, termasuk statistik dan alur bertanda contoh');

Artisan::command('ai:cek', function (Assistant $assistant) {
    if (! Assistant::configured()) {
        $this->warn('GEMINI_API_KEY dan GROQ_API_KEY kosong. Chat tetap menjawab dari data website, tanpa AI.');

        return 1;
    }
    Cache::forget('ai-error');
    $answer = $assistant->answer([(object) ['sender' => 'user', 'body' => 'Apa saja layanan kemahasiswaan?']], 'cek-'.now()->timestamp);
    if ($answer['by'] === 'ai') {
        $this->info("AI tersambung. Contoh jawaban:\n".$answer['text']);

        return 0;
    }
    $error = (string) Cache::get('ai-error', 'Batas harian tercapai atau jawaban kosong.');
    $this->error($error);
    if (str_contains($error, 'cURL error 60')) {
        $this->line('PHP di Windows belum punya sertifikat. Unduh https://curl.se/ca/cacert.pem, lalu isi curl.cainfo di php.ini dengan lokasinya.');
    }

    return 1;
})->purpose('Menguji sambungan asisten AI');
