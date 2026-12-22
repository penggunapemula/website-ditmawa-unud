<?php

use App\Modules\Prestasi\Enums\AchievementStatus;
use App\Models\User;
use App\Modules\Prestasi\Models\Achievement;

function waiting(AchievementStatus $s, User $lecturer): Achievement
{
    return Achievement::factory()->status($s)->create(['supervisor_id' => $lecturer->id]);
}

it('walks the full flow: lecturer approves, admin approves and publishes', function () {
    $lecturer = User::factory()->dosen()->create();
    $admin = User::factory()->admin()->create();
    $a = waiting(AchievementStatus::WaitingLecturer, $lecturer);

    $this->actingAs($lecturer)->post(route('prestasi.dosen.review', $a), ['decision' => 'approved'])->assertRedirect();
    expect($a->fresh()->status)->toBe(AchievementStatus::WaitingAdmin);
    expect($admin->notifications)->toHaveCount(1);

    $this->actingAs($admin)->post(route('prestasi.admin.verify', $a), ['decision' => 'approved'])->assertRedirect();
    $a->refresh();
    expect($a->status)->toBe(AchievementStatus::Approved)->and($a->published_at)->not->toBeNull();
    expect($a->verifications)->toHaveCount(2);

    auth()->logout();
    $this->get(route('prestasi.public.show', $a))->assertOk()->assertSee($a->title);
});

it('requires notes for revision and rejection', function () {
    $lecturer = User::factory()->dosen()->create();
    $a = waiting(AchievementStatus::WaitingLecturer, $lecturer);

    $this->actingAs($lecturer)->post(route('prestasi.dosen.review', $a), ['decision' => 'needs_revision'])->assertSessionHasErrors('notes');
    $this->actingAs($lecturer)->post(route('prestasi.dosen.review', $a), ['decision' => 'rejected', 'notes' => 'Bukti tidak valid'])->assertRedirect();

    expect($a->fresh()->status)->toBe(AchievementStatus::RejectedLecturer);
});

it('lets the student revise after lecturer revision and resubmit to lecturer', function () {
    $lecturer = User::factory()->dosen()->create();
    $a = waiting(AchievementStatus::WaitingLecturer, $lecturer);
    $a->documents()->create(['original_name' => 'a.pdf', 'file_path' => 'x/a.pdf', 'file_size' => 1]);

    $this->actingAs($lecturer)->post(route('prestasi.dosen.review', $a), ['decision' => 'needs_revision', 'notes' => 'Lengkapi'])->assertRedirect();
    expect($a->student->notifications)->toHaveCount(1);

    $this->actingAs($a->student)->post(route('prestasi.mahasiswa.submit', $a))->assertRedirect();
    expect($a->fresh()->status)->toBe(AchievementStatus::WaitingLecturer);
});

it('only the assigned lecturer may review', function () {
    $assigned = User::factory()->dosen()->create();
    $a = waiting(AchievementStatus::WaitingLecturer, $assigned);

    $this->actingAs(User::factory()->dosen()->create())->post(route('prestasi.dosen.review', $a), ['decision' => 'approved'])->assertForbidden();
    $this->actingAs(User::factory()->admin()->create())->post(route('prestasi.admin.verify', $a), ['decision' => 'approved'])->assertForbidden(); // belum tahap admin
});
