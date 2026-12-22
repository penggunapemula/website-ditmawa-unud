<?php

use App\Modules\Prestasi\Enums\AchievementStatus;

it('maps submit targets and editable states', function () {
    expect(AchievementStatus::Draft->submitTarget())->toBe(AchievementStatus::WaitingLecturer)
        ->and(AchievementStatus::RevisionLecturer->submitTarget())->toBe(AchievementStatus::WaitingLecturer)
        ->and(AchievementStatus::RevisionAdmin->submitTarget())->toBe(AchievementStatus::WaitingAdmin)
        ->and(AchievementStatus::Approved->submitTarget())->toBeNull();

    expect(AchievementStatus::Draft->isEditable())->toBeTrue()->and(AchievementStatus::WaitingAdmin->isEditable())->toBeFalse();
});

it('has a label and color for every status', function () {
    foreach (AchievementStatus::cases() as $s) {
        expect($s->label())->not->toBeEmpty()->and($s->color())->not->toBeEmpty();
    }
});
