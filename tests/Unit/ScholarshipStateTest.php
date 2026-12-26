<?php

use App\Models\Scholarship;
use Carbon\Carbon;
use Tests\TestCase;

uses(TestCase::class);

it('menghitung status beasiswa dari tanggal', function (string $open, string $close, string $state) {
    Carbon::setTestNow('2026-06-15 12:00');
    $item = (new Scholarship)->forceFill(['open_at' => Carbon::parse($open), 'close_at' => Carbon::parse($close)]);

    expect($item->state())->toBe($state);
    Carbon::setTestNow();
})->with([
    'sedang dibuka' => ['2026-06-01', '2026-06-30', 'dibuka'],
    'hari terakhir masih dibuka' => ['2026-06-01', '2026-06-15', 'dibuka'],
    'belum dibuka' => ['2026-07-01', '2026-07-30', 'segera'],
    'sudah lewat' => ['2026-05-01', '2026-06-14', 'ditutup'],
]);
