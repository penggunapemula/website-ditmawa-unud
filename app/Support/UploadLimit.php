<?php

namespace App\Support;

/** Batas unggah yang benar-benar berlaku: aturan formulir dibatasi lagi oleh setelan PHP di server. */
class UploadLimit
{
    public static function bytes(int $wanted): int
    {
        $limits = array_filter(array_map(
            fn (string $key) => (int) ini_parse_quantity((string) ini_get($key)),
            ['upload_max_filesize', 'post_max_size'],
        ));

        return min($wanted, ...$limits ?: [$wanted]);
    }

    public static function label(int $wanted): string
    {
        return rtrim(rtrim(number_format(self::bytes($wanted) / 1048576, 1, ',', '.'), '0'), ',').' MB';
    }
}
