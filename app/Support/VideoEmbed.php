<?php

namespace App\Support;

/** Mengubah tautan YouTube/Vimeo menjadi URL embed. Selain itu ditolak (null). */
final class VideoEmbed
{
    public static function url(?string $url): ?string
    {
        $url = trim((string) $url);
        if (preg_match('~^https://(?:www\.|m\.)?(?:youtube\.com/(?:watch\?v=|shorts/|embed/)|youtu\.be/)([A-Za-z0-9_-]{11})(?:[?&#]\S*)?$~D', $url, $m)) {
            return 'https://www.youtube-nocookie.com/embed/'.$m[1];
        }
        if (preg_match('~^https://(?:www\.)?vimeo\.com/(\d+)(?:[?#]\S*)?$~D', $url, $m)) {
            return 'https://player.vimeo.com/video/'.$m[1];
        }

        return null;
    }
}
