<?php

use App\Modules\PKM\Enums\PkmStatus;
use App\Models\User;
use App\Modules\PKM\Models\PkmRubricCriterion;
use App\Modules\PKM\Models\PkmSubmission;
use App\Modules\PKM\Models\PkmReviewerAssignment;

it('requires conflict disclosure before document access and locks rubric reviews', function () {
    $admin = User::factory()->admin()->create();
    $reviewer = User::factory()->dosen()->create();
    $replacement = User::factory()->dosen()->create();
    $submission = PkmSubmission::factory()->status(PkmStatus::InternalSelection)->create(['abstract' => 'Sensitive proposal contents']);
    $this->actingAs($admin)->post(route('pkm.admin.rubric.store', $submission), [
        'code' => 'CONTENT',
        'name' => 'Kualitas substansi',
        'maximum_score' => 10,
    ])->assertRedirect();
    $criterion = PkmRubricCriterion::query()->where('period_id', $submission->team->period_id)->firstOrFail();

    $this->actingAs($admin)->post(route('pkm.admin.reviewer.assign', $submission), ['reviewer_id' => $reviewer->id])->assertRedirect();
    $assignment = $submission->reviewerAssignments()->firstOrFail();
    $this->actingAs($reviewer)->get(route('pkm.dosen.reviewer.show', $assignment))
        ->assertOk()
        ->assertSee('Sebelum melihat berkas')
        ->assertDontSee('Sensitive proposal contents');
    $this->actingAs($reviewer)->post(route('pkm.dosen.reviewer.conflict', $assignment), [
        'has_conflict' => 1,
        'notes' => 'Memiliki hubungan profesional dengan tim.',
    ])->assertRedirect(route('pkm.dosen.reviewer.index'));
    expect($assignment->fresh()->is_active)->toBeFalse();
    $this->actingAs($reviewer)->get(route('pkm.dosen.reviewer.show', $assignment))->assertForbidden();

    $this->actingAs($admin)->post(route('pkm.admin.reviewer.assign', $submission), ['reviewer_id' => $replacement->id])->assertRedirect();
    $replacementAssignment = $submission->reviewerAssignments()->where('reviewer_id', $replacement->id)->firstOrFail();
    $this->actingAs($replacement)->post(route('pkm.dosen.reviewer.conflict', $replacementAssignment), ['has_conflict' => 0])->assertRedirect();
    $this->actingAs($replacement)->get(route('pkm.dosen.reviewer.show', $replacementAssignment))
        ->assertOk()
        ->assertSee('Sensitive proposal contents');

    $this->actingAs($replacement)->post(route('pkm.dosen.reviewer.submit', $replacementAssignment), [
        'decision' => 'approved',
        'scores' => [['criterion_id' => $criterion->id, 'score' => 11]],
    ])->assertSessionHasErrors("scores.{$criterion->id}.score");
    expect($replacementAssignment->fresh()->review)->toBeNull();

    $this->actingAs($replacement)->post(route('pkm.dosen.reviewer.submit', $replacementAssignment), [
        'decision' => 'approved',
        'scores' => [['criterion_id' => $criterion->id, 'score' => 8]],
    ])->assertRedirect();
    expect($replacementAssignment->fresh()->assignment_status)->toBe(PkmReviewerAssignment::STATUS_COMPLETED)
        ->and($replacementAssignment->fresh()->review->total_score)->toBe('8.00');
    $this->actingAs($admin)->get(route('pkm.admin.show', $submission))
        ->assertOk()
        ->assertSee('Kualitas substansi')
        ->assertSee('Reviewer')
        ->assertSee('8.00');
    $this->actingAs($admin)->post(route('pkm.admin.selection.internal', $submission), ['passed' => 1])->assertRedirect();
    expect($submission->fresh()->status)->toBe(PkmStatus::ReadyToSubmit);
});
