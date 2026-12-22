<?php

use App\Modules\PKM\Enums\PkmStatus;
use App\Models\User;
use App\Modules\PKM\Models\PkmRubricCriterion;
use App\Modules\PKM\Services\PkmReviewService;
use App\Modules\PKM\Models\PkmSubmission;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('local');
});

it('requires recorded submission evidence before accepting the national result', function () {
    $admin = User::factory()->admin()->create();
    $s = PkmSubmission::factory()->status(PkmStatus::WaitingLecturer)->create();
    $lecturer = $s->team->supervisorUsers->first();

    $this->actingAs($lecturer)->post(route('pkm.dosen.review', $s), ['decision' => 'approved'])->assertRedirect();
    expect($s->fresh()->status)->toBe(PkmStatus::WaitingAdmin);

    $this->actingAs($admin)->post(route('pkm.admin.verify', $s), ['decision' => 'approved'])->assertRedirect();
    expect($s->fresh()->status)->toBe(PkmStatus::InternalSelection);

    $this->actingAs($admin)->post(route('pkm.admin.selection.internal', $s), ['passed' => 1])
        ->assertSessionHasErrors('reviewers');
    $criterion = PkmRubricCriterion::create([
        'period_id' => $s->team->period_id,
        'code' => 'QUALITY',
        'name' => 'Kualitas proposal',
        'maximum_score' => 10,
    ]);
    $reviewer = User::factory()->dosen()->create();
    $this->actingAs($admin)->post(route('pkm.admin.reviewer.assign', $s), ['reviewer_id' => $reviewer->id])->assertRedirect();
    $assignment = $s->reviewerAssignments()->firstOrFail();
    $this->actingAs($reviewer)->post(route('pkm.dosen.reviewer.conflict', $assignment), ['has_conflict' => 0])->assertRedirect();
    $this->actingAs($reviewer)->post(route('pkm.dosen.reviewer.submit', $assignment), [
        'decision' => 'approved',
        'scores' => [['criterion_id' => $criterion->id, 'score' => 8]],
    ])->assertRedirect();

    $this->actingAs($admin)->post(route('pkm.admin.selection.internal', $s), ['passed' => 1])->assertRedirect();
    $s->refresh();
    expect($s->status)->toBe(PkmStatus::ReadyToSubmit)->and($s->nationalSubmissions)->toBeEmpty();

    $this->actingAs($admin)->post(route('pkm.admin.selection.national-submission', $s), [])
        ->assertSessionHasErrors(['external_system', 'external_reference', 'submitted_at', 'evidence']);
    expect($s->fresh()->status)->toBe(PkmStatus::ReadyToSubmit);

    $this->actingAs($admin)->post(route('pkm.admin.selection.national-submission', $s), [
        'external_system' => 'Portal Belmawa',
        'external_reference' => 'PKM-2027-UNUD-001',
        'submitted_at' => now()->toDateTimeString(),
        'evidence' => UploadedFile::fake()->create('bukti-submit.pdf', 200, 'application/pdf'),
    ])->assertRedirect();
    $s->refresh();
    expect($s->status)->toBe(PkmStatus::WaitingExternal)
        ->and($s->nationalSubmissions)->toHaveCount(1)
        ->and($s->nationalSubmissions->first()->evidenceDocument->type)->toBe('national_submission_evidence');
    $this->actingAs($admin)->get(route('pkm.admin.show', $s))
        ->assertOk()
        ->assertSee('PKM-2027-UNUD-001')
        ->assertSee('bukti-submit.pdf');

    $this->actingAs($admin)->post(route('pkm.admin.selection.external', $s), ['funded' => 1])
        ->assertSessionHasErrors(['result_announcement_date', 'evidence']);
    expect($s->fresh()->status)->toBe(PkmStatus::WaitingExternal);

    $this->actingAs($admin)->post(route('pkm.admin.selection.external', $s), [
        'funded' => 1,
        'result_announcement_date' => now()->toDateString(),
        'evidence' => UploadedFile::fake()->create('hasil-resmi.pdf', 200, 'application/pdf'),
    ])->assertRedirect();
    expect($s->fresh()->status)->toBe(PkmStatus::Funded);
    expect($s->nationalSubmissions()->first()->resultEvidenceDocument->type)->toBe('national_result_evidence');
    $this->actingAs($admin)->get(route('pkm.admin.show', $s))
        ->assertOk()
        ->assertSee('hasil-resmi.pdf');
    expect($s->team->leader->notifications()->count())->toBeGreaterThanOrEqual(3);
});

it('handles internal failure and rejection', function () {
    $admin = User::factory()->admin()->create();
    $s = PkmSubmission::factory()->status(PkmStatus::InternalSelection)->create();
    $criterion = PkmRubricCriterion::create([
        'period_id' => $s->team->period_id,
        'code' => 'QUALITY',
        'name' => 'Kualitas proposal',
        'maximum_score' => 10,
    ]);
    $reviewer = User::factory()->dosen()->create();
    $reviewService = app(PkmReviewService::class);
    $assignment = $reviewService->assign($s, $admin, $reviewer);
    $reviewService->declareConflict($assignment, $reviewer, false, null);
    $reviewService->submitReview($assignment, $reviewer, [
        'decision' => 'approved',
        'scores' => [['criterion_id' => $criterion->id, 'score' => 8]],
    ]);

    $this->actingAs($admin)->post(route('pkm.admin.selection.internal', $s), ['passed' => 0])->assertRedirect();
    expect($s->fresh()->status)->toBe(PkmStatus::FailedInternal);

    $w = PkmSubmission::factory()->status(PkmStatus::WaitingAdmin)->create();
    $this->actingAs($admin)->post(route('pkm.admin.verify', $w), ['decision' => 'rejected', 'notes' => 'Tidak sesuai'])->assertRedirect();
    expect($w->fresh()->status)->toBe(PkmStatus::RejectedAdmin);

    $legacy = PkmSubmission::factory()->status(PkmStatus::WaitingExternal)->create();
    $this->actingAs($admin)->post(route('pkm.admin.selection.external', $legacy), [
        'funded' => 1,
        'result_announcement_date' => now()->toDateString(),
        'evidence' => UploadedFile::fake()->create('hasil-resmi.pdf', 200, 'application/pdf'),
    ])->assertSessionHasErrors('status');
    expect($legacy->fresh()->status)->toBe(PkmStatus::WaitingExternal);
});

it('blocks wrong stage, wrong lecturer, and selection by non-admin', function () {
    $s = PkmSubmission::factory()->status(PkmStatus::WaitingLecturer)->create();

    $this->actingAs(User::factory()->dosen()->create())->post(route('pkm.dosen.review', $s), ['decision' => 'approved'])->assertForbidden();
    $this->actingAs(User::factory()->admin()->create())->post(route('pkm.admin.verify', $s), ['decision' => 'approved'])->assertForbidden();
    $this->actingAs($s->team->supervisorUsers->first())->post(route('pkm.admin.selection.internal', $s), ['passed' => 1])->assertForbidden();
});
