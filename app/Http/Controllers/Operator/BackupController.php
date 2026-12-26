<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Support\ActivityLogger;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

/** Cadangan: seluruh tabel sebagai JSON (tidak bergantung jenis database) dan berkas unggahan. */
class BackupController extends Controller
{
    private const SKIP = ['sessions', 'cache', 'cache_locks', 'jobs', 'job_batches', 'failed_jobs', 'password_reset_tokens', 'migrations'];

    public function index()
    {
        return view('operator.backup');
    }

    public function download()
    {
        $path = tempnam(sys_get_temp_dir(), 'cadangan');
        $zip = new ZipArchive;
        $zip->open($path, ZipArchive::OVERWRITE);
        foreach (Schema::getTableListing(schemaQualified: false) as $table) {
            if (in_array($table, self::SKIP, true) || str_starts_with($table, 'sqlite_')) {
                continue;
            }
            $zip->addFromString("database/{$table}.json", DB::table($table)->get()->toJson(JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE));
        }
        foreach (['public' => 'berkas-publik', 'local' => 'berkas-privat'] as $disk => $folder) {
            foreach (Storage::disk($disk)->allFiles() as $file) {
                if (! str_starts_with(basename($file), '.')) {
                    $zip->addFile(Storage::disk($disk)->path($file), "{$folder}/{$file}");
                }
            }
        }
        $zip->addFromString('PEMULIHAN.txt', "1. Jalankan `php artisan migrate` pada database kosong.\n2. Jalankan `php artisan cadangan:pulihkan /path/cadangan.zip`.\n3. Jalankan `php artisan storage:link`.\nBerkas ini memuat data pribadi: simpan di tempat terbatas.\n");
        $zip->close();
        ActivityLogger::log('backup.downloaded', 'Mengunduh cadangan data');

        return response()->download($path, 'cadangan-ditmawa-'.now()->format('Ymd-Hi').'.zip')->deleteFileAfterSend();
    }
}
