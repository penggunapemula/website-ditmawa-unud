<?php

namespace App\Support;

/**
 * Aturan berkas dokumen. Jenis file ditentukan dari ekstensinya, lalu isinya dicocokkan:
 * sebagian berkas Office sah terbaca sebagai ZIP/OLE biasa dan tidak boleh ditolak karenanya.
 */
class DocumentFile
{
    public const MIMES = [
        'pdf' => 'application/pdf',
        'doc' => 'application/msword',
        'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'xls' => 'application/vnd.ms-excel',
        'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'ppt' => 'application/vnd.ms-powerpoint',
        'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
    ];

    public const CONTAINERS = ['application/zip', 'application/octet-stream', 'application/vnd.ms-office', 'application/CDFV2', 'application/x-ole-storage'];

    public static function rules(int $maxKb = 10240): array
    {
        return [
            'file',
            'extensions:'.implode(',', array_keys(self::MIMES)),
            'mimetypes:'.implode(',', [...self::MIMES, ...self::CONTAINERS]),
            "max:{$maxKb}",
        ];
    }
}
