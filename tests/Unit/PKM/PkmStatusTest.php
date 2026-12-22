<?php

use App\Modules\PKM\Enums\PkmStatus;

it('maps submit targets', function () {
    expect(PkmStatus::Draft->submitTarget())->toBe(PkmStatus::WaitingLecturer)
        ->and(PkmStatus::RevisionAdmin->submitTarget())->toBe(PkmStatus::WaitingAdmin)
        ->and(PkmStatus::Funded->submitTarget())->toBeNull();
});

it('has a label and color for every status', function () {
    foreach (PkmStatus::cases() as $s) {
        expect($s->label())->not->toBeEmpty()->and($s->color())->not->toBeEmpty();
    }
});
