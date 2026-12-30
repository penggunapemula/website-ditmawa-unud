<?php

namespace App\Support;

use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/** Menyimpan unggahan, memperkecil gambar besar, lalu mencatatnya di Pustaka Media. */
class MediaStore
{
    private const MAX_SIDE = 1920;

    public static function put(UploadedFile $file, string $dir): string
    {
        // Ekstensi asli dipertahankan untuk dokumen; tebakan dari isi bisa menghasilkan ".zip".
        $extension = strtolower($file->getClientOriginalExtension());
        $path = self::compress($file, $dir) ?? (isset(DocumentFile::MIMES[$extension])
            ? $file->storeAs($dir, bin2hex(random_bytes(20)).'.'.$extension, 'public')
            : $file->store($dir, 'public'));
        Media::create([
            'path' => $path,
            'name' => $file->getClientOriginalName(),
            'mime' => DocumentFile::MIMES[pathinfo($path, PATHINFO_EXTENSION)] ?? (Storage::disk('public')->mimeType($path) ?: $file->getMimeType()),
            'size' => Storage::disk('public')->size($path),
        ]);

        return $path;
    }

    private static function compress(UploadedFile $file, string $dir): ?string
    {
        if (! in_array($file->getMimeType(), ['image/jpeg', 'image/png', 'image/webp'], true) || ! function_exists('imagewebp')) {
            return null;
        }
        [$w, $h] = getimagesize($file->getRealPath()) ?: [0, 0];
        // Gambar raksasa dibiarkan agar tidak menghabiskan memori.
        if (! $w || $w * $h > 30_000_000) {
            return null;
        }
        $image = @imagecreatefromstring((string) file_get_contents($file->getRealPath()));
        if (! $image) {
            return null;
        }
        imagepalettetotruecolor($image);
        imagesavealpha($image, true);
        if (max($w, $h) > self::MAX_SIDE) {
            $image = imagescale($image, (int) round($w * self::MAX_SIDE / max($w, $h)));
        }
        $path = $dir.'/'.bin2hex(random_bytes(16)).'.webp';
        self::write($image, $path);
        foreach (Img::WIDTHS as $width) {
            if ($width < imagesx($image)) {
                self::write(imagescale($image, $width), Img::variant($path, $width));
            }
        }

        return $path;
    }

    private static function write(\GdImage $image, string $path): void
    {
        imagesavealpha($image, true);
        ob_start();
        imagewebp($image, null, 82);
        Storage::disk('public')->put($path, ob_get_clean());
    }
}
