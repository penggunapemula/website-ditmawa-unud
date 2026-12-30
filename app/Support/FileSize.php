<?php

namespace App\Support;

class FileSize
{
    private const UNITS = ['B', 'KB', 'MB', 'GB', 'TB', 'PB', 'EB', 'ZB', 'YB'];

    public static function format(int $bytes): string
    {
        $unit = 0;
        $size = $bytes;

        while (abs($size) >= 1024 && $unit < count(self::UNITS) - 1) {
            $size /= 1024;
            $unit++;
        }

        return number_format($size, 0, ',', '.').' '.self::UNITS[$unit];
    }
}
