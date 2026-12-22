<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Penyimpanan file privat (disk "local" => storage/app/private).
 * Dipakai bersama oleh modul Prestasi, PKM, dan Chat agar tidak duplikasi.
 */
class PrivateFileStorage
{
    public const DISK = 'local';

    /** @return array{original_name:string,file_path:string,mime_type:?string,file_size:int} */
    public function store(UploadedFile $file, string $directory): array
    {
        return [
            'original_name' => $file->getClientOriginalName(),
            'file_path' => $file->store($directory, self::DISK),
            'mime_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize(),
        ];
    }

    public function delete(string $path): void
    {
        Storage::disk(self::DISK)->delete($path);
    }

    public function download(string $path, string $name): StreamedResponse
    {
        abort_unless(Storage::disk(self::DISK)->exists($path), 404);

        return Storage::disk(self::DISK)->download($path, $name);
    }
}
