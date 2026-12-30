<?php

use App\Support\FileSize;

it('formats file sizes without requiring the intl extension', function (int $bytes, string $expected) {
    expect(FileSize::format($bytes))->toBe($expected);
})->with([
    'bytes' => [400, '400 B'],
    'kilobytes' => [1024, '1 KB'],
    'megabytes' => [1_572_864, '2 MB'],
]);
