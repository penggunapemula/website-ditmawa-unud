<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

/** Menyusun srcset dari varian kecil yang dibuat MediaStore saat unggah. */
class Img
{
    public const WIDTHS = [480, 960];

    public static function variant(string $path, int $width): string
    {
        return preg_replace('/\.webp$/', "-{$width}w.webp", $path);
    }

    public static function srcset(?string $path): ?string
    {
        if (! $path || ! str_ends_with($path, '.webp')) {
            return null;
        }
        $disk = Storage::disk('public');
        $set = [];
        foreach (self::WIDTHS as $width) {
            if ($disk->exists(self::variant($path, $width))) {
                $set[] = $disk->url(self::variant($path, $width))." {$width}w";
            }
        }
        if (! $set) {
            return null;
        }
        $size = @getimagesize($disk->path($path));

        return implode(', ', $size ? [...$set, $disk->url($path)." {$size[0]}w"] : $set);
    }
}
